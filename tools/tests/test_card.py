"""Testes do cartão de visita digital da CGM AI (dados, gerador e páginas)."""
from __future__ import annotations

import base64
import json
import re
from io import BytesIO
from pathlib import Path
from urllib.parse import quote

import pytest
import segno
from bs4 import BeautifulSoup
from PIL import Image

from tools import build_card

ROOT = Path(__file__).resolve().parents[2]
PUBLIC = ROOT / "public"
BG = (0x09, 0x0D, 0x16)
WHITE = (0xFF, 0xFF, 0xFF)
QR_FILES = {
    "pt": ("public/cartao/qr-cartao.svg", "public/cartao/qr-cartao.png"),
    "en": ("public/en/card/qr-card.svg", "public/en/card/qr-card.png"),
}
VCARD_FILE = "public/cartao/cgm-ai-marconny.vcf"
OG_FILES = {
    "pt": "public/assets/img/og-card.png",
    "en": "public/assets/img/og-card-en.png",
}
TOUCH_ICON_FILE = "public/assets/img/apple-touch-icon.png"
GENERATED_FILES = ([VCARD_FILE, TOUCH_ICON_FILE, *OG_FILES.values()]
                   + [name for pair in QR_FILES.values() for name in pair])
LANGS = sorted(QR_FILES)


@pytest.fixture(scope="module")
def card() -> dict:
    return json.loads((ROOT / "card" / "cartao.json").read_text(encoding="utf-8"))


@pytest.fixture(scope="module")
def build_dir(tmp_path_factory: pytest.TempPathFactory) -> Path:
    out_root = tmp_path_factory.mktemp("card-build")
    build_card.main(out_root)
    return out_root


# ---------- Dados ----------

def test_card_data_complete(card: dict) -> None:
    for key in ("name", "given_name", "family_name", "org", "phone_display", "email",
                "whatsapp_display"):
        assert card[key], key
    assert card["phone_e164"] == "+5531980301211"
    assert card["whatsapp_e164"] == "+5531990997365"
    for key in ("title", "site", "card_url"):
        assert card[key]["pt"] and card[key]["en"], key
    for country in ("br", "us"):
        address = card["address"][country]
        for part in ("street", "city", "region", "country"):
            assert address[part], "%s.%s" % (country, part)
        assert address["display"]["pt"] and address["display"]["en"], country
        assert "locality" in address


def test_card_urls_are_final(card: dict) -> None:
    assert card["card_url"] == {"pt": "https://cgmai.com.br/cartao/",
                                "en": "https://cgmai.com.br/en/card/"}
    assert card["site"] == {"pt": "https://cgmai.com.br/", "en": "https://cgmai.com.br/en/"}


def test_card_matches_site_footer(card: dict) -> None:
    footer = re.sub(r"<br>|\s+", " ", (ROOT / "partials" / "footer.php").read_text(encoding="utf-8"))
    assert "mailto:%s" % card["email"] in footer
    assert "Rua Itajaí, 535, Caravelas Ipatinga/MG" in footer
    assert "6 Chatham Rd., Everett, MA" in footer
    br = card["address"]["br"]
    assert "%s, %s" % (br["street"], br["locality"]) == "Rua Itajaí, 535, Caravelas"


# ---------- Gerador ----------

@pytest.mark.parametrize("name", GENERATED_FILES)
def test_build_is_up_to_date(build_dir: Path, name: str) -> None:
    assert (ROOT / name).is_file(), name
    assert (build_dir / name).read_bytes() == (ROOT / name).read_bytes(), name


def _unfold(data: bytes) -> list:
    return data.replace(b"\r\n ", b"").decode("utf-8").split("\r\n")


@pytest.fixture(scope="module")
def vcard(build_dir: Path) -> bytes:
    return (build_dir / VCARD_FILE).read_bytes()


def test_vcard_crlf_and_version(vcard: bytes) -> None:
    assert vcard.startswith(b"BEGIN:VCARD\r\nVERSION:3.0\r\n")
    assert vcard.endswith(b"END:VCARD\r\n")
    rest = vcard.replace(b"\r\n", b"")
    assert b"\n" not in rest and b"\r" not in rest


def test_vcard_fields(vcard: bytes) -> None:
    lines = _unfold(vcard)
    for line in ("FN:Marconny Gomide", "N:Gomide;Marconny;;;", "ORG:CGM AI",
                 "TITLE:Engenheiro de Dados & IA",
                 "TEL;TYPE=CELL,VOICE:+5531980301211",
                 "item1.TEL;TYPE=CELL:+5531990997365", "item1.X-ABLabel:WhatsApp",
                 "EMAIL;TYPE=INTERNET,WORK:contato@cgmai.com.br",
                 "URL:https://cgmai.com.br/"):
        assert line in lines, line


def test_vcard_addresses_escaped(vcard: bytes) -> None:
    addresses = [line for line in _unfold(vcard) if line.startswith("ADR;")]
    assert addresses == [
        r"ADR;TYPE=WORK:;;Rua Itajaí\, 535\, Caravelas;Ipatinga;MG;;Brasil",
        "ADR;TYPE=WORK:;;6 Chatham Rd.;Everett;MA;;USA",
    ]


@pytest.mark.parametrize("raw, escaped", [
    ("a,b", r"a\,b"),
    ("a;b", r"a\;b"),
    ("a\\b", r"a\\b"),
    ("a\r\nb\nc\rd", r"a\nb\nc\nd"),
    ("\\,", r"\\\,"),
    ("Dados & IA", "Dados & IA"),
])
def test_escape_text(raw: str, escaped: str) -> None:
    assert build_card.escape_text(raw) == escaped


def test_vcard_line_folding(vcard: bytes) -> None:
    for line in vcard.split(b"\r\n"):
        assert len(line) <= 75, line
        line.decode("utf-8")


@pytest.mark.parametrize("line", [
    "A" * 75,
    "A" * 76,
    "A" * 300,
    "ç" * 100,
    "A" * 74 + "ç" + "B" * 80,
    "X:" + "€" * 60,
    "X:" + "\U0001F600" * 40,
])
def test_fold_line(line: str) -> None:
    folded = build_card.fold_line(line)
    physical = folded.split("\r\n")
    assert all(len(part.encode("utf-8")) <= 75 for part in physical)
    assert all(part.startswith(" ") for part in physical[1:])
    assert folded.replace("\r\n ", "") == line
    assert (len(physical) == 1) == (len(line.encode("utf-8")) <= 75)


def test_vcard_photo(vcard: bytes) -> None:
    prefix = "PHOTO;ENCODING=b;TYPE=PNG:"
    photos = [line for line in _unfold(vcard) if line.startswith(prefix)]
    assert len(photos) == 1
    png = base64.b64decode(photos[0][len(prefix):], validate=True)
    Image.open(BytesIO(png)).verify()
    image = Image.open(BytesIO(png))
    assert image.format == "PNG" and image.size == (256, 256)
    assert image.convert("RGB").getpixel((0, 0)) == BG
    assert len(vcard) < 60 * 1024


@pytest.mark.parametrize("lang", LANGS)
def test_qr_png_encodes_card_url(card: dict, build_dir: Path, lang: str) -> None:
    expected = segno.make(card["card_url"][lang], error="m", boost_error=False, micro=False)
    rows = [list(row) for row in expected.matrix_iter(border=4)]
    image = Image.open(build_dir / QR_FILES[lang][1]).convert("RGB")
    assert image.size == (1024, 1024)
    module = 1024 // len(rows)
    offset = (1024 - module * len(rows)) // 2
    for y, row in enumerate(rows):
        for x, dark in enumerate(row):
            center = (offset + x * module + module // 2, offset + y * module + module // 2)
            assert image.getpixel(center) == (BG if dark else WHITE), (x, y)


@pytest.mark.parametrize("lang", LANGS)
def test_qr_svg_colors(build_dir: Path, lang: str) -> None:
    svg = (build_dir / QR_FILES[lang][0]).read_bytes()
    assert b"viewBox" in svg and b"#090d16" in svg and b"#fff" in svg
    assert b"localhost" not in svg and b"\r" not in svg


@pytest.mark.parametrize("lang", LANGS)
def test_og_image(build_dir: Path, lang: str) -> None:
    path = build_dir / OG_FILES[lang]
    assert Image.open(path).size == (1200, 630)
    assert path.stat().st_size < 300 * 1024
    assert Image.open(path).convert("RGB").getpixel((0, 0)) == BG


def test_og_image_differs_by_language(build_dir: Path) -> None:
    assert (build_dir / OG_FILES["pt"]).read_bytes() != (build_dir / OG_FILES["en"]).read_bytes()


def test_touch_icon(build_dir: Path) -> None:
    image = Image.open(build_dir / TOUCH_ICON_FILE).convert("RGB")
    assert image.size == (180, 180)
    assert image.getpixel((0, 0)) == BG


# ---------- Configuração do servidor ----------

def test_htaccess_serves_card() -> None:
    text = (ROOT / ".htaccess").read_text(encoding="utf-8")
    assert re.search(r"^DirectoryIndex index\.php index\.html$", text, re.M)
    assert 'AddType "text/vcard; charset=utf-8" .vcf' in text
    assert "AddType application/manifest+json .webmanifest" in text
    assert "attachment" not in text.lower()


def test_gitattributes_keeps_vcard_crlf() -> None:
    rules = (ROOT / ".gitattributes").read_text(encoding="utf-8").splitlines()
    assert "*.vcf -text" in rules
    assert rules.index("*.vcf -text") > rules.index("* text=auto eol=lf")


# ---------- Páginas ----------

ASSET_VERSION = "20261227a"
CARD_PAGES = {
    "pt": {
        "file": "cartao/index.html",
        "manifest": "/cartao/manifest.webmanifest",
        "html_lang": "pt-BR",
        "og_locale": "pt_BR",
        "title": "Marconny Gomide · Cartão de visita | CGM AI",
        "share_message": "Cartão de visita de Marconny Gomide · CGM AI",
        "save_label": "Salvar contato",
        "save_hint": "Abre o arquivo de contato; confirme para salvar.",
        "whatsapp_label": "Falar no WhatsApp",
        "share_label": "Compartilhar cartão",
        "qr_label": "Mostrar QR Code",
        "site_label": "Ver o site",
        "logo_alt": "CGM AI, inteligência artificial",
        "address_order": ["br", "us"],
        "qr_alt": "QR Code que abre este cartão: https://cgmai.com.br/cartao/",
    },
    "en": {
        "file": "en/card/index.html",
        "manifest": "/en/card/manifest.webmanifest",
        "html_lang": "en-US",
        "og_locale": "en_US",
        "title": "Marconny Gomide · Business card | CGM AI",
        "share_message": "Business card of Marconny Gomide · CGM AI",
        "save_label": "Save contact",
        "save_hint": "Opens the contact file; confirm to save.",
        "whatsapp_label": "Chat on WhatsApp",
        "share_label": "Share card",
        "qr_label": "Show QR code",
        "site_label": "Visit the website",
        "logo_alt": "CGM AI, artificial intelligence",
        "address_order": ["us", "br"],
        "qr_alt": "QR code that opens this card: https://cgmai.com.br/en/card/",
    },
}
LOGO_SRC = "/assets/img/logo-c.svg"


def card_soup(lang: str) -> BeautifulSoup:
    path = PUBLIC / CARD_PAGES[lang]["file"]
    return BeautifulSoup(path.read_text(encoding="utf-8"), "html.parser")


def norm(text: str) -> str:
    return re.sub(r"\s+", " ", text).strip()


def meta_content(soup: BeautifulSoup, **attrs) -> str:
    tag = soup.find("meta", attrs=attrs)
    assert tag is not None, attrs
    return tag["content"]


def link_by_text(soup, text: str):
    links = [a for a in soup.find_all("a", href=True) if norm(a.get_text(" ")) == text]
    assert len(links) == 1, (text, len(links))
    return links[0]


def qr_src(lang: str) -> str:
    return "/" + QR_FILES[lang][0].replace("public/", "", 1)


def share_href(card: dict, lang: str) -> str:
    message = "%s %s" % (CARD_PAGES[lang]["share_message"], card["card_url"][lang])
    return "https://wa.me/?text=" + quote(message, safe="")


@pytest.mark.parametrize("lang", LANGS)
def test_card_page_head(card: dict, lang: str) -> None:
    soup = card_soup(lang)
    page = CARD_PAGES[lang]
    assert soup.html.get("lang") == page["html_lang"]
    assert norm(soup.title.get_text()) == page["title"]
    description = meta_content(soup, name="description")
    assert card["name"] in description and card["org"] in description
    assert soup.find("link", rel="canonical")["href"] == card["card_url"][lang]
    alternates = {l["hreflang"]: l["href"] for l in soup.find_all("link", rel="alternate")
                  if l.get("hreflang")}
    assert alternates == {"pt-BR": card["card_url"]["pt"], "en-US": card["card_url"]["en"],
                          "x-default": card["card_url"]["pt"]}
    assert meta_content(soup, name="theme-color") == "#090d16"


@pytest.mark.parametrize("lang", LANGS)
def test_card_page_open_graph(card: dict, lang: str) -> None:
    soup = card_soup(lang)
    assert meta_content(soup, property="og:type") == "profile"
    assert meta_content(soup, property="og:url") == card["card_url"][lang]
    assert meta_content(soup, property="og:title") == "%s · %s" % (card["name"], card["org"])
    assert meta_content(soup, property="og:description") == card["title"][lang]
    image = "https://cgmai.com.br/" + OG_FILES[lang].replace("public/", "", 1)
    assert meta_content(soup, property="og:image") == image
    assert meta_content(soup, property="og:image:width") == "1200"
    assert meta_content(soup, property="og:image:height") == "630"
    assert meta_content(soup, property="og:locale") == CARD_PAGES[lang]["og_locale"]


@pytest.mark.parametrize("lang", LANGS)
def test_card_page_icons_and_assets(lang: str) -> None:
    soup = card_soup(lang)
    assert soup.find("link", rel="apple-touch-icon")["href"] == "/assets/img/apple-touch-icon.png"
    assert soup.find("link", rel="icon")["href"] == "/assets/img/favicon.svg"
    assert soup.find("link", rel="manifest")["href"] == CARD_PAGES[lang]["manifest"]
    styles = [l["href"] for l in soup.find_all("link", rel="stylesheet")]
    assert styles[-1] == "/assets/css/card.css?v=" + ASSET_VERSION
    assert all(s.startswith(("/assets/", "https://fonts.googleapis.com/")) for s in styles)
    scripts = soup.find_all("script", src=True)
    assert [s["src"] for s in scripts] == ["/assets/js/card.js?v=" + ASSET_VERSION]
    assert scripts[0].has_attr("defer")


@pytest.mark.parametrize("lang", LANGS)
def test_card_page_identity(card: dict, lang: str) -> None:
    soup = card_soup(lang)
    h1s = soup.find_all("h1")
    assert len(h1s) == 1 and norm(h1s[0].get_text()) == card["name"]
    assert norm(soup.select_one(".card-role").get_text()) == card["title"][lang]
    assert norm(soup.select_one(".card-org").get_text()) == card["org"]
    logos = soup.find_all("img", src=LOGO_SRC)
    assert len(logos) == 1 and logos[0].get("alt") == CARD_PAGES[lang]["logo_alt"]
    assert {img["src"] for img in soup.find_all("img")} == {LOGO_SRC, qr_src(lang)}


@pytest.mark.parametrize("lang", LANGS)
def test_card_page_actions(card: dict, lang: str) -> None:
    soup = card_soup(lang)
    page = CARD_PAGES[lang]
    actions = soup.select_one(".card-actions")
    save = link_by_text(actions, page["save_label"])
    assert save["href"] == "/" + VCARD_FILE.replace("public/", "", 1)
    assert "btn-primary" in save["class"] and not save.has_attr("download")
    assert norm(soup.select_one(".card-hint").get_text()) == page["save_hint"]
    whatsapp = link_by_text(actions, page["whatsapp_label"])
    assert whatsapp["href"] == "https://wa.me/" + card["whatsapp_e164"].lstrip("+")
    share = link_by_text(actions, page["share_label"])
    assert share["href"] == share_href(card, lang)
    assert share["data-share"] == page["share_message"]
    assert link_by_text(actions, page["qr_label"])["href"] == "#qr"
    assert soup.select(".btn-primary") == [save]


@pytest.mark.parametrize("lang", LANGS)
def test_card_page_contacts(card: dict, lang: str) -> None:
    soup = card_soup(lang)
    contacts = soup.select_one(".card-contacts")
    phone = link_by_text(contacts, card["phone_display"])
    assert phone["href"] == "tel:" + card["phone_e164"]
    assert link_by_text(contacts, card["email"])["href"] == "mailto:" + card["email"]
    site_text = card["site"][lang].replace("https://", "").rstrip("/")
    assert link_by_text(contacts, site_text)["href"] == card["site"][lang]
    addresses = [norm(a.get_text(" ")) for a in soup.select(".card-addresses address")]
    expected = [card["address"][key]["display"][lang] for key in CARD_PAGES[lang]["address_order"]]
    assert addresses == expected


@pytest.mark.parametrize("lang", LANGS)
def test_card_page_qr_and_footer(card: dict, lang: str) -> None:
    soup = card_soup(lang)
    qr = soup.select_one("#qr img")
    assert qr["src"] == qr_src(lang) and qr["alt"] == CARD_PAGES[lang]["qr_alt"]
    footer = soup.select_one(".card-footer")
    assert link_by_text(footer, "CGM IT")["href"] == "https://www.cgmit.com"
    assert link_by_text(footer, CARD_PAGES[lang]["site_label"])["href"] == card["site"][lang]


@pytest.mark.parametrize("lang", LANGS)
def test_card_page_language_switch(lang: str) -> None:
    switch = card_soup(lang).select_one(".lang-switch")
    links = {a.get_text(strip=True): a for a in switch.find_all("a")}
    assert links["PT"]["href"] == "/cartao/" and links["EN"]["href"] == "/en/card/"
    current = [a.get_text(strip=True) for a in switch.find_all("a", attrs={"aria-current": "page"})]
    assert current == [lang.upper()]


@pytest.mark.parametrize("lang", LANGS)
def test_card_page_local_refs_exist(lang: str) -> None:
    soup = card_soup(lang)
    refs = [tag.get("href") or tag.get("src") for tag in soup.find_all(["link", "script", "img", "a"])]
    for ref in refs:
        if not ref or not ref.startswith("/") or ref.startswith("//"):
            continue
        path = ref.split("?")[0].split("#")[0]
        target = PUBLIC / path.lstrip("/")
        if path.endswith("/"):
            target = target / "index.html"
        assert target.is_file(), ref


@pytest.mark.parametrize("lang", LANGS)
def test_card_manifest(lang: str) -> None:
    manifest = json.loads((PUBLIC / CARD_PAGES[lang]["manifest"].lstrip("/")).read_text(encoding="utf-8"))
    assert manifest["lang"] == CARD_PAGES[lang]["html_lang"]
    assert manifest["theme_color"] == "#090d16"
    assert manifest["icons"][0]["src"] == "/assets/img/apple-touch-icon.png"


def test_card_not_in_site_menu() -> None:
    header = (ROOT / "partials" / "header.php").read_text(encoding="utf-8")
    assert "/cartao/" not in header and "/en/card/" not in header

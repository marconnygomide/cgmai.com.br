"""Gera os arquivos estáticos do cartão de visita a partir de card/cartao.json.

Uso (no venv):
    python tools/build_card.py

Saídas: vCard, QR (svg + png) de cada idioma, imagens de prévia e ícone de toque.
As imagens partem da logo C do site (public/assets/img/logo-c.svg), rasterizada
pelo resvg com a Inter de tools/fonts; a mesma entrada gera os mesmos bytes.
"""
from __future__ import annotations

import base64
import json
import re
from html import escape
from io import BytesIO
from pathlib import Path
from typing import Any, Dict, Tuple

import resvg_py
import segno
from PIL import Image

ROOT = Path(__file__).resolve().parent.parent
CARD_FILE = ROOT / "card" / "cartao.json"
LOGO_FILE = ROOT / "public" / "assets" / "img" / "logo-c.svg"
FONT_FILES = [str(ROOT / "tools" / "fonts" / name) for name in ("inter-400.ttf", "inter-700.ttf")]

QR_TARGETS = {
    "pt": "public/cartao/qr-cartao",
    "en": "public/en/card/qr-card",
}
VCARD_TARGET = "public/cartao/cgm-ai-marconny.vcf"
OG_TARGETS = {
    "pt": "public/assets/img/og-card.png",
    "en": "public/assets/img/og-card-en.png",
}
TOUCH_ICON_TARGET = "public/assets/img/apple-touch-icon.png"

BG_DARK = "#090d16"
WHITE = "#ffffff"
TEXT = "#eff6ff"
MUTED = "#94a3b8"
BLUE = "#3b82f6"

TAGLINE_FILL = "#dbeafe"
MARK_VIEWBOX = (0.0, 16.0, 330.0, 150.0)

QR_BORDER = 4
QR_PNG_SIZE = 1024
OG_SIZE = (1200, 630)
TOUCH_ICON_SIZE = 180
PHOTO_SIZE = 256
VCARD_LINE_OCTETS = 75


def load_card() -> Dict[str, Any]:
    return json.loads(CARD_FILE.read_text(encoding="utf-8"))


# ---------- vCard ----------

def escape_text(value: str) -> str:
    """Escapa um valor de texto do vCard 3.0 (RFC 2426)."""
    value = value.replace("\r\n", "\n").replace("\r", "\n")
    for char in ("\\", ";", ","):
        value = value.replace(char, "\\" + char)
    return value.replace("\n", "\\n")


def fold_line(line: str) -> str:
    """Dobra a linha em até 75 octetos sem partir um caractere UTF-8."""
    parts = []
    current = ""
    size = 0
    for char in line:
        width = len(char.encode("utf-8"))
        if size + width > VCARD_LINE_OCTETS:
            parts.append(current)
            current, size = " ", 1
        current += char
        size += width
    parts.append(current)
    return "\r\n".join(parts)


def _address_line(address: Dict[str, Any]) -> str:
    # ADR: caixa postal; complemento; rua; cidade; estado; CEP; país.
    # O bairro vai junto da rua: iOS e alguns Android ignoram o complemento.
    street = ", ".join(filter(None, (address["street"], address["locality"])))
    components = ["", "", street, address["city"], address["region"], "", address["country"]]
    return "ADR;TYPE=WORK:" + ";".join(escape_text(part) for part in components)


def _photo_line() -> str:
    encoded = base64.b64encode(_square_mark_png(PHOTO_SIZE, 0.78)).decode("ascii")
    return "PHOTO;ENCODING=b;TYPE=PNG:" + encoded


def build_vcard(card: Dict[str, Any]) -> bytes:
    name = ";".join(escape_text(card[key]) for key in ("family_name", "given_name"))
    lines = [
        "BEGIN:VCARD",
        "VERSION:3.0",
        "FN:" + escape_text(card["name"]),
        "N:" + name + ";;;",
        "ORG:" + escape_text(card["org"]),
        "TITLE:" + escape_text(card["title"]["pt"]),
        "TEL;TYPE=CELL,VOICE:" + card["phone_e164"],
        # Rótulo próprio no iPhone; no Android costuma aparecer como "Celular" ou "Outro".
        "item1.TEL;TYPE=CELL:" + card["whatsapp_e164"],
        "item1.X-ABLabel:WhatsApp",
        "EMAIL;TYPE=INTERNET,WORK:" + card["email"],
        "URL:" + card["site"]["pt"],
        _address_line(card["address"]["br"]),
        _address_line(card["address"]["us"]),
        _photo_line(),
        "END:VCARD",
    ]
    return "".join(fold_line(line) + "\r\n" for line in lines).encode("utf-8")


# ---------- QR ----------

def _make_qr(url: str) -> segno.QRCode:
    return segno.make(url, error="m", boost_error=False, micro=False)


def _save_qr_svg(qr: segno.QRCode, path: Path) -> None:
    buffer = BytesIO()
    qr.save(buffer, kind="svg", border=QR_BORDER, dark=BG_DARK, light=WHITE, omitsize=True)
    path.write_bytes(buffer.getvalue())


def _save_qr_png(qr: segno.QRCode, path: Path) -> None:
    modules = qr.symbol_size(border=QR_BORDER)[0]
    buffer = BytesIO()
    qr.save(buffer, kind="png", scale=QR_PNG_SIZE // modules, border=QR_BORDER,
            dark=BG_DARK, light=WHITE)
    code = Image.open(buffer).convert("RGB")
    # A escala é inteira; a sobra vira zona de silêncio até completar o tamanho.
    canvas = Image.new("RGB", (QR_PNG_SIZE, QR_PNG_SIZE), WHITE)
    offset = (QR_PNG_SIZE - code.width) // 2
    canvas.paste(code, (offset, offset))
    _save_png(canvas, path)


def build_qr(url: str, svg_path: Path, png_path: Path) -> None:
    qr = _make_qr(url)
    _save_qr_svg(qr, svg_path)
    _save_qr_png(qr, png_path)


# ---------- Imagens a partir da logo ----------

def _logo_parts() -> Tuple[Tuple[float, ...], str]:
    """Devolve o viewBox e o conteúdo interno do SVG da logo."""
    svg = LOGO_FILE.read_text(encoding="utf-8")
    match = re.match(r'<svg[^>]*viewBox="([^"]+)"[^>]*>(.*)</svg>\s*$', svg, re.S)
    if match is None:
        raise ValueError("SVG da logo fora do formato esperado: %s" % LOGO_FILE)
    viewbox = tuple(float(value) for value in match.group(1).split())
    return viewbox, match.group(2)


def _mark_content() -> str:
    """Logo sem a linha "inteligência artificial", ilegível em tamanhos de ícone."""
    _, content = _logo_parts()
    return re.sub(r'<path d="[^"]*" fill="%s"/>' % TAGLINE_FILL, "", content)


def _nested_svg(content: str, viewbox: Tuple[float, ...], x: float, y: float, width: float) -> str:
    height = width * viewbox[3] / viewbox[2]
    return ('<svg x="%.2f" y="%.2f" width="%.2f" height="%.2f" viewBox="%s">%s</svg>'
            % (x, y, width, height, " ".join("%g" % v for v in viewbox), content))


def _render(svg: str, size: Tuple[int, int]) -> Image.Image:
    png = resvg_py.svg_to_bytes(svg_string=svg, width=size[0], height=size[1],
                                skip_system_fonts=True, font_files=FONT_FILES)
    return Image.open(BytesIO(bytes(png))).convert("RGB")


def _document(size: Tuple[int, int], body: str) -> str:
    return ('<svg xmlns="http://www.w3.org/2000/svg" width="%d" height="%d" viewBox="0 0 %d %d">'
            '<rect width="100%%" height="100%%" fill="%s"/>%s</svg>'
            % (size[0], size[1], size[0], size[1], BG_DARK, body))


def _square_mark(size: int, ratio: float) -> Image.Image:
    width = size * ratio
    height = width * MARK_VIEWBOX[3] / MARK_VIEWBOX[2]
    mark = _nested_svg(_mark_content(), MARK_VIEWBOX, (size - width) / 2, (size - height) / 2, width)
    return _render(_document((size, size), mark), (size, size))


def _square_mark_png(size: int, ratio: float) -> bytes:
    buffer = BytesIO()
    _square_mark(size, ratio).save(buffer, format="PNG", optimize=True)
    return buffer.getvalue()


def _save_png(image: Image.Image, path: Path) -> None:
    image.save(path, format="PNG", optimize=True)


def build_og_image(card: Dict[str, Any], lang: str, path: Path) -> None:
    width, height = OG_SIZE
    viewbox, content = _logo_parts()
    logo_width = 380
    body = (
        '<defs><radialGradient id="og-glow" cx="50%%" cy="0%%" r="45%%">'
        '<stop offset="0" stop-color="#1d4ed8" stop-opacity=".28"/>'
        '<stop offset="1" stop-color="#1d4ed8" stop-opacity="0"/></radialGradient>'
        '<linearGradient id="og-rule"><stop offset="0" stop-color="%(blue)s" stop-opacity="0"/>'
        '<stop offset=".5" stop-color="%(blue)s"/>'
        '<stop offset="1" stop-color="%(blue)s" stop-opacity="0"/></linearGradient></defs>'
        '<rect width="100%%" height="100%%" fill="url(#og-glow)"/>'
        '%(logo)s'
        '<text x="600" y="400" text-anchor="middle" font-family="Inter" font-weight="700"'
        ' font-size="72" fill="%(text)s">%(name)s</text>'
        '<rect x="440" y="432" width="320" height="3" fill="url(#og-rule)"/>'
        '<text x="600" y="500" text-anchor="middle" font-family="Inter" font-weight="400"'
        ' font-size="40" fill="%(muted)s">%(title)s · %(org)s</text>'
    ) % {
        "blue": BLUE, "text": TEXT, "muted": MUTED,
        "logo": _nested_svg(content, viewbox, (width - logo_width) / 2, 64, logo_width),
        "name": escape(card["name"]), "title": escape(card["title"][lang]),
        "org": escape(card["org"]),
    }
    _save_png(_render(_document(OG_SIZE, body), OG_SIZE), path)


def build_touch_icon(path: Path) -> None:
    _save_png(_square_mark(TOUCH_ICON_SIZE, 0.8), path)


# ---------- Orquestração ----------

def _target(out_root: Path, relative: str) -> Path:
    path = out_root / relative
    path.parent.mkdir(parents=True, exist_ok=True)
    return path


def main(out_root: Path = ROOT) -> None:
    card = load_card()
    _target(out_root, VCARD_TARGET).write_bytes(build_vcard(card))
    for lang, stem in QR_TARGETS.items():
        build_qr(card["card_url"][lang],
                 _target(out_root, stem + ".svg"), _target(out_root, stem + ".png"))
    for lang, target in OG_TARGETS.items():
        build_og_image(card, lang, _target(out_root, target))
    build_touch_icon(_target(out_root, TOUCH_ICON_TARGET))


if __name__ == "__main__":
    main()

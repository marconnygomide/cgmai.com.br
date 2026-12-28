// Interações do site CGM AI: fade de navegação, revelação ao rolar, menu mobile e formulário.
(() => {
  'use strict';

  const reduzMovimento = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const fade = document.getElementById('fade');
  document.documentElement.classList.add('js');

  // Revelação ao rolar
  const revelaveis = document.querySelectorAll('[data-reveal]');
  if (reduzMovimento || !('IntersectionObserver' in window)) {
    revelaveis.forEach((el) => el.classList.add('is-visible'));
  } else {
    const obs = new IntersectionObserver((entradas) => {
      entradas.forEach((e) => {
        if (e.isIntersecting) {
          e.target.classList.add('is-visible');
          obs.unobserve(e.target);
        }
      });
    }, { threshold: 0.12 });
    revelaveis.forEach((el) => obs.observe(el));
  }

  // Ao saltar para uma seção, revela o que estiver nela (evita área vazia após o salto).
  const revelarEm = (alvo) => alvo.querySelectorAll('[data-reveal]').forEach((el) => el.classList.add('is-visible'));

  // Menu mobile
  const botao = document.getElementById('menu-botao');
  const menu = document.getElementById('menu-mobile');
  const fecharMenu = () => {
    if (!menu) return;
    menu.classList.add('hidden');
    botao?.setAttribute('aria-expanded', 'false');
  };
  botao?.addEventListener('click', () => {
    const aberto = !menu.classList.toggle('hidden');
    botao.setAttribute('aria-expanded', String(aberto));
  });

  // Fade de navegação por âncoras
  const irPara = (hash, empilhar) => {
    const alvo = document.getElementById(hash.slice(1));
    if (!alvo) return false;
    const saltar = () => {
      revelarEm(alvo);
      alvo.scrollIntoView({ behavior: 'auto', block: 'start' });
      if (empilhar && location.hash !== hash) history.pushState(null, '', hash);
    };
    if (reduzMovimento || !fade) {
      saltar();
      return true;
    }
    fade.classList.add('ativo');
    window.setTimeout(() => {
      saltar();
      requestAnimationFrame(() => fade.classList.remove('ativo'));
    }, 200);
    // Garantia: o véu nunca fica preso na tela.
    window.setTimeout(() => fade.classList.remove('ativo'), 800);
    return true;
  };

  // Links como ?interesse=platform#contato: na mesma página não há recarga, então a escolha é feita aqui.
  const preSelecionar = (params) => {
    [['interesse', 'servico'], ['ramo', 'ramo']].forEach(([parametro, campo]) => {
      const select = document.getElementById(campo);
      const valor = params.get(parametro);
      if (select && valor && [...select.options].some((o) => o.value === valor)) select.value = valor;
    });
  };

  document.addEventListener('click', (ev) => {
    const link = ev.target.closest('a[href]');
    if (!link) return;
    const url = new URL(link.href, location.href);
    if (url.pathname !== location.pathname || !url.hash || url.hash === '#') return;
    preSelecionar(url.searchParams);
    if (irPara(url.hash, true)) {
      ev.preventDefault();
      fecharMenu();
    }
  });

  window.addEventListener('popstate', () => {
    fade?.classList.remove('ativo');
    if (location.hash) irPara(location.hash, false);
    else window.scrollTo(0, 0);
  });

  // Âncora direta na URL (ex.: /#rag)
  if (location.hash) {
    const alvo = document.getElementById(location.hash.slice(1));
    if (alvo) {
      revelarEm(alvo);
      requestAnimationFrame(() => alvo.scrollIntoView({ block: 'start' }));
    }
  }

  // Formulário de contato via fetch
  const form = document.getElementById('form-contato');
  const status = document.getElementById('form-status');
  const mostrarStatus = (ok, msg) => {
    status.textContent = msg;
    status.className = 'rounded-xl px-4 py-3 text-sm ' + (ok ? 'bg-emerald-500/10 text-emerald-300' : 'bg-red-500/10 text-red-300');
  };
  form?.addEventListener('submit', async (ev) => {
    ev.preventDefault();
    const enviar = form.querySelector('button[type="submit"]');
    form.querySelectorAll('[data-erro]').forEach((p) => { p.textContent = ''; });
    enviar.disabled = true;
    enviar.classList.add('opacity-60');
    try {
      const resp = await fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: { Accept: 'application/json' },
        credentials: 'same-origin',
      });
      const dados = await resp.json();
      mostrarStatus(dados.ok, dados.message);
      Object.entries(dados.errors || {}).forEach(([campo, msg]) => {
        const p = form.querySelector(`[data-erro="${campo}"]`);
        if (p) p.textContent = msg;
      });
      if (dados.ok) form.reset();
    } catch (e) {
      mostrarStatus(false, form.dataset.falha);
    } finally {
      enviar.disabled = false;
      enviar.classList.remove('opacity-60');
    }
  });
})();

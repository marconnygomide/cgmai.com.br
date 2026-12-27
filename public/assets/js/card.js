/* Cartão de visita — compartilhamento nativo e tela acesa com o QR aberto. Sem dependências.
   Sem JS (ou sem suporte), os links seguem normais: wa.me/?text= e #qr. */
(function () {
  'use strict';

  var QR_HASH = '#qr';

  function canonicalUrl() {
    var link = document.querySelector('link[rel="canonical"]');
    return link ? link.href : window.location.href;
  }

  function shareCard(event) {
    var link = event.currentTarget;
    event.preventDefault();
    navigator.share({
      title: document.title,
      text: link.getAttribute('data-share'),
      url: canonicalUrl()
    }).catch(function (error) {
      // InvalidStateError: segundo toque com a folha de compartilhamento ainda aberta.
      if (error && error.name !== 'AbortError' && error.name !== 'InvalidStateError') {
        window.location.href = link.href;
      }
    });
  }

  function setupShare() {
    if (typeof navigator.share !== 'function') {
      return;
    }
    var links = document.querySelectorAll('[data-share]');
    for (var i = 0; i < links.length; i++) {
      links[i].addEventListener('click', shareCard);
    }
  }

  var wakeLock = null;

  function qrIsOpen() {
    return window.location.hash === QR_HASH && document.visibilityState === 'visible';
  }

  function releaseWakeLock() {
    if (wakeLock) {
      wakeLock.release().catch(function () {});
      wakeLock = null;
    }
  }

  function requestWakeLock() {
    if (wakeLock || !('wakeLock' in navigator)) {
      return;
    }
    navigator.wakeLock.request('screen').then(function (lock) {
      wakeLock = lock;
      lock.addEventListener('release', function () {
        if (wakeLock === lock) {
          wakeLock = null;
        }
      });
      if (!qrIsOpen()) {
        releaseWakeLock();
      }
    }).catch(function () {});
  }

  function syncWakeLock() {
    if (qrIsOpen()) {
      requestWakeLock();
    } else {
      releaseWakeLock();
    }
  }

  setupShare();
  window.addEventListener('hashchange', syncWakeLock);
  document.addEventListener('visibilitychange', syncWakeLock);
  syncWakeLock();
})();

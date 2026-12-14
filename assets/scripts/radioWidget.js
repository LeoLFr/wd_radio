document.addEventListener('turbo:before-render', (e) => {
  e.detail.newBody.querySelector('#radio-widget')?.setAttribute('data-turbo-permanent', '');
});

document.addEventListener('DOMContentLoaded', () => {

  const widget = document.getElementById('radio-widget');
  if (!widget || widget.dataset.pret) return;
  widget.dataset.pret = 'oui';
  widget.setAttribute('data-turbo-permanent', '');

  const handle = document.getElementById('radio-handle');
  const playBtn = document.getElementById('radio-play');
  const iconPlay = document.getElementById('radio-icon-play');
  const iconPause = document.getElementById('radio-icon-pause');
  const dot = document.getElementById('radio-dot');
  const volume = document.getElementById('radio-volume');

  const fallbackUrl = 'https://start-witfm.ice.infomaniak.ch/start-witfm-high.mp3';
  const streamUrl = widget.dataset.stream || fallbackUrl;

  const titre = document.getElementById('radio-title');
  const titreUrl = widget.dataset.titreUrl;

  window.wdAudio = window.wdAudio || new Audio();
  const audio = window.wdAudio;

  let isPlaying = false;

  // localStorage = petite mémoire du navigateur qui survit au changement de page
  function lire(cle) {
    try { return localStorage.getItem(cle); } catch (e) { return null; }
  }
  function garder(cle, valeur) {
    try { localStorage.setItem(cle, valeur); } catch (e) {}
  }

  function updateUI() {
    iconPlay.toggleAttribute('hidden', isPlaying);
    iconPause.toggleAttribute('hidden', !isPlaying);

    dot.classList.toggle('opacity-40', !isPlaying);
    dot.classList.toggle('animate-pulse', isPlaying);
  }

  function jouer() {
    isPlaying = true;
    updateUI();

    // On recharge le flux à chaque lecture pour revenir au direct
    audio.src = streamUrl;
    audio.play().catch((error) => {
      // AbortError = on a mis pause avant que ça démarre, c'est normal
      if (error.name === 'AbortError') return;

      isPlaying = false;
      updateUI();

      // Le navigateur bloque la lecture automatique : on repart au premier clic
      if (error.name === 'NotAllowedError') {
        document.addEventListener('click', reprendre);
      } else {
        console.error('Impossible de lire la radio :', error);
      }
    });
  }

  function arreter() {
    isPlaying = false;
    updateUI();
    audio.pause();
    audio.removeAttribute('src');
    audio.load(); // coupe le téléchargement du flux
  }

  function reprendre(e) {
    document.removeEventListener('click', reprendre);
    // Si le clic est sur le bouton lecture, le bouton s'en occupe déjà
    if (playBtn.contains(e.target) || isPlaying) return;
    jouer();
  }

  playBtn.addEventListener('click', () => {
    document.removeEventListener('click', reprendre);
    if (isPlaying) {
      arreter();
    } else {
      jouer();
    }
    garder('radio-joue', isPlaying);
  });

  updateUI();

  function updateVolume() {
    audio.volume = Number(volume.value);
    volume.style.setProperty('--vol', volume.value * 100 + '%');
    garder('radio-volume', volume.value);
  }

  // On remet le volume choisi sur la page d'avant
  volume.value = lire('radio-volume') ?? volume.value;
  volume.addEventListener('input', updateVolume);
  updateVolume();

  // Si la radio jouait sur la page d'avant, on la repart
  if (audio.getAttribute('src') && !audio.paused) {
    // Elle joue déjà : on met juste les boutons à jour, sans la relancer
    isPlaying = true;
    updateUI();
  } else if (lire('radio-joue') === 'true') {
    jouer();
  }

  // Titre en cours, demandé à WordPress toutes les 20 secondes
  async function majTitre() {
    if (!titre || !titreUrl) return;
    try {
      const reponse = await fetch(titreUrl);
      const data = await reponse.json();
      titre.textContent = data.titre || 'WIT FM en direct';
    } catch (e) {
      titre.textContent = 'WIT FM en direct';
    }
  }

  majTitre();
  clearInterval(window.wdMinuterie);
  window.wdMinuterie = setInterval(majTitre, 20000);

  const isDesktop = () => window.matchMedia('(min-width: 1024px)').matches;

  let isDragging = false;
  let offsetX = 0;
  let offsetY = 0;

  handle?.addEventListener('pointerdown', (e) => {
    if (!isDesktop()) return;
    isDragging = true;

    const rect = widget.getBoundingClientRect();
    offsetX = e.clientX - rect.left;
    offsetY = e.clientY - rect.top;

    widget.style.left = rect.left + 'px';
    widget.style.top = rect.top + 'px';
    widget.style.right = 'auto';
    widget.style.bottom = 'auto';

    handle.setPointerCapture(e.pointerId);
  });

  handle?.addEventListener('pointermove', (e) => {
    if (!isDragging) return;

    let x = e.clientX - offsetX;
    let y = e.clientY - offsetY;

    x = Math.max(0, Math.min(x, window.innerWidth - widget.offsetWidth));
    y = Math.max(0, Math.min(y, window.innerHeight - widget.offsetHeight));

    widget.style.left = x + 'px';
    widget.style.top = y + 'px';
  });

  function stopDragging() {
    if (!isDragging) return;
    isDragging = false;
    garder('radio-x', widget.style.left);
    garder('radio-y', widget.style.top);
  }
  handle?.addEventListener('pointerup', stopDragging);
  handle?.addEventListener('pointercancel', stopDragging);

  if (isDesktop() && lire('radio-x')) {
    widget.style.left = lire('radio-x');
    widget.style.top = lire('radio-y');
    widget.style.right = 'auto';
    widget.style.bottom = 'auto';
  }

  window.addEventListener('resize', () => {
    if (!isDesktop()) {
      widget.style.left = '';
      widget.style.top = '';
      widget.style.right = '';
      widget.style.bottom = '';
      return;
    }

    if (widget.style.left) {
      const x = Math.min(parseFloat(widget.style.left), window.innerWidth - widget.offsetWidth);
      const y = Math.min(parseFloat(widget.style.top), window.innerHeight - widget.offsetHeight);
      widget.style.left = Math.max(0, x) + 'px';
      widget.style.top = Math.max(0, y) + 'px';
    }
  });

  window.dispatchEvent(new Event('resize'));
});
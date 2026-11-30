document.addEventListener('DOMContentLoaded', () => {

  const widget = document.getElementById('radio-widget');
  if (!widget) return;

  const handle = document.getElementById('radio-handle');
  const playBtn = document.getElementById('radio-play');
  const iconPlay = document.getElementById('radio-icon-play');
  const iconPause = document.getElementById('radio-icon-pause');
  const dot = document.getElementById('radio-dot');
  const volume = document.getElementById('radio-volume');
  const streamUrl = widget.dataset.stream;

  const audio = new Audio();

  let isPlaying = false;

  function updateUI() {
    iconPlay.toggleAttribute('hidden', isPlaying);
    iconPause.toggleAttribute('hidden', !isPlaying);

    dot.classList.toggle('opacity-40', !isPlaying);
    dot.classList.toggle('animate-pulse', isPlaying);
  }

  playBtn.addEventListener('click', () => {
    isPlaying = !isPlaying;
    updateUI();

    if (!streamUrl) return;

    if (isPlaying) {
      audio.src = streamUrl;
      audio.play();
    } else {
      audio.pause();
      audio.removeAttribute('src');
      audio.load();
    }
  });

  updateUI();

  function updateVolume() {
    audio.volume = Number(volume.value);
    volume.style.setProperty('--vol', volume.value * 100 + '%');
  }

  volume.addEventListener('input', updateVolume);
  updateVolume();

  const isDesktop = () => window.matchMedia('(min-width: 1024px)').matches;

  let isDragging = false;
  let offsetX = 0;
  let offsetY = 0;

  handle.addEventListener('pointerdown', (e) => {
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

  handle.addEventListener('pointermove', (e) => {
    if (!isDragging) return;

    let x = e.clientX - offsetX;
    let y = e.clientY - offsetY;

    x = Math.max(0, Math.min(x, window.innerWidth - widget.offsetWidth));
    y = Math.max(0, Math.min(y, window.innerHeight - widget.offsetHeight));

    widget.style.left = x + 'px';
    widget.style.top = y + 'px';
  });

  function stopDragging() {
    isDragging = false;
  }
  handle.addEventListener('pointerup', stopDragging);
  handle.addEventListener('pointercancel', stopDragging);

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
});
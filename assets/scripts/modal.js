document.addEventListener('DOMContentLoaded', () => {
    const carte = document.getElementById('carte-membre');
    if (!carte) return;

    const carteContent = carte.querySelector('.carte-content');
    const carteNom = carte.querySelector('#carte-nom');
    const cartePoste = carte.querySelector('.carte-poste');
    const carteDesc = carte.querySelector('.carte-description');
    let lastFocused = null;
    let scrollPosition = 0;

    const ouvrirCarte = (index) => {
        const data = document.querySelector(`[data-member-content="${index}"]`);
        if (!data) return;

        carteNom.textContent = data.dataset.nom || '';
        cartePoste.textContent = data.dataset.poste || '';
        carteDesc.innerHTML = data.innerHTML;

        lastFocused = document.activeElement;

        carte.classList.remove('invisible', 'pointer-events-none', 'opacity-0');
        if (carteContent) carteContent.classList.remove('scale-95');
        requestAnimationFrame(() => {
            carte.classList.add('opacity-100');
            if (carteContent) carteContent.classList.add('scale-100');
        });

        if (carteContent) carteContent.querySelector('[data-carte-close]').focus();

        scrollPosition = window.scrollY;

        document.body.classList.add('fixed', 'w-full', 'overflow-hidden');
        document.body.style.top = `-${scrollPosition}px`;
    };

    const fermerCarte = () => {
        carte.classList.remove('opacity-100');
        carte.classList.add('opacity-0');

        if (carteContent) {
            carteContent.classList.remove('scale-100');
            carteContent.classList.add('scale-95');
        }

        document.body.classList.remove('fixed', 'w-full', 'overflow-hidden');
        document.body.style.top = '';

        window.scrollTo(0, scrollPosition);

        if (lastFocused) lastFocused.focus();

        setTimeout(() => {
            carte.classList.add('invisible', 'pointer-events-none');
        }, 300);
    };

    document.querySelectorAll('.voir-plus').forEach((btn) => {
        btn.addEventListener('click', () => ouvrirCarte(btn.dataset.member));
    });

    carte.querySelectorAll('[data-carte-close]').forEach((el) => {
        el.addEventListener('click', fermerCarte);
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !carte.classList.contains('opacity-0')) fermerCarte();
    });
});
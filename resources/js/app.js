import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Pastikan Alpine hanya diinisialisasi satu kali setelah DOM siap.
const startAlpine = () => {
    if (!window.__animalFriendsAlpineStarted) {
        window.__animalFriendsAlpineStarted = true;
        Alpine.start();
    }
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', startAlpine, { once: true });
} else {
    startAlpine();
}

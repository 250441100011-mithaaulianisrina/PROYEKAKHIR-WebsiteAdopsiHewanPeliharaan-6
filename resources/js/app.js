import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Pastikan Alpine hanya diinisialisasi satu kali.
if (!window.__animalFriendsAlpineStarted) {
    window.__animalFriendsAlpineStarted = true;
    Alpine.start();
}

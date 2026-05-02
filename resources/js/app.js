import './bootstrap';

// Only load Alpine if Livewire hasn't already provided it
if (!window.Alpine) {
    import('alpinejs').then(Alpine => {
        window.Alpine = Alpine.default;
        window.Alpine.start();
    });
}

import './bootstrap';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

window.L = L;

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        const swMeta = document.querySelector('meta[name="sw-url"]');
        const swUrl = swMeta ? swMeta.content : '/sw.js';
        navigator.serviceWorker.register(swUrl).catch(() => {});
    });
}

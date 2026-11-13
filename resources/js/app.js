// import './bootstrap';
import '@fortawesome/fontawesome-free/css/all.min.css';
import persist from '@alpinejs/persist';
import Alpine from 'alpinejs';
import './modelo-3d';
import './sortable';

Alpine.plugin([persist, focus]);

window.Alpine = Alpine;

Alpine.start();

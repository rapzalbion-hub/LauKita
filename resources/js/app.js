import './bootstrap';
import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import Chart from 'chart.js/auto';
import { initHomeAnimations } from './home-animations';
import { registerChecklistHelpers } from './realtime-checklists';

window.Alpine = Alpine;
window.Chart = Chart;

registerChecklistHelpers();

Alpine.plugin(collapse);
Alpine.start();

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initHomeAnimations);
} else {
    initHomeAnimations();
}

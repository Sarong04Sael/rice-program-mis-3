// Chart.js default global config
import { Chart, registerables } from 'chart.js';
Chart.register(...registerables);

// Make Chart available globally for Blade views
window.Chart = Chart;
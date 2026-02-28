import './bootstrap';

import Alpine from 'alpinejs';
import aiInsights from './components/ai-insights';

// --- Añade esto para Chart.js ---
import { 
    Chart, 
    LineController, 
    LineElement, 
    PointElement, 
    LinearScale, 
    Title, 
    CategoryScale, 
    Tooltip, 
    Filler,
    Legend
} from 'chart.js';

// Registramos los componentes que usaremos
Chart.register(
    LineController, 
    LineElement, 
    PointElement, 
    LinearScale, 
    Title, 
    CategoryScale, 
    Tooltip, 
    Filler,
    Legend
);

Alpine.data('aiInsights', aiInsights);

window.Chart = Chart;
window.Alpine = Alpine;

Alpine.start();

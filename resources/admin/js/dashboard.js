import ApexCharts from 'apexcharts';
import { Chart, registerables } from 'chart.js';

Chart.register(...registerables);

window.ApexCharts = ApexCharts;
window.Chart = Chart;

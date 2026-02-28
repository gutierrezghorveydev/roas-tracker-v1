@props(['data'])

<div class="p-6 bg-white dark:bg-gray-900 rounded-xl border border-gray-100 dark:border-gray-800 shadow-sm">
    <script>
        console.log("Datos para el gráfico:", @json($data));
    </script>

    <div class="h-64 w-full" style="min-height: 250px;">
        <canvas id="roasChart"></canvas>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const canvas = document.getElementById('roasChart');
        if (!canvas) return;

        const ctx = canvas.getContext('2d');

        // 🎨 Creamos un degradado dinámico (Indigo a Transparente)
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(79, 70, 229, 0.4)'); // Indigo-600 con opacidad
        gradient.addColorStop(1, 'rgba(79, 70, 229, 0)'); // Desvanecimiento total

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($data['labels']),
                datasets: [{
                    label: 'Ingresos (Revenue)',
                    data: @json($data['revenue']),
                    fill: true,
                    backgroundColor: gradient, // Aplicamos el degradado
                    borderColor: '#4f46e5', // Indigo sólido
                    borderWidth: 3,
                    tension: 0.4, // Curvatura estilo Apple/Moderno
                    pointRadius: 2, // Puntos sutiles
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#4f46e5',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                // 💡 Eliminamos cualquier color de fondo forzado
                backgroundColor: 'transparent',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        titleFont: {
                            size: 13
                        },
                        bodyFont: {
                            size: 13
                        },
                        padding: 12,
                        cornerRadius: 8,
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            // Color adaptativo: Slate-400 funciona bien en claro y oscuro
                            color: '#94a3b8',
                            font: {
                                size: 11
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            // Líneas de guía muy sutiles
                            color: 'rgba(148, 163, 184, 0.1)',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#94a3b8',
                            font: {
                                size: 11
                            },
                            callback: (value) => '$' + value
                        }
                    }
                }
            }
        });
    });
</script>
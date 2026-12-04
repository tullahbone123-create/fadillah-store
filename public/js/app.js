
const chartData = window.salesChartData || {};

const canvas = document.getElementById('salesChart');
const emptyMessage = document.getElementById('chartEmpty');

if (canvas && emptyMessage && typeof Chart !== 'undefined') {
    let salesChart = null;

    function formatRupiah(value) {
        return 'Rp ' + Number(value).toLocaleString('id-ID');
    }

    function showChart(period) {
        const rows = chartData[period] || [];

        const labels = rows.map(row => row.label);
        const values = rows.map(row => Number(row.total));

        const hasData = values.some(value => value > 0);

        emptyMessage.style.display = hasData ? 'none' : 'block';
        canvas.style.display = hasData ? 'block' : 'none';

        if (salesChart) {
            salesChart.destroy();
        }

        if (!hasData) return;

        salesChart = new Chart(canvas, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Penjualan',
                    data: values,
                    borderColor: '#526f91',
                    backgroundColor: 'rgba(82, 111, 145, 0.12)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.3,
                    pointRadius: 3,
                    pointBackgroundColor: '#526f91'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return formatRupiah(context.raw);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + Number(value).toLocaleString('id-ID');
                            }
                        },
                        grid: { color: '#edf0f4' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }

    document.querySelectorAll('.period-button').forEach(button => {
        button.addEventListener('click', function() {
            document.querySelectorAll('.period-button').forEach(item => {
                item.classList.remove('active');
            });

            this.classList.add('active');
            showChart(this.dataset.period);
        });
    });

    showChart('daily');
}

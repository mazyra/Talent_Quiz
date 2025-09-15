@props(['results' => [], 'quizId' => null])

<div class="mt-12 w-4/5 lg:w-3/5 mx-auto">
    <h4 class="text-lg sm:text-xl md:text-2xl font-extrabold text-white mb-8 p-3 rounded-lg bg-[#04CCCC] text-center">
        📈 نمودار گرافیکی استعدادها
    </h4>
    <canvas id="resultChart" class="w-full" style="height:300px;"></canvas>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const chartContainer = document.getElementById('resultChart');
    if(!chartContainer) return;

    const ctx = chartContainer.getContext('2d');

    // داده‌ها
    const rawResults = @json($results ?? []);
    const quizId = @json($quizId ?? 0);

    console.log('Chart Data:', rawResults, 'Quiz ID:', quizId);

    // لیبل‌ها و نمره‌ها
    const labels = Object.keys(rawResults).filter(k => k !== 'type');
    const scores = labels.map(k => {
        const data = rawResults[k];
        return (data && data.score !== undefined) ? data.score : 0;
    });

    // حداکثر مقدار Y
    const maxScore = quizId == 4 ? 100 : 20;

    // اگر هیچ label یا score نیست، یک پیام نشان بده
    if(labels.length === 0 || scores.length === 0) {
        chartContainer.parentElement.insertAdjacentHTML('beforeend', '<p class="text-red-600 mt-4 text-center font-bold">⚠️ داده‌ای برای نمودار موجود نیست.</p>');
        return;
    }

    // ایجاد نمودار
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'امتیاز',
                data: scores,
                backgroundColor: [
                    '#ff6b6b', '#feca57', '#1dd1a1', '#54a0ff', '#5f27cd',
                    '#00d2d3', '#ff9ff3', '#48dbfb', '#a29bfe', '#fd79a8'
                ],
                borderRadius: 12,
                borderWidth: 2,
                borderColor: '#fff',
                barThickness: 24,
            }]
        },
        options: {
            responsive: true,
            animation: { duration: 1800, easing: 'easeOutQuart' },
            scales: {
                y: {
                    beginAtZero: true,
                    max: maxScore,
                    ticks: {
                        stepSize: quizId == 4 ? 20 : 5,
                        color:'#111',
                        font: { size:12, weight:'bold', family:'Vazirmatn' }
                    }
                },
                x: {
                    ticks: {
                        color:'#111',
                        font: { size:11, weight:'bold', family:'Vazirmatn' }
                    }
                }
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `امتیاز: ${context.raw}`;
                        }
                    }
                }
            }
        }
    });
});
</script>

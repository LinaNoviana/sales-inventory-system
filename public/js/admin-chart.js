document.addEventListener("DOMContentLoaded", function () {
    
    const revenueChartEl = document.getElementById('revenueChart');
    const categoryChartEl = document.getElementById('salesCategoryChart');

    // ==========================================
    // 1. CONFIG REVENUE CHART (Bar Chart)
    // ==========================================
    if (revenueChartEl) {
        const ctxRevenue = revenueChartEl.getContext('2d');
        new Chart(ctxRevenue, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Revenue',
                    // Data dalam Ribuan (Contoh: 12000 = Rp 12 Juta, 40000 = Rp 40 Juta)
                    data: [12000, 19000, 15000, 25000, 22000, 30000, 28000, 35000, 32000, 37802, 40000, 38000],
                    backgroundColor: '#ffa40a',
                    borderRadius: 4,
                    barThickness: 12
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { 
                        grid: { display: false }, 
                        ticks: { color: '#878a99', font: { size: 11 } }
                    },
                    y: { 
                        grid: { color: '#e9ebec', borderDash: [5, 5] }, 
                        ticks: { 
                            color: '#878a99', font: { size: 11 },
                            // FORMAT RUPIAH (Juta)
                            callback: function(value) { 
                                // value 40000 => "Rp 40jt"
                                return 'Rp ' + (value / 1000) + 'jt'; 
                            } 
                        },
                        border: { display: false } 
                    }
                }
            }
        });
    }

    // ==========================================
    // 2. CONFIG SALES CATEGORY CHART (Doughnut Chart)
    // ==========================================
    if (categoryChartEl) {
        const ctxCategory = categoryChartEl.getContext('2d');
        new Chart(ctxCategory, {
            type: 'doughnut',
            data: {
                labels: ['Coffee Beans', 'Ground Coffee'], 
                datasets: [{
                    data: [65, 35], 
                    backgroundColor: ['#ffa40a', '#28a745'], 
                    borderWidth: 0,
                    cutout: '75%' 
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                animation: { animateScale: true, animateRotate: true }
            }
        });
    }

});
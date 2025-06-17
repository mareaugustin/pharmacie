document.addEventListener('DOMContentLoaded', function() {
    // Graphique des produits par catégorie (Bar Chart)
    const produitsCtx = document.getElementById('produitsChart');
    if (produitsCtx && produitsCtx.dataset.labels && produitsCtx.dataset.values) {
        try {
            new Chart(produitsCtx.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: JSON.parse(produitsCtx.dataset.labels),
                    datasets: [{
                        label: 'Nombre de produits',
                        data: JSON.parse(produitsCtx.dataset.values),
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.7)',
                            'rgba(54, 162, 235, 0.7)',
                            'rgba(255, 206, 86, 0.7)',
                            'rgba(75, 192, 192, 0.7)',
                            'rgba(153, 102, 255, 0.7)',
                            'rgba(255, 159, 64, 0.7)'
                        ],
                        borderColor: [
                            'rgba(255, 99, 132, 1)',
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 206, 86, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(153, 102, 255, 1)',
                            'rgba(255, 159, 64, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        } catch (e) {
            console.error("Erreur création graphique produits:", e);
        }
    }



    // Graphique des achats
    const achatsCtx = document.getElementById('achatsChart');
    if (achatsCtx && achatsCtx.dataset.labels && achatsCtx.dataset.values) {
        try {
            new Chart(achatsCtx.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: JSON.parse(achatsCtx.dataset.labels),
                    datasets: [{
                        label: 'Quantité',
                        data: JSON.parse(achatsCtx.dataset.values),
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.7)',
                            'rgba(54, 162, 235, 0.7)',
                            'rgba(255, 206, 86, 0.7)',
                            'rgba(75, 192, 192, 0.7)',
                            'rgba(153, 102, 255, 0.7)',
                            'rgba(255, 159, 64, 0.7)'
                        ],
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        } catch (e) {
            console.error("Erreur création graphique des achats:", e);
        }
    }


    const achats2Ctx = document.getElementById('achatsChart2');
    if (achats2Ctx && achats2Ctx.dataset.labels && achats2Ctx.dataset.values) {
        try {
            new Chart(achats2Ctx.getContext('2d'), {
                type: 'pie',
                data: {
                    labels: JSON.parse(achats2Ctx.dataset.labels),
                    datasets: [{
                        label: 'Nombre d\'achats',
                        data: JSON.parse(achats2Ctx.dataset.values),
                        backgroundColor: [
                            'rgba(153, 102, 255, 0.7)',
                            'rgba(255, 159, 64, 0.7)',
                            'rgba(255, 99, 132, 0.7)',
                            'rgba(54, 162, 235, 0.7)',
                            'rgba(255, 206, 86, 0.7)',
                            'rgba(75, 192, 192, 0.7)'
                        ],
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        } catch (e) {
            console.error("Erreur création graphique des achats:", e);
        }
    }
});
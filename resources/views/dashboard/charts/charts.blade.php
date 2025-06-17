<!-- <div id="ventesChart" 
     data-labels="{{ json_encode($stats['labels_ventes']) }}"
     data-values="{{ json_encode($stats['data_ventes']) }}">
</div>

<div id="produitsChart"
     data-labels="{{ json_encode($stats['labels_produits']) }}"
     data-values="{{ json_encode($stats['data_produits']) }}">
</div>

<script>
    // Graphique des ventes
    const ventesCtx = document.getElementById('ventesChart').getContext('2d');
    new Chart(ventesCtx, {
        type: 'line',
        data: {
            labels: JSON.parse(el.dataset.labels),
            datasets: [{
                labels: 'Ventes mensuelles',
                data: JSON.parse(el.dataset.values),
                borderColor: 'rgb(75, 192, 192)',
                tension: 0.1
            }]
        }
    });

    // Graphique des produits
    const produitsCtx = document.getElementById('produitsChart').getContext('2d');
    new Chart(produitsCtx, {
        type: 'doughnut',
        data: {
            labels: JSON.parse(el.dataset.labels),
            datasets: [{
                data: JSON.parse(el.dataset.values),
                backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF']
            }]
        }
    });
</script> -->
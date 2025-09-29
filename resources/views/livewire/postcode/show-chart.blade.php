<div wire:ignore>


    <div class="row">
        <div class="col-1"></div>
        <div class="col-10">
            <div>
                <canvas id="showCityBarChart"></canvas>
            </div>
        </div>
        <div class="col-1"></div>
    </div>



</div>


@assets
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endassets


@script
    <script>
        const ctx = document.getElementById('showCityBarChart');

        let cities = @json($cities);
        let labels = @json($cities->pluck('city'));
        let data = @json($cities->pluck('total'));
        console.log(cities);

        const colors = [
            '#4e79a7', '#f28e2b', '#e15759', '#76b7b2', '#59a14f',
            '#edc949', '#af7aa1', '#ff9da7', '#9c755f', '#bab0ab'
        ];

        let backgroundColors = labels.map(() =>
            `hsl(${Math.floor(Math.random() * 360)}, 70%, 50%)`
        );


        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels, //['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
                datasets: [{
                    label: '# of Votes',
                    data: data, //[12, 19, 3, 5, 2, 3],
                    borderWidth: 1,
                    backgroundColor: backgroundColors, // ✅ inside dataset,
                }]
            },
            options: {
                indexAxis: 'y',
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            font: {
                                size: 12,
                                weight: '700'
                            }
                        }
                    }
                },
                colors: {
                    enabled: true
                },
                responsive: true,
                maintainAspectRatio: false // 👈 important to allow full height

            },

        });
    </script>
@endscript

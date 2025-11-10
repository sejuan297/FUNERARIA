<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="font-semibold mb-4">Contratos por mes (últimos 12 meses)</h3>
                    <canvas id="contractsChart" height="110"></canvas>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        (async function(){
            try {
                const res = await fetch("{{ route('api.contracts.monthly') }}", { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                const data = await res.json();
                const ctx = document.getElementById('contractsChart').getContext('2d');
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.labels,
                        datasets: [{
                            label: 'Contratos',
                            data: data.values,
                            backgroundColor: 'rgba(59,130,246,0.5)',
                            borderColor: 'rgba(59,130,246,1)',
                            borderWidth: 1,
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: { beginAtZero: true, precision: 0 }
                        }
                    }
                });
            } catch (e) {
                console.error(e);
            }
        })();
    </script>
</x-app-layout>

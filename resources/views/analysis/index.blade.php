<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analisis Kompleksitas Algoritma</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-6xl mx-auto bg-white p-8 rounded-xl shadow-md">
        <h1 class="text-2xl font-bold mb-2 text-center">Analisis Pola Belanja Online</h1>
        <p class="text-gray-600 text-center mb-8">Perbandingan Efisiensi Algoritma Iteratif vs Rekursif</p>

        <div class="mb-10 overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="p-3 border">Ukuran Input (N)</th>
                        <th class="p-3 border">Waktu Iteratif (ms)</th>
                        <th class="p-3 border">Waktu Rekursif (ms)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($testResults as $result)
                    <tr>
                        <td class="p-3 border">{{ $result['size'] }}</td>
                        <td class="p-3 border">{{ number_format($result['iterative_time'], 4) }} ms</td>
                        <td class="p-3 border">{{ number_format($result['recursive_time'], 4) }} ms</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="bg-gray-50 p-5 rounded-lg border">
            <canvas id="complexityChart"></canvas>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('complexityChart').getContext('2d');
        const results = @json($testResults);

        const labels = results.map(r => r.size);
        const iterativeData = results.map(r => r.iterative_time);
        const recursiveData = results.map(r => r.recursive_time);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Iteratif (O(N))',
                        data: iterativeData,
                        borderColor: 'rgb(59, 130, 246)',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        fill: true,
                        tension: 0.3
                    },
                    {
                        label: 'Rekursif (O(N log N))',
                        data: recursiveData,
                        borderColor: 'rgb(239, 68, 68)',
                        backgroundColor: 'rgba(239, 68, 68, 0.1)',
                        fill: true,
                        tension: 0.3
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    title: {
                        display: true,
                        text: 'Grafik Running Time: Iteratif vs Rekursif'
                    }
                },
                scales: {
                    x: { title: { display: true, text: 'Jumlah Data (N)' } },
                    y: { title: { display: true, text: 'Waktu (Milidetik)' } }
                }
            }
        });
    </script>
</body>
</html>

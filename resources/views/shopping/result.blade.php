<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Analisis Promo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="bg-orange-50 min-h-screen p-8">
    <div class="max-w-6xl mx-auto space-y-8">

        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Insight Hasil Promo</h1>
                <p class="text-gray-500">Total data dianalisis: <strong>{{ $n }}</strong> transaksi.</p>
            </div>
            <a href="{{ route('shopping.index') }}"
                class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-xl shadow-lg transition">Analisis
                Lagi</a>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="md:col-span-1 bg-white p-6 rounded-3xl shadow-sm border border-orange-100">
                <h3 class="text-lg font-semibold mb-4 text-orange-600 border-b pb-2">Detail Per Kategori</h3>
                <div class="overflow-y-auto max-h-[400px]">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-gray-400 text-sm italic">
                                <th class="py-2">Kategori</th>
                                <th class="py-2 text-right">Total (Rp)</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700">
                            @foreach($polaData as $cat => $price)
                                <tr class="border-b border-gray-50 hover:bg-orange-50 transition">
                                    <td class="py-3 font-medium">{{ $cat }}</td>
                                    <td class="py-3 text-right font-bold text-orange-600">
                                        IDR {{ number_format($price, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="md:col-span-2 space-y-8">
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-orange-100">
                    <h3 class="text-lg font-semibold mb-6 text-orange-600">Visualisasi 5 Kategori Terpopuler</h3>
                    <canvas id="categoryChart" height="150"></canvas>
                </div>

                <div
                    class="bg-orange-100 p-8 rounded-3xl border-2 border-orange-400 relative overflow-hidden shadow-sm">
                    <div class="relative z-10">
                        <div class="flex items-center gap-2 mb-2">
                            <h3 class="text-xl font-bold text-orange-600">Kesimpulan Analisis</h3>
                        </div>
                        <p class="text-gray-700 leading-relaxed">
                            Berdasarkan data yang diunggah, kategori <span
                                class="font-bold text-orange-600 underline">{{ array_key_first($topCategories) }}</span>
                            merupakan yang paling mendominasi transaksi selama periode promo ini.
                            Hal ini menunjukkan minat beli yang sangat tinggi pada kategori tersebut, sehingga
                            disarankan untuk melakukan optimalisasi stok atau strategi pemasaran yang lebih agresif pada
                            kategori ini.
                        </p>
                    </div>

                    <div class="absolute -bottom-6 -right-6 w-24 h-24 bg-orange-200 rounded-full opacity-30"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('categoryChart').getContext('2d');
        const dataCategories = @json($topCategories);

        const colors = [
            'rgba(167, 230, 210, 0.7)',
            'rgba(162, 210, 255, 0.7)',
            'rgba(255, 229, 167, 0.7)',
            'rgba(255, 203, 203, 0.7)',
            'rgba(225, 188, 232, 0.7)',
            'rgba(203, 210, 217, 0.7)'
        ];

        const borderColors = [
            'rgba(129, 212, 189, 1)',
            'rgba(138, 190, 245, 1)',
            'rgba(240, 210, 140, 1)',
            'rgba(245, 170, 170, 1)',
            'rgba(200, 160, 210, 1)',
            'rgba(175, 185, 195, 1)'
        ];

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: Object.keys(dataCategories),
                datasets: [{
                    label: 'Total Penjualan (Rp)',
                    data: Object.values(dataCategories),
                    backgroundColor: colors.slice(0, Object.keys(dataCategories).length),
                    borderColor: borderColors.slice(0, Object.keys(dataCategories).length),
                    borderWidth: 2,
                    borderRadius: 12,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0, 0, 0, 0.05)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    </script>
</body>

</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dealytics</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-image: linear-gradient(rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.9)),
                url('https://www.transparenttextures.com/patterns/cubes.png');/
        }

        .loader {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #ffffff;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
            display: inline-block;
            margin-right: 10px;
            vertical-align: middle;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .hidden {
            display: none;
        }
    </style>
</head>

<body class="bg-orange-50 min-h-screen flex items-center justify-center p-6 relative">

    <div class="absolute inset-0 z-0 opacity-10 pointer-events-none">
        <img src="https://images.unsplash.com/photo-1528698827591-e19ccd7bc23d?q=80&w=876&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
            alt="Background" class="w-full h-full object-cover">
    </div>

    <div
        class="relative z-10 max-w-4xl w-full grid md:grid-cols-2 bg-white rounded-3xl shadow-2xl overflow-hidden border border-orange-100">

        <div class="bg-orange-500 p-10 text-white flex flex-col justify-center relative overflow-hidden">
            <div class="absolute -top-10 -left-10 w-40 h-40 bg-orange-400 rounded-full opacity-50"></div>

            <div class="relative z-10">
                <h1 class="text-4xl font-bold mb-4">Dealytics</h1>
                <p class="text-orange-100 text-lg mb-6">Selamat Datang!<br>Siap melihat pola belanja online paling hits
                    hari
                    ini? Yuk,
                    analisis data promomu sekarang.</p>
                <div class="bg-orange-400 p-4 rounded-2xl text-sm border border-orange-300 shadow-inner">
                    <p>
                    <div class="flex mb-1 gap-2 items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-exclamation-circle" viewBox="0 0 16 16">
                            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />
                            <path
                                d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0M7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0z" />
                        </svg> <strong>Tips</strong>
                    </div> Gunakan data CSV agar analisis lebih cepat dan akurat!
                    </p>
                </div>
            </div>
        </div>

        <div class="p-10 flex flex-col justify-center bg-white">
            <h2 class="text-2xl font-semibold text-gray-800 mb-6 text-center">Mulai Analisis</h2>

            <a href="{{ route('shopping.template') }}"
                class="flex items-center justify-center gap-2 border-2 border-orange-500 text-orange-500 py-3 px-6 rounded-2xl font-semibold hover:bg-orange-50 transition mb-6 group">
                <span class="group-hover:bounce">
                </span> Download Format CSV
            </a>

            <div class="relative flex py-4 items-center">
                <div class="flex-grow border-t border-gray-100"></div>
                <span class="flex-shrink mx-4 text-gray-400 text-sm italic">Lalu Upload Di Sini</span>
                <div class="flex-grow border-t border-gray-100"></div>
            </div>

            <form id="uploadForm" action="{{ route('shopping.upload') }}" method="POST" enctype="multipart/form-data"
                class="space-y-4">
                @csrf
                <div
                    class="border-2 border-dashed border-orange-200 rounded-2xl p-4 bg-orange-50 hover:border-orange-400 transition cursor-pointer">
                    <input type="file" name="file" id="fileInput" accept=".csv" required
                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orange-500 file:text-white hover:file:bg-orange-600 cursor-pointer">
                </div>

                <button type="submit" id="submitBtn"
                    class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-4 rounded-2xl shadow-lg shadow-orange-200 transition-all transform hover:-translate-y-1 flex items-center justify-center">
                    <span id="btnLoader" class="loader hidden"></span>
                    <span id="btnText">Analisis</span>
                </button>
            </form>

            @if(session('error'))
                <div class="mt-4 p-3 bg-red-50 text-red-500 text-sm rounded-xl border border-red-100 text-center">
                    {{ session('error') }}
                </div>
            @endif
        </div>
    </div>

    <script>
        const form = document.getElementById('uploadForm');
        const btn = document.getElementById('submitBtn');
        const loader = document.getElementById('btnLoader');
        const btnText = document.getElementById('btnText');

        form.onsubmit = function () {
            btn.disabled = true;
            btn.classList.add('opacity-70', 'cursor-not-allowed');

            loader.classList.remove('hidden');
            btnText.innerText = 'Memproses Data...';
        };
    </script>
</body>

</html>

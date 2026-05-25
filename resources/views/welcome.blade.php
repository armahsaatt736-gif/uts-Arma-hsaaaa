<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lost & Found</title>

    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="bg-blue-600 text-white shadow">

        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <h1 class="text-2xl font-bold">
                Hilang & Temukan
            </h1>

            <a href="/barang"
               class="bg-white text-blue-600 px-5 py-2 rounded-lg font-semibold hover:bg-gray-100">
               Masuk Aplikasi
            </a>

        </div>

    </nav>

    <!-- Hero -->
    <section class="max-w-7xl mx-auto px-6 py-20 grid md:grid-cols-2 gap-10 items-center">

        <div>

            <h1 class="text-5xl font-bold text-gray-800 leading-tight">
                Temukan Barang Hilang Dengan Mudah
            </h1>

            <p class="mt-6 text-lg text-gray-600">
                Platform sederhana untuk membantu masyarakat
                melaporkan dan menemukan barang hilang dengan cepat.
            </p>

            <a href="/barang"
               class="inline-block mt-8 bg-blue-600 text-white px-6 py-3 rounded-lg text-lg hover:bg-blue-700">
               Lihat Data Barang
            </a>

        </div>

        <div class="flex justify-center">

            <img src="https://cdn-icons-png.flaticon.com/512/1048/1048941.png"
                 class="w-96">

        </div>

    </section>

    <!-- Statistik -->
    <section class="max-w-7xl mx-auto px-6 pb-20">

        <div class="grid md:grid-cols-3 gap-6">

            <div class="bg-white p-8 rounded-2xl shadow text-center">

                <h1 class="text-4xl font-bold text-blue-600">
                    100+
                </h1>

                <p class="mt-3 text-gray-600">
                    Laporan Barang
                </p>

            </div>

            <div class="bg-white p-8 rounded-2xl shadow text-center">

                <h1 class="text-4xl font-bold text-green-600">
                    80+
                </h1>

                <p class="mt-3 text-gray-600">
                    Barang Ditemukan
                </p>

            </div>

            <div class="bg-white p-8 rounded-2xl shadow text-center">

                <h1 class="text-4xl font-bold text-red-500">
                    24/7
                </h1>

                <p class="mt-3 text-gray-600">
                    Pelayanan Online
                </p>

            </div>

        </div>

    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-6 text-center">

        <p>
            © 2026 Lost & Found App - UTS Laravel
        </p>

    </footer>

</body>
</html>
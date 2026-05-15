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
    <nav class="bg-blue-600 shadow">

        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <a href="/" class="text-2xl font-bold text-white">
                Lost & Found
            </a>

            <div class="space-x-3">

                <a href="/barang"
                   class="text-white hover:underline">
                   Home
                </a>

                <a href="/barang/create"
                   class="bg-white text-blue-600 px-4 py-2 rounded-lg font-semibold">
                   Tambah Barang
                </a>

            </div>

        </div>

    </nav>

    @yield('content')

</body>
</html>
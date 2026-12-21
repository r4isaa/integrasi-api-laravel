<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Integrasi API Buku</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 text-gray-800">

    <header class="bg-white shadow-sm">
        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold text-blue-700">
                Integrasi API Buku
            </h1>

            <a href="{{ url('/books') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Daftar Buku
            </a>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-16">
        <div class="bg-white rounded-2xl shadow-sm p-8 md:p-12">
            <p class="text-sm font-semibold text-blue-600 mb-3">
                APLIKASI PENGELOLAAN DATA BUKU
            </p>

            <h2 class="text-3xl md:text-4xl font-bold mb-4">
                Selamat Datang di Aplikasi Integrasi API Buku
            </h2>

            <p class="text-gray-600 leading-relaxed max-w-2xl mb-8">
                Aplikasi ini digunakan untuk mengelola data buku secara lokal
                dan mengintegrasikan data dari Open Library API melalui proses
                sinkronisasi.
            </p>

            <a href="{{ url('/books') }}"
               class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-blue-700">
                Lihat Data Buku
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-8">
            <div class="bg-white p-6 rounded-xl shadow-sm">
                <h3 class="font-bold text-lg mb-2">Data Buku</h3>
                <p class="text-gray-600 text-sm">
                    Melihat dan mengelola koleksi buku yang tersimpan.
                </p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm">
                <h3 class="font-bold text-lg mb-2">Integrasi API</h3>
                <p class="text-gray-600 text-sm">
                    Mengambil informasi buku dari Open Library API.
                </p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm">
                <h3 class="font-bold text-lg mb-2">Sinkronisasi</h3>
                <p class="text-gray-600 text-sm">
                    Memperbarui data buku melalui proses sinkronisasi.
                </p>
            </div>
        </div>
    </main>

    <footer class="text-center text-sm text-gray-500 py-6">
        &copy; {{ date('Y') }} Integrasi API Buku
    </footer>

</body>
</html>

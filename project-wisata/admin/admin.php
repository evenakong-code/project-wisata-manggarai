<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | ExploreMalang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 flex">

    <aside class="w-64 h-screen bg-slate-900 text-white flex-shrink-0 sticky top-0 hidden md:flex flex-col">
        <div class="p-6">
            <h1 class="text-xl font-bold text-yellow-400">Admin Panel</h1>
            <p class="text-xs text-gray-400">ExploreMalang Startup</p>
        </div>
        
        <nav class="flex-1 px-4 space-y-2">
            <a href="#" class="flex items-center gap-3 bg-blue-600 text-white p-3 rounded-xl transition">
                <span>📊</span> Dashboard
            </a>
            <a href="#" class="flex items-center gap-3 text-gray-400 hover:bg-slate-800 p-3 rounded-xl transition">
                <span>📍</span> Destinasi Wisata
            </a>
            <a href="#" class="flex items-center gap-3 text-gray-400 hover:bg-slate-800 p-3 rounded-xl transition">
                <span>📅</span> Reservasi Tiket
            </a>
            <a href="#" class="flex items-center gap-3 text-gray-400 hover:bg-slate-800 p-3 rounded-xl transition">
                <span>👤</span> Pengguna
            </a>
        </nav>

        <div class="p-6 border-t border-slate-800">
            <a href="../index.php" class="text-sm text-gray-400 hover:text-white">← Kembali ke Web</a>
        </div>
    </aside>

    <main class="flex-1 min-h-screen">
        <header class="bg-white py-4 px-8 shadow-sm flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">Manajemen Destinasi</h2>
            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-500">Halo, Aventus!</span>
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold">
                    A
                </div>
            </div>
        </header>

        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <p class="text-gray-500 text-sm">Total Destinasi</p>
                    <h3 class="text-3xl font-bold text-gray-800">12</h3>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <p class="text-gray-500 text-sm">Pesanan Minggu Ini</p>
                    <h3 class="text-3xl font-bold text-blue-600">48</h3>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <p class="text-gray-500 text-sm">Pendapatan (IDR)</p>
                    <h3 class="text-3xl font-bold text-green-600">4.5M</h3>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 flex justify-between items-center border-b border-gray-100">
                    <h3 class="font-bold text-gray-800">Daftar Tempat Wisata</h3>
                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-xl text-sm font-medium transition">
                        + Tambah Destinasi
                    </button>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 text-gray-400 text-xs uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-4">Destinasi</th>
                                <th class="px-6 py-4">Kategori</th>
                                <th class="px-6 py-4">Harga</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 flex items-center gap-3">
                                    <img src="../assets/img/candi_badut.jpg" class="w-10 h-10 rounded-lg object-cover" alt="">
                                    <span class="font-medium text-gray-800">Candi Badut</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">Heritage</td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-800">Rp 10.000</td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 bg-green-100 text-green-600 rounded-full text-xs font-bold">Aktif</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex gap-2">
                                        <button class="p-2 hover:bg-blue-50 text-blue-600 rounded-lg transition">✏️</button>
                                        <button class="p-2 hover:bg-red-50 text-red-600 rounded-lg transition">🗑️</button>
                                    </div>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 flex items-center gap-3">
                                    <div class="w-10 h-10 bg-gray-200 rounded-lg"></div>
                                    <span class="font-medium text-gray-800">Gunung Bromo</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">Alam</td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-800">Rp 250.000</td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 bg-green-100 text-green-600 rounded-full text-xs font-bold">Aktif</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex gap-2">
                                        <button class="p-2 hover:bg-blue-50 text-blue-600 rounded-lg transition">✏️</button>
                                        <button class="p-2 hover:bg-red-50 text-red-600 rounded-lg transition">🗑️</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

</body>
</html>
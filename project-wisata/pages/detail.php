<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Destinasi | ExploreMalang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50">

    <nav class="bg-white py-4 px-6 shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="../index.php" class="text-xl font-bold text-blue-600 flex items-center gap-2">
                <span>←</span> ExploreMalang
            </a>
            <button class="text-gray-600 font-medium">Bantuan</button>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto py-10 px-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            
            <div class="lg:col-span-2">
                <div class="rounded-3xl overflow-hidden shadow-2xl mb-8 group relative">
                    <img src="../assets/img/candi_badut.jpg" alt="Candi Badut" class="w-full h-[400px] object-cover transition duration-700 group-hover:scale-105">
                    <div class="absolute bottom-6 left-6 bg-white/20 backdrop-blur-lg border border-white/30 px-4 py-2 rounded-xl text-white">
                        <p class="text-xs uppercase tracking-widest">Historical Site</p>
                        <h1 class="text-3xl font-bold">Candi Badut Malang</h1>
                    </div>
                </div>

                <div class="space-y-6 text-gray-700 leading-relaxed">
                    <h2 class="text-2xl font-bold text-gray-800">Tentang Destinasi</h2>
                    <p>
                        Candi Badut merupakan candi tertua di Jawa Timur yang dibangun pada masa pemerintahan Raja Gajayana dari Kerajaan Kanjuruhan. Terletak di kawasan Tidar, Malang, candi ini menawarkan detail arsitektur yang sangat ikonik dan cocok untuk studi fotografi maupun sinematografi.
                    </p>
                    
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 py-6 border-y border-gray-200">
                        <div class="text-center">
                            <p class="text-gray-400 text-sm">Durasi</p>
                            <p class="font-bold">2-3 Jam</p>
                        </div>
                        <div class="text-center">
                            <p class="text-gray-400 text-sm">Akses</p>
                            <p class="font-bold">Mudah</p>
                        </div>
                        <div class="text-center">
                            <p class="text-gray-400 text-sm">Kategori</p>
                            <p class="font-bold">Sejarah</p>
                        </div>
                        <div class="text-center">
                            <p class="text-gray-400 text-sm">Fasilitas</p>
                            <p class="font-bold">Parkir, Guide</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative">
                <div class="sticky top-28 bg-white p-8 rounded-3xl shadow-xl border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-800 mb-6">Pesan Tiket Sekarang</h3>
                    
                    <form action="#" class="space-y-4">
                        <div>
                            <label class="text-sm font-semibold text-gray-600 block mb-2">Tanggal Kunjungan</label>
                            <input type="date" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none transition">
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-600 block mb-2">Jumlah Orang</label>
                            <div class="flex items-center bg-gray-50 border border-gray-200 rounded-xl px-4 py-1">
                                <button type="button" class="text-xl font-bold text-blue-600 px-2">-</button>
                                <input type="number" value="1" class="w-full bg-transparent text-center py-2 outline-none font-bold">
                                <button type="button" class="text-xl font-bold text-blue-600 px-2">+</button>
                            </div>
                        </div>

                        <div class="bg-blue-50 p-4 rounded-xl mt-6">
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-sm text-gray-600">Harga Tiket (1x)</span>
                                <span class="font-bold">Rp 10.000</span>
                            </div>
                            <div class="flex justify-between items-center pt-2 border-t border-blue-100">
                                <span class="font-bold text-gray-800">Total Pembayaran</span>
                                <span class="text-xl font-bold text-blue-600">Rp 10.000</span>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-2xl shadow-lg shadow-blue-200 transition duration-300 transform active:scale-95">
                            Konfirmasi Pemesanan
                        </button>
                    </form>

                    <p class="text-center text-xs text-gray-400 mt-4 italic">
                        *E-tiket akan dikirimkan ke WhatsApp & Email setelah pembayaran.
                    </p>
                </div>
            </div>

        </div>
    </main>

</body>
</html>
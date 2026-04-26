<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ExploreMalang | Jasa Website Pariwisata Profesional</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        
        /* Overlay Gradient agar teks kontras di semua kondisi cahaya video */
        .video-overlay {
            background: linear-gradient(to bottom, rgba(0,0,0,0.3), rgba(0,0,0,0.6));
        }

        /* Animasi halus untuk card */
        .dest-card:hover img {
            transform: scale(1.05);
        }

        /* Memastikan video memenuhi container tanpa merusak aspek rasio */
        .video-container video {
            object-fit: cover;
            width: 100%;
            height: 100%;
        }
    </style>
</head>
<body class="bg-gray-50">

    <header class="relative h-[80vh] md:h-screen w-full overflow-hidden bg-black video-container">
        <video autoplay loop muted playsinline class="absolute inset-0">
            <source src="assets/Bali.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>

        <div class="absolute inset-0 z-10 video-overlay flex flex-col justify-center items-center text-center px-6">
            <h1 class="text-white text-4xl md:text-6xl font-bold mb-4 tracking-tight leading-tight">
                Jelajahi Keajaiban <br class="md:hidden">
                <span class="text-yellow-400">Malang Raya</span>
            </h1>
            <p class="text-gray-200 text-base md:text-xl max-w-2xl mb-8">
                Temukan destinasi tersembunyi dengan pengalaman perjalanan yang tak terlupakan melalui lensa cinematic.
            </p>
            
            <div class="flex flex-col md:flex-row gap-4 w-full md:w-auto">
                <a href="#explore" class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-3 px-10 rounded-full transition duration-300 transform hover:scale-105 text-center">
                    Mulai Jelajah
                </a>
                <a href="#" class="bg-white/20 hover:bg-white/30 backdrop-blur-md text-white border border-white/40 font-semibold py-3 px-10 rounded-full transition duration-300 text-center">
                    Video Wisata
                </a>
            </div>
        </div>
    </header>

    <section id="explore" class="py-20 px-6 max-w-7xl mx-auto">
        <div class="flex justify-between items-end mb-12">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">Destinasi Populer</h2>
                <div class="h-1 w-20 bg-yellow-500 mt-2"></div>
            </div>
            <a href="#" class="text-blue-600 font-semibold hover:underline">Lihat Semua</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <div class="dest-card bg-white rounded-2xl overflow-hidden shadow-lg transition duration-300">
                <div class="relative overflow-hidden h-64">
                    <img src="assets/img/candi_badut.jpg" alt="Candi Badut" class="w-full h-full object-cover transition duration-500">
                    <div class="absolute top-4 right-4 bg-white/90 px-3 py-1 rounded-lg text-sm font-bold text-gray-800 shadow-sm">
                        ⭐ 4.8
                    </div>
                </div>
                <div class="p-6 text-center md:text-left">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Heritage: Candi Badut</h3>
                    <p class="text-gray-500 text-sm mb-4">Situs sejarah tertua di Jawa Timur yang memukau dengan relief artistik.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-blue-600 font-bold text-lg">Rp 10.000</span>
                        <a href="pages/detail.html" class="bg-gray-100 hover:bg-blue-600 hover:text-white text-gray-800 px-6 py-2 rounded-lg font-medium transition duration-300">
                             Detail 
                        </a>
                    </div>
                </div>
            </div>

            <div class="dest-card bg-white rounded-2xl overflow-hidden shadow-lg">
                <div class="relative overflow-hidden h-64">
                    <img src="https://images.unsplash.com/photo-1588668214407-6ea9a6d8c272?auto=format&fit=crop&q=80&w=800" alt="Bromo" class="w-full h-full object-cover transition duration-500">
                    <div class="absolute top-4 right-4 bg-white/90 px-3 py-1 rounded-lg text-sm font-bold text-gray-800 shadow-sm">
                        ⭐ 4.9
                    </div>
                </div>
                <div class="p-6 text-center md:text-left">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Mount Bromo Adventure</h3>
                    <p class="text-gray-500 text-sm mb-4">Nikmati keindahan sunrise terbaik dengan pemandangan lautan pasir.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-blue-600 font-bold text-lg">Rp 250.000</span>
                        <a href="pages/detail.html" class="bg-gray-100 hover:bg-blue-600 hover:text-white text-gray-800 px-6 py-2 rounded-lg font-medium transition duration-300">
                             Detail 
                        </a>
                    </div>
                </div>
            </div>

            <div class="dest-card bg-white rounded-2xl overflow-hidden shadow-lg">
                <div class="relative overflow-hidden h-64">
                    <img src="https://images.unsplash.com/photo-1516690561799-46d8f74f9abf?auto=format&fit=crop&q=80&w=800" alt="Pantai" class="w-full h-full object-cover transition duration-500">
                    <div class="absolute top-4 right-4 bg-white/90 px-3 py-1 rounded-lg text-sm font-bold text-gray-800 shadow-sm">
                        ⭐ 4.7
                    </div>
                </div>
                <div class="p-6 text-center md:text-left">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Pantai Tiga Warna</h3>
                    <p class="text-gray-500 text-sm mb-4">Konservasi alam dengan gradasi warna air laut yang menakjubkan.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-blue-600 font-bold text-lg">Rp 150.000</span>
                        <a href="pages/detail.html" class="bg-gray-100 hover:bg-blue-600 hover:text-white text-gray-800 px-6 py-2 rounded-lg font-medium transition duration-300">
                             Detail 
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>

</body>
</html>
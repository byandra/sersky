<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Tentang Sistem</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
  <div class="min-h-screen">
    <!-- Header -->
    <header class="bg-gray-800 text-white shadow-lg">
      <div class="container mx-auto px-4 py-6 flex justify-between items-center">
        <div class="flex items-center">
          <div class="w-10 h-10 bg-gradient-to-br from-red-500 to-red-700 rounded-full flex items-center justify-center mr-3 shadow-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" viewBox="0 0 24 24" fill="currentColor">
              <path fill-rule="evenodd" d="M12 2C6.477 2 2 6.477 2 12c0 5.522 4.477 10 10 10s10-4.478 10-10c0-5.523-4.477-10-10-10zm-1.5 5a1.5 1.5 0 113 0v4.5a1.5 1.5 0 01-3 0V7zm1.5 10a1.5 1.5 0 100-3 1.5 1.5 0 000 3z" clip-rule="evenodd" />
            </svg>
          </div>
          <h1 class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-red-500 to-orange-500">SERVER SECURITY SKY</h1>
        </div>
        <nav>
          <ul class="flex space-x-6">
            <li><a href="dashboard.php" class="hover:text-red-400">Dashboard</a></li>
            <li><a href="prediction.php" class="hover:text-red-400">Prediction</a></li>
            <li><a href="history.php" class="hover:text-red-400">History</a></li>
            <li><a href="about.php" class="text-red-400 font-semibold">About</a></li>
          </ul>
        </nav>
      </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
      <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8">
        <div class="p-6 bg-gray-800 text-white">
          <h2 class="text-xl font-semibold">Tentang Sistem Prediksi</h2>
          <p class="mt-2 text-gray-300">Sistem ini dirancang untuk mendeteksi potensi serangan pada web server menggunakan algoritma Decision Tree.</p>
        </div>
        <div class="p-6 space-y-8">
          <section>
            <h3 class="text-lg font-bold text-gray-800 mb-2">Tujuan Utama</h3>
            <p class="text-gray-700">
              Tujuan sistem ini adalah memberikan peringatan dini terhadap potensi serangan siber seperti DDoS, SQL Injection, Brute Force, dan jenis serangan lainnya. Sistem ini sangat berguna bagi administrator jaringan dan tim keamanan TI yang ingin menjaga server tetap aman 24/7.
            </p>
          </section>

          <section>
            <h3 class="text-lg font-bold text-gray-800 mb-2">Fitur Unggulan</h3>
            <ul class="list-disc list-inside text-gray-700 space-y-1">
              <li>Prediksi berbasis algoritma <strong>Decision Tree</strong>.</li>
              <li>Input parameter fleksibel dan mudah digunakan.</li>
              <li>Tampilan hasil prediksi yang informatif dan visual.</li>
              <li>Penyimpanan riwayat untuk audit dan analisis lebih lanjut.</li>
              <li>Ringkasan statistik aktivitas serangan.</li>
            </ul>
          </section>

          <section>
            <h3 class="text-lg font-bold text-gray-800 mb-2">Teknologi yang Digunakan</h3>
            <p class="text-gray-700 mb-3">Berikut adalah teknologi yang digunakan dalam pengembangan sistem ini:</p>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
              <div class="bg-gray-50 p-4 rounded shadow text-center">
                <img src="https://cdn-icons-png.flaticon.com/512/5968/5968292.png" alt="PHP" class="w-12 h-12 mx-auto mb-2" />
                <p class="text-sm font-medium">PHP</p>
              </div>
              <div class="bg-gray-50 p-4 rounded shadow text-center">
                <img src="https://cdn-icons-png.flaticon.com/512/732/732212.png" alt="HTML" class="w-12 h-12 mx-auto mb-2" />
                <p class="text-sm font-medium">HTML</p>
              </div>
              <div class="bg-gray-50 p-4 rounded shadow text-center">
                <img src="https://cdn-icons-png.flaticon.com/512/5968/5968672.png" alt="Tailwind" class="w-12 h-12 mx-auto mb-2" />
                <p class="text-sm font-medium">TailwindCSS</p>
              </div>
              <div class="bg-gray-50 p-4 rounded shadow text-center">
                <img src="https://cdn-icons-png.flaticon.com/512/1051/1051277.png" alt="MySQL" class="w-12 h-12 mx-auto mb-2" />
                <p class="text-sm font-medium">MySQL</p>
              </div>
            </div>
          </section>

          <section>
            <h3 class="text-lg font-bold text-gray-800 mb-2">Tentang Pengembang</h3>
            <p class="text-gray-700">
              Sistem ini dikembangkan oleh tim mahasiswa dalam rangka tugas akhir dan riset keamanan siber. Fokus kami adalah membangun sistem yang tidak hanya akademis, namun juga aplikatif di dunia nyata.
            </p>
            <p class="text-gray-700 mt-2">
              Kami terbuka terhadap masukan dan saran demi penyempurnaan sistem ini di versi selanjutnya.
            </p>
          </section>
        </div>
      </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
      <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row justify-between items-center">
          <div class="mb-4 md:mb-0">
            <h2 class="text-lg font-semibold">WebShield AI</h2>
            <p class="text-gray-400 mt-1">Sistem Prediksi Serangan dengan Algoritma Decision Tree</p>
          </div>
          <div class="text-gray-400 text-sm">
            <p>© 2023 WebShield AI - Didesain dengan semangat riset dan keamanan</p>
          </div>
        </div>
      </div>
    </footer>
  </div>
</body>
</html>

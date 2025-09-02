<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Prediksi Serangan Web Server</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="script.js"></script> <!-- Pindahkan JS ke file terpisah kalau mau -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
    <style>
        .animation-pulse {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }
        .danger-gradient {
            background: linear-gradient(135deg, #f78ca0 0%, #f9748f 19%, #fd868c 60%, #fe9a8b 100%);
        }
        .safe-gradient {
            background: linear-gradient(135deg, #5b86e5 0%, #36d1dc 100%);
        }
    </style>
</head>
<div class="bg-gray-100">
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
                        <li><a href="admin/dashboard.php" class="hover:text-red-400 font-medium">Dashboard</a></li>
                        <li><a href="prediction.php" class="hover:text-red-400">Prediction</a></li>
                        <li><a href="history.php" class="hover:text-red-400">History</a></li>
                        <li><a href="about.php" class="hover:text-red-400">About</a></li>
                    </ul>
                </nav>
            </div>
        </header>

        <!-- Main Content -->
        <main class="container mx-auto px-4 py-8">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8">
                <div class="p-6 bg-gray-800 text-white">
                    <h2 class="text-xl font-semibold">Sistem Prediksi Serangan Web Server</h2>
                    <p class="mt-2 text-gray-300">Implementasi Algoritma Decision Tree untuk mendeteksi potensi serangan</p>
                </div>
                
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Input Form -->
                        <div class="bg-white rounded-lg p-6 border border-gray-200 shadow-sm">
                            <h3 class="text-lg font-semibold mb-4 text-gray-800 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd" />
                                </svg>
                                Parameter Prediksi
                            </h3>
                            <form id="predictionForm">
                                <div class="space-y-4">
                                    <div>
                                        <label for="ip_address" class="block text-sm font-medium text-gray-700 mb-1">IP Address</label>
                                        <input type="text" id="ip_address" name="ip_address" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500" placeholder="Contoh: 192.168.1.10" required>
                                    </div>

                                    <div>
                                        <label for="payload_kb" class="block text-sm font-medium text-gray-700 mb-1">Rata-rata Payload (KB)</label>
                                        <input type="number" id="payload_kb" name="payload_kb" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500" step="0.1" placeholder="Contoh: 25.5" required>
                                    </div>
                                </div>

                                <button type="submit" class="mt-6 w-full bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded-lg font-medium transition duration-300 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                    Analisis Sekarang
                                </button>
                            </form> 
                        </div>
                        
                        <!-- Hasil Prediksi -->
                        <div id="resultContainer" class="hidden">
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h3 class="text-lg font-medium mb-4 text-gray-800">Hasil Prediksi</h3>
                                
                                <div id="predictionResult" class="text-center p-6 rounded-lg mb-4 border-2 border-dashed border-gray-200 hover:border-red-300 transition-all duration-300">
                                    <!-- Konten hasil akan diisi oleh JavaScript -->
                                </div>
                                
                                <div class="mt-4">
                                    <h4 class="text-md font-medium text-gray-700 mb-2">Faktor Penentu:</h4>
                                    <ul id="decisionFactors" class="list-disc pl-5 space-y-1 text-gray-700">
                                        <!-- Faktor keputusan akan diisi oleh JavaScript -->
                                    </ul>
                                </div>
                                
                                <div class="mt-6 bg-yellow-50 border-l-4 border-yellow-400 p-4">
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                        <div class="ml-3">
                                            <p id="recommendation" class="text-sm text-yellow-700">
                                                <!-- Rekomendasi akan diisi oleh JavaScript -->
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Placeholder sebelum prediksi -->
                        <div id="placeholderResult" class="bg-gray-50 rounded-lg p-6 flex items-center justify-center">
                            <div class="text-center py-8">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        <!-- Footer -->
        <footer class="bg-gray-800 text-white py-8">
            <div class="container mx-auto px-4">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="mb-4 md:mb-0">
                        <h2 class="text-lg font-semibold">WebShield AI</h2>
                        <p class="text-gray-400 mt-1">Sistem Deteksi Dini Serangan Web Server</p>
                    </div>
                    <div class="text-gray-400 text-sm">
                        <p>© 2023 WebShield AI - Implementasi Decision Tree</p>
                    </div>
                </div>
            </div>
        </footer>
    </div>

<script>
document.getElementById('predictionForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const ipAddress = document.getElementById('ip_address').value;
    const payloadKB = parseFloat(document.getElementById('payload_kb').value);

    const {
        status,
        level,
        rekomendasi,
        jenis_serangan,
        lokasi,
        factors,
        diblokir
    } = analyzePayload(ipAddress, payloadKB);

    // Tampilkan hasil ke UI
    document.getElementById('resultContainer').classList.remove('hidden');
    displayResult(status, level, rekomendasi, factors);

    const formData = new FormData();
    formData.append('ip_address', ipAddress);
    formData.append('payload_kb', payloadKB);
    formData.append('status', status);
    formData.append('level', level);
    formData.append('rekomendasi', rekomendasi);
    formData.append('jenis_serangan', jenis_serangan);
    formData.append('lokasi', lokasi);
    formData.append('diblokir', diblokir);
    console.log(jenis_serangan);
    
    // Kirim data ke server
    fetch('simpan-analisis.php', {
        method: 'POST',
        body: formData
    }).then(response => response.text())
      .then(data => {
          console.log("Server response:", data);
      }).catch(error => {
          console.error("Error:", error);
      });
});

function analyzePayload(ip, payload) {
    let status = '';
    let level = '';
    let rekomendasi = '';
    let jenis_serangan = '-';
    let lokasi = '-';
    let diblokir = false;
    const factors = [];

    // Deteksi jenis serangan berdasarkan payload
    if (payload > 100) {
        status = 'Berbahaya';
        level = 'HIGH';
        jenis_serangan = 'DDoS';
        rekomendasi = 'Potensi serangan tinggi. Blok IP dan lakukan mitigasi segera.';
        diblokir = true;
        factors.push(`Payload sangat tinggi (${payload}KB), kemungkinan serangan DDoS.`);
    } else if (payload > 50) {
        status = 'Tidak Aman';
        level = 'HIGH';
        jenis_serangan = 'Brute Force';
        rekomendasi = 'Perlu perhatian lebih. Cek aktivitas IP dan batasi akses jika perlu.';
        factors.push(`Payload tinggi (${payload}KB), kemungkinan serangan brute force.`);
    } else if (payload > 20) {
        status = 'Aman';
        level = 'MED';
        jenis_serangan = 'SQL Injection';
        rekomendasi = 'Aktivitas aman namun tetap pantau lalu lintas IP.';
        factors.push(`Payload sedang (${payload}KB), dalam batas normal tapi tetap waspada.`);
    } else {
        status = 'Sangat Aman';
        level = 'LOW';
        jenis_serangan = 'None';
        rekomendasi = 'Tidak ditemukan aktivitas berbahaya. Monitor berkala sudah cukup.';
        factors.push(`Payload rendah (${payload}KB), tidak terindikasi serangan.`);
    }

    // Deteksi lokasi IP secara kasar
    if (ip.startsWith("103.")) {
        lokasi = "Indonesia";
    } else if (ip.startsWith("192.")) {
        lokasi = "China";
    } else if (ip.startsWith("45.")) {
        lokasi = "Brazil";
    } else if (ip.startsWith("172.")) {
        lokasi = "USA";
    } else {
        lokasi = "Tidak Dikenal";
    }

    return { status, level, rekomendasi, jenis_serangan, lokasi, factors, diblokir };
}

function displayResult(status, level, rekomendasi, factors) {
    const resultContainer = document.getElementById('predictionResult');
    const factorsList = document.getElementById('decisionFactors');
    const recommendation = document.getElementById('recommendation');

    resultContainer.innerHTML = '';
    factorsList.innerHTML = '';
    resultContainer.className = 'text-center py-8 rounded-lg mb-4';

    let iconHtml = '';
    if (level === 'HIGH' && status === 'Berbahaya') {
        resultContainer.classList.add('bg-red-600', 'text-white');
        iconHtml = `<svg class="h-16 w-16 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4
                            c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                   </svg>`;
    } else if (level === 'HIGH') {
        resultContainer.classList.add('bg-yellow-100', 'text-yellow-800');
        iconHtml = `<svg class="h-16 w-16 mx-auto mb-4 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01M6.938 20h10.124c1.54 0 2.502-1.667 1.732-3L13.732 4
                            c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                   </svg>`;
    } else {
        resultContainer.classList.add('bg-green-500', 'text-white');
        iconHtml = `<svg class="h-16 w-16 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944
                            a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9
                            c0 5.591 3.824 10.29 9 11.622
                            5.176-1.332 9-6.03 9-11.622
                            0-1.042-.133-2.052-.382-3.016z"/>
                   </svg>`;
    }
      


    resultContainer.innerHTML = `
        ${iconHtml}
        <h3 class="text-2xl font-bold mb-2">${status}</h3>
        <p class="text-lg">${level === 'HIGH' ? 'Risiko tinggi terdeteksi.' : 'Tidak terdeteksi aktivitas mencurigakan.'}</p>
    `;
    recommendation.textContent = rekomendasi;

    factors.forEach(f => {
        const li = document.createElement('li');
        li.textContent = f;
        factorsList.appendChild(li);
    });
}

</script>

</body>
</html>

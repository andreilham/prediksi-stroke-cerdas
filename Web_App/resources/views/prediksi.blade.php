<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prediksi Risiko Stroke | Sistem Cerdas</title>
    <script src="https://cdn.tailwindcss.com"></script> 
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center font-sans antialiased p-4">

    <div class="max-w-5xl w-full bg-white rounded-3xl shadow-xl overflow-hidden flex flex-col md:flex-row border border-slate-100">
        
        <!-- Bagian Kiri: Visual & Informasi -->
        <div class="w-full md:w-5/12 bg-blue-600 p-8 md:p-10 text-white flex flex-col justify-center">
            <h1 class="text-3xl md:text-4xl font-bold mb-4 leading-tight">
                Deteksi Dini,<br>Lindungi Diri.
            </h1>
            <p class="text-blue-100 text-base md:text-lg mb-8">
                Sistem cerdas kami menggunakan teknologi Machine Learning untuk menganalisis tingkat risiko stroke berdasarkan kondisi kesehatan Anda saat ini.
            </p>
            
            <!-- Tempat Menampilkan Hasil / Notifikasi -->
            @if (session('success'))
                <div class="bg-green-500 text-white p-4 rounded-xl shadow-lg border border-green-400 font-semibold text-lg mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-500 text-white p-4 rounded-xl shadow-lg border border-red-400 font-semibold mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-blue-700/50 rounded-xl p-4 border border-blue-500/50 mt-auto">
                <p class="text-sm text-blue-50">
                    <strong>Catatan:</strong> Hasil prediksi ini adalah estimasi berbasis data AI dan tidak menggantikan diagnosis medis profesional.
                </p>
            </div>
        </div>

        <!-- Bagian Kanan: Form Input User Friendly -->
        <div class="w-full md:w-7/12 p-8 md:p-10 max-h-screen overflow-y-auto">
            <h2 class="text-2xl font-bold text-slate-800 mb-6">Cek Risiko Anda</h2>
            
            <form action="/prediksi" method="POST" class="space-y-5">
                @csrf 

                <!-- Grid Form 2 Kolom -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    
                    <!-- 1. Umur -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Berapa umur Anda?</label>
                        <input type="number" name="age" min="1" max="120" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all" required>
                    </div>

                    <!-- 2. Jenis Kelamin -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Jenis Kelamin</label>
                        <select name="gender" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition-all cursor-pointer" required>
                            <option value="1">Pria</option>
                            <option value="0">Wanita</option>
                        </select>
                    </div>

                    <!-- 3. Hipertensi -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Riwayat Hipertensi?</label>
                        <select name="hypertension" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition-all cursor-pointer" required>
                            <option value="0">Tidak Ada</option>
                            <option value="1">Ya, Ada</option>
                        </select>
                    </div>

                    <!-- 4. Penyakit Jantung -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Riwayat Sakit Jantung?</label>
                        <select name="heart_disease" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition-all cursor-pointer" required>
                            <option value="0">Tidak Ada</option>
                            <option value="1">Ya, Ada</option>
                        </select>
                    </div>

                    <!-- 5. Status Menikah -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Status Pernikahan</label>
                        <select name="ever_married" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition-all cursor-pointer" required>
                            <option value="0">Belum Menikah</option>
                            <option value="1">Sudah Menikah</option>
                        </select>
                    </div>

                    <!-- 6. Jenis Pekerjaan -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Jenis Pekerjaan</label>
                        <select name="work_type" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition-all cursor-pointer" required>
                            <option value="0">Tipe 0 (Pemerintah/PNS)</option>
                            <option value="1">Tipe 1 (Wiraswasta/Mandiri)</option>
                            <option value="2">Tipe 2 (Swasta/Private)</option>
                            <option value="3">Tipe 3 (Anak-anak)</option>
                            <option value="4">Tipe 4 (Belum Bekerja)</option>
                        </select>
                    </div>

                    <!-- 7. Tempat Tinggal -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Tempat Tinggal</label>
                        <select name="residence" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition-all cursor-pointer" required>
                            <option value="0">Pedesaan (Rural)</option>
                            <option value="1">Perkotaan (Urban)</option>
                        </select>
                    </div>

                    <!-- 8. Status Merokok -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Status Merokok</label>
                        <select name="smoking" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition-all cursor-pointer" required>
                            <option value="0">Tidak Diketahui</option>
                            <option value="1">Mantan Perokok</option>
                            <option value="2">Tidak Pernah Merokok</option>
                            <option value="3">Aktif Merokok</option>
                        </select>
                    </div>

                    <!-- 9. Gula Darah -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Kadar Gula Darah</label>
                        <input type="number" step="0.01" name="glucose" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all" placeholder="Contoh: 105.5" required>
                    </div>

                    <!-- 10. BMI -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Indeks Massa Tubuh (BMI)</label>
                        <input type="number" step="0.1" name="bmi" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all" placeholder="Contoh: 24.5" required>
                    </div>

                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl transition-colors shadow-lg shadow-blue-200 flex justify-center items-center gap-2">
                        <span>Lihat Hasil Prediksi</span>
                    </button>
                </div>
            </form>
        </div>

    </div>

</body>
</html>
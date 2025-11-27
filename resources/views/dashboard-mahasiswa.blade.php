<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa - Sistem Penilaian Non-Akademik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    
    <!-- Sidebar -->
    <div id="sidebar" class="fixed inset-y-0 left-0 w-64 bg-gradient-to-b from-blue-900 to-blue-800 text-white transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out z-30">
        <div class="p-6">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-12 h-12 bg-amber-500 rounded-full flex items-center justify-center">
                    <i class="fas fa-graduation-cap text-2xl"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold">Fakultas Vokasi</h2>
                    <p class="text-amber-300 text-xs">Universitas Brawijaya</p>
                </div>
            </div>

            <nav class="space-y-2">
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg bg-amber-500 text-white">
                    <i class="fas fa-home"></i>
                    <span class="font-semibold">Dashboard</span>
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-trophy"></i>
                    <span>Prestasi Saya</span>
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-plus-circle"></i>
                    <span>Ajukan Prestasi</span>
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-certificate"></i>
                    <span>Sertifikat Saya</span>
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-chart-line"></i>
                    <span>Statistik</span>
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-user"></i>
                    <span>Profil</span>
                </a>
            </nav>
        </div>

<div class="absolute bottom-0 left-0 right-0 p-6 border-t border-blue-700">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors w-full text-left">
            <i class="fas fa-sign-out-alt"></i>
            <span>Keluar</span>
        </button>
    </form>
</div>
    </div>

    <!-- Overlay for mobile -->
    <div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 z-20 hidden lg:hidden" onclick="toggleSidebar()"></div>

    <!-- Main Content -->
    <div class="lg:ml-64">
        <!-- Top Navigation -->
        <nav class="bg-white shadow-md sticky top-0 z-10">
            <div class="px-4 lg:px-8 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <button onclick="toggleSidebar()" class="lg:hidden text-gray-600 hover:text-blue-900">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <h1 class="text-xl lg:text-2xl font-bold text-blue-900">Dashboard Mahasiswa</h1>
                    </div>

                    <div class="flex items-center gap-4">
                        <button class="relative text-gray-600 hover:text-blue-900">
                            <i class="fas fa-bell text-xl"></i>
                            <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 rounded-full text-xs text-white flex items-center justify-center">2</span>
                        </button>
                        
                        <div class="flex items-center gap-3 pl-4 border-l border-gray-300">
                            <div class="text-right hidden sm:block">
                                <p class="text-sm font-semibold text-gray-800">Ahmad Rizki</p>
                                <p class="text-xs text-gray-500">215150200111001</p>
                            </div>
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-900 to-amber-500 rounded-full flex items-center justify-center text-white font-bold">
                                AR
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Dashboard Content -->
        <div class="p-4 lg:p-8">
            <!-- Welcome Card -->
            <div class="bg-gradient-to-r from-blue-900 to-blue-800 rounded-2xl shadow-xl p-6 lg:p-8 mb-8 text-white relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-amber-500 rounded-full opacity-10 -mr-32 -mt-32"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-blue-700 rounded-full opacity-20 -ml-24 -mb-24"></div>
                
                <div class="relative z-10">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <div class="mb-4 lg:mb-0">
                            <h2 class="text-2xl lg:text-3xl font-bold mb-2">Selamat Datang Kembali, Ahmad! 👋</h2>
                            <p class="text-blue-200 mb-4">Terus tingkatkan prestasimu dan raih kesuksesan!</p>
                            <div class="flex flex-wrap gap-4 text-sm">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-calendar"></i>
                                    <span id="currentDate"></span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-clock"></i>
                                    <span id="currentTime"></span>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20">
                            <p class="text-xs text-blue-200 mb-1">Total Poin Prestasi</p>
                            <p class="text-4xl font-bold text-amber-300">850</p>
                            <p class="text-xs text-blue-200 mt-1">🔥 Naik 45 poin bulan ini</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Card 1 -->
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-900 hover:shadow-xl transition-shadow">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-trophy text-blue-900 text-xl"></i>
                        </div>
                        <span class="px-3 py-1 bg-blue-100 text-blue-900 text-xs font-semibold rounded-full">
                            Total
                        </span>
                    </div>
                    <h3 class="text-gray-500 text-sm font-semibold mb-1">Prestasi</h3>
                    <p class="text-3xl font-bold text-gray-800">12</p>
                    <p class="text-xs text-green-500 mt-2">+3 bulan ini</p>
                </div>

                <!-- Card 2 -->
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-amber-500 hover:shadow-xl transition-shadow">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-amber-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-medal text-amber-500 text-xl"></i>
                        </div>
                        <span class="px-3 py-1 bg-amber-100 text-amber-700 text-xs font-semibold rounded-full">
                            Verified
                        </span>
                    </div>
                    <h3 class="text-gray-500 text-sm font-semibold mb-1">Terverifikasi</h3>
                    <p class="text-3xl font-bold text-gray-800">10</p>
                    <p class="text-xs text-gray-500 mt-2">83% dari total</p>
                </div>

                <!-- Card 3 -->
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500 hover:shadow-xl transition-shadow">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-certificate text-green-500 text-xl"></i>
                        </div>
                        <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">
                            Ready
                        </span>
                    </div>
                    <h3 class="text-gray-500 text-sm font-semibold mb-1">Sertifikat</h3>
                    <p class="text-3xl font-bold text-gray-800">8</p>
                    <p class="text-xs text-gray-500 mt-2">Siap diunduh</p>
                </div>

                <!-- Card 4 -->
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500 hover:shadow-xl transition-shadow">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-hourglass-half text-purple-500 text-xl"></i>
                        </div>
                        <span class="px-3 py-1 bg-purple-100 text-purple-700 text-xs font-semibold rounded-full">
                            Pending
                        </span>
                    </div>
                    <h3 class="text-gray-500 text-sm font-semibold mb-1">Dalam Review</h3>
                    <p class="text-3xl font-bold text-gray-800">2</p>
                    <p class="text-xs text-gray-500 mt-2">Sedang diproses</p>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <!-- Recent Activities -->
                <div class="lg:col-span-2 bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-bold text-gray-800">Prestasi Terbaru Saya</h3>
                        <a href="#" class="text-blue-900 text-sm font-semibold hover:text-amber-500">Lihat Semua</a>
                    </div>

                    <div class="space-y-4">
                        <div class="flex items-start gap-4 p-4 bg-gradient-to-r from-amber-50 to-amber-100 rounded-lg border-l-4 border-amber-500">
                            <div class="w-12 h-12 bg-amber-500 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-medal text-white"></i>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-start justify-between mb-1">
                                    <h4 class="font-semibold text-gray-800">Juara 1 Lomba Debat Nasional</h4>
                                    <span class="px-2 py-1 bg-green-500 text-white text-xs rounded-full">Terverifikasi</span>
                                </div>
                                <p class="text-sm text-gray-600 mb-2">UNDIP, Semarang</p>
                                <div class="flex items-center gap-4 text-xs text-gray-500">
                                    <span><i class="fas fa-calendar mr-1"></i>20 Nov 2025</span>
                                    <span class="px-2 py-1 bg-blue-100 text-blue-900 rounded">Nasional</span>
                                    <span class="text-amber-600 font-semibold">+100 Poin</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-lg border-l-4 border-blue-500">
                            <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-trophy text-white"></i>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-start justify-between mb-1">
                                    <h4 class="font-semibold text-gray-800">Juara 3 Kompetisi Coding</h4>
                                    <span class="px-2 py-1 bg-green-500 text-white text-xs rounded-full">Terverifikasi</span>
                                </div>
                                <p class="text-sm text-gray-600 mb-2">ITS, Surabaya</p>
                                <div class="flex items-center gap-4 text-xs text-gray-500">
                                    <span><i class="fas fa-calendar mr-1"></i>15 Nov 2025</span>
                                    <span class="px-2 py-1 bg-green-100 text-green-900 rounded">Regional</span>
                                    <span class="text-amber-600 font-semibold">+75 Poin</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-lg border-l-4 border-purple-500">
                            <div class="w-12 h-12 bg-purple-500 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-clock text-white"></i>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-start justify-between mb-1">
                                    <h4 class="font-semibold text-gray-800">Peserta Workshop Teknologi AI</h4>
                                    <span class="px-2 py-1 bg-yellow-500 text-white text-xs rounded-full">Pending</span>
                                </div>
                                <p class="text-sm text-gray-600 mb-2">UB, Malang</p>
                                <div class="flex items-center gap-4 text-xs text-gray-500">
                                    <span><i class="fas fa-calendar mr-1"></i>10 Nov 2025</span>
                                    <span class="px-2 py-1 bg-purple-100 text-purple-900 rounded">Lokal</span>
                                    <span class="text-gray-500 font-semibold">25 Poin</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button class="w-full mt-4 py-3 bg-gradient-to-r from-blue-900 to-blue-800 text-white rounded-lg font-semibold hover:from-blue-800 hover:to-blue-700 transition-all shadow-lg hover:shadow-xl">
                        <i class="fas fa-plus-circle mr-2"></i>Ajukan Prestasi Baru
                    </button>
                </div>

                <!-- Sidebar Info -->
                <div class="space-y-6">
                    <!-- Profile Summary -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Profil Singkat</h3>
                        <div class="text-center mb-4">
                            <div class="w-20 h-20 bg-gradient-to-br from-blue-900 to-amber-500 rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto mb-3">
                                AR
                            </div>
                            <h4 class="font-bold text-gray-800">Ahmad Rizki</h4>
                            <p class="text-sm text-gray-500">215150200111001</p>
                        </div>
                        <div class="space-y-2 text-sm">
                            <div class="flex items-center gap-2 text-gray-600">
                                <i class="fas fa-book w-4"></i>
                                <span>Teknik Informatika</span>
                            </div>
                            <div class="flex items-center gap-2 text-gray-600">
                                <i class="fas fa-calendar w-4"></i>
                                <span>Angkatan 2021</span>
                            </div>
                            <div class="flex items-center gap-2 text-gray-600">
                                <i class="fas fa-envelope w-4"></i>
                                <span>ahmad.rizki@student.ub.ac.id</span>
                            </div>
                        </div>
                    </div>

                    <!-- Progress Chart -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Tingkat Prestasi</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm font-semibold text-gray-600">Internasional</span>
                                    <span class="text-sm font-bold text-blue-900">2</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-900 h-2 rounded-full" style="width: 33%"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm font-semibold text-gray-600">Nasional</span>
                                    <span class="text-sm font-bold text-amber-500">5</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-amber-500 h-2 rounded-full" style="width: 42%"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm font-semibold text-gray-600">Regional</span>
                                    <span class="text-sm font-bold text-green-500">5</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-green-500 h-2 rounded-full" style="width: 42%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="bg-gradient-to-br from-blue-900 to-blue-800 rounded-xl shadow-lg p-6 text-white">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 bg-amber-500 rounded-full flex items-center justify-center">
                                <i class="fas fa-star"></i>
                            </div>
                            <h3 class="font-bold">Tips Sukses</h3>
                        </div>
                        <p class="text-sm text-blue-100 mb-4">
                            Dokumentasikan setiap prestasi dengan lengkap dan jelas untuk mempercepat verifikasi!
                        </p>
                        <button class="w-full py-2 bg-amber-500 text-white rounded-lg font-semibold hover:bg-amber-600 transition-colors">
                            Pelajari Lebih Lanjut
                        </button>
                    </div>
                </div>
            </div>

            <!-- Achievement Categories -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-6">Prestasi Berdasarkan Kategori</h3>
                
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                    <div class="p-4 bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg hover:shadow-md transition-shadow cursor-pointer">
                        <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-code text-white text-xl"></i>
                        </div>
                        <p class="text-center text-xs text-gray-600 mb-1">Teknologi</p>
                        <p class="text-center text-xl font-bold text-gray-800">4</p>
                    </div>

                    <div class="p-4 bg-gradient-to-br from-amber-50 to-amber-100 rounded-lg hover:shadow-md transition-shadow cursor-pointer">
                        <div class="w-12 h-12 bg-amber-500 rounded-lg flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-palette text-white text-xl"></i>
                        </div>
                        <p class="text-center text-xs text-gray-600 mb-1">Seni</p>
                        <p class="text-center text-xl font-bold text-gray-800">2</p>
                    </div>

                    <div class="p-4 bg-gradient-to-br from-green-50 to-green-100 rounded-lg hover:shadow-md transition-shadow cursor-pointer">
                        <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-running text-white text-xl"></i>
                        </div>
                        <p class="text-center text-xs text-gray-600 mb-1">Olahraga</p>
                        <p class="text-center text-xl font-bold text-gray-800">1</p>
                    </div>

                    <div class="p-4 bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg hover:shadow-md transition-shadow cursor-pointer">
                        <div class="w-12 h-12 bg-purple-500 rounded-lg flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-users text-white text-xl"></i>
                        </div>
                        <p class="text-center text-xs text-gray-600 mb-1">Organisasi</p>
                        <p class="text-center text-xl font-bold text-gray-800">3</p>
                    </div>

                    <div class="p-4 bg-gradient-to-br from-red-50 to-red-100 rounded-lg hover:shadow-md transition-shadow cursor-pointer">
                        <div class="w-12 h-12 bg-red-500 rounded-lg flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-flask text-white text-xl"></i>
                        </div>
                        <p class="text-center text-xs text-gray-600 mb-1">Penelitian</p>
                        <p class="text-center text-xl font-bold text-gray-800">1</p>
                    </div>

                    <div class="p-4 bg-gradient-to-br from-pink-50 to-pink-100 rounded-lg hover:shadow-md transition-shadow cursor-pointer">
                        <div class="w-12 h-12 bg-pink-500 rounded-lg flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-heart text-white text-xl"></i>
                        </div>
                        <p class="text-center text-xs text-gray-600 mb-1">Sosial</p>
                        <p class="text-center text-xl font-bold text-gray-800">1</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        function updateDateTime() {
            const now = new Date();
            
            const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            const dateString = now.toLocaleDateString('id-ID', dateOptions);
            
            const timeString = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            
            document.getElementById('currentDate').textContent = dateString;
            document.getElementById('currentTime').textContent = timeString;
        }

        updateDateTime();
        setInterval(updateDateTime, 1000);
    </script>
</body>
</html>
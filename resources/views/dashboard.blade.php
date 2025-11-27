<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Penilaian Non-Akademik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    
    <!-- Sidebar -->
        @include('layouts.sidebar')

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
                        <h1 class="text-xl lg:text-2xl font-bold text-blue-900">Dashboard</h1>
                    </div>

                    <div class="flex items-center gap-4">
                        <button class="relative text-gray-600 hover:text-blue-900">
                            <i class="fas fa-bell text-xl"></i>
                            <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 rounded-full text-xs text-white flex items-center justify-center">3</span>
                        </button>
                        
                        <div class="flex items-center gap-3 pl-4 border-l border-gray-300">
                            <div class="text-right hidden sm:block">
                                <p class="text-sm font-semibold text-gray-800">Admin User</p>
                                <p class="text-xs text-gray-500">Administrator</p>
                            </div>
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-900 to-amber-500 rounded-full flex items-center justify-center text-white font-bold">
                                AU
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
                    <h2 class="text-2xl lg:text-3xl font-bold mb-2">Selamat Datang di Dashboard!</h2>
                    <p class="text-blue-200 mb-4">Sistem Penilaian Non-Akademik - Fakultas Vokasi UB</p>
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
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Card 1 -->
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-900 hover:shadow-xl transition-shadow">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-users text-blue-900 text-xl"></i>
                        </div>
                        <span class="text-green-500 text-sm font-semibold flex items-center gap-1">
                            <i class="fas fa-arrow-up"></i> 12%
                        </span>
                    </div>
                    <h3 class="text-gray-500 text-sm font-semibold mb-1">Total Mahasiswa</h3>
                    <p class="text-3xl font-bold text-gray-800">1,245</p>
                </div>

                <!-- Card 2 -->
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-amber-500 hover:shadow-xl transition-shadow">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-amber-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-trophy text-amber-500 text-xl"></i>
                        </div>
                        <span class="text-green-500 text-sm font-semibold flex items-center gap-1">
                            <i class="fas fa-arrow-up"></i> 8%
                        </span>
                    </div>
                    <h3 class="text-gray-500 text-sm font-semibold mb-1">Total Prestasi</h3>
                    <p class="text-3xl font-bold text-gray-800">342</p>
                </div>

                <!-- Card 3 -->
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500 hover:shadow-xl transition-shadow">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-certificate text-green-500 text-xl"></i>
                        </div>
                        <span class="text-green-500 text-sm font-semibold flex items-center gap-1">
                            <i class="fas fa-arrow-up"></i> 15%
                        </span>
                    </div>
                    <h3 class="text-gray-500 text-sm font-semibold mb-1">Sertifikat Terbit</h3>
                    <p class="text-3xl font-bold text-gray-800">289</p>
                </div>

                <!-- Card 4 -->
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500 hover:shadow-xl transition-shadow">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-star text-purple-500 text-xl"></i>
                        </div>
                        <span class="text-green-500 text-sm font-semibold flex items-center gap-1">
                            <i class="fas fa-arrow-up"></i> 5%
                        </span>
                    </div>
                    <h3 class="text-gray-500 text-sm font-semibold mb-1">Rata-rata Nilai</h3>
                    <p class="text-3xl font-bold text-gray-800">85.6</p>
                </div>
            </div>

            <!-- Charts and Tables Section -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <!-- Recent Activities -->
                <div class="lg:col-span-2 bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-bold text-gray-800">Prestasi Terbaru</h3>
                        <a href="#" class="text-blue-900 text-sm font-semibold hover:text-amber-500">Lihat Semua</a>
                    </div>

                    <div class="space-y-4">
                        <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                            <div class="w-12 h-12 bg-amber-500 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-medal text-white"></i>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-800 mb-1">Juara 1 Lomba Debat Nasional</h4>
                                <p class="text-sm text-gray-600 mb-2">Ahmad Rizki - NIM 215150200111001</p>
                                <div class="flex items-center gap-4 text-xs text-gray-500">
                                    <span><i class="fas fa-calendar mr-1"></i>20 Nov 2025</span>
                                    <span class="px-2 py-1 bg-blue-100 text-blue-900 rounded">Nasional</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                            <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-trophy text-white"></i>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-800 mb-1">Juara 2 Kompetisi Coding</h4>
                                <p class="text-sm text-gray-600 mb-2">Siti Nurhaliza - NIM 215150200111002</p>
                                <div class="flex items-center gap-4 text-xs text-gray-500">
                                    <span><i class="fas fa-calendar mr-1"></i>18 Nov 2025</span>
                                    <span class="px-2 py-1 bg-green-100 text-green-900 rounded">Internasional</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                            <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-award text-white"></i>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-800 mb-1">Best Paper Award</h4>
                                <p class="text-sm text-gray-600 mb-2">Budi Santoso - NIM 215150200111003</p>
                                <div class="flex items-center gap-4 text-xs text-gray-500">
                                    <span><i class="fas fa-calendar mr-1"></i>15 Nov 2025</span>
                                    <span class="px-2 py-1 bg-purple-100 text-purple-900 rounded">Regional</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-6">Statistik Cepat</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-semibold text-gray-600">Tingkat Internasional</span>
                                <span class="text-sm font-bold text-blue-900">45%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-900 h-2 rounded-full" style="width: 45%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-semibold text-gray-600">Tingkat Nasional</span>
                                <span class="text-sm font-bold text-amber-500">35%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-amber-500 h-2 rounded-full" style="width: 35%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-semibold text-gray-600">Tingkat Regional</span>
                                <span class="text-sm font-bold text-green-500">20%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full" style="width: 20%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 p-4 bg-gradient-to-br from-blue-900 to-blue-800 rounded-lg text-white">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 bg-amber-500 rounded-full flex items-center justify-center">
                                <i class="fas fa-lightbulb"></i>
                            </div>
                            <h4 class="font-semibold">Tips Hari Ini</h4>
                        </div>
                        <p class="text-sm text-blue-100">
                            Pastikan untuk memverifikasi semua data prestasi mahasiswa sebelum menerbitkan sertifikat.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Category Performance -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-6">Prestasi Berdasarkan Kategori</h3>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="p-4 border-2 border-gray-200 rounded-lg hover:border-blue-900 transition-colors">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-code text-blue-900"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Teknologi</p>
                                <p class="text-xl font-bold text-gray-800">89</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 border-2 border-gray-200 rounded-lg hover:border-amber-500 transition-colors">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-palette text-amber-500"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Seni & Budaya</p>
                                <p class="text-xl font-bold text-gray-800">67</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 border-2 border-gray-200 rounded-lg hover:border-green-500 transition-colors">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-running text-green-500"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Olahraga</p>
                                <p class="text-xl font-bold text-gray-800">54</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 border-2 border-gray-200 rounded-lg hover:border-purple-500 transition-colors">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-users text-purple-500"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Organisasi</p>
                                <p class="text-xl font-bold text-gray-800">132</p>
                            </div>
                        </div>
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
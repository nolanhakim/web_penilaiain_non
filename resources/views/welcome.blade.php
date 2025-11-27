<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Penilaian Non-Akademik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-900 via-blue-800 to-blue-900 min-h-screen flex items-center justify-center p-4">
    
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: url(&quot;data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E&quot;);"></div>
    </div>

    <!-- Auth Container -->
    <div class="relative w-full max-w-5xl bg-white rounded-2xl shadow-2xl overflow-hidden">
        <div class="flex flex-col lg:flex-row">
            
            <!-- Left Side - Branding -->
            <div class="lg:w-2/5 bg-gradient-to-br from-blue-900 to-blue-800 p-8 lg:p-12 text-white flex flex-col justify-center">
                <div class="mb-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-16 h-16 bg-amber-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-graduation-cap text-4xl"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold">Fakultas Vokasi</h2>
                            <p class="text-amber-300 text-sm">Universitas Brawijaya</p>
                        </div>
                    </div>
                    
                    <h3 class="text-3xl font-bold mb-4" id="mainTitle">
                        Sistem Penilaian Non-Akademik
                    </h3>
                    <p class="text-blue-200 mb-8" id="mainDescription">
                        Masuk untuk mengakses sistem penilaian dan monitoring prestasi non-akademik mahasiswa.
                    </p>
                </div>

                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 bg-amber-500 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-check text-sm"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold mb-1">Penilaian Prestasi</h4>
                            <p class="text-sm text-blue-200">Catat dan nilai prestasi non-akademik mahasiswa</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 bg-amber-500 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-check text-sm"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold mb-1">Monitoring Real-time</h4>
                            <p class="text-sm text-blue-200">Pantau perkembangan nilai non-akademik secara langsung</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 bg-amber-500 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-check text-sm"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold mb-1">Laporan Digital</h4>
                            <p class="text-sm text-blue-200">Akses laporan dan sertifikat prestasi digital</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Form -->
            <div class="lg:w-3/5 p-8 lg:p-12">
                <div class="max-w-md mx-auto">
                    <!-- Toggle Buttons -->
                    <div class="flex gap-2 mb-8 bg-gray-100 p-1 rounded-lg">
                        <button onclick="showLogin()" id="loginTab" class="flex-1 py-2.5 rounded-md font-semibold transition-all bg-blue-900 text-white shadow-md">
                            Masuk
                        </button>
                        <button onclick="showRegister()" id="registerTab" class="flex-1 py-2.5 rounded-md font-semibold transition-all text-gray-600 hover:text-blue-900">
                            Daftar
                        </button>
                    </div>



                    @if ($errors->has('login'))
    <p style="color:red;">{{ $errors->first('login') }}</p>
@endif

                    <!-- Login Form -->
                    <div id="loginForm">
                        @if(session('success'))
                            <div class="mb-5 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg flex items-center gap-2">
                                <i class="fas fa-check-circle"></i>
                                <span>{{ session('success') }}</span>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="mb-5 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg flex items-center gap-2">
                                <i class="fas fa-exclamation-circle"></i>
                                <span>{{ session('error') }}</span>
                            </div>
                        @endif

                        <form action="{{ route('login') }}" method="POST" class="space-y-5">
                            @csrf
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Email 
                                </label>
                                <div class="relative">
                                    <i class="fas fa-user absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                    <input type="text" name="email" required
                                        class="w-full pl-11 pr-4 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-900 focus:outline-none transition-colors"
                                        placeholder="Masukkan email " value="{{ old('email') }}">
                                </div>
                                @error('email')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Password
                                </label>
                                <div class="relative">
                                    <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                    <input type="password" name="password" id="loginPassword" required
                                        class="w-full pl-11 pr-12 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-900 focus:outline-none transition-colors"
                                        placeholder="Masukkan password">
                                    <button type="button" onclick="togglePassword('loginPassword', 'loginPasswordIcon')" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                        <i id="loginPasswordIcon" class="fas fa-eye-slash"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex items-center justify-between">
                                <label class="flex items-center cursor-pointer">
                                    <input type="checkbox" name="remember" class="w-4 h-4 text-blue-900 border-gray-300 rounded focus:ring-blue-900">
                                    <span class="ml-2 text-sm text-gray-600">Ingat saya</span>
                                </label>
                                <a href="{{ route('password.request') }}" class="text-sm font-semibold text-blue-900 hover:text-amber-500">
                                    Lupa password?
                                </a>
                            </div>

                            <button type="submit" class="w-full bg-gradient-to-r from-blue-900 to-blue-800 text-white py-3 rounded-lg font-semibold hover:from-blue-800 hover:to-blue-700 transition-all shadow-lg hover:shadow-xl">
                                Masuk
                            </button>
                        </form>
                    </div>

                    <!-- Register Form -->
                    <div id="registerForm" class="hidden">
                        <form action="{{ route('register') }}" method="POST" class="space-y-5">
                            @csrf
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Nama Lengkap
                                </label>
                                <div class="relative">
                                    <i class="fas fa-user absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                    <input type="text" name="name" required
                                        class="w-full pl-11 pr-4 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-900 focus:outline-none transition-colors"
                                        placeholder="Masukkan nama lengkap" value="{{ old('name') }}">
                                </div>
                                @error('name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Email
                                </label>
                                <div class="relative">
                                    <i class="fas fa-envelope absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                    <input type="email" name="email" required
                                        class="w-full pl-11 pr-4 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-900 focus:outline-none transition-colors"
                                        placeholder="Masukkan email" value="{{ old('email') }}">
                                </div>
                                @error('email')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>



                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Password
                                </label>
                                <div class="relative">
                                    <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                    <input type="password" name="password" id="registerPassword" required
                                        class="w-full pl-11 pr-12 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-900 focus:outline-none transition-colors"
                                        placeholder="Masukkan password">
                                    <button type="button" onclick="togglePassword('registerPassword', 'registerPasswordIcon')" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                        <i id="registerPasswordIcon" class="fas fa-eye-slash"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Konfirmasi Password
                                </label>
                                <div class="relative">
                                    <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                    <input type="password" name="password_confirmation" id="confirmPassword" required
                                        class="w-full pl-11 pr-12 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-900 focus:outline-none transition-colors"
                                        placeholder="Konfirmasi password">
                                    <button type="button" onclick="togglePassword('confirmPassword', 'confirmPasswordIcon')" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                        <i id="confirmPasswordIcon" class="fas fa-eye-slash"></i>
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label class="flex items-start cursor-pointer">
                                    <input type="checkbox" name="terms" required class="w-4 h-4 mt-1 text-blue-900 border-gray-300 rounded focus:ring-blue-900">
                                    <span class="ml-2 text-sm text-gray-600">
                                        Saya setuju dengan <a href="#" class="text-blue-900 font-semibold hover:text-amber-500">syarat dan ketentuan</a> yang berlaku
                                    </span>
                                </label>
                            </div>

                            <button type="submit" class="w-full bg-gradient-to-r from-blue-900 to-blue-800 text-white py-3 rounded-lg font-semibold hover:from-blue-800 hover:to-blue-700 transition-all shadow-lg hover:shadow-xl">
                                Daftar Sekarang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Check if there's a success message (after registration)
        @if(session('success'))
            // Ensure login tab is shown
            document.addEventListener('DOMContentLoaded', function() {
                showLogin();
            });
        @endif

        function showLogin() {
            document.getElementById('loginForm').classList.remove('hidden');
            document.getElementById('registerForm').classList.add('hidden');
            document.getElementById('loginTab').classList.add('bg-blue-900', 'text-white', 'shadow-md');
            document.getElementById('loginTab').classList.remove('text-gray-600');
            document.getElementById('registerTab').classList.remove('bg-blue-900', 'text-white', 'shadow-md');
            document.getElementById('registerTab').classList.add('text-gray-600');
            document.getElementById('mainTitle').textContent = 'Sistem Penilaian Non-Akademik';
            document.getElementById('mainDescription').textContent = 'Masuk untuk mengakses sistem penilaian dan monitoring prestasi non-akademik mahasiswa.';
        }

        function showRegister() {
            document.getElementById('loginForm').classList.add('hidden');
            document.getElementById('registerForm').classList.remove('hidden');
            document.getElementById('registerTab').classList.add('bg-blue-900', 'text-white', 'shadow-md');
            document.getElementById('registerTab').classList.remove('text-gray-600');
            document.getElementById('loginTab').classList.remove('bg-blue-900', 'text-white', 'shadow-md');
            document.getElementById('loginTab').classList.add('text-gray-600');
            document.getElementById('mainTitle').textContent = 'Daftar Akun Baru';
            document.getElementById('mainDescription').textContent = 'Daftar untuk mengakses sistem penilaian non-akademik dan kelola prestasi Anda.';
        }

        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }
    </script>
</body>
</html>
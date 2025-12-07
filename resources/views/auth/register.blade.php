<x-guest-layout>
    <div class="text-center mb-8">
        <h2 class="text-2xl font-semibold text-gray-800 mb-2">Daftar SafePath</h2>
        <p class="text-gray-600">Bergabung dengan sistem pelaporan kriminalitas</p>
    </div>

    <!-- Benefits Info -->
    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-md">
        <h4 class="text-sm font-medium text-green-800 mb-2">Keuntungan mendaftar:</h4>
        <ul class="text-sm text-green-700 space-y-1">
            <li>• Laporkan kejahatan dengan mudah dan aman</li>
            <li>• Pantau status laporan secara real-time</li>
            <li>• Akses ke fitur pelaporan anonim</li>
        </ul>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                Nama Lengkap
            </label>
            <input id="name" 
                   name="name" 
                   type="text" 
                   required 
                   autofocus
                   value="{{ old('name') }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                   placeholder="Masukkan nama lengkap Anda">
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                Email
            </label>
            <input id="email" 
                   name="email" 
                   type="email" 
                   required
                   value="{{ old('email') }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                   placeholder="Masukkan email Anda">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                Password
            </label>
            <div class="relative">
                <input id="password" 
                       name="password" 
                       type="password" 
                       required
                       class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Buat password yang aman">
                <button type="button" 
                        onclick="togglePassword('password')" 
                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                    <i id="password-icon" class="fas fa-eye"></i>
                </button>
            </div>
            <p class="mt-1 text-xs text-gray-500">Minimal 8 karakter</p>
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">
                Konfirmasi Password
            </label>
            <div class="relative">
                <input id="password_confirmation" 
                       name="password_confirmation" 
                       type="password" 
                       required
                       class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Ulangi password Anda">
                <button type="button" 
                        onclick="togglePassword('password_confirmation')" 
                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                    <i id="confirm-password-icon" class="fas fa-eye"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

        <!-- Terms -->
        <div class="flex items-start space-x-2 p-3 bg-gray-50 rounded-md">
            <input id="terms" 
                   type="checkbox" 
                   required
                   class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 mt-0.5">
            <label for="terms" class="text-sm text-gray-700">
                Saya setuju bahwa data saya akan digunakan dengan aman untuk keperluan pelaporan kriminalitas 
                sesuai kebijakan privasi SafePath.
            </label>
        </div>

        <!-- Submit Button -->
        <button type="submit" 
                class="w-full bg-blue-600 text-white py-2 px-4 rounded-md font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
            Daftar Sekarang
        </button>
    </form>

    <!-- Login Link -->
    <div class="mt-6 text-center pt-4 border-t border-gray-200">
        <p class="text-sm text-gray-600">
            Sudah punya akun? 
            <a href="{{ route('login') }}" class="text-blue-600 hover:underline font-medium">
                Masuk di sini
            </a>
        </p>
    </div>

    <script>
    function togglePassword(fieldId) {
        const passwordInput = document.getElementById(fieldId);
        const iconId = fieldId === 'password' ? 'password-icon' : 'confirm-password-icon';
        const passwordIcon = document.getElementById(iconId);
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            passwordIcon.classList.remove('fa-eye');
            passwordIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            passwordIcon.classList.remove('fa-eye-slash');
            passwordIcon.classList.add('fa-eye');
        }
    }
    </script>
</x-guest-layout>

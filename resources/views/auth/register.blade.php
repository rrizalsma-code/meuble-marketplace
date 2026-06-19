<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sadam Art</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex items-center justify-center py-8">
    <div class="w-full max-w-5xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 shadow-2xl rounded-lg overflow-hidden">
            <!-- Left Side - Logo -->
            <div class="bg-white flex items-center justify-center p-12">
                <div class="text-center">
                    <!-- Logo placeholder - ganti dengan logo Anda -->
                    <div class="w-48 h-48 mx-auto mb-6">
                        <!-- Logo akan dimasukkan di sini -->
                        <img src="{{ asset('images/logo.png') }}" alt="Sadam Art Logo" class="w-48 h-48 object-contain">

                    </div>
                </div>
            </div>

            <!-- Right Side - Register Form -->
            <div class="bg-[#5C3D2E] p-12 flex items-center justify-center">
                <div class="w-full max-w-md">
                    <h2 class="text-3xl font-bold text-white mb-2">Register</h2>
                    <p class="text-gray-300 mb-8">Buat akun baru Anda</p>

                    <!-- Custom Validation Error -->
                    <div id="customError" class="hidden bg-red-500 bg-opacity-20 border border-red-500 text-white px-4 py-3 rounded-lg mb-6">
                        <p class="text-sm" id="customErrorMessage"></p>
                    </div>

                    <!-- Error Messages -->
                    @if ($errors->any())
                        <div
                            class="bg-red-500 bg-opacity-20 border border-red-500 text-white px-4 py-3 rounded-lg mb-6">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li class="text-sm">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @include('components.loader')

                    <!-- Register Form -->
                    <form action="{{ route('register.post') }}" method="POST" id="registerForm">
                        @csrf

                        <!-- Nama -->
                        <div class="mb-4">
                            <label for="nama" class="block text-white text-sm font-medium mb-2">
                                Nama Lengkap
                            </label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama') }}"
                                class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-10 border border-white border-opacity-30 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-white focus:ring-opacity-50 transition duration-200"
                                placeholder="Nama lengkap Anda">
                        </div>

                        <!-- Email -->
                        <div class="mb-4">
                            <label for="email" class="block text-white text-sm font-medium mb-2">
                                Email
                            </label>
                            <input type="text" id="email" name="email" value="{{ old('email') }}"
                                class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-10 border border-white border-opacity-30 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-white focus:ring-opacity-50 transition duration-200"
                                placeholder="nama@email.com">
                        </div>

                        <!-- No HP -->
                        <div class="mb-4">
                            <label for="no_hp" class="block text-white text-sm font-medium mb-2">
                                No. HP (Opsional)
                            </label>
                            <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}"
                                class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-10 border border-white border-opacity-30 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-white focus:ring-opacity-50 transition duration-200"
                                placeholder="08xxxxxxxxxx">
                        </div>

                        <!-- Password -->
                        <div class="mb-4">
                            <label for="password" class="block text-white text-sm font-medium mb-2">
                                Password
                            </label>
                            <div class="relative">
                                <input type="password" id="password" name="password"
                                    class="w-full px-4 py-3 pr-12 rounded-lg bg-white bg-opacity-10 border border-white border-opacity-30 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-white focus:ring-opacity-50 transition duration-200"
                                    placeholder="Minimal 8 karakter">
                                <button type="button" 
                                        id="togglePassword"
                                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-white hover:text-gray-300 focus:outline-none transition duration-200">
                                    <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg id="eyeSlashIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Password Confirmation -->
                        <div class="mb-6">
                            <label for="password_confirmation" class="block text-white text-sm font-medium mb-2">
                                Konfirmasi Password
                            </label>
                            <div class="relative">
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    class="w-full px-4 py-3 pr-12 rounded-lg bg-white bg-opacity-10 border border-white border-opacity-30 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-white focus:ring-opacity-50 transition duration-200"
                                    placeholder="Ulangi password">
                                <button type="button" 
                                        id="togglePasswordConfirmation"
                                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-white hover:text-gray-300 focus:outline-none transition duration-200">
                                    <svg id="eyeIconConfirm" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg id="eyeSlashIconConfirm" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Register Button -->
                        <button type="submit"
                            id="registerBtn"
                            class="w-full bg-white text-[#5C3D2E] py-3 rounded-lg font-semibold hover:bg-gray-100 transition duration-300 shadow-lg">
                            Daftar
                        </button>
                    </form>

                    <!-- Login Link -->
                    <div class="mt-6 text-center">
                        <p class="text-gray-300 text-sm">
                            Sudah punya akun?
                            <a href="{{ route('login') }}" class="text-white font-medium hover:underline">
                                Login di sini
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('registerForm');
    const button = document.getElementById('registerBtn');
    const overlay = document.getElementById('loadingOverlay');
    const namaInput = document.getElementById('nama');
    const emailInput = document.getElementById('email');
    const noHpInput = document.getElementById('no_hp');
    const passwordInput = document.getElementById('password');
    const passwordConfirmationInput = document.getElementById('password_confirmation');
    const togglePassword = document.getElementById('togglePassword');
    const togglePasswordConfirmation = document.getElementById('togglePasswordConfirmation');
    const eyeIcon = document.getElementById('eyeIcon');
    const eyeSlashIcon = document.getElementById('eyeSlashIcon');
    const eyeIconConfirm = document.getElementById('eyeIconConfirm');
    const eyeSlashIconConfirm = document.getElementById('eyeSlashIconConfirm');
    const customError = document.getElementById('customError');
    const customErrorMessage = document.getElementById('customErrorMessage');

    // Function to show custom error
    function showError(message) {
        customErrorMessage.textContent = message;
        customError.classList.remove('hidden');
        
        // Scroll to error message
        customError.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        
        // Hide error after 5 seconds
        setTimeout(function() {
            customError.classList.add('hidden');
        }, 5000);
    }

    // Toggle password visibility
    if (togglePassword) {
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Toggle icon
            eyeIcon.classList.toggle('hidden');
            eyeSlashIcon.classList.toggle('hidden');
        });
    }

    // Toggle password confirmation visibility
    if (togglePasswordConfirmation) {
        togglePasswordConfirmation.addEventListener('click', function() {
            const type = passwordConfirmationInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordConfirmationInput.setAttribute('type', type);
            
            // Toggle icon
            eyeIconConfirm.classList.toggle('hidden');
            eyeSlashIconConfirm.classList.toggle('hidden');
        });
    }

    if (form) {
        form.addEventListener('submit', function(e) {
            // Hide previous errors
            customError.classList.add('hidden');
            
            // Validasi nama lengkap
            if (!namaInput.value.trim()) {
                e.preventDefault();
                showError('Nama lengkap tidak boleh kosong!');
                namaInput.focus();
                return false;
            }

            // Validasi email kosong
            if (!emailInput.value.trim()) {
                e.preventDefault();
                showError('Email tidak boleh kosong!');
                emailInput.focus();
                return false;
            }

            // Validasi format email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(emailInput.value.trim())) {
                e.preventDefault();
                showError('Format email tidak valid! Gunakan format: nama@email.com');
                emailInput.focus();
                return false;
            }

            // Validasi password kosong
            if (!passwordInput.value.trim()) {
                e.preventDefault();
                showError('Password tidak boleh kosong!');
                passwordInput.focus();
                return false;
            }

            // Validasi panjang password
            if (passwordInput.value.length < 8) {
                e.preventDefault();
                showError('Password harus minimal 8 karakter!');
                passwordInput.focus();
                return false;
            }

            // Validasi konfirmasi password kosong
            if (!passwordConfirmationInput.value.trim()) {
                e.preventDefault();
                showError('Konfirmasi password tidak boleh kosong!');
                passwordConfirmationInput.focus();
                return false;
            }

            // Validasi password match
            if (passwordInput.value !== passwordConfirmationInput.value) {
                e.preventDefault();
                showError('Password dan konfirmasi password tidak sama!');
                passwordConfirmationInput.focus();
                return false;
            }

            // Show loader overlay
            if (typeof showLoader === 'function') {
                showLoader();
            } else if (overlay) {
                overlay.classList.add('show');
                overlay.classList.remove('hidden');
            }
            
            // Disable button
            if (button) {
                button.disabled = true;
                button.style.opacity = '0.7';
                button.style.cursor = 'not-allowed';
            }
        });
    }
});
</script>

</body>

</html>
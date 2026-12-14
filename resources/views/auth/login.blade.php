<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Rainbow Roll Snack</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-purple-700 via-purple-600 to-indigo-800 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full p-8 space-y-6">
        <div class="text-center space-y-1">
            <a href="{{ route('home') }}" class="text-2xl font-extrabold text-purple-700">🌈 Rainbow Roll</a>
            <h1 class="text-xl font-extrabold text-slate-900 pt-2">Masuk ke Akun Anda</h1>
            <p class="text-xs text-slate-500">Gunakan Username atau Nomor Telepon yang terdaftar</p>
        </div>

        @if(session('success'))
            <div class="p-3.5 bg-emerald-50 border border-emerald-200 rounded-xl text-xs text-emerald-700 font-semibold">
                ✅ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="p-3.5 bg-red-50 border border-red-200 rounded-xl text-xs text-red-600 font-semibold space-y-1">
                @foreach($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Username atau Nomor Telepon *</label>
                <input type="text" name="login_id" value="{{ old('login_id') }}" required placeholder="Masukkan username atau nomor HP"
                       class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Password *</label>
                <div class="relative">
                    <input type="password" name="password" id="login-password" required placeholder="Masukkan password Anda"
                           class="w-full pl-4 pr-11 py-2.5 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <button type="button" onclick="togglePassword('login-password', this)" title="Tampilkan / Sembunyikan Password"
                            class="absolute inset-y-0 right-0 px-3.5 flex items-center text-slate-400 hover:text-purple-600 focus:outline-none">
                        <svg class="w-5 h-5 icon-eye" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg class="w-5 h-5 icon-eye-off hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="w-full py-3 bg-purple-600 hover:bg-purple-700 text-white font-extrabold text-sm rounded-xl shadow-md transition">
                Masuk Sekarang
            </button>
        </form>

        <div class="text-center space-y-2 pt-1">
            <p class="text-xs text-slate-500">
                Belum punya akun? <a href="{{ route('register') }}" class="font-bold text-purple-700 hover:underline">Daftar Pelanggan</a>
            </p>
            <p class="text-xs">
                <a href="{{ route('home') }}" class="text-slate-400 hover:text-slate-600">← Kembali ke Beranda</a>
            </p>
        </div>
    </div>

    <script>
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const eyeOpen = btn.querySelector('.icon-eye');
            const eyeOff = btn.querySelector('.icon-eye-off');

            if (input.type === 'password') {
                input.type = 'text';
                eyeOpen.classList.add('hidden');
                eyeOff.classList.remove('hidden');
            } else {
                input.type = 'password';
                eyeOpen.classList.remove('hidden');
                eyeOff.classList.add('hidden');
            }
        }
    </script>
</body>
</html>
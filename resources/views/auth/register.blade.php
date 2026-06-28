<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru — StokGudang</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-body bg-surface-100 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-2xl border border-surface-300/50 shadow-dropdown overflow-hidden animate-scale-in">
        {{-- Header --}}
        <div class="bg-navy-700 px-8 py-6 text-center text-white relative">
            <div class="w-12 h-12 bg-accent-500 rounded-xl flex items-center justify-center shadow-lg mx-auto mb-3">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
            </div>
            <h1 class="text-xl font-heading font-bold">StokGudang</h1>
            <p class="text-white/60 text-sm mt-1">Daftarkan akun administrator baru</p>
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('register') }}" class="p-8 space-y-5">
            @csrf

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <div>
                <label for="name" class="form-label">Nama Lengkap</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                       placeholder="Masukkan nama lengkap Anda" class="form-input">
            </div>

            <div>
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                       placeholder="nama@email.com" class="form-input">
            </div>

            <div>
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" required
                       placeholder="Minimal 8 karakter" class="form-input">
            </div>

            <div>
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required
                       placeholder="Ulangi password Anda" class="form-input">
            </div>

            <button type="submit" class="btn-primary w-full py-3 mt-2">
                Daftar Akun
            </button>

            <div class="text-center pt-3 border-t border-surface-100">
                <p class="text-sm text-surface-600">
                    Sudah memiliki akun? 
                    <a href="{{ route('login') }}" class="font-semibold text-accent-500 hover:text-accent-600 transition-colors">Masuk di sini</a>
                </p>
            </div>
        </form>
    </div>

</body>
</html>

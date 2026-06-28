<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — StokGudang</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-body bg-surface-100 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-2xl border border-surface-300/50 shadow-dropdown overflow-hidden animate-scale-in">
        {{-- Header --}}
        <div class="bg-navy-700 px-8 py-6 text-center text-white relative">
            <div class="w-12 h-12 bg-accent-500 rounded-xl flex items-center justify-center shadow-lg mx-auto mb-3">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
            <h1 class="text-xl font-heading font-bold">StokGudang</h1>
            <p class="text-white/60 text-sm mt-1">Silakan masuk ke akun Anda</p>
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('login') }}" class="p-8 space-y-6">
            @csrf

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <div>
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                       placeholder="nama@email.com" class="form-input">
            </div>

            <div>
                <div class="flex justify-between items-center mb-1.5">
                    <label for="password" class="form-label mb-0">Password</label>
                </div>
                <input type="password" name="password" id="password" required
                       placeholder="••••••••" class="form-input">
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="remember" id="remember" 
                       class="h-4 w-4 rounded border-surface-300 text-accent-500 focus:ring-accent-500/20">
                <label for="remember" class="ml-2 text-sm text-surface-600 font-medium">Ingat Saya</label>
            </div>

            <button type="submit" class="btn-primary w-full py-3">
                Masuk
            </button>

            <div class="text-center pt-3 border-t border-surface-100">
                <p class="text-sm text-surface-600">
                    Belum memiliki akun? 
                    <a href="{{ route('register') }}" class="font-semibold text-accent-500 hover:text-accent-600 transition-colors">Daftar sekarang</a>
                </p>
            </div>
        </form>
    </div>

</body>
</html>

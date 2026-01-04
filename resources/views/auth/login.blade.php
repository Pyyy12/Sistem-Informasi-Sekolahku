<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa - Sistem Presensi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-blue-100 overflow-hidden border border-white">
            
            <div class="bg-blue-600 p-10 text-center">
                <h2 class="text-white text-3xl font-extrabold uppercase tracking-tighter">Login Siswa</h2>
                <p class="text-blue-100 text-sm mt-2 opacity-80 font-medium">Sistem Presensi Digital v2.0</p>
            </div>

            <div class="p-10">
                @if (session('status'))
                    <div class="mb-6 p-4 bg-green-50 border border-green-100 text-green-600 rounded-2xl text-sm font-bold text-center">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-6">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Email Sekolah</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus 
                            class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-slate-50 focus:border-blue-500 focus:bg-white focus:outline-none transition-all duration-300 text-slate-800 font-bold placeholder-slate-300 shadow-sm"
                            placeholder="nama@sekolah.sch.id">
                        @error('email')
                            <p class="text-red-500 text-xs mt-2 ml-2 font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <div class="flex justify-between items-center mb-2 ml-1">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Kata Sandi</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-[10px] text-blue-600 font-extrabold hover:text-blue-800 transition">LUPA SANDI?</a>
                            @endif
                        </div>
                        <input id="password" type="password" name="password" required 
                            class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-slate-50 focus:border-blue-500 focus:bg-white focus:outline-none transition-all duration-300 text-slate-800 font-bold placeholder-slate-300 shadow-sm"
                            placeholder="••••••••">
                        @error('password')
                            <p class="text-red-500 text-xs mt-2 ml-2 font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center mt-6 mb-8 ml-1">
                        <input id="remember_me" type="checkbox" name="remember" class="w-5 h-5 rounded-lg border-slate-300 text-blue-600 shadow-sm focus:ring-blue-500 cursor-pointer">
                        <label for="remember_me" class="ml-3 text-xs text-slate-500 font-bold cursor-pointer">Ingat Saya di Perangkat Ini</label>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 active:scale-[0.97] text-white font-black py-5 rounded-2xl shadow-xl shadow-blue-200 transition-all duration-200 uppercase tracking-widest text-sm">
                        Masuk ke Dashboard
                    </button>
                </form>

                <div class="mt-10 text-center pt-8 border-t border-slate-50">
                    <p class="text-xs text-slate-400 font-bold uppercase tracking-tight">
                        Belum terdaftar? 
                        <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-800 underline decoration-2 underline-offset-4 ml-1">Buat Akun Siswa</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Login - AmikomEventHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="bg-indigo-950 text-white min-h-screen flex items-center justify-center p-6">
    <div class="max-w-md w-full bg-white text-slate-900 rounded-[2rem] p-8 shadow-2xl">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-indigo-600 rounded-2xl flex items-center justify-center text-white font-bold text-2xl mx-auto mb-4">AH</div>
            <h1 class="text-2xl font-black">Masuk Member</h1>
            <p class="text-slate-500">Akses dashboard akun dan riwayat tiket Anda.</p>
        </div>

        @if($errors->any())
            <div class="bg-rose-100 text-rose-700 p-4 rounded-xl mb-6 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('member.login.post') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-600 outline-none transition font-medium" required>
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Kata Sandi</label>
                <input type="password" name="password" class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-600 outline-none transition font-medium" required>
            </div>
            <div class="flex items-center justify-between text-sm text-slate-500">
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                    Ingat saya
                </label>
            </div>
            <button type="submit" class="w-full py-4 bg-indigo-600 text-white rounded-2xl font-black text-xl shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition">Masuk</button>
        </form>

        <div class="mt-6">
            <a href="{{ route('member.login.google') }}" class="flex items-center justify-center gap-3 w-full py-4 border border-slate-200 rounded-2xl text-slate-700 bg-white hover:bg-slate-100 transition">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-slate-100 text-lg font-black">G</span>
                <span class="font-semibold">Masuk dengan Google</span>
            </a>
        </div>

        <div class="mt-8 text-center text-sm text-slate-500">
            <p>Butuh akun member? Hubungi admin untuk aktivasi.</p>
            <a href="{{ route('partner.home') }}" class="inline-block mt-4 text-indigo-600 font-bold hover:underline">Ingin menjadi partner?</a>
        </div>
    </div>
</body>
</html>

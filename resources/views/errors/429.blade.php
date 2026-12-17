<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>429 | Terlalu Banyak Permintaan - PT Indostorage Solusi Teknologi</title>
    <script src="{{ asset('js/tailwindcss.js') }}"></script>
    <script>
        if (typeof tailwind === 'undefined') {
            document.write('<script src="https://cdn.tailwindcss.com"><\/script>');
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex items-center justify-center p-6">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-lg border border-slate-200 p-8 text-center">
        <div class="w-14 h-14 mx-auto mb-4 rounded-full bg-rose-50 border border-rose-200 flex items-center justify-center text-rose-600">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <p class="text-xs font-bold uppercase tracking-widest text-rose-600 mb-1">429 | Terlalu Banyak Permintaan</p>
        <h1 class="text-xl font-bold text-slate-900 mb-2">Mohon Tunggu Sebentar</h1>
        <p class="text-sm text-slate-600 leading-relaxed mb-6">
            {{ $exception->getMessage() ?: 'Anda telah melebihi batas pengiriman permintaan untuk mencegah spam. Silakan tunggu beberapa menit sebelum mencoba kembali.' }}
        </p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : url('/') }}"
               class="px-5 py-2.5 bg-slate-900 hover:bg-red-600 text-white text-xs font-semibold rounded-lg transition">
                Kembali
            </a>
            <a href="{{ url('/') }}"
               class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition">
                Ke Beranda
            </a>
        </div>
    </div>
</body>
</html>


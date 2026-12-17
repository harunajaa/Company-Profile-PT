@extends('layouts.app')

@section('title', $service->title . ' - IndoStorage Solution')

@section('content')

<!-- Background abu-abu terang -->
<section class="bg-slate-50 py-24">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl lg:text-5xl font-bold text-slate-900 mb-6">{{ $service->title }}</h1>
        <p class="text-lg text-slate-600 leading-relaxed">{{ $service->short_description }}</p>
    </div>
</section>

<section class="py-16 bg-white">
    <!-- Container lebar -->
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Deskripsi Utama -->
        <div class="prose prose-slate max-w-none text-slate-700 leading-relaxed">
            {!! nl2br(e($service->description)) !!}
        </div>

        <!-- ================= MULAI BAGIAN SERVICES PROVIDED ================= -->
        @if($service->details && $service->details->count() > 0)
            <div class="mt-16">
                <h2 class="text-3xl font-bold text-slate-900 mb-8">{{ __('services.detail_title') }}</h2>
                
                <div class="space-y-4">
                    {{-- Looping memanggil semua data dari tabel service_details --}}
                    @foreach($service->details as $index => $detail)
                        
                        <details class="group" {{ $index === 0 ? 'open' : '' }}>
                            
                            {{-- Judul Accordion --}}
                            <summary class="flex items-center cursor-pointer list-none font-bold text-lg text-slate-900 py-2 hover:text-primary-600 transition-colors">
                                <!-- Icon Plus / Minus dengan animasi putar (rotate) -->
                                <span class="mr-4 text-xl font-bold w-4 text-center transition-transform duration-300 group-open:rotate-180">
                                    <span class="group-open:hidden">+</span>
                                    <span class="hidden group-open:inline">-</span>
                                </span>
                                {{ $detail->title }}
                            </summary>
                            
                            {{-- Isi Accordion (Deskripsi) --}}
                            <div class="mt-3 p-5 border border-slate-200 text-slate-600 leading-relaxed bg-white shadow-sm">
                                {!! nl2br(e($detail->description)) !!}
                            </div>
                            
                        </details>
                        
                    @endforeach
                </div>
            </div>
        @endif
        <!-- ================= AKHIR BAGIAN SERVICES PROVIDED ================= -->

        <!-- Tombol Kembali -->
        <div class="mt-16 pt-8 border-t border-slate-100">
            <a href="{{ route('home') }}#services" class="text-primary-600 font-semibold hover:underline flex items-center gap-2">
                &larr; {{ __('services.back') }}
            </a>
        </div>

    </div>
</section>

<!-- ================= TAMBAHAN CSS UNTUK ANIMASI ================= -->
<style>
    /* Menghilangkan tanda panah default bawaan browser Safari/Chrome lama */
    details > summary::-webkit-details-marker {
        display: none;
    }

    /* Membuat animasi efek gulung/kescroll ke bawah saat details terbuka */
    details[open] summary ~ * {
        animation: scrollDown 0.4s ease-in-out;
    }

    @keyframes scrollDown {
        0% {
            /* Konten dipotong 100% dari bawah (tidak terlihat) */
            clip-path: inset(0 0 100% 0); 
        }
        100% {
            /* Konten tidak dipotong sama sekali (terlihat penuh) */
            clip-path: inset(0 0 0 0); 
        }
    }
</style>
@endsection

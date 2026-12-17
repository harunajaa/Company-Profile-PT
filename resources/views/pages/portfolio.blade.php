@extends('layouts.app')

@section('title', 'Berita & Acara - PT. Indostorage Solusi Teknologi')

@section('content')

<!-- HEADER SECTION (Matching the clean style of other pages) -->
<section class="bg-slate-50 py-20 lg:py-24 border-b border-slate-200 text-center">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="inline-block text-xs font-bold text-red-600 tracking-[0.25em] uppercase mb-3">
            Berita &amp; Acara
        </span>
        <h1 class="text-4xl sm:text-5xl font-extrabold text-slate-900 tracking-tight mb-4">
            Pembaruan tentang berita terkini
        </h1>
        <p class="text-base sm:text-lg text-slate-600 max-w-2xl mx-auto leading-relaxed">
            Informasi dan kabar terbaru seputar inovasi, pencapaian, serta kolaborasi strategis PT Indostorage Solusi Teknologi.
        </p>
    </div>
</section>

<!-- MAIN CONTENT SECTION -->
<section class="py-16 bg-white min-h-[600px]" x-data="{ activeCategory: 'all' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- CATEGORY FILTER TABS (Matching Image 2 with red active underline) -->
        <div class="border-b border-slate-200 mb-12">
            <div class="flex items-center justify-start sm:justify-center space-x-6 sm:space-x-10 overflow-x-auto no-scrollbar -mb-px">
                <button 
                    type="button"
                    @click="activeCategory = 'all'"
                    :class="activeCategory === 'all' 
                        ? 'border-red-600 text-red-600 font-semibold' 
                        : 'border-transparent text-slate-700 hover:text-red-600 hover:border-slate-300 font-medium'"
                    class="whitespace-nowrap py-3.5 px-1 border-b-2 text-xs sm:text-sm uppercase tracking-wider transition-all duration-200 cursor-pointer">
                    Semua Berita
                </button>

                @foreach($categories as $category)
                    <button 
                        type="button"
                        @click="activeCategory = '{{ $category }}'"
                        :class="activeCategory === '{{ $category }}' 
                            ? 'border-red-600 text-red-600 font-semibold' 
                            : 'border-transparent text-slate-700 hover:text-red-600 hover:border-slate-300 font-medium'"
                        class="whitespace-nowrap py-3.5 px-1 border-b-2 text-xs sm:text-sm uppercase tracking-wider transition-all duration-200 cursor-pointer">
                        {{ $category }}
                    </button>
                @endforeach
            </div>
        </div>

        @if($portfolios->isEmpty())
            <div class="text-center py-20 bg-slate-50 rounded-2xl border border-slate-100">
                <svg class="w-16 h-16 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                </svg>
                <p class="text-slate-600 font-medium text-lg">Belum ada berita yang tersedia.</p>
            </div>
        @else
            <!-- 2-COLUMN GRID OF HORIZONTAL NEWS CARDS (Matching Image 2) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10">
                @foreach($portfolios as $portfolio)
                    <article 
                        x-show="activeCategory === 'all' || activeCategory === '{{ $portfolio->category }}'"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 transform -translate-y-2"
                        x-transition:enter-end="opacity-100 transform translate-y-0"
                        class="group bg-white p-5 rounded-2xl border border-slate-200/80 hover:border-red-300 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col sm:flex-row items-start gap-5">
                        
                        <!-- Thumbnail Image -->
                        <div class="relative w-full sm:w-44 h-44 rounded-xl overflow-hidden shrink-0 bg-slate-100 shadow-inner">
                            <a href="{{ route('portfolio.detail', $portfolio->slug) }}" class="block w-full h-full">
                                <img 
                                    src="{{ $portfolio->image_url }}" 
                                    alt="{{ $portfolio->project_title }}" 
                                    class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                            </a>
                            @if($portfolio->category)
                                <span class="absolute top-2.5 left-2.5 bg-white/95 backdrop-blur-sm text-slate-800 text-[10px] font-bold px-2.5 py-0.5 rounded shadow-sm uppercase tracking-wider">
                                    {{ $portfolio->category }}
                                </span>
                            @endif
                        </div>

                        <!-- Content Details -->
                        <div class="flex-1 flex flex-col justify-between h-full w-full">
                            <div>
                                <a href="{{ route('portfolio.detail', $portfolio->slug) }}">
                                    <h2 class="text-lg sm:text-xl font-bold text-slate-900 group-hover:text-red-600 transition-colors duration-200 leading-snug line-clamp-2">
                                        {{ $portfolio->project_title }}
                                    </h2>
                                </a>

                                <!-- Category & Date Meta (Matching Image 2 metadata line) -->
                                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mt-2.5">
                                    {{ strtoupper($portfolio->category ?? 'Berita') }}, {{ strtoupper($portfolio->client_name) }} / {{ $portfolio->project_date ? $portfolio->project_date->translatedFormat('F d, Y') : 'September 14, 2026' }}
                                </p>

                                <p class="text-sm text-slate-600 mt-2.5 line-clamp-2 leading-relaxed">
                                    {{ $portfolio->description }}
                                </p>
                            </div>

                            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                                <a href="{{ route('portfolio.detail', $portfolio->slug) }}" class="inline-flex items-center text-xs font-semibold text-red-600 hover:text-black group-hover:translate-x-1 transition-all duration-200">
                                    <span>Baca Selengkapnya</span>
                                    <svg class="w-3.5 h-3.5 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </a>
                                <span class="text-[11px] text-slate-400 font-medium">
                                    {{ $portfolio->client_name }}
                                </span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if($portfolios->hasPages())
                <div class="mt-14 pt-8 border-t border-slate-100">
                    {{ $portfolios->links() }}
                </div>
            @endif
        @endif

    </div>
</section>

@endsection

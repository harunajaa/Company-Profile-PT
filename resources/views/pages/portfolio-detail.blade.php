@extends('layouts.app')

@section('title', $portfolio->project_title . ' - PT. Indostorage Solusi Teknologi')

@section('content')

<!-- BREADCRUMB & HEADER SECTION (Matching py-20 lg:py-24 and max-w-5xl of other pages) -->
<section class="bg-slate-50 py-16 lg:py-20 border-b border-slate-200">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumbs -->
        <nav class="flex items-center space-x-2 text-xs sm:text-sm text-slate-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-red-600 transition-colors">Beranda</a>
            <span>/</span>
            <a href="{{ route('portfolio') }}" class="hover:text-red-600 transition-colors">Berita &amp; Acara</a>
            @if($portfolio->category)
                <span>/</span>
                <span class="text-red-600 font-semibold">{{ $portfolio->category }}</span>
            @endif
        </nav>

        <!-- Category Badge -->
        <div class="mb-4">
            <span class="inline-block bg-red-50 text-red-600 border border-red-200 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                {{ $portfolio->category ?? 'Berita' }}
            </span>
        </div>

        <!-- Title -->
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight mb-6">
            {{ $portfolio->project_title }}
        </h1>

        <!-- Metadata Bar -->
        <div class="flex flex-wrap items-center gap-y-3 gap-x-6 text-xs sm:text-sm text-slate-500 pt-6 border-t border-slate-200">
            <!-- Publisher / Source -->
            <div class="flex items-center gap-2 font-medium text-slate-700">
                <svg class="w-4 h-4 text-red-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                </svg>
                <span>Sumber: {{ $portfolio->client_name }}</span>
            </div>

            <!-- Date -->
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>{{ $portfolio->project_date ? $portfolio->project_date->translatedFormat('d F Y') : '14 Januari 2026' }}</span>
            </div>

            <!-- Reading Time -->
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Estimasi 3 menit baca</span>
            </div>
        </div>

    </div>
</section>

<!-- ARTICLE CONTENT SECTION (Matching py-16 lg:py-20 and max-w-5xl container) -->
<section class="py-16 lg:py-20 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Featured Image -->
        <div class="mb-10 rounded-2xl overflow-hidden border border-slate-200 shadow-sm bg-slate-100">
            <img 
                src="{{ $portfolio->image_url }}" 
                alt="{{ $portfolio->project_title }}" 
                class="w-full h-auto max-h-[520px] object-cover object-center">
            @if($portfolio->client_name)
                <div class="px-6 py-3 bg-slate-50 border-t border-slate-100 text-xs text-slate-500 italic flex items-center justify-between">
                    <span>Dokumentasi: {{ $portfolio->client_name }}</span>
                    <span>PT Indostorage Solusi Teknologi</span>
                </div>
            @endif
        </div>

        <!-- Article Lead / Excerpt -->
        @if($portfolio->description)
            <div class="p-6 md:p-8 mb-10 bg-slate-50 border-l-4 border-red-600 rounded-r-xl">
                <p class="text-base sm:text-lg text-slate-700 font-medium leading-relaxed">
                    {{ $portfolio->description }}
                </p>
            </div>
        @endif

        <!-- Full Rich Article Content (Consistent typography matching About & Services) -->
        <div class="article-content text-slate-600 leading-relaxed text-base sm:text-lg">
            {!! $portfolio->content !!}
        </div>

        <!-- Original Source Box -->
        @if($portfolio->source_url)
            <div class="mt-14 p-6 md:p-8 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
                <div class="flex items-start gap-4">
                    <div class="p-3 bg-white rounded-xl shadow-xs border border-slate-200 text-red-600 shrink-0 mt-0.5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-base font-bold text-slate-900">Rujukan &amp; Sumber Informasi Asli</h4>
                        <p class="text-sm text-slate-600 mt-1">
                            Liputan berita ini pertama kali dipublikasikan oleh <strong>{{ $portfolio->client_name }}</strong>.
                        </p>
                    </div>
                </div>
                <a 
                    href="{{ $portfolio->source_url }}" 
                    target="_blank" 
                    rel="noopener noreferrer" 
                    class="inline-flex items-center gap-2 px-6 py-3 bg-white hover:bg-slate-900 hover:text-white text-slate-800 text-sm font-semibold rounded-lg border border-slate-300 transition-all duration-200 shrink-0 shadow-xs">
                    <span>Lihat Halaman Asli</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
            </div>
        @endif

        <!-- Action / Navigation Footer -->
        <div class="mt-12 pt-8 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
            <a 
                href="{{ route('portfolio') }}" 
                class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 hover:text-red-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Kembali ke Semua Berita</span>
            </a>

            <div class="flex items-center gap-2 text-xs text-slate-500">
                <span>Bagikan:</span>
                <button 
                    type="button" 
                    onclick="if (navigator.share) { navigator.share({title: document.title, url: window.location.href}); } else { navigator.clipboard.writeText(window.location.href); alert('Tautan berita berhasil disalin ke clipboard!'); }"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-200 hover:border-slate-300 text-slate-700 hover:bg-slate-50 transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                    <span>Salin Tautan</span>
                </button>
            </div>
        </div>

    </div>
</section>

<!-- RELATED ARTICLES SECTION (Matching py-20 and max-w-7xl) -->
@if($relatedPortfolios && $relatedPortfolios->count() > 0)
<section class="py-16 lg:py-20 bg-slate-50 border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex items-center justify-between mb-10">
            <div>
                <span class="text-xs font-bold text-red-600 uppercase tracking-widest block mb-1">Kabar Lainnya</span>
                <h3 class="text-2xl sm:text-3xl font-bold text-slate-900">Berita Terkait</h3>
            </div>
            <a href="{{ route('portfolio') }}" class="text-sm font-semibold text-red-600 hover:text-black transition">
                Lihat Semua &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($relatedPortfolios as $related)
                <article class="group bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-lg transition-all duration-300 flex flex-col">
                    <div class="relative h-48 w-full bg-slate-100 overflow-hidden shrink-0">
                        <a href="{{ route('portfolio.detail', $related->slug) }}" class="block w-full h-full">
                            <img 
                                src="{{ $related->image_url }}" 
                                alt="{{ $related->project_title }}" 
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </a>
                        @if($related->category)
                            <span class="absolute top-3 left-3 bg-white/95 backdrop-blur-sm text-slate-800 text-[10px] font-bold px-2.5 py-0.5 rounded shadow-xs uppercase tracking-wider">
                                {{ $related->category }}
                            </span>
                        @endif
                    </div>
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">
                                {{ $related->client_name }} / {{ $related->project_date ? $related->project_date->translatedFormat('d M Y') : '' }}
                            </p>
                            <a href="{{ route('portfolio.detail', $related->slug) }}">
                                <h4 class="text-base sm:text-lg font-bold text-slate-900 group-hover:text-red-600 transition-colors line-clamp-2 leading-snug">
                                    {{ $related->project_title }}
                                </h4>
                            </a>
                            <p class="text-sm text-slate-600 mt-2.5 line-clamp-2 leading-relaxed">
                                {{ $related->description }}
                            </p>
                        </div>
                        <div class="mt-5 pt-4 border-t border-slate-100">
                            <a href="{{ route('portfolio.detail', $related->slug) }}" class="text-xs font-semibold text-red-600 hover:text-black inline-flex items-center gap-1 group-hover:translate-x-1 transition-all duration-200">
                                <span>Baca Selengkapnya</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

    </div>
</section>
@endif

<style>
    /* Styling isi artikel agar ritme margin dan padding serasi dengan halaman About dan Layanan */
    .article-content p {
        margin-bottom: 1.5rem;
        line-height: 1.8;
    }
    .article-content p:last-child {
        margin-bottom: 0;
    }
    .article-content h3 {
        font-size: 1.5rem;
        line-height: 2rem;
        font-weight: 700;
        color: #0f172a;
        margin-top: 2.25rem;
        margin-bottom: 1rem;
        padding-top: 0.5rem;
    }
    .article-content blockquote {
        border-left: 4px solid #dc2626;
        padding: 1.25rem 1.5rem;
        margin: 2rem 0;
        font-style: italic;
        color: #334155;
        background-color: #f8fafc;
        border-radius: 0 0.75rem 0.75rem 0;
        line-height: 1.8;
    }
    .article-content ul, 
    .article-content ol {
        margin: 1.75rem 0;
        padding-left: 1.75rem;
    }
    .article-content ul {
        list-style-type: disc;
    }
    .article-content ol {
        list-style-type: decimal;
    }
    .article-content li {
        margin-bottom: 0.75rem;
        line-height: 1.75;
    }
</style>

@endsection

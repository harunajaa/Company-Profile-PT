@extends('layouts.app')

@section('title', 'Our Services - IndoStorage Solution')

@section('content')

<section class="bg-gradient-to-br from-dark to-primary-900 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl lg:text-5xl font-extrabold text-white mb-4">{{ __('services.title') }}</h1>
        <p class="text-slate-300 max-w-2xl mx-auto">Comprehensive IT Infrastructure and Data Storage solutions tailored to your business needs.</p>
    </div>
</section>

<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($services->isEmpty())
            <div class="text-center py-16">
                <p class="text-slate-500 text-lg">{{ __('services.empty') }}.</p>
            </div>
        @else
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($services as $service)
                    <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl transition border border-slate-100 flex flex-col">
                        <div class="w-14 h-14 rounded-xl bg-primary-600 flex items-center justify-center mb-5">
                            <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 00-2-2v-4a2 2 0 00-2-2" /></svg>
                        </div>
                        <h3 class="text-xl font-bold text-dark mb-3">{{ $service->title }}</h3>
                        <p class="text-slate-600 text-sm leading-relaxed mb-5 flex-1">{{ $service->short_description }}</p>
                        <a href="{{ route('services.detail', $service->slug) }}" class="text-primary-600 text-sm font-semibold hover:underline">{{ __('services.learn_more') }} &rarr;</a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>



@endsection

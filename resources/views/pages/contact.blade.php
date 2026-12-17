@extends('layouts.app')

@section('title', 'Contact Us - IndoStorage Solution')

@section('content')
<section class="bg-white min-h-screen py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
            
            <div class="p-6 md:p-8 border border-slate-100 -lg shadow-sm">
                <p class="text-xs font-semibold text-[#cc0000] tracking-wider uppercase mb-2">{{ __('contact.title') }}</p>
                
                <h1 class="text-3xl md:text-4xl font-bold text-slate-900 mb-3">{{ __('contact.question') }}</h1>
                <p class="text-slate-600 text-sm mb-6">
                    {{ __('contact.feedback') }}
                </p>

                @if(session('success'))
                    <div class="mb-4 p-3  bg-green-50 text-green-700 text-xs">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 p-3  bg-red-50 text-red-700 text-xs">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @elseif(session('error'))
                    <div class="mb-4 p-3 bg-red-50 text-red-700 text-xs">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_form_time" value="{{ \Illuminate\Support\Facades\Crypt::encrypt(time()) }}">
                    <div>
                        <input type="text" name="name" value="{{ old('name') }}" required
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 -md text-sm text-slate-800 focus:outline-none focus:border-slate-400 placeholder-slate-400"
                            placeholder="{{ __('contact.name') }}">
                    </div>

                    <div>
                        <input type="email" name="email" value="{{ old('email') }}" required
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 -md text-sm text-slate-800 focus:outline-none focus:border-slate-400 placeholder-slate-400"
                            placeholder="{{ __('contact.email') }}">
                    </div>

                    <div>
                        <textarea name="message" rows="5" required
    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 -none text-sm text-slate-800 focus:outline-none focus:border-slate-400 placeholder-slate-400 resize-y min-h-[130px]"
    placeholder="{{ __('contact.message') }}">{{ old('message') }}</textarea>
                    </div>

                    <button type="submit" class="group relative w-full flex justify-center items-center py-3 px-6 bg-[#cc0000] text-white font-semibold text-sm rounded-none transition-colors duration-300 hover:bg-black overflow-hidden">
    
    <!-- Teks Pertama: Bergerak ke atas dan memudar -->
    <span class="transition-all duration-300 ease-out transform group-hover:-translate-y-8 group-hover:opacity-0">
        {{ __('contact.submit') }}
    </span>
    
    <!-- Teks Kedua: Muncul dari bawah dan menjadi jelas -->
    <span class="absolute transition-all duration-300 ease-out transform translate-y-8 opacity-0 group-hover:translate-y-0 group-hover:opacity-100">
        {{ __('contact.submit') }}
    </span>

</button>
                </form>
            </div>

            <div class="h-[500px] lg:h-[600px] w-full -lg overflow-hidden border border-slate-200 shadow-sm relative">
                <iframe 
                    class="w-full h-full border-0"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d594.1755519589234!2d106.79208946531425!3d-6.387912313370496!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69e936713c6717%3A0xa701a1955a8928a7!2sPT.%20NashTa%20Global%20Utama%20(%20IT%20Solutions%20Consultant%20)!5e0!3m2!1sen!2sus!4v1786432585394!5m2!1en!2sus"
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

        </div>
    </div>
</section>
@endsection

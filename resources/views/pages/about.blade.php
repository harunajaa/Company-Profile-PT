@extends('layouts.app')

@section('title', 'About Us - PT. Indostorage Solusi Teknologi')

@section('content')

<section class="bg-slate-50 py-24 text-center">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-slate-900 tracking-tight mb-6">
            {{ __('hero.tagline') }}
        </h1>
        <p class="text-slate-600 text-lg leading-relaxed max-w-2xl mx-auto">
            We are dedicated to delivering end-to-end technology solutions from infrastructure to cyber security, that empower organizations across industries to grow, compete, and thrive in the digital era.
        </p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-slate-900 mb-8">
            PT. Indostorage Solusi Teknologi
        </h2>
        
        <div class="space-y-6 text-slate-600 leading-relaxed text-base">
            <p>
                Founded in <strong>2017</strong>, PT Indostorage Solusi Teknologi is an IT Consultancy and System Integrator company committed to delivering innovative, reliable, and impactful information technology solutions for organizations across Indonesia.
            </p>
            <p>
                Over nearly a decade of operations, we have built a strong reputation as a trusted digital transformation partner, serving a wide range of organizations from mid-to-large-scale private enterprises to government institutions across various industry sectors. Client trust is the cornerstone that drives us to continually grow and innovate.
            </p>
            <p>
                Our core strength lies in our <strong>experienced team of internationally certified technical professionals</strong>, each holding validated competencies through leading industry certifications. This ensures that every solution we design and implement meets world-class quality and security standards. From infrastructure engineers and cybersecurity experts to data architects and software developers, we have the right expertise for every technology challenge your organization faces.
            </p>
            <p>
                We are proud to have served clients across <strong>diverse industry sectors</strong>, in both private and government environments. This breadth of experience enables us to deeply understand the unique context, challenges, and regulatory landscape of each sector, ensuring the solutions we deliver are always relevant, precisely targeted, and capable of generating maximum business value.
            </p>
            <p>
                We are more than just a technology product or service provider. We position ourselves as a <strong>long-term strategic partner</strong> that deeply understands your business needs, provides honest and objective recommendations, and stands by your side at every stage of your digital transformation journey, from planning and implementation to continuous post-project support.
            </p>
        </div>
    </div>
</section>

<section class="py-20 bg-slate-50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-8 items-start">
            
            <div class="lg:col-span-5">
                <span class="inline-block bg-red-100 text-red-600 text-xs font-semibold px-2.5 py-1 rounded mb-4">
                    {{ __('hero.about_us') }}
                </span>
                <h2 class="text-4xl font-bold text-slate-900 leading-tight">
                    {{ __('hero.big_small') }}
                </h2>
            </div>

            <div class="lg:col-span-7" x-data="{ activeTab: 'customer' }">
    <div class="grid grid-cols-3 bg-white shadow-sm overflow-hidden border-b border-slate-200">
        <button 
            @click="activeTab = 'customer'" 
            :class="activeTab === 'customer' ? 'bg-red-600 text-white font-medium' : 'bg-white text-slate-800 hover:text-red-600 font-medium'"
            class="py-3 px-4 text-center transition-colors duration-200">
            Customer focus
        </button>

        <button 
            @click="activeTab = 'teamwork'" 
            :class="activeTab === 'teamwork' ? 'bg-red-600 text-white font-medium' : 'bg-white text-slate-800 hover:text-red-600 font-medium'"
            class="py-3 px-4 text-center transition-colors duration-200">
            Teamwork
        </button>

        <button 
            @click="activeTab = 'integrity'" 
            :class="activeTab === 'integrity' ? 'bg-red-600 text-white font-medium' : 'bg-white text-slate-800 hover:text-red-600 font-medium'"
            class="py-3 px-4 text-center transition-colors duration-200">
            Integrity
        </button>
    </div>

    <div class="pt-8">
        <div x-show="activeTab === 'customer'" x-cloak>
            <p class="text-slate-700 leading-relaxed text-lg">
                Trust is built through honesty and consistency. We uphold transparency, take full accountability for every commitment, and always prioritize our clients' best interests in every step we take.
            </p>
        </div>

        <div x-show="activeTab === 'teamwork'" x-cloak>
            <p class="text-slate-700 leading-relaxed text-lg">
                At the heart of our vision is a future where businesses harness the power of technology to achieve remarkable feats. We envision a world where every entrepreneur, startup, and enterprise has access to advanced tools.
            </p>
        </div>

        <div x-show="activeTab === 'integrity'" x-cloak>
            <p class="text-slate-700 leading-relaxed text-lg">
                We uphold the highest ethical standards, ensuring transparency, honesty, and trust in all our interactions. Innovation fuels our creativity, driving us to explore new horizons and develop groundbreaking solutions.
            </p>
        </div>
    </div>
</div>
        </div>
    </div>
</section>

@endsection

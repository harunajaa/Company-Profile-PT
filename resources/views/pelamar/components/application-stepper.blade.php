{{-- ApplicationStepper Component: Stepper 4 tahap seleksi responsif (horizontal desktop, vertikal mobile) --}}
@props([
    'stepper' => [],
])

@php
    $steps = [
        1 => $stepper[1] ?? ['name' => 'Berkas Masuk', 'state' => 'completed', 'subtext' => ''],
        2 => $stepper[2] ?? ['name' => 'Seleksi Berkas', 'state' => 'upcoming', 'subtext' => ''],
        3 => $stepper[3] ?? ['name' => 'Tes & Wawancara', 'state' => 'upcoming', 'subtext' => ''],
        4 => $stepper[4] ?? ['name' => 'Keputusan Akhir', 'state' => 'upcoming', 'subtext' => ''],
    ];
@endphp

<div class="w-full max-w-3xl mx-auto py-4">

    {{-- Desktop Horizontal Stepper (Tampil pada layar >= 640px) --}}
    <div class="hidden sm:block">
        <div class="relative flex items-start justify-between">
            
            {{-- Garis Penghubung Horizontal Antar Tahap --}}
            <div class="absolute top-5 left-10 right-10 h-0.5 bg-slate-200 -z-0">
                @php
                    // Hitung progres bar berdasarkan step terakhir yang completed
                    $completedCount = 0;
                    foreach ($steps as $idx => $s) {
                        if ($s['state'] === 'completed') {
                            $completedCount = $idx;
                        }
                    }
                    $widthPercent = match($completedCount) {
                        1 => '15%',
                        2 => '48%',
                        3 => '80%',
                        4 => '100%',
                        default => '0%',
                    };
                @endphp
                <div class="h-full bg-emerald-600 transition-all duration-300" style="width: {{ $widthPercent }};"></div>
            </div>

            {{-- Iterasi 4 Tahap --}}
            @foreach($steps as $number => $step)
                <div class="relative z-10 flex flex-col items-center text-center max-w-[140px]">
                    
                    {{-- Lingkaran Penanda Tahap --}}
                    @if($step['state'] === 'completed')
                        <div class="w-10 h-10 rounded-full bg-emerald-600 text-white flex items-center justify-center shadow-xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                    @elseif($step['state'] === 'active')
                        <div class="w-10 h-10 rounded-full bg-purple-600 text-white flex items-center justify-center font-semibold text-sm ring-4 ring-purple-100 shadow-xs">
                            <span>{{ $number }}</span>
                        </div>
                    @else
                        <div class="w-10 h-10 rounded-full bg-slate-200 text-slate-500 flex items-center justify-center font-medium text-sm">
                            <span>{{ $number }}</span>
                        </div>
                    @endif

                    {{-- Nama Tahap --}}
                    <p class="mt-3 text-sm font-semibold {{ $step['state'] === 'active' ? 'text-purple-900' : ($step['state'] === 'completed' ? 'text-slate-900' : 'text-slate-500') }}">
                        {{ $step['name'] }}
                    </p>

                    {{-- Label Sedang Berlangsung --}}
                    @if($step['state'] === 'active')
                        <span class="inline-block mt-0.5 text-xs font-medium text-purple-700">
                            Sedang berlangsung
                        </span>
                    @endif

                    {{-- Sub-teks Tanggal / Keterangan --}}
                    @if(!empty($step['subtext']))
                        <span class="text-[13px] font-medium text-slate-600 mt-0.5 leading-tight">
                            {{ $step['subtext'] }}
                        </span>
                    @endif

                </div>
            @endforeach

        </div>
    </div>

    {{-- Mobile Vertical Stepper (Tampil pada layar < 640px) --}}
    <div class="block sm:hidden space-y-6">
        @foreach($steps as $number => $step)
            @php
                $isLast = ($number === 4);
            @endphp
            <div class="relative flex items-start gap-4">
                
                {{-- Garis Vertikal Penghubung --}}
                @if(!$isLast)
                    <div class="absolute left-4 top-8 bottom-0 w-0.5 -ml-px {{ $step['state'] === 'completed' ? 'bg-emerald-600' : 'bg-slate-200' }}"></div>
                @endif

                {{-- Lingkaran Penanda --}}
                <div class="relative z-10 shrink-0">
                    @if($step['state'] === 'completed')
                        <div class="w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                    @elseif($step['state'] === 'active')
                        <div class="w-8 h-8 rounded-full bg-purple-600 text-white flex items-center justify-center font-semibold text-xs ring-4 ring-purple-100">
                            <span>{{ $number }}</span>
                        </div>
                    @else
                        <div class="w-8 h-8 rounded-full bg-slate-200 text-slate-500 flex items-center justify-center font-medium text-xs">
                            <span>{{ $number }}</span>
                        </div>
                    @endif
                </div>

                {{-- Teks & Tanggal --}}
                <div class="flex-1 pt-0.5">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold {{ $step['state'] === 'active' ? 'text-purple-900' : ($step['state'] === 'completed' ? 'text-slate-900' : 'text-slate-500') }}">
                            {{ $step['name'] }}
                        </p>
                        @if($step['state'] === 'active')
                            <span class="text-xs font-medium text-purple-700 bg-purple-50 px-2 py-0.5 rounded">
                                Sedang berlangsung
                            </span>
                        @endif
                    </div>
                    @if(!empty($step['subtext']))
                        <p class="text-[13px] font-medium text-slate-600 mt-0.5">
                            {{ $step['subtext'] }}
                        </p>
                    @endif
                </div>

            </div>
        @endforeach
    </div>

</div>

{{-- HrNote Component: Menampilkan catatan resmi dari HRD beserta timestamp pembuatan pesan --}}
@props([
    'note' => '',
    'date' => null,
])

@if(!empty(trim($note)))
    <div class="mt-4 pt-3.5 border-t border-slate-100">
        <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Pesan dari Tim Rekrutmen</p>
        <div class="mt-1.5 text-sm text-slate-800 leading-relaxed">
            {!! linkify($note, 'text-[#CC0000] underline font-medium hover:text-[#990000]') !!}
        </div>
        @if($date)
            <p class="text-xs text-slate-500 mt-2">
                Diterima pada {{ \App\Services\ApplicationStatusService::formatDate(\Carbon\Carbon::parse($date)) }}, {{ \Carbon\Carbon::parse($date)->format('H.i') }} WIB
            </p>
        @endif
    </div>
@endif

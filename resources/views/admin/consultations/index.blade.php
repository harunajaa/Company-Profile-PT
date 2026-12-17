@extends('layouts.admin')

@section('title', 'Kelola Konsultasi')

@section('content')
<div x-data="{ 
    showModal: false, 
    currentCons: null,
    selectedStatus: 'Pending',
    scheduledAt: '',
    notes: '',
    minDateTime: '',
    sendEmail: true,
    getNowMinDateTime() {
        const now = new Date();
        const pad = (n) => String(n).padStart(2, '0');
        return `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}T${pad(now.getHours())}:${pad(now.getMinutes())}`;
    },
    openEdit(cons) {
        this.currentCons = cons;
        this.selectedStatus = cons.status;
        this.scheduledAt = cons.scheduled_at || '';
        this.notes = cons.notes || '';
        this.minDateTime = this.getNowMinDateTime();
        this.sendEmail = true;
        this.showModal = true;
    }
}">

<header class="px-8 py-4 border-b border-slate-700/50 bg-card">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-white text-2xl font-bold">Kelola Konsultasi</h1>
            <p class="text-slate-400 text-sm">Manage permintaan konsultasi dan kirim jadwal ke klien</p>
        </div>
        <a href="{{ route('admin.smtp.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white rounded-lg text-xs font-semibold border border-slate-600 transition">
            <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <span>Pengaturan SMTP Email</span>
        </a>
    </div>
</header>

<div class="flex-1 overflow-y-auto p-8">
    
    @if(session('success'))
        <div class="bg-green-500/10 border border-green-500/50 text-green-400 px-5 py-4 rounded-lg mb-6 flex items-start gap-3">
            <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('warning'))
        <div class="bg-yellow-500/10 border border-yellow-500/50 text-yellow-400 px-5 py-4 rounded-lg mb-6 flex items-start justify-between gap-4">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>{{ session('warning') }}</span>
            </div>
            <a href="{{ route('admin.smtp.index') }}" class="px-3 py-1 bg-yellow-500/20 hover:bg-yellow-500 text-yellow-300 hover:text-black rounded text-xs font-semibold whitespace-nowrap transition">
                Buka Pengaturan SMTP
            </a>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-500/10 border border-red-500/50 text-red-400 px-5 py-4 rounded-lg mb-6 flex items-start gap-3">
            <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="bg-red-500/10 border border-red-500/50 text-red-400 px-5 py-4 rounded-lg mb-6 text-xs space-y-1">
            <p class="font-semibold text-sm">Penyimpanan gagal, periksa isian form:</p>
            <ul class="list-disc list-inside space-y-1 pl-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-card rounded-lg border border-slate-700/50 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-800/50 border-b border-slate-700/50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-400 uppercase">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-400 uppercase">Perusahaan</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-400 uppercase">Kontak</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-400 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-400 uppercase">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-400 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @forelse($consultations as $cons)
                        <tr class="hover:bg-slate-800/30 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <p class="text-white font-medium">{{ $cons->name }}</p>
                                    @if(!$cons->is_read)
                                        <span class="px-2 py-0.5 bg-red-500/20 text-red-400 text-xs rounded">New</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 text-slate-300">{{ $cons->company ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <p class="text-slate-300 text-sm">{{ $cons->email }}</p>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <span class="text-slate-400 text-xs">{{ $cons->phone }}</span>
                                    @if($cons->phone)
                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', preg_replace('/^0/', '62', $cons->phone)) }}?text={{ urlencode('Halo ' . $cons->name . ', perihal konsultasi Anda di PT Indostorage Solusi Teknologi...') }}" target="_blank" title="Kirim WhatsApp" class="text-emerald-400 hover:text-emerald-300">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                                        </a>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 text-xs rounded-full font-semibold
                                {{ $cons->status === 'Pending' ? 'bg-yellow-500/20 text-yellow-400' : '' }}
                                {{ $cons->status === 'Scheduled' ? 'bg-blue-500/20 text-blue-400' : '' }}
                                {{ $cons->status === 'Completed' ? 'bg-green-500/20 text-green-400' : '' }}
                                {{ $cons->status === 'Cancelled' ? 'bg-red-500/20 text-red-400' : '' }}">
                                    {{ $cons->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-slate-400 text-sm">{{ $cons->created_at->format('d M Y, H:i') }}</td>
                            <td class="px-6 py-4">
                                <div class="flex gap-2">
                                    <button @click="openEdit({
                                        id: {{ $cons->id }},
                                        name: '{{ $cons->name }}',
                                        company: '{{ $cons->company ?? '-' }}',
                                        email: '{{ $cons->email }}',
                                        phone: '{{ $cons->phone }}',
                                        status: '{{ $cons->status }}',
                                        scheduled_at: '{{ $cons->scheduled_at ? $cons->scheduled_at->format('Y-m-d\TH:i') : '' }}',
                                        message: `{{ $cons->message ?? '' }}`,
                                        notes: `{{ $cons->notes ?? '' }}`
                                    })" class="text-blue-400 hover:text-blue-300 text-sm font-medium">
                                        Kelola
                                    </button>
                                    <form action="{{ route('admin.consultations.destroy', $cons->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data konsultasi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-300 text-sm font-medium">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">Tidak ada data konsultasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-slate-700/50">
            {{ $consultations->links() }}
        </div>
    </div>
</div>

<!-- Modal Edit & Kirim Notifikasi -->
<div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
    <div @click="showModal = false" class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>
    <div class="relative bg-slate-900 rounded-xl border border-slate-700 shadow-2xl w-full max-w-lg overflow-hidden">
        
        <div class="flex justify-between items-center px-6 py-4 border-b border-slate-700 bg-slate-800/40">
            <div>
                <h3 class="text-white text-lg font-bold" x-text="currentCons?.name"></h3>
                <p class="text-slate-400 text-xs" x-text="currentCons?.company"></p>
            </div>
            <button @click="showModal = false" class="text-slate-400 hover:text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <form :action="'/admin/consultations/' + currentCons?.id" method="POST" class="p-6 space-y-4 max-h-[80vh] overflow-y-auto">
            @csrf
            @method('PUT')
            
            <div class="bg-slate-800/60 p-3.5 rounded-lg text-sm flex items-center justify-between border border-slate-700/50">
                <div>
                    <p class="text-slate-400 text-xs mb-0.5">Kontak Klien</p>
                    <p class="text-white font-medium text-sm" x-text="currentCons?.email"></p>
                    <p class="text-slate-300 text-xs mt-0.5" x-text="currentCons?.phone"></p>
                </div>
                <template x-if="currentCons?.phone">
                    <a :href="'https://wa.me/' + currentCons.phone.replace(/[^0-9]/g, '').replace(/^0/, '62') + '?text=' + encodeURIComponent('Halo ' + currentCons.name + ', perihal permintaan konsultasi Anda di PT Indostorage Solusi Teknologi...')" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600/20 hover:bg-emerald-600 text-emerald-400 hover:text-white rounded-lg text-xs font-semibold border border-emerald-500/30 transition">
                        <span>Chat WA</span>
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    </a>
                </template>
            </div>
            
            <div x-show="currentCons?.message" class="bg-slate-800/40 p-3.5 rounded-lg border border-slate-700/50">
                <p class="text-slate-400 text-xs mb-1 font-semibold uppercase tracking-wider">Pesan Kebutuhan dari Klien</p>
                <p class="text-slate-200 text-sm leading-relaxed" x-text="currentCons?.message"></p>
            </div>
            
            <div>
                <label class="text-xs font-semibold text-slate-300 uppercase tracking-wider block mb-1.5">Status Konsultasi</label>
                <select name="status" x-model="selectedStatus" required class="w-full bg-slate-800 text-white px-4 py-2.5 rounded-lg border border-slate-600 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/50 text-sm">
                    <option value="Pending">Pending (Menunggu Konfirmasi)</option>
                    <option value="Scheduled">Scheduled (Sudah Dijadwalkan)</option>
                    <option value="Completed">Completed (Selesai)</option>
                    <option value="Cancelled">Cancelled (Dibatalkan)</option>
                </select>
            </div>
            
            <div>
                <label class="text-xs font-semibold text-slate-300 uppercase tracking-wider block mb-1.5">Jadwal Tanggal &amp; Waktu (WIB)</label>
                <input type="datetime-local" name="scheduled_at" x-model="scheduledAt"
                    :min="['Pending', 'Scheduled'].includes(selectedStatus) ? minDateTime : null"
                    :required="selectedStatus === 'Scheduled'"
                    class="w-full bg-slate-800 text-white px-4 py-2.5 rounded-lg border border-slate-600 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/50 text-sm">
                <p class="text-[11px] text-slate-400 mt-1">Hanya dapat memilih tanggal dan waktu ke depan.</p>
            </div>
            
            <div>
                <label class="text-xs font-semibold text-slate-300 uppercase tracking-wider block mb-1.5">Catatan / Agenda Sesi (Disertakan di Email)</label>
                <textarea name="notes" rows="3" x-model="notes" placeholder="Contoh: Konsultasi migrasi data center dan solusi Hitachi Vantara via Google Meet..."
                    class="w-full bg-slate-800 text-white px-4 py-2.5 rounded-lg border border-slate-600 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/50 text-sm resize-none"></textarea>
            </div>

            <!-- Checkbox Kirim Email Notifikasi Otomatis -->
            <div x-show="selectedStatus === 'Scheduled'" class="p-3.5 bg-blue-950/40 border border-blue-500/30 rounded-lg">
                <label class="flex items-start gap-2.5 cursor-pointer">
                    <input type="checkbox" name="send_email" value="1" x-model="sendEmail" class="mt-0.5 w-4 h-4 text-blue-600 bg-slate-800 border-slate-600 rounded focus:ring-blue-500">
                    <div>
                        <span class="text-sm font-semibold text-white block">Kirim Email Konfirmasi Jadwal Otomatis</span>
                        <span class="text-xs text-slate-400 block mt-0.5">Sistem akan mengirimkan email rincian jadwal resmi ke: <strong class="text-blue-300" x-text="currentCons?.email"></strong></span>
                    </div>
                </label>
            </div>
            
            <div class="flex gap-3 pt-3 border-t border-slate-700/50">
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2.5 rounded-lg font-semibold text-sm transition shadow-md">
                    Update &amp; Simpan
                </button>
                <button type="button" @click="showModal = false" class="px-6 bg-slate-700 hover:bg-slate-600 text-white py-2.5 rounded-lg font-semibold text-sm transition">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

</div>
@endsection

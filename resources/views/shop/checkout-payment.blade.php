@extends('layouts.app')
@section('title', 'Upload Pembayaran')

@section('content')
<div class="pt-24 pb-16 min-h-screen">
    <div class="max-w-2xl mx-auto px-4 sm:px-6">

        <div class="mb-10 text-center">
            <div class="w-16 h-16 bg-green-500/10 border border-green-500/30 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h1 class="font-bebas text-4xl text-white tracking-wider mb-2">PESANAN DIBUAT!</h1>
            <p class="text-white/40">Selesaikan pembayaran untuk memproses pesananmu.</p>
        </div>

        {{-- Order Summary --}}
        <div class="bg-zinc-900 border border-white/10 p-6 mb-6">
            <div class="flex justify-between items-start mb-4 pb-4 border-b border-white/10">
                <div>
                    <p class="text-white/40 text-xs tracking-widest uppercase">Invoice</p>
                    <p class="text-white font-bold font-mono">{{ $order->invoice }}</p>
                </div>
                <span class="bg-yellow-500/20 text-yellow-400 text-xs px-3 py-1 border border-yellow-500/30">
                    Menunggu Pembayaran
                </span>
            </div>

            <div class="space-y-2 text-sm mb-4">
                @foreach($order->items as $item)
                    <div class="flex justify-between">
                        <span class="text-white/60">{{ $item->product_name }} × {{ $item->quantity }}</span>
                        <span class="text-white">{{ $item->formatted_subtotal }}</span>
                    </div>
                @endforeach
            </div>

            <div class="border-t border-white/10 pt-4 space-y-2">
                @if($order->payment_type === 'dp')
                    <div class="flex justify-between text-sm">
                        <span class="text-white/60">Total Order</span>
                        <span class="text-white">{{ $order->formatted_total }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-white/60">DP yang harus dibayar (50%)</span>
                        <span class="text-red-400 font-bold">{{ $order->formatted_dp }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-white/60">Sisa pelunasan</span>
                        <span class="text-white/60">{{ $order->formatted_remaining }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-white/60">Deadline pelunasan</span>
                        <span class="text-white/60">{{ $order->deadline_payment?->format('d M Y') }}</span>
                    </div>
                @else
                    <div class="flex justify-between font-bold">
                        <span class="text-white">Total Pembayaran</span>
                        <span class="text-red-400 text-lg">{{ $order->formatted_total }}</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Payment Info --}}
        <div class="bg-zinc-900 border border-white/10 p-6 mb-6">
            <h2 class="font-bebas text-xl text-white tracking-wider mb-4">INFORMASI TRANSFER</h2>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-white/60 text-sm">Bank</span>
                    <span class="text-white font-bold">BCA</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-white/60 text-sm">No. Rekening</span>
                    <button onclick="copyText('1234567890')"
                            class="text-white font-bold font-mono hover:text-red-400 transition flex items-center gap-2">
                        1234567890
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                    </button>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-white/60 text-sm">Atas Nama</span>
                    <span class="text-white font-bold">NOVUSNINE STORE</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-white/60 text-sm">Jumlah Transfer</span>
                    <button onclick="copyText('{{ $order->payment_type === "dp" ? intval($order->dp_amount) : intval($order->total) }}')"
                            class="text-red-400 font-bold text-lg hover:text-red-300 transition flex items-center gap-2">
                        Rp {{ number_format($order->payment_type === 'dp' ? $order->dp_amount : $order->total, 0, ',', '.') }}
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                    </button>
                </div>
            </div>
            <p class="text-white/30 text-xs mt-4">* Transfer tepat nominal di atas untuk mempercepat verifikasi</p>
        </div>

        {{-- Upload Form --}}
        <div class="bg-zinc-900 border border-white/10 p-6">
            <h2 class="font-bebas text-xl text-white tracking-wider mb-4">UPLOAD BUKTI PEMBAYARAN</h2>

            <form action="{{ route('checkout.upload-payment', $order) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-white/60 text-xs tracking-widest uppercase mb-2">Jumlah Transfer *</label>
                    <input type="number" name="amount"
                           value="{{ $order->payment_type === 'dp' ? intval($order->dp_amount) : intval($order->total) }}"
                           required min="1"
                           class="w-full bg-white/5 border border-white/10 text-white px-4 py-3 text-sm focus:outline-none focus:border-red-500 transition">
                    @error('amount') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-white/60 text-xs tracking-widest uppercase mb-2">Bukti Transfer *</label>
                    <div id="upload-zone"
                         class="border-2 border-dashed border-white/20 hover:border-red-500/50 transition-colors p-8 text-center cursor-pointer"
                         onclick="document.getElementById('proof-input').click()">
                        <div id="upload-placeholder">
                            <svg class="w-10 h-10 text-white/20 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <p class="text-white/40 text-sm">Klik atau drag & drop foto bukti transfer</p>
                            <p class="text-white/20 text-xs mt-1">JPG, PNG max 5MB</p>
                        </div>
                        <img id="upload-preview" class="hidden max-h-48 mx-auto rounded" alt="Preview">
                    </div>
                    <input type="file" id="proof-input" name="proof" accept="image/*" class="hidden"
                           onchange="previewImage(this)">
                    @error('proof') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <button type="submit"
                        class="w-full bg-red-600 hover:bg-red-700 text-white py-4 font-bold tracking-wider uppercase text-sm transition-colors">
                    Upload Bukti Bayar
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('upload-placeholder').classList.add('hidden');
            const preview = document.getElementById('upload-preview');
            preview.src = e.target.result;
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function copyText(text) {
    navigator.clipboard.writeText(text).then(() => {
        const toast = document.createElement('div');
        toast.textContent = 'Disalin!';
        toast.className = 'fixed bottom-4 right-4 bg-green-500 text-black px-4 py-2 rounded text-sm font-medium z-50';
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 2000);
    });
}

// Drag and drop
const zone = document.getElementById('upload-zone');
zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('border-red-500'); });
zone.addEventListener('dragleave', () => zone.classList.remove('border-red-500'));
zone.addEventListener('drop', e => {
    e.preventDefault();
    zone.classList.remove('border-red-500');
    const file = e.dataTransfer.files[0];
    if (file && file.type.startsWith('image/')) {
        const dt = new DataTransfer();
        dt.items.add(file);
        document.getElementById('proof-input').files = dt.files;
        previewImage(document.getElementById('proof-input'));
    }
});
</script>
@endpush

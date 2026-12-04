{{--
    Komponen: countdown
    Kegunaan: Timer hitung mundur untuk preorder deadline
    Penggunaan: <x-countdown :deadline="$product->preorder_deadline" />
--}}
@props(['deadline', 'label' => 'Preorder ditutup dalam'])

@if($deadline && now()->lt($deadline))
<div x-data="countdownTimer('{{ $deadline->toISOString() }}')" class="w-full">
    <p class="text-white/50 text-xs tracking-widest uppercase mb-3">{{ $label }}</p>
    <div class="flex gap-3">
        <template x-if="!expired">
            <div class="flex gap-3">
                <div class="text-center">
                    <div class="font-bebas text-3xl text-white" x-text="days.toString().padStart(2,'0')"></div>
                    <div class="text-white/30 text-xs">Hari</div>
                </div>
                <div class="font-bebas text-3xl text-white/30 self-start mt-0.5">:</div>
                <div class="text-center">
                    <div class="font-bebas text-3xl text-white" x-text="hours.toString().padStart(2,'0')"></div>
                    <div class="text-white/30 text-xs">Jam</div>
                </div>
                <div class="font-bebas text-3xl text-white/30 self-start mt-0.5">:</div>
                <div class="text-center">
                    <div class="font-bebas text-3xl text-white" x-text="minutes.toString().padStart(2,'0')"></div>
                    <div class="text-white/30 text-xs">Menit</div>
                </div>
                <div class="font-bebas text-3xl text-white/30 self-start mt-0.5">:</div>
                <div class="text-center">
                    <div class="font-bebas text-3xl text-red-500" x-text="seconds.toString().padStart(2,'0')"></div>
                    <div class="text-white/30 text-xs">Detik</div>
                </div>
            </div>
        </template>
        <template x-if="expired">
            <p class="text-white/40 text-sm">Preorder telah ditutup.</p>
        </template>
    </div>
</div>

@push('scripts')
<script>
function countdownTimer(deadline) {
    return {
        days: 0, hours: 0, minutes: 0, seconds: 0, expired: false,
        init() {
            this.tick();
            setInterval(() => this.tick(), 1000);
        },
        tick() {
            const diff = new Date(deadline).getTime() - Date.now();
            if (diff <= 0) { this.expired = true; return; }
            this.days    = Math.floor(diff / 86400000);
            this.hours   = Math.floor((diff % 86400000) / 3600000);
            this.minutes = Math.floor((diff % 3600000) / 60000);
            this.seconds = Math.floor((diff % 60000) / 1000);
        }
    }
}
</script>
@endpush
@else
    <p class="text-white/30 text-xs">Preorder telah ditutup.</p>
@endif

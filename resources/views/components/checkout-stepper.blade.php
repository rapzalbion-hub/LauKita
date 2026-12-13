@props([
    'currentStep' => 1,
    'completedSteps' => [],
])

@php
    $steps = [
        ['number' => 1, 'label' => 'Pilih Menu', 'short' => 'Menu', 'route' => 'checkout.index'],
        ['number' => 2, 'label' => 'Tanggal & Waktu', 'short' => 'Jadwal', 'route' => 'checkout.schedule'],
        ['number' => 3, 'label' => 'Alamat Pengiriman', 'short' => 'Alamat', 'route' => 'checkout.address'],
        ['number' => 4, 'label' => 'Pembayaran', 'short' => 'Bayar', 'route' => 'checkout.payment'],
    ];
@endphp

<nav aria-label="Tahapan pemesanan" class="mb-6 rounded-2xl border border-[#EADCCB] bg-white px-4 py-4 shadow-sm sm:px-6">
    <div class="mb-3 flex items-center justify-between gap-2 sm:hidden">
        <span class="text-xs font-semibold text-[#705B49]">
            Tahap <strong class="font-bold text-[#402719] tabular-nums">{{ $currentStep }}</strong> dari 4
        </span>
        <span class="text-xs font-bold text-[#8A5032]">
            {{ $steps[$currentStep - 1]['label'] ?? '' }}
        </span>
    </div>

    <ol class="grid grid-cols-4 items-center gap-2 sm:flex sm:items-center sm:justify-between sm:gap-0">
        @foreach($steps as $index => $step)
            @php
                $isCurrent = $currentStep === $step['number'];
                $isDone = in_array($step['number'], $completedSteps, true) && ! $isCurrent;
                $isReachable = $isDone || $step['number'] < $currentStep;
            @endphp

            <li class="flex min-w-0 items-center sm:flex-1 {{ $loop->last ? 'sm:flex-none' : '' }}">
                @if($isReachable)
                    <a href="{{ route($step['route']) }}"
                       class="group flex min-h-11 w-full flex-col items-center justify-center gap-1.5 rounded-xl px-1.5 py-1 text-center transition-colors hover:bg-[#FFF7EC] sm:w-auto sm:flex-row sm:gap-2.5 sm:px-2.5 sm:text-left">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#2E7D32] text-xs font-bold text-white">
                            <x-icon name="check" class="h-4 w-4" />
                        </span>
                        <span class="min-w-0">
                            <span class="block text-[11px] font-semibold leading-tight text-[#402719] group-hover:text-[#8A5032] sm:hidden">{{ $step['short'] }}</span>
                            <span class="hidden text-sm font-semibold text-[#402719] group-hover:text-[#8A5032] sm:block">{{ $step['label'] }}</span>
                            <span class="hidden text-[11px] text-[#1B5E20] sm:block">Selesai</span>
                        </span>
                    </a>
                @elseif($isCurrent)
                    <div aria-current="step"
                         class="flex min-h-11 w-full flex-col items-center justify-center gap-1.5 rounded-xl bg-[#FFF7EC] px-1.5 py-1 text-center ring-1 ring-[#D35400] sm:w-auto sm:flex-row sm:gap-2.5 sm:px-3 sm:text-left">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#8A5032] text-xs font-bold text-white tabular-nums">
                            {{ $step['number'] }}
                        </span>
                        <span class="min-w-0">
                            <span class="block text-[11px] font-bold leading-tight text-[#402719] sm:hidden">{{ $step['short'] }}</span>
                            <span class="hidden text-sm font-bold text-[#402719] sm:block">{{ $step['label'] }}</span>
                            <span class="hidden text-[11px] font-semibold text-[#923800] sm:block">Sedang diisi</span>
                        </span>
                    </div>
                @else
                    <div class="flex min-h-11 w-full flex-col items-center justify-center gap-1.5 rounded-xl px-1.5 py-1 text-center sm:w-auto sm:flex-row sm:gap-2.5 sm:px-2.5 sm:text-left">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-[#D9BFA7] bg-[#FFFBF6] text-xs font-bold text-[#594533] tabular-nums">
                            {{ $step['number'] }}
                        </span>
                        <span class="min-w-0">
                            <span class="block text-[11px] font-medium leading-tight text-[#594533] sm:hidden">{{ $step['short'] }}</span>
                            <span class="hidden text-sm font-medium text-[#594533] sm:block">{{ $step['label'] }}</span>
                        </span>
                    </div>
                @endif

                @if(! $loop->last)
                    <div aria-hidden="true"
                         class="mx-2 hidden h-0.5 flex-1 rounded-full sm:block {{ ($isDone || $step['number'] < $currentStep) ? 'bg-[#8A5032]' : 'bg-[#EADCCB]' }}">
                    </div>
                @endif
            </li>
        @endforeach
    </ol>
</nav>

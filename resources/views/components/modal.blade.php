{{--
    Komponen: modal
    Kegunaan: Dialog popup reusable berbasis Alpine.js
    Penggunaan:
        <x-modal name="konfirmasi" title="Konfirmasi Hapus">
            <p>Yakin ingin menghapus?</p>
            <x-slot name="footer">
                <button>Batal</button>
                <button>Hapus</button>
            </x-slot>
        </x-modal>

        Buka dengan: $dispatch('open-modal', 'konfirmasi')
--}}
@props(['name', 'title' => '', 'maxWidth' => 'md'])

@php
$maxWidths = [
    'sm'  => 'sm:max-w-sm',
    'md'  => 'sm:max-w-md',
    'lg'  => 'sm:max-w-lg',
    'xl'  => 'sm:max-w-xl',
    '2xl' => 'sm:max-w-2xl',
];
$maxWidthClass = $maxWidths[$maxWidth] ?? $maxWidths['md'];
@endphp

<div x-data="{ show: false }"
     x-on:open-modal.window="$event.detail === '{{ $name }}' ? show = true : null"
     x-on:close-modal.window="$event.detail === '{{ $name }}' ? show = false : null"
     x-on:keydown.escape.window="show = false"
     x-show="show"
     class="fixed inset-0 z-50 overflow-y-auto"
     style="display: none;">

    {{-- Backdrop --}}
    <div x-show="show"
         x-transition:enter="ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-black/80 backdrop-blur-sm"
         @click="show = false">
    </div>

    {{-- Dialog --}}
    <div class="flex min-h-full items-center justify-center p-4">
        <div x-show="show"
             x-transition:enter="ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="relative w-full {{ $maxWidthClass }} bg-zinc-900 border border-white/10 shadow-2xl">

            {{-- Header --}}
            @if($title)
                <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
                    <h3 class="font-semibold text-white">{{ $title }}</h3>
                    <button @click="show = false" class="text-white/40 hover:text-white transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif

            {{-- Body --}}
            <div class="px-6 py-5">
                {{ $slot }}
            </div>

            {{-- Footer --}}
            @isset($footer)
                <div class="px-6 py-4 border-t border-white/10 flex items-center justify-end gap-3">
                    {{ $footer }}
                </div>
            @endisset
        </div>
    </div>
</div>

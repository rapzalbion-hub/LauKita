<x-dashboard-layout title="Tugas Pengiriman" :role="auth()->user()?->isOwner() ? 'owner' : 'karyawan'" subtitle="Kelola pengantaran pesanan dan bukti serah terima pelanggan.">
    <div class="mx-auto min-w-0 max-w-7xl space-y-6 p-4 sm:p-6 lg:p-8">
        <header class="flex min-w-0 flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div class="min-w-0">
                <p class="text-sm font-bold uppercase tracking-[0.12em] text-forest-700">Pengiriman &amp; Kurir</p>
                <h1 class="mt-1 break-words text-2xl font-extrabold text-dark-brown sm:text-3xl">Tugas Pengiriman</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">Periksa detail pesanan dan alamat sebelum berangkat. Unggah foto setelah pesanan diterima pelanggan.</p>
            </div>
            <span class="inline-flex w-fit items-center rounded-full border border-forest-200 bg-cream-50 px-3 py-1.5 text-xs font-bold text-forest-800">{{ now()->timezone('Asia/Jakarta')->translatedFormat('l, d F Y') }}</span>
        </header>

        @if(session('success'))<div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-900">{{ session('success') }}</div>@endif
        @if($errors->any())<div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900"><p class="font-bold">Perubahan belum tersimpan.</p><ul class="mt-1 list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

        <section aria-label="Ringkasan pengiriman" class="grid min-w-0 grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-5">
            @foreach([
                ['label' => 'Total Tugas', 'value' => $stats['total'], 'tone' => 'border-forest-100 bg-white text-dark-brown'],
                ['label' => 'Menunggu', 'value' => $stats['waiting'], 'tone' => 'border-amber-200 bg-amber-50 text-amber-950'],
                ['label' => 'Dalam Perjalanan', 'value' => $stats['in_transit'], 'tone' => 'border-sky-200 bg-sky-50 text-sky-950'],
                ['label' => 'Terkirim', 'value' => $stats['delivered'], 'tone' => 'border-emerald-200 bg-emerald-50 text-emerald-950'],
                ['label' => 'Kendala', 'value' => $stats['problems'], 'tone' => 'border-red-200 bg-red-50 text-red-950'],
            ] as $stat)
                <article class="min-w-0 rounded-2xl border p-4 shadow-sm {{ $stat['tone'] }}"><p class="text-xs font-bold uppercase tracking-wide text-slate-600">{{ $stat['label'] }}</p><p class="mt-2 text-3xl font-extrabold tabular-nums">{{ number_format($stat['value']) }}</p></article>
            @endforeach
        </section>

        <form method="GET" action="{{ route('employee.deliveries.index') }}" class="flex min-w-0 flex-col gap-3 rounded-2xl border border-forest-100 bg-white p-4 shadow-sm sm:flex-row sm:items-end">
            <div class="min-w-0 flex-1"><label for="delivery-status" class="mb-1 block text-xs font-bold uppercase tracking-wide text-slate-600">Status tugas</label><select id="delivery-status" name="status" class="input-catering min-h-11 w-full"><option value="">Semua status</option>@foreach(['pending'=>'Menunggu Pengiriman','dalam_perjalanan'=>'Dalam Perjalanan','terkirim'=>'Terkirim','bermasalah'=>'Pengiriman Bermasalah'] as $value=>$label)<option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>@endforeach</select></div>
            <div class="min-w-0 flex-1"><label for="delivery-date" class="mb-1 block text-xs font-bold uppercase tracking-wide text-slate-600">Tanggal pengiriman</label><input id="delivery-date" type="date" name="date" value="{{ request('date') }}" class="input-catering min-h-11 w-full tabular-nums"></div>
            <div class="flex flex-wrap gap-2">
                <button class="btn-forest min-h-11 justify-center px-5" type="submit">Terapkan</button>
                <a href="{{ route('employee.deliveries.index', array_filter(['date' => $todayDate ?? now('Asia/Jakarta')->toDateString(), 'status' => request('status')])) }}"
                   class="btn-neutral min-h-11 justify-center px-4 text-xs font-bold {{ request('date') === ($todayDate ?? now('Asia/Jakarta')->toDateString()) ? 'border-forest-700 bg-forest-50 text-forest-900' : '' }}">
                    Hari Ini
                </a>
                <a href="{{ route('employee.deliveries.index') }}" class="btn-forest-outline min-h-11 justify-center px-4">Reset</a>
            </div>
        </form>

        <section class="min-w-0 space-y-4" aria-labelledby="delivery-list-heading">
            <div class="flex flex-wrap items-end justify-between gap-2"><div><h2 id="delivery-list-heading" class="text-xl font-extrabold text-dark-brown">Daftar Tugas</h2><p class="mt-1 text-sm text-slate-600">Informasi pelanggan hanya ditampilkan untuk pesanan yang ditugaskan kepada Anda.</p></div><span class="text-xs font-semibold text-slate-500">{{ $tasks->total() }} tugas</span></div>
            @forelse($tasks as $task)
                @php
                    $order = $task->order;
                    $status = $task->status;
                    [$statusLabel, $statusClass] = match($status) {
                        'dalam_perjalanan' => ['Dalam Perjalanan', 'border-sky-200 bg-sky-50 text-sky-900'],
                        'terkirim', 'selesai' => ['Terkirim', 'border-emerald-200 bg-emerald-50 text-emerald-900'],
                        'bermasalah' => ['Pengiriman Bermasalah', 'border-red-200 bg-red-50 text-red-900'],
                        default => ['Menunggu Pengiriman', 'border-amber-200 bg-amber-50 text-amber-950'],
                    };
                    $rawDigits = preg_replace('/[^0-9]/', '', $order?->customer_whatsapp ?? '');
                    $phone = preg_replace('/^0/', '62', $rawDigits);
                    $mapUrl = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($order?->delivery_address ?? '');
                @endphp
                <article class="min-w-0 overflow-hidden rounded-2xl border border-forest-100 bg-white shadow-sm">
                    <div class="flex min-w-0 flex-col gap-3 border-b border-cream-200 p-4 sm:flex-row sm:items-start sm:justify-between sm:p-5">
                        <div class="min-w-0"><div class="flex flex-wrap items-center gap-2"><h3 class="break-all text-lg font-extrabold text-dark-brown">{{ $order?->order_number ?? $task->title }}</h3><span class="rounded-full border px-2.5 py-1 text-xs font-bold {{ $statusClass }}">{{ $statusLabel }}</span></div><p class="mt-1 break-words text-sm font-semibold text-slate-800">{{ $order?->customer_name ?? 'Pesanan tanpa data pelanggan' }}</p></div>
                        <div class="shrink-0 text-left sm:text-right"><p class="text-xs font-bold uppercase tracking-wide text-slate-500">Jadwal antar</p><p class="mt-1 font-bold text-dark-brown">{{ $order?->delivery_date?->translatedFormat('d M Y') ?? $task->task_date?->translatedFormat('d M Y') ?? 'Belum ditentukan' }}</p><p class="text-sm text-slate-600">{{ $order?->delivery_time ? \Illuminate\Support\Str::of($order->delivery_time)->substr(0, 5) . ' WIB' : ($task->deadline_at?->timezone('Asia/Jakarta')->format('H:i') ?? '') }}</p></div>
                    </div>
                    @if($order)
                        <div class="grid min-w-0 gap-4 p-4 sm:p-5 lg:grid-cols-[1.2fr_1fr]">
                            <div class="min-w-0 space-y-4">
                                <div class="rounded-xl bg-cream-50 p-4">
                                    <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Alamat pengiriman</p>
                                    <p class="mt-1 break-words text-sm font-semibold leading-6 text-dark-brown">{{ $order->delivery_address }}</p>
                                    @if($order->notes)
                                        <p class="mt-2 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs font-medium text-amber-950">
                                            <strong>Catatan lokasi:</strong> {{ $order->notes }}
                                        </p>
                                    @endif
                                    <a href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer" class="mt-2 inline-flex min-h-11 items-center font-bold text-forest-800 hover:underline">Buka di Google Maps <span aria-hidden="true" class="ml-1">&nearr;</span></a>
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    <a href="https://wa.me/{{ $phone }}" target="_blank" rel="noopener noreferrer" class="btn-forest-outline min-h-11 justify-center px-4">WhatsApp</a>
                                    @if($rawDigits !== '')
                                        <a href="tel:{{ $rawDigits }}" class="btn-neutral min-h-11 justify-center px-4 font-bold">
                                            <x-icon name="phone" class="h-4 w-4" />
                                            <span>Telepon</span>
                                        </a>
                                    @endif
                                    <span class="inline-flex min-h-11 items-center rounded-xl bg-cream-50 px-3 text-sm font-semibold text-slate-700 tabular-nums">{{ $order->customer_whatsapp }}</span>
                                </div>
                            </div>
                            <div class="min-w-0 space-y-4">
                                <div class="rounded-xl border border-cream-200 p-4"><div class="flex flex-wrap gap-x-5 gap-y-2 text-sm"><span><strong>{{ number_format($order->total_boxes) }}</strong> box</span>@if($order->total_tumpeng > 0)<span><strong>{{ number_format($order->total_tumpeng) }}</strong> tumpeng</span>@endif</div><ul class="mt-3 space-y-2 border-t border-cream-200 pt-3 text-sm">@foreach($order->items as $item)<li class="min-w-0"><div class="flex justify-between gap-3"><span class="break-words font-semibold text-slate-800">{{ $item->product_name }}</span><span class="shrink-0 font-bold text-dark-brown">× {{ number_format($item->quantity) }} {{ $item->unit }}</span></div>@if(!empty($item->product?->contents_list))<p class="mt-1 break-words text-xs leading-5 text-slate-500">Isi: {{ implode(', ', $item->product->contents_list) }}</p>@endif</li>@endforeach</ul></div>
                                <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl bg-cream-50 p-4 text-sm">
                                    <span class="text-slate-600">Status pesanan: <strong class="text-dark-brown">{{ $order->status_label }}</strong></span>
                                    @if((float) $order->remaining_amount <= 0)
                                        <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-extrabold text-emerald-900">LUNAS</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full border border-amber-300 bg-amber-50 px-3 py-1 text-xs font-extrabold text-amber-950 tabular-nums">Sisa Bayar: Rp{{ number_format((float) $order->remaining_amount, 0, ',', '.') }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="p-5"><p class="text-sm text-slate-600">{{ $task->description }}</p></div>
                    @endif
                    @if($task->employee_notes)
                        @if($status === 'bermasalah')
                            <div class="mx-4 mb-4 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-900 sm:mx-5" role="alert"><strong>Catatan kendala:</strong> {{ $task->employee_notes }}</div>
                        @elseif(in_array($status, ['terkirim', 'selesai'], true))
                            <div class="mx-4 mb-4 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-950 sm:mx-5"><strong>Catatan serah terima:</strong> {{ $task->employee_notes }}</div>
                        @else
                            <div class="mx-4 mb-4 rounded-xl border border-slate-200 bg-slate-50 p-3 text-sm text-slate-800 sm:mx-5"><strong>Catatan kurir:</strong> {{ $task->employee_notes }}</div>
                        @endif
                    @endif
                    @if($task->attachments->isNotEmpty())<div class="mx-4 mb-4 flex flex-wrap gap-2 sm:mx-5">@foreach($task->attachments as $attachment)<a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($attachment->file_path) }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-10 items-center text-sm font-bold text-forest-800 underline">{{ $attachment->caption ?: 'Lihat bukti pengiriman' }}</a>@endforeach</div>@endif
                    <div class="grid min-w-0 gap-3 border-t border-cream-200 bg-cream-50/60 p-4 sm:p-5">
                        @if(in_array($status, ['pending', 'dalam_proses'], true) || ($status === 'bermasalah' && $order?->status === 'pengiriman_bermasalah'))
                            <form method="POST" action="{{ route('employee.tasks.status', $task) }}">@csrf<input type="hidden" name="status" value="dalam_perjalanan"><button type="submit" class="btn-forest min-h-11 w-full justify-center sm:w-auto sm:px-6">{{ $status === 'bermasalah' ? 'Lanjutkan Pengiriman' : 'Mulai Pengiriman' }}</button></form>
                        @elseif($status === 'dalam_perjalanan')
                            <div class="grid min-w-0 gap-3 lg:grid-cols-2">
                                <form method="POST" enctype="multipart/form-data" action="{{ route('employee.tasks.status', $task) }}" class="min-w-0 space-y-3 rounded-xl border border-emerald-200 bg-white p-4">@csrf<input type="hidden" name="status" value="terkirim"><div><label for="proof-{{ $task->id }}" class="mb-1 block text-sm font-bold text-dark-brown">Foto bukti serah terima <span class="text-red-700">*</span></label><input id="proof-{{ $task->id }}" type="file" name="proof_file" accept="image/jpeg,image/png,application/pdf" required class="block min-h-11 w-full min-w-0 rounded-xl border border-cream-300 bg-white p-2 text-sm text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-cream-100 file:px-3 file:py-1.5 file:font-bold"></div><div><label for="note-{{ $task->id }}" class="mb-1 block text-sm font-bold text-dark-brown">Catatan serah terima</label><textarea id="note-{{ $task->id }}" name="employee_notes" rows="2" maxlength="1000" class="input-catering w-full" placeholder="Nama penerima atau informasi tambahan"></textarea></div><button type="submit" class="btn-forest min-h-11 w-full justify-center">Konfirmasi Terkirim</button></form>
                                <form method="POST" action="{{ route('employee.tasks.status', $task) }}" class="min-w-0 space-y-3 rounded-xl border border-red-200 bg-white p-4">@csrf<input type="hidden" name="status" value="bermasalah"><div><label for="problem-{{ $task->id }}" class="mb-1 block text-sm font-bold text-dark-brown">Laporkan kendala <span class="text-red-700">*</span></label><textarea id="problem-{{ $task->id }}" name="employee_notes" rows="3" minlength="4" maxlength="1000" required class="input-catering w-full" placeholder="Jelaskan kendala pengiriman dan tindak lanjut yang dibutuhkan"></textarea></div><button type="submit" class="min-h-11 w-full rounded-xl border border-red-300 bg-red-50 px-4 font-bold text-red-900 hover:bg-red-100">Laporkan Kendala</button></form>
                            </div>
                        @elseif(in_array($status, ['terkirim', 'selesai'], true))
                            <p class="text-sm font-semibold text-emerald-900">Pesanan sudah diserahkan. {{ $task->completed_at ? 'Diperbarui ' . $task->completed_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') . ' WIB.' : '' }} @if($order && $order->remaining_amount > 0)<span class="font-normal text-slate-700">Pelunasan masih perlu diperiksa oleh Admin Pesanan.</span>@endif</p>
                        @endif
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-forest-200 bg-white px-5 py-12 text-center"><p class="text-lg font-extrabold text-dark-brown">Belum ada tugas pengiriman</p><p class="mt-2 text-sm text-slate-600">Tugas akan muncul setelah pesanan lolos pemeriksaan QC.</p></div>
            @endforelse
            <div>{{ $tasks->links() }}</div>
        </section>
    </div>
</x-dashboard-layout>

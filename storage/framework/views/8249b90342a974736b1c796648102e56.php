<?php if (isset($component)) { $__componentOriginal895f6ef515592ffd4805667c75b9d7a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal895f6ef515592ffd4805667c75b9d7a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard-layout','data' => ['title' => 'Pengaturan Aplikasi','subtitle' => 'Konfigurasi nama katering, rekening pembayaran, ongkir Bojonegoro, kapasitas 300 box, batas pemesanan H-3/H-7, dan kebijakan pembatalan.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('dashboard-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Pengaturan Aplikasi','subtitle' => 'Konfigurasi nama katering, rekening pembayaran, ongkir Bojonegoro, kapasitas 300 box, batas pemesanan H-3/H-7, dan kebijakan pembatalan.']); ?>
    <form method="POST" action="<?php echo e(route('owner.settings.update')); ?>" class="space-y-6">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- Identitas & Kontak Katering -->
            <div class="card-surface p-6 space-y-4">
                <h2 class="text-base font-extrabold text-slate-900 border-b border-slate-200 pb-2.5">1. Identitas &amp; Kontak Katering</h2>

                <div>
                    <label for="business_name" class="block text-xs font-bold text-slate-700 mb-1">Nama Katering</label>
                    <input type="text" id="business_name" name="business_name" value="<?php echo e(\App\Models\Setting::getValue('business_name', 'LauKita Catering')); ?>" required class="input-catering font-bold">
                </div>

                <div>
                    <label for="business_tagline" class="block text-xs font-bold text-slate-700 mb-1">Tagline</label>
                    <input type="text" id="business_tagline" name="business_tagline" value="<?php echo e(\App\Models\Setting::getValue('business_tagline', 'Hidangan Lezat, Acara Lebih Berkesan')); ?>" class="input-catering">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="business_whatsapp" class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp</label>
                        <input type="text" id="business_whatsapp" name="business_whatsapp" value="<?php echo e(\App\Models\Setting::getValue('business_whatsapp', '081234567801')); ?>" class="input-catering tabular-nums">
                    </div>
                    <div>
                        <label for="business_email" class="block text-xs font-bold text-slate-700 mb-1">Email</label>
                        <input type="email" id="business_email" name="business_email" value="<?php echo e(\App\Models\Setting::getValue('business_email', 'halo@ayamqucatering.id')); ?>" class="input-catering">
                    </div>
                </div>

                <div>
                    <label for="business_address" class="block text-xs font-bold text-slate-700 mb-1">Alamat Dapur Utama</label>
                    <input type="text" id="business_address" name="business_address" value="<?php echo e(\App\Models\Setting::getValue('business_address')); ?>" class="input-catering">
                </div>

                <div>
                    <label for="operating_hours" class="block text-xs font-bold text-slate-700 mb-1">Jam Operasional</label>
                    <input type="text" id="operating_hours" name="operating_hours" value="<?php echo e(\App\Models\Setting::getValue('operating_hours')); ?>" class="input-catering">
                </div>
            </div>

            <!-- Pembayaran DP, Rekening & Ongkir -->
            <div class="card-surface p-6 space-y-4">
                <h2 class="text-base font-extrabold text-slate-900 border-b border-slate-200 pb-2.5">2. Pembayaran DP, Rekening &amp; Ongkir</h2>

                <div>
                    <label for="bank_accounts" class="block text-xs font-bold text-slate-700 mb-1">Informasi Rekening Bank</label>
                    <input type="text" id="bank_accounts" name="bank_accounts" value="<?php echo e(\App\Models\Setting::getValue('bank_accounts')); ?>" class="input-catering">
                </div>

                <div>
                    <label for="qris_merchant_name" class="block text-xs font-bold text-slate-700 mb-1">Informasi Merchant QRIS</label>
                    <input type="text" id="qris_merchant_name" name="qris_merchant_name" value="<?php echo e(\App\Models\Setting::getValue('qris_merchant_name')); ?>" class="input-catering">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="dp_percentage" class="block text-xs font-bold text-slate-700 mb-1">Persentase DP Wajib (%)</label>
                        <input type="number" id="dp_percentage" name="dp_percentage" value="<?php echo e(\App\Models\Setting::getValue('dp_percentage', 50)); ?>" class="input-catering font-bold tabular-nums">
                    </div>
                    <div>
                        <label for="default_delivery_area" class="block text-xs font-bold text-slate-700 mb-1">Area Pengiriman Utama</label>
                        <input type="text" id="default_delivery_area" name="default_delivery_area" value="<?php echo e(\App\Models\Setting::getValue('default_delivery_area', 'Bojonegoro')); ?>" class="input-catering">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="default_shipping_fee" class="block text-xs font-bold text-slate-700 mb-1">Ongkir Standar (Rp)</label>
                        <input type="number" id="default_shipping_fee" name="default_shipping_fee" value="<?php echo e((int) \App\Models\Setting::getValue('default_shipping_fee', 20000)); ?>" class="input-catering font-bold tabular-nums">
                    </div>
                    <div>
                        <label for="free_shipping_min_boxes" class="block text-xs font-bold text-slate-700 mb-1">Min. Box Gratis Ongkir</label>
                        <input type="number" id="free_shipping_min_boxes" name="free_shipping_min_boxes" value="<?php echo e(\App\Models\Setting::getValue('free_shipping_min_boxes', 50)); ?>" class="input-catering font-bold tabular-nums">
                    </div>
                </div>
            </div>

            <!-- Kapasitas Produksi & Batas Waktu Pemesanan (Lead Time) -->
            <div class="card-surface p-6 space-y-4">
                <h2 class="text-base font-extrabold text-slate-900 border-b border-slate-200 pb-2.5">3. Kapasitas Produksi &amp; Batas Waktu (H-3 / H-7)</h2>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label for="max_daily_box_capacity" class="block text-xs font-bold text-slate-700 mb-1">Kapasitas Box / Hari</label>
                        <input type="number" id="max_daily_box_capacity" name="max_daily_box_capacity" value="<?php echo e(\App\Models\Setting::getValue('max_daily_box_capacity', 300)); ?>" class="input-catering font-bold tabular-nums">
                    </div>
                    <div>
                        <label for="max_daily_tumpeng_capacity" class="block text-xs font-bold text-slate-700 mb-1">Kapasitas Tumpeng / Hari</label>
                        <input type="number" id="max_daily_tumpeng_capacity" name="max_daily_tumpeng_capacity" value="<?php echo e(\App\Models\Setting::getValue('max_daily_tumpeng_capacity', 10)); ?>" class="input-catering font-bold tabular-nums">
                    </div>
                    <div>
                        <label for="min_box_order" class="block text-xs font-bold text-slate-700 mb-1">Min. Order Nasi Box</label>
                        <input type="number" id="min_box_order" name="min_box_order" value="<?php echo e(\App\Models\Setting::getValue('min_box_order', 20)); ?>" class="input-catering font-bold tabular-nums">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label for="lead_time_small_order_days" class="block text-xs font-bold text-slate-700 mb-1">Lead Time &lt;100 Box (H-)</label>
                        <input type="number" id="lead_time_small_order_days" name="lead_time_small_order_days" value="<?php echo e(\App\Models\Setting::getValue('lead_time_small_order_days', 3)); ?>" class="input-catering font-bold tabular-nums">
                    </div>
                    <div>
                        <label for="lead_time_large_order_threshold" class="block text-xs font-bold text-slate-700 mb-1">Ambang Order Besar (Box)</label>
                        <input type="number" id="lead_time_large_order_threshold" name="lead_time_large_order_threshold" value="<?php echo e(\App\Models\Setting::getValue('lead_time_large_order_threshold', 100)); ?>" class="input-catering font-bold tabular-nums">
                    </div>
                    <div>
                        <label for="lead_time_large_order_days" class="block text-xs font-bold text-slate-700 mb-1">Lead Time &ge;100 Box (H-)</label>
                        <input type="number" id="lead_time_large_order_days" name="lead_time_large_order_days" value="<?php echo e(\App\Models\Setting::getValue('lead_time_large_order_days', 7)); ?>" class="input-catering font-bold tabular-nums">
                    </div>
                </div>
            </div>

            <!-- Kebijakan Pembatalan & Pengembalian Dana -->
            <div class="card-surface p-6 space-y-4">
                <h2 class="text-base font-extrabold text-slate-900 border-b border-slate-200 pb-2.5">4. Kebijakan Pembatalan &amp; Refund DP</h2>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="cancellation_refundable_min_days" class="block text-xs font-bold text-slate-700 mb-1">Minimal Hari Refund DP (H-)</label>
                        <input type="number" id="cancellation_refundable_min_days" name="cancellation_refundable_min_days" value="<?php echo e(\App\Models\Setting::getValue('cancellation_refundable_min_days', 2)); ?>" class="input-catering font-bold tabular-nums">
                        <p class="mt-1 text-[11px] text-slate-600">Di bawah H-2 (mis. H-1), DP tidak dapat dikembalikan (0%).</p>
                    </div>
                    <div>
                        <label for="cancellation_h2_refund_percentage" class="block text-xs font-bold text-slate-700 mb-1">Persentase Refund DP pada H-2 (%)</label>
                        <input type="number" id="cancellation_h2_refund_percentage" name="cancellation_h2_refund_percentage" value="<?php echo e(\App\Models\Setting::getValue('cancellation_h2_refund_percentage', 50)); ?>" class="input-catering font-bold tabular-nums">
                        <p class="mt-1 text-[11px] text-slate-600">Default: 50% dari DP yang telah dibayarkan.</p>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="btn-forest w-full py-3">
                        <span>Simpan Seluruh Pengaturan Aplikasi</span>
                    </button>
                </div>
            </div>
        </div>
    </form>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal895f6ef515592ffd4805667c75b9d7a7)): ?>
<?php $attributes = $__attributesOriginal895f6ef515592ffd4805667c75b9d7a7; ?>
<?php unset($__attributesOriginal895f6ef515592ffd4805667c75b9d7a7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal895f6ef515592ffd4805667c75b9d7a7)): ?>
<?php $component = $__componentOriginal895f6ef515592ffd4805667c75b9d7a7; ?>
<?php unset($__componentOriginal895f6ef515592ffd4805667c75b9d7a7); ?>
<?php endif; ?>
<?php /**PATH C:\PROJECT\Katering\resources\views\owner\settings\index.blade.php ENDPATH**/ ?>
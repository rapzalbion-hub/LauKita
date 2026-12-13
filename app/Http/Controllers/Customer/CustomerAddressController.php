<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CustomerAddress;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerAddressController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $addresses = $user->addresses()->get();

        return view('customer.addresses', [
            'user' => $user,
            'addresses' => $addresses,
            'districts' => OrderService::BOJONEGORO_DISTRICTS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateAddress($request);
        $user = $request->user();

        DB::transaction(function () use ($user, $validated, $request) {
            $hasExisting = $user->addresses()->exists();
            $makeDefault = ! $hasExisting || $request->boolean('is_default');

            if ($makeDefault) {
                $user->addresses()->update(['is_default' => false]);
            }

            $user->addresses()->create([
                'label' => trim($validated['label']),
                'recipient_name' => trim($validated['recipient_name']),
                'phone' => trim($validated['whatsapp']),
                'area_name' => $validated['district'],
                'address' => trim($validated['full_address']),
                'notes' => filled($validated['location_notes'] ?? null) ? trim($validated['location_notes']) : null,
                'is_default' => $makeDefault,
            ]);
        });

        return redirect()
            ->route('customer.addresses.index')
            ->with('success', 'Alamat baru berhasil disimpan ke Buku Alamat.');
    }

    public function update(Request $request, CustomerAddress $address): RedirectResponse
    {
        abort_if($address->user_id !== $request->user()->id, 403);

        $validated = $this->validateAddress($request);
        $user = $request->user();

        DB::transaction(function () use ($user, $address, $validated, $request) {
            $makeDefault = $address->is_default || $request->boolean('is_default');

            if ($makeDefault) {
                $user->addresses()->whereKeyNot($address->id)->update(['is_default' => false]);
            }

            $address->update([
                'label' => trim($validated['label']),
                'recipient_name' => trim($validated['recipient_name']),
                'phone' => trim($validated['whatsapp']),
                'area_name' => $validated['district'],
                'address' => trim($validated['full_address']),
                'notes' => filled($validated['location_notes'] ?? null) ? trim($validated['location_notes']) : null,
                'is_default' => $makeDefault,
            ]);
        });

        return redirect()
            ->route('customer.addresses.index')
            ->with('success', "Alamat \"{$address->label}\" berhasil diperbarui.");
    }

    public function setDefault(Request $request, CustomerAddress $address): RedirectResponse
    {
        abort_if($address->user_id !== $request->user()->id, 403);

        $user = $request->user();

        DB::transaction(function () use ($user, $address) {
            $user->addresses()->update(['is_default' => false]);
            $address->update(['is_default' => true]);
        });

        return redirect()
            ->route('customer.addresses.index')
            ->with('success', "Alamat \"{$address->label}\" dijadikan alamat utama.");
    }

    public function destroy(Request $request, CustomerAddress $address): RedirectResponse
    {
        abort_if($address->user_id !== $request->user()->id, 403);

        $user = $request->user();
        $wasDefault = $address->is_default;
        $label = $address->label;

        DB::transaction(function () use ($user, $address, $wasDefault) {
            $address->delete();

            if ($wasDefault) {
                $replacement = $user->addresses()->first();
                if ($replacement) {
                    $replacement->update(['is_default' => true]);
                }
            }
        });

        return redirect()
            ->route('customer.addresses.index')
            ->with('success', "Alamat \"{$label}\" berhasil dihapus.");
    }

    protected function validateAddress(Request $request): array
    {
        return $request->validate([
            'label' => ['required', 'string', 'min:2', 'max:60'],
            'recipient_name' => ['required', 'string', 'min:2', 'max:150'],
            'whatsapp' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{8,25}$/'],
            'district' => ['required', 'string', Rule::in(OrderService::BOJONEGORO_DISTRICTS)],
            'full_address' => ['required', 'string', 'min:10', 'max:1000'],
            'location_notes' => ['nullable', 'string', 'max:500'],
            'is_default' => ['nullable', 'boolean'],
        ], [
            'label.required' => 'Label alamat wajib diisi (misalnya: Rumah, Kantor, atau Gedung Acara).',
            'recipient_name.required' => 'Nama penerima wajib diisi.',
            'whatsapp.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'whatsapp.regex' => 'Format nomor WhatsApp tidak valid (gunakan 8-25 digit angka).',
            'district.required' => 'Kecamatan di Kabupaten Bojonegoro wajib dipilih.',
            'district.in' => 'Pilih kecamatan yang tersedia di Kabupaten Bojonegoro.',
            'full_address.required' => 'Alamat lengkap pengiriman wajib diisi.',
            'full_address.min' => 'Alamat lengkap minimal 10 karakter agar kurir mudah menemukan lokasi.',
        ]);
    }
}

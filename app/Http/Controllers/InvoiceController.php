<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\InvoicePdfService;

class InvoiceController extends Controller
{
    public function __construct(private InvoicePdfService $pdfService) {}

    /**
     * Download invoice PDF untuk order tertentu.
     * Hanya pemilik order atau admin yang bisa mengakses.
     */
    public function download(Order $order)
    {
        // Hanya pemilik atau admin
        if (auth()->id() !== $order->user_id && !auth()->user()->hasRole('admin')) {
            abort(403, 'Tidak diizinkan.');
        }

        return $this->pdfService->download($order);
    }

    /**
     * Tampilkan preview invoice di browser (stream).
     */
    public function preview(Order $order)
    {
        if (auth()->id() !== $order->user_id && !auth()->user()->hasRole('admin')) {
            abort(403, 'Tidak diizinkan.');
        }

        return $this->pdfService->stream($order);
    }
}

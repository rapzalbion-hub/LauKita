<?php

namespace App\Services;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoicePdfService
{
    public function download(Order $order)
    {
        $order->load(['user', 'items.product', 'payments']);

        $pdf = Pdf::loadView('pdf.invoice', compact('order'))
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled'      => false,
                'defaultFont'          => 'sans-serif',
            ]);

        return $pdf->download('INVOICE-' . $order->invoice . '.pdf');
    }

    public function stream(Order $order)
    {
        $order->load(['user', 'items.product', 'payments']);
        $pdf = Pdf::loadView('pdf.invoice', compact('order'))->setPaper('a4');
        return $pdf->stream('INVOICE-' . $order->invoice . '.pdf');
    }
}

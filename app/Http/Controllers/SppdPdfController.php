<?php

namespace App\Http\Controllers;

use App\Models\sppd;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class SppdPdfController extends Controller
{
   
    public function download(Sppd $sppd): Response
    {
       $this->authorize('view', $sppd);

        $generatedAt = now();

        $pdf = Pdf::loadView('sppd.conclusion-pdf', [
            'sppd' => $sppd,
            'generatedAt' => $generatedAt,
        ])->setPaper('a4', 'portrait');

        $filename = 'CONCLUSION-SPPD-' . $sppd->id . '-' . $generatedAt->format('Ymd_His') . '.pdf';
        $filename = Str::slug(pathinfo($filename, PATHINFO_FILENAME)) . '.pdf';

        return $pdf->download($filename);
    }

    public function stream(Sppd $sppd): Response
    {
        $this->authorize('view', $sppd);

        $pdf = Pdf::loadView('sppd.conclusion-pdf', [
            'sppd' => $sppd,
            'generatedAt' => now(),
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('conclusion-sppd-' . $sppd->id . '.pdf');
    }
}

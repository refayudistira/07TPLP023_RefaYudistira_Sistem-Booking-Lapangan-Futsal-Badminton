<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentProofController extends Controller
{
    /** Tampilkan bukti pembayaran hanya kepada pemilik booking. */
    public function customer(Request $request, Payment $payment): StreamedResponse
    {
        abort_unless(
            $payment->booking()->where('user_id', $request->user()->id)->exists(),
            403
        );

        return $this->streamPrivateProof($payment);
    }

    /** Tampilkan bukti pembayaran kepada admin yang sudah melewati middleware role. */
    public function admin(Payment $payment): StreamedResponse
    {
        return $this->streamPrivateProof($payment);
    }

    protected function streamPrivateProof(Payment $payment): StreamedResponse
    {
        abort_if(blank($payment->proof_path), 404);

        $path = ltrim((string) $payment->proof_path, '/');
        abort_unless(
            str_starts_with($path, 'payment-proofs/') && ! str_contains($path, '..') && ! str_contains($path, '\\'),
            404
        );

        $disk = Storage::disk('local');
        abort_unless($disk->exists($path), 404);

        $mimeType = $disk->mimeType($path) ?: 'application/octet-stream';
        $filename = basename($path);

        return $disk->response($path, $filename, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="'.$filename.'"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, max-age=0',
            'Pragma' => 'no-cache',
            'Content-Security-Policy' => "sandbox; default-src 'none'; style-src 'unsafe-inline'; img-src data:",
        ]);
    }
}

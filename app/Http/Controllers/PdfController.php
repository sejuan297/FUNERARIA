<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Contract;
use App\Models\Deceased;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class PdfController extends Controller
{
    public function contract($id)
    {
        $contract = Contract::with(['client','deceased'])->findOrFail($id);
        $pdf = Pdf::loadView('pdf.contract', compact('contract'));
        $filename = 'contract_'.$contract->id.'.pdf';
        Storage::disk('public')->put('pdfs/'.$filename, $pdf->output());
        return response()->streamDownload(fn() => print($pdf->output()), $filename);
    }

    public function deceased($id)
    {
        $deceased = Deceased::with('client')->findOrFail($id);
        $user = Auth::user();
        if ($user->role !== 'admin') {
            if (!$deceased->client || $deceased->client->user_id !== $user->id) {
                abort(403);
            }
        }
        $pdf = Pdf::loadView('pdf.deceased', compact('deceased'));
        $filename = 'deceased_'.$deceased->id.'.pdf';
        Storage::disk('public')->put('pdfs/'.$filename, $pdf->output());
        return response()->streamDownload(fn() => print($pdf->output()), $filename);
    }

    public function payment($id)
    {
        $payment = Payment::with('user','membership')->findOrFail($id);
        $user = Auth::user();
        if ($user->role !== 'admin' && $payment->user_id !== $user->id) {
            abort(403);
        }
        $pdf = Pdf::loadView('pdf.payment', compact('payment'));
        $filename = 'payment_'.$payment->id.'.pdf';
        Storage::disk('public')->put('pdfs/'.$filename, $pdf->output());
        return response()->streamDownload(fn() => print($pdf->output()), $filename);
    }
}

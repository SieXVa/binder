<?php

namespace App\Http\Controllers;

use App\Models\M_KetertarikanInvestor;
use App\Models\M_ProfilUmkm;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class C_Investor extends Controller
{
    public function connect(Request $request, $umkm_id)
    {
        $profile = M_ProfilUmkm::where('status', 'active')->findOrFail($umkm_id);

        if ($profile->owner && $profile->owner->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat mengajukan kerja sama dengan bisnis Anda sendiri.');
        }

        $interest = M_KetertarikanInvestor::create([
            'investor_id' => Auth::id(),
            'umkm_id' => $profile->id,
            'message' => $request->input('message'),
            'status' => 'pending',
        ]);

        return redirect()
            ->route('billboard.show', $profile->id)
            ->with('success', "Ajukan kerja sama berhasil! Kontak UMKM ({$profile->umkm_name}): {$profile->contact_info}");
    }

    public function myInterests()
    {
        $interests = M_KetertarikanInvestor::with('umkm')
            ->where('investor_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('investor.V_ketertarikan', compact('interests'));
    }

    public function showCooperationForm($id)
    {
        $interest = M_KetertarikanInvestor::with('umkm')
            ->where('investor_id', Auth::id())
            ->where('status', 'on_progress')
            ->find($id);

        if (!$interest) {
            return redirect()
                ->route('investor.ketertarikan')
                ->with('error', 'Formulir kerja sama hanya dapat diakses untuk kerja sama berstatus On Progress.');
        }

        return view('investor.V_formulir_kerja_sama', compact('interest'));
    }

    public function submitCooperation(Request $request, $id)
    {
        $interest = M_KetertarikanInvestor::with('umkm')
            ->where('investor_id', Auth::id())
            ->where('status', 'on_progress')
            ->find($id);

        if (!$interest) {
            return redirect()
                ->route('investor.ketertarikan')
                ->with('error', 'Kerja sama tidak ditemukan atau status bukan On Progress.');
        }

        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'cooperation_type' => 'required|in:promosi,pemberian_dana',
            'funding_amount' => 'nullable|required_if:cooperation_type,pemberian_dana|numeric|min:1',
            'signature' => 'required|file|mimes:png,jpg,jpeg|max:2048',
        ], [
            'start_date.required' => 'Tanggal mulai kerja sama wajib diisi.',
            'end_date.required' => 'Tanggal berakhir kerja sama wajib diisi.',
            'end_date.after' => 'Tanggal berakhir harus setelah tanggal mulai.',
            'cooperation_type.required' => 'Jenis kerja sama wajib dipilih.',
            'funding_amount.required_if' => 'Nominal dana wajib diisi untuk jenis kerja sama pemberian dana.',
            'signature.required' => 'Gambar tanda tangan wajib diunggah.',
            'signature.mimes' => 'Tanda tangan harus berformat PNG atau JPG/JPEG.',
            'signature.max' => 'Ukuran gambar tanda tangan maksimal 2 MB.',
        ]);

        $signaturePath = $request->file('signature')->store('signatures', 'public');

        try {
            DB::transaction(function () use ($interest, $validated, $signaturePath) {
                $interest->update([
                    'start_date' => $validated['start_date'],
                    'end_date' => $validated['end_date'],
                    'cooperation_type' => $validated['cooperation_type'],
                    'funding_amount' => $validated['cooperation_type'] === 'pemberian_dana'
                        ? $validated['funding_amount']
                        : null,
                    'signature_path' => $signaturePath,
                    'document_number' => 'SPK/' . date('Y') . '/' . str_pad((string) $interest->id, 4, '0', STR_PAD_LEFT),
                    'status' => 'completed',
                    'completed_at' => now(),
                ]);
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($signaturePath);
            throw $e;
        }

        return redirect()
            ->route('investor.kerja-sama.dokumen', $interest->id)
            ->with('success', 'Kerja sama berhasil diselesaikan. Dokumen perjanjian telah dibuat.');
    }

    public function document($id)
    {
        $interest = $this->findCompletedInterest($id);

        if (!$interest) {
            return redirect()
                ->route('investor.ketertarikan')
                ->with('error', 'Dokumen hanya tersedia untuk kerja sama yang sudah selesai.');
        }

        return view('investor.V_dokumen', compact('interest'));
    }

    public function downloadPdf($id)
    {
        $interest = $this->findCompletedInterest($id);

        if (!$interest) {
            return redirect()
                ->route('investor.ketertarikan')
                ->with('error', 'Dokumen hanya tersedia untuk kerja sama yang sudah selesai.');
        }

        $signatureDataUri = null;
        if ($interest->signature_path && Storage::disk('public')->exists($interest->signature_path)) {
            $contents = Storage::disk('public')->get($interest->signature_path);
            $mime = Storage::disk('public')->mimeType($interest->signature_path) ?: 'image/png';
            $signatureDataUri = 'data:' . $mime . ';base64,' . base64_encode($contents);
        }

        $pdf = Pdf::loadView('investor.V_dokumen_pdf', compact('interest', 'signatureDataUri'))
            ->setPaper('a4', 'portrait');

        $filename = 'Surat-Perjanjian-' . Str::slug($interest->document_number ?: 'Kerja-Sama-' . $interest->id) . '.pdf';

        return $pdf->download($filename);
    }

    private function findCompletedInterest($id)
    {
        return M_KetertarikanInvestor::with(['investor', 'umkm'])
            ->where('investor_id', Auth::id())
            ->where('status', 'completed')
            ->find($id);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CertificateReview extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $template = $request->session()->get('template');
        $recipients = $request->session()->get('recipients', []);
        $editSettings = $request->session()->get(
            'certificate_edit_settings',
            []
        );

        // CEK TEMPLATE
        if (! is_array($template) || empty($template['path'])) {
            return redirect()->route('home');
        }

        // CEK TEMPLATE BAWAAN ATAU TEMPLATE UPLOAD
        if (($template['source'] ?? 'upload') === 'builtin') {
            $templateExists = is_file(public_path($template['path']));
        } else {
            $templateExists = Storage::disk('local')->exists($template['path']);
        }

        if (! $templateExists) {
            $request->session()->forget('template');

            return redirect()->route('home')
                ->with('status', __('The template file was not found. Please choose a template again.'));
        }

        // CEK DATA PENERIMA
        if (empty($recipients)) {
            return redirect()->route('recipients.index');
        }

        // CEK NOMOR FINAL DARI STEP 4
        $certificateNumbers = $request->session()->get(
            'certificate_numbers'
        );

        if (
            ! is_array($certificateNumbers)
            || ! array_is_list($certificateNumbers)
            || count($certificateNumbers) !== count($recipients)
            || ! collect($certificateNumbers)->every(
                fn ($number) => is_string($number) && trim($number) !== ''
            )
        ) {
            return redirect()
                ->route('certificate-edit.index')
                ->withErrors([
                    'certificate_numbers' => __(
                        'Certificate numbers are missing. Please save Step 4 again.'
                    ),
                ]);
        }

        return view('certificate.step5', compact(
            'template',
            'recipients',
            'certificateNumbers',
            'editSettings'
        ));
    }

    public function previewTemplate(Request $request)
    {
        $template = $request->session()->get('template');

        if (! is_array($template) || empty($template['path'])) {
            abort(404);
        }

        // PREVIEW TEMPLATE BAWAAN
        if (($template['source'] ?? 'upload') === 'builtin') {
            $path = public_path($template['path']);

            if (! is_file($path)) {
                abort(404);
            }

            return response()->file($path);
        }

        // PREVIEW TEMPLATE UPLOAD
        if (! Storage::disk('local')->exists($template['path'])) {
            abort(404);
        }

        return Storage::disk('local')->response($template['path']);
    }
}

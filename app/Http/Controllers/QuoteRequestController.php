<?php

namespace App\Http\Controllers;

use App\Models\QuoteRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class QuoteRequestController extends Controller
{
    public function store(Request $request)
    {
        // Honeypot: real visitors never fill this hidden field. Pretend success so bots learn nothing.
        if ($request->filled('website')) {
            return $this->respond($request, 'Thank you. We will be in touch shortly.');
        }

        $data = $request->validate([
            'name'         => ['required', 'string', 'max:120'],
            'email'        => ['nullable', 'email:rfc', 'max:190', 'required_without:phone'],
            'phone'        => ['nullable', 'string', 'max:40', 'regex:/^[0-9+()\s-]{7,40}$/', 'required_without:email'],
            'product_name' => ['nullable', 'string', 'max:190'],
            'material'     => ['nullable', 'string', 'max:120'],
            'project_type' => ['nullable', 'string', 'max:80'],
            'message'      => ['nullable', 'string', 'max:3000'],
        ], [
            'email.required_without' => 'Please add an email or a phone number so we can reach you.',
            'phone.required_without' => 'Please add a phone number or an email so we can reach you.',
            'phone.regex'            => 'Please enter a valid phone number.',
        ]);

        $quote = QuoteRequest::create($data + ['status' => 'NEW']);

        // Notify the team. Failure to send must never lose the lead (it is already saved above).
        try {
            $body = "New quote request #{$quote->id}\n\n"
                . "Name: {$quote->name}\n"
                . 'Phone: ' . ($quote->phone ?: '-') . "\n"
                . 'Email: ' . ($quote->email ?: '-') . "\n"
                . 'Product: ' . ($quote->product_name ?: 'General enquiry') . "\n"
                . 'Finish: ' . ($quote->material ?: '-') . "\n"
                . 'Project type: ' . ($quote->project_type ?: '-') . "\n\n"
                . ($quote->message ?: '(no message)');

            Mail::raw($body, function ($mail) use ($quote) {
                $mail->to(config('site.email'))->subject('New quote request: ' . ($quote->product_name ?: 'General enquiry'));
                if ($quote->email) {
                    $mail->replyTo($quote->email, $quote->name);
                }
            });
        } catch (\Throwable $e) {
            Log::warning('Quote notification email failed: ' . $e->getMessage());
        }

        return $this->respond($request, 'Thank you. Our team will contact you within 24 hours.');
    }

    private function respond(Request $request, string $message)
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $message]);
        }

        return back()->with('quote_success', $message);
    }
}

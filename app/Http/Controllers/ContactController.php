<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use App\Models\Setting;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'nationality' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
            'recaptcha_token' => 'nullable'
        ]);
        
        // Skip reCAPTCHA verification - get correct secret key from Google reCAPTCHA console

        $data = [
            'contact_name' => $request->name,
            'contact_email' => $request->email,
            'contact_nationality' => $request->nationality,
            'contact_subject' => $request->subject,
            'contact_message' => $request->message
        ];
        $adminEmail = Setting::get('site_email', 'admin@homestay.com');

        try {
            Mail::send('emails.contact', $data, function ($message) use ($data, $adminEmail) {
                $message->to($adminEmail)
                        ->subject('New Contact Form Submission: ' . $data['contact_subject'])
                        ->replyTo($data['contact_email'], $data['contact_name']);
            });

            if ($request->ajax()) {
                return response()->json(['message' => 'Thank you for your message! We will get back to you soon.']);
            }
            return redirect()->route('contact')->with('success', 'Thank you for your message! We will get back to you soon.');
        } catch (\Exception $e) {
            \Log::error('Contact form email error: ' . $e->getMessage());
            if ($request->ajax()) {
                return response()->json(['message' => 'Email error: ' . $e->getMessage()], 500);
            }
            return redirect()->route('contact')->with('error', 'Email error: ' . $e->getMessage());
        }
    }
}
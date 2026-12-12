<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\User;
use App\Notifications\NewContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class ContactController extends Controller
{
    public function create()
    {
        return view('site.contact');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:191'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'website' => ['nullable', 'size:0'], // honeypot
        ]);

        $msg = ContactMessage::create([
            'name' => strip_tags($data['name']),
            'email' => $data['email'],
            'subject' => strip_tags($data['subject']),
            'message' => strip_tags($data['message']),
            'ip_address' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 500),
        ]);

        if (setting('contact_notify_admin') === '1' && ($to = setting('contact_email'))) {
            try {
                Notification::route('mail', $to)->notify(new NewContactMessage($msg));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return redirect()->to(url()->previous() . '#contact-form')->with('success', __('Terima kasih, pesan Anda telah terkirim. Saya akan membalas melalui email.'));
    }
}

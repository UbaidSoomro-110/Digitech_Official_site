<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Rules\Captcha;
use Illuminate\Support\Facades\Mail;
use App\Models\Contact;
use App\Models\Consultation;


class ContactUsController extends Controller
{
    // Create Contact Form
    public function createForm(Request $request)
    {
        return view('contact');
    }

    // Store Contact Form data
    public function ContactUs(Request $request)
    {
        $request->validate([

            'name' => [
                'required',
                'regex:/^[A-Za-z\s]+$/',
                'min:2'
            ],

            'email' => [
                'required',
                'email:rfc,dns'
            ],

            'phone' => [
                'required',
                'regex:/^[0-9+]+$/',
                'min:11'
            ],
            'subject' => [
                'required',
                'string'
            ],

            'message' => [
                'required',
                'string'
            ],



            'g-recaptcha-response' => ['required', new Captcha],

        ], [

            // NAME
            'name.required' => 'Please enter your full name.',
            'name.regex' => 'Do not use numbers or symbols in the name.',
            'name.min' => 'Full name must be at least minimum 2 characters.',

            // EMAIL
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',

            // PHONE
            'phone.required' => 'Phone number is required.',
            'phone.regex' => 'Phone number must contain only numbers.',
            'phone.min' => 'Phone number must be at least 11 digits.',

            // SUBJECT
            'subject.required' => 'Subject is required.',

            // MESSAGE
            'message.required' => 'Please enter your message.',

            // ATTACHMENT
            'attachment.mimes' => 'Only JPG, PNG, PDF, DOC, DOCX files are allowed.',
            'attachment.required' => 'File must be required.',
            'attachment.max' => 'File size must be less than 2MB.',

        ]);

        Contact::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        Mail::send('mail', [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'subject' => $request->subject,
            'user_query' => $request->message,
        ], function ($message) use ($request) {

            $message->to('contact@digitechinfra.com')

                ->from('contact@digitechinfra.com', 'Digitech Infra Contact Form')

                ->replyTo($request->email, $request->name)

                ->subject('Contact Form - ' . $request->subject);
        });

        // ✅ AJAX RESPONSE
        if ($request->ajax()) {
            return response()->json([
                'success' => 'Your message has been sent successfully!'
            ]);
        }

        return back()->with('success', 'Your message has been sent successfully!');
    }
}
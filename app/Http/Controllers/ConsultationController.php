<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Consultation;
use Illuminate\Support\Facades\Mail;
use App\Rules\Captcha;


class ConsultationController extends Controller
{
    public function submit(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'interest' => 'required',
            'message' => 'required',
            'g-recaptcha-response' => 'required'
        ]);

        Consultation::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'interest' => $request->interest,
            'message' => $request->message,
        ]);

        return response()->json([
            'success' => 'Your consultation request has been submitted successfully!'
        ]);
    }
}

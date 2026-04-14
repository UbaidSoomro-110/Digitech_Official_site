<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Applied;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class ApplyController extends Controller
{
    public function apply(Request $request)
    {
        return view('apply');
    }

    public function store(Request $request)
    {
        // ✅ Validation
        $validator = Validator::make($request->all(), [
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'required|min:10',
            'subject' => 'required|string',
            'file'    => 'required|mimes:pdf,doc,docx|max:2048',
            'g-recaptcha-response' => 'required',
        ]);

        // ❌ Return validation errors (JSON)
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        // ✅ reCAPTCHA verification
        try {
            $captchaResponse = Http::asForm()->post(
                'https://www.google.com/recaptcha/api/siteverify',
                [
                    'secret'   => '6Lf1S-0pAAAAAObkL2w_EHjktxqg0eIfz4EagNYz',
                    'response' => $request->input('g-recaptcha-response'),
                    'remoteip' => $request->ip(),
                ]
            );

            if (!$captchaResponse->json('success')) {
                return response()->json([
                    'error' => 'reCAPTCHA verification failed'
                ], 422);
            }

            // ✅ File Upload
            $filename = null;

            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

                if (!File::isDirectory(public_path('assets'))) {
                    File::makeDirectory(public_path('assets'), 0777, true, true);
                }

                $file->move(public_path('assets'), $filename);
            }

            // ❌ Duplicate check
            $alreadyApplied = Applied::where('email', $request->email)
                ->where('subject', $request->subject)
                ->exists();

            if ($alreadyApplied) {
                return response()->json([
                    'error' => 'You have already applied for this job.'
                ], 409);
            }

            // ✅ Save data
            Applied::create([
                'name'    => $request->name,
                'email'   => $request->email,
                'phone'   => $request->phone,
                'subject' => $request->subject,
                'file'    => $filename,
            ]);

            // ✅ SUCCESS RESPONSE
            return response()->json([
                'success' => true,
                'message' => 'Application submitted successfully!'
            ]);

        } catch (\Exception $e) {
            Log::error('Apply Error: ' . $e->getMessage());

            return response()->json([
                'error' => 'Server error occurred. Please try again.'
            ], 500);
        }
    }
}

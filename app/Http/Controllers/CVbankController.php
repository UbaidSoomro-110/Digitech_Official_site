<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CV;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class CVbankController extends Controller
{
    public function store(Request $request)
    {
        // ✅ Validation

        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:cvs,email',
            'file' => 'required|mimes:pdf,doc,docx|max:5120',
            'g-recaptcha-response' => 'required',
        ], [
            'email.unique' => 'This email has already been submitted.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $data = new CV();

            $filename = null;

            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $path = public_path('assets/cv_bank');

                if (!File::isDirectory($path)) {
                    File::makeDirectory($path, 0777, true, true);
                }

                $file->move($path, $filename);
                $data->file = $filename;
            }

            $data->email = $request->email;
            $data->save();

            $filePath = public_path('assets/cv_bank/' . $filename);

            Mail::send('applycv', ['email' => $request->email], function ($message) use ($request, $filePath) {
                $message->to('careers@digitechinfra.com');
                $message->subject('New CV Bank Entry');

                if (file_exists($filePath)) {
                    $message->attach($filePath);
                }
            });

            return redirect('/careers')->with('success', 'Your resume has been added to our CV Bank.');
        } catch (\Exception $e) {
            return redirect('/careers')->with('error', 'Something went wrong with the upload.');
        }
    }
}
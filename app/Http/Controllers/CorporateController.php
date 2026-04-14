<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail; // Add this
use App\Mail\CorporateTrainingMail;

class CorporateController extends Controller
{
    // This handles the Testimonial Review Form
    public function storeReview(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'content' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:1024'
        ]);

        $data = $request->only(['name', 'designation', 'company', 'content', 'rating']);

        if ($request->hasFile('avatar')) {
            $imageName = time() . '.' . $request->avatar->extension();
            $request->avatar->move(public_path('img/learners'), $imageName);
            $data['avatar'] = $imageName;
        }

        Testimonial::create($data);

        return back()->with('success', 'Thank you! Your review is pending approval.');
    }

    // Your existing corporate training form logic
    public function store(Request $request)
    {
        $request->validate([
            'full_name'    => 'required|string|max:255',
            'organization' => 'required|string|max:255',
            'email'        => 'required|email|max:255',
            'contact'      => 'required|string|max:50',
            'training'     => 'required|string',
            'g-recaptcha-response' => 'required'
        ]);

        // 1. Prepare data for DB and Email
        $details = [
            'full_name'    => $request->full_name,
            'organization' => $request->organization,
            'email'        => $request->email,
            'contact'      => $request->contact,
            'training'     => $request->training,
            'created_at'   => now(),
        ];

        // 2. Insert into Database
        DB::table('corporate_training')->insert($details);

        try {
            // 3. Send Email to Company
            Mail::to('contact@digitechinfra.com')->send(new CorporateTrainingMail($details));
        } catch (\Exception $e) {
            // Log error if mail fails, but still allow the response to finish
            \Log::error("Mail failed: " . $e->getMessage());
        }

        return response()->json(['success' => 'Registration successful and email sent!']);
    }
}

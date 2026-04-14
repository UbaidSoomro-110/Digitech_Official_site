<?php

namespace App\Services;

use App\Models\Application;
use App\Mail\ApplicationSubmitted;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;

class ApplicationService
{
    public function store(array $data)
    {
        // Check if email or phone already exists
        $existing = Application::where('email', $data['email'])
            ->orWhere('phone', $data['phone'])
            ->first();

        if ($existing) {
            // Return a flag instead of storing
            return ['exists' => true];
        }

        // Handle CV upload
        $uploadPath = public_path('uploads/cvs');
        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        $cv = $data['cv'];
        $fullNameSlug = str_replace(' ', '_', strtolower($data['full_name']));
        $timestamp = time();
        $extension = $cv->getClientOriginalExtension();
        $fileName = "{$fullNameSlug}_{$timestamp}.{$extension}";

        $cv->move($uploadPath, $fileName);

        $cvUrl = URL::to('uploads/cvs/' . $fileName);

        $application = Application::create([
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'course' => $data['course'],
            'cv_path' => $cvUrl,
        ]);

        // Send email
        try {
            Mail::to('contact@digitechinfra.com')->send(new ApplicationSubmitted($application));
        } catch (\Exception $e) {
            \Log::error('Mail error: ' . $e->getMessage());
        }

        return ['exists' => false, 'application' => $application];
    }
}
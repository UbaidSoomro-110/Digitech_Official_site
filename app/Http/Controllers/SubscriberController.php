<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class SubscriberController extends Controller
{
    public function checkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $emailExists = Subscriber::where('email', $request->email)->exists();

        return response()->json(['exists' => $emailExists]);
    }

    public function createSubscriber(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        // Check if the email already exists in the database
        $existingSubscriber = Subscriber::where('email', $request->email)->first();

        if ($existingSubscriber) {
            return redirect()->back()->with('error', 'This email is already subscribed.');
        }

        // If the email doesn't exist, create a new subscriber
        $subscriber = new Subscriber();
        $subscriber->email = $request->email;
        $subscriber->save();

        return redirect()->back()->with('success', 'You have successfully subscribed.');
    }

    public function exportEmails()
    {
        // Retrieve all subscribers' emails
        $subscribers = Subscriber::pluck('email')->toArray();

        // Generate file content
        $content = implode(PHP_EOL, $subscribers);

        // Save content to a text file
        $filePath = public_path('subscribers.txt');
        File::put($filePath, $content);

        // Download the file
        return response()->download($filePath)->deleteFileAfterSend(true);
    }

    public function clear()
    {
        Artisan::call('optimize:clear');

        return response()->json(['status' => 'Cache cleared successfully']);
    }
}
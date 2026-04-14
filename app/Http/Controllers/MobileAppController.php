<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\MobileAppRequest;
use App\Models\MobileApp;
use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;

class MobileAppController extends Controller
{
    public function create()
    {
        return view('free-mobile-app');
    }

    public function store(MobileAppRequest $request)
    {
        try {

            $validatedData = $request->validated();


            MobileApp::create($validatedData);


            return redirect()->back()->with('success', 'Mobile app created successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to create mobile app: ' . $e->getMessage());
        }
    }

}

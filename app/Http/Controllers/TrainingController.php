<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\ApplicationService;
use App\Http\Requests\StoreApplicationRequest;

class TrainingController extends Controller
{
    protected $service;

    public function __construct(ApplicationService $service)
    {
        $this->service = $service;
    }

    public function store(StoreApplicationRequest $request)
    {
        $result = $this->service->store($request->validated());

        if (!empty($result['exists']) && $result['exists'] === true) {
            return redirect()->back()->with('exists', 'You have already submitted your request. It is in progress.');
        }

        return redirect()->back()->with('success', 'Application submitted successfully.');
    }
}
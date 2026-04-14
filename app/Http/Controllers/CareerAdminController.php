<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Applied;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class CareerAdminController extends Controller
{
    public function index()
    {
        $applications = Applied::orderBy('created_at', 'desc')->get();
        // 'carrers' (galat) ko 'careers' (sahi) karein
        return view('admin.careers.applied_candidates', compact('applications'));
    }

    public function destroy($id)
    {
        $data = Applied::findOrFail($id);

        // CV file delete karein folder se
        if ($data->file) {
            $filePath = public_path('assets/' . $data->file);
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
        }

        $data->delete();
        return back()->with('success', 'Application deleted successfully!');
    }
}

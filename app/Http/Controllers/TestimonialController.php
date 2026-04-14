<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class TestimonialController extends Controller
{
    /**
     * Display the testimonials.
     */
    public function index()
    {
        // Optimization: Use a smaller select to save memory and only get approved ones
        $testimonials = Testimonial::where('status', 1)
            ->select('id', 'name', 'designation', 'company', 'content', 'rating', 'avatar')
            ->latest()
            ->take(10)
            ->get();

        return view('corporate-training', compact('testimonials'));
    }

    /**
     * Store a new testimonial.
     */
    public function store(Request $request)
    {
        // 1. Precise Validation
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'designation' => 'nullable|string|max:100',
            'company'     => 'nullable|string|max:100',
            'content'     => 'required|string|min:10|max:1000',
            'rating'      => 'required|integer|min:1|max:5',
            'avatar'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048' // Increased to 2MB, added webp
        ]);

        // 2. Optimized Image Handling
        if ($request->hasFile('avatar')) {
            $image = $request->file('avatar');
            // Use hashName for a unique, secure filename
            $imageName = time() . '_' . $image->hashName();

            // Ensure directory exists
            $path = public_path('img/learners');
            if (!File::isDirectory($path)) {
                File::makeDirectory($path, 0777, true, true);
            }

            $image->move($path, $imageName);
            $validated['avatar'] = $imageName;
        }

        // 3. Set Default Status
        // Professional tip: Default to 0 (pending) so you can moderate reviews before they go live
        $validated['status'] = 0;

        // 4. Secure Creation (Using only validated data)
        Testimonial::create($validated);

        return back()->with('success', 'Thank you! Your review has been submitted and is awaiting moderation.');
    }

    public function admin_index()
    {
        // Fetch all testimonials for admin (Pending and Approved)
        $testimonials = Testimonial::latest()->get();
        return view('admin.testimonial.index', compact('testimonials'));
    }

    public function toggle_status($id)
    {
        $testimonial = Testimonial::findOrFail($id);

        // Toggle status (0 to 1 or 1 to 0)
        $testimonial->status = $testimonial->status == 1 ? 0 : 1;
        $testimonial->save();

        $msg = $testimonial->status == 1 ? 'Approved' : 'Moved to Pending';
        return back()->with('success', "Testimonial successfully $msg");
    }

    public function destroy($id)
    {
        $testimonial = Testimonial::findOrFail($id);

        // Delete the image file if it exists
        if ($testimonial->avatar && $testimonial->avatar != 'default.png') {
            $path = public_path('img/learners/' . $testimonial->avatar);
            if (File::exists($path)) {
                File::delete($path);
            }
        }

        $testimonial->delete();
        return back()->with('success', 'Testimonial deleted successfully');
    }
}

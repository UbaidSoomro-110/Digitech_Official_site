<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $gallerys = Gallery::paginate(10);
        return view('admin.gallery.index', compact('gallerys'));
    }

    public function GalleryImage()
    {
        return view('admin.gallery.create');
    }

    public function GalleryImageStore(Request $request)
    {

        $request->validate([
            'title' => 'required',
            'thumbnail' => 'required|image|mimes:png,jpg',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'videos.*' => 'file|mimes:mp4,avi,mov,wmv|max:50000',
        ]);


        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail');
            $thumbnailName = time() . '-' . $thumbnail->getClientOriginalName();
            $thumbnail->move(public_path('images'), $thumbnailName);
        } else {
            return redirect()->back()->withInput()->withErrors(['thumbnail' => 'Thumbnail image is required']);
        }


        $imagesPaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imageName = time() . '-' . $image->getClientOriginalName();
                $image->move(public_path('images'), $imageName);
                $imagesPaths[] = 'images/' . $imageName;
            }
        }


        $videosPaths = [];
        if ($request->hasFile('videos')) {
            foreach ($request->file('videos') as $video) {
                $videoName = time() . '-' . $video->getClientOriginalName();
                $video->move(public_path('videos'), $videoName);
                $videosPaths[] = 'videos/' . $videoName;
            }
        }


        $gallery = new Gallery();
        $gallery->title = $request->title;
        $gallery->thumbnail = 'images/' . $thumbnailName;
        $gallery->images = json_encode($imagesPaths);
        $gallery->videos = json_encode($videosPaths);
        $gallery->save();

        return redirect()->route('admin.dashboard')->with('success', 'Gallery uploaded successfully');
    }


    public function show($id)
    {
        $gallery = Gallery::findOrFail($id);
        $images = json_decode($gallery->images);
        $videos = json_decode($gallery->videos);

        return view('galleryshow', compact('gallery', 'images', 'videos'));
    }


    public function edit($id)
    {
        $gallery = Gallery::findOrFail($id);
        $images = json_decode($gallery->images);
        return view('admin.gallery.edit', compact('gallery', 'images'));
    }
    public function update(Request $request, $id)
    {

        $request->validate([
            'title' => 'required',
            'thumbnail' => 'image|mimes:png,jpg|max:2048',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);


        $gallery = Gallery::findOrFail($id);


        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail');
            $thumbnailName = time() . '-' . $thumbnail->getClientOriginalName();
            $thumbnail->move(public_path('images'), $thumbnailName);
            $gallery->thumbnail = 'images/' . $thumbnailName;
        }


        if ($request->hasFile('images')) {
            $imagesPaths = json_decode($gallery->images, true) ?: [];

            foreach ($request->file('images') as $image) {
                $imageName = time() . '-' . $image->getClientOriginalName();
                $image->move(public_path('images'), $imageName);
                $imagesPaths[] = 'images/' . $imageName;
            }

            $gallery->images = json_encode($imagesPaths);
        }


        $gallery->title = $request->title;
        $gallery->save();


        return redirect()->route('admin.gallery-index')->with('success', 'Gallery updated successfully');
    }



    public function destroy($id)
    {
        $gallery = Gallery::findOrFail($id);
        $images = json_decode($gallery->images, true);

        foreach ($images as $image) {
            $imagePath = public_path($image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $gallery->delete();

        return redirect()->route('admin.gallery-index')->with('success', 'Images deleted successfully');
    }

    public function deletePhotos(Request $request, $id)
    {
        $photoIds = $request->input('id', []);

        if (empty($photoIds)) {
            return redirect()->back()->with('error', 'No photos selected for deletion.');
        }

        $gallery = Gallery::findOrFail($id);
        $images = json_decode($gallery->images, true);

        foreach ($photoIds as $photoId) {
            foreach ($images as $key => $image) {
                if ($key == $photoId) {
                    Storage::delete($image);
                    unset($images[$key]);
                    break;
                }
            }
        }

        $gallery->images = json_encode(array_values($images));
        $gallery->save();

        return redirect()->back()->with('success', 'Selected photos deleted successfully.');
    }



}

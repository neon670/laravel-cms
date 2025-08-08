<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Image;
use Illuminate\Support\Facades\Storage;

class ImageController extends Controller
{
    // Display a listing of images
    public function index()
    {
        $images = Image::all();
        return view('images.index', compact('images'));
    }

    // Show the form for uploading a new image
    public function create()
    {
        return view('images.create');
    }

    // Store a newly uploaded image
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imagePath = $request->file('image')->store('images', 'public');

        Image::create(['path' => $imagePath]);

        return redirect()->route('images.index')->with('success', 'Image uploaded successfully.');
    }

    // Display a specific image
    public function show(Image $image)
    {
        return view('images.show', compact('image'));
    }

    // Show the form for editing an image
    public function edit(Image $image)
    {
        return view('images.edit', compact('image'));
    }

    // Update the specified image
    public function update(Request $request, Image $image)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            Storage::disk('public')->delete($image->path);

            $imagePath = $request->file('image')->store('images', 'public');
            $image->update(['path' => $imagePath]);
        }

        return redirect()->route('images.index')->with('success', 'Image updated successfully.');
    }

    // Remove the specified image from storage
    public function destroy(Image $image)
    {
        Storage::disk('public')->delete($image->path);
        $image->delete();

        return redirect()->route('images.index')->with('success', 'Image deleted successfully.');
    }
}

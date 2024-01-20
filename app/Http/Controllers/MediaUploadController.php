<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ImageOptimizer;
use App\Models\MediaAsset;
use Illuminate\Support\Facades\Log;

class MediaUploadController extends Controller
{
    public function create()
    {
        return view('media.create');
    }

    public function store(Request $request, ImageOptimizer $optimizer)
    {
        // Strictly validate Mime Types to prevent .php or malicious execution
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,webp|max:10240', // up to 10MB
        ]);

        try {
            $file = $request->file('photo');
            
            // Process, convert to WebP, generate Alt Text, and push to S3
            $result = $optimizer->processAndUpload($file);

            // Save metadata to database
            $media = MediaAsset::create([
                'path' => $result['path'],
                'disk' => $result['disk'],
                'alt_text' => $result['alt_text'],
            ]);

            return back()->with('success', "Image optimized and uploaded! Alt Text: '{$media->alt_text}'");

        } catch (\Exception $e) {
            Log::error('Media Upload failed: ' . $e->getMessage());
            return back()->withError('Failed to process image: ' . $e->getMessage());
        }
    }
}

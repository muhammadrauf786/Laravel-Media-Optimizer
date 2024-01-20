<?php

namespace App\Services;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use OpenAI;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ImageOptimizer
{
    protected $client;
    protected $imageManager;

    public function __construct()
    {
        $this->client = OpenAI::client(env('OPENAI_API_KEY', 'mock'));
        $this->imageManager = new ImageManager(new Driver());
    }

    public function processAndUpload($uploadedFile)
    {
        // 1. Process Image with Intervention
        $image = $this->imageManager->read($uploadedFile->getRealPath());
        
        // Resize if larger than 1920px wide
        if ($image->width() > 1920) {
            $image->scaleDown(1920, 1080);
        }
        
        // Encode to WebP
        $encodedImage = $image->toWebp(80);
        
        // 2. Generate Alt Text via Vision
        $base64Preview = base64_encode((string)$image->scaleDown(300, 300)->toJpeg(50));
        $altText = $this->generateAltText($base64Preview);

        // 3. SEO Friendly Filename
        $filename = Str::slug(substr($altText, 0, 30)) . '_' . time() . '.webp';

        // 4. Upload to S3
        $disk = env('APP_ENV') === 'local' ? 'local' : 's3';
        Storage::disk($disk)->put('optimized/' . $filename, (string)$encodedImage);

        return [
            'path' => 'optimized/' . $filename,
            'alt_text' => $altText,
            'disk' => $disk,
        ];
    }

    protected function generateAltText(string $base64Image): string
    {
        if (env('OPENAI_API_KEY', 'mock') === 'mock') {
            return "A mock generated alt text describing the uploaded image.";
        }

        try {
            $result = $this->client->chat()->create([
                'model' => 'gpt-4-vision-preview',
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => [
                            ['type' => 'text', 'text' => "Write a concise, 5 to 10 word SEO-friendly alt text describing this image. Do not use quotes."],
                            ['type' => 'image_url', 'image_url' => ['url' => "data:image/jpeg;base64,{$base64Image}", 'detail' => 'low']]
                        ]
                    ]
                ],
                'max_tokens' => 50,
            ]);

            return trim($result->choices[0]->message->content);
        } catch (\Exception $e) {
            return "Uploaded image"; // Fallback
        }
    }
}

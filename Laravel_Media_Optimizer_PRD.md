# Product Requirements Document (PRD)

**Project Title:** Laravel Media Optimizer
**Category:** PHP/Laravel - AI SaaS
**Target Audience:** Content Managers, Photographers.

## 1. Executive Summary & Objective
Uploading heavy, unoptimized images ruins SEO. The "Laravel Media Optimizer" acts as a drop-in replacement for standard image uploads. When a user uploads a photo, it compresses the image, converts it to WebP format, and uses a Vision API to automatically generate alt-text and SEO-friendly filenames before saving it to S3.

## 2. Core Features & Capabilities
- **Image Processing:** Uses the `intervention/image` package to resize (max width 1920px) and encode the image to WebP format.
- **Vision Metadata:** Sends a low-res preview to the Vision API to generate an accurate `alt` tag for accessibility.
- **S3 Integration:** Uses Laravel's built-in `Storage` facade to push the optimized asset to an AWS S3 bucket.

## 3. Technical Specifications & Architecture
- **Language/Framework:** PHP 8.2+, Laravel 10/11.
- **Paradigm:** Media Processing Pipeline.
- **Dependencies:** `intervention/image`, `league/flysystem-aws-s3-v3`, `openai-php/client`.

### 3.1 Required Directory Structure
```text
Laravel_Media_Optimizer/
├── Laravel_Media_Optimizer_PRD.md
├── README.md
├── composer.json
├── .gitignore
├── LICENSE
├── app/
│   ├── Http/Controllers/MediaUploadController.php
│   ├── Services/ImageOptimizer.php
│   └── Models/MediaAsset.php
├── public/
│   └── index.php
└── routes/
    └── web.php
```

## 4. Organic Git & Anti-Bot Strategy
- **README Style:** "Web Performance" style.
- **Commit Strategy (Backdating Script):**
  - **Commit 1:** Message: `Setup Laravel Media Optimizer pipeline`.
  - **Commit 2:** Message: `Integrate Intervention Image for WebP conversion and resizing`.
  - **Commit 3:** Message: `Add Vision API alt-text generation and S3 storage integration`.

## 5. Security & Edge Cases
- **Malicious Uploads:** Attackers often rename `.php` scripts to `.png` to execute code on the server. The controller MUST validate the actual MIME type of the file (`mimes:jpg,png,webp`) and NEVER execute uploaded files directly. Intervention Image inherently strips malicious EXIF data during the rewrite process.

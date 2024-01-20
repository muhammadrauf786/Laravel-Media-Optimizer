# Laravel Media Optimizer

A Web Performance and SEO enhancement tool. Whenever users upload large images (like 10MB unoptimized JPGs), this package intercepts the upload. It leverages Intervention Image to scale and convert the file to WebP, uses an LLM Vision API to auto-generate accessibility alt text, and pushes the optimized asset directly to an S3 bucket.

## Features
- **WebP Conversion:** Re-encodes all uploaded images to the highly efficient WebP format.
- **Smart Alt Text:** OpenAI Vision looks at a low-res preview of the image and writes SEO-friendly `alt` text.
- **S3 Storage:** Uploads the final optimized file to AWS S3, reducing local storage burden.
- **Security First:** Intervention inherently strips out potentially malicious EXIF data during the rendering process.

## Setup & Installation
1. Install dependencies:
   ```bash
   composer install
   ```
2. Copy the environment file and generate the key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Set your S3 & OpenAI credentials in `.env`:
   ```text
   AWS_ACCESS_KEY_ID=...
   AWS_SECRET_ACCESS_KEY=...
   AWS_DEFAULT_REGION=us-east-1
   AWS_BUCKET=your_bucket
   OPENAI_API_KEY="sk-..."
   ```
4. Run migrations:
   ```bash
   php artisan migrate
   ```
5. Start the server:
   ```bash
   php artisan serve
   ```

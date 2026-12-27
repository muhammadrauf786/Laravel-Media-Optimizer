# Laravel Media Optimizer: WebP Pipeline Sketch

A Laravel sketch that validates an uploaded image, scales wide images down, encodes WebP, asks a vision model for alt text, and stores the result.

Write-up with honest limits: https://muhammadrauf.com/laravel-media-optimizer-webp-image-compression/

## Honest scope first

This is a controller, an optimizer service, and a three field model, not a media library. Do not expose it to public uploads until identity, variants, metadata review, and storage lifecycle below are built.

- Both routes are public: no authentication, authorisation, rate limit, quota, moderation, malware scan, or ownership field. Anyone can repeatedly upload up to 10MB and trigger decoding, a paid vision call, and permanent storage.
- Validation checks mime type and bytes, not pixels. A small compressed file can decode to enormous dimensions, and decoding, encoding, vision, and storage all run synchronously inside one web request with no queue.
- One output size serves every layout: only images wider than 1920px are scaled, inside a 1920 by 1080 box, so a 1000 by 8000 portrait passes untouched. There are no responsive variants, srcset guidance, recorded dimensions, fallback format, AVIF path, or original versus output byte comparison, so an already efficient image can grow.
- Quality 80 and the GD driver are hardcoded for every image type. The composer file does not declare the GD extension or WebP support. Animated images, HEIC, TIFF, and AVIF uploads are rejected.
- Alt text is treated as an SEO slot, not accessibility: five to ten words from a 300px low detail preview, with no page context, decorative empty alt option, language or length validation, human approval state, or regeneration path.
- Mock mode publishes placeholder metadata: when the key variable is absent, a fixed mock sentence is saved as alt text and used in the filename. An empty key falls into a generic uploaded image fallback, also saved. Neither is marked as a draft.
- The filename is a slug of the first thirty alt characters plus the current second, so same second uploads collide and overwrite, non Latin text can slug to almost nothing, and names are predictable. No unguessable identifier or hash deduplication.
- A preview of every upload is sent to an external vision provider with no consent note, disclosure, retention setting, or local only option. Re-encoding likely strips EXIF including GPS, but orientation is never applied first, so rotated phone photos can come out sideways.
- Disk selection reads the environment name directly: local means local disk, everything else means S3, bypassing config caching. The storage write return value is ignored, so a failed write can still create a database row, and a failed insert after a successful write leaves an orphaned object with no cleanup.
- The media record stores only path, disk, and alt text: no owner, original name, mime, dimensions, sizes, hash, visibility, variants, status, or deletion state. Raw exception messages are returned to the visitor.
- The shell is missing: no artisan, bootstrap, configuration, environment example, base controller, upload view, migration, factory, lockfile, or tests. Setup instructions reference files that do not exist. The old README contained a key shaped value in its setup example; it is removed here, and if it was ever real it must be revoked and rotated.

## What is in the code

- Upload controller with image mime and 10MB validation.
- Optimizer service using Intervention Image with the GD driver, WebP encoding, vision alt text, slug filename, and disk storage.
- Media asset model with path, disk, and alt text fillable.
- Requirements document, routes, and a front controller that requires a missing bootstrap.

## Installation

The committed code cannot assemble until the missing Laravel shell, view, migration, and configuration are added, or the classes are copied into an existing Laravel application. The intended local flow is:

```bash
git clone https://github.com/muhammadrauf786/Laravel-Media-Optimizer.git
cd Laravel-Media-Optimizer
composer install
```

Keep it local with fixture images until uploads require identity and mock alt text cannot reach publication.

## Configuration

Environment variable names referenced by the code and setup text:

- `OPENAI_API_KEY`
- `APP_ENV`
- `AWS_ACCESS_KEY_ID`
- `AWS_SECRET_ACCESS_KEY`
- `AWS_DEFAULT_REGION`
- `AWS_BUCKET`

No environment example or boot time validation is committed. Mock mode is selected only when the key variable is absent, and mock alt text is saved as real metadata, which must be fixed before any real use. Use placeholders only in documentation, never a real key.

## Testing

No test suite is committed. Before real use, add tests covering anonymous upload rejection, pixel ceilings, portrait dimensions, orientation, mock and empty key behaviour, filename collisions, storage write failure, database failure cleanup, duplicate hashes, decorative alt, and exception message leakage.

Dependencies, Laravel, image decoding, vision model, and object storage were not run in the 27 December 2026 check. This README is based on a static trace of the committed source.

## Build order

1. Ship the shell and schema: artisan, bootstrap, configuration, environment example, base controller, view, migration with owner, dimensions, sizes, hash, visibility, status, and variants, lockfile, tests.
2. Require authentication and authorisation, add rate limits, quotas, pixel ceilings, and queued processing.
3. Apply orientation, then strip metadata for public files, generate responsive variants, compare output bytes, and record dimensions for layout stability.
4. Treat generated alt text as an editor draft with context, empty alt support, validation, and approval before publication.
5. Use unguessable object names, verify writes, transact records, clean orphans, deduplicate by hash, and delete objects and rows together.
6. Decide the privacy boundary for vision previews, then measure bytes saved and page performance.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md). Fixture images only in issues and tests, never real customer photographs or keys.

## License

MIT, see [LICENSE](LICENSE).

# Security Policy

Supported version: v0.1.0, the initial public release.

Upload routes are public with no authentication, rate limit, quota, moderation, or ownership, so anonymous visitors can spend storage and vision budget. Validation limits bytes and mime type, not decoded pixels, and processing is synchronous. Mock alt text is saved as real metadata, filenames are predictable and can collide within one second, image previews are sent to an external vision provider without a stated privacy boundary, storage write results are ignored, and raw exception messages are returned to visitors. The old README contained a key shaped value; if it was ever real, revoke and rotate it. Report security concerns privately through https://muhammadrauf.com/ai-solutions/ with fixture based reproduction details only.

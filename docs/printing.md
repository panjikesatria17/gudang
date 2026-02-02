# Thermal Printing & ESC/POS

This project supports thermal printing via two mechanisms:

1. `mike42/escpos-php` (recommended) — provides robust ESC/POS support and network connectors.
2. Raw TCP socket writing — minimal fallback implementation for devices that accept plaintext.

Configuration:

- Create a printer in the UI (or DB) with `host` and `port` set and `is_default` checked.
- Ensure `PRINTER` host/port are accessible from the app container.

Testing:

- Use the artisan command `php artisan printer:test {printer_id} [--invoice=ID]` to send a simple test payload.
- In development the `FakePrinterService` writes payloads to `storage/app/printer-outputs/`.

Production:

- Install `mike42/escpos-php` via composer for the best experience: `composer require mike42/escpos-php`.
- If you need USB printing from a web server host, consider using an agent (eg. QZ Tray) or a small local service that receives print requests and talks to the USB printer.
- Configure Supervisor/Horizon as documented in `docs/queue.md`.

CI / Integration tests:

- Our CI includes a Playwright job for E2E visual tests. The ESC/POS integration tests are optional and may be run on a CI runner with `mike42/escpos-php` installed.
- To enable ESC/POS integration tests on CI, add `composer require mike42/escpos-php` to your CI steps before running the tests (or add it into `composer.json` in a feature branch).

How to run the ESC/POS integration test locally:

1. Install the dependency: `composer require mike42/escpos-php`
2. Start a test printer reachable from your machine (network printer) and set env vars:
    - `PRINTER_TEST_HOST=192.168.1.123`
    - `PRINTER_TEST_PORT=9100` (if different)
3. Run the specific test (skips automatically if env var or library not present):

    `PRINTER_TEST_HOST=192.168.1.123 PRINTER_TEST_PORT=9100 php artisan test --filter=EscposIntegrationTest`

Notes:

- The integration test attempts a real network connection; run it only when you have a dedicated test printer or an emulator available.
- If you prefer, run the test in a temporary network environment (staging) rather than your CI unless you can provide a stable test device.

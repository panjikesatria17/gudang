# UI Polishing & Visual QA

What was added:

- Design tokens (Tailwind `primary` color) and `resources/css/app.css` tokens.
- Atomic Blade components: `x-button`, `x-card`, `x-badge`, `x-table`, `x-modal`, `x-toast`.
- Dashboard overview page and improved Orders table layout.
- Small Alpine-based toast helper: `window.showToast()`.

Suggested next steps for ThemeForest-grade polish:

1. Add a design kit (Figma/Sketch) to iterate on branding and visuals.
2. Expand component variants (primary/secondary, disabled states, sizes).
3. Add Playwright visual snapshot testing and CI job to capture regressions.

Playwright quickstart:

- `npm i -D playwright @playwright/test`
- Run `npx playwright install` to install browsers.
- Run `npm run e2e` to run the E2E tests located in `tests/e2e`.

Accessibility & perf:

- Run Lighthouse and axe-core checks in CI to enforce basic accessibility.

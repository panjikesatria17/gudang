import { test, expect } from "@playwright/test";

test("orders page has create button", async ({ page }) => {
    await page.goto("/orders");
    await expect(page.getByText("Buat Order")).toBeVisible();
});

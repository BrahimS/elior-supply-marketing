import { test, expect, type Page } from "@playwright/test";

const user = process.env.DOTALIX_ADMIN_USER;
const password = process.env.DOTALIX_ADMIN_PASSWORD;

async function openHomeScreen(page: Page, section: string) {
  await page.goto("wp-admin/admin.php?page=dotalix-home");
  await page.locator(`#dx-${section} > summary`).click();
}

async function save(page: Page) {
  await page.getByRole("button", { name: "Enregistrer le contenu" }).click();
  await expect(page.locator(".notice-success").first()).toContainText("Contenu enregistré");
}

test.describe("Accueil admin screen", () => {
  test.skip(!user || !password, "Set DOTALIX_ADMIN_USER and DOTALIX_ADMIN_PASSWORD to run the admin flow.");

  test("a structured field edited in the admin is shown on the front page", async ({ page, isMobile }) => {
    test.skip(isMobile, "Shared site content: the admin flow runs once, on desktop.");

    await page.goto("wp-login.php");
    await page.fill("#user_login", user!);
    await page.fill("#user_pass", password!);
    await page.click("#wp-submit");
    await page.waitForURL(/wp-admin/);

    await openHomeScreen(page, "cta");
    const field = page.locator("#dx-cta-title");
    const original = await field.inputValue();
    const edited = `Titre CTA modifié ${Date.now()}`;

    try {
      await field.fill(edited);
      await save(page);

      await page.goto("./");
      await expect(page.getByRole("heading", { level: 2, name: edited })).toHaveCount(1);
    } finally {
      await openHomeScreen(page, "cta");
      await page.locator("#dx-cta-title").fill(original);
      await save(page);
    }

    await page.goto("./");
    await expect(page.getByRole("heading", { level: 2, name: original })).toHaveCount(1);
  });
});

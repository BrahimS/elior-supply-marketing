import { test, expect, type Page } from "@playwright/test";

function trackConsoleErrors(page: Page): string[] {
  const errors: string[] = [];
  page.on("console", (msg) => {
    if (msg.type() === "error") errors.push(msg.text());
  });
  page.on("pageerror", (err) => errors.push(err.message));
  return errors;
}

test.describe("Front page", () => {
  test("renders every section without console errors", async ({ page }) => {
    const errors = trackConsoleErrors(page);
    await page.goto("./");

    await expect(page).toHaveTitle("Dotalix — Gestion des commandes de dotation hospitalière");
    await expect(page.locator("h1")).toHaveCount(1);
    for (const id of ["top", "solution", "fonctionnalites", "demonstration", "fonctionnement", "securite", "faq", "demo"]) {
      await expect(page.locator(`#${id}`)).toHaveCount(1);
    }
    await expect(page.locator('script[type="application/ld+json"]')).toHaveCount(2);
    await page.waitForLoadState("networkidle");
    expect(errors).toEqual([]);
  });

  test("testimonials section and navigation links are hidden", async ({ page }) => {
    await page.goto("./");
    await expect(page.locator("#temoignages")).toHaveCount(0);
    await expect(page.locator(".site-nav__list a", { hasText: "Témoignages" })).toHaveCount(0);
    await expect(page.locator("footer a", { hasText: "Témoignages" })).toHaveCount(0);
  });

  test("navigation anchors scroll to their section", async ({ page, isMobile }) => {
    await page.goto("./");
    if (isMobile) await page.locator(".nav-toggle").click();
    await page.locator(".site-nav__list a", { hasText: "FAQ" }).first().click();
    await expect(page).toHaveURL(/#faq$/);
    await expect(page.locator("#faq")).toBeInViewport();
  });

  test("mobile menu toggles aria-expanded and stays right-aligned", async ({ page, isMobile }) => {
    test.skip(!isMobile, "mobile only");
    await page.goto("./");
    const toggle = page.locator(".nav-toggle");
    await expect(toggle).toHaveAttribute("aria-expanded", "false");

    const alignment = await page.evaluate(() => {
      const toggleRect = document.querySelector(".nav-toggle")!.getBoundingClientRect();
      const headerRect = document.querySelector(".site-header__inner")!.getBoundingClientRect();
      return { toggleRight: toggleRect.right, headerRight: headerRect.right };
    });
    expect(Math.abs(alignment.headerRight - alignment.toggleRight)).toBeLessThanOrEqual(1);

    await toggle.click();
    await expect(toggle).toHaveAttribute("aria-expanded", "true");
    await page.keyboard.press("Escape");
    await expect(toggle).toHaveAttribute("aria-expanded", "false");
  });

  test("FAQ items open and show their answer", async ({ page }) => {
    await page.goto("./");
    const items = page.locator(".faq__item");
    await expect(items).toHaveCount(11);
    await items.first().locator("summary").click();
    await expect(items.first()).toHaveAttribute("open", "");
    await expect(items.first().locator(".faq__answer")).toBeVisible();
  });

  test("hero role switcher swaps responsive screenshots", async ({ page }) => {
    await page.goto("./");
    const img = page.locator("#hero-browser-img");

    await expect
      .poll(async () => img.evaluate((el) => (el as HTMLImageElement).currentSrc))
      .toMatch(/full-nurse-dashboard(?:-\d+x\d+)?\.webp/);

    await page.getByRole("button", { name: /Responsables Cuisine/ }).click();
    await expect
      .poll(async () => img.evaluate((el) => (el as HTMLImageElement).currentSrc))
      .toMatch(/feature-kitchen(?:-\d+x\d+)?\.webp/);

    await page.getByRole("button", { name: /Administration & Audit/ }).click();
    await expect
      .poll(async () => img.evaluate((el) => (el as HTMLImageElement).currentSrc))
      .toMatch(/feature-admin(?:-\d+x\d+)?\.webp/);
  });

  test("mobile hero hides decorative widgets and keeps the switcher close", async ({ page, isMobile }) => {
    test.skip(!isMobile, "mobile only");
    await page.goto("./");

    const layout = await page.evaluate(() => {
      const rect = (selector: string) => {
        const el = document.querySelector(selector);
        if (!el) throw new Error(`Missing element: ${selector}`);
        return el.getBoundingClientRect();
      };
      const frame = rect(".browser-frame--hero");
      const ribbon = rect(".role-ribbon");
      const widgetsVisible = [...document.querySelectorAll(".floating-widget")].some((el) => {
        const style = window.getComputedStyle(el);
        return style.display !== "none" && style.visibility !== "hidden" && el.getClientRects().length > 0;
      });
      return {
        viewportWidth: document.documentElement.clientWidth,
        scrollWidth: document.documentElement.scrollWidth,
        frameWidth: frame.width,
        gapAfterFrame: ribbon.top - frame.bottom,
        widgetsVisible,
      };
    });

    expect(layout.scrollWidth).toBeLessThanOrEqual(layout.viewportWidth);
    expect(layout.frameWidth).toBeLessThanOrEqual(layout.viewportWidth);
    expect(layout.widgetsVisible).toBe(false);
    expect(layout.gapAfterFrame).toBeLessThan(48);
  });

  test("demo video is lazy with French subtitles", async ({ page }) => {
    await page.goto("./");
    const video = page.locator("#demonstration video");
    await expect(video).toHaveAttribute("preload", "none");
    await expect(video).toHaveAttribute("poster", /video-poster/);
    await expect(video.locator('track[srclang="fr"]')).toHaveCount(1);
  });
});

test.describe("Demo form", () => {
  test("flags required fields on empty submit", async ({ page }) => {
    await page.goto("./#demo");
    await page.locator("#demo-form button[type=submit]").click();
    await expect(page.locator('#demo-form [name="name"]')).toHaveAttribute("aria-invalid", "true");
    await expect(page.locator('#demo-form [name="email"]')).toHaveAttribute("aria-invalid", "true");
  });

  test("submits a valid request to the REST endpoint", async ({ page }) => {
    await page.goto("./#demo");
    const form = page.locator("#demo-form");
    await form.locator('[name="name"]').fill("Test E2E");
    await form.locator('[name="email"]').fill("e2e@example.com");
    await form.locator('[name="organization"]').fill("CHU Playwright");
    const role = form.locator('[name="role"]');
    if ((await role.evaluate((el) => el.tagName)) === "SELECT") {
      await role.selectOption({ index: 1 });
    } else {
      await role.fill("Cadre de santé");
    }
    const [response] = await Promise.all([
      page.waitForResponse((r) => decodeURIComponent(r.url()).includes("dotalix/v1/demo-request")),
      form.locator("button[type=submit]").click(),
    ]);
    expect(response.status()).toBe(200);
    expect(await response.json()).toEqual({ ok: true });
    await expect(page.locator("#demo-form-status")).not.toBeEmpty();
  });

  test("rejects requests without a valid nonce", async ({ request }) => {
    const res = await request.post("index.php?rest_route=/dotalix/v1/demo-request", {
      data: { name: "x", email: "x@example.com", organization: "x", role: "x" },
    });
    expect(res.status()).toBe(403);
  });
});

test.describe("Security hardening", () => {
  test("sends security headers and hides user enumeration/XML-RPC endpoints", async ({ request }) => {
    const home = await request.get("./");
    const headers = home.headers();
    expect(headers["x-content-type-options"]).toBe("nosniff");
    expect(headers["x-frame-options"]).toBe("SAMEORIGIN");
    expect(headers["referrer-policy"]).toBe("strict-origin-when-cross-origin");
    expect(headers["content-security-policy"]).toContain("object-src 'none'");
    expect(headers["content-security-policy"]).toContain("frame-ancestors 'self'");
    expect(headers["x-pingback"]).toBeUndefined();
    expect(headers["x-powered-by"]).toBeUndefined();

    const users = await request.get("./wp-json/wp/v2/users");
    expect(users.status()).toBe(404);

    const userSitemap = await request.get("./wp-sitemap-users-1.xml");
    expect(userSitemap.status()).toBe(404);

    const xmlrpc = await request.post("./xmlrpc.php", {
      data: '<?xml version="1.0"?><methodCall><methodName>system.listMethods</methodName><params></params></methodCall>',
      headers: { "Content-Type": "text/xml" },
    });
    expect(xmlrpc.status()).toBe(403);
  });
});

test.describe("Legal pages", () => {
  for (const [slug, title] of [
    ["mentions-legales", "Mentions légales"],
    ["politique-de-confidentialite", "Politique de confidentialité"],
  ]) {
    test(`${slug} is reachable from the footer and not indexed`, async ({ page }) => {
      await page.goto("./");
      await page.locator(`footer a[href*="${slug}"]`).first().click();
      await expect(page.locator("h1")).toHaveText(title);
      await expect(page.locator('meta[name="robots"]')).toHaveAttribute("content", /noindex/);
    });
  }
});

import { test, expect } from '@playwright/test';

for (const legalPage of [
	{ path: '/terms-and-conditions/', title: 'Terms and Conditions' },
	{ path: '/privacy-policy/', title: 'Privacy Policy' },
]) {
	test(`${legalPage.title} renders as a styled page`, async ({ page }) => {
		const response = await page.goto(legalPage.path, { waitUntil: 'networkidle' });

		expect(response).not.toBeNull();
		expect(response.ok()).toBeTruthy();
		await expect(page.locator('main article')).toBeVisible();
		await expect(page.locator('main h1')).toHaveText(legalPage.title);
		await expect(page.locator('.legal-content h2').first()).toBeVisible();
		await expect(page.locator('footer[aria-labelledby="footer-title"]')).toBeVisible();
		expect(await page.evaluate(() => document.documentElement.scrollWidth > window.innerWidth)).toBeFalsy();
	});
}

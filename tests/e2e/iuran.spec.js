import { test, expect } from '@playwright/test';

test.describe('Pencatatan Iuran E2E Test', () => {
    test('User dapat mencatat iuran baru dan melihat notifikasi sukses', async ({ page }) => {
        // Go to the home page where the dashboard resides
        await page.goto('http://127.0.0.1:8000/');

        // Wait for citizen options to load
        await page.waitForSelector('#warga_id');
        await page.waitForFunction(() => document.querySelectorAll('#warga_id option').length > 1);

        // Fill form: Select citizen (John Doe, id=1)
        await page.selectOption('#warga_id', '1');

        // Fill form: Input month (2024-04)
        await page.fill('#bulan', '2024-04');

        // Fill form: Input amount (50000)
        await page.fill('#jumlah_iuran', '50000');

        // Fill form: Select status (pending)
        await page.selectOption('#status', 'pending');

        // Click the submit button
        await page.click('#btn-submit');

        // Verify toast notification is displayed with correct message
        const toast = page.locator('#toast-success');
        await expect(toast).toBeVisible();
        await expect(page.locator('#toast-message')).toHaveText('Data iuran berhasil ditambahkan');

        // Verify the new entry is added to the table
        const firstRowName = page.locator('#iuran-table-body tr').first().locator('td').first();
        await expect(firstRowName).toBeVisible();
    });
});

# Real-time Table & Dashboard Updates via AJAX HTML Polling

## Goal Description
The user wants multiple pages (dashboards and various tables) across both the Admin and Sales portals to update in "real-time" without requiring a manual page refresh. This ensures sales reps and admins always see the latest orders and stock levels without losing their place on the page or interrupting their workflow.

## Proposed Changes

We will implement a generic background HTML poller (PJAX pattern). Every 10 seconds, JS will fetch the current URL (`window.location.href`) in the background, parse the returned HTML, and swap out the inner contents of specifically marked ID elements. This requires **zero backend changes** to controllers, as we reuse the existing Blade rendering logic.

### 1. Global Auto-Refresh JavaScript File
#### [NEW] `public/js/auto-refresh.js`
- Create a reusable script `initAutoRefresh(selectors, interval = 10000)`.
- It will `fetch()` the current URL, use `DOMParser`, and seamlessly update the DOM elements matching the `selectors` array.
- This prevents page flickering and preserves the user's focus on search bars or open modals.

### 2. Admin & Sales Layout Injections
#### [MODIFY] `resources/views/layouts/admin.blade.php`
- Inject `<script src="{{ asset('js/auto-refresh.js') }}"></script>`.

#### [MODIFY] `resources/views/layouts/sales.blade.php`
- Inject `<script src="{{ asset('js/auto-refresh.js') }}"></script>`.

### 3. Page Modifications

For each page requested, we will assign an ID to the target `<tbody>` or grid container, and append a small `<script>` tag invoking `initAutoRefresh(['#target-id'])`.

#### [MODIFY] `resources/views/admin/dashboard.blade.php`
- Add IDs to the 3 main stats (Total Sales, Total Income, Orders Paid) - e.g., `id="stat-total-sales"`. Website visitors already has an auto-update JS block we can leave alone.
- Call `initAutoRefresh(['#stat-total-sales', '#stat-total-income', '#stat-orders-paid'])`.

#### [MODIFY] `resources/views/sales/dashboard.blade.php`
- Add IDs to the top stats.
- Call `initAutoRefresh(['#stat-sales-commission', '#stat-orders-target', etc...])`.

#### [MODIFY] `resources/views/admin/orders/index.blade.php` (Order List)
- Add `id="auto-update-tbody"` to the table `<tbody>`.
- Call `initAutoRefresh(['#auto-update-tbody'])`.

#### [MODIFY] `resources/views/admin/orders/payments.blade.php` (Order Payment)
- Add `id="auto-update-tbody"` to table `<tbody>`.
- Call `initAutoRefresh(['#auto-update-tbody'])`.

#### [MODIFY] `resources/views/admin/users/index.blade.php` (All Users)
- Add `id="auto-update-tbody"`.
- Call `initAutoRefresh(['#auto-update-tbody'])`.

#### [MODIFY] `resources/views/admin/users/requests.blade.php` (New Requests)
- Add `id="auto-update-tbody"`.
- Call `initAutoRefresh(['#auto-update-tbody'])`.

#### [MODIFY] `resources/views/admin/settings/activity.blade.php` & `resources/views/sales/settings/activity.blade.php`
- Add `id="auto-update-tbody"`.
- Call `initAutoRefresh(['#auto-update-tbody'])`.

#### [MODIFY] `resources/views/sales/orders/history.blade.php` (My Order History)
- Add `id="auto-update-tbody"`.
- Call `initAutoRefresh(['#auto-update-tbody'])`.

#### [MODIFY] `resources/views/sales/catalog/index.blade.php` (Product Catalog)
- Add `id="auto-update-grid"` to the main product card container.
- Call `initAutoRefresh(['#auto-update-grid'])`.

#### [MODIFY] `resources/views/sales/stock/index.blade.php` (Check Stock)
- Add `id="auto-update-tbody"`.
- Call `initAutoRefresh(['#auto-update-tbody'])`.

## Verification Plan
1. Open the Admin Order List. Manually update an order's status in the database via Tinker. Wait ~10 seconds and verify the status badge changes automatically without a page refresh.
2. Open the Sales Product Catalog. Manually reduce stock of an item to `0` via Tinker. Wait for the poller, and verify the UI changes to "Out of Stock".
3. Verify that typing in a search bar while the poller is running does not steal focus or delete the typed text.

# Admin snapshot (non-active)

This directory is a NON-ACTIVE copy of the working admin implementation, not a second Laravel application. Laravel does not autoload, render, test, or register anything here automatically. The active source is in the project root; edit that source first and deliberately refresh this snapshot afterward. Never `require` `admin/routes/admin.php` alongside the existing route group: that would register duplicate routes. No `.env`, credentials, `vendor`, or assets are copied.

## Snapshot → exact active source (paths relative to project root)

| Snapshot | Source |
| --- | --- |
| `admin/app/Http/Controllers/Admin/DashboardController.php` | `app/Http/Controllers/Admin/DashboardController.php` |
| `admin/app/Http/Controllers/Admin/MemberController.php` | `app/Http/Controllers/Admin/MemberController.php` |
| `admin/app/Http/Controllers/Admin/NewsletterController.php` | `app/Http/Controllers/Admin/NewsletterController.php` |
| `admin/app/Http/Controllers/Admin/PaymentController.php` | `app/Http/Controllers/Admin/PaymentController.php` |
| `admin/app/Http/Controllers/Admin/PostController.php` | `app/Http/Controllers/Admin/PostController.php` |
| `admin/app/Console/Commands/ProvisionAdministrator.php` | `app/Console/Commands/ProvisionAdministrator.php` |
| `admin/app/Providers/AppServiceProvider.php` | `app/Providers/AppServiceProvider.php` |
| `admin/app/Models/Post.php` | `app/Models/Post.php` |
| `admin/app/Models/User.php` | `app/Models/User.php` |
| `admin/resources/views/admin/index.blade.php` | `resources/views/admin/index.blade.php` |
| `admin/resources/views/admin/form.blade.php` | `resources/views/admin/form.blade.php` |
| `admin/resources/views/admin/login.blade.php` | `resources/views/admin/login.blade.php` |
| `admin/resources/views/admin/members.blade.php` | `resources/views/admin/members.blade.php` |
| `admin/resources/views/admin/payments.blade.php` | `resources/views/admin/payments.blade.php` |
| `admin/resources/views/admin/newsletter.blade.php` | `resources/views/admin/newsletter.blade.php` |
| `admin/resources/views/admin/layout/app.blade.php` | `resources/views/admin/layout/app.blade.php` |
| `admin/resources/views/admin/layout/head.blade.php` | `resources/views/admin/layout/head.blade.php` |
| `admin/resources/views/admin/layout/topbar.blade.php` | `resources/views/admin/layout/topbar.blade.php` |
| `admin/resources/views/admin/layout/sidebar.blade.php` | `resources/views/admin/layout/sidebar.blade.php` |
| `admin/resources/views/admin/layout/scripts.blade.php` | `resources/views/admin/layout/scripts.blade.php` |
| `admin/tests/Feature/AdminDashboardTest.php` | `tests/Feature/AdminDashboardTest.php` |
| `admin/tests/Feature/AdminOversightTest.php` | `tests/Feature/AdminOversightTest.php` |
| `admin/tests/Feature/PostWorkflowTest.php` | `tests/Feature/PostWorkflowTest.php` |
| `admin/tests/Feature/ProvisionAdministratorTest.php` | `tests/Feature/ProvisionAdministratorTest.php` |
| `admin/routes/admin.php` | `/admin` route group extracted from `routes/web.php` (not an active route file) |

## Dependencies retained in the active application

- Authentication: `app/Http/Controllers/Auth/LoginController.php` handles login/logout; `app/Http/Controllers/Auth/RegisterController.php` handles separate reader registration. The login view is `resources/views/admin/login.blade.php`. Routes for login, registration, logout, home, subscribe, and articles are defined in `routes/web.php`; the copied post-workflow tests also exercise these public routes. The oversight routes for members, payments, and newsletter are read-only and use the same admin gate.
- Authorization: `app/Providers/AppServiceProvider.php` defines `manage-posts` using `users.is_admin`. The active `/admin` group in `routes/web.php` requires `auth` and `can:manage-posts`. Do not expose provisioning or change the gate to allow reader registrations to become admins.
- Provisioning: `app/Console/Commands/ProvisionAdministrator.php` supplies the interactive `app:provision-administrator` command. Run it from the real project root with a terminal; never embed passwords in this snapshot.
- Data: `app/Models/Post.php`, `app/Models/User.php`, `database/factories/PostFactory.php`, `database/factories/UserFactory.php`, `database/migrations/2026_11_29_154429_create_posts_table.php`, `database/migrations/2026_11_29_154430_add_is_admin_to_users_table.php`, `database/migrations/2026_11_30_020253_add_image_to_posts_table.php`, `database/migrations/2026_11_30_020927_add_premium_to_posts_table.php`, and the base users-table migration in `database/migrations/` remain active. The copied User model also references `app/Models/Payment.php`, `app/Models/Subscription.php`, and their migrations; it is a full snapshot, not a standalone admin-only model.
- Presentation: assets remain at `public/jampack-assets/`; original reference templates remain at `templates/jampack_themeforest_pack/html/classic/posts.html`, `templates/jampack_themeforest_pack/html/classic/add-new-post.html`, and `templates/jampack_themeforest_pack/html/classic/login.html`. Do not duplicate their asset trees.

Run tests from the project root (`php artisan test --compact`). `admin/tests` are archival copies, not extra tests in the normal suite. To make a separate application, explicitly wire its own Laravel bootstrap, Composer autoload, views, routes, migrations, assets, auth, and tests; none are provided by this folder.

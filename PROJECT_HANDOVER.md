# Project handover: News website with subscriptions

## Purpose

Use this document to start a **new Laravel project**, not to change the current movie project. The new theme is a **news website** based on a supplied HTML/CSS/JS template. The immediate assignment is **converting that template into maintainable Blade pages**. Add subscription functionality only after its requirements and the lecturer's scope are clear.

**Clarify before implementing:** Does “subscription” mean an email newsletter, or paid access to news articles? These are different features. A static subscription form or pricing page is not a functioning subscription system. Confirm required pages, database fields, authentication, and payment expectations with the lecturer; do not invent them.

## Course constraints: keep Blade basic

- Use what the lecturer has taught: `@extends`, `@section`, `@endsection`, `@yield`, and escaped output with `{{ }}`. Use `@foreach`/`@if` when displaying real data requires them.
- **Do not use `@include` or partials yet.** Also avoid Blade components (`<x-...>`), Livewire, and unnecessary abstraction. The old project used `@include` in its admin template; that is **not** the pattern to copy for this assignment.
- Split the shared **layout** from each **page**. Use simple descriptive filenames such as `app.blade.php`, `home.blade.php`, `news.blade.php`, `article.blade.php`, `subscribe.blade.php`, and `admin.blade.php`. Create only files required by actual pages.
- Keep shared `<head>`, header/navigation, footer, CSS, and JS in `layouts/app.blade.php` for now. Keep page-specific HTML in its page Blade file. **Do not create separate `header.blade.php` or `script.blade.php` yet:** without an allowed inclusion mechanism, those standalone files will not appear in the layout. If the lecturer later allows `@include`, those sections can then be moved into simply named files such as `header.blade.php`, `footer.blade.php`, and `script.blade.php`.
- `@extends` means “this page uses this layout”; it is **not** a substitute for including a header or script. `@yield('content')` marks where the child's `@section('content')` is rendered.
- Keep the template's actual design while replacing movie branding, dummy content, and broken `.html` links with news content and working project routes.
- Do not add database tables, packages, CRUD controllers, or payment features before the assignment needs them.

## What the current project teaches us

The existing project separates public pages, an admin panel, controllers, models, and assets in `public/`. Transfer the **layout/page separation**, not the movie theme or names. It used `@include` in the admin layout and previously misused `@extends` for header/head/footer/scripts; neither is the new-project rule. A correct page extends one layout and fills its sections.

Also, `Route::resource` only registers standard CRUD URLs: it does **not** implement controller methods, create views, or migrate a database. Exact URL spelling matters: `/admin-news` and `/admin-newss` are different paths. Do not add a resource route when only a display page is required.

## Minimum folder structure

Start small. Add optional files only when those pages/features actually exist:

```text
app/
  Http/Controllers/
    HomeController.php
    NewsController.php             # optional: news listing/details
resources/views/
  layouts/
    app.blade.php                 # shared HTML, CSS, navigation, footer, JS, @yield
  home.blade.php                  # news homepage
  news.blade.php                  # optional: news listing
  article.blade.php               # optional: article details
  subscribe.blade.php             # optional: subscription page
  admin.blade.php                 # optional: admin dashboard
public/
  news-assets/                    # original template css/, js/, img/, fonts/, etc.
routes/
  web.php
```

If the admin template truly has a different design, add `resources/views/layouts/admin.blade.php` **when needed**; then make the admin page extend that layout. Do not create a second layout prematurely. Choose one simple name for each concept and keep route names, controllers, and `view('...')` calls consistent. Avoid template demo names like `datatable` when the actual page is about news.

## Converting an HTML template into Blade

1. Copy the provided news template assets into `public/news-assets/`, preserving their CSS/JS/image/font directory structure.
2. Identify HTML shared across pages: doctype, `<html>`, `<head>`, stylesheets, header/menu, footer, and scripts. Put it in `resources/views/layouts/app.blade.php`.
3. Put **one** `@yield('content')` at the location for each page's main content.
4. Move each page's unique body content into its own Blade page, between `@section('content')` and `@endsection`. Do not repeat `<html>`, `<head>`, or `<body>` in child pages.
5. Use `asset()` for static template files under `public/`. Use named `route()` links for pages implemented in Laravel. Replace nonexistent `.html` URLs; do not leave broken links.
6. Test the homepage first, then migrate additional pages one at a time. Check that images loaded from HTML **and CSS background URLs** resolve correctly; their relative paths may have different bases.

Example `resources/views/layouts/app.blade.php` (illustrative asset names; check the actual template):

```blade
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'News Website')</title>
    <link rel="stylesheet" href="{{ asset('news-assets/css/style.css') }}">
</head>
<body>
    <header>
        <a href="{{ route('home') }}">News Website</a>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>News Website</footer>
    <script src="{{ asset('news-assets/js/main.js') }}"></script>
</body>
</html>
```

Example `resources/views/home.blade.php`:

```blade
@extends('layouts.app')

@section('title', 'Home - News Website')

@section('content')
    <h1>Latest news</h1>
    <p>Homepage content from the news template goes here.</p>
@endsection
```

Example `routes/web.php` (homepage only; add routes as pages are implemented):

```php
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
```

`HomeController::index()` returns `view('home')`. The path `resources/views/layouts/app.blade.php` is referenced as `layouts.app`. The route name `home` must match `route('home')` in the layout. For HTML images use, for example, `{{ asset('news-assets/img/photo.jpg') }}`; confirm that the file exists. Uploaded images need their own storage decision when uploads are actually implemented.

## Scope and implementation order

**Phase 1 — templating (current focus):** News homepage with functioning navigation, news cards/teasers, correct CSS, JS, images, responsive presentation, and footer. Add other pages only if required by the template/lecturer.

**Phase 2 — news data (if assigned):** Define a news-appropriate migration, model, controller, and list/detail views. Do not reuse movie columns (`poster`, `sutradara`, `durasi`) without an explicit reason. Keep output escaped using `{{ }}`.

**Phase 3 — subscriptions (only after clarification):**

- **Newsletter:** email form, server-side validation, persistence or an approved delivery service, duplicate-email handling, and visible success/error messages. A form pointing to `#` is just a mockup.
- **Paid article access:** define users, plans, subscription status/dates, article-access rules, and the lecturer-approved payment flow. Do not claim payments work because a pricing page exists. Enforce access on the server, not just by hiding content in Blade.
- Do not collect raw payment-card details without an appropriate payment provider and security requirements.

## New-project checklist

- [ ] Confirm Laravel version, selected news template, required pages, and the lecturer's meaning of “subscription.”
- [ ] Copy template assets into `public/news-assets/`; inspect the actual filenames and paths.
- [ ] Build `layouts/app.blade.php` using `@yield` and **no `@include`**.
- [ ] Build `home.blade.php` using `@extends` and `@section`; replace movie/demo content with news content.
- [ ] Add a homepage controller and named route; verify controller, route, and view names match.
- [ ] Add `news`, `article`, `subscribe`, or `admin` pages **only if required**, one at a time.
- [ ] If database-backed news is required, create only the migration/model/controller needed for it.
- [ ] If subscriptions are required, first agree on the workflow, then implement and test it.
- [ ] Browse the pages: content appears once, links work, no stale `.html` paths, no missing assets (404), responsive layout is usable.
- [ ] Run `php artisan route:list` and `php artisan test`. For database changes, check `php artisan migrate:status` and apply migrations according to the project instructions.

## Definition of done for the templating phase

The news homepage opens at `/`; shared layout and page content are separate; no `@include`/partials are used; assets and navigation load; no movie branding remains; lecturer-required pages render; subscription is **not marked complete** until its data, validation, and agreed workflow actually function.

Reference for Blade inheritance: [Laravel Blade documentation](https://laravel.com/docs/12.x/blade#layouts-using-template-inheritance). Consult documentation matching the new project's Laravel version if different.

<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\NewsletterController as AdminNewsletterController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/newsletter.php';

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/categori', [NewsController::class, 'category'])->name('categori');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/latest_news', [NewsController::class, 'latest'])->name('latest_news');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/elements', [PageController::class, 'elements'])->name('elements');
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/single-blog', [BlogController::class, 'show'])->name('single-blog');
Route::get('/details', [NewsController::class, 'details'])->name('details');
Route::get('/subscribe', [SubscriptionController::class, 'show'])->name('subscribe.show');
Route::post('/subscribe/activate', [SubscriptionController::class, 'activate'])->middleware(['auth', 'throttle:5,1'])->name('subscribe.activate');
Route::post('/membership/webhook', [MembershipController::class, 'webhook'])->name('membership.webhook');
Route::middleware('auth')->group(function (): void {
    Route::redirect('/membership', '/account', 302);
    Route::get('/account', [MembershipController::class, 'account'])->name('membership.account');
    Route::patch('/account', [AccountController::class, 'update'])->middleware('throttle:10,1')->name('account.update');
    Route::post('/articles/{post}/comments', [CommentController::class, 'store'])->middleware('throttle:5,1')->name('articles.comments.store');
    Route::post('/articles/{post}/comments/{comment}/report', [CommentController::class, 'report'])->whereNumber('comment')->middleware('throttle:10,1')->name('articles.comments.report');
    Route::delete('/articles/{post}/comments/{comment}', [CommentController::class, 'destroy'])->whereNumber('comment')->middleware('can:manage-posts')->name('articles.comments.destroy');
    Route::post('/membership/checkout', [MembershipController::class, 'checkout'])->middleware('throttle:5,1')->name('membership.checkout');
    Route::get('/membership/payments/{payment}', [MembershipController::class, 'payment'])->name('membership.payment');
    Route::post('/membership/payments/{payment}/refresh', [MembershipController::class, 'refresh'])->middleware('throttle:5,1')->name('membership.refresh');
});
Route::get('/articles/{slug}', [NewsController::class, 'article'])->name('articles.show');

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::get('/register', [RegisterController::class, 'show'])->middleware('guest')->name('register');
Route::post('/register', [RegisterController::class, 'store'])->middleware(['guest', 'throttle:5,1'])->name('register.store');
Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'can:manage-posts'])->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('index');
    Route::get('/members', [MemberController::class, 'index'])->name('members');
    Route::patch('/members/{member}/ban', [MemberController::class, 'ban'])->name('members.ban');
    Route::patch('/members/{member}/unban', [MemberController::class, 'unban'])->name('members.unban');
    Route::delete('/members/{member}', [MemberController::class, 'destroy'])->name('members.destroy');
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments');
    Route::post('/payments/{payment}/refresh', [MembershipController::class, 'adminRefresh'])->middleware('throttle:10,1')->name('payments.refresh');
    Route::get('/newsletter', [AdminNewsletterController::class, 'index'])->name('newsletter');
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
});

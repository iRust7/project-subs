<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $popularPosts = Post::where('published', true)->where('view_count', '>', 0)
            ->orderByDesc('view_count')->orderByDesc('id')->take(5)->get();

        $today = today();
        $firstDay = $today->copy()->subDays(6);
        $ordersByDay = Payment::whereBetween('created_at', [$firstDay, $today->copy()->endOfDay()])
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')->groupByRaw('DATE(created_at)')->pluck('total', 'day');
        $readersByDay = User::where('is_admin', false)->whereBetween('created_at', [$firstDay, $today->copy()->endOfDay()])
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')->groupByRaw('DATE(created_at)')->pluck('total', 'day');
        $activity = ['labels' => [], 'orders' => [], 'readers' => []];
        for ($day = $firstDay->copy(); $day->lte($today); $day->addDay()) {
            $activity['labels'][] = $day->format('d/m');
            $activity['orders'][] = (int) ($ordersByDay[$day->toDateString()] ?? 0);
            $activity['readers'][] = (int) ($readersByDay[$day->toDateString()] ?? 0);
        }

        return view('admin.index', [
            'posts' => Post::latest()->paginate(20),
            'popularPosts' => $popularPosts,
            'maxViews' => $popularPosts->first()?->view_count ?? 1,
            'publishedCount' => Post::where('published', true)->count(),
            'readerCount' => User::where('is_admin', false)->count(),
            'orderCount' => Payment::count(),
            'activity' => $activity,
            'popularLabels' => $popularPosts->map(fn (Post $post): string => Str::limit($post->title, 40)),
            'popularValues' => $popularPosts->pluck('view_count'),
            'flaggedComments' => DB::table('article_comment_reports as reports')
                ->join('article_comments as comments', 'comments.id', '=', 'reports.comment_id')
                ->join('posts', 'posts.id', '=', 'comments.post_id')->where('posts.published', true)
                ->join('users', 'users.id', '=', 'comments.user_id')->whereNull('users.deleted_at')->whereNull('users.banned_at')
                ->groupBy('comments.id', 'comments.body', 'posts.slug', 'posts.title')
                ->select('comments.id', 'comments.body', 'posts.slug', 'posts.title')
                ->selectRaw('COUNT(*) as report_count')->orderByDesc('report_count')->orderByDesc('comments.id')->limit(10)->get(),
        ]);
    }
}

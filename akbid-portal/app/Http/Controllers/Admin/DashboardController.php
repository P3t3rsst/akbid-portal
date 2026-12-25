<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CommunityService;
use App\Models\Facility;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $stats = [
            'community_services' => CommunityService::count(),
            'berita' => Post::berita()->count(),
            'pengumuman' => Post::pengumuman()->count(),
            'study_programs' => StudyProgram::count(),
            'facilities' => Facility::count(),
        ];

        if ($request->user()?->isAdmin()) {
            $stats['users'] = User::count();
        }

        $recentServices = CommunityService::query()
            ->orderByDesc('activity_date')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentServices'));
    }
}

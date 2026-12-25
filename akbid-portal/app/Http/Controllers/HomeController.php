<?php

namespace App\Http\Controllers;

use App\Models\CommunityService;
use App\Models\Facility;
use App\Models\Post;
use App\Models\StudyProgram;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $studyPrograms = StudyProgram::query()->orderBy('id')->get();
        $facilities = Facility::query()->orderBy('id')->get();

        $communityServices = CommunityService::query()
            ->orderByRaw("CASE WHEN status = 'akan-datang' THEN 0 WHEN status = 'berlangsung' THEN 1 ELSE 2 END")
            ->orderByDesc('activity_date')
            ->limit(6)
            ->get();

        $latestBerita = Post::query()
            ->published()
            ->berita()
            ->orderByDesc('published_at')
            ->limit(2)
            ->get();

        $latestPengumuman = Post::query()
            ->published()
            ->pengumuman()
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('home', compact(
            'studyPrograms',
            'facilities',
            'communityServices',
            'latestBerita',
            'latestPengumuman',
        ));
    }
}

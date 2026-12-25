<?php

namespace App\Http\Controllers;

use App\Models\CommunityService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommunityServiceController extends Controller
{
    public function index(Request $request): View
    {
        $status = trim((string) $request->query('status', ''));
        $year = trim((string) $request->query('tahun', ''));
        $location = trim((string) $request->query('lokasi', ''));
        $search = trim((string) $request->query('q', ''));

        $query = CommunityService::query();

        if ($status !== '' && array_key_exists($status, CommunityService::statusOptions())) {
            $query->where('status', $status);
        } else {
            $status = '';
        }

        if ($year !== '' && ctype_digit($year)) {
            $query->whereYear('activity_date', (int) $year);
        } else {
            $year = '';
        }

        if ($location !== '') {
            $query->where('partner_location', 'like', '%'.$location.'%');
        }

        if ($search !== '') {
            $query->where(function ($sub) use ($search): void {
                $like = '%'.$search.'%';
                $sub->where('title', 'like', $like)
                    ->orWhere('summary', 'like', $like)
                    ->orWhere('partner_location', 'like', $like);
            });
        }

        $services = $query
            ->orderByDesc('activity_date')
            ->paginate(6)
            ->withQueryString();

        $years = CommunityService::query()
            ->pluck('activity_date')
            ->filter()
            ->map(fn ($date) => (int) $date->format('Y'))
            ->unique()
            ->sortDesc()
            ->values();

        $statuses = CommunityService::statusOptions();

        return view('community-services.index', compact(
            'services',
            'years',
            'statuses',
            'status',
            'year',
            'location',
            'search',
        ));
    }

    public function show(CommunityService $communityService): View
    {
        $communityService->loadMissing('author');

        $relatedServices = CommunityService::query()
            ->where('id', '!=', $communityService->id)
            ->orderByDesc('activity_date')
            ->limit(3)
            ->get();

        return view('community-services.show', [
            'service' => $communityService,
            'relatedServices' => $relatedServices,
        ]);
    }
}

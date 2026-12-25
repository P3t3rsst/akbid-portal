<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesPortalImages;
use App\Http\Controllers\Controller;
use App\Models\CommunityService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CommunityServiceController extends Controller
{
    use HandlesPortalImages;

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
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $years = CommunityService::query()
            ->pluck('activity_date')
            ->filter()
            ->map(fn ($date) => (int) $date->format('Y'))
            ->unique()
            ->sortDesc()
            ->values();

        $statuses = CommunityService::statusOptions();

        return view('admin.community-services.index', compact(
            'services',
            'years',
            'statuses',
            'status',
            'year',
            'location',
            'search',
        ));
    }

    public function create(): View
    {
        return view('admin.community-services.form', [
            'service' => new CommunityService([
                'status' => CommunityService::STATUS_AKAN_DATANG,
                'activity_date' => now()->toDateString(),
            ]),
            'statuses' => CommunityService::statusOptions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateService($request);

        $imagePath = $this->storeUploadedImage($request->file('image'), 'community-services');

        CommunityService::create([
            'title' => $validated['title'],
            'partner_location' => $validated['partner_location'],
            'activity_date' => $validated['activity_date'],
            'status' => $validated['status'],
            'summary' => $validated['summary'],
            'body' => $validated['body'],
            'image_path' => $imagePath,
            'user_id' => $request->user()?->id,
        ]);

        return redirect()
            ->route('admin.community_services.index')
            ->with('status', 'Kegiatan pengabdian masyarakat berhasil ditambahkan.');
    }

    public function edit(CommunityService $communityService): View
    {
        return view('admin.community-services.form', [
            'service' => $communityService,
            'statuses' => CommunityService::statusOptions(),
        ]);
    }

    public function update(Request $request, CommunityService $communityService): RedirectResponse
    {
        $validated = $this->validateService($request);

        $payload = [
            'title' => $validated['title'],
            'partner_location' => $validated['partner_location'],
            'activity_date' => $validated['activity_date'],
            'status' => $validated['status'],
            'summary' => $validated['summary'],
            'body' => $validated['body'],
        ];

        if ($request->hasFile('image')) {
            $newPath = $this->storeUploadedImage($request->file('image'), 'community-services');
            $this->deleteStoredImage($communityService->image_path);
            $payload['image_path'] = $newPath;
        } elseif ($request->boolean('remove_image')) {
            $this->deleteStoredImage($communityService->image_path);
            $payload['image_path'] = null;
        }

        $communityService->update($payload);

        return redirect()
            ->route('admin.community_services.index')
            ->with('status', 'Kegiatan pengabdian masyarakat berhasil diperbarui.');
    }

    public function destroy(CommunityService $communityService): RedirectResponse
    {
        $this->deleteStoredImage($communityService->image_path);
        $communityService->delete();

        return redirect()
            ->route('admin.community_services.index')
            ->with('status', 'Kegiatan pengabdian masyarakat berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateService(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'partner_location' => ['required', 'string', 'max:255'],
            'activity_date' => ['required', 'date'],
            'status' => ['required', Rule::in(array_keys(CommunityService::statusOptions()))],
            'summary' => ['required', 'string', 'max:1000'],
            'body' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Judul kegiatan wajib diisi.',
            'partner_location.required' => 'Lokasi/mitra kegiatan wajib diisi.',
            'activity_date.required' => 'Tanggal kegiatan wajib diisi.',
            'status.required' => 'Status kegiatan wajib dipilih.',
            'summary.required' => 'Ringkasan kegiatan wajib diisi.',
            'body.required' => 'Uraian lengkap kegiatan wajib diisi.',
            'image.image' => 'File dokumentasi harus berupa gambar.',
            'image.mimes' => 'Format gambar yang diizinkan: JPG, JPEG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }
}

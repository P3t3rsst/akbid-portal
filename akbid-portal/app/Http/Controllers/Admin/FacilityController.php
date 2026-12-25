<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesPortalImages;
use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    use HandlesPortalImages;

    public function index(): View
    {
        $facilities = Facility::query()
            ->orderBy('name')
            ->paginate(10);

        return view('admin.facilities.index', compact('facilities'));
    }

    public function create(): View
    {
        return view('admin.facilities.form', [
            'facility' => new Facility,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateFacility($request);

        $imagePath = $this->storeUploadedImage($request->file('image'), 'facilities');

        Facility::create([
            'name' => $validated['name'],
            'location' => $validated['location'] ?? null,
            'description' => $validated['description'],
            'image_path' => $imagePath,
        ]);

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', 'Fasilitas kampus berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.form', compact('facility'));
    }

    public function update(Request $request, Facility $facility): RedirectResponse
    {
        $validated = $this->validateFacility($request);

        $payload = [
            'name' => $validated['name'],
            'location' => $validated['location'] ?? null,
            'description' => $validated['description'],
        ];

        if ($request->hasFile('image')) {
            $newPath = $this->storeUploadedImage($request->file('image'), 'facilities');
            $this->deleteStoredImage($facility->image_path);
            $payload['image_path'] = $newPath;
        } elseif ($request->boolean('remove_image')) {
            $this->deleteStoredImage($facility->image_path);
            $payload['image_path'] = null;
        }

        $facility->update($payload);

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', 'Fasilitas kampus berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $this->deleteStoredImage($facility->image_path);
        $facility->delete();

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', 'Fasilitas kampus berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateFacility(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama fasilitas wajib diisi.',
            'description.required' => 'Deskripsi fasilitas wajib diisi.',
            'image.image' => 'File foto harus berupa gambar.',
            'image.mimes' => 'Format gambar yang diizinkan: JPG, JPEG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }
}

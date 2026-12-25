<?php

namespace Tests\Feature;

use App\Models\CommunityService;
use App\Models\Facility;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_can_crud_community_services_with_image_upload_and_cleanup(): void
    {
        Storage::fake('public');

        $editor = User::factory()->editor()->create();

        // Store with uploaded image (auto-slug & public disk)
        $response = $this->actingAs($editor)->post(route('admin.community_services.store'), [
            'title' => 'Kelas Gizi Ibu Hamil Desa Baru',
            'partner_location' => 'Desa Baru, Kec. Sukaraja',
            'activity_date' => '2026-12-01',
            'status' => CommunityService::STATUS_AKAN_DATANG,
            'summary' => 'Ringkasan kelas gizi.',
            'body' => 'Uraian lengkap kelas gizi ibu hamil.',
            'image' => UploadedFile::fake()->image('kegiatan.jpg', 800, 600),
        ]);

        $response->assertRedirect(route('admin.community_services.index'));

        $service = CommunityService::firstOrFail();
        $this->assertSame('kelas-gizi-ibu-hamil-desa-baru', $service->slug);
        $this->assertNotNull($service->image_path);
        Storage::disk('public')->assertExists($service->image_path);

        $oldImagePath = $service->image_path;

        // Index filter works
        $this->actingAs($editor)
            ->get(route('admin.community_services.index', ['status' => CommunityService::STATUS_AKAN_DATANG, 'tahun' => '2026', 'lokasi' => 'Desa Baru']))
            ->assertOk()
            ->assertSee('Kelas Gizi Ibu Hamil Desa Baru');

        // Update with replacement image removes previous uploaded file
        $this->actingAs($editor)->put(route('admin.community_services.update', $service), [
            'title' => 'Kelas Gizi Ibu Hamil Desa Baru Revisi',
            'partner_location' => 'Desa Baru, Kec. Sukaraja',
            'activity_date' => '2026-12-02',
            'status' => CommunityService::STATUS_SELESAI,
            'summary' => 'Ringkasan diperbarui.',
            'body' => 'Uraian diperbarui.',
            'image' => UploadedFile::fake()->image('kegiatan-baru.png', 800, 600),
        ])->assertRedirect(route('admin.community_services.index'));

        $service->refresh();
        $this->assertSame(CommunityService::STATUS_SELESAI, $service->status);
        $this->assertNotEquals($oldImagePath, $service->image_path);
        Storage::disk('public')->assertMissing($oldImagePath);
        Storage::disk('public')->assertExists($service->image_path);

        $newImagePath = $service->image_path;

        // Destroy removes record & stored image
        $this->actingAs($editor)
            ->delete(route('admin.community_services.destroy', $service))
            ->assertRedirect(route('admin.community_services.index'));

        $this->assertDatabaseMissing('community_services', ['id' => $service->id]);
        Storage::disk('public')->assertMissing($newImagePath);
    }

    public function test_editor_can_manage_posts_study_programs_and_facilities_while_guest_is_redirected(): void
    {
        $editor = User::factory()->editor()->create();

        // Guest cannot access admin CRUD
        $this->get(route('admin.community_services.index'))->assertRedirect(route('login'));
        $this->get(route('admin.posts.index'))->assertRedirect(route('login'));
        $this->get(route('admin.study_programs.index'))->assertRedirect(route('login'));
        $this->get(route('admin.facilities.index'))->assertRedirect(route('login'));

        // Post CRUD
        $this->actingAs($editor)->post(route('admin.posts.store'), [
            'title' => 'Berita Uji CRUD',
            'type' => Post::TYPE_BERITA,
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan berita uji.',
            'body' => 'Isi berita uji.',
        ])->assertRedirect(route('admin.posts.index'));
        $post = Post::firstOrFail();
        $this->actingAs($editor)->get(route('admin.posts.edit', $post))->assertOk();
        $this->actingAs($editor)->delete(route('admin.posts.destroy', $post))->assertRedirect(route('admin.posts.index'));

        // StudyProgram CRUD
        $this->actingAs($editor)->post(route('admin.study_programs.store'), [
            'name' => 'Sarjana Terapan Kebidanan',
            'degree' => 'D4 / S.Tr.Keb',
            'accreditation' => 'Baik',
            'description' => 'Deskripsi program studi.',
        ])->assertRedirect(route('admin.study_programs.index'));
        $program = StudyProgram::firstOrFail();
        $this->actingAs($editor)->put(route('admin.study_programs.update', $program), [
            'name' => 'Sarjana Terapan Kebidanan',
            'degree' => 'D4 / S.Tr.Keb',
            'accreditation' => 'Baik Sekali',
            'description' => 'Deskripsi diperbarui.',
        ])->assertRedirect(route('admin.study_programs.index'));
        $this->actingAs($editor)->delete(route('admin.study_programs.destroy', $program))->assertRedirect(route('admin.study_programs.index'));

        // Facility CRUD
        $this->actingAs($editor)->post(route('admin.facilities.store'), [
            'name' => 'Ruang Simulasi Persalinan',
            'location' => 'Gedung C Lantai 2',
            'description' => 'Deskripsi ruang simulasi.',
        ])->assertRedirect(route('admin.facilities.index'));
        $facility = Facility::firstOrFail();
        $this->actingAs($editor)->get(route('admin.facilities.index'))->assertOk()->assertSee('Ruang Simulasi Persalinan');
        $this->actingAs($editor)->delete(route('admin.facilities.destroy', $facility))->assertRedirect(route('admin.facilities.index'));
    }

    public function test_community_service_store_validates_required_fields_and_image_type(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.community_services.store'), [
            'title' => '',
            'status' => 'tidak-valid',
            'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors(['title', 'partner_location', 'activity_date', 'status', 'summary', 'body', 'image']);
    }
}

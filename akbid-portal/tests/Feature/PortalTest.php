<?php

namespace Tests\Feature;

use App\Models\CommunityService;
use App\Models\Facility;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_core_sections_and_seeded_content(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Akbid Bhakti Husada')
            ->assertSee('Visi &amp; Misi Institusi', false)
            ->assertSee('Diploma III (D3) Kebidanan')
            ->assertSee('Kegiatan Pengabdian Masyarakat')
            ->assertSee('Berita Kampus')
            ->assertSee('Pengumuman')
            ->assertSee('placeholder.svg')
            ->assertDontSee('data:image/', false)
            ->assertDontSee('../beranda/', false)
            ->assertDontSee('../detail-pengabdian/', false)
            ->assertDontSee('../login-admin/', false);
    }

    public function test_community_services_index_supports_pagination_and_filters(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('community_services.index'))
            ->assertOk()
            ->assertSee('Kegiatan Pengabdian Masyarakat')
            ->assertSee('page=2', false);

        $filteredStatus = $this->get(route('community_services.index', ['status' => CommunityService::STATUS_AKAN_DATANG]));
        $filteredStatus->assertOk()
            ->assertSee('Kelas Ibu Hamil &amp; Pencegahan Stunting Terpadu', false)
            ->assertDontSee('Posyandu Balita Terpadu &amp; Edukasi Imunisasi Dasar', false);

        $filteredYear = $this->get(route('community_services.index', ['tahun' => '2024']));
        $filteredYear->assertOk()
            ->assertSee('Posyandu Balita Terpadu &amp; Edukasi Imunisasi Dasar', false)
            ->assertDontSee('Kelas Ibu Hamil &amp; Pencegahan Stunting Terpadu', false);

        $filteredLocation = $this->get(route('community_services.index', ['lokasi' => 'Mekarsari']));
        $filteredLocation->assertOk()
            ->assertSee('Skrining Antenatal &amp; Konseling Kesehatan Ibu', false)
            ->assertDontSee('Desa Harapan Jaya');
    }

    public function test_community_service_detail_uses_unique_slug_and_fallback_image(): void
    {
        $serviceWithoutImage = CommunityService::create([
            'title' => 'Penyuluhan Gizi Ibu Menyusui',
            'partner_location' => 'Desa Sumber Waras',
            'activity_date' => '2026-10-20',
            'summary' => 'Ringkasan kegiatan gizi.',
            'body' => 'Detail pelaksanaan kegiatan gizi.',
            'image_path' => null,
            'status' => CommunityService::STATUS_SELESAI,
        ]);

        $duplicateTitle = CommunityService::create([
            'title' => 'Penyuluhan Gizi Ibu Menyusui',
            'partner_location' => 'Desa Sumber Sehat',
            'activity_date' => '2026-10-21',
            'summary' => 'Ringkasan kedua.',
            'body' => 'Detail kedua.',
            'image_path' => null,
            'status' => CommunityService::STATUS_AKAN_DATANG,
        ]);

        $this->assertNotEquals($serviceWithoutImage->slug, $duplicateTitle->slug);

        $this->get(route('community_services.show', $serviceWithoutImage))
            ->assertOk()
            ->assertSee('Penyuluhan Gizi Ibu Menyusui')
            ->assertSee('Desa Sumber Waras')
            ->assertSee('images/placeholder.svg', false);
    }

    public function test_posts_and_announcements_index_and_detail_routes(): void
    {
        $this->seed(DatabaseSeeder::class);

        $berita = Post::berita()->firstOrFail();
        $pengumuman = Post::pengumuman()->firstOrFail();

        $this->get(route('posts.index'))
            ->assertOk()
            ->assertSee('Berita Kampus')
            ->assertSee('page=2', false);

        $this->get(route('posts.show', $berita))
            ->assertOk()
            ->assertSee($berita->title);

        $this->get(route('announcements.index'))
            ->assertOk()
            ->assertSee('Pengumuman Resmi')
            ->assertSee('page=2', false);

        $this->get(route('announcements.show', $pengumuman))
            ->assertOk()
            ->assertSee($pengumuman->title);

        // Wrong type on detail route returns 404
        $this->get(route('posts.show', $pengumuman))->assertNotFound();
        $this->get(route('announcements.show', $berita))->assertNotFound();
    }

    public function test_auth_login_and_logout_flow(): void
    {
        $user = User::factory()->editor()->create([
            'email' => 'uji.editor@akbidbhaktihusada.ac.id',
            'password' => 'SecretPass123!',
        ]);

        $this->get(route('login'))->assertOk()->assertSee('Login Admin Portal');

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'SecretPass123!',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->get(route('admin.dashboard'))->assertOk()->assertSee($user->name);

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_editor_is_forbidden_403_from_user_management_while_admin_is_allowed(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();

        // Guest redirected to login
        $this->get(route('admin.users.index'))->assertRedirect(route('login'));

        // Editor MUST get HTTP 403 on all user management routes
        $this->actingAs($editor)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.users.create'))->assertForbidden();
        $this->actingAs($editor)->post(route('admin.users.store'), [
            'name' => 'Unauthorized',
            'email' => 'no@example.com',
            'role' => User::ROLE_EDITOR,
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertForbidden();
        $this->actingAs($editor)->get(route('admin.users.edit', $admin))->assertForbidden();
        $this->actingAs($editor)->delete(route('admin.users.destroy', $admin))->assertForbidden();

        // Admin has full access
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk()->assertSee('Manajemen Pengguna');
        $this->actingAs($admin)->get(route('admin.users.create'))->assertOk();
    }

    public function test_study_programs_and_facilities_generate_unique_slugs(): void
    {
        $p1 = StudyProgram::create([
            'name' => 'D3 Kebidanan',
            'degree' => 'D3',
            'description' => 'Deskripsi',
        ]);
        $p2 = StudyProgram::create([
            'name' => 'D3 Kebidanan',
            'degree' => 'D3',
            'description' => 'Deskripsi kedua',
        ]);
        $f1 = Facility::create([
            'name' => 'Lab OSCE',
            'description' => 'Deskripsi lab',
        ]);

        $this->assertNotEquals($p1->slug, $p2->slug);
        $this->assertSame('lab-osce', $f1->slug);
    }
}

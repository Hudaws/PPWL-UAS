<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Jobs\SendContactNotificationJob;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Item;
use App\Models\ItemImage;
use App\Models\Tag;
use App\Models\User;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CatalogUasFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): User
    {
        return User::factory()->create([
            'email' => 'admin.test@mail.ugm.ac.id',
            'password' => 'password123',
            'user_role' => UserRole::Admin,
            'status' => 'active',
        ]);
    }

    public function test_public_catalog_pagination_returns_different_items_on_page_2(): void
    {
        $this->seed(CatalogSeeder::class);

        $page1 = $this->get('/items');
        $page2 = $this->get('/items?page=2');

        $page1->assertOk();
        $page2->assertOk();

        $firstPageIds = $page1->viewData('items')->pluck('id')->all();
        $secondPageIds = $page2->viewData('items')->pluck('id')->all();

        $this->assertCount(9, $firstPageIds);
        $this->assertCount(9, $secondPageIds);
        $this->assertEmpty(array_intersect($firstPageIds, $secondPageIds));
    }

    public function test_public_catalog_filters_and_preserves_query_string(): void
    {
        $cat = Category::create(['name' => 'Web App', 'slug' => 'web-app']);
        $otherCat = Category::create(['name' => 'Mobile', 'slug' => 'mobile']);
        $tag = Tag::create(['name' => 'Laravel', 'slug' => 'laravel']);

        for ($i = 1; $i <= 11; $i++) {
            $item = Item::create([
                'category_id' => $cat->id,
                'title' => "Kopi Digital {$i}",
                'slug' => "kopi-digital-{$i}",
                'description' => 'Sistem manajemen kedai kopi modern.',
                'partner_name' => 'UMKM Kopi Merapi',
                'academic_year' => '2026/2027',
                'is_published' => true,
            ]);
            $item->tags()->sync([$tag->id]);
        }

        Item::create([
            'category_id' => $otherCat->id,
            'title' => 'Kopi Mobile App',
            'slug' => 'kopi-mobile-app',
            'description' => 'Aplikasi kopi berbeda kategori.',
            'partner_name' => 'Mitra Lain',
            'academic_year' => '2026/2027',
            'is_published' => true,
        ]);

        $response = $this->get('/items?search=kopi&category=web-app&tag=laravel&sort=title');
        $response->assertOk()
            ->assertSee('Kopi Digital 1')
            ->assertDontSee('Kopi Mobile App');

        $nextUrl = $response->viewData('items')->nextPageUrl();
        $this->assertNotNull($nextUrl);
        $this->assertStringContainsString('search=kopi', $nextUrl);
        $this->assertStringContainsString('category=web-app', $nextUrl);
        $this->assertStringContainsString('tag=laravel', $nextUrl);
        $this->assertStringContainsString('sort=title', $nextUrl);
        $this->assertStringContainsString('page=2', $nextUrl);
    }

    public function test_public_item_detail_shows_partner_name_and_gallery(): void
    {
        $cat = Category::create(['name' => 'Sistem Informasi', 'slug' => 'sistem-informasi']);
        $item = Item::create([
            'category_id' => $cat->id,
            'title' => 'Inventaris Lab TRPL',
            'slug' => 'inventaris-lab-trpl',
            'description' => 'Manajemen alat praktikum kampus.',
            'partner_name' => 'DTEDI SV UGM',
            'academic_year' => '2026/2027',
            'is_published' => true,
        ]);
        ItemImage::create([
            'item_id' => $item->id,
            'image_path' => 'gallery/demo.png',
            'caption' => 'Tampilan Dashboard',
        ]);

        $this->get('/items/inventaris-lab-trpl')
            ->assertOk()
            ->assertSee('Inventaris Lab TRPL')
            ->assertSee('DTEDI SV UGM')
            ->assertSee('Tampilan Dashboard');
    }

    public function test_contact_form_stores_message_and_dispatches_queue_job(): void
    {
        Queue::fake();

        $response = $this->post('/contact', [
            'name' => 'Misbahul Huda',
            'email' => 'huda@mail.ugm.ac.id',
            'subject' => 'Kolaborasi Proyek',
            'message' => 'Halo, saya ingin menanyakan detail proyek PAD.',
        ]);

        $response->assertRedirect(route('contact.create'));
        $this->assertDatabaseHas('contact_messages', [
            'email' => 'huda@mail.ugm.ac.id',
            'subject' => 'Kolaborasi Proyek',
            'is_read' => false,
        ]);
        Queue::assertPushed(SendContactNotificationJob::class);
    }

    public function test_contact_form_is_rate_limited_to_three_requests_per_minute(): void
    {
        Queue::fake();

        $payload = [
            'name' => 'Penguji',
            'email' => 'penguji@mail.ugm.ac.id',
            'subject' => 'Uji Throttle',
            'message' => 'Pesan uji batas rate limit tiga kali per menit.',
        ];

        for ($i = 0; $i < 3; $i++) {
            $this->post('/contact', $payload)->assertRedirect(route('contact.create'));
        }

        $this->post('/contact', $payload)->assertStatus(429);
    }

    public function test_guest_is_redirected_to_admin_login_for_post_routes(): void
    {
        $this->get('/post/items')->assertRedirect(route('catalog.login'));
        $this->get('/post/dashboard')->assertRedirect(route('catalog.login'));
    }

    public function test_admin_can_login_and_view_dashboard_while_student_is_rejected(): void
    {
        $admin = $this->makeAdmin();
        $student = User::factory()->create([
            'email' => 'student.test@mail.ugm.ac.id',
            'password' => 'password123',
            'user_role' => UserRole::Student,
            'status' => 'active',
        ]);

        $this->post('/admin/login', [
            'email' => $student->email,
            'password' => 'password123',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'password123',
        ])->assertRedirect(route('post.dashboard'));

        $this->get('/post/dashboard')
            ->assertOk()
            ->assertSee('Total Item')
            ->assertSee('Total Kategori')
            ->assertSee('Total Tag')
            ->assertSee('Pesan Belum Dibaca')
            ->assertSee('Item Terbaru');
    }

    public function test_admin_item_store_validates_and_rejects_pdf_thumbnail(): void
    {
        Storage::fake('public');
        $admin = $this->makeAdmin();
        $cat = Category::create(['name' => 'Web App', 'slug' => 'web-app']);

        $this->actingAs($admin)
            ->post('/post/items', [
                'category_id' => $cat->id,
                'title' => '',
                'partner_name' => '',
                'description' => 'pendek',
                'thumbnail' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors(['title', 'partner_name', 'description', 'thumbnail']);
    }

    public function test_admin_replacing_thumbnail_deletes_old_file(): void
    {
        Storage::fake('public');
        $admin = $this->makeAdmin();
        $cat = Category::create(['name' => 'Web App', 'slug' => 'web-app']);
        $tag = Tag::create(['name' => 'Laravel', 'slug' => 'laravel']);

        $oldThumb = UploadedFile::fake()->image('lama.png', 200, 200);
        $this->actingAs($admin)->post('/post/items', [
            'category_id' => $cat->id,
            'title' => 'Proyek Uji Thumbnail',
            'description' => 'Deskripsi lengkap proyek untuk pengujian thumbnail.',
            'partner_name' => 'Mitra Awal',
            'academic_year' => '2026/2027',
            'thumbnail' => $oldThumb,
            'tags' => [$tag->id],
            'is_published' => 1,
        ]);

        $item = Item::firstOrFail();
        $oldPath = $item->thumbnail;
        Storage::disk('public')->assertExists($oldPath);

        $newThumb = UploadedFile::fake()->image('baru.png', 200, 200);
        $this->actingAs($admin)->put("/post/items/{$item->id}", [
            'category_id' => $cat->id,
            'title' => 'Proyek Uji Thumbnail',
            'description' => 'Deskripsi lengkap proyek diperbarui.',
            'partner_name' => 'Mitra Baru',
            'academic_year' => '2026/2027',
            'thumbnail' => $newThumb,
            'tags' => [$tag->id],
            'is_published' => 1,
        ])->assertRedirect(route('post.items.edit', $item));

        $item->refresh();
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($item->thumbnail);
        $this->assertSame('Mitra Baru', $item->partner_name);
    }

    public function test_admin_can_upload_and_delete_gallery_images(): void
    {
        Storage::fake('public');
        $admin = $this->makeAdmin();
        $cat = Category::create(['name' => 'Mobile App', 'slug' => 'mobile-app']);
        $item = Item::create([
            'category_id' => $cat->id,
            'title' => 'Proyek Galeri',
            'slug' => 'proyek-galeri',
            'description' => 'Pengujian galeri gambar admin.',
            'partner_name' => 'TRPL SV UGM',
            'academic_year' => '2026/2027',
        ]);

        $this->actingAs($admin)->post("/post/items/{$item->id}/images", [
            'images' => [
                UploadedFile::fake()->image('galeri1.png'),
                UploadedFile::fake()->image('galeri2.png'),
            ],
            'caption' => 'Dokumentasi Demo',
        ])->assertRedirect(route('post.items.edit', $item));

        $this->assertCount(2, $item->fresh()->images);
        $firstImage = $item->fresh()->images->first();
        Storage::disk('public')->assertExists($firstImage->image_path);

        $this->actingAs($admin)
            ->delete("/post/items/{$item->id}/images/{$firstImage->id}")
            ->assertRedirect(route('post.items.edit', $item));

        $this->assertCount(1, $item->fresh()->images);
        Storage::disk('public')->assertMissing($firstImage->image_path);
    }

    public function test_category_update_invalidates_cache(): void
    {
        $admin = $this->makeAdmin();
        $cat = Category::create(['name' => 'Kategori Lama', 'slug' => 'kategori-lama']);

        $this->get('/items')->assertSee('Kategori Lama');
        $this->assertTrue(Cache::has(Category::CACHE_KEY));

        $this->actingAs($admin)->put("/post/categories/{$cat->id}", [
            'name' => 'Kategori Baru',
            'description' => 'Sudah diperbarui.',
        ])->assertRedirect(route('post.categories.index'));

        $this->assertFalse(Cache::has(Category::CACHE_KEY));
        $this->get('/items')->assertSee('Kategori Baru');
    }

    public function test_public_catalog_rest_api_endpoints_return_resources(): void
    {
        $this->seed(CatalogSeeder::class);
        $item = Item::firstOrFail();

        $this->getJson('/api/items')
            ->assertOk()
            ->assertJsonStructure(['data' => [['id', 'title', 'slug', 'partner_name', 'category', 'tags']], 'links', 'meta']);

        $this->getJson("/api/items/{$item->slug}")
            ->assertOk()
            ->assertJsonPath('data.slug', $item->slug)
            ->assertJsonPath('data.partner_name', $item->partner_name)
            ->assertJsonMissingPath('data.is_published');

        $this->getJson('/api/categories')
            ->assertOk()
            ->assertJsonCount(5, 'data');

        $this->getJson('/api/tags')
            ->assertOk()
            ->assertJsonCount(8, 'data');

        ContactMessage::create([
            'name' => 'Tester',
            'email' => 'tester@mail.ugm.ac.id',
            'subject' => 'Test Inbox',
            'message' => 'Isi pesan pengujian inbox.',
        ]);
        $this->actingAs($this->makeAdmin())->get('/post/messages')->assertOk()->assertSee('Test Inbox');
    }
}

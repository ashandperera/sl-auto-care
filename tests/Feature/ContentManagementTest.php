<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\GalleryItem;
use App\Models\Post;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContentManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'features.phase_two' => true,
            'features.staff_accounts' => true,
            'features.content_management' => true,
        ]);
    }

    // --- Blog / news ---------------------------------------------------------

    public function test_public_only_sees_published_posts(): void
    {
        $published = Post::factory()->published()->create(['title' => 'Live Article']);
        $draft = Post::factory()->create(['title' => 'Hidden Draft']);

        $this->get('/news')->assertOk()->assertSee('Live Article')->assertDontSee('Hidden Draft');
        $this->get("/news/{$published->slug}")->assertOk()->assertSee('Live Article');
        $this->get("/news/{$draft->slug}")->assertNotFound();
    }

    public function test_news_hidden_when_feature_disabled(): void
    {
        config(['features.content_management' => false]);
        Post::factory()->published()->create();

        $this->get('/news')->assertNotFound();
    }

    public function test_admin_can_create_post_and_slug_is_generated(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/content/posts', [
            'title' => 'My First Post', 'body' => 'Hello world', 'status' => 'published',
        ])->assertRedirect();

        $this->assertDatabaseHas('posts', ['slug' => 'my-first-post', 'status' => 'published']);
        $this->assertNotNull(Post::first()->published_at);
    }

    public function test_cashier_cannot_manage_content(): void
    {
        $cashier = User::factory()->cashier()->create();

        $this->actingAs($cashier)->get('/admin/content/posts')->assertForbidden();
    }

    // --- Gallery -------------------------------------------------------------

    /** A genuine 1x1 PNG as an UploadedFile (no GD needed to build it). */
    private function realPng(string $name = 'car.png'): UploadedFile
    {
        $bytes = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+M8AAAMBAQAY3Y2wAAAAAElFTkSuQmCC'
        );
        $path = tempnam(sys_get_temp_dir(), 'png').'.png';
        file_put_contents($path, $bytes);

        return new UploadedFile($path, $name, 'image/png', null, true);
    }

    public function test_admin_uploads_gallery_image_securely(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/content/gallery', [
            'title' => 'Shiny car',
            'category' => 'exterior',
            'alt_text' => 'A shiny car',
            'image' => $this->realPng(),
        ])->assertRedirect();

        $item = GalleryItem::firstOrFail();
        $this->assertNotNull($item->image_path);
        Storage::disk('public')->assertExists($item->image_path);
    }

    public function test_gallery_rejects_non_image_upload(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/content/gallery', [
            'title' => 'Bad', 'category' => 'exterior', 'alt_text' => 'x',
            'image' => UploadedFile::fake()->create('malware.php', 10, 'application/x-php'),
        ])->assertSessionHasErrors('image');

        $this->assertDatabaseCount('gallery_items', 0);
    }

    // --- Reviews -------------------------------------------------------------

    public function test_only_approved_reviews_show_on_about_page(): void
    {
        Review::create(['author_name' => 'Happy Customer', 'rating' => 5, 'body' => 'Brilliant work', 'status' => 'approved', 'approved_at' => now()]);
        Review::create(['author_name' => 'Pending Person', 'rating' => 4, 'body' => 'Not yet shown', 'status' => 'pending']);

        $this->get('/about')->assertOk()->assertSee('Happy Customer')->assertDontSee('Pending Person');
    }

    public function test_admin_can_moderate_review_status(): void
    {
        $admin = User::factory()->admin()->create();
        $review = Review::create(['author_name' => 'X', 'rating' => 3, 'body' => 'ok', 'status' => 'pending']);

        $this->actingAs($admin)->patch("/admin/content/reviews/{$review->id}/status", ['status' => 'approved'])
            ->assertRedirect();

        $this->assertSame('approved', $review->fresh()->status);
        $this->assertNotNull($review->fresh()->approved_at);
    }
}

<?php

namespace Tests\Feature;

use App\Models\News;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NewsManagementTest extends TestCase
{
    use DatabaseTransactions;

    public function test_news_article_is_saved_and_shown_on_public_pages(): void
    {
        Storage::fake('public');

        $this->post(route('admin.news.store'), [
            'title' => 'Cerita makanan lokal',
            'content' => 'Berita kuliner yang disimpan di database.',
            'image' => UploadedFile::fake()->image('berita.jpg'),
        ])->assertRedirect(route('admin.news.index'));

        $news = News::where('title', 'Cerita makanan lokal')->firstOrFail();

        $this->assertDatabaseHas('news', [
            'id' => $news->id,
            'title' => 'Cerita makanan lokal',
            'content' => 'Berita kuliner yang disimpan di database.',
            'image' => $news->image,
        ]);
        Storage::disk('public')->assertExists($news->image_path);

        $this->get(route('berita'))
            ->assertOk()
            ->assertSee('Cerita makanan lokal')
            ->assertSee('Berita kuliner yang disimpan di database.');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Cerita makanan lokal');
    }

    public function test_only_one_news_article_can_be_marked_as_main(): void
    {
        Storage::fake('public');
        $currentMain = News::create([
            'title' => 'Berita utama lama',
            'content' => 'Konten lama',
            'image' => 'images/old.jpg',
            'is_main' => true,
        ]);

        $this->post(route('admin.news.store'), [
            'title' => 'Berita utama baru',
            'content' => 'Konten baru',
            'image' => UploadedFile::fake()->image('baru.jpg'),
            'is_main' => '1',
        ])->assertRedirect(route('admin.news.index'));

        $this->assertDatabaseHas('news', ['id' => $currentMain->id, 'is_main' => false]);
        $this->assertDatabaseHas('news', ['title' => 'Berita utama baru', 'is_main' => true]);
        $this->assertSame(1, News::where('is_main', true)->count());
    }

    public function test_news_article_can_be_updated_and_deleted(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('images/lama.jpg', 'old image');
        $news = News::create([
            'title' => 'Judul lama',
            'content' => 'Konten lama',
            'image' => 'images/lama.jpg',
            'is_main' => false,
        ]);

        $this->put(route('admin.news.update', $news), [
            'title' => 'Judul baru',
            'content' => 'Konten diperbarui',
            'image' => UploadedFile::fake()->image('baru.jpg'),
        ])->assertRedirect(route('admin.news.index'));

        $news->refresh();
        $this->assertSame('Judul baru', $news->title);
        $this->assertSame('Konten diperbarui', $news->content);
        Storage::disk('public')->assertExists($news->image_path);
        Storage::disk('public')->assertMissing('images/lama.jpg');

        $this->delete(route('admin.news.destroy', $news))
            ->assertRedirect(route('admin.news.index'));

        $this->assertDatabaseMissing('news', ['id' => $news->id]);
        Storage::disk('public')->assertMissing($news->image_path);
    }
}

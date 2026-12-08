<?php

namespace Tests\Feature;

use App\Models\Gallery;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GalleryManagementTest extends TestCase
{
    use DatabaseTransactions;

    public function test_uploaded_gallery_photo_is_saved_and_displayed_on_the_public_page(): void
    {
        Storage::fake('public');

        $this->post(route('admin.galleries.store'), [
            'title' => 'Salad segar',
            'image' => UploadedFile::fake()->image('salad.jpg'),
        ])->assertRedirect(route('admin.galleries.index'));

        $gallery = Gallery::where('title', 'Salad segar')->firstOrFail();

        $this->assertDatabaseHas('galleries', [
            'id' => $gallery->id,
            'title' => 'Salad segar',
            'image' => $gallery->image,
        ]);
        Storage::disk('public')->assertExists($gallery->image);

        $this->get(route('galeri'))
            ->assertOk()
            ->assertSee('Salad segar')
            ->assertSee($gallery->image_url);
    }

    public function test_gallery_photo_can_be_deleted_from_storage_and_database(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('images/salad.jpg', 'photo');

        $gallery = Gallery::create([
            'title' => 'Salad segar',
            'image' => 'images/salad.jpg',
        ]);

        $this->delete(route('admin.galleries.destroy', $gallery))
            ->assertRedirect(route('admin.galleries.index'));

        $this->assertDatabaseMissing('galleries', ['id' => $gallery->id]);
        Storage::disk('public')->assertMissing('images/salad.jpg');
    }
}

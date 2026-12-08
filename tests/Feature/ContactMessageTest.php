<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use DatabaseTransactions;

    public function test_contact_form_submission_is_saved_to_database(): void
    {
        $this->post(route('kontak.store'), [
            'subject' => 'Pertanyaan menu',
            'name' => 'Dewi',
            'email' => 'dewi@example.com',
            'message' => 'Apakah ada menu vegetarian?',
        ])->assertRedirect(route('kontak'))
            ->assertSessionHas('success', 'Pesan Anda berhasil dikirim. Terima kasih sudah menghubungi kami.');

        $this->get(route('kontak'))
            ->assertOk()
            ->assertSeeText('Pesan Anda berhasil dikirim. Terima kasih sudah menghubungi kami.')
            ->assertSee('id="contact-status"', false);

        $this->assertDatabaseHas('contact_messages', [
            'subject' => 'Pertanyaan menu',
            'name' => 'Dewi',
            'email' => 'dewi@example.com',
            'message' => 'Apakah ada menu vegetarian?',
        ]);
    }

    public function test_invalid_contact_submission_is_not_saved(): void
    {
        $existingMessages = ContactMessage::count();

        $this->from(route('kontak'))
            ->post(route('kontak.store'), [
                'subject' => 'Pertanyaan menu',
                'name' => 'Dewi',
                'email' => 'not-an-email',
                'message' => 'Pertanyaan',
            ])
            ->assertRedirect(route('kontak'))
            ->assertSessionHasErrors('email');

        $this->assertSame($existingMessages, ContactMessage::count());
    }
}

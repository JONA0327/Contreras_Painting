<?php

namespace Tests\Feature;

use App\Mail\NewLeadNotification;
use App\Models\Lead;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LeadSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_homeowner_can_submit_quote_with_photos(): void
    {
        Mail::fake();
        Storage::fake('public');

        $photos = [
            UploadedFile::fake()->image('front-exterior.jpg', 1200, 800),
            UploadedFile::fake()->image('trim-closeup.png', 800, 600),
        ];

        $response = $this->post('/contact/submit', [
            'full_name' => 'Maria Gonzalez',
            'phone' => '(210) 555-0144',
            'email' => 'maria@example.com',
            'zip_code' => '78258',
            'service_type' => 'Exterior House Painting',
            'project_details' => 'Looking to repaint our two-story Stone Oak stucco home and front trim.',
            'photos' => $photos,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('quote_success');

        $this->assertDatabaseHas('leads', [
            'full_name' => 'Maria Gonzalez',
            'zip_code' => '78258',
            'service_type' => 'Exterior House Painting',
            'status' => 'new',
        ]);

        $lead = Lead::first();
        $this->assertCount(2, $lead->photos);
        foreach ($lead->photos as $storedPath) {
            Storage::disk('public')->assertExists($storedPath);
        }

        Mail::assertSent(NewLeadNotification::class, function (NewLeadNotification $mail) use ($lead) {
            return $mail->lead->id === $lead->id;
        });
    }

    public function test_ajax_modal_submission_returns_json_201(): void
    {
        Mail::fake();

        $response = $this->postJson('/contact/submit', [
            'full_name' => 'David Carter',
            'phone' => '210-555-0192',
            'email' => 'david@example.com',
            'zip_code' => '78209',
            'service_type' => 'Cabinet Painting & Refinishing',
            'project_details' => '24 kitchen cabinet doors and drawers in Alamo Heights.',
        ]);

        $response->assertCreated()
            ->assertJsonPath('status', 'ok');
    }

    public function test_rejects_more_than_five_photos_or_honeypot_spam(): void
    {
        $sixPhotos = collect(range(1, 6))
            ->map(fn ($i) => UploadedFile::fake()->image("photo-{$i}.jpg"))
            ->all();

        $this->postJson('/contact/submit', [
            'full_name' => 'Test User',
            'phone' => '2105550101',
            'email' => 'test@example.com',
            'zip_code' => '78023',
            'service_type' => 'Interior Painting',
            'project_details' => 'Interior living room and hallway repaint.',
            'photos' => $sixPhotos,
        ])->assertUnprocessable()->assertJsonValidationErrors(['photos']);

        $this->postJson('/contact/submit', [
            'full_name' => 'Spam Bot',
            'phone' => '2105550101',
            'email' => 'bot@example.com',
            'zip_code' => '78023',
            'service_type' => 'Interior Painting',
            'project_details' => 'Spam message here.',
            'website_url' => 'https://spam.example.com',
        ])->assertUnprocessable()->assertJsonValidationErrors(['website_url']);
    }
}

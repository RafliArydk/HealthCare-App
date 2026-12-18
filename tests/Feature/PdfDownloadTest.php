<?php

namespace Tests\Feature;

use App\Models\Chat;
use App\Models\Scan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class PdfDownloadTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_download_an_accepted_scan_as_a_private_image_pdf(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put(
            'scans/private.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jKp8AAAAASUVORK5CYII=')
        );

        $user = User::factory()->create();
        $scan = $this->createScan($user, 'accepted', [
            'image_path' => 'scans/private.png',
            'notes' => 'Catatan untuk laporan',
            'initial_analysis' => '**Informasi edukatif**',
        ]);
        Chat::create([
            'user_id' => $user->id,
            'scan_id' => $scan->id,
            'sender' => 'ai',
            'message' => 'Jawaban terkait scan',
        ]);

        $response = $this->actingAs($user)->get(route('scans.download', $scan));

        $response->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('content-disposition', 'attachment; filename="scan-'.$scan->id.'-hasil.pdf"');
        $this->assertStringStartsWith('%PDF-', $response->getContent());
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'scan_id' => $scan->id,
            'event_type' => 'SCAN_PDF_DOWNLOADED',
        ]);
    }

    public function test_scan_pdf_is_hidden_from_guests_other_users_and_non_completed_scans(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $completed = $this->createScan($owner, 'accepted');
        $rejected = $this->createScan($owner, 'rejected');
        $failed = $this->createScan($owner, 'failed');

        $this->get(route('scans.download', $completed))->assertRedirect(route('login'));
        $this->actingAs($otherUser)->get(route('scans.download', $completed))->assertNotFound();
        $this->actingAs($owner)->get(route('scans.download', $rejected))->assertNotFound();
        $this->actingAs($owner)->get(route('scans.download', $failed))->assertNotFound();
    }

    public function test_a_user_can_download_only_their_own_standalone_chat_transcript(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $conversationId = (string) Str::uuid();
        Chat::create(['user_id' => $user->id, 'conversation_id' => $conversationId, 'sender' => 'user', 'message' => 'Pertanyaan mandiri']);
        Chat::create(['user_id' => $user->id, 'conversation_id' => $conversationId, 'sender' => 'ai', 'message' => '**Jawaban**']);
        Chat::create(['user_id' => $otherUser->id, 'conversation_id' => $conversationId, 'sender' => 'user', 'message' => 'Pesan milik pengguna lain']);

        $response = $this->actingAs($user)
            ->withSession(['carebot_direct_conversation_id' => $conversationId])
            ->get(route('chat.download'));

        $response->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('content-disposition', 'attachment; filename="carebot-transkrip.pdf"');
        $this->assertStringStartsWith('%PDF-', $response->getContent());
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'event_type' => 'CHAT_PDF_DOWNLOADED',
            'scan_id' => null,
        ]);
        $this->get(route('chat.index'))
            ->assertOk()
            ->assertSeeText('Pertanyaan mandiri')
            ->assertDontSeeText('Pesan milik pengguna lain');
    }

    public function test_scan_chat_transcript_is_owner_scoped(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $scan = $this->createScan($owner, 'accepted');
        Chat::create([
            'user_id' => $owner->id,
            'scan_id' => $scan->id,
            'sender' => 'user',
            'message' => 'Pertanyaan terkait scan',
        ]);

        $this->actingAs($otherUser)
            ->get(route('chat.download.scan', $scan))
            ->assertNotFound();

        $this->actingAs($owner)
            ->get(route('chat.download.scan', $scan))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_pdf_markdown_removes_raw_html_before_rendering(): void
    {
        $rendered = Str::markdown('**Aman** <script>alert(1)</script>', [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);

        $this->assertStringContainsString('<strong>Aman</strong>', $rendered);
        $this->assertStringNotContainsString('<script>', $rendered);
    }

    private function createScan(User $user, string $status, array $attributes = []): Scan
    {
        return Scan::create(array_merge([
            'user_id' => $user->id,
            'image_path' => 'scans/example.jpg',
            'type' => 'luka',
            'cnn_label' => 'luka',
            'confidence_score' => 0.95,
            'model_version' => 'test-model',
            'status' => $status,
            'initial_analysis' => 'Hasil edukatif',
        ], $attributes));
    }
}

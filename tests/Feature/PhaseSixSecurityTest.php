<?php

namespace Tests\Feature;

use App\Models\Chat;
use App\Models\Scan;
use App\Models\User;
use App\Services\AIService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PhaseSixSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_cannot_open_another_users_chat(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $scan = Scan::create([
            'user_id' => $owner->id,
            'image_path' => 'scans/example.jpg',
            'type' => 'luka',
            'status' => 'rejected',
        ]);

        $response = $this->actingAs($otherUser)->get(route('chat.index', $scan));

        $response->assertNotFound();
    }

    public function test_a_user_cannot_send_chat_messages_to_another_users_scan(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $scan = Scan::create([
            'user_id' => $owner->id,
            'image_path' => 'scans/example.jpg',
            'type' => 'luka',
            'status' => 'rejected',
        ]);

        $response = $this->actingAs($otherUser)->postJson(
            route('chat.send.scan', $scan),
            ['message' => 'Pesan tidak boleh masuk']
        );

        $response->assertNotFound();
    }

    public function test_scan_rejects_invalid_input_before_calling_ai(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(route('scan.store'), [
            'notes' => str_repeat('x', 1001),
            'consent_training' => true,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['image', 'notes']);
    }

    public function test_user_can_send_text_chat_without_an_image(): void
    {
        Http::fake([
            config('services.groq.base_url').'/*' => Http::response([
                'choices' => [
                    ['message' => ['content' => 'Jawaban CareBot']],
                ],
            ]),
        ]);

        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(route('chat.send'), [
            'message' => 'Apa yang harus saya lakukan jika pusing?',
        ]);

        $response->assertOk();
        $this->assertStringContainsString('Jawaban CareBot', $response->json('reply'));
        $this->assertStringContainsString('bukan diagnosis medis', $response->json('reply'));
        $this->assertDatabaseHas('chats', [
            'scan_id' => null,
            'sender' => 'user',
            'message' => 'Apa yang harus saya lakukan jika pusing?',
        ]);
        $this->assertStringContainsString(
            'Jawaban CareBot',
            (string) Chat::whereNull('scan_id')->where('sender', 'ai')->value('message')
        );
    }

    public function test_scan_image_is_only_available_to_owner_or_admin(): void
    {
        Storage::fake('local');
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $scan = Scan::create([
            'user_id' => $owner->id,
            'image_path' => 'scans/private.jpg',
            'type' => 'luka',
            'status' => 'accepted',
        ]);
        Storage::disk('local')->put($scan->image_path, 'image');

        $this->actingAs($otherUser)
            ->get(route('scan.image', $scan))
            ->assertNotFound();

        $this->actingAs($owner)
            ->get(route('scan.image', $scan))
            ->assertOk();
    }

    public function test_chat_image_requires_explicit_training_consent(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(route('chat.send'), [
            'image' => UploadedFile::fake()->image('scan.jpg'),
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['consent_training']);
    }

    public function test_scan_failure_from_groq_is_persisted_as_failed(): void
    {
        Storage::fake('local');
        Http::fake([
            config('services.ai_service.url').'/*' => Http::response([
                'label' => 'luka',
                'confidence_score' => 0.95,
                'model_version' => 'test-model',
            ]),
            config('services.groq.base_url').'/*' => Http::response([], 503),
        ]);
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(route('scan.store'), [
            'image' => UploadedFile::fake()->image('scan.jpg'),
            'consent_training' => true,
        ]);

        $response->assertStatus(502);
        $this->assertDatabaseHas('scans', [
            'user_id' => $user->id,
            'status' => 'failed',
            'error_code' => 'LLM_SERVICE_UNAVAILABLE',
        ]);
    }

    public function test_ai_service_rejects_unknown_cnn_labels(): void
    {
        Http::fake([
            config('services.ai_service.url').'/*' => Http::response([
                'label' => 'unknown',
                'confidence_score' => 0.99,
                'model_version' => 'test-model',
            ]),
        ]);

        $result = app(AIService::class)->predictImage(__FILE__);

        $this->assertFalse($result['success']);
    }

    public function test_scan_audit_contains_execution_time_and_disclaimer(): void
    {
        Storage::fake('local');
        Http::fake([
            config('services.ai_service.url').'/*' => Http::response([
                'label' => 'luka',
                'confidence_score' => 0.95,
                'model_version' => 'test-model',
            ]),
            config('services.groq.base_url').'/*' => Http::response([
                'choices' => [
                    ['message' => ['content' => 'Analisis edukatif']],
                ],
            ]),
        ]);
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(route('scan.store'), [
            'image' => UploadedFile::fake()->image('scan.jpg'),
            'consent_training' => true,
        ]);

        $response->assertOk();
        $scan = Scan::latest('id')->firstOrFail();
        $this->assertStringContainsString('bukan diagnosis medis', $scan->initial_analysis);
        $audit = $scan->auditLogs()->where('event_type', 'SCAN_SUCCESS')->firstOrFail();
        $this->assertIsInt($audit->metadata['execution_time_ms']);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Chat;
use App\Models\Scan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HistoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_delete_a_scan_and_its_related_chats(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $scan = Scan::create([
            'user_id' => $user->id,
            'image_path' => 'scans/demo.jpg',
            'type' => 'luka',
            'status' => 'accepted',
        ]);
        Storage::disk('local')->put($scan->image_path, 'image');
        Chat::create(['scan_id' => $scan->id, 'sender' => 'user', 'message' => 'Apa langkah awalnya?']);

        $this->actingAs($user)
            ->delete(route('history.destroy', $scan))
            ->assertRedirect(route('history.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('scans', ['id' => $scan->id]);
        $this->assertDatabaseMissing('chats', ['scan_id' => $scan->id]);
        Storage::disk('local')->assertMissing($scan->image_path);
    }

    public function test_user_can_clear_chat_history_without_deleting_the_scan(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $scan = Scan::create([
            'user_id' => $user->id,
            'image_path' => 'scans/demo.jpg',
            'type' => 'luka',
            'status' => 'accepted',
        ]);
        Storage::disk('local')->put($scan->image_path, 'image');
        Chat::create(['scan_id' => $scan->id, 'sender' => 'user', 'message' => 'Apa langkah awalnya?']);

        $this->actingAs($user)
            ->get(route('chat.index', $scan))
            ->assertOk()
            ->assertSee('Hapus Chat');

        $this->actingAs($user)
            ->delete(route('chat.history.destroy', $scan))
            ->assertRedirect(route('chat.index', $scan))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('scans', ['id' => $scan->id]);
        $this->assertDatabaseMissing('chats', ['scan_id' => $scan->id]);
        Storage::disk('local')->assertExists($scan->image_path);
    }

    public function test_user_cannot_delete_another_users_scan_or_chat_history(): void
    {
        Storage::fake('local');
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $scan = Scan::create([
            'user_id' => $owner->id,
            'image_path' => 'scans/private.jpg',
            'type' => 'obat',
            'status' => 'accepted',
        ]);
        Storage::disk('local')->put($scan->image_path, 'image');
        Chat::create(['scan_id' => $scan->id, 'sender' => 'user', 'message' => 'Pesan pribadi']);

        $this->actingAs($otherUser)
            ->delete(route('history.destroy', $scan))
            ->assertNotFound();

        $this->delete(route('chat.history.destroy', $scan))
            ->assertNotFound();

        $this->assertDatabaseHas('scans', ['id' => $scan->id]);
        $this->assertDatabaseHas('chats', ['scan_id' => $scan->id, 'message' => 'Pesan pribadi']);
        Storage::disk('local')->assertExists($scan->image_path);
    }
}

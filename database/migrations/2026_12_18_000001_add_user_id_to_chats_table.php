<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chats', function (Blueprint $table): void {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            $table->uuid('conversation_id')->nullable()->after('scan_id');
            $table->index(['user_id', 'scan_id', 'conversation_id', 'created_at']);
        });

        DB::table('chats')->whereNotNull('scan_id')->orderBy('id')->chunkById(100, function ($chats): void {
            $userIds = DB::table('scans')
                ->whereIn('id', $chats->pluck('scan_id'))
                ->pluck('user_id', 'id');

            foreach ($chats as $chat) {
                $userId = $userIds->get($chat->scan_id);
                if ($userId !== null) {
                    DB::table('chats')->where('id', $chat->id)->update(['user_id' => $userId]);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('chats', function (Blueprint $table): void {
            $table->dropIndex(['user_id', 'scan_id', 'conversation_id', 'created_at']);
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn('conversation_id');
        });
    }
};

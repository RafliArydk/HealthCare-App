<?php

namespace App\Http\Controllers;

use App\Models\Scan;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ChatPageController extends Controller
{
    public function __invoke(?Scan $scan = null): View
    {
        if ($scan !== null && $scan->user_id !== Auth::id()) {
            abort(404);
        }

        $directChats = collect();
        if ($scan) {
            $scan->load(['chats' => fn ($query) => $query
                ->where('user_id', Auth::id())
                ->oldest()]);
        } else {
            $conversationId = session('carebot_direct_conversation_id');
            if (! is_string($conversationId) || ! Str::isUuid($conversationId)) {
                $conversationId = (string) Str::uuid();
                session(['carebot_direct_conversation_id' => $conversationId]);
            }

            $directChats = Auth::user()->chats()
                ->whereNull('scan_id')
                ->where('conversation_id', $conversationId)
                ->oldest()
                ->get();
        }

        return view('chat', ['scan' => $scan, 'directChats' => $directChats]);
    }
}

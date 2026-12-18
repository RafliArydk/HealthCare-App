<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        body { color: #1f2937; font-family: DejaVu Sans, sans-serif; font-size: 11px; line-height: 1.55; }
        h1 { color: #075985; font-size: 21px; margin-bottom: 2px; }
        h2 { color: #075985; font-size: 15px; margin: 20px 0 8px; }
        .muted { color: #64748b; }
        .message { border-left: 3px solid #bae6fd; margin: 12px 0; padding: 6px 10px; page-break-inside: avoid; }
        .message-user { border-color: #94a3b8; }
        .message p { margin: 4px 0; }
        .message ul, .message ol { padding-left: 20px; }
        .disclaimer { background: #fff7ed; border: 1px solid #fed7aa; margin-top: 24px; padding: 10px; }
    </style>
</head>
<body>
    <h1>HealthCare</h1>
    <div class="muted">
        Transkrip CareBot · {{ $scan ? 'Terkait Scan #'.$scan->id : 'Chat mandiri' }} ·
        Dicetak {{ $printedAt->format('d M Y, H:i') }}
    </div>

    <h2>Pesan Percakapan</h2>
    @foreach($chats as $chat)
        <div class="message {{ $chat->sender === 'user' ? 'message-user' : '' }}">
            <strong>{{ $chat->sender === 'user' ? 'Pengguna' : 'CareBot' }}</strong>
            <span class="muted"> · {{ $chat->created_at->format('d M Y, H:i') }}</span>
            <div>
                @if($chat->sender === 'ai')
                    {!! \Illuminate\Support\Str::markdown($chat->message, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
                @else
                    {{ $chat->message }}
                @endif
            </div>
        </div>
    @endforeach

    <div class="disclaimer"><strong>Disclaimer medis:</strong> {{ $disclaimer }}</div>
</body>
</html>

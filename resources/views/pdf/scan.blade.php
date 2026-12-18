<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        body { color: #1f2937; font-family: DejaVu Sans, sans-serif; font-size: 11px; line-height: 1.55; }
        h1, h2, h3 { color: #075985; }
        h1 { margin-bottom: 2px; font-size: 21px; }
        h2 { margin: 20px 0 8px; font-size: 15px; }
        .muted { color: #64748b; }
        .metadata { width: 100%; border-collapse: collapse; }
        .metadata td { border-bottom: 1px solid #e2e8f0; padding: 6px 4px; vertical-align: top; }
        .metadata td:first-child { width: 32%; color: #64748b; }
        .scan-image { display: block; max-height: 300px; max-width: 100%; margin: 12px auto; }
        .analysis { margin-top: 10px; }
        .analysis p { margin: 0 0 8px; }
        .analysis ul, .analysis ol { padding-left: 20px; }
        .message { border-left: 3px solid #bae6fd; margin: 10px 0; padding: 5px 10px; }
        .message-user { border-color: #94a3b8; }
        .disclaimer { background: #fff7ed; border: 1px solid #fed7aa; margin-top: 24px; padding: 10px; }
        .page-break { page-break-inside: avoid; }
    </style>
</head>
<body>
    <h1>HealthCare</h1>
    <div class="muted">Laporan edukasi hasil pemeriksaan · Dicetak {{ $printedAt->format('d M Y, H:i') }}</div>

    <h2>Ringkasan Scan #{{ $scan->id }}</h2>
    <table class="metadata">
        <tr><td>Kategori</td><td>{{ ucfirst($scan->type ?? 'Tidak diketahui') }}</td></tr>
        <tr><td>Label model</td><td>{{ \Illuminate\Support\Str::headline($scan->cnn_label ?? 'Tidak diketahui') }}</td></tr>
        <tr><td>Skor confidence</td><td>{{ $scan->confidence_score !== null ? number_format((float) $scan->confidence_score * 100, 1).'%' : 'Tidak tersedia' }} (skor model, bukan probabilitas kebenaran medis)</td></tr>
        <tr><td>Versi model</td><td>{{ $scan->model_version ?: 'Tidak tersedia' }}</td></tr>
        <tr><td>Status</td><td>Selesai</td></tr>
        <tr><td>Tanggal scan</td><td>{{ $scan->created_at->format('d M Y, H:i') }}</td></tr>
        @if($scan->notes)
            <tr><td>Catatan pengguna</td><td>{{ $scan->notes }}</td></tr>
        @endif
    </table>

    @if($image)
        <img class="scan-image" src="{{ $image }}" alt="Gambar scan">
    @else
        <p class="muted">Gambar scan tidak tersedia.</p>
    @endif

    <h2>Hasil Analisis AI</h2>
    <div class="analysis">{!! \Illuminate\Support\Str::markdown($scan->initial_analysis ?? '', ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>

    @if($scan->chats->isNotEmpty())
        <h2>Percakapan CareBot terkait</h2>
        @foreach($scan->chats as $chat)
            <div class="message page-break {{ $chat->sender === 'user' ? 'message-user' : '' }}">
                <strong>{{ $chat->sender === 'user' ? 'Pengguna' : 'CareBot' }}</strong>
                <span class="muted"> · {{ $chat->created_at->format('d M Y, H:i') }}</span>
                <div class="analysis">
                    @if($chat->sender === 'ai')
                        {!! \Illuminate\Support\Str::markdown($chat->message, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
                    @else
                        {{ $chat->message }}
                    @endif
                </div>
            </div>
        @endforeach
    @endif

    <div class="disclaimer"><strong>Disclaimer medis:</strong> {{ $disclaimer }}</div>
</body>
</html>

<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Chat;
use App\Models\Scan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PdfDownloadController extends Controller
{
    private const DISCLAIMER = 'Informasi ini bersifat edukatif, bukan diagnosis atau resep, dan tidak menggantikan pemeriksaan tenaga kesehatan. Hubungi tenaga kesehatan untuk kondisi berat atau darurat.';

    public function scan(Scan $scan): Response
    {
        $scan = Auth::user()->scans()->with([
            'chats' => fn ($query) => $query->where('user_id', Auth::id())->oldest(),
        ])->findOrFail($scan->id);

        abort_unless($scan->status === 'accepted', 404);

        $disk = Storage::disk('local');
        $image = null;
        if ($disk->exists($scan->image_path)) {
            $path = $disk->path($scan->image_path);
            $mimeType = mime_content_type($path);
            if (in_array($mimeType, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'], true)) {
                $image = 'data:'.$mimeType.';base64,'.base64_encode($disk->get($scan->image_path));
            }
        }

        $contents = Pdf::loadView('pdf.scan', [
            'scan' => $scan,
            'image' => $image,
            'printedAt' => now(),
            'disclaimer' => self::DISCLAIMER,
        ])->setOptions(['isRemoteEnabled' => false])->output();

        AuditLog::create([
            'user_id' => Auth::id(),
            'scan_id' => $scan->id,
            'event_type' => 'SCAN_PDF_DOWNLOADED',
            'metadata' => ['format' => 'pdf'],
        ]);

        return response($contents, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="scan-'.$scan->id.'-hasil.pdf"',
        ]);
    }

    public function directChat(): Response
    {
        $chats = Chat::query()
            ->where('user_id', Auth::id())
            ->whereNull('scan_id')
            ->where('conversation_id', session('carebot_direct_conversation_id'))
            ->oldest()
            ->get();

        abort_if($chats->isEmpty(), 404);

        return $this->chatTranscript($chats, null);
    }

    public function scanChat(Scan $scan): Response
    {
        $scan = Auth::user()->scans()->findOrFail($scan->id);
        $chats = $scan->chats()
            ->where('user_id', Auth::id())
            ->oldest()
            ->get();

        abort_if($chats->isEmpty(), 404);

        return $this->chatTranscript($chats, $scan);
    }

    private function chatTranscript(Collection $chats, ?Scan $scan): Response
    {
        $contents = Pdf::loadView('pdf.chat', [
            'chats' => $chats,
            'scan' => $scan,
            'printedAt' => now(),
            'disclaimer' => self::DISCLAIMER,
        ])->setOptions(['isRemoteEnabled' => false])->output();

        AuditLog::create([
            'user_id' => Auth::id(),
            'scan_id' => $scan?->id,
            'event_type' => 'CHAT_PDF_DOWNLOADED',
            'metadata' => ['format' => 'pdf'],
        ]);

        $filename = $scan ? 'carebot-scan-'.$scan->id.'-transkrip.pdf' : 'carebot-transkrip.pdf';

        return response($contents, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}

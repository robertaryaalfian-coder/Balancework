<?php

namespace App\Http\Controllers;

use App\Models\AiMessage;
use App\Models\AiSession;
use App\Services\AiAdvisorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdvisorController extends Controller
{
    public function __construct(
        private readonly AiAdvisorService $advisorService
    ) {}

    public function index(Request $request): View
    {
        $user = Auth::user();

        $sessions = AiSession::where('user_id', $user->user_id)
            ->orderByRaw("FIELD(session_status, 'OPEN', 'CLOSED')")
            ->orderByDesc('started_at')
            ->get();

        $activeSessionId = $request->integer('session');
        $activeSession = $activeSessionId
            ? $sessions->firstWhere('ai_session_id', $activeSessionId)
            : $sessions->first();

        if ($activeSession) {
            $activeSession->load('messages');
        }

        $context = $this->advisorService->buildUserContext($user);

        return view('advisor.index', compact('sessions', 'activeSession', 'context'));
    }

    public function storeSession(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'session_title' => ['required', 'string', 'max:180'],
            'context_type' => ['required', 'in:WORK,ACADEMIC,PERSONAL,GENERAL'],
            'initial_message' => ['nullable', 'string', 'max:2000'],
        ]);

        $user = Auth::user();

        $session = AiSession::create([
            'user_id' => $user->user_id,
            'session_title' => $validated['session_title'],
            'context_type' => $validated['context_type'],
            'started_at' => now(),
            'session_status' => 'OPEN',
        ]);

        // Pesan pembuka sistem / asisten otomatis
        AiMessage::create([
            'ai_session_id' => $session->ai_session_id,
            'sender_role' => 'ASSISTANT',
            'message_content' => "Halo {$user->full_name}! Sesi diskusi konteks **{$session->context_type}** telah siap. Ceritakan kendala jadwal, tugas, atau kelelahan yang sedang Anda alami.",
        ]);

        if (!empty($validated['initial_message'])) {
            $this->advisorService->sendMessage($user, $session, $validated['initial_message']);
        }

        return redirect()->route('advisor.index', ['session' => $session->ai_session_id]);
    }

    public function sendMessage(Request $request, int $sessionId): RedirectResponse
    {
        $validated = $request->validate([
            'message_content' => ['required', 'string', 'max:2000'],
        ]);

        $user = Auth::user();
        $session = AiSession::where('user_id', $user->user_id)
            ->where('session_status', 'OPEN')
            ->findOrFail($sessionId);

        $this->advisorService->sendMessage($user, $session, $validated['message_content']);

        return redirect()->route('advisor.index', ['session' => $session->ai_session_id]);
    }

    public function saveRecommendation(int $messageId): RedirectResponse
    {
        $user = Auth::user();
        $message = AiMessage::with('session')
            ->where('sender_role', 'ASSISTANT')
            ->findOrFail($messageId);

        abort_if($message->session->user_id !== $user->user_id, 403);

        $this->advisorService->saveAsRecommendation($user, $message->session, $message->message_content);

        return back()->with('success', 'Saran AI berhasil disimpan ke daftar Rekomendasi di Dashboard!');
    }

    public function closeSession(int $sessionId): RedirectResponse
    {
        $session = AiSession::where('user_id', Auth::id())->findOrFail($sessionId);
        $session->update([
            'session_status' => 'CLOSED',
            'ended_at' => now(),
        ]);

        return back()->with('success', 'Sesi percakapan telah ditutup.');
    }

    public function destroySession(int $sessionId): RedirectResponse
    {
        AiSession::where('user_id', Auth::id())->findOrFail($sessionId)->delete();

        return redirect()->route('advisor.index')->with('success', 'Riwayat sesi dihapus.');
    }
}
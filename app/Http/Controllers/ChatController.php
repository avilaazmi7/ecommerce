<?php
namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\ChatMessage;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // ─── INDEX (Daftar Chat) ──────────────────────────────────
    public function index()
    {
        $me = Auth::user();

        if ($me->role === 'user') {
            $chats = Chat::with(['penjual', 'pesanan', 'latestMessage'])
                ->where('user_id', $me->ID)
                ->orderByDesc('updated_at')
                ->get();
        } else {
            $chats = Chat::with(['user', 'pesanan', 'latestMessage'])
                ->where('penjual_id', $me->ID)
                ->orderByDesc('updated_at')
                ->get();
        }

        // Hitung total unread
        $totalUnread = 0;
        foreach ($chats as $chat) {
            $chat->unread_count = $chat->unreadCount($me->ID);
            $totalUnread += $chat->unread_count;
        }

        return view('chat.index', compact('chats', 'totalUnread'));
    }

    public function show($id)
    {
        $me   = Auth::user();
        $chat = Chat::with(['user', 'penjual', 'pesanan.detail.produk', 'messages.sender'])
            ->findOrFail($id);

        if ($me->ID !== $chat->user_id && $me->ID !== $chat->penjual_id) {
            abort(403, 'Anda tidak memiliki akses ke percakapan ini.');
        }

        // ✅ AUTO WELCOME MESSAGE dari penjual jika chat baru & dibuka oleh user
        if ($chat->messages->isEmpty() && $me->role === 'user') {
            $pesanan   = $chat->pesanan;
            $firstItem = $pesanan->detail->first();
            $produkNama = $firstItem?->produk?->nama ?? 'produk Anda';

            $welcomeText =
                "Halo! Butuh pembaruan atau memiliki pertanyaan tentang pembelian Anda?\n" .
                "Saya di sini untuk membantu!";

            ChatMessage::create([
                'chat_id'   => $chat->id,
                'sender_id' => $chat->penjual_id,
                'pesan'     => $welcomeText,
                'is_read'   => true,
            ]);

            // Refresh chat & messages setelah insert
            $chat->load('messages.sender');
        }

        // ✅ SELALU flash session pesanan (bukan hanya saat chat baru)
        if ($me->role === 'user') {
            $pesanan    = $chat->pesanan;
            $produkNama = $pesanan->detail
                ->map(fn($d) => $d->produk?->nama_produk)
                ->filter()
                ->unique()
                ->implode(', ');
            $produkNama = $produkNama ?: 'produk Anda';
            $jumlahItem = $pesanan->detail->count();
            $kode       = $pesanan->kode_pesanan ?? '#' . $chat->pesanan_id;
            $total      = 'Rp' . number_format($pesanan->total_harga ?? 0, 0, ',', '.');
            $waktuPesan = optional($pesanan->created_at)->format('d-m-Y H:i') ?? '-';
            $status     = ucfirst($pesanan->status ?? 'diproses');

            session()->flash('welcome_pesanan', [
                'nama'   => $produkNama,
                'jumlah' => $jumlahItem,
                'total'  => $total,
                'kode'   => $kode,
                'waktu'  => $waktuPesan,
                'status' => $status,
                'fotos'  => $pesanan->detail->take(3)->map(function ($d) {  // ← DI SINI
                                $foto = $d->produk?->foto;
                                if (!$foto) return null;
                                $first = explode('|', $foto)[0];
                                if (str_contains($first, ':')) {
                                    [, $path] = explode(':', $first, 2);
                                    return trim($path) ?: null;
                                }
                                return trim($first) ?: null;
                            })->filter()->values()->toArray(),
            ]);
        }

        $messages = $chat->messages;

        ChatMessage::where('chat_id', $id)
            ->where('sender_id', '!=', $me->ID)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        if ($me->role === 'user') {
            $allChats = Chat::with(['penjual', 'latestMessage', 'pesanan'])
                ->where('user_id', $me->ID)
                ->where('id', '!=', $id)
                ->orderByDesc('updated_at')
                ->get();
        } else {
            $allChats = Chat::with(['user', 'latestMessage', 'pesanan'])
                ->where('penjual_id', $me->ID)
                ->where('id', '!=', $id)
                ->orderByDesc('updated_at')
                ->get();
        }

        foreach ($allChats as $c) {
            $c->unread_count = $c->unreadCount($me->ID);
        }

        return view('chat.show', compact('chat', 'messages', 'allChats'));
    }

    // ─── CREATE OR GET (AJAX) ─────────────────────────────────
    public function createOrGet(Request $request)
    {
        try {
            $request->validate([
                'pesanan_id' => 'required|exists:pesanan,id',
            ]);

            $me      = Auth::user();
            $pesanan = Pesanan::with('detail.produk')->findOrFail($request->pesanan_id);

            // Validasi akses - pastikan user yang chat adalah pemilik pesanan atau penjual
            if ($me->role === 'user' && $pesanan->user_id != $me->ID) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses ke pesanan ini.'
                ], 403);
            }

            // Cari penjual dari detail produk
            $penjualId = null;
            foreach ($pesanan->detail as $detail) {
                if ($detail->produk && $detail->produk->user_id) {
                    $penjualId = $detail->produk->user_id;
                    break;
                }
            }

            if (!$penjualId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Penjual tidak ditemukan.'
                ], 404);
            }

            // Cek apakah chat sudah ada
            $chat = Chat::where('pesanan_id', $pesanan->id)->first();

            if (!$chat) {
                // Buat chat baru - TANPA status
                $chat = Chat::create([
                    'user_id'    => $pesanan->user_id,
                    'penjual_id' => $penjualId,
                    'pesanan_id' => $pesanan->id,
                ]);
            }

            return response()->json([
                'success'      => true,
                'chat_id'      => $chat->id,
                'redirect_url' => route('chat.show', $chat->id),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat chat: ' . $e->getMessage(),
            ], 500);
        }
    }

    // ─── SEND (AJAX) ──────────────────────────────────────────
    public function send(Request $request, $chatId)
    {
        $request->validate(['pesan' => 'required|string|max:2000']);

        $me   = Auth::user();
        $chat = Chat::findOrFail($chatId);

        if ($me->ID !== $chat->user_id && $me->ID !== $chat->penjual_id) {
            abort(403);
        }

        $msg = ChatMessage::create([
            'chat_id'   => $chat->id,
            'sender_id' => $me->ID,
            'pesan'     => trim($request->pesan),
            'is_read'   => false,
        ]);

        // Update timestamp chat
        $chat->last_message_at = now();
        $chat->save();

        return response()->json([
            'success' => true,
            'message' => [
                'id'          => $msg->id,
                'pesan'       => $msg->pesan,
                'sender_id'   => $msg->sender_id,
                'sender_name' => $me->name,
                'is_me'       => true,
                'waktu'       => $msg->created_at->format('H:i'),
                'tanggal'     => $msg->created_at->format('d M Y'),
                'formatted_time' => $msg->formatted_time,
            ],
        ]);
    }

    // ─── POLL (AJAX) ──────────────────────────────────────────
    public function poll(Request $request, $chatId)
    {
        $me   = Auth::user();
        $chat = Chat::findOrFail($chatId);

        if ($me->ID !== $chat->user_id && $me->ID !== $chat->penjual_id) {
            abort(403);
        }

        $since    = $request->input('since', 0);
        $messages = ChatMessage::with('sender')
            ->where('chat_id', $chatId)
            ->where('id', '>', $since)
            ->orderBy('created_at')
            ->get()
            ->map(function ($msg) use ($me) {
                return [
                    'id'          => $msg->id,
                    'pesan'       => $msg->pesan,
                    'sender_id'   => $msg->sender_id,
                    'sender_name' => $msg->sender->name,
                    'is_me'       => $msg->sender_id === $me->ID,
                    'waktu'       => $msg->created_at->format('H:i'),
                    'tanggal'     => $msg->created_at->format('d M Y'),
                    'formatted_time' => $msg->formatted_time,
                ];
            });

        // Tandai dibaca
        ChatMessage::where('chat_id', $chatId)
            ->where('sender_id', '!=', $me->ID)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['success' => true, 'messages' => $messages]);
    }

    // ─── UNREAD COUNT ─────────────────────────────────────────
    public function unreadCount()
    {
        $me = Auth::user();

        $count = ChatMessage::whereHas('chat', function ($q) use ($me) {
                if ($me->role === 'user') {
                    $q->where('user_id', $me->ID);
                } else {
                    $q->where('penjual_id', $me->ID);
                }
            })
            ->where('sender_id', '!=', $me->ID)
            ->where('is_read', false)
            ->count();

        return response()->json(['unread_count' => $count]);
    }
}
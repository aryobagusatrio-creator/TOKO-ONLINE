<?php

namespace App\Http\Controllers;

use App\Helpers\ImageHelper;
use App\Models\{ChatRoom, Pesan, Pesanan, Produk, LogAktivitas};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PesanController extends Controller
{
    public function customerIndex(Request $request)
    {
        abort_unless((string) auth()->user()->role === '2', 403, 'Halaman ini khusus untuk customer.');

        if ($request->filled('produk_id')) {
            $produk = Produk::where('status', true)->findOrFail((int) $request->query('produk_id'));
            $room = ChatRoom::firstOrCreate([
                'user_id' => auth()->id(),
                'produk_id' => $produk->id,
            ]);

            return redirect()->route('customer.pesan.room', ['room' => $room->id]);
        }

        $rooms = ChatRoom::with(['produk', 'latestMessage'])
            ->where('user_id', auth()->id())
            ->withCount([
                'messages as unread_count' => fn ($q) => $q->where('pengirim', 'admin')->where('is_read', false),
            ])
            ->orderByDesc('updated_at')
            ->get();

        return view('frontend.pesan', [
            'rooms' => $rooms,
            'produkList' => Produk::where('status', true)->orderBy('nama_produk')->get(),
        ]);
    }

    public function customerRoom(ChatRoom $room)
    {
        abort_unless((string) auth()->user()->role === '2', 403, 'Halaman ini khusus untuk customer.');
        abort_unless($room->user_id === auth()->id(), 403);

        Pesan::where('chat_room_id', $room->id)
            ->where('pengirim', 'admin')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $room->load(['produk.kategori', 'messages.sender']);

        $pesananList = Pesanan::where('user_id', auth()->id())
            ->where('produk_id', $room->produk_id)
            ->latest()
            ->get(['id', 'kode_pesanan', 'created_at', 'status']);

        return view('frontend.pesan_room', [
            'room' => $room,
            'produk' => $room->produk,
            'messages' => $room->messages,
            'pesananList' => $pesananList,
        ]);
    }

    public function customerSend(Request $request, ChatRoom $room)
    {
        abort_unless((string) auth()->user()->role === '2', 403, 'Hanya customer yang dapat mengirim pesan ini.');
        abort_unless($room->user_id === auth()->id(), 403);

        $data = $request->validate([
            'isi' => 'required|string|max:2000',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'video' => 'nullable|file|mimetypes:video/mp4,video/webm,video/quicktime,video/x-msvideo,video/x-matroska|max:25600',
        ]);

        $fotoPath = $request->hasFile('foto') ? ImageHelper::upload($request->file('foto')) : null;
        $videoPath = null;
        if ($request->hasFile('video')) {
            $videoFile = $request->file('video');
            $dir = public_path('uploads/pesan');
            File::ensureDirectoryExists($dir);
            $ext = strtolower($videoFile->getClientOriginalExtension() ?: 'mp4');
            if (!in_array($ext, ['mp4', 'webm', 'mov', 'avi', 'mkv'], true)) {
                $ext = 'mp4';
            }
            $videoName = Str::uuid() . '.' . $ext;
            $videoFile->move($dir, $videoName);
            $videoPath = 'uploads/pesan/' . $videoName;
        }

        Pesan::create([
            'chat_room_id' => $room->id,
            'customer_id' => auth()->id(),
            'sender_id' => auth()->id(),
            'pengirim' => 'pengguna',
            'produk_id' => $room->produk_id,
            'isi' => $data['isi'],
            'is_komplain' => false,
            'kode_pesanan' => null,
            'foto' => $fotoPath,
            'video' => $videoPath,
            'is_read' => false,
        ]);

        $room->touch();

        $lampiran = [];
        if ($fotoPath) {
            $lampiran[] = 'foto';
        }
        if ($videoPath) {
            $lampiran[] = 'video';
        }
        $infoLampiran = $lampiran ? ' dengan lampiran ' . implode(' & ', $lampiran) : '';

        LogAktivitas::catat(
            'Pesan',
            'Pesan Customer',
            'Customer "' . auth()->user()->nama . '" mengirim pesan' . $infoLampiran . ' pada produk "' . ($room->produk?->nama_produk ?? '#' . $room->produk_id) . '".'
        );

        return redirect()->route('customer.pesan.room', $room)
            ->with('success', 'Pesan berhasil dikirim ke Admin.');
    }

    public function customerStore(Request $request)
    {
        abort_unless((string) auth()->user()->role === '2', 403, 'Hanya customer yang dapat mengirim pesan ini.');

        $data = $request->validate([
            'produk_id' => 'required|integer|exists:produk,id',
            'isi' => 'required|string|max:2000',
        ]);

        $room = ChatRoom::firstOrCreate([
            'user_id' => auth()->id(),
            'produk_id' => (int) $data['produk_id'],
        ]);

        Pesan::create([
            'chat_room_id' => $room->id,
            'customer_id' => auth()->id(),
            'sender_id' => auth()->id(),
            'pengirim' => 'pengguna',
            'produk_id' => $room->produk_id,
            'isi' => $data['isi'],
            'is_read' => false,
        ]);

        $room->touch();

        LogAktivitas::catat(
            'Pesan',
            'Pesan Customer',
            'Customer "' . auth()->user()->nama . '" mengirim pesan di ruang chat produk "' . ($room->produk?->nama_produk ?? '#' . $room->produk_id) . '".'
        );

        return redirect()->route('customer.pesan.room', $room)
            ->with('success', 'Pesan berhasil dikirim ke Admin.');
    }

    public function backendIndex()
    {
        $rooms = ChatRoom::with(['user', 'produk', 'latestMessage'])
            ->whereHas('messages')
            ->withCount([
                'messages as unread_count' => fn ($q) => $q->where('pengirim', 'pengguna')->where('is_read', false),
            ])
            ->orderByDesc('updated_at')
            ->get();

        return view('backend.v_pesan.index', [
            'rooms' => $rooms,
        ]);
    }

    public function backendShow(ChatRoom $room)
    {
        Pesan::where('chat_room_id', $room->id)
            ->where('pengirim', 'pengguna')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $room->load(['user', 'produk.kategori', 'messages.sender']);

        return view('backend.v_pesan.show', [
            'room' => $room,
            'customer' => $room->user,
            'produk' => $room->produk,
            'messages' => $room->messages,
        ]);
    }

    public function backendReply(Request $request, ChatRoom $room)
    {
        $data = $request->validate([
            'isi' => 'required|string|max:2000',
        ]);

        Pesan::create([
            'chat_room_id' => $room->id,
            'customer_id' => $room->user_id,
            'sender_id' => auth()->id(),
            'pengirim' => 'admin',
            'produk_id' => $room->produk_id,
            'isi' => $data['isi'],
            'is_read' => false,
        ]);

        $room->touch();

        LogAktivitas::catat(
            'Pesan',
            'Balas Pesan',
            'Membalas pesan customer "' . ($room->user?->nama ?? '-') . '" pada produk "' . ($room->produk?->nama_produk ?? '#' . $room->produk_id) . '".'
        );

        return redirect()->route('backend.pesan.show', $room)
            ->with('success', 'Balasan berhasil dikirim.');
    }
}

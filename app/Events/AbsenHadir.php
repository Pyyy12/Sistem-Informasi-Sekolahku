<?php

namespace App\Events;

use App\Models\Absensi;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast; // Wajib ada
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AbsenHadir implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $absen;

    /**
     * Membuat instance event baru.
     */
    public function __construct(Absensi $absen)
    {
        // Ambil data absen beserta relasi user-nya
        $this->absen = $absen->load('user');
    }

    /**
     * Menentukan di channel mana event akan disiarkan.
     */
    public function broadcastOn(): array
    {
        // Menggunakan Channel publik agar mudah dipantau oleh dashboard guru
        return [
            new Channel('monitoring-absen'),
        ];
    }

    /**
     * Menentukan nama event yang akan diterima di sisi client (JavaScript).
     */
    public function broadcastAs(): string
    {
        return 'absen.hadir';
    }
}
<?php

/**
 * ============================================================
 * ROUTES — BROADCAST CHANNELS (routes/channels.php)
 * ============================================================
 * Mendefinisikan otorisasi channel untuk real-time broadcasting
 * (WebSockets via Pusher/Reverb/Laravel Echo).
 *
 * ALUR:
 *  Client subscribe channel → Laravel verifikasi otorisasi
 * ============================================================
 */

use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

// ── Private Channel: user.{id} ────────────────────────────────
// Hanya user dengan ID yang sama yang boleh subscribe
Broadcast::channel('App.Models.User.{id}', function (User $user, int $id) {
    return (int) $user->id === (int) $id;
});

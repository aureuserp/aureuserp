<?php

use App\Models\EdgeDevice;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('edge.{publicId}', function (EdgeDevice $device, string $publicId): bool {
    return $device->isUsable() && hash_equals($device->public_id, $publicId);
}, ['guards' => ['sanctum']]);

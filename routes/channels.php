<?php
use App\Models\User;
use App\Models\Doctor;

Broadcast::channel('chat.{id}.{type}', function ($user, $id, $type) {
    if ($type === 'user' && auth('web')->check()) {
        return auth('web')->id() === (int) $id;
    }
    if ($type === 'doctor' && auth('doctor')->check()) {
        return auth('doctor')->id() === (int) $id;
    }
    return false;
});

<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('company.{id}', function ($user, $id) {
    // Debug: log what values are being compared
    \Illuminate\Support\Facades\Log::info('[Broadcasting] Channel auth attempt', [
        'channel' => "company.{$id}",
        'user_id' => $user->id ?? 'NULL',
        'user_active_company_id' => $user->active_company_id ?? 'NULL',
        'requested_company_id' => $id,
        'user_class' => get_class($user),
        'db_connection' => $user->getConnectionName(),
    ]);

    // Primary check: active company matches
    if ((int) ($user->active_company_id ?? 0) === (int) $id) {
        return true;
    }

    // Fallback: user belongs to the company via pivot table
    return $user->companies()->where('companies.id', $id)->exists();
});

<?php

use App\Models\Admin;

if (!function_exists('auth_admin')) {
    function auth_admin(): ?Admin
    {
        return Admin::where('id', session('admin_id'))->where('activo', true)->first();
    }
}

if (!function_exists('auth_admin_nombre')) {
    function auth_admin_nombre(): string
    {
        $admin = auth_admin();

        return $admin?->nombre ?? 'A';
    }
}

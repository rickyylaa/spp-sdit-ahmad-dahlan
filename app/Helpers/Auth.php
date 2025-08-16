<?php

use Illuminate\Support\Facades\Auth;

if (!function_exists('AuthAdmin')) {
    function AuthAdmin()
    {
        $user = Auth::user();
        return $user && $user->role === 'admin' ? $user->admin : null;
    }
}

if (!function_exists('AuthKepsek')) {
    function AuthKepsek()
    {
        $user = Auth::user();
        return $user && $user->role === 'kepsek' ? $user->kepsek : null;
    }
}

if (!function_exists('AuthOperator')) {
    function AuthOperator()
    {
        $user = Auth::user();
        return $user && $user->role === 'operator' ? $user->operator : null;
    }
}

if (!function_exists('AuthWali')) {
    function AuthWali()
    {
        $user = Auth::user();
        return $user && $user->role === 'wali' ? $user->wali : null;
    }
}

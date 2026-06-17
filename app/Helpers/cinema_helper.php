<?php

if (!function_exists('format_rupiah')) {
    function format_rupiah($angka)
    {
        return 'Rp ' . number_format($angka, 0, ',', '.');
    }
}

// RBAC Implementation
if (!function_exists('can')) {
    function can($permission)
    {
        $auth = new \App\Libraries\AuthLibrary();
        return $auth->hasPermission($permission); 
    }
}

if (!function_exists('hasRole')) {
    function hasRole($role)
    {
        $auth = new \App\Libraries\AuthLibrary();
        return $auth->hasRole($role);
    }
}

<?php
// Pembatasan role di sisi backend. Panggil require_role() setelah file ini dimuat.
require_once __DIR__ . '/auth_check.php';

function require_role(string $role): void
{
    global $user;
    if ($user['role'] !== $role) {
        abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
    }
}

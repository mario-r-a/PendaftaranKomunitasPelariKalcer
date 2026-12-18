<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Admin
    |--------------------------------------------------------------------------
    |
    | Daftar email (dipisah koma) yang boleh membuka dashboard admin dan
    | menghapus pendaftar. Akun lain, termasuk yang masuk lewat Google,
    | hanya pengguna biasa.
    |
    */

    'admin_emails' => array_values(array_filter(array_map(
        static fn (string $email): string => strtolower(trim($email)),
        explode(',', (string) env('ADMIN_EMAILS', '')),
    ))),

];

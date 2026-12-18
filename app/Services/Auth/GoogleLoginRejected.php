<?php

namespace App\Services\Auth;

use RuntimeException;

/**
 * Akun Google tidak bisa dipakai untuk masuk. Pesannya aman ditampilkan ke pengunjung.
 */
class GoogleLoginRejected extends RuntimeException {}

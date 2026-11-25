<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ConfirmsPasswords;

class ConfirmPasswordController extends Controller
{
    /* Konfirmasi kata sandi sebelum pengguna melanjutkan. */

    use ConfirmsPasswords;

    /**
     * Tujuan pengalihan jika alamat tujuan semula tidak tersedia.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Atur ketentuan akses untuk proses ini.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
}

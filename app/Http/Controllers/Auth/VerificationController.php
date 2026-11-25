<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\VerifiesEmails;

class VerificationController extends Controller
{
    /* Verifikasi alamat email pengguna. */

    use VerifiesEmails;

    /**
     * Halaman tujuan setelah alamat email terverifikasi.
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
        $this->middleware('signed')->only('verify');
        $this->middleware('throttle:6,1')->only('verify', 'resend');
    }
}

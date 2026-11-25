<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ResetsPasswords;

class ResetPasswordController extends Controller
{
    /* Pengaturan ulang kata sandi melalui tautan yang dikirim lewat email. */

    use ResetsPasswords;

    /**
     * Halaman tujuan setelah kata sandi diatur ulang.
     *
     * @var string
     */
    protected $redirectTo = '/home';
}

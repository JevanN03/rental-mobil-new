<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;

class ForgotPasswordController extends Controller
{
    /* Pengaturan ulang kata sandi melalui tautan yang dikirim lewat email. */

    use SendsPasswordResetEmails;
}

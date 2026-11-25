<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class LoginController extends Controller
{
    /* Proses masuk dan pembatasan percobaan masuk. */

    use AuthenticatesUsers;

    /**
     * Jumlah kegagalan masuk yang diizinkan sebelum akses dibatasi.
     *
     * @var int
     */
    protected $maxAttempts = 5;

    /**
     * Lama pembatasan percobaan masuk dalam menit.
     *
     * @var int
     */
    protected $decayMinutes = 1;

    /**
     * Beri tahu pengguna berapa lama ia perlu menunggu sebelum mencoba lagi.
     *
     * @param  Request  $request
     * @return Response
     *
     * @throws ValidationException
     */
    protected function sendLockoutResponse(Request $request)
    {
        $key = $this->throttleKey($request);
        $lockoutSeconds = $this->decayMinutes * 60;

        // Mulai kembali masa tunggu 60 detik saat batas percobaan tercapai.
        $this->limiter()->clear($key);
        for ($i = 0; $i <= $this->maxAttempts; $i++) {
            $this->limiter()->hit($key, $lockoutSeconds);
        }

        $seconds = $this->limiter()->availableIn($key);

        throw ValidationException::withMessages([
            $this->username() => ["Terlalu banyak percobaan masuk. Silakan coba lagi dalam {$seconds} detik."],
        ])->status(Response::HTTP_TOO_MANY_REQUESTS);
    }

    /**
     * Tampilkan alasan kegagalan masuk.
     *
     * @param  Request  $request
     * @return Response
     *
     * @throws ValidationException
     */
    protected function sendFailedLoginResponse(Request $request)
    {
        throw ValidationException::withMessages([
            $this->username() => ['Kredensial yang Anda masukkan tidak cocok dengan data kami.'],
        ]);
    }

    /**
     * Tentukan halaman tujuan sesuai peran pengguna.
     *
     * @return string
     */
    protected function redirectTo()
    {
        if (auth()->user()->role === 'admin') {
            return '/admin';
        }
        return '/';
    }

    /**
     * Langkah setelah identitas pengguna berhasil diverifikasi.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function authenticated(Request $request, $user)
    {
        if ($user->role === 'admin') {
            session()->forget('url.intended');
            return redirect('/admin');
        }
    }

    /**
     * Atur ketentuan akses untuk proses ini.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
}

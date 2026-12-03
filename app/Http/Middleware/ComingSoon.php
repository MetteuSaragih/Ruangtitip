<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Menutup situs untuk umum dengan halaman "Segera hadir" selama COMING_SOON=true.
 *
 * - Tim tetap bisa membuka situs asli: kunjungi alamat mana saja dengan ?akses=COMING_SOON_KEY
 *   sekali, lalu browser itu diberi cookie akses selama 30 hari.
 * - Callback pembayaran/pengiriman dan halaman legal tetap terbuka.
 * - Ganti COMING_SOON_KEY untuk mencabut semua akses yang sudah diberikan.
 */
class ComingSoon
{
    private const COOKIE = 'rt_preview';

    /** Jalur yang tetap terbuka untuk umum. */
    private const OPEN_PATHS = [
        'tripay/callback',
        'biteship/webhook',
        'syarat-ketentuan',
        'kebijakan-privasi',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if (! config('app.coming_soon')) {
            return $next($request);
        }

        $key = (string) config('app.coming_soon_key');
        $token = $key !== '' ? hash('sha256', 'rt-preview|' . $key) : null;

        // Buka kunci lewat ?akses=KUNCI, lalu bersihkan alamatnya.
        $given = $request->query('akses');
        if ($token && is_string($given) && hash_equals($key, $given)) {
            $query = $request->query();
            unset($query['akses']);
            $url = $request->url() . ($query ? '?' . http_build_query($query) : '');

            return redirect()->to($url)->withCookie(
                cookie(self::COOKIE, $token, 60 * 24 * 30, '/', null, $request->isSecure(), true, false, 'lax')
            );
        }

        if ($token && hash_equals($token, (string) $request->cookie(self::COOKIE))) {
            return $next($request);
        }

        if (in_array(trim($request->path(), '/'), self::OPEN_PATHS, true)) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'RuangTitip segera hadir.'], 503);
        }

        return response()->view('coming-soon')->header('Cache-Control', 'no-store');
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Symfony\Component\HttpFoundation\Response;

class CheckAge
{

    public function handle(Request $request, Closure $next): Response
    {
        $age = $request->query('age');

        if ($age === null) {
            return Redirect('/produk/input-usia');
        }

        if ((int) $age < 17) {
            return response(
                'Akses ditolak: usia minimal 17 tahun.',
                403
            );
        }
        return $next($request);
    }
}

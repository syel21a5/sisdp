<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RestricaoAmbienteTestes
{
    /**
     * Trava de segurança para o ambiente de testes (sisdepol.syel.com.br).
     * Garante que apenas os usuários 'admin' e 'vandeleys.silva' acessem o SisDEPOL,
     * mesmo que outros usuários estejam ativos no banco compartilhado com o SisDP.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $isAmbienteTestes = str_contains($request->getHost(), 'sisdepol') 
            || str_contains(config('app.url', ''), 'sisdepol') 
            || env('IS_AMBIENTE_TESTES', false);

        if ($isAmbienteTestes && Auth::check()) {
            $user = Auth::user();
            $autorizados = ['admin', 'vandeleys.silva'];

            if (!in_array($user->username, $autorizados)) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect('/login')->withErrors([
                    'username' => 'Acesso Restrito: O SisDEPOL é exclusivo para testes e desenvolvimento. Utilize o sistema oficial da delegacia em https://sisdp.syel.com.br',
                ]);
            }
        }

        return $next($request);
    }
}

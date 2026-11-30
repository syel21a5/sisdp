<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SessionTimeout
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            // Restrição de acesso ao ambiente de testes (sisdepol.syel.com.br).
            // IMPORTANTE: esta trava vale SOMENTE no sisdepol. Sem a checagem de ambiente,
            // o middleware global deslogava qualquer usuario no sisdp (producao) tambem.
            $isAmbienteTestes = str_contains($request->getHost(), 'sisdepol')
                || str_contains(config('app.url', ''), 'sisdepol')
                || env('IS_AMBIENTE_TESTES', false);

            $user = Auth::user();
            if ($isAmbienteTestes && !in_array($user->username, ['admin', 'vandeleys.silva'])) {
                Auth::logout();
                Session::invalidate();
                Session::regenerateToken();
                return redirect('/login')->withErrors([
                    'username' => 'Este usuário não possui permissão para acessar o ambiente de testes.',
                ]);
            }

            $lastActivity = Session::get('lastActivityTime');
            $timeout = config('session.lifetime') * 60; // segundos

            if ($lastActivity && (time() - $lastActivity > $timeout)) {
                Auth::logout();
                Session::forget('lastActivityTime');
                return redirect('/login')->with('error', 'Sessão expirada por inatividade. Por favor, logue novamente.');
            }

            Session::put('lastActivityTime', time());
        }

        return $next($request);
    }
}

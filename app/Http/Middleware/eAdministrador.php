<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class eAdministrador
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {   
        // Se o usuário não é admin, redireciona para página home
        $user = Auth::user();
        if(!$user->eAdministrador()){
            if ($request->expectsJson()) {
                return response()->json([
                    'sucesso' => false,
                    'mensagem' => 'Usuário não possui permissões administrativas!'
                ], 403);
        }else{
            return redirect('/home');
        }
        }
            return $next($request);
    }
}

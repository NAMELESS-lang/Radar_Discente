<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class eConselheiroDaTurma
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        if(!$user->turmasComoConselheiro()->where('id_turma',$request->id)->exists()){
            return response()->json([
            'sucesso' => false,
            'mensagem' => 'Usuário logado não é conselheiro da turma selecionada',
        ], 403);
        }
        return $next($request);
    }
}

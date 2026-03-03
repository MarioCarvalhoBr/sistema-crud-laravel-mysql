<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Fachada de Autenticação do Laravel

class AuthController extends Controller
{
    // 1. Mostra a tela de login
    public function loginForm()
    {
        return view('auth.login');
    }

    // 2. Processa a tentativa de login
    public function login(Request $request)
    {
        // Validação básica do que veio do formulário
        $credenciais = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Tenta fazer o login. O Laravel pega a senha em texto puro, faz o hash e compara com o banco.
        if (Auth::attempt($credenciais)) {

            // SEGURANÇA: Prevenção contra Ataque de Fixação de Sessão
            $request->session()->regenerate();

            // Redireciona para a tela de clientes
            return redirect()->intended('clientes');
        }

        // SEGURANÇA: Prevenção contra Enumeração de Usuários
        // Retorna com erro genérico se falhar
        return back()->withErrors([
            'email' => 'As credenciais fornecidas são inválidas.',
        ])->onlyInput('email');
        // Nota: onlyInput('email') devolve o email para a tela, mas NUNCA devolve a senha (segurança básica).
    }

    // 3. Destrói a sessão e faz logout
    public function logout(Request $request)
    {
        Auth::logout();

        // SEGURANÇA: Invalida a sessão atual e regenera o token CSRF
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}

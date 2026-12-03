<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactoController extends Controller
{
    public function index(): View
    {
        return view('contacto');
    }

    public function enviar(Request $request): RedirectResponse
    {
        // Valida os dados recebidos e devolve mensagens de erro personalizadas.
        $dados = $request->validate(
            [
                'nome' => 'required|string|min:3|max:100',
                'email' => 'required|email|max:255',
                'assunto' => 'required|string|min:3|max:150',
                'mensagem' => 'required|string|min:10|max:3000',
            ],
            [
                'nome.required' => 'O nome é obrigatório.',
                'nome.min' => 'O nome deve ter pelo menos 3 caracteres.',
                'nome.max' => 'O nome não pode ultrapassar 100 caracteres.',
                'email.required' => 'O email é obrigatório.',
                'email.email' => 'Introduz um endereço de email válido.',
                'email.max' => 'O email é demasiado comprido.',
                'assunto.required' => 'O assunto é obrigatório.',
                'assunto.min' => 'O assunto deve ter pelo menos 3 caracteres.',
                'assunto.max' => 'O assunto não pode ultrapassar 150 caracteres.',
                'mensagem.required' => 'A mensagem é obrigatória.',
                'mensagem.min' => 'A mensagem deve ter pelo menos 10 caracteres.',
                'mensagem.max' => 'A mensagem não pode ultrapassar 3000 caracteres.',
            ]
        );

        // Compõe o email em texto simples e usa uma função de retorno
        // para configurar o destinatário, o assunto e o endereço de resposta.
        Mail::raw(
            "Nova mensagem recebida através da Biblioteca\n\n".
            "Nome: ".$dados['nome']."\n".
            "Email: ".$dados['email']."\n".
            "Assunto: ".$dados['assunto']."\n\n".
            "Mensagem:\n".$dados['mensagem'],
            function (Message $message) use ($dados): void {
                $message->to(config('services.contact.email'))
                    ->subject('Contacto da Biblioteca: '.$dados['assunto'])
                    ->replyTo($dados['email'], $dados['nome']);
            }
        );

        // Redireciona de volta ao formulário e guarda uma mensagem temporária
        // na sessão para ser apresentada ao utilizador.
        return redirect()->route('contacto')
            ->with('success', 'A tua mensagem foi enviada com sucesso!');
    }
}

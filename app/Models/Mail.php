<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mail extends Model
{
    public function sendMail()
    {
        $mail = new \App\Helpers\AppMail();
        $mail->body = 'Teste';
        $mail->sobject = 'Assunto Teste';
        $mail->to = 'originalalison@gmail.com';
        $mail->toName = 'Alison Bucker';
        $mail->replayTo = 'noreply@no.com.br';
        $mail->from = 'Loja';
        $mail->fromName = 'DopamineFit';
        $mail->send();
    }
}

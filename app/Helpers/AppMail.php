<?php
namespace App\Helpers;

use Illuminate\Support\Facades\Mail;

/**
 * @example path description
 */
class AppMail {

    public $body;
    public $subject;

    public $to;
    public $toName;

    public $replayTo = null;

    public $from;    // acs85diu
    public $fromName;

    public $messageError = null;

    /**
     *
     * @return boolean true
     * @Example $mail = new \App\Helpers\AppMail();<br>$mail->subject = "OLÁ EMAIL";<br>$mail->to = "";<br>$mail->body = "<h1>Corpo do e-mail</h1>";<br>$mail->from = "nucleos@esutes.com.br";<br>if ( !$mail->send()) {<br>&nbsp;&nbsp;&nbsp;&nbsp;dd($mail->messageError);<br>}
     */
    // public function setFrom($from){
    //     $this->from = $from;
    // }
    // public function setSubject($subject)
    // {
    //     $this->subject = $subject;
    // }
    // public function setBody($body)
    // {
    //     $this->body = $body;
    // }
    // public function setTo($to)
    // {
    //     $this->to = $to;
    // }
    // public function setToName($toName)
    // {
    //     $this->toName;
    // }

    public function send() {
        try{
            $obj = $this;
            Mail::send([], [], function($message) use ($obj){
                $message->subject($obj->subject)
                        ->from($obj->from, $obj->fromName)
                        ->to($obj->to, $obj->toName)
                        ->setBody($obj->body, 'text/html');

                if ($obj->replayTo) {
                    $message->replyTo($obj->replayTo);
                }
            });
        } catch (\Exception $e){
            $this->messageError = $e->getMessage();
            return false;
        }

        return true;
    }
}

<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class MailWarranty extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

     public $warranty;

    public function __construct($warranty)
    {
        $this->warranty = $warranty;
    }


    public function attachments(): array
    {
        // Não usar anexos, apenas botão de download
        return [];
    }

    public function build()
    {
        try {
            Log::info('Starting warranty email build for warranty ID: ' . $this->warranty->id);

            // Verificar se o warranty existe
            if (!$this->warranty) {
                Log::error('Warranty object is null');
                throw new \Exception('Warranty object is null');
            }

            // Verificar se o certificate_file existe
            if (!$this->warranty->certificate_file) {
                Log::error('Certificate file is null for warranty ID: ' . $this->warranty->id);
                throw new \Exception('Certificate file is null');
            }

            // Usar nome simples em vez da função PrimeiroNome
            $firstName = explode(' ', $this->warranty->first_name)[0];
            $downloadUrl = asset('storage/' . $this->warranty->certificate_file);

            Log::info('Using template for warranty email');

            // Construir o email usando o template blade
            $email = $this
                ->from(env('WARRANTY_EMAIL', 'noreply@permshield.com'), 'PermShield')
                ->subject('PermShield - Hello, '.$firstName.'! Your warranty certificate has been issued!')
                ->tag('PermShield')
                ->view('mail.warranty-certificate-download', [
                    'firstName' => $firstName,
                    'downloadUrl' => $downloadUrl
                ]);

            Log::info('Email object created successfully using template');

            return $email;

        } catch (\Exception $e) {
            Log::error('Error rendering warranty email template: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            // Fallback usando o template simples
            $firstName = explode(' ', $this->warranty->first_name)[0];
            $downloadUrl = asset('storage/' . $this->warranty->certificate_file);

            return $this
                ->from(env('WARRANTY_EMAIL', 'noreply@permshield.com'), 'PermShield')
                ->subject('PermShield - Hello, '.$firstName.'! Your warranty certificate has been issued!')
                ->tag('PermShield')
                ->view('mail.warranty-certificate-download', [
                    'firstName' => $firstName,
                    'downloadUrl' => $downloadUrl
                ]);
        }
    }

    public function testBuild()
    {
        Log::info('Testing email build...');

        try {
            $firstName = explode(' ', $this->warranty->first_name)[0];
            $downloadUrl = asset('storage/' . $this->warranty->certificate_file);

            // Testar se o template pode ser renderizado
            $view = view('mail.warranty-certificate-download', [
                'firstName' => $firstName,
                'downloadUrl' => $downloadUrl
            ]);

            Log::info('Test template rendered successfully');
            return true;
        } catch (\Exception $e) {
            Log::error('Test failed: ' . $e->getMessage());
            return false;
        }
    }
}

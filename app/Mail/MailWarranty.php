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

            // Usar template simples em vez do template complexo
            $html = $this->getSimpleHtml();

            Log::info('HTML generated successfully. Length: ' . strlen($html));

            // Verificar se o HTML é válido
            if (!is_string($html) || empty($html)) {
                Log::error('HTML is invalid or empty');
                $html = $this->getFallbackHtml();
            }

            Log::info('Final HTML length: ' . strlen($html));

            // Construir o email sem anexos primeiro
            $email = $this
                ->from(env('WARRANTY_EMAIL', 'noreply@permshield.com'), 'PermShield')
                ->subject('PermShield - Hello, '.$firstName.'! Your warranty certificate has been issued!')
                ->tag('PermShield')
                ->html($html);

            Log::info('Email object created successfully');

            // Verificar se o email tem conteúdo
            if (method_exists($email, 'getHtmlBody')) {
                $htmlBody = $email->getHtmlBody();
                Log::info('Email HTML body length: ' . (is_string($htmlBody) ? strlen($htmlBody) : 'not a string'));
            }

            return $email;

        } catch (\Exception $e) {
            Log::error('Error rendering warranty email template: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            // Fallback HTML
            $firstName = explode(' ', $this->warranty->first_name)[0];
            $html = $this->getFallbackHtml();

            return $this
                ->from(env('WARRANTY_EMAIL', 'noreply@permshield.com'), 'PermShield')
                ->subject('PermShield - Hello, '.$firstName.'! Your warranty certificate has been issued!')
                ->tag('PermShield')
                ->html($html);
        }
    }

    public function testBuild()
    {
        Log::info('Testing email build...');

        try {
            $html = $this->getFallbackHtml();
            Log::info('Test HTML length: ' . strlen($html));
            Log::info('Test HTML preview: ' . substr($html, 0, 100));
            return true;
        } catch (\Exception $e) {
            Log::error('Test failed: ' . $e->getMessage());
            return false;
        }
    }

    private function getFallbackHtml()
    {
        $firstName = explode(' ', $this->warranty->first_name)[0];
        $downloadUrl = asset('storage/' . $this->warranty->certificate_file);
        $logoUrl = asset('template/images/logos/logo-permsite.png');

        return '<!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Warranty Certificate</title>
        </head>
        <body style="font-family: Arial, sans-serif; margin: 0; padding: 20px; background-color: #f5f5f5;">
            <div style="max-width: 600px; margin: 0 auto; background-color: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <div style="text-align: center; margin-bottom: 30px;">
                    <img src="'.$logoUrl.'" alt="PermShield" style="max-width: 200px; height: auto; margin-bottom: 20px;">
                    <h1 style="color: #333; text-align: center;">Warranty Certificate Issued</h1>
                </div>
                <p style="color: #666; font-size: 16px;">Hello, '.$firstName.'!</p>
                <p style="color: #666; font-size: 16px;">Your warranty certificate has been issued!</p>
                <p style="color: #666; font-size: 16px; margin-bottom: 25px;">Click the button below to download your certificate.</p>

                <!-- Botão de Download -->
                <div style="text-align: center; margin: 30px 0;">
                    <a href="'.$downloadUrl.'" style="display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px 30px; text-decoration: none; border-radius: 25px; font-weight: bold; font-size: 16px; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);">
                        📄 Download Certificate
                    </a>
                </div>

                <p style="color: #6c757d; font-size: 14px; margin-top: 20px;">
                    <strong>Note:</strong> If the button doesn\'t work, copy and paste this link into your browser:<br>
                    <a href="'.$downloadUrl.'" style="color: #667eea; word-break: break-all;">'.$downloadUrl.'</a>
                </p>

                <p style="color: #666; font-size: 16px; text-align: center; margin-top: 30px;">Thank you for your preference!</p>
            </div>
        </body>
        </html>';
    }

    private function getSimpleHtml()
    {
        $firstName = explode(' ', $this->warranty->first_name)[0];
        $downloadUrl = asset('storage/' . $this->warranty->certificate_file);
        $logoUrl = asset('template/images/logos/logo-permsite.png');

        return '<!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Warranty Certificate</title>
        </head>
        <body style="font-family: Arial, sans-serif; margin: 0; padding: 20px; background-color: #f5f5f5;">
            <div style="max-width: 600px; margin: 0 auto; background-color: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <div style="text-align: center; margin-bottom: 30px;">
                    <img src="'.$logoUrl.'" alt="PermShield" style="max-width: 200px; height: auto; margin-bottom: 20px;">
                    <h2 style="color: #667eea; margin-bottom: 20px;">Warranty Certificate Issued</h2>
                </div>

                <div style="background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%); border-radius: 15px; padding: 30px; margin-bottom: 20px; border: 1px solid #e9ecef;">
                    <h3 style="color: #495057; font-size: 20px; margin-bottom: 25px;">
                        <i style="color: #667eea;">📋</i> Warranty Certificate
                    </h3>

                    <div style="text-align: center; margin-bottom: 20px;">
                        <h4 style="font-size: 19px; color: #495057; margin-bottom: 15px;">Your warranty certificate has been issued!</h4>
                        <p style="color: #666; font-size: 16px; margin-bottom: 10px;">Hello, '.$firstName.'! Your warranty certificate has been issued</p>
                        <p style="color: #666; font-size: 16px; margin-bottom: 25px;">Click the button below to download your certificate.</p>

                        <!-- Botão de Download -->
                        <div style="text-align: center; margin: 30px 0;">
                            <a href="'.$downloadUrl.'" style="display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px 30px; text-decoration: none; border-radius: 25px; font-weight: bold; font-size: 16px; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4); transition: all 0.3s ease;">
                                📄 Download Certificate
                            </a>
                        </div>

                        <p style="color: #6c757d; font-size: 14px; margin-top: 20px;">
                            <strong>Note:</strong> If the button doesn\'t work, copy and paste this link into your browser:<br>
                            <a href="'.$downloadUrl.'" style="color: #667eea; word-break: break-all;">'.$downloadUrl.'</a>
                        </p>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 35px;">
                    <p style="color: #495057; font-size: 16px;">Thank you for your preference!</p>
                </div>

                <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #e9ecef;">
                    <p style="color: #6c757d; font-size: 14px;">This warranty certificate was issued by PermShield. Keep this document safe for future reference.</p>
                </div>
            </div>
        </body>
        </html>';
    }
}

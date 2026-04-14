<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestEmail extends Command
{
    protected $signature = 'test:email {email?}';
    protected $description = 'Test email configuration';

    public function handle()
    {
        $email = $this->argument('email') ?? 'test@example.com';
        
        $this->info('Testing email configuration...');
        
        // Tampilkan konfigurasi
        $this->table(['Config', 'Value'], [
            ['MAIL_MAILER', env('MAIL_MAILER')],
            ['MAIL_HOST', env('MAIL_HOST')],
            ['MAIL_PORT', env('MAIL_PORT')],
            ['MAIL_ENCRYPTION', env('MAIL_ENCRYPTION')],
            ['MAIL_FROM_ADDRESS', env('MAIL_FROM_ADDRESS')],
            ['MAIL_FROM_NAME', env('MAIL_FROM_NAME')],
            ['MAIL_USERNAME', env('MAIL_USERNAME') ? '✓ Terisi' : '✗ Kosong'],
            ['MAIL_PASSWORD', env('MAIL_PASSWORD') ? '✓ Terisi' : '✗ Kosong'],
        ]);
        
        try {
            Mail::raw('Test email from Raja Futsal - ' . now(), function($message) use ($email) {
                $message->to($email)
                        ->subject('Test Email Configuration - ' . now());
            });
            
            $this->info('✓ Email test berhasil dikirim ke ' . $email);
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('✗ Gagal: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
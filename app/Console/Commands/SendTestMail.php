<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendTestMail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mail:test {email?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send test email to verify SMTP configuration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email') ?? 'faozanmaulana2008@gmail.com';
        
        $this->info('=================================');
        $this->info('📧 TEST EMAIL CONFIGURATION');
        $this->info('=================================');
        $this->newLine();
        
        // Tampilkan konfigurasi email
        $this->table(
            ['Configuration', 'Value'],
            [
                ['MAIL_MAILER', env('MAIL_MAILER')],
                ['MAIL_HOST', env('MAIL_HOST')],
                ['MAIL_PORT', env('MAIL_PORT')],
                ['MAIL_ENCRYPTION', env('MAIL_ENCRYPTION')],
                ['MAIL_FROM_ADDRESS', env('MAIL_FROM_ADDRESS')],
                ['MAIL_FROM_NAME', env('MAIL_FROM_NAME')],
                ['MAIL_USERNAME', env('MAIL_USERNAME') ? '✅ Terisi' : '❌ Kosong'],
                ['MAIL_PASSWORD', env('MAIL_PASSWORD') ? '✅ Terisi' : '❌ Kosong'],
            ]
        );
        
        $this->newLine();
        $this->info('📨 Mengirim email test ke: ' . $email);
        $this->newLine();
        
        try {
            Mail::raw(
                "Test Email dari Raja Futsal\n\n" .
                "Waktu: " . now()->format('d M Y H:i:s') . "\n" .
                "Ini adalah email test untuk memverifikasi konfigurasi SMTP.\n\n" .
                "Jika Anda menerima email ini, berarti konfigurasi email sudah benar!",
                function ($message) use ($email) {
                    $message->to($email)
                            ->subject('Test Email - Raja Futsal');
                }
            );
            
            $this->info('✅ EMAIL BERHASIL DIKIRIM!');
            $this->info('📬 Cek inbox email: ' . $email);
            return Command::SUCCESS;
            
        } catch (\Exception $e) {
            $this->error('❌ GAGAL MENGIRIM EMAIL:');
            $this->error($e->getMessage());
            return Command::FAILURE;
        }
    }
}
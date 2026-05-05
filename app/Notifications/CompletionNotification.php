<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Assignment;

class CompletionNotification extends Notification
{
    use Queueable;

    protected $assignment;
    protected $recipient_type; // 'admin' or 'merchant'

    /**
     * Create a new notification instance.
     */
    public function __construct(Assignment $assignment, $recipient_type = 'admin')
    {
        $this->assignment = $assignment;
        $this->recipient_type = $recipient_type;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        if ($this->recipient_type === 'merchant') {
            return (new MailMessage)
                        ->line('Perbaikan EDC Anda telah selesai.')
                        ->line('Teknisi: ' . $this->assignment->technician->nama)
                        ->line('Catatan: ' . $this->assignment->catatan_teknisi)
                        ->line('Waktu selesai: ' . $this->assignment->waktu_selesai)
                        ->action('Lihat Detail', route('merchant.report.history'))
                        ->line('Terima kasih telah menggunakan layanan kami.');
        } else {
            return (new MailMessage)
                        ->line('Tugas teknisi telah diselesaikan.')
                        ->line('Teknisi: ' . $this->assignment->technician->nama)
                        ->line('Merchant: ' . $this->assignment->report->merchant->nama_toko)
                        ->line('Catatan: ' . $this->assignment->catatan_teknisi)
                        ->action('Lihat Detail', route('admin.laporan.detail', $this->assignment->report->id))
                        ->line('Silakan review hasil pekerjaan teknisi.');
        }
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        if ($this->recipient_type === 'merchant') {
            return [
                'message' => 'Perbaikan EDC Anda telah selesai',
                'assignment_id' => $this->assignment->id,
                'technician_name' => $this->assignment->technician->nama,
                'completion_time' => $this->assignment->waktu_selesai,
                'notes' => $this->assignment->catatan_teknisi,
                'url' => route('merchant.report.history')
            ];
        } else {
            return [
                'message' => 'Tugas teknisi selesai: ' . $this->assignment->report->merchant->nama_toko,
                'assignment_id' => $this->assignment->id,
                'technician_name' => $this->assignment->technician->nama,
                'merchant_name' => $this->assignment->report->merchant->nama_toko,
                'completion_time' => $this->assignment->waktu_selesai,
                'notes' => $this->assignment->catatan_teknisi,
                'url' => route('admin.laporan.detail', $this->assignment->report->id)
            ];
        }
    }
}

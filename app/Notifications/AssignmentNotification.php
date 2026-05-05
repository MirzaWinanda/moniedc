<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Assignment;

class AssignmentNotification extends Notification
{
    use Queueable;

    protected $assignment;

    /**
     * Create a new notification instance.
     */
    public function __construct(Assignment $assignment)
    {
        $this->assignment = $assignment;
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
        return (new MailMessage)
                    ->line('Anda mendapat tugas baru.')
                    ->line('Merchant: ' . $this->assignment->report->merchant->nama_toko)
                    ->line('Alamat: ' . $this->assignment->report->merchant->alamat_toko)
                    ->line('Deskripsi: ' . $this->assignment->report->deskripsi)
                    ->line('Jadwal: ' . $this->assignment->jadwal_kunjungan)
                    ->action('Lihat Detail', route('teknisi.laporan.detail', $this->assignment->id))
                    ->line('Harap segera konfirmasi dan kunjungi lokasi.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'message' => 'Tugas baru: ' . $this->assignment->report->merchant->nama_toko,
            'assignment_id' => $this->assignment->id,
            'merchant_name' => $this->assignment->report->merchant->nama_toko,
            'description' => $this->assignment->report->deskripsi,
            'schedule' => $this->assignment->jadwal_kunjungan,
            'url' => route('teknisi.laporan.detail', $this->assignment->id)
        ];
    }
}

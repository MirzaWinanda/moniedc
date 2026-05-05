<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Merchant;

class NewMerchantNotification extends Notification
{
    use Queueable;

    protected $merchant;

    /**
     * Create a new notification instance.
     */
    public function __construct(Merchant $merchant)
    {
        $this->merchant = $merchant;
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
                    ->line('Merchant baru mendaftar dan menunggu approval.')
                    ->line('Nama Toko: ' . $this->merchant->nama_toko)
                    ->line('Pemilik: ' . $this->merchant->nama_pemilik)
                    ->line('Email: ' . $this->merchant->email)
                    ->line('Alamat: ' . $this->merchant->alamat_toko)
                    ->action('Lihat Detail', route('admin.merchants.show', $this->merchant->id))
                    ->line('Silakan review dan approve/reject merchant ini.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'message' => 'Merchant baru: ' . $this->merchant->nama_toko,
            'merchant_id' => $this->merchant->id,
            'merchant_name' => $this->merchant->nama_toko,
            'owner_name' => $this->merchant->nama_pemilik,
            'email' => $this->merchant->email,
            'address' => $this->merchant->alamat_toko,
            'url' => route('admin.merchants.show', $this->merchant->id)
        ];
    }
}

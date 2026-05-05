<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\Report;
use Illuminate\Notifications\Notification;

class NewReportNotification extends Notification
{
    use Queueable;

    protected $report;

    /**
     * Create a new notification instance.
     */
    public function __construct(Report $report)
    {
        $this->report = $report;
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
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'report_id' => $this->report->id,
            'message' => 'Laporan baru dari ' . $this->report->merchant->nama_toko . ': ' . substr($this->report->deskripsi, 0, 50) . '...',
            'url' => route('admin.laporan.detail', $this->report->id),
            'merchant_name' => $this->report->merchant->nama_toko,
            'report_description' => $this->report->deskripsi,
            'created_at' => $this->report->created_at->toISOString(),
        ];
    }
}

<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PickupReminder extends Notification
{
    public function __construct(public Booking $booking)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $deadline = $this->booking->expires_at
            ->format('d M Y, H:i T');

        return (new MailMessage)
            ->subject('Reminder: collect your reserved item')
            ->greeting("Hello {$notifiable->name}!")
            ->line('Your pickup deadline is within the next 24 hours.')
            ->line("Please collect your item before {$deadline}.")
            ->action('View my bookings', route('bookings.index'));
    }
}
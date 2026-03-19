<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingConfirmed extends Notification
{
    use Queueable;

    public function __construct(public Booking $booking) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $event = $this->booking->event;

        return (new MailMessage)
            ->subject("Booking Confirmed – {$event->title}")
            ->greeting("Hello {$notifiable->name}!")
            ->line("Your booking for **{$event->title}** has been confirmed.")
            ->line("📅 Date: {$event->event_date->format('D, M j, Y – g:i A')}")
            ->line("📍 Location: {$event->location}")
            ->line("🎟️ Seats booked: {$this->booking->seats_booked}")
            ->line("Booking reference: #{$this->booking->id}")
            ->action('View My Bookings', url(route('bookings.index')))
            ->line('Thank you for using EventBook!');
    }
}

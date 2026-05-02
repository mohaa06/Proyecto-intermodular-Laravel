<x-mail::message>
# Reservation Confirmed!

Hello **{{ $booking->user->name }}**,

Your reservation for **{{ $booking->resource->name }}** has been registered successfully.

<x-mail::panel>
**Details of your booking:**
- **Date:** {{ $booking->start_date->format('l, d F Y') }}
- **Time:** {{ $booking->start_date->format('H:i') }} - {{ $booking->end_date->format('H:i') }}
- **Location:** {{ $booking->resource->location }}
</x-mail::panel>

You can view your booking details and download your ticket/QR code by clicking the button below:

<x-mail::button :url="route('bookings.show', $booking)">
View My Booking
</x-mail::button>

Thanks for choosing **SportBooking**!

Regards,<br>
The {{ config('app.name') }} Team
</x-mail::message>

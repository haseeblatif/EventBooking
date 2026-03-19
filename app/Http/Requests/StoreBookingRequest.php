<?php
namespace App\Http\Requests;
use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;
class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool { return auth()->check(); }
    public function rules(): array
    {
        $event = $this->route('event');
        return [
            'seats_booked' => ['required', 'integer', 'min:1', 'max:' . $event->available_seats],
        ];
    }
    public function messages(): array
    {
        return ['seats_booked.max' => 'You cannot book more seats than what is available.'];
    }
}

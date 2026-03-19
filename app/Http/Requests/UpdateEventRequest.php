<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class UpdateEventRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location'    => ['required', 'string', 'max:255'],
            'event_date'  => ['required', 'date', 'after:now'],
            'total_seats' => ['required', 'integer', 'min:1', 'max:100000'],
        ];
    }
    public function messages(): array
    {
        return ['event_date.after' => 'The event date must be a future date.'];
    }
}

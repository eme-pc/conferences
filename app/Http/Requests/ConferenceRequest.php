<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConferenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'max:5000'],
            'conference_date' => ['required', 'date_format:Y-m-d'],
            'address' => ['required', 'string', 'max:255'],
            'participant_count' => ['required', 'integer', 'between:1,65535'],
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreRentalRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id' => 'prohibited',
            'book_id' => 'required|integer|exists:books,id',
            'rent_date' => 'prohibited',
            'due_date' => 'required|date|after_or_equal:rent_date',
            'return_date' => 'prohibited',
            'status' => 'prohibited',
            'extensions_count' => 'prohibited',
            'created_by' => 'prohibited',
            'updated_by' => 'prohibited',
        ];
    }
}

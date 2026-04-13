<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // make sure the user is auth and has a staff role
        return $this->user()->hasRole('staff') === true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'isbn' => 'required|string|max:255|unique:books',
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'publication_year' => 'required|integer|min:1000|max:'.date('Y'),
            'genre' => 'required|string|max:255',
            'total_copies' => 'required|integer|min:0',
            'created_by'=> 'prohibited'
        ];
    }
}

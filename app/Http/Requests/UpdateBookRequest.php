<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBookRequest extends FormRequest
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
        $bookId = $this->route('book')?->id;

        return [
            'isbn' => ['sometimes', 'string', 'max:255', Rule::unique('books', 'isbn')->ignore($bookId, 'id')],
            'title' => 'sometimes|string|max:255',
            'author' => 'sometimes|string|max:255',
            'publisher' => 'sometimes|string|max:255',
            'description' => 'sometimes|string|max:255',
            'publication_year' => 'sometimes|integer|min:1000|max:' . date('Y'),
            'genre' => 'sometimes|string|max:255',
            'total_copies' => 'sometimes|integer|min:0',
            'available_copies' => 'sometimes|integer|min:0',
            'created_by' => 'prohibited',
            'updated_by' => 'prohibited',
        ];
    }
}

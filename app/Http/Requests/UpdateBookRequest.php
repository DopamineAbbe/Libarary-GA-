<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "name"        => "sometimes|string",
            "author"      => "sometimes|string",
            "ISBN"        => "sometimes|unique:books,ISBN",
            "category_id" => "sometimes|exists:categories,id"
        ];
    }
}

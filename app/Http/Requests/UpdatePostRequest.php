<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool {return true;}

    public function rules(): array
    {
        return [
            'title'    => 'sometimes|required|string|max:255',
            'content'  => 'sometimes|required|string',
            'authorId' => 'sometimes|required|integer|exists:users,id',
        ];
    }
}

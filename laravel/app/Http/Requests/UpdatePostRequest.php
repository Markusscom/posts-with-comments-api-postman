<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePostRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'author'  => 'sometimes|required|string|max:100',
            'content' => 'sometimes|required|string',
        ];
    }
}

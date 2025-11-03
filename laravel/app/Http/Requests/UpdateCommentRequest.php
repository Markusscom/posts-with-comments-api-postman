<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCommentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'author'  => 'required|string|max:100',
            'content' => 'required|string',
            'post_id' => 'sometimes|exists:posts,id',
        ];
    }
}

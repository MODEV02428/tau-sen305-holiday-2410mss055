<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $need = $this->isMethod('patch') ? 'sometimes' : 'required';

        return [
            'title' => [$need, 'string', 'max:255'],
            'category_id' => [$need, 'exists:categories,id'],
            'body' => [$need, 'string'],
            'status' => [$need, 'in:draft,published'],
        ];
    }
}
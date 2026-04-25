<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:80'],
            'preview' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'min:80'],
            'published_at' => ['required', 'date'],
        ];
    }
}

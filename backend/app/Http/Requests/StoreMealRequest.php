<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMealRequest extends FormRequest
{
    public function authorize(): bool
    {
        //一旦開発用にtrue
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', 'in:Morning,Lunch,Dinner,Snack'],
            'content' => ['required', 'string', 'max:1000'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'], // 2MBまで
        ];
    }
}
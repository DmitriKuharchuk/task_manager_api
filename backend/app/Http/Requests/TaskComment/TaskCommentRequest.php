<?php

namespace App\Http\Requests\TaskComment;

use Illuminate\Foundation\Http\FormRequest;

class TaskCommentRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'comment'         => 'required|string|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'comment.required'       => 'Поле «Комментарий» обязательно для заполнения.',
            'comment.string'         => 'Поле «Комментарий» должно быть строкой.',
            'comment.max'            => 'Поле «Комментарий» не может превышать :max символов.',
        ];
    }

}

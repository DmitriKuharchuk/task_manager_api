<?php

namespace App\Http\Requests\Task;

use Illuminate\Foundation\Http\FormRequest;

class TaskUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'       => 'nullable|string|min:5|max:100',
            'description' => 'nullable|string|max:1000',
            'user_id'     => 'nullable|integer|exists:users,id',
            'status'      => 'nullable|integer|in:0,1,2,3',
            'priority'    => 'nullable|integer|in:0,1,2',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Поле «Заголовок» обязательно для заполнения.',
            'title.string'   => 'Поле «Заголовок» должно быть строкой.',
            'title.min'      => 'Поле «Заголовок» должно содержать минимум :min символов.',
            'title.max'      => 'Поле «Заголовок» не может превышать :max символов.',

            'description.string' => 'Поле «Описание» должно быть строкой.',
            'description.max'    => 'Поле «Описание» не может превышать :max символов.',

            'user_id.required' => 'Поле «Пользователь» обязательно для заполнения.',
            'user_id.integer'  => 'Поле «Пользователь» должно быть числом.',
            'user_id.exists'   => 'Указанный пользователь не найден.',

            'status.required' => 'Поле «Статус» обязательно для заполнения.',
            'status.integer'  => 'Поле «Статус» должно быть числом.',
            'status.in'       => 'Поле «Статус» должно быть одним из значений: 0 (pending), 1 (in_progress), 2 (done), 3 (cancelled).',

            'priority.required' => 'Поле «Приоритет» обязательно для заполнения.',
            'priority.integer'  => 'Поле «Приоритет» должно быть числом.',
            'priority.in'       => 'Поле «Приоритет» должно быть одним из значений: 0 (low), 1 (normal), 2 (high).',
        ];
    }

}

<?php

namespace App\Http\Requests\Tasks;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;
use App\Enums\{TaskPriority, TaskStatus};


class StoreTaskRequest extends FormRequest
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
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'status'      => ['required', new Enum(TaskStatus::class)],
            'priority'    => ['required', new Enum(TaskPriority::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'       => 'O título da tarefa é obrigatório.',
            'title.max'            => 'O título não pode ter mais de 255 caracteres.',
            'status.required'      => 'O status da tarefa é obrigatório.',
            'status.Enum'          => 'O status selecionado é inválido.',
            'priority.required'    => 'A prioridade da tarefa é obrigatória.',
            'priority.Enum'        => 'A prioridade selecionada é inválida.',
            'description.max'      => 'A descrição não pode ter mais de 5000 caracteres.',
        ];
    }
}

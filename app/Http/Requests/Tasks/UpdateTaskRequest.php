<?php

namespace App\Http\Requests\Tasks;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UpdateTaskRequest extends FormRequest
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
            'title'       => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'status'      => ['sometimes', new Enum(TaskStatus::class)],
            'priority'    => ['sometimes', new Enum(TaskPriority::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'       => 'O título da tarefa é obrigatório quando enviado.',
            'title.max'            => 'O título não pode ter mais de 255 caracteres.',
            'status.Enum'          => 'O status selecionado é inválido.',
            'priority.Enum'        => 'A prioridade selecionada é inválida.',
            'description.max'      => 'A descrição não pode ter mais de 5000 caracteres.',
        ];
    }
}

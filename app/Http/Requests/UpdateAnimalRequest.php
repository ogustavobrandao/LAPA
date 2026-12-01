<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAnimalRequest extends FormRequest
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
            'nome' => ['required', 'string', 'min:2', 'max:255'],
            'nome_cientifico' => ['required', 'string', 'min:2', 'max:255'],
            'descricao' => ['nullable', 'string', 'min:10', 'max:512'],
            'arquivo' => ['nullable', 'image', 'mimes:jpg,png', 'max:5120'],
        ];
    }
}

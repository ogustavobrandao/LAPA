<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreModelos3DRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'ativo' => $this->boolean('ativo'),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'min:5', 'max:255'],
            'descricao' => ['nullable', 'string', 'min:10', 'max:512'],
            'arquivo' => ['required', 'file', 'extentions:glb', 'max:102400'],
            'preview_image' => ['required', 'image', 'mimes:jpg,png', 'max:5120'],
            'ativo' => ['required', 'boolean'],
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReorderModelos3DRequest extends FormRequest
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
            'modelos' => ['required', 'array', 'min:1'],
            'modelos.*' => [
                'required',
                'integer',
                'distinct',
                'exists:modelos_anatomicos_3d,id',
            ],
        ];
    }
}

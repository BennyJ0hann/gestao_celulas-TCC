<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ReuniaoRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'celula_id' => 'required|exists:celulas,id',
            'data_reuniao' => 'required|date|after_or_equal:today',
            'tema' => 'required|string|max:255',
            'anotacoes' => 'nullable|string',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'celula_id.required' => 'A célula é obrigatória.',
            'celula_id.exists' => 'A célula selecionada não existe.',
            'data_reuniao.required' => 'A data da reunião é obrigatória.',
            'data_reuniao.date' => 'A data deve ter um formato válido.',
            'data_reuniao.after_or_equal' => 'A data da reunião deve ser hoje ou no futuro.',
            'tema.required' => 'O tema é obrigatório.',
            'tema.string' => 'O tema deve ser um texto.',
            'tema.max' => 'O tema não pode ter mais de 255 caracteres.',
            'anotacoes.string' => 'As anotações devem ser um texto.',
        ];
    }

    /**
     * Handle a failed validation attempt.
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'code' => 422,
                'message' => 'Os campos informados são inválidos.',
                'data' => $validator->errors(),
            ], 422)
        );
    }
}

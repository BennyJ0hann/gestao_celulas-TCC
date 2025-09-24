<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class CelulaRequest extends FormRequest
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
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'dia_semana' => 'required|in:segunda,terca,quarta,quinta,sexta,sabado,domingo',
            'horario' => 'required|date_format:H:i',
            'localizacao' => 'required|string|max:255',
            'status' => 'required|in:ativa,inativa',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'nome.required' => 'O nome da célula é obrigatório.',
            'nome.string' => 'O nome deve ser um texto.',
            'nome.max' => 'O nome não pode ter mais de 255 caracteres.',
            'descricao.string' => 'A descrição deve ser um texto.',
            'dia_semana.required' => 'O dia da semana é obrigatório.',
            'dia_semana.in' => 'O dia da semana deve ser: segunda, terca, quarta, quinta, sexta, sabado ou domingo.',
            'horario.required' => 'O horário é obrigatório.',
            'horario.date_format' => 'O horário deve estar no formato HH:MM.',
            'localizacao.required' => 'A localização é obrigatória.',
            'localizacao.string' => 'A localização deve ser um texto.',
            'localizacao.max' => 'A localização não pode ter mais de 255 caracteres.',
            'status.required' => 'O status é obrigatório.',
            'status.in' => 'O status deve ser: ativa ou inativa.',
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

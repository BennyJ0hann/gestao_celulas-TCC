<?php

namespace App\Services;

use Exception;
use Illuminate\Validation\ValidationException;

class ResponseService
{
    public function response(bool $success, int $code, string $message, $data = null)
    {
        $response = [
            'success' => $success,
            'code'    => $code,
            'message' => $message,
        ];

        $data != null && $response['data'] = $data;

        if (!$success) {
            throw new Exception(json_encode($response));
        }

        return response()->json($response, $code);
    }

    public function handleError($error)
    {
        $response = json_decode($error->getMessage());

        if(isset($response->code)){
            return response()->json($response, $response->code);
        } else {
            $errors = isset($error->validator) ? $error->validator->errors() : $error->getMessage();

            $response = [
                'success' => false,
                'code'    => 400,
                'message' => "Erro de validação dos campos.",
                'data'    => $errors
            ];

            return response()->json($response, 400);
        }
    }
}

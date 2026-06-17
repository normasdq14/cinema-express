<?php

namespace App\Libraries;

class ResponseBuilder
{
    public static function success($data = null, string $message = 'Success', int $statusCode = 200)
    {
        $response = [
            'status' => 'success',
            'message' => $message,
        ];
        
        if ($data !== null) {
            $response['data'] = $data;
        }

        return service('response')
            ->setStatusCode($statusCode)
            ->setJSON($response);
    }

    public static function error(string $message = 'Error occurred', int $statusCode = 400, $errors = null)
    {
        $response = [
            'status' => 'error',
            'message' => $message,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return service('response')
            ->setStatusCode($statusCode)
            ->setJSON($response);
    }
}

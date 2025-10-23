<?php

namespace App\Services;

use Illuminate\Http\Response;

class MauticService
{
    public function createContact(array $params)
    {
        $params['firstname'] = $params['firstname'] ?? $params['phone'];
        $url = config('mautic.url') . "/api/contacts/new";

        $response = $this->request('POST', $url, $params);

        list($httpCode, $body) = $response;
        if ($httpCode === Response::HTTP_OK || $httpCode === Response::HTTP_CREATED) {
            return true;
        }
        return false;
    }

    private function request($method, $url, $params)
    {
        $token = config('mautic.token');
        $headers = [
            'Authorization' => "Basic $token"
        ];

        $response = http_request($method, $url, $params, $headers);

        $httpCode = $response->getStatusCode();
        $body = json_decode($response->getBody(), true);

        return [$httpCode, $body];
    }
}

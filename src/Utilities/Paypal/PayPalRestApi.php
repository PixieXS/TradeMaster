<?php

namespace Utilities\PayPal;

class PayPalRestApi
{
    private $clientId;
    private $clientSecret;
    private $environment;
    private $baseUrl;
    private $accessToken;

    public function __construct()
    {
        $this->clientId     = $_ENV["PAYPAL_CLIENT_ID"] ?? "";
        $this->clientSecret = $_ENV["PAYPAL_CLIENT_SECRET"] ?? "";
        $this->environment  = strtolower($_ENV["PAYPAL_CLIENT_ENV"] ?? "dev");

        $this->baseUrl = ($this->environment === "live")
            ? "https://api-m.paypal.com"
            : "https://api-m.sandbox.paypal.com";
    }

    public function getAccessToken()
    {
        if ($this->accessToken) return $this->accessToken;

        $url = $this->baseUrl . "/v1/oauth2/token";
        $headers = ["Accept: application/json", "Accept-Language: en_US"];
        $body = "grant_type=client_credentials";

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_USERPWD => $this->clientId . ":" . $this->clientSecret
        ]);

        $response = curl_exec($curl);
        if (!$response) throw new \Exception("Error obteniendo access token de PayPal");

        $json = json_decode($response, true);
        if (!isset($json["access_token"])) throw new \Exception("PayPal no devolvió access_token");

        return $this->accessToken = $json["access_token"];
    }

    public function sendRequest($method, $endpoint, $data = null)
    {
        $url = $this->baseUrl . $endpoint;
        $headers = [
            "Content-Type: application/json",
            "Authorization: Bearer " . $this->getAccessToken()
        ];

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true
        ]);

        if ($data !== null) {
            curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
        }

        $response = curl_exec($curl);
        if (!$response) throw new \Exception("Error enviando petición a PayPal");

        return json_decode($response, true);
    }
}
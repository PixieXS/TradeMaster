<?php
namespace Config;

class PayPalConfig
{
    public static function get()
    {
        return [
            "client_id"     => $_ENV["PAYPAL_CLIENT_ID"] ?? "",
            "client_secret" => $_ENV["PAYPAL_CLIENT_SECRET"] ?? "",
            "environment"   => $_ENV["PAYPAL_CLIENT_ENV"] ?? "DEV",
        ];
    }
}
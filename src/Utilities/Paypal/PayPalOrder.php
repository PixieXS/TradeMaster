<?php

namespace Utilities\PayPal;

use Utilities\PayPal\PayPalRestApi;

class PayPalOrder
{
    private $api;

    public function __construct()
    {
        $this->api = new PayPalRestApi();
    }

    public function createOrder($total, $tax_total, $description = "Compra en TradeMaster")
    {
        $data = [
            "intent" => "CAPTURE",
            "purchase_units" => [
                [
                    "description" => $description,
                    "amount" => [
                        "currency_code" => "USD",
                        "value" => number_format($total, 2, ".", ""),
                        "breakdown" => [
                            "item_total" => [
                                "currency_code" => "USD",
                                "value" => number_format($total - $tax_total, 2, ".", "")
                            ],
                            "tax_total" => [
                                "currency_code" => "USD",
                                "value" => number_format($tax_total, 2, ".", "")
                            ]
                        ]
                    ]
                ]
            ],
            "application_context" => [
                "brand_name" => "TradeMaster Store",
                "landing_page" => "LOGIN",
                "user_action" => "PAY_NOW",
                "return_url" => "http://localhost/TradeMaster/public/?controller=checkout&action=approve",
                "cancel_url" => "http://localhost/TradeMaster/public/?controller=checkout&action=cancel"
            ]
        ];

        return $this->api->sendRequest("POST", "/v2/checkout/orders", $data);
    }

    public function captureOrder($orderId)
    {
        return $this->api->sendRequest("POST", "/v2/checkout/orders/$orderId/capture");
    }
}
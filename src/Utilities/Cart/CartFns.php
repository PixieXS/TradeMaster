<?php

namespace Utilities\Cart;

class CartFns
{
    public static function addToCart(&$cart, $product)
    {
        $id = $product["id"];

        if (!isset($cart[$id])) {
            $cart[$id] = [
                "id" => $id,
                "name" => $product["name"],
                "price" => floatval($product["price"]),
                "qty" => 1,
                "tax_rate" => floatval($product["tax_rate"] ?? 0.15)
            ];
        } else {
            $cart[$id]["qty"]++;
        }

        return $cart[$id];
    }

    public static function updateQty(&$cart, $id, $qty)
    {
        if (!isset($cart[$id])) return false;
        if ($qty <= 0) {
            unset($cart[$id]);
            return true;
        }
        $cart[$id]["qty"] = intval($qty);
        return true;
    }

    public static function calcSubTotal($price, $qty)
    {
        return round($price * $qty, 2);
    }

    public static function calcTax($subtotal, $rate)
    {
        return round($subtotal * $rate, 2);
    }

    public static function calculateTotals($cart)
    {
        $total = 0;
        $tax_total = 0;

        foreach ($cart as $item) {
            $subtotal = self::calcSubTotal($item["price"], $item["qty"]);
            $tax = self::calcTax($subtotal, $item["tax_rate"]);
            $total += ($subtotal + $tax);
            $tax_total += $tax;
        }

        return [
            "tax_total" => round($tax_total, 2),
            "total" => round($total, 2)
        ];
    }

    public static function clearCart()
    {
        $_SESSION["cart"] = [];
    }
}
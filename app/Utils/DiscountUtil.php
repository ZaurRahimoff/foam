<?php

namespace App\Utils;

class DiscountUtil
{
    public static function handlePrice($has_discount = true, $discount = 0, $price = 0, $quantity = 1)
    {
        if ( $has_discount == false ) {
            return null;
        }

        $price = (float) $price * $quantity;

        return $price - ( ($price * $discount) / 100 );
    }
}
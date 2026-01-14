<?php

if (!function_exists('cartCount')) {
    function cartCount()
    {
        $cart = session('cart', []);
        return collect($cart)->sum('qty');
    }
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
 | Enable this helper by setting LOAD_CART_HELPER=true in .env
 | Requires the session library to be loaded (AUTOLOAD_LIBRARIES must include 'session').
 |
 | Cart data is stored in the CI3 session under the key defined by CART_SESSION_KEY.
 |
 | Functions:
 |   cart_add($item)          — add or increment an item
 |   cart_remove($item_id)    — remove one item
 |   cart_update($id, $qty)   — set quantity (0 removes the item)
 |   cart_get()               — all items, keyed by item ID
 |   cart_has($item_id)       — true if item is in cart
 |   cart_total()             — sum of (price * qty) for all items
 |   cart_count()             — sum of all quantities
 |   cart_summary()           — ['items', 'count', 'total']
 |   cart_clear()             — empty the cart
 */

if (!defined('CART_SESSION_KEY'))
{
    define('CART_SESSION_KEY', 'ci3_cart');
}

// ── Internal helper ────────────────────────────────────────────────────────────

if (!function_exists('_cart_save'))
{
    function _cart_save(array $cart)
    {
        $CI =& get_instance();
        $CI->session->set_userdata(CART_SESSION_KEY, $cart);
    }
}

// ── Public API ─────────────────────────────────────────────────────────────────

if (!function_exists('cart_get'))
{
    /**
     * Return all cart items as an array keyed by item ID.
     * Returns an empty array when the cart is empty.
     *
     * @return array
     */
    function cart_get()
    {
        $CI   =& get_instance();
        $data = $CI->session->userdata(CART_SESSION_KEY);
        return is_array($data) ? $data : [];
    }
}

if (!function_exists('cart_add'))
{
    /**
     * Add an item to the cart, or increase its quantity if it already exists.
     *
     * Required keys in $item: id, name, price, qty
     * Any extra keys (e.g. image, size, colour) are stored as-is.
     *
     * Example:
     *   cart_add(['id' => 5, 'name' => 'T-Shirt', 'price' => 19.99, 'qty' => 2]);
     *
     * @param  array $item
     * @return bool  false if required keys are missing
     */
    function cart_add(array $item)
    {
        if (empty($item['id']) || !isset($item['name'], $item['price'], $item['qty']))
        {
            return FALSE;
        }

        $cart = cart_get();
        $id   = $item['id'];

        $item['price'] = (float) $item['price'];
        $item['qty']   = (int)   $item['qty'];

        if (isset($cart[$id]))
        {
            $cart[$id]['qty'] += $item['qty'];
        }
        else
        {
            $cart[$id] = $item;
        }

        _cart_save($cart);
        return TRUE;
    }
}

if (!function_exists('cart_remove'))
{
    /**
     * Remove an item from the cart completely.
     *
     * @param  mixed $item_id
     * @return void
     */
    function cart_remove($item_id)
    {
        $cart = cart_get();
        unset($cart[$item_id]);
        _cart_save($cart);
    }
}

if (!function_exists('cart_update'))
{
    /**
     * Set the quantity of a cart item.
     * Passing 0 or a negative number removes the item.
     *
     * @param  mixed $item_id
     * @param  int   $qty
     * @return void
     */
    function cart_update($item_id, $qty)
    {
        $qty = (int) $qty;

        if ($qty <= 0)
        {
            cart_remove($item_id);
            return;
        }

        $cart = cart_get();
        if (isset($cart[$item_id]))
        {
            $cart[$item_id]['qty'] = $qty;
            _cart_save($cart);
        }
    }
}

if (!function_exists('cart_has'))
{
    /**
     * Check whether an item exists in the cart.
     *
     * @param  mixed $item_id
     * @return bool
     */
    function cart_has($item_id)
    {
        return array_key_exists($item_id, cart_get());
    }
}

if (!function_exists('cart_total'))
{
    /**
     * Calculate the total price of all items (price * qty, summed).
     *
     * @return float  Rounded to 2 decimal places
     */
    function cart_total()
    {
        $total = 0.0;
        foreach (cart_get() as $item)
        {
            $total += (float) $item['price'] * (int) $item['qty'];
        }
        return round($total, 2);
    }
}

if (!function_exists('cart_count'))
{
    /**
     * Get the total number of items in the cart (sum of all quantities).
     *
     * @return int
     */
    function cart_count()
    {
        return (int) array_sum(array_column(cart_get(), 'qty'));
    }
}

if (!function_exists('cart_summary'))
{
    /**
     * Get a combined cart summary.
     *
     * @return array {items: array, count: int, total: float}
     */
    function cart_summary()
    {
        return [
            'items' => cart_get(),
            'count' => cart_count(),
            'total' => cart_total(),
        ];
    }
}

if (!function_exists('cart_clear'))
{
    /**
     * Empty the cart completely.
     *
     * @return void
     */
    function cart_clear()
    {
        $CI =& get_instance();
        $CI->session->unset_userdata(CART_SESSION_KEY);
    }
}

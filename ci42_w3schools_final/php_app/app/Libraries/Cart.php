<?php
namespace App\Libraries;

/**
 * Carrito basado en sesión. Estructura:
 * cart = [ ProductID => qty, ... ]
 */
class Cart
{
    public static function items(): array
    {
        return session()->get('cart') ?? [];
    }

    public static function add(int $productId, int $qty = 1): void
    {
        $cart = self::items();
        $cart[$productId] = ($cart[$productId] ?? 0) + $qty;
        session()->set('cart', $cart);
    }

    public static function set(int $productId, int $qty): void
    {
        $cart = self::items();
        if ($qty <= 0) unset($cart[$productId]);
        else $cart[$productId] = $qty;
        session()->set('cart', $cart);
    }

    public static function remove(int $productId): void
    {
        $cart = self::items();
        unset($cart[$productId]);
        session()->set('cart', $cart);
    }

    public static function clear(): void
    {
        session()->remove('cart');
    }

    public static function count(): int
    {
        return array_sum(self::items());
    }

    /** Devuelve productos completos con cantidad y subtotal */
    public static function detailed(): array
    {
        $cart = self::items();
        if (empty($cart)) return ['rows' => [], 'total' => 0, 'count' => 0];
        $ids = array_keys($cart);
        $db = \Config\Database::connect();
        $rows = $db->table('products p')
            ->select('p.ProductID, p.ProductName, p.Unit, p.Price, p.Stock, p.ImageURL, c.CategoryName, s.SupplierName')
            ->join('categories c', 'c.CategoryID = p.CategoryID', 'left')
            ->join('suppliers s', 's.SupplierID = p.SupplierID', 'left')
            ->whereIn('p.ProductID', $ids)
            ->get()->getResultArray();
        $total = 0;
        foreach ($rows as &$r) {
            $r['qty'] = (int) ($cart[$r['ProductID']] ?? 0);
            $r['subtotal'] = $r['qty'] * (float) $r['Price'];
            $total += $r['subtotal'];
        }
        return ['rows' => $rows, 'total' => $total, 'count' => array_sum($cart)];
    }
}

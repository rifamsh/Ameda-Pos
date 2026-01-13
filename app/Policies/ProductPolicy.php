<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    /**
     * Admin bisa melakukan segalanya, Kasir hanya bisa lihat.
     */
    public function viewAny(User $user): bool
    {
        return true; // Semua bisa lihat daftar produk
    }

    public function create(User $user): bool
    {
        return $user->isAdmin(); // Hanya admin yang bisa tambah produk
    }

    public function update(User $user, Product $product): bool
    {
        return $user->isAdmin(); // Hanya admin yang bisa edit produk
    }

    public function delete(User $user, Product $product): bool
    {
        return $user->isAdmin(); // Hanya admin yang bisa hapus produk
    }
}

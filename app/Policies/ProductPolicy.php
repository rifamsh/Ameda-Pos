<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    /**
     * Menentukan apakah semua user yang login bisa melihat daftar produk.
     */
    public function viewAny(User $user): bool
    {
        return true; // Semua user yang login boleh melihat
    }

    /**
     * Menentukan apakah user boleh membuat produk.
     */
    public function create(User $user): bool
    {
        // Contoh logic: Hanya user dengan email tertentu (atau role admin)
        return true;
    }

    /**
     * Menentukan apakah user boleh mengupdate produk.
     */
    public function update(User $user, Product $product): bool
    {
        return true;
    }

    /**
     * Menentukan apakah user boleh menghapus produk.
     */
    public function delete(User $user, Product $product): bool
    {
        return true;
    }
}

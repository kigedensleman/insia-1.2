<?php

namespace App\Actions\Jetstream;

use App\Models\User;
use Laravel\Jetstream\Contracts\DeletesUsers;

class DeleteUser implements DeletesUsers
{
    /**
     * Delete the given user.
     */
    public function delete(User $user): void
    {
        // Akun terhubung ke data mahasiswa, tagihan, dan kas. Tolak di sini juga,
        // supaya formulir yang masih terbuka di browser tidak bisa menghapusnya.
        abort(403, 'Akun tidak dapat dihapus sendiri. Hubungi admin.');
    }
}

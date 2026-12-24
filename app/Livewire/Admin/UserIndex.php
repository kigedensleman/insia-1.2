<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\WithPagination;

class UserIndex extends Component
{
    use WithPagination;

    private const PERAN_BIASA = ['admin', 'akademik', 'keuangan', 'kasir', 'mahasiswa'];

    public $name, $email, $peran, $password;
    public $cari = '';

    #[Locked]
    public $user_id;

    #[Locked]
    public $is_edit = false;

    public function updatedCari() { $this->resetPage(); }

    public function simpan()
    {
        $target = $this->user_id ? User::findOrFail($this->user_id) : null;
        if ($target && !$this->bolehMengelola($target)) {
            session()->flash('error', 'Hanya superadmin yang dapat mengubah akun superadmin.');
            $this->resetInput();
            return;
        }

        $this->validate([
            'name' => 'required|min:3',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($target?->id)],
            'peran' => ['required', Rule::in($this->pilihanPeran())],
            // Password boleh kosong saat edit.
            'password' => $target ? 'nullable|min:6' : 'required|min:6',
        ], [
            'peran.in' => 'Peran ini tidak dapat Anda berikan.',
        ]);

        if ($target && $target->id === auth()->id() && $target->peran !== $this->peran) {
            $this->addError('peran', 'Anda tidak dapat mengubah peran akun Anda sendiri.');
            return;
        }

        $user = $target ?? new User();
        $user->fill([
            'name' => $this->name,
            'email' => $this->email,
            'peran' => $this->peran,
        ]);
        if (!empty($this->password)) {
            $user->password = Hash::make($this->password);
        }
        $user->save();

        session()->flash('pesan', $target ? 'User berhasil diperbarui' : 'User berhasil ditambahkan');
        $this->resetInput();
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        if (!$this->bolehMengelola($user)) {
            session()->flash('error', 'Hanya superadmin yang dapat mengubah akun superadmin.');
            return;
        }

        $this->resetValidation();
        $this->user_id = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->peran = $user->peran;
        $this->password = ''; // Kosongkan password saat load edit
        $this->is_edit = true;
    }

    public function hapus($id)
    {
        // Menghapus akun ikut menghapus data mahasiswa, tagihan, pembayaran,
        // atau rekening kas yang terhubung.
        session()->flash('error', 'Penghapusan akun dihentikan karena dapat menghapus data keuangan. Ganti password akun jika aksesnya perlu ditutup.');
    }

    public function resetInput()
    {
        $this->resetValidation();
        $this->reset(['name', 'email', 'peran', 'password', 'user_id', 'is_edit']);
    }

    private function bolehMengelola(User $target): bool
    {
        return $target->peran !== 'superadmin' || auth()->user()?->peran === 'superadmin';
    }

    private function pilihanPeran(): array
    {
        return auth()->user()?->peran === 'superadmin'
            ? [...self::PERAN_BIASA, 'superadmin']
            : self::PERAN_BIASA;
    }

    public function render()
    {
        return view('livewire.admin.user-index', [
            'users' => User::with('rekeningKas')->where('name', 'like', '%'.$this->cari.'%')
                        ->orWhere('email', 'like', '%'.$this->cari.'%')
                        ->latest()
                        ->paginate(10),
            'pilihanPeran' => $this->pilihanPeran(),
        ])->layout('layouts.app');
    }
}

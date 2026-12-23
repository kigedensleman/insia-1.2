<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\WithPagination;

class UserIndex extends Component
{
    use WithPagination;

    public $name, $email, $peran, $password, $user_id;
    public $cari = '';
    public $is_edit = false;

    protected $rules = [
        'name' => 'required|min:3',
        'email' => 'required|email|unique:users,email',
        'peran' => 'required|in:superadmin,admin,akademik,keuangan,kasir,mahasiswa',
        'password' => 'required|min:6',
    ];

    public function updatedCari() { $this->resetPage(); }

    public function simpan()
    {
        // Jika sedang edit, aturan validasi email & password berbeda
        $validationRules = $this->rules;
        if ($this->is_edit) {
            $validationRules['email'] = 'required|email|unique:users,email,' . $this->user_id;
            $validationRules['password'] = 'nullable|min:6'; // Password boleh kosong saat edit
        }

        $this->validate($validationRules);

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'peran' => $this->peran,
        ];

        // Update password hanya jika diisi
        if (!empty($this->password)) {
            $data['password'] = Hash::make($this->password);
        }

        User::updateOrCreate(['id' => $this->user_id], $data);

        session()->flash('pesan', $this->is_edit ? 'User berhasil diperbarui' : 'User berhasil ditambahkan');
        $this->resetInput();
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $this->user_id = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->peran = $user->peran;
        $this->password = ''; // Kosongkan password saat load edit
        $this->is_edit = true;
    }

    public function hapus($id)
    {
        $user = User::find($id);
        if ($user && $user->peran === 'superadmin') {
            session()->flash('error', 'Akun superadmin tidak boleh dihapus!');
            return;
        }

        if ($id == auth()->id()) {
            session()->flash('error', 'Anda tidak bisa menghapus akun Anda sendiri!');
            return;
        }
        User::destroy($id);
        session()->flash('pesan', 'User berhasil dihapus');
    }

    public function resetInput()
    {
        $this->reset(['name', 'email', 'peran', 'password', 'user_id', 'is_edit']);
    }

    public function render()
    {
        return view('livewire.admin.user-index', [
            'users' => User::with('rekeningKas')->where('name', 'like', '%'.$this->cari.'%')
                        ->orWhere('email', 'like', '%'.$this->cari.'%')
                        ->latest()
                        ->paginate(10)
        ])->layout('layouts.app');
    }
}

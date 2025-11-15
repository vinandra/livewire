<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Hash;
use Livewire\WithFileUploads;

class Users extends Component
{
    use WithFileUploads;

    #[Validate('required|min:3')]
    public $name;

    #[Validate('required|email|unique:users')]
    public $email;

    #[Validate('required|min:3')]
    public $password;

    #[Validate('image|max:5000')]
    public $avatar;

    public function createNewUser(){
        $validated = $this->validate();

        if($this->avatar) {
            $validated['avatar'] = $this->avatar->store('avatar', 'public');
        }

        $this->validate();

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'avatar' => $validated['avatar']
        ]);

        $this->reset([
            'name',
            'email',
            'password',
        ]);

        session()->flash('message', 'User created successfully.');
    }

    public function render()
    {
        return view('livewire.users', [
            'title' => 'Ini adalah halaman title users',
            'users' => User::all(),
        ]);
    }
}

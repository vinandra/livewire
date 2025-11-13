<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;

class Users extends Component
{
    // public $title = 'Ini adalah halaman title users';

    public function render()
    {
        return view('livewire.users', [
            'title' => 'Ini adalah halaman title users',
            'users' => User::all(),
        ]);
    }
}

<?php

namespace App\Livewire\Usuario;

use App\Models\Usuario;
use Livewire\Component;

class UsuarioCreate extends Component
{
    public $user;
    public $email;
    public $nome;
    public $password;

    public function store(){
        $user = Usuario::create([
            'nome'=> $this->nome,
            'email'=> $this->email,
            'password'=> $this->password,
        ]);
        session()->flash('success', 'Cadastro Realizado');
    }
    
    public function render()
    {
        return view('livewire.usuario.usuario-create');
    }
}
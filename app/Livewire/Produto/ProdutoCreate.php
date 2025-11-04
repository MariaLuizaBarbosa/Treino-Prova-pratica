<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;

class ProdutoCreate extends Component
{
    public $produtos;
    public $nome;
    public $descricao;
    public $preco;
    public $quant_min;
    public $quant_estoque;

    public function store(){
        $produtos = Produto::create([
            'nome' => $this->nome,
            'descricao' => $this->descricao,
            'preco' => $this->preco,
            'quant_min' => $this->quant_min,
            'quant_estoque' => $this->quant_estoque
        ]);
        session()->flash('success', 'Cadastro Realizado');
        return redirect()->route('produto.index');
    }

    public function render()
    {
        return view('livewire.produto.produto-create');
    }
}

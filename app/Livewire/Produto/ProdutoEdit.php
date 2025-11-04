<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;

class ProdutoEdit extends Component
{
    public $produtos;
    public $nome;
    public $descricao; 
    public $preco;
    public $quant_estoque;
    public $quant_min;

    public function mount($id)
    {
        $produtos = Produto::find($id);

        $this->produtos = $produtos->id;
        $this->nome = $produtos->nome;
        $this->descricao = $produtos->descricao;
        $this->preco = $produtos->preco;
        $this->quant_estoque = $produtos->quant_estoque;
        $this->quant_min = $produtos->quant_min;
    }

    public function salvar()
    {
        $produtos = Produto::find($this->produtos);
        $produtos->nome = $this->nome;
        $produtos->descricao = $this->descricao;
        $produtos->preco = $this->preco;
        $produtos->quant_estoque = $this->quant_estoque;
        $produtos->quant_min = $this->quant_min;
       
        $produtos->save();
        session()->flash('success', 'Produto Atualizado');
        return redirect()->route('produto.index');
    }
    public function render()
    {
        return view('livewire.produto.produto-edit');
    }
}
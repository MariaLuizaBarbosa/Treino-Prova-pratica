<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;
use Livewire\WithPagination;

class ProdutoIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;

    protected $queryString =[
        'search' => ['except' => ''],
        'perPage' => ['except' => 10],
    ]; 

    public function delete($id)
    {
        Produto::findOrFail($id)->delete();
        session()->flash('message', 'Produto deletado com sucesso.');
    }

    public function render()
    {
        $produtos = Produto::all();
        $produtos = Produto::where('nome', 'like', "%{$this->search}%")->get();
    
        return view('livewire.produto.produto-index', compact('produtos'));
    }
}

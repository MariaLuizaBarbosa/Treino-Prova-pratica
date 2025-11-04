<div class="mt-5">
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"> </button>
        </div>
    @endif

    <div class="card">
        <h5 class="card-header"> Editar Produto </h5>
            <div class="card-body">
                <form wire:submit.prevent="salvar">

                    <div class="mb-3">
                        <label for="nome" class="form-label fw-bold">NOME</label>
                        <input type="text" class="form-control" id="nome" name="nome"
                         wire:model.defer="nome">
                    </div>

                    <div class="mb-3">
                        <label for="descricao" class="form-label fw-bold text-center">DESCRIÇÃO</label>
                        <input type="text" class="form-control" id="descricao" name="descricao"
                            wire:model.defer="descricao">
                    </div>>

                    <div class="mb-3">
                        <label for="preco" class="form-label fw-bold text-center">PREÇO</label>
                        <input type="text" class="form-control" id="preco" name="preco"
                            wire:model.defer="preco">
                    </div>

                    <div class="mb-3">
                        <label for="quant_estoque" class="form-label fw-bold text-center">QUANT. ESTOQUE</label>
                        <input type="text" class="form-control" id="quant_estoque" name="quant_estoque"
                            wire:model.defer="quant_estoque">
                    </div>

                    <div class="mb-3">
                        <label for="nome" class="form-label fw-bold text-center">QUANT. MINIMA</label>
                        <input type="text" class="form-control" id="quant_min" name="quant_min"
                            wire:model.defer="quant_min">
                    </div>
                    
                    <div class="mb-3">
                        <button type="submit" class="btn btn-success">Salvar</button>
                        <a href="{{ route('produto.index') }}" class="btn btn-danger">Cancelar</a>
                    </div>
                </form>
            </div>
     </div>
</div>
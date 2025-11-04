<div>
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="col-md-6 mx-auto">
        <br>
        <br>
        <div class="card" style="background-color: rgb(205, 174, 234)">
            <h5 class="card-header fw-bold text-center" $font-family="sans-serif">Cadastro de Produto</h5>
            <div class="card-body">

                @if (session()->has('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form wire:submit.prevent="store">
                    <div class="mb-3">
                        <label for="nome" class="form-label fw-bold text-center">NOME</label>
                        <input type="text" class="form-control" id="nome" name="nome"
                            wire:model.defer="nome">
                        @error('nome')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="descricao" class="form-label fw-bold text-center">DESCRIÇÃO</label>
                        <input type="text" class="form-control" id="descricao" name="descricao"
                            wire:model.defer="descricao">
                        @error('descricao')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="preco" class="form-label fw-bold text-center">PREÇO</label>
                        <input type="text" class="form-control" id="preco" name="preco"
                            wire:model.defer="preco">
                        @error('preco')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="quant_estoque" class="form-label fw-bold text-center">QUANT. ESTOQUE</label>
                        <input type="text" class="form-control" id="quant_estoque" name="quant_estoque"
                            wire:model.defer="quant_estoque">
                        @error('quant_estoque')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="nome" class="form-label fw-bold text-center">QUANT. MINIMA</label>
                        <input type="text" class="form-control" id="quant_min" name="quant_min"
                            wire:model.defer="quant_min">
                        @error('quant_min')quant_min
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3 text-center">
                        <button type="submit" style="background-color: rgb(90, 231, 130)">Cadastrar</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

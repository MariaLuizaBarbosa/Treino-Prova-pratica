<div>
    <div class="container mt-5">
        {{-- ---------------------------------------------------------------------------------- --}}
        @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismisss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session()->has('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismisss="alert" aria-label="Close"></button>
            </div>
        @endif
        {{-- ------------------------------------------------------------------------------------ --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Buscar Produto</h4>
            <form class="d-flex">
                <input class="form-control me-2" type="search" name="search" placeholder="Buscar por Funcionário"
                    aria-label="search" wire:model.live="search">
                <button class="btn btn-outline-primary" type="submit">Buscar</button>
            </form>
        </div>
        {{-- ------------------------------------------------------------------------------------- --}}
        <div class="card">
            <div class="shadow rounded-4">
                <div class="card-header d-flex justify-content-between alingn-items-center text-white"
                    style="background-color: blueviolet">
                    <h5 class="mb-0">Produtos</h5>
                    <a href="{{ route('produto.create') }}" class="btn btn-light btn-sm">
                        <i class="bi bi-plus-circle"></i>
                        Novo Produto
                    </a>
                </div>
        {{-- -------------------------------------------------------------------------------------- --}}
                <div class="card-body p-0">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>NOME</th>
                                <th>DESCRIÇÃO</th>
                                <th>PREÇO</th>
                                <th>QUANT. ESTOQUE</th>
                                <th>QUANT. MÍNIMA</th>
                                <th>AÇÕES</th>
                            </tr>
                        </thead>
        {{-- --------------------------------------------------------------------------------------- --}}
                        <tbody>
                            @foreach($produtos as $p)
                                <tr>       
                                    <td>{{ $p->id }}</td>            
                                    <td>{{ $p->nome }}</td>
                                    <td>{{ $p->descricao }}</td>
                                    <td>{{ $p->preco }}</td>
                                    <td>{{ $p->quant_estoque }}</td>
                                    <td>{{ $p->quant_min }}</td>
                                    <td>
                                        <a href="{{ route('produto.edit', $p->id) }}" class="btn btn-sm"
                                            style="background-color: rgb(240, 240, 146)">EDITAR</a>

                                        <button wire:click="delete({{ $p->id }})" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Tem certeza?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
        {{-- ---------------------------------------------------------------------------------------- --}}
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

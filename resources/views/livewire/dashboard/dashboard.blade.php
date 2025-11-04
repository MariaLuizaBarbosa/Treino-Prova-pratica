<div>

    <div>
    <div class="row">
        <!-- Card 1 -->
        <div class="col-6 d-flex align-items-center justify-content-center vh-100" style="background-color: #552a7f;">
            <div class="text-center p-5 rounded" style="background-color: #b39ddb; width: 400px; height: 300px;">
                <h3 class="fw-bold text-white mb-4">CADASTRO DE PRODUTOS</h3>
                <a href="{{ route('produto.index') }}" class="btn text-white fw-bold px-4"
                    style="background-color: #7e57c2;">CADASTRAR</a>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="col-6 d-flex align-items-center justify-content-center vh-100" style="background-color: #d1c4e9;">
            <div class="text-center p-5 rounded" style="background-color: #9575cd; width: 400px; height: 300px;">
                <h3 class="fw-bold text-white mb-4">Card 2</h3>
                <p class="text-white mb-4">Conteúdo opcional do segundo card.</p>
                 {{-- <a href="{{ route('pagina2') }}" class="btn text-white fw-bold px-4" --}}
                    style="background-color: #512da8;">Ir para Página 2</a>
            </div>
        </div>
    </div>
</div>










   {{-- <div>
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
            <div class="card-body">

                @if (session()->has('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form wire:submit.prevent="store">
                    <div class="mb-3">
                        <label for="nome" class="form-label fw-bold text-center">CADASTRO</label>
                        <input type="text" class="form-control" id="nome" name="nome"
                            wire:model.defer="nome">
                        @error('nome')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3 text-center">
                        <button type="submit" style="background-color: rgb(90, 231, 130)">ACESSAR</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>  --}}

    {{-- <div class="mt-5">
        <div class="row">
            <div class="col-md-4">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body d-flex align-items-center
                    justify-content-between">
                        <div>
                            <h5 class="card-title mb-1">TESTEE LOGIN</h5>
                            <h2 class="fw-bold mb-0"></h2>

                        </div>
                        <div class="bg-primary text-white rounded-circle
                d-flex align-items-center justify-content-center"
                            style="width: 50px; height:50px">
                            <i class="bi bi-person-circle fs-4"></i>
                            {{--  icone  

                        </div>
                    </div>

                </div>
            </div>

        </div>

    </div> --}}
</div>
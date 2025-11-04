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
            <h5 class="card-header fw-bold text-center" $font-family="sans-serif">Cadastro de Usuario</h5>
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
                        <label for="email" class="form-label fw-bold">EMAIL</label>
                        <input type="email" class="form-control" id="email" name="email"
                            placeholder="ex: email@senai.com" wire:model.defer="email">
                        @error('email')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-bold">SENHA</label>
                        <input type="password" class="form-control" id="password" name="password"
                            placeholder="ex: 477895" wire:model.defer="password">
                        @error('senha')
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

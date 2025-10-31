<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Nova Carta</title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Nova Carta</h5>
                <form method="POST">
                    @csrf <!-- cross site request forgery -->
                    @if(isset($card))
                    @method('PATCH')
                    @endif
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" 
                        id="name" name="name" placeholder="Nome" value="{{ old('name', $card->name ?? '') }}" />
                        <label for="name">Nome</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" 
                        id="class" name="class" placeholder="Classe" value="{{ old('class', $card->class ?? '') }}" />
                        <label for="class">Classe</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" 
                        id="is_super" name="is_super" {{ old('is_super', $card->is_super ?? '') ? 'checked="checked"' : '' }}>
                        <label class="form-check-label" for="is_super">
                            É Super Trunfo?
                        </label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="number" class="form-control" step="0.1"
                        id="size" name="size" placeholder="Tamanho" value="{{ old('size', $card->size ?? '') }}" />
                        <label for="size">Tamanho</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="number" class="form-control" 
                        id="max_deep" name="max_deep" placeholder="Profundidade Máxima" value="{{ old('max_deep', $card->max_deep ?? '') }}" />
                        <label for="max_deep">Profundidade Máxima</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="number" class="form-control" 
                        id="min_deep" name="min_deep" placeholder="Profundidade Mínima" value="{{ old('min_deep', $card->min_deep ?? '') }}" />
                        <label for="min_deep">Profundidade Mínima</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="number" class="form-control" 
                        id="babies" name="babies" placeholder="Filhotes" value="{{ old('babies', $card->babies ?? '') }}" />
                        <label for="babies">Filhotes</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="number" class="form-control" 
                        id="babies_size" name="babies_size" placeholder="Tamanho dos Filhotes" value="{{ old('babies_size', $card->babies_size ?? '') }}" />
                        <label for="babies_size">Tamanho dos Filhotes</label>
                    </div>

                    <button type="submit" class="btn btn-primary">Salvar</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
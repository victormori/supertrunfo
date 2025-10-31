<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Lista de Cartas</title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Lista de Cartas</h5>
                <a href="{{ route('cards.create') }}" class="btn btn-primary">Adicionar Nova Carta</a>
            </div>
        </div>

        @if(isset($cards) && count($cards) > 0)
        @foreach($cards as $card)
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $card->name }}</h5>
                <a href="{{ route('cards.show', ['card' => $card->id]) }}" class="btn btn-primary">Visualizar</a>
                <a href="{{ route('cards.edit', ['card' => $card->id]) }}" class="btn btn-warning">Editar</a>
                <form action="{{ route('cards.destroy', ['card' => $card->id]) }}" method="POST" style="display: inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Excluir</button>
                </form>
            </div>
        </div>
        @endforeach
        @endif
    </div>
</body>
</html>
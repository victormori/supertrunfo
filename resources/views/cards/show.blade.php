<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Detalhe da Carta</title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Detalhe da Carta</h5>
                <a href="{{ route('cards.index') }}" class="btn btn-primary">Voltar</a>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $card->name }}</h5>
                <p>Classe: {{ $card->class }}</p>
                <p>Tamanho: {{ $card->size }}m</p>
                <p>Super Trunfo: {{ $card->is_super ? 'Sim' : 'Não' }}</p>
                <p>Profundidade Mínima: {{ $card->min_deep }}m</p>
                <p>Profundidade Máxima: {{ $card->max_deep }}m</p>
                <p>Número de Filhotes: {{ $card->babies }}</p>
                <p>Tamanho dos Filhotes: {{ $card->babies_size }}cm</p>
            </div>
        </div>
    </div>
</body>
</html>
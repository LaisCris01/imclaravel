@vite(['resources/css/styleimc.css', 'resources/js/app.js'])

<div class="container-fluid">
    <div class="row">

        <div class="titulo">
            <h2>📊 Painel de Controle</h2>
            <hr>
            <h5 class="mt-4">Entrada de Dados</h5>
            <form method="post" action="{{route('imc.store')}}">
                @csrf
                <div class="mb-3">
                    <label for="nome" class="form-label">Nome:</label>
                    <input type="text" class="form-control" id="nome" name="nome" value="{{ old('nome') }}" required>
                </div>
                <div class="mb-3">
                    <label for="peso" class="form-label">Peso (kg):</label>
                    <input type="number" class="form-control" id="peso" name="peso" step="0.01" value="{{ old('peso') }}" required>
                </div>
                <div class="mb-3">
                    <label for="altura" class="form-label">Altura (m):</label>
                    <input type="number" class="form-control" id="altura" name="altura" step="0.01" value="{{ old('altura') }}" required>
                </div>
                <button type="submit" class="btn btn-success w-100">Calcular</button>
            </form>
        </div>

        <div class="col-md-9 main-content">
            <h1 class="mb-4">Dashboard de IMC</h1>
            <p class="lead">Resultados de: <strong></strong></p>

            <label id="result">imc: {{$resultado["imc"]}}</label><br>
            <label id="result">faixa: {{$resultado["faixa"]}}</label><br>
         

        </div>
    </div>
</div>


<x-layout>
    <?php
    // --- Lógica PHP (Processamento dos dados) ---
    $nome_display = "Usuário";
    $peso_display = "N/A";
    $altura_display = "N/A";
    $imc_resultado = null;
    $imc_formatado = "---";
    $classificacao = "Aguardando Cálculo...";
    $card_class = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Coleta e sanitiza os dados
        $nome = htmlspecialchars($_POST['nome'] ?? 'Usuário');
       $peso = (float)($_POST['peso'] ?? 0);
        $altura = (float)($_POST['altura'] ?? 0);

        $nome_display = $nome;
        $peso_display = number_format($peso, 2, ',', '.') . " kg";
        $altura_display = number_format($altura, 2, ',', '.') . " m";

        // Verifica se altura e peso são válidos
        if ($peso > 0 && $altura > 0) {
            $imc_resultado = $peso / ($altura * $altura);
            $imc_formatado = number_format($imc_resultado, 2, ',', '.');

            // Determina a classificação e a cor do card
            if ($imc_resultado < 18.5) {
                $classificacao = "Abaixo do peso";
                $card_class = "bg-abaixopeso";
            } elseif ($imc_resultado < 24.9) {
                $classificacao = "Peso normal";
                $card_class = "bg-normal";
            } elseif ($imc_resultado < 29.9) {
                $classificacao = "Sobrepeso";
                $card_class = "bg-sobrepeso";
            } else {
                $classificacao = "Obesidade";
                $card_class = "bg-obesidade";
            }
        } else {
            $classificacao = "Erro: Peso/Altura inválidos";
        }
    }
    ?>

    <div class="container-fluid">
        <div class="row">

            <div class="col-md-3 sidebar">
                <h2>📊 Painel de Controle</h2>
                <hr>
                <h5 class="mt-4">Entrada de Dados</h5>
                <form method="post" action="">
                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome:</label>
                        <input type="text" class="form-control" id="nome" name="nome" value="<?php echo htmlspecialchars($_POST['nome'] ?? ''); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="peso" class="form-label">Peso (kg):</label>
                        <input type="number" class="form-control" id="peso" name="peso" step="0.01" value="<?php echo htmlspecialchars($_POST['peso'] ?? ''); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="altura" class="form-label">Altura (m):</label>
                        <input type="number" class="form-control" id="altura" name="altura" step="0.01" value="<?php echo htmlspecialchars($_POST['altura'] ?? ''); ?>" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Calcular</button>
                </form>
            </div>

            <div class="col-md-9 main-content">
                <h1 class="mb-4">Dashboard de IMC</h1>
                <p class="lead">Resultados de: **<?php echo $nome_display; ?>**</p>
                <hr>

                <div class="row">

                    <div class="col-md-4">
                        <div class="card card-result <?php echo $card_class; ?>">
                            <div class="card-body">
                                <h5 class="card-title">Índice de Massa Corporal (IMC)</h5>
                                <p class="card-text fs-1 fw-bold"><?php echo $imc_formatado; ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card card-result bg-light">
                            <div class="card-body">
                                <h5 class="card-title">Classificação</h5>
                                <p class="card-text fs-3 fw-semibold"><?php echo $classificacao; ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card card-result bg-light">
                            <div class="card-body">
                                <h5 class="card-title">Dados Inseridos</h5>
                                <p class="card-text mb-0">Peso: **<?php echo $peso_display; ?>**</p>
                                <p class="card-text mb-0">Altura: **<?php echo $altura_display; ?>**</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

</x-layout>
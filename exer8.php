<?php
// --- BLOCO DE PROCESSAMENTO (PHP) ---
$n1 = $n2 = "";
$operacao = "";
$resultado = null;
$expressao = "";
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validar N1
    if (isset($_POST['n1']) && $_POST['n1'] !== '') {
        $str = str_replace(',', '.', trim($_POST['n1']));
        $filtrado = filter_var($str, FILTER_VALIDATE_FLOAT);
        if ($filtrado === false) {
            $erros[] = "N1 inválido. Digite um número.";
            $n1 = htmlspecialchars(trim($_POST['n1']));
        } else {
            $n1 = $filtrado;
        }
    } else {
        $erros[] = "O campo N1 é obrigatório.";
    }

    // Validar N2
    if (isset($_POST['n2']) && $_POST['n2'] !== '') {
        $str = str_replace(',', '.', trim($_POST['n2']));
        $filtrado = filter_var($str, FILTER_VALIDATE_FLOAT);
        if ($filtrado === false) {
            $erros[] = "N2 inválido. Digite um número.";
            $n2 = htmlspecialchars(trim($_POST['n2']));
        } else {
            $n2 = $filtrado;
        }
    } else {
        $erros[] = "O campo N2 é obrigatório.";
    }

    // Validar operação
    $operacoes_validas = ['somar', 'subtrair', 'multiplicar', 'dividir'];
    if (isset($_POST['operacao']) && in_array($_POST['operacao'], $operacoes_validas)) {
        $operacao = $_POST['operacao'];
    } else {
        $erros[] = "Selecione uma operação válida.";
    }

    // Calcular (se sem erros)
    if (count($erros) == 0) {

        $simbolo = "";

        switch ($operacao) {

            case 'somar':
                $resultado = $n1 + $n2;
                $simbolo = '+';
                break;

            case 'subtrair':
                $resultado = $n1 - $n2;
                $simbolo = '-';
                break;

            case 'multiplicar':
                $resultado = $n1 * $n2;
                $simbolo = '*';
                break;

            case 'dividir':

                if ($n2 == 0) {

                    $erros[] = "Erro: Divisão por zero não é permitida.";
                } else {

                    $resultado = $n1 / $n2;
                    $simbolo = '/';
                }

                break;
        }

        if ($resultado !== null) {

            $n1_fmt  = number_format($n1, 2, ',', '.');
            $n2_fmt  = number_format($n2, 2, ',', '.');
            $res_fmt = number_format($resultado, 2, ',', '.');

            $expressao = "$n1_fmt $simbolo $n2_fmt = <strong>$res_fmt</strong>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Ex. 8: Calculadora Simples</title>
    <style>
        :root {
            --bg: #eef2f7;
            --surface: #ffffff;
            --text: #0f172a;
            --muted: #64748b;
            --primary: #2563eb;
            --primary-soft: #eaf2ff;
            --border: #d6dce5;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: var(--bg);

            display: flex;
            justify-content: center;
            align-items: flex-start;

            padding: 35px;
        }

        .container {
            width: min(760px, calc(100% - 32px));

            margin: 30px auto;

            background: #fff;

            padding: 30px;

            border-radius: 30px;

            box-shadow: 0 10px 25px rgba(0, 0, 0, .08);

        }

        h2 {
            margin: 0 0 15px;

            font-size: 3rem;

            color: var(--text);
        }

        p {
            color: var(--muted);

            margin-bottom: 30px;
        }

        .card {
            background: #edf3fc;

            border: 1px solid #c7d7f6;

            border-radius: 25px;

            padding: 24px;

            margin-bottom: 30px;
        }

        form {
            display: grid;

            gap: 22px;
        }

        label {
            display: block;

            font-size: 1.1rem;

            font-weight: 600;

            margin-bottom: 10px;
        }

        input[type="text"] {
            width: 100%;

            padding: 18px;

            font-size: 1.1rem;

            border: 1px solid var(--border);

            border-radius: 16px;

            outline: none;
        }

        input[type="text"]:focus {
            border-color: var(--primary);

            box-shadow: 0 0 0 4px rgba(37, 99, 235, .15);
        }

        .actions {
            display: flex;

            justify-content: flex-end;
        }

        .btn,
        input[type="submit"] {
            background: var(--primary);

            color: #fff;

            border: none;

            border-radius: 16px;

            padding: 16px 28px;

            font-size: 1.1rem;

            cursor: pointer;
        }

        .btn:hover,
        input[type="submit"]:hover {
            opacity: .9;
        }

        .small-note {
            margin-top: 25px;

            color: var(--muted);

            font-size: .95rem;
        }

        .erro {
            background: #fee2e2;

            border: 1px solid #fecaca;

            color: #b91c1c;

            padding: 15px;

            border-radius: 16px;

            margin-bottom: 20px;
        }

        .resultado {
            background: #d1fae5;

            border: 1px solid #6ee7b7;

            color: #0f5132;

            padding: 15px;

            border-radius: 16px;

            margin-bottom: 20px;
        }

        select {

            width: 100%;

            padding: 18px;

            font-size: 1.1rem;

            border: 1px solid var(--border);

            border-radius: 16px;

            outline: none;

            background: #fff;
        }

        select:focus {

            border-color: var(--primary);

            box-shadow: 0 0 0 4px rgba(37, 99, 235, .15);
        }

        @media(max-width:768px) {

            body {
                padding: 20px;
            }

            .container {
                width: 100%;
            }

            h2 {
                font-size: 2.3rem;
            }

            .actions {
                justify-content: stretch;
            }

            .btn,
            input[type="submit"] {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>Calculadora Simples</h2>

        <p>Digite dois números e escolha uma operação matemática.</p>

        <div class="card">

            <strong>Exercício 8</strong><br>

            Calculadora Simples (switch/case)

        </div>

        <?php

        if (count($erros) > 0) {

            echo "<div class='erro'><ul>";

            foreach ($erros as $erro) {

                echo "<li>$erro</li>";
            }

            echo "</ul></div>";
        }

        if (!empty($expressao)) {

            echo "<div class='resultado'>$expressao</div>";
        }

        ?>

        <form method="post" action="">

            <div>

                <label for="n1">Primeiro número</label>

                <input
                    type="text"
                    id="n1"
                    name="n1"
                    placeholder="Ex: 10"
                    value="<?= htmlspecialchars($n1) ?>">

            </div>

            <div>

                <label for="n2">Segundo número</label>

                <input
                    type="text"
                    id="n2"
                    name="n2"
                    placeholder="Ex: 5"
                    value="<?= htmlspecialchars($n2) ?>">

            </div>

            <div>

                <label for="operacao">Operação</label>

                <select id="operacao" name="operacao">

                    <option value="">-- Selecione --</option>

                    <option value="somar" <?= ($operacao == 'somar') ? 'selected' : '' ?>>

                        Somar

                    </option>

                    <option value="subtrair" <?= ($operacao == 'subtrair') ? 'selected' : '' ?>>

                        Subtrair

                    </option>

                    <option value="multiplicar" <?= ($operacao == 'multiplicar') ? 'selected' : '' ?>>

                        Multiplicar

                    </option>

                    <option value="dividir" <?= ($operacao == 'dividir') ? 'selected' : '' ?>>

                        Dividir

                    </option>

                </select>

            </div>

            <div class="actions">

                <input type="submit" value="Calcular">

            </div>

        </form>

        <div class="small-note">

            Você pode usar vírgula ou ponto nos números.

        </div>

    </div>

</body>

</html>
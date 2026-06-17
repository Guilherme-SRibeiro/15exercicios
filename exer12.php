<?php
// --- BLOCO DE PROCESSAMENTO (PHP) ---
$inicio = $fim = "";
$pares = [];
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validar início
    if (isset($_POST['inicio']) && $_POST['inicio'] !== '') {
        $filtrado = filter_var(trim($_POST['inicio']), FILTER_VALIDATE_INT);
        if ($filtrado === false) {
            $erros[] = "Número inicial inválido. Digite um inteiro.";
            $inicio  = htmlspecialchars(trim($_POST['inicio']));
        } else {
            $inicio = $filtrado;
        }
    } else {
        $erros[] = "O campo Número Inicial é obrigatório.";
    }

    // Validar fim
    if (isset($_POST['fim']) && $_POST['fim'] !== '') {
        $filtrado = filter_var(trim($_POST['fim']), FILTER_VALIDATE_INT);
        if ($filtrado === false) {
            $erros[] = "Número final inválido. Digite um inteiro.";
            $fim     = htmlspecialchars(trim($_POST['fim']));
        } else {
            $fim = $filtrado;
        }
    } else {
        $erros[] = "O campo Número Final é obrigatório.";
    }

    // Validar ordem
    if (count($erros) == 0 && $inicio >= $fim) {
        $erros[] = "O número inicial deve ser menor que o número final.";
    }

    // Calcular
    if (count($erros) == 0) {
        for ($i = $inicio; $i <= $fim; $i++) {
            if ($i % 2 == 0) {
                $pares[] = $i;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Ex. 12: Pares no Intervalo</title>
    <style>
        :root {
            --bg: #eef2f7;
            --surface: #ffffff;
            --text: #0f172a;
            --muted: #64748b;
            --primary: #2563eb;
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

            width: 760px;

            background: #fff;

            border-radius: 30px;

            padding: 30px;

            box-shadow: 0 5px 20px rgba(0, 0, 0, .08);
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

            border-color: #2563eb;

            box-shadow: 0 0 0 4px rgba(37, 99, 235, .15);
        }

        .actions {

            display: flex;

            justify-content: flex-end;

            margin-top: 15px;
        }

        input[type="submit"] {

            display: block;

            background: #2563eb;

            color: #fff;

            border: none;

            border-radius: 16px;

            padding: 16px 28px;

            font-size: 18px;

            cursor: pointer;

            min-width: 180px;
        }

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

            input[type="submit"] {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>Números Pares no Intervalo</h2>

        <p>Digite um intervalo para listar todos os números pares.</p>

        <div class="card">

            <strong>Exercício 12</strong><br>

            Pares no Intervalo

        </div>

        <?php

        if (count($erros) > 0) {

            echo "<div class='erro'><ul>";

            foreach ($erros as $erro) {

                echo "<li>$erro</li>";
            }

            echo "</ul></div>";
        }

        if (count($erros) == 0 && isset($inicio) && is_int($inicio)) {

            if (empty($pares)) {

                echo "<div class='resultado'>";

                echo "Não há números pares entre <strong>$inicio</strong> e <strong>$fim</strong>.";

                echo "</div>";
            } else {

                $lista = implode(', ', $pares);

                echo "<div class='resultado'>";

                echo "Pares entre <strong>$inicio</strong> e <strong>$fim</strong>: <strong>$lista</strong>";

                echo "</div>";
            }
        }

        ?>

        <form method="post" action="">

            <div>

                <label for="inicio">Número Inicial</label>

                <input
                    type="text"
                    id="inicio"
                    name="inicio"
                    placeholder="Ex: 5"
                    value="<?= htmlspecialchars($inicio) ?>">

            </div>

            <div>

                <label for="fim">Número Final</label>

                <input
                    type="text"
                    id="fim"
                    name="fim"
                    placeholder="Ex: 15"
                    value="<?= htmlspecialchars($fim) ?>">

            </div>

            <div class="actions">

                <input type="submit" value="Listar Pares">

            </div>

        </form>

        <div class="small-note">

            O número inicial deve ser menor que o número final.

        </div>

    </div>

</body>

</html>
<?php
// --- BLOCO DE PROCESSAMENTO (PHP) ---
$numeros_input = ["", "", "", "", ""];
$maior = null;
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numeros_postados = $_POST['numeros'] ?? [];
    $numeros_validos  = [];

    foreach ($numeros_postados as $i => $valor) {
        $numero_campo = $i + 1;
        if (isset($valor) && !empty(trim($valor))) {
            $str      = str_replace(',', '.', trim($valor));
            $filtrado = filter_var($str, FILTER_VALIDATE_FLOAT);
            if ($filtrado === false) {
                $erros[]          = "Campo $numero_campo inválido. Digite um número.";
                $numeros_input[$i] = htmlspecialchars(trim($valor));
            } else {
                $numeros_validos[] = $filtrado;
                $numeros_input[$i] = $filtrado;
            }
        } else {
            $erros[] = "Campo $numero_campo é obrigatório.";
        }
    }

    if (count($numeros_validos) == 5) {
        // Encontrar o maior usando foreach (conforme enunciado)
        $maior = $numeros_validos[0];
        foreach ($numeros_validos as $num) {
            if ($num > $maior) {
                $maior = $num;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Ex. 15: Maior Valor</title>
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

            background: var(--surface);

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
            border-color: var(--primary);

            box-shadow: 0 0 0 4px rgba(37, 99, 235, .15);
        }

        .actions {
            display: flex;

            justify-content: flex-end;
        }

        input[type="submit"] {
            background: var(--primary);

            color: #fff;

            border: none;

            border-radius: 16px;

            padding: 16px 28px;

            font-size: 1.1rem;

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

        <h2>Encontrar o Maior Valor</h2>

        <p>Digite 5 números para descobrir qual é o maior.</p>

        <div class="card">

            <strong>Exercício 15</strong><br>

            Encontrar o Maior Valor (Array + foreach)

        </div>

        <?php

        if (count($erros) > 0) {

            echo "<div class='erro'><ul>";

            foreach ($erros as $erro) {

                echo "<li>$erro</li>";
            }

            echo "</ul></div>";
        }

        if ($maior !== null) {

            $maior_fmt = number_format($maior, 2, ',', '.');

            echo "<div class='resultado'>";

            echo "O maior número digitado foi: <strong>$maior_fmt</strong>";

            echo "</div>";
        }

        ?>

        <form method="post" action="">

            <?php for ($i = 0; $i < 5; $i++): ?>

                <div>

                    <label for="num<?= $i ?>">

                        Número <?= $i + 1 ?>

                    </label>

                    <input
                        type="text"
                        id="num<?= $i ?>"
                        name="numeros[]"
                        placeholder="Ex: <?= ($i + 1) * 10 ?>"
                        value="<?= htmlspecialchars($numeros_input[$i]) ?>">

                </div>

            <?php endfor; ?>

            <div class="actions">

                <input type="submit" value="Encontrar Maior">

            </div>

        </form>

        <div class="small-note">

            Digite 5 números para comparar os valores.

        </div>

    </div>

</body>

</html>
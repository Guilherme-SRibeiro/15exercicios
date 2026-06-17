<?php
// --- BLOCO DE PROCESSAMENTO (PHP) ---
$numero = "";
$resultado = null;
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['numero']) && $_POST['numero'] !== '') {
        $filtrado = filter_var(trim($_POST['numero']), FILTER_VALIDATE_INT);
        if ($filtrado === false || $filtrado < 0) {
            $erros[] = "Digite um número inteiro não-negativo.";
            $numero  = htmlspecialchars(trim($_POST['numero']));
        } elseif ($filtrado > 20) {
            $erros[] = "Por favor, use um número até 20 para evitar valores muito grandes.";
            $numero  = $filtrado;
        } else {
            $numero    = $filtrado;
            $resultado = 1;
            for ($i = 2; $i <= $numero; $i++) {
                $resultado *= $i;
            }
        }
    } else {
        $erros[] = "O campo Número é obrigatório.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Ex. 10: Fatorial</title>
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

        <h2>Cálculo de Fatorial</h2>

        <p>Digite um número inteiro para calcular o seu fatorial.</p>

        <div class="card">

            <strong>Exercício 10</strong><br>

            Fatorial (Laço for)

        </div>

        <?php

        if (count($erros) > 0) {

            echo "<div class='erro'><ul>";

            foreach ($erros as $erro) {

                echo "<li>$erro</li>";
            }

            echo "</ul></div>";
        }

        if ($resultado !== null) {

            $resultado_fmt = number_format($resultado, 0, ',', '.');

            echo "<div class='resultado'>";

            echo "O fatorial de <strong>$numero</strong> é <strong>$resultado_fmt</strong>";

            echo "</div>";
        }

        ?>

        <form method="post" action="">

            <div>

                <label for="numero">Número</label>

                <input
                    type="text"
                    id="numero"
                    name="numero"
                    placeholder="Ex: 5"
                    value="<?= htmlspecialchars($numero) ?>">

            </div>

            <div class="actions">

                <input type="submit" value="Calcular">

            </div>

        </form>

        <div class="small-note">

            Utilize números inteiros entre 0 e 20.

        </div>

    </div>

</body>

</html>
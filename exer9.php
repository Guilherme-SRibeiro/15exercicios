<?php
// --- BLOCO DE PROCESSAMENTO (PHP) ---
$numero = "";
$resultado = null;
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['numero']) && $_POST['numero'] !== '') {
        $filtrado = filter_var(trim($_POST['numero']), FILTER_VALIDATE_INT);
        if ($filtrado === false) {
            $erros[] = "Selecione um mês válido.";
        } else {
            $numero = $filtrado;

            switch ($numero) {
                case 1:
                    $resultado = "1 - Janeiro";
                    break;
                case 2:
                    $resultado = "2 - Fevereiro";
                    break;
                case 3:
                    $resultado = "3 - Março";
                    break;
                case 4:
                    $resultado = "4 - Abril";
                    break;
                case 5:
                    $resultado = "5 - Maio";
                    break;
                case 6:
                    $resultado = "6 - Junho";
                    break;
                case 7:
                    $resultado = "7 - Julho";
                    break;
                case 8:
                    $resultado = "8 - Agosto";
                    break;
                case 9:
                    $resultado = "9 - Setembro";
                    break;
                case 10:
                    $resultado = "10 - Outubro";
                    break;
                case 11:
                    $resultado = "11 - Novembro";
                    break;
                case 12:
                    $resultado = "12 - Dezembro";
                    break;
                default:
                    $erros[] = "Número inválido. Escolha entre 1 e 12.";
            }
        }
    } else {
        $erros[] = "Selecione um mês.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Ex. 9: Mês por Extenso</title>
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

        input[type="text"],
        select {

            width: 100%;

            padding: 18px;

            font-size: 1.1rem;

            border: 1px solid var(--border);

            border-radius: 16px;

            outline: none;

            background: #fff;
        }

        input[type="text"]:focus,
        select:focus {

            border-color: var(--primary);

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

            min-width: 160px;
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

        <h2>Mês por Extenso</h2>

        <p>Selecione um número para descobrir o mês correspondente.</p>

        <div class="card">

            <strong>Exercício 9</strong><br>

            Mês por Extenso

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

            echo "<div class='resultado'>";

            echo "Mês: <strong>$resultado</strong>";

            echo "</div>";
        }

        ?>

        <form method="post" action="">

            <div>

                <label for="numero">Número do mês</label>

                <select id="numero" name="numero">

                    <option value="">-- Selecione --</option>

                    <?php for ($i = 1; $i <= 12; $i++): ?>

                        <option value="<?= $i ?>" <?= ($numero == $i) ? 'selected' : '' ?>>

                            <?= $i ?>

                        </option>

                    <?php endfor; ?>

                </select>

            </div>

            <div class="actions">

                <input type="submit" value="Verificar">

            </div>

        </form>

        <div class="small-note">

            Escolha um número entre 1 e 12.

        </div>

    </div>

</body>

</html>
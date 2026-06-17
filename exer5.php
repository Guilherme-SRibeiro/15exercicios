<?php
// --- BLOCO DE PROCESSAMENTO (PHP) ---
$ano_nascimento = "";
$idade = null;
$situacao_voto = "";
$erros = [];

$ano_atual = (int) date('Y');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['ano_nascimento']) && !empty(trim($_POST['ano_nascimento']))) {
        $filtrado = filter_var(trim($_POST['ano_nascimento']), FILTER_VALIDATE_INT);
        if ($filtrado === false || $filtrado < 1900 || $filtrado > $ano_atual) {
            $erros[]        = "Ano de nascimento inválido. Digite um ano entre 1900 e $ano_atual.";
            $ano_nascimento = htmlspecialchars(trim($_POST['ano_nascimento']));
        } else {
            $ano_nascimento = $filtrado;
            $idade          = $ano_atual - $ano_nascimento;

            if ($idade < 16) {
                $situacao_voto = "Não pode votar";
            } elseif ($idade < 18 || $idade >= 70) {
                $situacao_voto = "Voto Facultativo";
            } else {
                $situacao_voto = "Voto Obrigatório";
            }
        }
    } else {
        $erros[] = "O campo Ano de Nascimento é obrigatório.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Ex. 5: Verificador de Votação</title>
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

            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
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

        .nao-vota {
            background: #f8d7da;
            border: 1px solid #dc3545;
            color: #721c24;

            padding: 16px;
            border-radius: 16px;
            margin-bottom: 20px;
        }

        .facultativo {
            background: #fff3cd;
            border: 1px solid #ffc107;
            color: #856404;

            padding: 16px;
            border-radius: 16px;
            margin-bottom: 20px;
        }

        .obrigatorio {
            background: #d1fae5;
            border: 1px solid #6ee7b7;
            color: #0f5132;

            padding: 16px;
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

            .btn,
            input[type="submit"] {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>Verificador de Situação de Votação</h2>

        <p>Informe o ano de nascimento para verificar a situação eleitoral.</p>

        <div class="card">
            <strong>Exercício 5</strong><br>
            Situação de Votação
        </div>

        <?php

        if (count($erros) > 0) {

            echo "<div class='erro'><ul>";

            foreach ($erros as $erro) {
                echo "<li>$erro</li>";
            }

            echo "</ul></div>";
        }

        if ($idade !== null) {

            $classe = match ($situacao_voto) {

                "Não pode votar" => "nao-vota",

                "Voto Facultativo" => "facultativo",

                default => "obrigatorio"
            };

            echo "<div class='$classe'>";

            echo "Idade: <strong>$idade anos</strong><br>";

            echo "Situação: <strong>$situacao_voto</strong>";

            echo "</div>";
        }

        ?>

        <form method="post" action="">

            <div>

                <label for="ano_nascimento">
                    Ano de Nascimento
                </label>

                <input
                    type="text"
                    id="ano_nascimento"
                    name="ano_nascimento"
                    placeholder="Ex: 1990"
                    value="<?= htmlspecialchars($ano_nascimento) ?>">

            </div>

            <div class="actions">

                <input type="submit" value="Verificar">

            </div>

        </form>

        <div class="small-note">

            Digite um ano entre 1900 e <?= $ano_atual ?>.

        </div>

    </div>

</body>

</html>
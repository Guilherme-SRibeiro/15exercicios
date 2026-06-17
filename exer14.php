<?php
// --- BLOCO DE PROCESSAMENTO (PHP) ---
$itens_selecionados = [];
$processado = false;

// Lista de itens disponíveis (serve tanto para exibir o form quanto para validar)
$itens_disponiveis = ['Arroz', 'Feijão', 'Leite', 'Ovos', 'Macarrão', 'Açúcar', 'Café', 'Pão'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $processado = true;
    if (isset($_POST['itens']) && is_array($_POST['itens'])) {
        // Filtrar apenas itens válidos (evita manipulação)
        foreach ($_POST['itens'] as $item) {
            if (in_array($item, $itens_disponiveis)) {
                $itens_selecionados[] = $item;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Ex. 14: Lista de Compras</title>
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
        }

        .itens-form {

            display: grid;

            grid-template-columns: repeat(2, 1fr);

            gap: 15px;
        }

        .itens-form label {

            display: flex;

            align-items: center;

            gap: 10px;

            padding: 14px;

            border: 1px solid var(--border);

            border-radius: 16px;

            cursor: pointer;
        }

        input[type="checkbox"] {

            width: 18px;

            height: 18px;
        }

        .actions {

            display: flex;

            justify-content: flex-end;

            margin-top: 15px;
        }

        input[type="submit"] {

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

        .resultado {

            background: #d1fae5;

            border: 1px solid #6ee7b7;

            color: #0f5132;

            padding: 15px;

            border-radius: 16px;

            margin-bottom: 20px;
        }

        .aviso {

            background: #fff3cd;

            border: 1px solid #ffc107;

            color: #856404;

            padding: 15px;

            border-radius: 16px;

            margin-bottom: 20px;
        }

        ul {

            margin-top: 10px;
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

            .itens-form {
                grid-template-columns: 1fr;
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

        <h2>Lista de Compras</h2>

        <p>Selecione os itens que deseja adicionar à sua lista.</p>

        <div class="card">

            <strong>Exercício 14</strong><br>

            Lista de Compras

        </div>

        <?php

        if ($processado) {

            if (empty($itens_selecionados)) {

                echo "<div class='aviso'>Nenhum item foi selecionado.</div>";
            } else {

                echo "<div class='resultado'>Itens selecionados:<ul>";

                foreach ($itens_selecionados as $item) {

                    echo "<li>$item</li>";
                }

                echo "</ul></div>";
            }
        }

        ?>

        <form method="post" action="">

            <div class="itens-form">

                <?php foreach ($itens_disponiveis as $item): ?>

                    <label>

                        <input
                            type="checkbox"
                            name="itens[]"
                            value="<?= $item ?>"
                            <?= (in_array($item, $itens_selecionados)) ? 'checked' : '' ?>>

                        <?= $item ?>

                    </label>

                <?php endforeach; ?>

            </div>

            <div class="actions">

                <input type="submit" value="Ver Lista">

            </div>

        </form>

        <div class="small-note">

            Selecione um ou mais itens.

        </div>

    </div>

</body>

</html>
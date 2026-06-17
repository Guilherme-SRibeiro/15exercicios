<?php
// --- BLOCO DE PROCESSAMENTO (PHP) ---
$valor_reais = $cotacao_dolar = "";
$resultado = null;
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validar valor em reais
    if (isset($_POST['valor_reais']) && !empty(trim($_POST['valor_reais']))) {
        $str = str_replace(',', '.', trim($_POST['valor_reais']));
        $filtrado = filter_var($str, FILTER_VALIDATE_FLOAT);
        if ($filtrado === false || $filtrado <= 0) {
            $erros[] = "Valor em Reais inválido. Digite um número positivo (ex: 100,00).";
            $valor_reais = htmlspecialchars(trim($_POST['valor_reais']));
        } else {
            $valor_reais = $filtrado;
        }
    } else {
        $erros[] = "O campo Valor em Reais é obrigatório.";
    }

    // Validar cotação do dólar
    if (isset($_POST['cotacao_dolar']) && !empty(trim($_POST['cotacao_dolar']))) {
        $str = str_replace(',', '.', trim($_POST['cotacao_dolar']));
        $filtrado = filter_var($str, FILTER_VALIDATE_FLOAT);
        if ($filtrado === false || $filtrado <= 0) {
            $erros[] = "Cotação do Dólar inválida. Digite um número positivo (ex: 5,12).";
            $cotacao_dolar = htmlspecialchars(trim($_POST['cotacao_dolar']));
        } else {
            $cotacao_dolar = $filtrado;
        }
    } else {
        $erros[] = "O campo Cotação do Dólar é obrigatório.";
    }

    // Calcular
    if (count($erros) == 0) {
        $resultado = $valor_reais / $cotacao_dolar;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ex. 1: Conversor de Moedas</title>
    <style>
        :root {
            --bg: #f8fafc;
            --surface: #ffffff;
            --text: #0f172a;
            --muted: #64748b;
            --primary: #2563eb;
            --primary-soft: #eff6ff;
            --border: rgba(15, 23, 42, 0.12);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: radial-gradient(circle at top left, #eff6ff 0%, #f8fafc 45%, #e2e8f0 100%);
            color: var(--text);
        }

        .container {
            width: min(760px, calc(100% - 32px));
            margin: 32px auto;
            padding: 28px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 28px;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.08);
        }

        h2 {
            margin-top: 0;
            margin-bottom: 10px;
            font-size: clamp(1.9rem, 2.6vw, 2.8rem);
            letter-spacing: -0.03em;
        }

        p {
            margin: 0 0 24px;
            color: var(--muted);
            line-height: 1.7;
        }

        .card {
            padding: 20px;
            border-radius: 24px;
            background: var(--primary-soft);
            border: 1px solid rgba(37, 99, 235, 0.18);
            margin-bottom: 24px;
        }

        .erro {
            color: #b91c1c;
            background-color: #fee2e2;
            border: 1px solid #fecaca;
            padding: 16px;
            margin-bottom: 20px;
            border-radius: 16px;
        }

        .resultado {
            color: #0f5132;
            background-color: #d1fae5;
            border: 1px solid #6ee7b7;
            padding: 16px;
            border-radius: 16px;
            margin-bottom: 20px;
        }

        form {
            display: grid;
            gap: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text);
        }

        input[type="text"] {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid var(--border);
            border-radius: 14px;
            font-size: 1rem;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        input[type="text"]:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
        }

        .actions {
            display: flex;
            justify-content: flex-end;
        }

        .btn {
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 14px;
            padding: 14px 24px;
            font-size: 1rem;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 24px rgba(37, 99, 235, 0.16);
        }

        .small-note {
            margin-top: 18px;
            color: var(--muted);
            font-size: 0.95rem;
        }

        @media (max-width: 640px) {
            .container {
                padding: 22px;
                margin: 24px auto;
            }

            .actions {
                justify-content: stretch;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Conversor de Moedas</h2>
        <p>Converta um valor em Reais para Dólares usando a cotação atual.</p>

        <div class="card">
            <strong>Exercício 1</strong><br>
            Conversor R$ → US$
        </div>

        <?php
        if (count($erros) > 0) {
            echo "<div class='erro'><ul>";
            foreach ($erros as $erro) { echo "<li>$erro</li>"; }
            echo "</ul></div>";
        }
        if ($resultado !== null) {
            $reais_fmt   = number_format($valor_reais, 2, ',', '.');
            $dolares_fmt = number_format($resultado,   2, ',', '.');
            echo "<div class='resultado'>R$ <strong>$reais_fmt</strong> equivalem a US$ <strong>$dolares_fmt</strong></div>";
        }
        ?>

        <form method="post" action="">
            <div>
                <label for="valor_reais">Valor em Reais (R$)</label>
                <input type="text" id="valor_reais" name="valor_reais" placeholder="Ex: 100,00" value="<?= htmlspecialchars($valor_reais) ?>">
            </div>
            <div>
                <label for="cotacao_dolar">Cotação do Dólar (R$)</label>
                <input type="text" id="cotacao_dolar" name="cotacao_dolar" placeholder="Ex: 5,12" value="<?= htmlspecialchars($cotacao_dolar) ?>">
            </div>
            <div class="actions">
                <button type="submit" class="btn">Converter</button>
            </div>
        </form>

        <p class="small-note">Use vírgula ou ponto separando decimais, por exemplo 100,00 ou 100.00.</p>
    </div>
</body>
</html>

<?php
// --- BLOCO DE PROCESSAMENTO (PHP) ---
$base = $altura = "";
$area = $perimetro = null;
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach (['base', 'altura'] as $campo) {
        if (isset($_POST[$campo]) && !empty(trim($_POST[$campo]))) {
            $str      = str_replace(',', '.', trim($_POST[$campo]));
            $filtrado = filter_var($str, FILTER_VALIDATE_FLOAT);
            if ($filtrado === false || $filtrado <= 0) {
                $erros[] = ucfirst($campo) . " inválida. Digite um número positivo.";
                $$campo  = htmlspecialchars(trim($_POST[$campo]));
            } else {
                $$campo = $filtrado;
            }
        } else {
            $erros[] = "O campo " . ucfirst($campo) . " é obrigatório.";
        }
    }

    if (count($erros) == 0) {
        $area      = $base * $altura;
        $perimetro = 2 * ($base + $altura);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ex. 2: Calculadora de Área e Perímetro</title>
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

*{
    box-sizing: border-box;
}

body{
    margin:0;
    min-height:100vh;
    font-family:"Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    background:var(--bg);

    display:flex;
    justify-content:center;
    align-items:flex-start;

    padding:35px;
}

.container{
    width: min(760px, calc(100% - 32px));

    margin: 30px auto;

    background: #fff;

    padding: 30px;

    border-radius: 30px;

    box-shadow: 0 10px 25px rgba(0,0,0,.08);

}

h2{
    margin:0 0 15px;

    font-size:3rem;

    color:var(--text);
}

p{
    color:var(--muted);

    margin-bottom:30px;
}

.card{
    background:#edf3fc;

    border:1px solid #c7d7f6;

    border-radius:25px;

    padding:24px;

    margin-bottom:30px;
}

form{
    display:grid;

    gap:22px;
}

label{
    display:block;

    font-size:1.1rem;

    font-weight:600;

    margin-bottom:10px;
}

input[type="text"]{
    width:100%;

    padding:18px;

    font-size:1.1rem;

    border:1px solid var(--border);

    border-radius:16px;

    outline:none;
}

input[type="text"]:focus{
    border-color:var(--primary);

    box-shadow:0 0 0 4px rgba(37,99,235,.15);
}

.actions{
    display:flex;

    justify-content:flex-end;
}

.btn,
input[type="submit"]{
    background:var(--primary);

    color:#fff;

    border:none;

    border-radius:16px;

    padding:16px 28px;

    font-size:1.1rem;

    cursor:pointer;
}

.btn:hover,
input[type="submit"]:hover{
    opacity:.9;
}

.small-note{
    margin-top:25px;

    color:var(--muted);

    font-size:.95rem;
}

.erro{
    background:#fee2e2;

    border:1px solid #fecaca;

    color:#b91c1c;

    padding:15px;

    border-radius:16px;

    margin-bottom:20px;
}

.resultado{
    background:#d1fae5;

    border:1px solid #6ee7b7;

    color:#0f5132;

    padding:15px;

    border-radius:16px;

    margin-bottom:20px;
}

@media(max-width:768px){

    body{
        padding:20px;
    }

    .container{
        width:100%;
    }

    h2{
        font-size:2.3rem;
    }

    .actions{
        justify-content:stretch;
    }

    .btn,
    input[type="submit"]{
        width:100%;
    }
}
</style>
</head>
<body>

<div class="container">

    <h2>Calculadora de Área e Perímetro do Retângulo</h2>

    <p>Informe a base e a altura para calcular a área e o perímetro.</p>

    <div class="card">
        <strong>Exercício 2</strong><br>
        Área e Perímetro do Retângulo
    </div>

    <?php

    if (count($erros) > 0) {

        echo "<div class='erro'><ul>";

        foreach ($erros as $erro) {
            echo "<li>$erro</li>";
        }

        echo "</ul></div>";
    }

    if ($area !== null) {

        $area_fmt = number_format($area, 2, ',', '.');

        $per_fmt = number_format($perimetro, 2, ',', '.');

        echo "<div class='resultado'>";

        echo "Área: <strong>$area_fmt m²</strong><br>";

        echo "Perímetro: <strong>$per_fmt m</strong>";

        echo "</div>";
    }

    ?>

    <form method="post" action="">

        <div>

            <label for="base">Base (metros)</label>

            <input
                type="text"
                id="base"
                name="base"
                placeholder="Ex: 5,00"
                value="<?= htmlspecialchars($base) ?>">

        </div>

        <div>

            <label for="altura">Altura (metros)</label>

            <input
                type="text"
                id="altura"
                name="altura"
                placeholder="Ex: 3,00"
                value="<?= htmlspecialchars($altura) ?>">

        </div>

        <div class="actions">

            <input type="submit" value="Calcular">

        </div>

    </form>

    <div class="small-note">
        Use vírgula ou ponto separando os decimais. Ex.: 5,50 ou 5.50.
    </div>

</div>

</body>
</html>
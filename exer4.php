<?php

$n1 = $n2 = "";
$media = null;
$situacao = "";
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $notas_postadas = ['n1' => $_POST['n1'] ?? null, 'n2' => $_POST['n2'] ?? null];
    $notas_validas  = [];
    $opcoes_filtro  = ["options" => ["min_range" => 0, "max_range" => 10]];

    foreach ($notas_postadas as $chave => $valor) {
        if (isset($valor) && !empty(trim($valor))) {
            $str      = str_replace(',', '.', trim($valor));
            $filtrado = filter_var($str, FILTER_VALIDATE_FLOAT, $opcoes_filtro);
            if ($filtrado === false) {
                $erros[] = "Nota " . strtoupper($chave) . " inválida. Deve ser entre 0 e 10.";
                $$chave  = htmlspecialchars(trim($valor));
            } else {
                $notas_validas[] = $filtrado;
                $$chave = $filtrado;
            }
        } else {
            $erros[] = "Nota " . strtoupper($chave) . " é obrigatória.";
        }
    }

    if (count($notas_validas) == 2) {
        $media = ($notas_validas[0] + $notas_validas[1]) / 2;

        if ($media >= 7) {
            $situacao = "Aprovado";
        } elseif ($media >= 4) {
            $situacao = "Em Recuperação";
        } else {
            $situacao = "Reprovado";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Ex. 4: Situação do Aluno</title>
    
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
            width:760px;
            background:var(--surface);
            border-radius:30px;
            padding:30px;
            box-shadow:0 5px 20px rgba(0,0,0,0.08);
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
    width:100%;
}

input[type="submit"]{

    background:#2563eb;

    color:#fff;

    border:none;

    border-radius:16px;

    padding:16px 30px;

    font-size:18px;

    cursor:pointer;

    min-width:160px;

    display:inline-block;
}

        input[type="submit"]:hover{
            opacity:0.9;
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

        .aprovado{
            background:#d1fae5;
            border:1px solid #6ee7b7;
            color:#0f5132;

            padding:16px;
            border-radius:16px;
            margin-bottom:20px;
        }

        .recuperacao{
            background:#fff3cd;
            border:1px solid #ffc107;
            color:#856404;

            padding:16px;
            border-radius:16px;
            margin-bottom:20px;
        }

        .reprovado{
            background:#f8d7da;
            border:1px solid #dc3545;
            color:#721c24;

            padding:16px;
            border-radius:16px;
            margin-bottom:20px;
        }

    </style>

</head>
<body>

<div class="container">

    <h2>Verificador de Situação do Aluno</h2>

    <p>Informe as duas notas do aluno para calcular a média e verificar a situação.</p>

    <div class="card">
        <strong>Exercício 4</strong><br>
        Situação do Aluno
    </div>

    <?php

    if (count($erros) > 0) {

        echo "<div class='erro'><ul>";

        foreach ($erros as $erro) {
            echo "<li>$erro</li>";
        }

        echo "</ul></div>";
    }

    if ($media !== null) {

        $media_fmt = number_format($media, 2, ',', '.');

            $classe = match($situacao) {

                "Aprovado" => "aprovado",

                "Em Recuperação" => "recuperacao",

                default => "reprovado"

            };

        echo "<div class='$classe'>";

        echo "Média: <strong>$media_fmt</strong><br>";

        echo "Situação: <strong>$situacao</strong>";

        echo "</div>";
    }

    ?>

    <form method="post" action="">

        <div>

            <label for="n1">Nota 1</label>

            <input
                type="text"
                id="n1"
                name="n1"
                placeholder="Ex: 8,5"
                value="<?= htmlspecialchars($n1) ?>">

        </div>

        <div>

            <label for="n2">Nota 2</label>

            <input
                type="text"
                id="n2"
                name="n2"
                placeholder="Ex: 7,0"
                value="<?= htmlspecialchars($n2) ?>">

        </div>

        <div class="actions">

            <input type="submit" value="Verificar">

        </div>

    </form>

    <div class="small-note">
        Digite notas entre 0 e 10. Você pode usar vírgula ou ponto.
    </div>

</div>

</body>
</html>
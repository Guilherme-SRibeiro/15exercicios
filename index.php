<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercícios de PHP</title>
    <style>
        :root {
            --bg: #eef2ff;
            --surface: #ffffff;
            --text: #0f172a;
            --muted: #64748b;
            --border: rgba(15, 23, 42, 0.12);
            --primary: #4f46e5;
            --primary-soft: #eef2ff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: radial-gradient(circle at top left, #eef2ff 0%, #f8fafc 45%, #e2e8f0 100%);
            color: var(--text);
        }

        .page {
            width: min(1140px, calc(100% - 32px));
            margin: 0 auto;
            padding: 36px 0;
        }

        header {
            display: grid;
            gap: 18px;
            padding: 32px;
            border-radius: 32px;
            background: linear-gradient(135deg, #4f46e5, #2563eb);
            color: #ffffff;
            box-shadow: 0 24px 80px rgba(59, 130, 246, 0.18);
        }

        header h1 {
            margin: 0;
            font-size: clamp(2rem, 4vw, 3.2rem);
            line-height: 1.05;
        }

        header p {
            margin: 0;
            max-width: 720px;
            opacity: 0.92;
            line-height: 1.7;
        }

        .lista {
            margin-top: 32px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 18px;
        }

        .lista a {
            display: block;
            padding: 22px 20px;
            border-radius: 24px;
            border: 1px solid var(--border);
            background: var(--surface);
            color: var(--text);
            text-decoration: none;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.06);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .lista a:hover,
        .lista a:focus-visible {
            transform: translateY(-3px);
            box-shadow: 0 24px 50px rgba(15, 23, 42, 0.14);
            border-color: rgba(79, 70, 229, 0.35);
        }

        .lista span {
            display: block;
            margin-bottom: 12px;
            font-weight: 700;
            color: #111827;
        }

        .footer {
            margin-top: 32px;
            padding: 18px 24px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.85);
            color: var(--muted);
            font-size: 0.95rem;
            text-align: center;
            border: 1px solid rgba(15, 23, 42, 0.06);
        }

        @media (max-width: 720px) {
            .page {
                width: calc(100% - 24px);
            }

            .lista {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        <header>
            <div>
                <h1>Exercícios de PHP</h1>
                <p>Clique em um cartão para abrir o exercício correspondente.</p>
            </div>
        </header>

        <div class="lista">
            <a href="exer1.php"><span>Exercício 1</span>Conversor de Moedas</a>
            <a href="exer2.php"><span>Exercício 2</span>Área e Perímetro</a>
            <a href="exer3.php"><span>Exercício 3</span>Consumo de Combustível</a>
            <a href="exer4.php"><span>Exercício 4</span>Situação do Aluno</a>
            <a href="exer5.php"><span>Exercício 5</span>Situação de Votação</a>
            <a href="exer6.php"><span>Exercício 6</span>Par ou Ímpar</a>
            <a href="exer7.php"><span>Exercício 7</span>Dia da Semana</a>
            <a href="exer8.php"><span>Exercício 8</span>Calculadora Simples</a>
            <a href="exer9.php"><span>Exercício 9</span>Mês por Extenso</a>
            <a href="exer10.php"><span>Exercício 10</span>Fatorial</a>
            <a href="exer11.php"><span>Exercício 11</span>Somatório de 1 a N</a>
            <a href="exer12.php"><span>Exercício 12</span>Pares no Intervalo</a>
            <a href="exer13.php"><span>Exercício 13</span>Média de Vários Valores</a>
            <a href="exer14.php"><span>Exercício 14</span>Lista de Compras</a>
            <a href="exer15.php"><span>Exercício 15</span>Maior Valor</a>
        </div>

    </div>
</body>
</html>

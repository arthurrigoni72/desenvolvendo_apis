<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca PHP</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>

<body>
    <main>
        <?php

        require_once __DIR__ . "/Entidades/livro.php";


        $livro1 = new livro("Banco de Dados amador", 2025, false, "Uma introdução ao universo dos bancos de dados, apresentando conceitos fundamentais como tabelas, registros, relacionamentos e comandos SQL.");
        $livro2 = new livro("O Senhor dos Anéis", 1954, true, "Em uma terra habitada por hobbits, elfos, anões e homens, Frodo Bolseiro recebe a missão de destruir o Um Anel, um artefato poderoso capaz de mergulhar toda a Terra-média nas trevas.");
        $livro3 = new livro("Harry Potter e a Pedra Filosofal", 1997, true, "Harry Potter descobre, aos onze anos, que é um bruxo e começa a estudar na Escola de Magia e Bruxaria de Hogwarts, onde faz amigos, descobre segredos sobre seu passado e enfrenta um grande mistério.");
        $livro4 = new livro("O Hobbit", 1937, false, "Bilbo Bolseiro, um hobbit que aprecia uma vida tranquila, embarca inesperadamente em uma aventura ao lado de treze anões e do mago Gandalf para recuperar um tesouro protegido pelo dragão Smaug.");
        $livro5 = new livro("Dom Casmurro", 1899, true, "Bentinho narra sua história de amor com Capitu, desde a juventude até a vida adulta, levantando dúvidas sobre fidelidade, ciúmes e uma possível traição que marcou seu casamento.");
        $livro6 = new livro("A Culpa é das Estrelas", 2012, true, "Hazel Grace e Augustus Waters se conhecem em um grupo de apoio para jovens com câncer e desenvolvem uma intensa história de amor, amizade e descobertas sobre a vida.");
        echo $livro1->apresentarLivro();
        echo $livro2->apresentarLivro();
        echo $livro3->apresentarLivro();
        echo $livro4->apresentarLivro();
        echo $livro5->apresentarLivro();
        echo $livro6->apresentarLivro();



        // Funções
        // Funções sem retorno:

        // function ehMaiorIdade() {}

        // //Funções com retorno
        // echo (apresentarLivro("Banco de Dados Amador", 2025, false));
        // echo ('<br><br>');
        // echo (apresentarLivro("Guerra nas Estrelas", 2005, true));


        // function apresentarLivro(string $titulo, int $ano, bool $disponivel): string
        // {
        //     // if ($disponivel) {
        //     //     return "O seu livro existe na biblioteca!";
        //     // } else {
        //     //     return "O seu livro não existe na biblioteca!";
        //     // }

        //     // ou


        //     $disponibilidade = $disponivel ? "Disponivel" : "Não disponivel";
        //     return $titulo . '(' . $ano . ') - ' . $disponibilidade;
        // }
        ?>

    </main>



</body>

</html>
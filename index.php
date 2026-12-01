<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    // Funções
    // Funções sem retorno:

    function ehMaiorIdade() {}

    //Funções com retorno
    echo (apresentarLivro("Banco de Dados Amador", 2025, false));
    echo ('<br><br>');
    echo (apresentarLivro("Guerra nas Estrelas", 2005, true));


    function apresentarLivro(string $titulo, int $ano, bool $disponivel): string
    {
        // if ($disponivel) {
        //     return "O seu livro existe na biblioteca!";
        // } else {
        //     return "O seu livro não existe na biblioteca!";
        // }

        // ou


        $disponibilidade = $disponivel ? "Disponivel" : "Não disponivel";
        return $titulo . ' (' . $ano . ') - ' . $disponibilidade;
    }
    ?>

</body>

</html>
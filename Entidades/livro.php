<?php
class livro
{
    // Proprietades/Atributos
    public function __construct(

        private string $titulo,
        private int $ano,
        private bool $diponivel = true,

    ) {}
    public function apresentarLivro(string $titulo, int $ano, bool $disponivel): string
    {
        $disponibilidade = $disponivel ? "Disponivel" : "Não disponivel";
        return $titulo . ' (' . $ano . ') - ' . $disponibilidade;
    }
}

<?php
class livro
{
    // Proprietades/Atributos
    public function __construct(

        private string $titulo,
        private int $ano,
        private bool $disponivel = true,
        private string $sinopse,

    ) {}
    public function apresentarLivro(): string
    {
        $disponibilidade = $this->disponivel ? "Disponivel" : "Não disponivel";
        $classe = $this->disponivel ? "disponivel" : "indisponivel";

        $html = '    <div class="livro">
        <h2>' . $this->titulo . ' (' . $this->ano . ')</h2>
        <p>' . $this->sinopse . '</p>
        <hr>
        <div class="exibirDisp">
        <h3 class="' . $classe . '">' . $disponibilidade . '</h3>
        </div>
    </div>';


        return $html;
    }
}

<?php
class Desenvolvedor
{
    public string $nome;
    public string $linguagem;

    public function __construct($nome, $linguagem)
    {
        $this->nome = $nome;
        $this->linguagem = $linguagem;
    }

    public function mostrar()
    {
        return "Oi, meu nome é " . $this->nome . " e eu programo em " . $this->linguagem . "";
    }
}

$dev = new Desenvolvedor("Willie", "Javascript");
echo $dev->mostrar();
?>
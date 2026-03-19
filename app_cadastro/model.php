<?php
class Aluno {
    private $id;
    private $nome;
    private $idade;

    public function __get($atributo){
        return $this->$atributo;
    }

    public function __set($atributo, $dado){
        $this->$atributo = $dado;
        return $this;
    }
}
?>
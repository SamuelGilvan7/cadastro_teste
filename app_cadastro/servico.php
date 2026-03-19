<?php 
    class AlunoService {
        private $conexao;
        private $aluno;

        public function __construct( conexao $conexao, Aluno $aluno)
        {
           $this->conexao = $conexao->conectar();
           $this->aluno = $aluno; 
        }

        public function salvar() {
            $query = "INSERT INTO aluno (nome, idade) VALUES (?,?)";

            $stmt = $this->conexao->prepare($query);
            $stmt->bindValue(1,$this->aluno->__get('nome'));
            $stmt->bindValue(2,$this->aluno->__get('idade'));

            return $stmt->execute();
        }
    }
?>
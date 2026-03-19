<?php 
require_once "app_cadastro/conexao.php";
require_once "app_cadastro/model.php";
require_once "app_cadastro/servico.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome']);
    $idade = $_POST['idade'];

    if (empty($nome) || empty($idade)) {
        die('Preencha todos os campos');
    }

    $aluno = new Aluno();
    $aluno->__set('nome', $nome)
          ->__set('idade', $idade);

    // salvar
    $conexao = new Conexao();
    $service = new AlunoService($conexao, $aluno);

    if ($service->salvar()) {
        header('Location: sucesso.php');
        exit;
        
    } else {
        echo "Erro ao salvar!";
    }
}
?>
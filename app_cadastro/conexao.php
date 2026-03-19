<?php
class Conexao {
    private $host = 'localhost';
    private $dbname = 'escola'; 
    private $user = 'root' ;
    private $pass = '';

    public function conectar() {
        try{
            $con = new PDO("mysql:host=$this->host;
            dbname=$this->dbname",
            "$this->user");

            return $con;
        }catch (Exception $e){
            echo $e->getMessage();
        }
    }
}

?>
<?php

class Produto{
    private $pdo;

    function conecta(){
        $dns  = "mysql:etim-imagens;host=localhost";
        $user = "root";
        $pass = "";

        try{
            $this->pdo = new PDO($dns,$user,$pass );
        } catch (\Throwable $th) {
            return false;
        }

    }
}
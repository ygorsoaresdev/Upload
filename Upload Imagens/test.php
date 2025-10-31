<?php

require'classes/Produto.class.php';
$p = new Produto();

$realorfaike = $p -> conecta();
if($realorfaike) {
    echo"<script>alert('Conectado ao banco')</script>";
}else{
    echo"<script>alert('Eroo ao conectar ao banco')</script>";

}
<?php

use Illuminate\Support\Facades\DB;

//CRUD para lidar com os registros da tabela

$produtos0 = DB::select("SELECT*FROM produtos WHERE preco > 100");
$produtos1 = DB::selectOne("SELECT* FROM produtos WERE id = ? AND nome = ?", [$id,
$nome]);
$produtos2 = DB:: insert("INSERT INTO produtos (id, nome, preco) VALUES (?, ?, ?)",
[$id, $nome, $preco]);
$produtos3 = DB:: update("UPDATE");
$produtos4 = DB:: delete("DELETE");

//statement para lidar com a tabela
$geral = DB::statement("ALTER TABLE | CREATE TABLE | DROP TABLE");

?>
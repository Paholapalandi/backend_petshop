<?php 
// lógica de negócio  

require "config.php"; // importar código  

$rota = $_GET["rota"] ?? "teste"; 


function listarAnimais($con){   // rota=animais  
    $stmt = $con->query("SELECT * FROM Animais"); 
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC)); 
} 


function listarRacas($con){ // rota=racas
    $stmt = $con->query("SELECT raca FROM Animais"); 
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC)); 
} 


function listarEspecies($con){ // rota=especies
    $stmt = $con->query("SELECT especie FROM Animais"); 
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC)); 
} 


function calcularIdadeMedia($con){ // rota=mediaidade
    $stmt = $con->query("SELECT AVG(idade) AS idade_media FROM Animais"); 
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC)); 
} 


function listarServicos($con) { // rota=servicos
    $stmt = $con->query("SELECT * FROM servicos"); 
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC)); 
} 


function listarCategoria($con) { // rota=categoria
    $stmt = $con->query("SELECT categoria FROM servicos"); 
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC)); 
} 


function calcularPrecos($con) { // rota=preco
    $stmt = $con->query("SELECT preco FROM servicos"); 
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC)); 
} 


function calcularDuracao($con) { // rota=duracao
    $stmt = $con->query("SELECT duracao_minutos FROM servicos"); 
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC)); 
} 

function UnirTabelas($con){

    $stmt = $con->query(" SELECT Animais.nome, Servicos.nome AS servico FROM Animais INNER JOIN Servicos ON Animais.id = Servicos.id ");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function teste(){ 
    echo json_encode(["erro" => "escolha uma rota válida!"]); 
} 


switch($rota){ 

    case('animais'): 
        listarAnimais($con); 
        break; 

    case('racas'): 
        listarRacas($con); 
        break; 

    case('especies'): 
        listarEspecies($con); 
        break; 

    case('mediaidade'): 
        calcularIdadeMedia($con); 
        break; 

    case('servicos'): 
        listarServicos($con); 
        break; 

    case('categoria'): 
        listarCategoria($con); 
        break; 

    case('preco'): 
        calcularPrecos($con); 
        break; 

    case('duracao'): 
        calcularDuracao($con); 
        break; 

    Case('juntar'):
        UnirTabelas($con);
        break;
        
    default: 
        teste(); 
} 

?>
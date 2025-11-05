<?php
header('Content-Type: application/json; charset=utf-8');


$servername = "sql113.infinityfree.com"; 
$username = "if0_40305055"; 
$password = "skeUN3SWxnq"; 
$dbname = "if0_40305055_usuarios_db"; 

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Erro de conexão: " . $conn->connect_error);
}

$sql = "SELECT id, nome, email FROM usuarios";
$result = $conn->query($sql);

$dados = array();
while ($row = $result->fetch_assoc()) {
  $dados[] = $row;
}

echo json_encode($dados);
$conn->close();
?>

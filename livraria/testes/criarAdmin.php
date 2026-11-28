<?php
require_once 'conexao/Conexao.php';

$conn = Conexao::criar();

$email = 'adm@email.com';
$senha = '123456';
$status = 'adm';

$senhaHash = password_hash($senha, PASSWORD_DEFAULT);
$stmtDel = $conn->prepare("DELETE FROM usuarios WHERE email = :email");
$stmtDel->bindValue(':email', $email);
$stmtDel->execute();
$stmt = $conn->prepare("INSERT INTO usuarios (email, senha, status) VALUES (:email, :senha, :status)");
$stmt->bindValue(':email', $email);
$stmt->bindValue(':senha', $senhaHash);
$stmt->bindValue(':status', $status);
$stmt->execute();

echo "Usuário $email criado/atualizado com sucesso com a senha '$senha'!\n";
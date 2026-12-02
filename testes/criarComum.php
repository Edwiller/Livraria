<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../conexao/Conexao.php';

$conn = Conexao::criar();

$email = 'comum@email.com';
$nome = 'Leitor Aurora';
$senha = '123456';
$status = 'comum';

$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    "INSERT INTO usuarios (nome, email, senha, status)
     VALUES (:nome, :email, :senha, :status)
     ON DUPLICATE KEY UPDATE nome = VALUES(nome), senha = VALUES(senha), status = VALUES(status)"
);
$stmt->bindValue(':nome', $nome);
$stmt->bindValue(':email', $email);
$stmt->bindValue(':senha', $senhaHash);
$stmt->bindValue(':status', $status);
$stmt->execute();

echo "Usuario comum criado com sucesso!\n";

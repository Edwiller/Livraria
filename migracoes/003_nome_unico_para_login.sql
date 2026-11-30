START TRANSACTION;

UPDATE usuarios AS atual
INNER JOIN usuarios AS anterior
    ON atual.nome = anterior.nome AND atual.id > anterior.id
SET atual.nome = CONCAT(LEFT(atual.nome, 105), ' ', atual.id);

ALTER TABLE usuarios ADD UNIQUE KEY uk_usuarios_nome (nome);

COMMIT;

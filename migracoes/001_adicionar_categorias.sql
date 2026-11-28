START TRANSACTION;

CREATE TABLE categorias (
    id INT NOT NULL AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    descricao VARCHAR(255) DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uk_categorias_nome (nome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO categorias (nome, descricao)
VALUES ('Sem categoria', 'Categoria aplicada aos livros já cadastrados');

ALTER TABLE livros ADD COLUMN id_categoria INT NULL;
UPDATE livros SET id_categoria = (SELECT id FROM categorias WHERE nome = 'Sem categoria');
ALTER TABLE livros MODIFY id_categoria INT NOT NULL;
ALTER TABLE livros ADD KEY idx_livros_categoria (id_categoria);
ALTER TABLE livros
    ADD CONSTRAINT fk_livros_categoria
    FOREIGN KEY (id_categoria) REFERENCES categorias(id);

ALTER TABLE livros MODIFY preco DECIMAL(10,2) NOT NULL;

COMMIT;

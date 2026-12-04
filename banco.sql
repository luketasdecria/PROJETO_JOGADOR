CREATE DATABASE projeto_jogador;

id int AUTO_INCREMENT not NULL;

USE projeto_jogador;

CREATE TABLE jogadores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    idade INT,
    nacionalidade VARCHAR(50),
    time VARCHAR(100),
    posicao VARCHAR(50)
);
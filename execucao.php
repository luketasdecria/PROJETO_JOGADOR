<?php

require_once __DIR__ . "/modelo/Jogador.php";
require_once __DIR__ . "/util/Conexao.php";
require_once __DIR__ . "/DAO/JogadorDAO.php";

$dao = new JogadorDAO();

do {

    echo "\n===== CADASTRO DE JOGADORES =====\n";
    echo "1 - Cadastrar jogador\n";
    echo "2 - Listar jogadores\n";
    echo "3 - Buscar jogador por ID\n";
    echo "4 - Excluir jogador\n";
    echo "0 - Sair\n";

    $opcao = readline("Escolha uma opção: ");

    switch ($opcao) {

        case 1:
             


            $jor = new Jogador();
            $jor->setNome(readline(" o nome do jogador: "));
            $jor->seTidade(readline(" a idade: "));
            $jor->setNacionalidade(readline(" a nacionalidade: "));
            $jor->setTime(readline(" o time : "));
            $jor->setPosicao(readline(" a posicao so jogador: "));

            
            $dao->inserir($jor);

            echo "Jogador cadastrado com sucesso!\n";

            break;

        case 2:

            $j = new Jogador();


                echo "\nNome: " . $j->getnome();
                echo "\nIdade: " . $j->getIdade();
                echo "\nNacionalidade: " . $j->getNacionalidade();
                echo "\nTime: " . $j->getTime();
                echo "\nPosição: " . $j->getPosicao();

            
        
        case 0:

            echo "Programa encerrado!\n";

            break;

        default:

            echo "Opção inválida!\n";
    }
} while ($opcao != 0);

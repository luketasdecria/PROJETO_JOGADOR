<?php

class Jogador {

      private $id;
      private $nome;
      private $idade;
      private $nacionalidade;
      private $time;
      private $posicao;

      /**
       * Get the value of nome
       */
      public function getNome()
      {
            return $this->nome;
      }

      /**
       * Set the value of nome
       */
      public function setNome($nome): self
      {
            $this->nome = $nome;

            return $this;
      }

      /**
       * Get the value of idade
       */
      public function getIdade()
      {
            return $this->idade;
      }

      /**
       * Set the value of idade
       */
      public function setIdade($idade): self
      {
            $this->idade = $idade;

            return $this;
      }

      /**
       * Get the value of nacionalidade
       */
      public function getNacionalidade()
      {
            return $this->nacionalidade;
      }

      /**
       * Set the value of nacionalidade
       */
      public function setNacionalidade($nacionalidade): self
      {
            $this->nacionalidade = $nacionalidade;

            return $this;
      }

      /**
       * Get the value of time
       */
      public function getTime()
      {
            return $this->time;
      }

      /**
       * Set the value of time
       */
      public function setTime($time): self
      {
            $this->time = $time;

            return $this;
      }

      /**
       * Get the value of posicao
       */
      public function getPosicao()
      {
            return $this->posicao;
      }

      /**
       * Set the value of posicao
       */
      public function setPosicao($posicao): self
      {
            $this->posicao = $posicao;

            return $this;
      }
}
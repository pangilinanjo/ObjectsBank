<?php
    class Account {
        protected int $number;
        protected string $type;
        protected float $balance;

        function __construct($number, $type, $balance){
            $this->number = $number;
            $this->type = $type;
            $this->balance = $balance;
        }

        public function getNumber(): int{
            return $this->number;
        }

        public function getType(): string{
            return $this->type;
        }

        public function getBalance(): float{
            return $this->balance;
        }
    }
?>
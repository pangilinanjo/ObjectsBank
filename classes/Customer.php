<?php
    class Customer {
        protected string $firstName;
        protected string $lastName;
        protected $accounts;

        function __construct($firstName, $lastName, $accounts){
            $this->firstName = $firstName;
            $this->lastName = $lastName;
            $this->accounts = $accounts;
        }

        public function getFullName(): string{
            return $this->firstName . " " . $this->lastName;
        }

        public function getAccounts(){
            return $this->accounts;
        }
    }
?>
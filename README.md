<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php
    class Computer{
        public $name;
        public $ram;
        protected $memory;
        private $processor;

        public function setProc($p){
            $this->processor=$p;
        }
        function __construct($m,$p){
            $this->memory=$m;
            $this->processor=$p;
        }
        
    }

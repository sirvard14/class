<?php
class Computer{
    public $name;
    public $ram;
    protected $memory;
    private $processor;

    function __construct($m, $p, $n, $r){
        $this->memory   = $m;
        $this->processor = $p;
        $this->name     = $n;
        $this->ram      = $r;
    }

    // getter-ներ protected / private property-ների համար
    function getMemory(){
        return $this->memory;
    }

    function getProcessor(){
        return $this->processor;
    }
}

class Notebook extends Computer{
    public $touchscreen;

    function __construct($m,$p,$n,$r,$t){
        parent::__construct($m,$p,$n,$r);
        $this->touchscreen = $t;
    }
}

// օբյեկտների ստեղծում
$a = new Computer(512,"i17","ASUS",7);
$b = new Computer(365,"i7","Panasonic",8);
$c = new Computer(112,"i1","Lenovo",5);
?>

<table border="1" cellpadding="5">
    <tr>
        <th>name</th>
        <th>ram</th>
        <th>memory</th>
        <th>processor</th>
    </tr>
    <tr>
        <td><?= $a->name ?></td>
        <td><?= $a->ram ?></td>
        <td><?= $a->getMemory() ?></td>
        <td><?= $a->getProcessor() ?></td>
    </tr>
    <tr>
        <td><?= $b->name ?></td>
        <td><?= $b->ram ?></td>
        <td><?= $b->getMemory() ?></td>
        <td><?= $b->getProcessor() ?></td>
    </tr>
    <tr>
        <td><?= $c->name ?></td>
        <td><?= $c->ram ?></td>
        <td><?= $c->getMemory() ?></td>
        <td><?= $c->getProcessor() ?></td>
    </tr>
</table>

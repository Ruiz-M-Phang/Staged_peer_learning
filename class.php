<?php 

class Animals{
    private $name; 
    private $type;
    private $age;
    private $weight;


    public function __construct($name, $type, $age, $weight){
        $this->name = $name;
        $this->type = $type;
        $this->age = $age;
        $this->weight = $weight;
    }
    
}


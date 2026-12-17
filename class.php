<?php 

class Animals{
    private $name; 
    private $type;
    private $age;
    private $weight;
    private $height;
    private $width;


    public function __construct($name, $type, $age, $weight, $height, $width){
        $this->name = $name;
        $this->type = $type;
        $this->age = $age;
        $this->weight = $weight;
        $this->height = $height;
        $this->width = $width;
    }
    
}


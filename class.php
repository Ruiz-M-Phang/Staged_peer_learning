<?php 

class Animals{
    private $name; 
    private $type;
    private $age;
    private $weight;
    private $sound;
    private $color;
    private $height;
    private $width;


    public function __construct($name, $type, $age, $weight, $height, $width, $sound, $color){
        $this->name = $name;
        $this->type = $type;
        $this->age = $age;
        $this->weight = $weight;
        $this->sound = $sound;
        $this->color = $color;
        $this->height = $height;
        $this->width = $width;
    }
    
}


<?php

include_once "class.php";

/* Qua afspraak houd ik me aan camalCase */

# Ruiz doet dit wel

class HouseholdAnimals extends Animals
{
    public function __contruct(string $name, string $type, int $age, float $weight, string $sound, string $color)
    {
        $this->name = $name;
        $this->type = $type;
        $this->age = $age;
        $this->weight = $weight;
        $this->sound = $sound;
        $this->color = $color;
    }
}

/*
$cat = new Animal();
$dog = new Animal();
$owl = new Animal();
*/
<?php

include_once "class.php";

/* Qua afspraak houd ik me aan camalCase */

# Ruiz doet dit wel

class HouseholdAnimals extends Animals
{
    public function __contruct(string $name, string $type, int $age, float $weight)
    {
        $this->name = $name;
        $this->type = $type;
        $this->age = $age;
        $this->weight = $weight;
    }
}

/*
$cat = new Animal();
$dog = new Animal();
$owl = new Animal();
*/
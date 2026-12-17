<?php


/* Qua afspraak houd ik me aan camalCase */

# Ruiz doet dit wel

class HouseholdAnimals extends Animals
{
    public float $weight;

    public function __contruct(string $name, string $type, int $age, float $weight, string $sound, string $color)
    {
        $this->name = $name;
        $this->type = $type;
        $this->age = $age;
        $this->weight = $weight;
        $this->sound = $sound;
        $this->color = $color;
        $this->$region = $region;
        $this->$ = $;
    }
}

/*
$cat = new Animal();
$dog = new Animal();
$owl = new Animal();
*/
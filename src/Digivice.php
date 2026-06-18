<?php
require_once 'Digimon.php';
require_once 'Attributetype.php';

class Digivice 
{
    public function __construct(
        private array $digimonCollection = []
    ){}

    public function addDigimon(Digimon $digimon) 
    {
        $this->digimonCollection[] = $digimon;
    }

    public function getDigimonWithMostEvolutions(): Digimon 
    {
        //TODO: ADD VALIDDATION TO MAKE SURE THERES AT LEAST 1 DIGIMON
        $highestNumberOfEvolutions = count($this->digimonCollection[0]->getDigievolution());
        $digimonWithMostEvolutions = $this->digimonCollection[0];

        foreach ($this->digimonCollection as $digimon) 
        {
            if (count($digimon->getDigievolution()) > $highestNumberOfEvolutions) 
            {
                $highestNumberOfEvolutions = count($digimon->getDigievolution());
                $digimonWithMostEvolutions = $digimon;
            }
        }
        return $digimonWithMostEvolutions;
    }

    public function getDigimonsOfSameAttribute(Attributetype $attribute): array
    {
        $digimonsFromAttribute = [];

        foreach ($this->digimonCollection as $digimon) 
        {
            if ($digimon->getAttribute() === $attribute) 
            {
                $digimonsFromAttribute[] = $digimon;
            }
        }
        return $digimonsFromAttribute;
    }
}

?>
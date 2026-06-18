<?php
require_once 'Attributetype.php';

class Digimon 
{
    public function __construct(
        private string $name,
        private array $digievolution,
        private string $type,
        private Attributetype $attribute
    )
    {}
    
    public function getDigievolution(): array 
    {
        return $this->digievolution;
    }

    public function getName(): string 
    {
        return $this->name;
    }

    public function getType(): string 
    {
        return $this->type;
    }

    public function getAttribute(): Attributetype 
    {
        return $this->attribute;
    }
}

?>
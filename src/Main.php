<?php
require_once "Digimon.php";
require_once "Attributetype.php";
require_once "Digivice.php";

$digimon1 = new Digimon("Palmon",
["Togemon", "Lilymon", "Rosemon"],
"Vaccine",
Attributetype::PLANT
);

$digimon2 = new Digimon("Agumon",
["Greymon", "Metalgreymon", "Wargreymon", "Omnimon"],
"Vaccine",
Attributetype::DINOSAUR);

$digimons = [$digimon1, $digimon2];
$digivice = new Digivice();

foreach ($digimons as $digimon) 
{
    $digivice->addDigimon($digimon);
}

print_r($digivice->getDigimonsOfSameAttribute(Attributetype::DINOSAUR));

echo $digivice->getDigimonWithMostEvolutions()->getName();

?>
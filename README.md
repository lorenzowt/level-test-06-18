# Digimon Collection Level Test

A simple PHP object-oriented programming exercise demonstrating class design, enums, and collection management.

## Overview

This is a quick level test project that manages a collection of Digimon (digital monsters) using a Digivice device. The project showcases basic OOP concepts through Digimon evolution tracking and attribute filtering.

## Project Structure

```
src/
├── Attributetype.php    # Enum defining Digimon attributes (PLANT, DINOSAUR, FOX)
├── Digimon.php          # Digimon class with name, evolution chain, type, and attribute
├── Digivice.php         # Collection manager for Digimon with filtering methods
└── Main.php             # Example usage demonstrating the API
```

## Classes

### `Attributetype` (Enum)
Defines three possible Digimon attributes:
- `PLANT`
- `DINOSAUR`
- `FOX`

### `Digimon`
Represents a digital monster with:
- **name**: Digimon name
- **digievolution**: Array of evolution forms
- **type**: Classification type (e.g., Vaccine)
- **attribute**: AttributeType enum value

### `Digivice`
A collection manager for Digimon with methods:
- `addDigimon(Digimon)` - Add a Digimon to the collection
- `getDigimonWithMostEvolutions()` - Get the Digimon with the longest evolution line
- `getDigimonsOfSameAttribute(Attributetype)` - Filter Digimon by attribute

## Running the Test
```
php Main.php
```
to see example output.

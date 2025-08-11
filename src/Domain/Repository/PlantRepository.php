<?php

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Model\Garden\Plant;

interface PlantRepository
{
    // Funciones para la tabla 'plantas'
    public function findAll(?array $filters = null): array;

    public function findPlantOfId(int $id): Plant;

    public function deletePlant(int $id): bool;

    public function createPlant(array $data): Plant;

    public function updatePlant(int $id, array $data): bool;
}

<?php

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Model\Garden\Irrigation;

interface IrrigationRepository
{
    // Funciones para la tabla 'plantas'
    public function findAll(?array $filters = null): array;

    public function findIrrigationOfId(int $id): Irrigation;

    public function deleteIrrigation(int $id): bool;

    public function createIrrigation(array $data): Irrigation;

    public function updateIrrigation(int $id, array $data): bool;
}

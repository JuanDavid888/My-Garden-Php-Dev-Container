<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Plant;

use App\Domain\DomainException\Plant\PlantAlreadyExistsException;
use App\Domain\DomainException\Plant\PlantNotFoundException;
use App\Domain\Model\Garden\Irrigation;
use App\Domain\Repository\IrrigationRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ElloquentIrrigationRepository implements IrrigationRepository
{
    /**
     * {@inheritdoc}
     */
    public function findAll(?array $filters = null): array
    {
        $query = Irrigation::query();

        if ($filters) {
            $query->where($filters);
        }

        return $query->get()->toArray();
    }

    /**
     * {@inheritdoc}
     */
    public function findIrrigationOfId(int $id): Irrigation
    {
        try {
            return Irrigation::findOrFail($id);
        } catch (ModelNotFoundException $e) {
            throw new PlantNotFoundException();
        }
    }

    /**
     * {@inheritdoc}
     */
    public function deleteIrrigation(int $id): bool
    {
        $irrigation = $this->findIrrigationOfId($id);
        return $irrigation->delete();
    }


    /**
     * {@inheritdoc}
     */
    public function createIrrigation(array $data): Irrigation
    {
        $irrigation = Irrigation::create($data);
        if (!$irrigation) {
            throw new PlantAlreadyExistsException();
        }
        return $irrigation;
    }


    /**
     * {@inheritdoc}
     */
    public function updateIrrigation(int $id, array $data): bool
    {
        $irrigation = $this->findIrrigationOfId($id);
        return $irrigation->update($data);
    }
}

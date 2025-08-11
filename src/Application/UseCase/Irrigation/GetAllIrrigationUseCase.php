<?php

namespace App\Application\UseCase\Irrigation;

use App\Application\Dtos\Contracts\ArraySerializableDto;
use App\Application\UseCase\Contracts\ActionUseCase;
use App\Domain\Model\Garden\Irrigation;
use App\Domain\Repository\IrrigationRepository;

class GetAllIrrigationUseCase implements ActionUseCase
{
    public function __construct(private readonly IrrigationRepository $repository) {}

    /**
     * @param ?ArraySerializableDto $dto
     * @return mixed
     */
    public function __invoke(?ArraySerializableDto $dto = null)
    {
        return $this->repository->findAll($dto->toArray());
    }
}

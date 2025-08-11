<?php

namespace App\Application\UseCase\Irrigation;

use App\Application\Dtos\Contracts\ArraySerializableDto;
use App\Application\UseCase\Contracts\ActionUseCase;
use App\Domain\Repository\IrrigationRepository;

class UpdateIrrigationUseCase implements ActionUseCase
{
    public function __construct(private readonly IrrigationRepository $repository) {}

    /**
     * @param ?ArraySerializableDto $dto
     * @return mixed
     */
    public function __invoke(?ArraySerializableDto $dto = null)
    {
        return $this->repository->updateIrrigation($dto->toArray()['id'], $dto->toArray());
    }
}

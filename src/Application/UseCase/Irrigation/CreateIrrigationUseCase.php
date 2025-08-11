<?php

namespace App\Application\UseCase\Irrigation;

use App\Application\Dtos\Contracts\ArraySerializableDto;
use App\Application\UseCase\Contracts\ActionUseCase;
use App\Domain\Repository\IrrigationRepository;

class CreateIrrigationUseCase implements ActionUseCase
{
    public function __construct(private readonly IrrigationRepository $repository) {}

    /**
     * @param ?ArraySerializableDto $dto
     * @return mixed
     */
    public function __invoke(?ArraySerializableDto $dto = null)
    {
        return $this->repository->createIrrigation($dto->toArray());
    }
}

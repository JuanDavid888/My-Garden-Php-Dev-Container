<?php

namespace App\Application\UseCase\Irrigation;

use App\Application\Dtos\Contracts\ArraySerializableDto;
use App\Application\UseCase\Contracts\ActionUseCase;
use App\Domain\Repository\IrrigationRepository;

class FindIrrigationUseCase implements ActionUseCase
{
    public function __construct(private readonly IrrigationRepository $repository) {}

    /**
     * @param ?ArraySerializableDto $dto
     * @return mixed
     */
    public function __invoke(?ArraySerializableDto $dto = null)
    {
        return $this->repository->findIrrigationOfId($dto->toArray()['id']);
    }
}

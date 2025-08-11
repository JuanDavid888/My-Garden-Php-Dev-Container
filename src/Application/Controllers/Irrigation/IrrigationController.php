<?php

declare(strict_types=1);

namespace App\Application\Controllers\Irrigation;

use App\Application\Dtos\Irrigation\FilterIrrigationDto;
use App\Application\Dtos\Irrigation\FindIrrigationDto;
use App\Application\Dtos\Irrigation\PatchIrrigationDto;
use App\Application\Dtos\Irrigation\IrrigationDto;
use App\Application\Http\Traits\ApiResponseTrait;
use App\Application\UseCase\Irrigation\CreateIrrigationUseCase;
use App\Application\UseCase\Irrigation\DeleteIrrigationUseCase;
use App\Application\UseCase\Irrigation\FindIrrigationUseCase;
use App\Application\UseCase\Irrigation\GetAllIrrigationUseCase;
use App\Application\UseCase\Irrigation\UpdateIrrigationUseCase;
use App\Domain\Repository\IrrigationRepository;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class IrrigationController
{
    use ApiResponseTrait;

    public function __construct(private readonly IrrigationRepository $irrigationRepository) {}

    /**
     * @return mixed
     */
    public function index(Request $request, Response $response)
    {
        $dto = new FilterIrrigationDto($request->getQueryParams());
        $useCase = new GetAllIrrigationUseCase($this->irrigationRepository);
        return $this->successResponse($response, $useCase($dto));
    }

    /**
     * @param Request $request
     * @param Response $response
     * @return mixed
     */
    public function findById(Request $request, Response $response, array $args)
    {
        $dto = new FindIrrigationDto($args);
        $useCase = new FindIrrigationUseCase($this->irrigationRepository);
        return $this->successResponse($response, $useCase($dto));
    }

    /**
     * @param Request $request
     * @param Response $response
     * @return mixed
     */
    public function create(Request $request, Response $response)
    {
        $dto = new IrrigationDto($request->getParsedBody());
        $useCase = new CreateIrrigationUseCase($this->irrigationRepository);
        return $this->successResponse($response, $useCase($dto));
    }

    /**
     * @param Request $request
     * @param Response $response
     * @return mixed
     */
    public function update(Request $request, Response $response, array $args)
    {
        $dto = new PatchIrrigationDto(array_merge($request->getParsedBody(), $args));
        $useCase = new UpdateIrrigationUseCase($this->irrigationRepository);
        return $this->successResponse($response, $useCase($dto));
    }

    /**
     * @param Request $request
     * @param Response $response
     * @return mixed
     */
    public function delete(Request $request, Response $response, array $args)
    {
        $dto = new FindIrrigationDto($args);
        $useCase = new DeleteIrrigationUseCase($this->irrigationRepository);
        return $this->successResponse($response, $useCase($dto));
    }
}

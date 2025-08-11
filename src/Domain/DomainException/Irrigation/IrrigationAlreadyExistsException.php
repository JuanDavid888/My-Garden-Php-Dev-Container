<?php

declare(strict_types=1);

namespace App\Domain\DomainException\Irrigation;

use App\Domain\DomainException\DomainRecordConflictException;

class IrrigationAlreadyExistsException extends DomainRecordConflictException
{
    public $message = 'El nombre del riego ya se encuentra registrado.';
}

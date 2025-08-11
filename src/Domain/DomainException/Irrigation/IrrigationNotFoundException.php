<?php

declare(strict_types=1);

namespace App\Domain\DomainException\Irrigation;

use App\Domain\DomainException\DomainRecordNotFoundException;

class IrrigationNotFoundException extends DomainRecordNotFoundException
{
    public $message = 'El riego que esta buscando no existe.';
}

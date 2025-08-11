<?php

declare(strict_types=1);

namespace App\Application\Dtos\Irrigation;

use App\Application\Dtos\Contracts\ArraySerializableDto;
use Respect\Validation\Exceptions\NestedValidationException;
use Respect\Validation\Validator as v;

class IrrigationDto implements ArraySerializableDto
{

    /**
     * @param array $args
     */
    public function __construct(private readonly array $args)
    {
        $this->validate();
    }

    /**
     * @throws InvalidArgumentException
     */
    private function validate()
    {
        try {
            v::stringType()->length(min: 2, max: 50)->setName('categoria')->assert($this->args['categoria']);
            v::stringType()->length(min: 2, max: 50)->setName('frecuencia_riego')->assert($this->args['frecuencia_riego']);
        } catch (NestedValidationException $e) {
            throw new \InvalidArgumentException($e->getFullMessage());
        }
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'categoria' => htmlspecialchars($this->args['categoria']),
            'frecuencia_riego' => htmlspecialchars($this->args['frecuencia_riego'])
        ];
    }
}

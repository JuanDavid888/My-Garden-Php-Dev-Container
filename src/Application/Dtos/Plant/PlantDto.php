<?php

declare(strict_types=1);

namespace App\Application\Dtos\Plant;

use App\Application\Dtos\Contracts\ArraySerializableDto;
use Respect\Validation\Exceptions\NestedValidationException;
use Respect\Validation\Validator as v;

class PlantDto implements ArraySerializableDto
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
            v::stringType()->length(min: 2, max: 50)->setName('nombre')->assert($this->args['nombre']);
            v::stringType()->length(min: 2, max: 50)->setName('familia')->assert($this->args['familia']);
            v::stringType()->length(min: 2, max: 50)->setName('categoria')->assert($this->args['categoria']);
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
            'name' => htmlspecialchars($this->args['name']),
            'email' => htmlspecialchars($this->args['email']),
            'password' => password_hash($this->args['password'], PASSWORD_DEFAULT)
        ];
    }
}

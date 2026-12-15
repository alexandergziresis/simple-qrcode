<?php

namespace SimpleSoftwareIO\QrCode\DataTypes;

class PhoneNumber implements DataTypeInterface
{
    /**
     * The prefix of the QrCode.
     *
     * @var string
     */
    protected $prefix = 'tel:';

    /**
     * The phone number.
     *
     * @var string|int|float|null
     */
    protected $phoneNumber;

    /**
     * Generates the DataType Object and sets all of its properties.
     *
     * @param array<int, mixed> $arguments
     */
    public function create(array $arguments): void
    {
        $this->phoneNumber = $arguments[0];
    }

    /**
     * Returns the correct QrCode format.
     *
     * @return string
     */
    public function __toString(): string
    {
        return $this->prefix.$this->phoneNumber;
    }
}

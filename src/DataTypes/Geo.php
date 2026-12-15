<?php

namespace SimpleSoftwareIO\QrCode\DataTypes;

class Geo implements DataTypeInterface
{
    /**
     * The prefix of the QrCode.
     *
     * @var string
     */
    protected $prefix = 'geo:';

    /**
     * The separator between the variables.
     *
     * @var string
     */
    protected $separator = ',';

    /**
     * The latitude.
     *
     * @var string|int|float|null
     */
    protected $latitude;

    /**
     * The longitude.
     *
     * @var string|int|float|null
     */
    protected $longitude;

    /**
     * Generates the DataType Object and sets all of its properties.
     *
     * @param array<int, mixed> $arguments
     */
    public function create(array $arguments): void
    {
        $this->latitude = $arguments[0];
        $this->longitude = $arguments[1];
    }

    /**
     * Returns the correct QrCode format.
     *
     * @return string
     */
    public function __toString(): string
    {
        return $this->prefix.$this->latitude.$this->separator.$this->longitude;
    }
}

<?php

namespace SimpleSoftwareIO\QrCode\DataTypes;

interface DataTypeInterface
{
    /**
     * Generates the DataType Object and sets all of its properties.
     *
     * @param array<int, mixed> $arguments
     * @return void
     */
    public function create(array $arguments);

    /**
     * Returns the correct QrCode format.
     *
     * @return string
     */
    public function __toString(): string;
}

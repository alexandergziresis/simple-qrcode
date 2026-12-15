<?php

namespace SimpleSoftwareIO\QrCode;

use GdImage;
use InvalidArgumentException;

class Image
{
    /**
     * Holds the GD image.
     */
    protected GdImage $image;

    /**
     * Creates a new Image object.
     *
     * @param  string  $image  The binary contents of a PNG, JPEG, GIF or WebP image.
     *
     * @throws InvalidArgumentException When the string is not a valid image.
     */
    public function __construct(string $image)
    {
        $gdImage = @imagecreatefromstring($image);

        if ($gdImage === false) {
            throw new InvalidArgumentException('Unable to create an image from the given data. Make sure it is a valid PNG, JPEG, GIF or WebP image.');
        }

        $this->image = $gdImage;
    }

    /**
     * Returns the width of the image.
     */
    public function getWidth(): int
    {
        return imagesx($this->image);
    }

    /**
     * Returns the height of the image.
     */
    public function getHeight(): int
    {
        return imagesy($this->image);
    }

    /**
     * Returns the GD image.
     */
    public function getImageResource(): GdImage
    {
        return $this->image;
    }

    /**
     * Sets the GD image.
     */
    public function setImageResource(GdImage $image): void
    {
        $this->image = $image;
    }
}

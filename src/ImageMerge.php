<?php

namespace SimpleSoftwareIO\QrCode;

use InvalidArgumentException;

class ImageMerge
{
    /**
     * The width of the merge image after it is merged.
     */
    protected int $postMergeImageWidth;

    /**
     * The height of the merge image after it is merged.
     */
    protected int $postMergeImageHeight;

    /**
     * The horizontal position of the merge image on top of the source image.
     */
    protected int $centerX;

    /**
     * The vertical position of the merge image on top of the source image.
     */
    protected int $centerY;

    /**
     * Creates a new ImageMerge object.
     *
     * @param  Image  $sourceImage  The image that will be merged over (the QrCode).
     * @param  Image  $mergeImage  The image placed in the center of $sourceImage.
     */
    public function __construct(
        protected readonly Image $sourceImage,
        protected readonly Image $mergeImage,
    ) {}

    /**
     * Returns a QrCode that has been merged with another image.
     * This is usually used to imprint a logo into a QrCode.
     *
     * @param  float  $percentage  The width of the merged image relative to the QrCode, greater than 0 and up to 1.
     * @return string The PNG binary.
     *
     * @throws InvalidArgumentException
     */
    public function merge(float $percentage): string
    {
        $this->setProperties($percentage);

        $sourceWidth = $this->sourceImage->getWidth();
        $sourceHeight = $this->sourceImage->getHeight();

        $img = imagecreatetruecolor($sourceWidth, $sourceHeight);
        imagealphablending($img, true);
        $transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);
        imagefill($img, 0, 0, $transparent);

        imagecopy($img, $this->sourceImage->getImageResource(), 0, 0, 0, 0, $sourceWidth, $sourceHeight);

        imagecopyresampled(
            $img,
            $this->mergeImage->getImageResource(),
            $this->centerX,
            $this->centerY,
            0,
            0,
            $this->postMergeImageWidth,
            $this->postMergeImageHeight,
            $this->mergeImage->getWidth(),
            $this->mergeImage->getHeight()
        );

        $this->sourceImage->setImageResource($img);

        return $this->createImage();
    }

    /**
     * Creates a PNG image.
     */
    protected function createImage(): string
    {
        $image = $this->sourceImage->getImageResource();

        // Without this GD drops the alpha channel and transparent backgrounds become opaque.
        imagesavealpha($image, true);

        ob_start();
        imagepng($image);

        return ob_get_clean();
    }

    /**
     * Validates the percentage and calculates the size and position of the merge image.
     *
     * @throws InvalidArgumentException
     */
    protected function setProperties(float $percentage): void
    {
        if ($percentage <= 0 || $percentage > 1) {
            throw new InvalidArgumentException("\$percentage must be greater than 0 and less than or equal to 1. {$percentage} is not valid.");
        }

        $this->calculateOverlap($percentage);
        $this->calculateCenter();
    }

    /**
     * Calculates the position that centers the merge image on the source image.
     */
    protected function calculateCenter(): void
    {
        $this->centerX = intval(($this->sourceImage->getWidth() / 2) - ($this->postMergeImageWidth / 2));
        $this->centerY = intval(($this->sourceImage->getHeight() / 2) - ($this->postMergeImageHeight / 2));
    }

    /**
     * Calculates the size of the merge image, keeping its aspect ratio.
     */
    protected function calculateOverlap(float $percentage): void
    {
        $mergeRatio = round($this->mergeImage->getWidth() / $this->mergeImage->getHeight(), 2);
        $this->postMergeImageWidth = intval($this->sourceImage->getWidth() * $percentage);
        $this->postMergeImageHeight = intval($this->postMergeImageWidth / $mergeRatio);
    }
}

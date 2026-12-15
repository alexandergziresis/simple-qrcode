<?php

namespace SimpleSoftwareIO\QrCode\DataTypes;

use BaconQrCode\Exception\InvalidArgumentException;

class Email implements DataTypeInterface
{
    /**
     * The prefix of the QrCode.
     *
     * @var string
     */
    protected $prefix = 'mailto:';

    /**
     * The email address.
     *
     * @var string|null
     */
    protected $email;

    /**
     * The subject of the email.
     *
     * @var string|null
     */
    protected $subject;

    /**
     * The body of an email.
     *
     * @var string|null
     */
    protected $body;

    /**
     * Generates the DataType Object and sets all of its properties.
     *
     * @param array<int, mixed> $arguments
     */
    public function create(array $arguments): void
    {
        $this->setProperties($arguments);
    }

    /**
     * Returns the correct QrCode format.
     *
     * @return string
     */
    public function __toString(): string
    {
        return $this->buildEmailString();
    }

    /*
     * Builds the email string.
     *
     * @return string
     */
    protected function buildEmailString(): string
    {
        $email = $this->prefix.$this->email;

        if (isset($this->subject) || isset($this->body)) {
            $data = [
                'subject' => $this->subject,
                'body'    => $this->body,
            ];
            // RFC 3986 encodes spaces as %20; "+" is shown literally by many mail clients.
            $email .= '?'.http_build_query($data, '', '&', PHP_QUERY_RFC3986);
        }

        return $email;
    }

    /**
     * Sets the objects properties.
     *
     * @param array<int, mixed> $arguments
     */
    protected function setProperties(array $arguments): void
    {
        if (isset($arguments[0])) {
            $this->setEmail($arguments[0]);
        }
        if (isset($arguments[1])) {
            $this->subject = $arguments[1];
        }
        if (isset($arguments[2])) {
            $this->body = $arguments[2];
        }
    }

    /**
     * Sets the email property.
     *
     * @param $email
     */
    protected function setEmail(string $email): void
    {
        if ($this->isValidEmail($email)) {
            $this->email = $email;
        }
    }

    /**
     * Ensures an email is valid.
     *
     * @param string $email
     *
     * @return bool
     */
    protected function isValidEmail($email)
    {
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Invalid email provided');
        }

        return true;
    }
}

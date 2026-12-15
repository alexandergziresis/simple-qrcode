<?php

namespace SimpleSoftwareIO\QrCode\DataTypes;

class WiFi implements DataTypeInterface
{
    /**
     * The prefix of the QrCode.
     *
     * @var string
     */
    protected $prefix = 'WIFI:';

    /**
     * The separator between the variables.
     *
     * @var string
     */
    protected $separator = ';';

    /**
     * The encryption of the network.  WEP or WPA.
     *
     * @var string|null
     */
    protected $encryption;

    /**
     * The SSID of the WiFi network.
     *
     * @var string|null
     */
    protected $ssid;

    /**
     * The password of the network.
     *
     * @var string|null
     */
    protected $password;

    /**
     * Whether the network is a hidden SSID or not.
     *
     * @var bool|string|null
     */
    protected $hidden;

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
        return $this->buildWifiString();
    }

    /**
     * Builds the WiFi string.
     *
     * @return string
     */
    protected function buildWifiString(): string
    {
        $wifi = $this->prefix;

        if (isset($this->encryption)) {
            $wifi .= 'T:'.$this->encryption.$this->separator;
        }
        if (isset($this->ssid)) {
            $wifi .= 'S:'.$this->escape($this->ssid).$this->separator;
        }
        if (isset($this->password)) {
            $wifi .= 'P:'.$this->escape($this->password).$this->separator;
        }
        if (isset($this->hidden)) {
            $wifi .= 'H:'.$this->formatHidden($this->hidden).$this->separator;
        }

        return $wifi;
    }

    /**
     * Escapes the special characters of the WIFI: format (\ ; , : ").
     *
     * @param string $value
     * @return string
     */
    protected function escape($value)
    {
        return addcslashes((string) $value, '\\;,:"');
    }

    /**
     * Normalizes the hidden flag so booleans become "true" / "false".
     *
     * @param mixed $hidden
     * @return string
     */
    protected function formatHidden($hidden)
    {
        if (is_bool($hidden)) {
            return $hidden ? 'true' : 'false';
        }

        return (string) $hidden;
    }

    /**
     * Sets the WiFi properties.
     *
     * @param array<int, mixed> $arguments
     */
    protected function setProperties(array $arguments): void
    {
        $arguments = $arguments[0];
        if (isset($arguments['encryption'])) {
            $this->encryption = $arguments['encryption'];
        }
        if (isset($arguments['ssid'])) {
            $this->ssid = $arguments['ssid'];
        }
        if (isset($arguments['password'])) {
            $this->password = $arguments['password'];
        }
        if (isset($arguments['hidden'])) {
            $this->hidden = $arguments['hidden'];
        }
    }
}

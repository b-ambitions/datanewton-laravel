<?php
/**
 * Laravel package for Datanewton API integration
 *
 * @package   b-ambitions/datanewton-laravel
 * @author    Mikhail Solovian <mikhail.s1990@gmail.com>
 * @copyright 2026 Mikhail Solovian
 * @license   MIT
 */

namespace BAmbitions\Datanewton\Exceptions;

use Exception;

class DatanewtonException extends Exception
{
    protected array $source = [];

    public function __construct(string $message = "", int $code = 0, ?\Throwable $previous = null, array $source = [])
    {
        parent::__construct($message, $code, $previous);
        $this->source = $source;
    }

    public function getSource(): array
    {
        return $this->source;
    }
}
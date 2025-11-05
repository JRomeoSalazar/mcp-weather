<?php

declare(strict_types=1);

namespace Jorge\McpWeather\ZodPhp;

class StringSchema extends Schema
{
    protected function parse_value($value)
    {
        if (!is_string($value)) {
            throw new \Exception('Expected string, received ' . gettype($value));
        }

        return $value;
    }
}

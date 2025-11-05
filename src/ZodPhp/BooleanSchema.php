<?php

declare(strict_types=1);

namespace Jorge\McpWeather\ZodPhp;

class BooleanSchema extends Schema
{
    protected function parse_value($value)
    {
        if (!in_array($value, [true, false], true)) {
            throw new \Exception('Not a boolean value');
        }
        
        return $value;
    }
}

<?php

declare(strict_types=1);

namespace Jorge\McpWeather\ZodPhp;

class Zod
{
    public static function boolean(): BooleanSchema
    {
        return new BooleanSchema();
    }

    public static function number(): NumberSchema
    {
        return new NumberSchema();
    }

    public static function string(): StringSchema
    {
        return new StringSchema();
    }
}

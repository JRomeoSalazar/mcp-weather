<?php

/** alt: https://github.com/StyleShit/zod-php */

declare(strict_types=1);

namespace Jorge\McpWeather\ZodPhp;

abstract class Schema
{
    public function parse($value)
    {
        return $this->parse_value($value);
    }

    public function safe_parse($value)
    {
        try {
            $result = $this->parse($value);
            return array(
                'success' => true,
                'data'    => $result,
            );
        } catch (\Exception $e) {
            return array(
                'success' => false,
                'error'   => $e->getMessage(),
            );
        }
    }

    abstract protected function parse_value($value);
}

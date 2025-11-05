<?php

declare(strict_types=1);

namespace Jorge\McpWeather\ZodPhp;

class NumberSchema extends Schema
{
    private ?float $min = null;
    private ?float $max = null;

    protected function parse_value($value)
    {
        // Verify that value is numeric and not a string
        if (!is_int($value) && !is_float($value)) {
            throw new \Exception('Expected number, received ' . gettype($value));
        }

        // Check minimum value if set
        if ($this->min !== null && $value < $this->min) {
            throw new \Exception('Number must be greater than or equal to ' . $this->min);
        }

        // Check maximum value if set
        if ($this->max !== null && $value > $this->max) {
            throw new \Exception('Number must be less than or equal to ' . $this->max);
        }

        return $value;
    }

    public function min(float $value): self
    {
        $this->min = $value;
        return $this;
    }

    public function max(float $value): self
    {
        $this->max = $value;
        return $this;
    }
}

<?php

require_once __DIR__ . '/vendor/autoload.php';

use Jorge\McpWeather\ZodPhp\Zod as Z;

// Test NumberSchema
$numberSchema = Z::number();
echo "Basic number validation:\n";
var_dump([
    $numberSchema->safe_parse(42),        // Valid: integer
    $numberSchema->safe_parse(3.14),      // Valid: float
    $numberSchema->safe_parse('123'),     // Invalid: string
    $numberSchema->safe_parse(true),      // Invalid: boolean
]);

echo "\nWith min/max constraints:\n";
$rangeSchema = Z::number()->min(0)->max(100);
var_dump([
    $rangeSchema->safe_parse(50),         // Valid: within range
    $rangeSchema->safe_parse(0),          // Valid: at minimum
    $rangeSchema->safe_parse(100),        // Valid: at maximum
    $rangeSchema->safe_parse(-1),         // Invalid: below minimum
    $rangeSchema->safe_parse(101),        // Invalid: above maximum
]);

// Test StringSchema
echo "\nString validation:\n";
$stringSchema = Z::string();
var_dump([
    $stringSchema->safe_parse('hello'),   // Valid: string
    $stringSchema->safe_parse(''),        // Valid: empty string
    $stringSchema->safe_parse(123),       // Invalid: number
    $stringSchema->safe_parse(true),      // Invalid: boolean
]);

# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

This is a PHP-based MCP (Model Context Protocol) server that provides weather information through the Open-Meteo API. It demonstrates integration between the MCP SDK and external weather services.

## Running the MCP Server

The main entry point is `weather.php`:

```bash
php weather.php
```

The server uses stdio transport for MCP communication and is configured in `.vscode/mcp.json` for VS Code integration.

## Installing Dependencies

```bash
composer install
```

Dependencies include:
- `mcp/sdk` (dev-main) - Core MCP server functionality
- `guzzlehttp/guzzle` - HTTP client for API requests

## Architecture

### MCP Server Configuration (`weather.php`)

The server is built using the MCP SDK's builder pattern:
- Uses `StdioTransport` for communication
- Auto-discovers tools in the `src/` directory using the `setDiscovery()` method
- Tools are registered via PHP attributes (`#[McpTool]`)

### Tool Discovery Pattern

Tools are automatically discovered by the MCP SDK. To create a new tool:

1. Create a class with public methods
2. Annotate methods with `#[McpTool(name: 'tool-name', description: 'description')]`
3. Place the class in `src/Mcp/` or any subdirectory scanned by discovery

Example from `src/Mcp/Weather/WeatherElements.php`:

```php
#[McpTool(name: 'fetch-weather', description: 'Tool to fetch the weather of a city')]
public function fetchWeather(string $city): string
```

### Weather Data Flow

1. **City name** → Geocoding API → **Latitude/Longitude**
2. **Coordinates** → Open-Meteo Forecast API → **Weather data (JSON)**

The `WeatherElements` class handles:
- `getGeocoding()`: Converts city name to coordinates via Open-Meteo Geocoding API
- `getWeather()`: Fetches weather forecast using coordinates
- Returns raw JSON from the API containing current conditions and hourly forecasts

### ZodPhp Validation Library

Custom validation library inspired by Zod (TypeScript). Located in `src/ZodPhp/`:
- `Zod.php` - Factory class for creating schemas
- `Schema.php` - Base abstract class
- `NumberSchema.php`, `StringSchema.php`, `BooleanSchema.php` - Type validators

Usage pattern: `Z::number()->min(0)->max(100)->safe_parse($value)`

Test file available: `test-zod.php`

## Project Structure

```
src/
├── Mcp/Weather/     # MCP tools (weather functionality)
└── ZodPhp/          # Validation library
```

PSR-4 autoloading: `Jorge\McpWeather\` → `src/`

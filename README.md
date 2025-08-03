# findSingle 

The simple function `findSingle(array $input): array` returns all numbers (`int` or `float`) that appear exactly **once** in the given array, preserving the original order.  
The project includes a version ready to run in **CLI** and to be tested with **PHPUnit**.

---

## Features

- Supports both integers and floating‑point numbers (`int|float`)
- Returns only elements that occur **exactly once**
- Preserves the input order
- Compatible with PHP 8.4
- Includes PHPUnit unit tests

---

## Installation

Install dependencies

```bash
composer install
```

---

## Quick start in CLI

You can run src/solution.php directly:

```bash
php src/solution.php 1 2 3 4 1 2 3
php src/solution.php 11 21 33.4 18 21 33.4
```

---

## Unit tests

```bash
vendor/bin/phpunit
```

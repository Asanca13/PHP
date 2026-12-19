# php-secret-gen

A small PHP command-line tool that generates random passwords and passphrases.
It uses PHP's cryptographically secure `random_int()`, has no dependencies, and
includes a tiny test runner.

## Requirements

- PHP 8.1 or newer

## Usage

```bash
# One 16-character password
php bin/secret-gen

# Five 24-character passwords
php bin/secret-gen --length=24 --count=5

# Letters and digits only
php bin/secret-gen --no-symbols

# A passphrase like "marble-falcon-tundra-willow"
php bin/secret-gen --passphrase --words=4

# All options
php bin/secret-gen --help
```

## Run the tests

```bash
php tests/run.php
```

or, with Composer installed:

```bash
composer test
```

## Project layout

```
bin/secret-gen     command-line entry point
src/Generator.php  password and passphrase logic
tests/run.php      dependency-free test runner
composer.json      package metadata
```

## Notes

- Every enabled character class (lowercase, uppercase, digits, symbols) is
  guaranteed to appear at least once in a generated password.
- The built-in word list is small (40 words) to keep the project readable, so
  passphrases are for demonstration. Swap in a larger list such as the EFF
  long wordlist for real use.

## License

MIT

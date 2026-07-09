# Contributing

Thanks for your interest in Filament Content.

## Before you start

- Search [existing issues](https://github.com/xentixar/filament-content/issues) to avoid duplicates.
- For bugs, include PHP, Laravel, and Filament versions plus steps to reproduce.
- For features, explain the use case - smaller, focused PRs are easier to review.

## Development setup

```bash
git clone git@github.com:xentixar/filament-content.git
cd filament-content
composer install
composer test
composer analyse
composer format:check
```

## Pull requests

1. Branch from `main`.
2. Add or update tests when behavior changes.
3. Run `composer test`, `composer analyse`, and `composer format` before opening the PR.
4. Keep changes focused - one concern per PR when possible.

## Security

Do not open public issues for security vulnerabilities. See [SECURITY.md](SECURITY.md).

## License

By contributing, you agree that your contributions will be licensed under the [MIT License](LICENSE).

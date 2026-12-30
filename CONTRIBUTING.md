# Contributing

Issues and pull requests are welcome. Everything in this repository is written in English.

## Branches

Start from `main` and open a pull request. Name the branch after the kind of change:

`feat/sidebar-width`, `fix/dark-table-header`, `docs/presets`, `test/density`, `chore/bump-pint`, `ci/php-matrix`

## Commits

Follow [Conventional Commits](https://www.conventionalcommits.org), in the imperative and in lower case:

```
feat: add a preset with a purple palette
fix(table): keep the header readable in dark mode
```

One change per commit. Say why in the body when the title is not enough. Mark a breaking change with `!`, as in `feat!: rename the density cases`.

## Before you open a pull request

```bash
composer format
composer test
```

For a visual change, add a screenshot of the light and dark modes. Add a line to `CHANGELOG.md` under "Unreleased".

## Releases

Versions follow [Semantic Versioning](https://semver.org) and are tagged `v1.2.3`.

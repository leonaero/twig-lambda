# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/en/1.0.0/)
and this project adheres to [Semantic Versioning](http://semver.org/spec/v2.0.0.html).

## [5.0.1]
### Security
- filters no longer call `is_callable()` on `$arrow`, so a class name passed from a template (e.g. `'Foo::bar'`) no longer triggers the autoloader

## [5.0.0]
### Changed
- minimum php version is now 8.3
- minimum twig/twig version is now 3.28
- filters accept only Closure (Twig arrow function) as `$arrow`; other callables throw RuntimeError
- `Dictionary` no longer implements `Serializable` (deprecated since PHP 8.1)
### Fixed
- `unique_by` removes duplicated `null` values
- `count_by` casts float keys to int explicitly (no PHP 8.1+ deprecation)

## [4.0.0]
### Changed
- minimum php version is now 8.0

## [3.0.0] - 2020-03-03
### Changed
- minimum php version is now 7.2
### Removed
- `|call` twig filter
- Lambda, all files in `LeonAero\NodeExpression\*` (use original twig lambda)
- `==>`, `;` twig operator

## [2.1.0] - 2020-02-24
### Deprecated
- `|call` twig filter
### Fixed
- `README.md` minor fixes

## [2.0.0] - 2020-02-14
### Added
- docker container
### Changed
- namespace from `DPolac\TwigLambda\` to `LeonAero\TwigLambda\`
- minimum php version is now 7.0
### Deprecated
- Lambda, all files in `LeonAero\NodeExpression\*` (use original twig lambda)
- `==>`, `;` twig operator
### Removed
- `|map`, `|filter` and `|sort_by` twig filters
- `is any` and `is every` twig test
- `=>`, `;` twig operator
- unused `GroupByObjectIterator` class

## [1.1.0] - 2020-02-12
### Added
- `|is_any`, `|is_every` twig filters
- `==>` twig operator (only for migration)
### Deprecated
- `|map`, `|filter` and `|sort_by` twig filters
- `is any` and `is every` twig test
- `=>`, `;` twig operator

[5.0.1]: https://github.com/leonaero/twig-lambda/compare/v5.0.0...v5.0.1
[5.0.0]: https://github.com/leonaero/twig-lambda/compare/v4.0.0...v5.0.0
[4.0.0]: https://github.com/leonaero/twig-lambda/compare/v3.0.0...v4.0.0
[3.0.0]: https://github.com/leonaero/twig-lambda/compare/v2.1.0...v3.0.0
[2.1.0]: https://github.com/leonaero/twig-lambda/compare/v2.0.0...v2.1.0
[2.0.0]: https://github.com/leonaero/twig-lambda/compare/v1.1.0...v2.0.0
[1.1.0]: https://github.com/leonaero/twig-lambda/compare/v1.0.0...v1.1.0



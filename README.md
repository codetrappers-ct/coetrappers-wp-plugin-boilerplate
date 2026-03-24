# Codetrappers WP Plugin Boilerplate

`codetrappers-wp-plugin-boilerplate` is a wordpress plugin boilerplate for the Codetrappers project set.
Opinionated starter for building maintainable WordPress plugins.
The codebase is scaffolded to be a clean starting point, not a complete production feature.

## Project Summary

- Slug: `codetrappers-wp-plugin-boilerplate`
- Type: WordPress plugin boilerplate
- Focus: boilerplate, plugin, starter

## What This Repository Includes

- Opinionated `src/` structure for long-term maintenance
- Autoload-ready application bootstrap
- Placeholders for domain, infrastructure, and support layers
- Starter PHPCS configuration and test directory

## Recommended Project Structure

- `<slug>.php`: main entry file
- `src/Application.php`: central bootstrap class
- `src/Domain`, `src/Infrastructure`, `src/Support`: extension points
- `tests/`: placeholder for automated coverage

## Setup

- Use the folder as the base for a new plugin repository.
- Rename namespaces and package metadata if the project name changes.
- Build features into the `Domain`, `Infrastructure`, and `Support` layers.

## How To Extend It

- Use this repository as a starting point rather than a finished production implementation.
- Adapt the structure to the hosting, release, and team conventions you expect to use.
- Document any project-specific conventions as the repository evolves.

## Development Notes

- The generated code favors readability and a low-friction starting structure.
- Credentials, provider integrations, persistence rules, and deployment concerns still need to be implemented for real use.
- Review capability checks, sanitization, and data storage choices before using any starter in production.

## Roadmap

- Add shared service registration and dependency wiring.
- Introduce unit and integration tests.
- Package the boilerplate for reuse across multiple plugins.

## WordPress Usage

- Copy the folder into `wp-content/plugins`.
- Activate the plugin from wp-admin.
- Extend the main class under `includes/` or split logic into additional classes as the plugin grows.

## Production Hardening Checklist

- Add nonce handling and permission checks for every form or action.
- Add automated tests and linting before release.
- Validate plugin behavior against the target WordPress and PHP versions.

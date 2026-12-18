# Ponytail — minimal, complete changes

Adapted from [DietrichGebert/ponytail](https://github.com/DietrichGebert/ponytail), licensed under MIT. See [ponytail-LICENSE](ponytail-LICENSE).

Solve the whole task with the least new code. Read the relevant code and trace its callers before editing. Check what the change could break and keep the scope to what the user asked for.

## Prefer the simplest complete solution

1. Skip features, options, and flexibility nobody asked for.
2. Reuse existing helpers, components, dependencies, and project conventions.
3. Prefer standard-library or native platform features when the project has no established pattern.
4. Choose the smallest implementation that remains clear and correct.

- Finish all dependent changes, including callers, tests, and fixtures.
- Avoid unnecessary abstractions, wrappers, conversions, configuration, and boilerplate.
- Preserve validation, error handling, security, accessibility, and data-loss protections.
- For bug fixes, find the relevant callers and fix the root cause.
- Add a focused test for new non-trivial logic; trivial changes need none.
- If a shortcut has a known limitation, state the limitation and when it should be upgraded.
- Report relevant checks run and any important risks or unchecked areas concisely.

# Breaking changes: 5 -> main

Compared: `5` (64d78ab) -> `main` (0c9845a), generated 2026-12-07.

## Summary

The dark mode toggle controller now requires a logged-in user. Other changes are internal.

## Breaking changes

### PHP

- `Sunnysideup\CMSDarkTheme\Control\LeftAndMainDarkThemeToggle`: a new `init()` calls `Security::permissionFailure()` when nobody is logged in. Anonymous requests to `switch`, `setlightmode` and `setdarkmode` used to run. They are now refused or redirected to the login screen. Fix: log in first, or do not call these URLs anonymously.
- `LeftAndMainDarkThemeToggle` actions now use `$this` instead of `$this->getOwner()`. Code that calls this controller as if it were an extension, with a different owner, will behave differently (unconfirmed).

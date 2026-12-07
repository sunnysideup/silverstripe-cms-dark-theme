# Breaking changes: 5 -> main

Compared: `5` (64d78ab) -> `main` (c221d5a), generated 2026-12-07.

## Summary

The only behaviour change is that the dark mode toggle controller now requires a logged-in user.

## Breaking changes

### PHP

- `Sunnysideup\CMSDarkTheme\Control\LeftAndMainDarkThemeToggle`: a new `init()` calls `Security::permissionFailure()` when nobody is logged in. Anonymous requests to `switch`, `setlightmode` and `setdarkmode` used to run and now get a login redirect or 403. Fix: make sure callers are logged in to the CMS before using these URLs.
- `LeftAndMainDarkThemeToggle`: the actions now use `$this` instead of `$this->getOwner()`. Code that attached this class as an extension or called it in a way that relied on `getOwner()` may behave differently (unconfirmed).

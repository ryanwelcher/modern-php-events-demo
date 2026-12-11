# Events: a demo plugin for "10 Modern PHP Solutions to WordPress Problems"

This is the plugin from the talk. It starts out written the way a lot of WordPress plugins still are, and each git tag modernizes it one step at a time, from PHP 7.4 up to PHP 8.5.

`trunk` is the finished version. It needs **PHP 8.5**.

This is a teaching plugin. It's fine on a local or test site, but don't put it on a production site.

## The stages

| Tag | Talk item | Requires PHP | What changes |
|---|---|---|---|
| `00-before` | | 7.4 | The starting point |
| `01-promotion` | 1 | 8.0 | Constructor property promotion and named arguments |
| `02-nullsafe` | 2 | 8.0 | Nullsafe operator and `str_contains()` |
| `03-di-defaults` | 1 | 8.1 | `new` in initializers, so the plugin builds its own defaults |
| `04-enums` | 3 | 8.1 | An `EventStatus` enum replaces the status strings |
| `05-callables` | 4 | 8.1 | First-class callable syntax for hooks |
| `06-readonly` | 5 | 8.2 | `Settings` becomes a readonly class |
| `07-dynamic-props` | 6 | 8.2 | Declared properties instead of dynamic ones |
| `08-override-fatal` | 7 | 8.3 | `#[\Override]` and typed class constants. **This stage fatals on purpose.** |
| `09-override-fixed` | 7 | 8.3 | Fixes the typo that `#[\Override]` caught |
| `10-property-hooks` | 8 | 8.4 | Property hooks and asymmetric visibility on `Event` |
| `11-pipe` | 9 | 8.5 | The pipe operator for sanitizing the summary |
| `12-clone-with` | 10 | 8.5 | `clone()` with properties, for updating readonly settings |

Two stages show problems on purpose:

* **Up to `06-readonly`**, the `/all-events/` page shows a "Creation of dynamic property" deprecation notice on PHP 8.2 and newer. `07-dynamic-props` fixes it.
* **`08-override-fatal`** stops the whole site with a fatal error as soon as the plugin loads. That's the point of the stage. `09-override-fixed` fixes it. Playground can't start with this stage checked out, because activating the plugin fails, so start on another stage and switch to `08-override-fatal` while it's running.

The REST endpoint at `/wp-json/events/v1/events` returns a 405 error until `09-override-fixed`, because of the typo that `#[\Override]` catches.

To see what changed in a stage, compare it with the one before:

```bash
git diff 04-enums 05-callables
```

## Run it in WordPress Playground

You need Node.js 20 or newer. From the repo folder:

```bash
git checkout 00-before
npx @wp-playground/cli@latest server \
	--blueprint=blueprint.json \
	--mount-before-install=.:/wordpress/wp-content/plugins/events \
	--login
```

The blueprint sets up PHP 8.5 with `WP_DEBUG` on, four sample events (one of them has a typo in its status), and an **All Events** page at `/all-events/`. Switch stages with `git checkout <tag>` and reload the page.

To try a stage on an older PHP version, change `preferredVersions.php` in `blueprint.json`. Each stage runs on the version in its `Requires PHP` header.

## Install it on a test site

Download the ZIP for a tag from the GitHub releases or tags page, then upload it in **Plugins > Add New Plugin > Upload Plugin**. Check the stage's `Requires PHP` first, and skip `08-override-fatal` on anything but a throwaway site.

## What's in the plugin

* An `event` post type with a meta box for status, capacity, dates, and a summary
* A settings page at **Settings > Events**
* An `[all_events]` shortcode, and an `[events_widget]` shortcode that renders the legacy widget on a page
* A REST endpoint at `/wp-json/events/v1/events`

## License

GPL-2.0-or-later

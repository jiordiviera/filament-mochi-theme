# Filament Mochi Theme

A soft, compact look for [Filament](https://filamentphp.com) panels: rounded cards on a tinted ground, pill controls, tight rows, light and dark modes. It is plain CSS, so there is no Tailwind or Vite build to set up.

Requires PHP 8.3 and Filament 5.

![Orders page with the Honey preset in light mode](https://raw.githubusercontent.com/jiordiviera/filament-mochi-theme/main/art/honey-light.png)

## Install

```bash
composer require jiordiviera/filament-mochi-theme
php artisan filament:assets
```

Add the plugin to your panel provider:

```php
use Jiordiviera\FilamentSoftTheme\SoftThemePlugin;

$panel->plugin(SoftThemePlugin::make());
```

With no setting, the theme follows the `primary` and `gray` colours of your panel.

## Customise

```php
use Filament\Support\Colors\Color;
use Jiordiviera\FilamentSoftTheme\Density;
use Jiordiviera\FilamentSoftTheme\Preset;
use Jiordiviera\FilamentSoftTheme\SoftThemePlugin;

SoftThemePlugin::make()
    ->preset(Preset::Ocean)
    ->primary('#7c3aed') // or a full palette: [50 => '#f5f3ff', ..., 950 => '#2e1065']
    ->gray(Color::Zinc)
    ->fonts(body: 'Inter', heading: 'Sora', mono: 'JetBrains Mono')
    ->density(Density::Cozy)
    ->radius('0.5rem', controls: '0.375rem')
    ->withoutShadows()
    ->withoutTopbar()
    ->light(['ground' => '#faf5ff'])
    ->dark(['card' => '#18181b']);
```

| Method | What it sets |
|---|---|
| `preset()` | A ready-made palette: `Honey`, `Ocean`, `Forest`, `Mono`. Call it first: it replaces the colours set before it |
| `primary()`, `gray()` | A hex code or a Filament palette |
| `fonts()` | Text, titles and figures. The panel's font provider loads them |
| `density()` | `Compact` (default), `Cozy`, `Comfortable` |
| `radius()` | Corners of the cards, then of the controls and of the fields |
| `withoutShadows()` | Flat cards, with their border only |
| `withoutTopbar()` | Search, notifications and account in the side menu |
| `light()`, `dark()` | Single colours of one mode |

`light()` and `dark()` accept these names:

| Name | Where |
|---|---|
| `ground` | Page and side menu |
| `card` | Cards, tables, menus |
| `field` | Search fields, neutral badges, hovered menu items |
| `head` | Table header, hovered rows |
| `line` | Borders |
| `active`, `active-ink` | Selected menu item or tab: background, text |
| `shadow` | Shadow of the cards |

Values are written in the page as they are. Do not pass text typed by your users.

## Presets

| Preset | Light | Dark |
|---|---|---|
| `Honey` | ![Honey, light](https://raw.githubusercontent.com/jiordiviera/filament-mochi-theme/main/art/honey-light.png) | ![Honey, dark](https://raw.githubusercontent.com/jiordiviera/filament-mochi-theme/main/art/honey-dark.png) |
| `Ocean` | ![Ocean, light](https://raw.githubusercontent.com/jiordiviera/filament-mochi-theme/main/art/ocean-light.png) | ![Ocean, dark](https://raw.githubusercontent.com/jiordiviera/filament-mochi-theme/main/art/ocean-dark.png) |
| `Forest` | ![Forest, light](https://raw.githubusercontent.com/jiordiviera/filament-mochi-theme/main/art/forest-light.png) | ![Forest, dark](https://raw.githubusercontent.com/jiordiviera/filament-mochi-theme/main/art/forest-dark.png) |
| `Mono` | ![Mono, light](https://raw.githubusercontent.com/jiordiviera/filament-mochi-theme/main/art/mono-light.png) | ![Mono, dark](https://raw.githubusercontent.com/jiordiviera/filament-mochi-theme/main/art/mono-dark.png) |

## Custom CSS

Each value is a CSS variable named `--ft-` plus the name above, so your own stylesheet can use them too: `background: var(--ft-card)`.

## Demo

Clone the repository, run `composer install` then `composer demo`, and open `/honey`, `/ocean`, `/forest` or `/mono`. The data is made up.

## Tests

```bash
composer test
```

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md).

## License

[MIT](LICENSE.md)

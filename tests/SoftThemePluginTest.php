<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use Filament\Panel;
use Filament\Support\Colors\Color;
use Jiordiviera\FilamentSoftTheme\Density;
use Jiordiviera\FilamentSoftTheme\Preset;
use Jiordiviera\FilamentSoftTheme\SoftThemePlugin;

it('serves the stylesheet and the settings on the pages of the panel', function () {
    $html = $this->get('/admin/login')->assertOk()->getContent();

    expect($html)->toContain('css/jiordiviera/filament-soft-theme/theme.css')
        ->toContain('--ft-density:1.35;')
        ->toContain(':root:not(.dark){--ft-ground:color-mix(')
        ->toContain('--ft-card:#101010;')
        // The settings come after the stylesheet, or its defaults would win.
        ->and(strpos($html, '--ft-density:1.35'))->toBeGreaterThan(strpos($html, 'filament-theme/theme.css'));
});

it('gives the panel its colours and fonts', function () {
    $panel = Filament::getPanel('admin');

    expect($panel->getColors()['primary'][500])->toBe(Color::Amber[500])
        ->and($panel->getFontFamily())->toBe('Inter')
        ->and($panel->getSerifFontFamily())->toBe('Sora');
});

it('changes nothing on the panel but the look when nothing is set', function () {
    $panel = Panel::make()->id('plain')->plugin(SoftThemePlugin::make());

    expect($panel->getColors())->toBe([])
        ->and($panel->hasTopbar())->toBeTrue()
        ->and(SoftThemePlugin::make()->styles())->not->toContain('--ft-ground');
});

it('drops the selection colour of a preset when another main colour is chosen', function () {
    $styles = SoftThemePlugin::make()->preset(Preset::Honey)->light(['active' => '#fde68a'])->primary(Color::Sky)->styles();

    expect($styles)->not->toContain('--ft-active')->toContain('--ft-ground');
});

it('keeps the title font of the panel text unless one is given', function () {
    expect(SoftThemePlugin::make()->styles())->toContain('--ft-heading-font:var(--font-family)')
        ->and(SoftThemePlugin::make()->fonts(heading: 'Sora')->styles())->not->toContain('--ft-heading-font');
});

it('sets corners, density and shadows', function () {
    $styles = SoftThemePlugin::make()->radius('0.25rem', controls: '0.375rem')->density(Density::Comfortable)->withoutShadows()->styles();

    expect($styles)->toContain('--ft-radius:0.25rem;')
        ->toContain('--ft-control-radius:0.375rem;')
        ->toContain('--ft-field-radius:0.375rem;')
        ->toContain('--ft-density:1.75;')
        ->and(substr_count($styles, '--ft-shadow:0 0 0 0 transparent;'))->toBe(2);
});

it('refuses an unknown colour name', fn () => SoftThemePlugin::make()->light(['backgruond' => '#fff']))
    ->throws(InvalidArgumentException::class, 'backgruond');

it('refuses a value that could leave the style tag', fn (string $value) => SoftThemePlugin::make()->dark(['card' => $value]))
    ->with(['</style><script>', '#fff;} body{display:none', ' '])
    ->throws(InvalidArgumentException::class);

it('defines every colour in both modes and uses no unknown variable', function () {
    $css = file_get_contents(__DIR__.'/../resources/css/theme.css');
    [$light, $dark] = [strstr($css, '.dark {', true), strstr($css, '.dark {')];
    preg_match_all('/var\((--ft-[a-z-]+)\)/', $css, $used);

    foreach (SoftThemePlugin::TOKENS as $token) {
        expect($light)->toContain("--ft-{$token}:")->and(strstr($dark, '}', true))->toContain("--ft-{$token}:");
    }

    foreach (array_unique($used[1]) as $variable) {
        expect($light)->toContain("{$variable}:");
    }
});

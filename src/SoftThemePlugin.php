<?php

declare(strict_types=1);

namespace Jiordiviera\FilamentSoftTheme;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Support\Assets\Css;
use Filament\View\PanelsRenderHook;
use InvalidArgumentException;

final class SoftThemePlugin implements Plugin
{
    /** Colours that `light()` and `dark()` accept. */
    public const TOKENS = ['ground', 'card', 'field', 'head', 'line', 'active', 'active-ink', 'shadow'];

    /** @var array<string, string|array<int, string>> */
    private array $colors = [];

    /** @var array<string, string> */
    private array $light = [];

    /** @var array<string, string> */
    private array $dark = [];

    /** @var array<string, string> */
    private array $shared = [];

    private ?string $bodyFont = null;

    private ?string $headingFont = null;

    private ?string $monoFont = null;

    private bool $hidesTopbar = false;

    public static function make(): self
    {
        return new self;
    }

    public function getId(): string
    {
        return 'soft-theme';
    }

    public function preset(Preset $preset): self
    {
        $this->colors = $preset->colors();
        $this->light = $preset->light();
        $this->dark = [];

        return $this;
    }

    /**
     * The main colour: a hex code, or a Filament palette such as `Color::Sky`.
     *
     * @param  string|array<int, string>  $color
     */
    public function primary(string|array $color): self
    {
        $this->colors['primary'] = $color;

        // A preset's selection colour belongs to the preset's own main colour.
        unset($this->light['active'], $this->light['active-ink'], $this->dark['active'], $this->dark['active-ink']);

        return $this;
    }

    /**
     * The greys: backgrounds, borders and secondary text.
     *
     * @param  string|array<int, string>  $color
     */
    public function gray(string|array $color): self
    {
        $this->colors['gray'] = $color;

        foreach (['ground', 'card', 'field', 'head', 'line'] as $token) {
            unset($this->light[$token], $this->dark[$token]);
        }

        return $this;
    }

    /** Font families, loaded by the panel's font provider. */
    public function fonts(?string $body = null, ?string $heading = null, ?string $mono = null): self
    {
        $this->bodyFont = $body ?? $this->bodyFont;
        $this->headingFont = $heading ?? $this->headingFont;
        $this->monoFont = $mono ?? $this->monoFont;

        return $this;
    }

    public function density(Density $density): self
    {
        $this->shared['density'] = $density->value;

        return $this;
    }

    /** Corners of the cards, and of the buttons, tabs and badges (a pill by default). */
    public function radius(string $cards, ?string $controls = null, ?string $fields = null): self
    {
        $this->shared['radius'] = $this->value($cards);

        if ($controls !== null) {
            $this->shared['control-radius'] = $this->value($controls);
        }

        if (($fields ?? $controls) !== null) {
            $this->shared['field-radius'] = $this->value($fields ?? $controls);
        }

        return $this;
    }

    public function withoutShadows(): self
    {
        $this->light['shadow'] = $this->dark['shadow'] = '0 0 0 0 transparent';

        return $this;
    }

    /** Moves search, notifications and the account to the side menu. */
    public function withoutTopbar(): self
    {
        $this->hidesTopbar = true;

        return $this;
    }

    /**
     * Fine tuning of the light mode, see TOKENS.
     *
     * @param  array<string, string>  $tokens
     */
    public function light(array $tokens): self
    {
        $this->light = [...$this->light, ...$this->tokens($tokens)];

        return $this;
    }

    /**
     * Fine tuning of the dark mode, see TOKENS.
     *
     * @param  array<string, string>  $tokens
     */
    public function dark(array $tokens): self
    {
        $this->dark = [...$this->dark, ...$this->tokens($tokens)];

        return $this;
    }

    public function register(Panel $panel): void
    {
        $panel
            ->assets([Css::make('theme', __DIR__.'/../resources/css/theme.css')], 'jiordiviera/filament-soft-theme')
            ->renderHook(PanelsRenderHook::STYLES_AFTER, fn (): string => $this->styles());

        if ($this->colors !== []) {
            $panel->colors($this->colors);
        }

        if ($this->bodyFont !== null) {
            $panel->font($this->bodyFont);
        }

        if ($this->headingFont !== null) {
            $panel->serifFont($this->headingFont);
        }

        if ($this->monoFont !== null) {
            $panel->monoFont($this->monoFont);
        }

        if ($this->hidesTopbar) {
            $panel->topbar(false);
        }
    }

    public function boot(Panel $panel): void {}

    /** The settings of this panel, as CSS variables over the defaults of theme.css. */
    public function styles(): string
    {
        $shared = $this->shared;

        // Without a font of their own, titles keep the font of the text.
        if ($this->headingFont === null) {
            $shared['heading-font'] = 'var(--font-family), ui-sans-serif, sans-serif';
        }

        return '<style>'
            .$this->rule(':root:root', $shared)
            .$this->rule(':root:not(.dark)', $this->light)
            .$this->rule(':root.dark', $this->dark)
            .'</style>';
    }

    /** @param  array<string, string>  $tokens */
    private function rule(string $selector, array $tokens): string
    {
        if ($tokens === []) {
            return '';
        }

        $lines = array_map(
            fn (string $name, string $value): string => "--ft-{$name}:{$value};",
            array_keys($tokens),
            $tokens,
        );

        return $selector.'{'.implode('', $lines).'}';
    }

    /**
     * @param  array<string, string>  $tokens
     * @return array<string, string>
     */
    private function tokens(array $tokens): array
    {
        $unknown = array_diff(array_keys($tokens), self::TOKENS);

        if ($unknown !== []) {
            throw new InvalidArgumentException('Unknown theme colour: '.implode(', ', $unknown).'. Use '.implode(', ', self::TOKENS).'.');
        }

        return array_map($this->value(...), $tokens);
    }

    /** A value ends up in a <style> tag: nothing that could close the rule or the tag. */
    private function value(string $value): string
    {
        if (trim($value) === '' || preg_match('/[;{}<>]/', $value) === 1) {
            throw new InvalidArgumentException("Invalid CSS value: {$value}");
        }

        return trim($value);
    }
}

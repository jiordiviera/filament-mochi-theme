<?php

declare(strict_types=1);

namespace Workbench\App;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Pages\Page;
use Filament\Schemas\Components\EmbeddedTable;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;

final class Orders extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $slug = '/';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-shopping-bag';

    protected static string|\UnitEnum|null $navigationGroup = 'Shop';

    public static function getNavigationBadge(): string
    {
        return '12';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export')->color('gray')->icon('heroicon-o-arrow-down-tray'),
            Action::make('create')->label('New order')->icon('heroicon-o-plus'),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [OrderFigures::class];
    }

    public function getHeaderWidgetsColumns(): int
    {
        return 1;
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make()->contained(false)->tabs([
                Tab::make('All')->badge('1284')->schema([EmbeddedTable::make()]),
                Tab::make('Paid')->badge('1102'),
                Tab::make('Pending')->badge('146'),
                Tab::make('Cancelled')->badge('36')->badgeColor('danger'),
            ]),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->records(fn (): array => $this->orders())
            ->searchable()
            ->columns([
                TextColumn::make('customer')->sortable()->description(fn (array $record): string => $record['email']),
                TextColumn::make('order_reference')->label('Reference'),
                TextColumn::make('status')->badge()->color(fn (string $state): string => match ($state) {
                    'Paid' => 'success', 'Pending' => 'warning', 'Cancelled' => 'danger', default => 'primary',
                }),
                TextColumn::make('channel')->badge()->color('gray'),
                TextColumn::make('total_amount')->label('Total')->money('USD')->sortable(),
                TextColumn::make('created_at')->label('Date')->date('M j, Y')->sortable(),
            ])
            ->recordActions([ActionGroup::make([Action::make('view'), Action::make('refund')])])
            ->toolbarActions([BulkAction::make('archive')]);
    }

    /** @return array<string, array<string, mixed>> */
    private function orders(): array
    {
        $rows = [
            ['Lina Moreau', 'Paid', 'Online', 248.00], ['Kofi Mensah', 'Pending', 'Store', 89.50], ['Sara Lindgren', 'Shipped', 'Online', 412.75],
            ['Diego Alvarez', 'Paid', 'Phone', 56.20], ['Amina Yusuf', 'Paid', 'Online', 1130.00], ['Tom Becker', 'Cancelled', 'Store', 74.90],
            ['Mei Tanaka', 'Paid', 'Online', 305.40], ['Noah Dubois', 'Shipped', 'Online', 198.00], ['Ines Costa', 'Pending', 'Phone', 642.10], ['Omar Haddad', 'Paid', 'Store', 129.99],
        ];

        return collect($rows)->mapWithKeys(fn (array $row, int $index): array => ["order-{$index}" => [
            'customer' => $row[0],
            'email' => strtolower(str_replace(' ', '.', $row[0])).'@example.com',
            'order_reference' => 'ORD-'.(2480 - $index),
            'status' => $row[1],
            'channel' => $row[2],
            'total_amount' => $row[3],
            'created_at' => '2026-12-'.str_pad((string) (28 - $index), 2, '0', STR_PAD_LEFT),
        ]])->all();
    }
}

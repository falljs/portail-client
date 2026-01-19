<?php

namespace App\Filament\Resources\Companies;

use App\Filament\Resources\Companies\Pages\CreateCompany;
use App\Filament\Resources\Companies\Pages\EditCompany;
use App\Filament\Resources\Companies\Pages\ListCompanies;
use App\Models\Companie;

use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Infolists\Infolist;

use Filament\Schemas\Schema;


use Filament\Tables;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;


use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Section;
use Filament\Tables\Filters\TernaryFilter;
use UnitEnum;

class CompanyResource extends Resource
{
    protected static ?string $model = Companie::class;

    /* ---------------- NAVIGATION ---------------- */

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-building-office-2';
    protected static string | UnitEnum | null $navigationGroup = 'Gestion Clients';
    protected static ?string $navigationLabel = 'Entreprises';
    protected static ?string $pluralLabel = 'Entreprises clientes';

    /* ---------------- FORM (Schema v5) ---------------- */

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Fieldset::make('Informations générales')
                ->schema([
                    TextInput::make('name')
                        ->label('Nom de l’entreprise')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('email')
                        ->label('Email principal')
                        ->email(),

                    TextInput::make('phone')
                        ->label('Téléphone'),

                    Textarea::make('address')
                        ->label('Adresse')
                        ->rows(2),

                    Toggle::make('is_active')
                        ->label('Entreprise active')
                        ->default(true),
                ])
                ->columns(2),
        ]);
    }

    /* ---------------- TABLE (Cards) ---------------- */

    public static function table(Table $table): Table
    {
        return $table
            ->contentGrid([
                'md' => 2,
                'xl' => 3,
            ])
            ->columns([
                Stack::make([
                    TextColumn::make('name')
                        ->size('lg')
                        ->weight('bold'),

                    TextColumn::make('email')
                        ->icon('heroicon-o-envelope')
                        ->color('gray'),

                    TextColumn::make('phone')
                        ->icon('heroicon-o-phone'),

                    TextColumn::make('contracts_count')
                        ->counts('contracts')
                        ->badge()
                        ->label('Contrats'),

                    IconColumn::make('is_active')
                        ->boolean()
                        ->label('Active'),
                ]),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Entreprise active'),
            ])
            ->actions([
               ViewAction::make(),
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                DeleteBulkAction::make(),
                ]),
            ]);
    }

    /* ---------------- INFOLIST (Schema v5) ---------------- */

    public static function infolist(Schema $schema): Schema
    {
        return $schema->schema([
            Section::make('Entreprise')
                ->schema([
                    TextEntry::make('name')
                        ->size('lg')
                        ->weight('bold'),

                    TextEntry::make('email'),
                    TextEntry::make('phone'),
                    TextEntry::make('address'),

                    IconEntry::make('is_active')
                        ->boolean()
                        ->label('Active'),
                ])
                ->columns(2),

            Section::make('Statistiques')
                ->schema([
                    TextEntry::make('contracts_count')
                        ->label('Nombre de contrats')
                        ->state(fn ($record) => $record->contracts()->count()),

                    TextEntry::make('claims_count')
                        ->label('Nombre de sinistres')
                        ->state(fn ($record) => $record->claims()->count()),
                ])
                ->columns(2),
        ]);
    }

    /* ---------------- PAGES ---------------- */

    public static function getPages(): array
    {
        return [
            'index'  => ListCompanies::route('/'),
            'create' => CreateCompany::route('/create'),
            //'view' => ViewCompany::route('/{record}'),
            'edit'   => EditCompany::route('/{record}/edit'),
        ];
    }

    /* ---------------- QUERY ---------------- */

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}

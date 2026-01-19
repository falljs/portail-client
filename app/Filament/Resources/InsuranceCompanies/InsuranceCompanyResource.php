<?php

namespace App\Filament\Resources\InsuranceCompanies;

use App\Filament\Resources\InsuranceCompanies\Pages\CreateInsuranceCompany;
use App\Filament\Resources\InsuranceCompanies\Pages\EditInsuranceCompany;
use App\Filament\Resources\InsuranceCompanies\Pages\ListInsuranceCompanies;

use App\Models\InsuranceCompany;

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
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Section;
use UnitEnum;

class InsuranceCompanyResource extends Resource
{
    protected static ?string $model = InsuranceCompany::class;

    /* ---------------- NAVIGATION ---------------- */
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-shield-check';
    protected static string | UnitEnum | null $navigationGroup = 'Gestion Clients';
    protected static ?string $navigationLabel = 'Compagnies d’assurance';
    protected static ?string $pluralLabel = 'Compagnies d’assurance';

    /* ---------------- FORM ---------------- */
    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Fieldset::make('Informations')
                ->schema([
                    TextInput::make('name')
                        ->label('Nom de la compagnie')
                        ->required()
                        ->maxLength(255),

                    FileUpload::make('logo')
                        ->label('Logo')
                        ->image(),
                ])
                ->columns(2),
        ]);
    }

    /* ---------------- TABLE ---------------- */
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

                    TextColumn::make('contracts_count')
                        ->counts('contracts')
                        ->badge()
                        ->label('Contrats'),
                ]),
            ])
            ->filters([])
            ->actions([
                EditAction::make(),
            ])
            ->bulkActions([
               BulkActionGroup::make([
               DeleteBulkAction::make(),
                ]),
            ]);
    }

    /* ---------------- INFOLIST ---------------- */
    public static function infolist(Schema $schema): Schema
    {
        return $schema->schema([
            Section::make('Compagnie')
                ->schema([
                    TextEntry::make('name')
                        ->size('lg')
                        ->weight('bold'),

                    IconEntry::make('contracts_count')
                        ->label('Nombre de contrats')
                        ->state(fn ($record) => $record->contracts()->count()),
                ])
                ->columns(2),
        ]);
    }

    /* ---------------- PAGES ---------------- */
    public static function getPages(): array
    {
        return [
            'index'  => ListInsuranceCompanies::route('/'),
            'create' => CreateInsuranceCompany::route('/create'),
            'edit'   => EditInsuranceCompany::route('/{record}/edit'),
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

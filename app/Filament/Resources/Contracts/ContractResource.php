<?php

namespace App\Filament\Resources\Contracts;

use App\Filament\Resources\Contracts\Pages\CreateContract;
use App\Filament\Resources\Contracts\Pages\EditContract;
use App\Filament\Resources\Contracts\Pages\ListContracts;

use App\Models\Contract;
use App\Models\Companie;
use App\Models\InsuranceCompany;

use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Infolists\Infolist;
use Filament\Schemas\Schema;


use Filament\Tables;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Section;
use UnitEnum;

class ContractResource extends Resource
{
    protected static ?string $model = Contract::class;

    /* ---------------- NAVIGATION ---------------- */
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-document-text';
    protected static string | UnitEnum | null $navigationGroup = 'Gestion Contrats';
    protected static ?string $navigationLabel = 'Contrats';
    protected static ?string $pluralLabel = 'Contrats';

    /* ---------------- FORM ---------------- */
    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Fieldset::make('Informations Générales')
                ->schema([
                    Select::make('company_id')
                        ->label('Entreprise')
                        ->relationship('company', 'name')
                        ->required(),

                    Select::make('insurance_company_id')
                        ->label('Compagnie d’assurance')
                        ->relationship('insuranceCompany', 'name')
                        ->required(),

                    TextInput::make('name')
                        ->label('Nom du contrat')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('contract_number')
                        ->label('Numéro de contrat')
                        ->required()
                        ->unique(Contract::class, 'contract_number'),

                    DatePicker::make('start_date')
                        ->label('Date de début')
                        ->required(),

                    DatePicker::make('end_date')
                        ->label('Date de fin')
                        ->required(),

                    Select::make('status')
                        ->label('Statut')
                        ->options([
                            'active' => 'Actif',
                            'expired' => 'Expiré',
                            'cancelled' => 'Annulé',
                        ])
                        ->default('active')
                        ->required(),

                    TextInput::make('broker_contact')
                        ->label('Contact courtier')
                        ->nullable(),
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
                        ->weight('bold')
                        ->searchable(),

                    TextColumn::make('contract_number')
                        ->label('Numéro'),

                    TextColumn::make('company.name')
                        ->label('Entreprise')
                        ->searchable(),

                    TextColumn::make('insuranceCompany.name')
                        ->label('Compagnie')
                        ->searchable(),

                    BadgeColumn::make('status')
                        ->colors([
                            'success' => 'active',
                            'danger'  => 'cancelled',
                            'warning' => 'expired',
                        ]),

                    IconColumn::make('certificates_count')
                        ->counts('certificates')
                        ->label('Certificats'),

                    IconColumn::make('claims_count')
                        ->counts('claims')
                        ->label('Sinistres'),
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
            ])
            ->searchable();
    }

    /* ---------------- INFOLIST ---------------- */
    public static function infolist(Schema $schema): Schema
    {
        return $schema->schema([
            Section::make('Contrat')
                ->schema([
                    TextEntry::make('name')
                        ->size('lg')
                        ->weight('bold'),

                    TextEntry::make('contract_number')
                        ->label('Numéro'),

                    TextEntry::make('company.name')
                        ->label('Entreprise'),

                    TextEntry::make('insuranceCompany.name')
                        ->label('Compagnie'),

                   TextEntry::make('status')
                        ->label('Statut')
                        ->state(fn ($record) => ucfirst($record->status))
                        ->color(fn ($record) => match($record->status) {
                            'active' => 'success',
                            'expired' => 'warning',
                            'cancelled' => 'danger',
                            default => 'secondary',
                        }),

                    TextEntry::make('broker_contact')
                        ->label('Contact courtier'),
                ])
                ->columns(2),

            Section::make('Dates')
                ->schema([
                    TextEntry::make('start_date')
                        ->label('Début')
                        ->date(),

                    TextEntry::make('end_date')
                        ->label('Fin')
                        ->date(),
                ])
                ->columns(2),
        ]);
    }

    /* ---------------- PAGES ---------------- */
    public static function getPages(): array
    {
        return [
            'index'  => ListContracts::route('/'),
            'create' => CreateContract::route('/create'),
            'edit'   => EditContract::route('/{record}/edit'),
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

<?php

namespace App\Filament\Resources\Claims;

use App\Filament\Resources\Claims\Pages\CreateClaim;
use App\Filament\Resources\Claims\Pages\EditClaim;
use App\Filament\Resources\Claims\Pages\ListClaims;
use App\Filament\Resources\Claims\RelationManagers\ClaimDocumentsRelationManager;
use App\Models\Claim;
use App\Models\Companie;
use App\Models\Contract;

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
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Section;
use UnitEnum;

class ClaimResource extends Resource
{
    protected static ?string $model = Claim::class;

    /* ---------------- NAVIGATION ---------------- */
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-exclamation-triangle';
    protected static string | UnitEnum | null $navigationGroup = 'Gestion Sinistres';
    protected static ?string $navigationLabel = 'Sinistres';
    protected static ?string $pluralLabel = 'Sinistres';

    /* ---------------- FORM ---------------- */
    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Fieldset::make('Informations Sinistre')
                ->schema([
                    Select::make('company_id')
                        ->label('Entreprise')
                        ->relationship('company', 'name')
                        ->required(),

                    Select::make('contract_id')
                        ->label('Contrat')
                        ->relationship('contract', 'name')
                        ->required(),

                    TextInput::make('reference')
                        ->label('Référence')
                        ->disabled(), // auto générée

                    TextInput::make('type')
                        ->label('Type de sinistre')
                        ->required(),

                    Textarea::make('description')
                        ->label('Description')
                        ->rows(3)
                        ->required(),

                    DatePicker::make('incident_date')
                        ->label('Date de l’incident')
                        ->required(),

                    Select::make('status')
                        ->label('Statut')
                        ->options([
                            'new'         => 'Nouveau',
                            'in_progress' => 'En cours',
                            'expertise'   => 'Expertise',
                            'closed'      => 'Clos',
                        ])
                        ->default('new')
                        ->required(),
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
                    TextColumn::make('reference')
                        ->label('Référence')
                        ->weight('bold')
                        ->searchable(),

                    TextColumn::make('company.name')
                        ->label('Entreprise')
                        ->searchable(),

                    TextColumn::make('contract.name')
                        ->label('Contrat')
                        ->searchable(),

                    TextColumn::make('type')
                        ->label('Type')
                        ->searchable(),

                    BadgeColumn::make('status')
                        ->label('Statut')
                        ->colors([
                            'success' => 'closed',
                            'warning' => 'in_progress',
                            'primary' => 'new',
                            'danger'  => 'expertise',
                        ]),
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
            Section::make('Sinistre')
                ->schema([
                    TextEntry::make('reference')
                        ->label('Référence')
                        ->weight('bold'),

                    TextEntry::make('company.name')
                        ->label('Entreprise'),

                    TextEntry::make('contract.name')
                        ->label('Contrat'),

                    TextEntry::make('type')
                        ->label('Type de sinistre'),

                    TextEntry::make('description')
                        ->label('Description'),

                    TextEntry::make('incident_date')
                        ->label('Date de l’incident')
                        ->date(),

                    TextEntry::make('status')
                        ->label('Statut')
                        ->color(fn ($record) => match($record->status) {
                            'new' => 'primary',
                            'in_progress' => 'warning',
                            'expertise' => 'danger',
                            'closed' => 'success',
                            default => 'secondary',
                        }),
                ])
                ->columns(2),
        ]);
    }

    /* ---------------- PAGES ---------------- */
    public static function getPages(): array
    {
        return [
            'index'  => ListClaims::route('/'),
            'create' => CreateClaim::route('/create'),
            'edit'   => EditClaim::route('/{record}/edit'),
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

    public static function getRelations(): array
    {
        return [
            ClaimDocumentsRelationManager::class,
        ];
    }
}

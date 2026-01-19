<?php

namespace App\Filament\Resources\Claims\RelationManagers;

use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Filament\Schemas\Schema;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;

use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ClaimDocumentsRelationManager extends RelationManager
{
    protected static string $relationship = 'documents';
    protected static ?string $title = 'Documents du sinistre';

    /* ---------------- FORM (v5) ---------------- */
    public function form(Schema $schema): Schema
    {
        return $schema->schema([
            FileUpload::make('file_path')
                ->label('Document')
                ->directory('claims/documents')
                ->preserveFilenames()
                ->downloadable()
                ->openable()
                ->disk('public')
                ->visibility('public')
                ->required(),

            Toggle::make('is_internal')
                ->label('Document interne')
                ->helperText('Visible uniquement par l’équipe interne'),
        ]);
    }

    /* ---------------- TABLE ---------------- */
    public function table(Table $table): Table
    {
        return $table
            ->columns([
                // ✅ Preview image
            ImageColumn::make('file_path')
                ->label('Aperçu')
                ->disk('public')
                ->height(60)
                ->visibility(fn ($record) =>
                    $record &&
                    Str::startsWith($record->file_path, ['claims/', 'documents/']) &&
                    in_array(
                        strtolower(pathinfo($record->file_path, PATHINFO_EXTENSION)),
                        ['jpg', 'jpeg', 'png', 'webp']
                    )
                )
                ->url(fn ($record) =>
                    $record ? Storage::disk('public')->url($record->file_path) : null
                ),

                TextColumn::make('file_path')
                    ->label('Fichier')
                    ->formatStateUsing(fn ($state) => basename($state))
                    ->icon(fn ($state) => match (pathinfo($state, PATHINFO_EXTENSION)) {
                        'pdf' => 'heroicon-o-document-text',
                        'jpg', 'jpeg', 'png', 'webp' => 'heroicon-o-photo',
                        default => 'heroicon-o-paper-clip',
                    })
                    ->searchable(),

                IconColumn::make('is_internal')
                    ->label('Interne')
                    ->boolean(),

                TextColumn::make('uploader.name')
                    ->label('Ajouté par')
                    ->searchable(query: function ($query, $search) {
                        $query->orWhereHas('uploader', fn($q) =>
                            $q->where('name', 'like', "%{$search}%")
                        );
                    }),

                TextColumn::make('created_at')
                    ->label('Ajouté le')
                    ->dateTime(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->mutateFormDataUsing(fn ($data) => [
                        ...$data,
                        'uploaded_by' => auth()->id() ?? 1,
                    ]),
            ])
            ->actions([
                // 👁️ Prévisualisation (modal)
                Action::make('preview')
                    ->label('Voir')
                    ->icon('heroicon-o-eye')
                    ->modalHeading('Prévisualisation du document')
                    ->modalContent(fn ($record) => view(
                        'filament.claims.preview',
                        ['record' => $record]
                    ))
                    ->modalSubmitAction(false),

                DeleteAction::make(),
            ])
            ->searchable();
    }

}

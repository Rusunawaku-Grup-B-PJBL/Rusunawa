<?php

namespace App\Filament\Resources\Rooms\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class RoomsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('code')
            ->columns([
                TextColumn::make('code')->label('Kode')->searchable()->sortable(),
                TextColumn::make('floor')->label('Lantai')->numeric()->sortable(),
                TextColumn::make('gender')->label('Peruntukan')->badge()
                    ->color(fn (string $state): string => $state === 'putra' ? 'info' : 'danger'),
                TextColumn::make('capacity')->label('Kapasitas')->numeric()->sortable(),
                TextColumn::make('deposit')->label('Deposit')->money('IDR', locale: 'id')->sortable(),
                TextColumn::make('created_at')->label('Dibuat')->dateTime()->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('gender')->label('Peruntukan')
                    ->options(['putra' => 'Putra', 'putri' => 'Putri']),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
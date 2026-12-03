<?php

namespace App\Filament\Resources\DamageReports\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class DamageReportsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('user.name')->label('Pelapor')->searchable(),
                TextColumn::make('room.code')->label('Kamar')->searchable(),
                TextColumn::make('category')->label('Kategori')->badge(),
                TextColumn::make('status')->label('Status')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'selesai' => 'success',
                        'diproses' => 'info',
                        default => 'warning',
                    }),
                TextColumn::make('technician_name')->label('Teknisi')->placeholder('-')->searchable(),
                TextColumn::make('created_at')->label('Dilaporkan')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')->options([
                    'dilaporkan' => 'Dilaporkan', 'diproses' => 'Diproses', 'selesai' => 'Selesai',
                ]),
                SelectFilter::make('category')->label('Kategori')->options([
                    'air' => 'Air', 'ac' => 'AC', 'lampu' => 'Lampu',
                ]),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
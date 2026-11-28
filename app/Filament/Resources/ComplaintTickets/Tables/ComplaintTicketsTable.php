<?php

namespace App\Filament\Resources\ComplaintTickets\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ComplaintTicketsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('user.name')->label('Pengirim')->searchable(),
                TextColumn::make('title')->label('Judul')->searchable()->limit(50),
                TextColumn::make('category')->label('Kategori')->badge(),
                TextColumn::make('status')->label('Status')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'selesai' => 'success',
                        'diproses' => 'info',
                        default => 'warning',
                    }),
                TextColumn::make('created_at')->label('Dikirim')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')->options([
                    'dikirim' => 'Dikirim', 'diproses' => 'Diproses', 'selesai' => 'Selesai',
                ]),
                SelectFilter::make('category')->label('Kategori')->options([
                    'fasilitas' => 'Fasilitas', 'kebersihan' => 'Kebersihan',
                    'pelayanan' => 'Pelayanan', 'lainnya' => 'Lainnya',
                ]),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
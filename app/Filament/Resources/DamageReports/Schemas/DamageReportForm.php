<?php

namespace App\Filament\Resources\DamageReports\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class DamageReportForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('Pelapor')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('room_id')
                    ->label('Kamar')
                    ->relationship('room', 'code')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('category')
                    ->label('Kategori')
                    ->options(['air' => 'Air', 'ac' => 'AC', 'lampu' => 'Lampu'])
                    ->required(),
                Textarea::make('description')
                    ->label('Deskripsi')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('photo_path')
                    ->label('Foto')
                    ->maxLength(255),
                Select::make('status')
                    ->label('Status')
                    ->options(['dilaporkan' => 'Dilaporkan', 'diproses' => 'Diproses', 'selesai' => 'Selesai'])
                    ->default('dilaporkan')
                    ->required(),
                TextInput::make('technician_name')
                    ->label('Nama teknisi')
                    ->maxLength(100),
            ]);
    }
}
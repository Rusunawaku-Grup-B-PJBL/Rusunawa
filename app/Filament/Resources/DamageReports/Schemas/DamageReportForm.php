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
                    ->relationship('user', 'name')
                    ->required(),
                Select::make('room_id')
                    ->relationship('room', 'id')
                    ->required(),
                Select::make('category')
                    ->options(['air' => 'Air', 'ac' => 'Ac', 'lampu' => 'Lampu'])
                    ->required(),
                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('photo_path'),
                Select::make('status')
                    ->options(['dilaporkan' => 'Dilaporkan', 'diproses' => 'Diproses', 'selesai' => 'Selesai'])
                    ->default('dilaporkan')
                    ->required(),
                TextInput::make('technician_name'),
            ]);
    }
}

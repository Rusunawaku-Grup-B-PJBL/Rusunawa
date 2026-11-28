<?php

namespace App\Filament\Resources\ComplaintTickets\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ComplaintTicketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                TextInput::make('title')
                    ->required(),
                Select::make('category')
                    ->options([
            'fasilitas' => 'Fasilitas',
            'kebersihan' => 'Kebersihan',
            'pelayanan' => 'Pelayanan',
            'lainnya' => 'Lainnya',
        ])
                    ->required(),
                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),
                Select::make('status')
                    ->options(['dikirim' => 'Dikirim', 'diproses' => 'Diproses', 'selesai' => 'Selesai'])
                    ->default('dikirim')
                    ->required(),
            ]);
    }
}

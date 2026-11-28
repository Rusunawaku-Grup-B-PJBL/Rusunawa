<?php

namespace App\Filament\Resources\Bookings\Schemas;

use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class BookingForm
{
    public static function configure(Schema $schema): Schema
    {
        $hitungEndDate = function (Get $get, Set $set): void {
            $mulai = $get('start_date');
            $durasi = (int) $get('duration_months');

            if ($mulai && $durasi > 0) {
                $set('end_date', Carbon::parse($mulai)->addMonths($durasi)->toDateString());
            }
        };

        return $schema
            ->components([
                Select::make('user_id')
                    ->label('Penghuni')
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
                DatePicker::make('start_date')
                    ->label('Tanggal mulai')
                    ->required()
                    ->live()
                    ->afterStateUpdated($hitungEndDate),
                TextInput::make('duration_months')
                    ->label('Durasi (bulan)')
                    ->required()
                    ->numeric()
                    ->minValue(1)
                    ->live()
                    ->afterStateUpdated($hitungEndDate),
                DatePicker::make('end_date')
                    ->label('Tanggal selesai')
                    ->required()
                    ->readOnly(),
                TextInput::make('occupants')
                    ->label('Jumlah penghuni')
                    ->required()
                    ->numeric()
                    ->minValue(1)
                    ->default(1),
                TextInput::make('payment_proof_path')
                    ->label('Bukti pembayaran')
                    ->maxLength(255),
                Select::make('payment_status')
                    ->label('Status pembayaran')
                    ->options(['menunggu' => 'Menunggu', 'terverifikasi' => 'Terverifikasi', 'ditolak' => 'Ditolak'])
                    ->default('menunggu')
                    ->required(),
                Select::make('status')
                    ->label('Status booking')
                    ->options(['aktif' => 'Aktif', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'])
                    ->default('aktif')
                    ->required(),
            ]);
    }
}
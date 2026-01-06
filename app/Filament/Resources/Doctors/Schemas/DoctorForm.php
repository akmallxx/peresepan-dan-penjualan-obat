<?php

namespace App\Filament\Resources\Doctors\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DoctorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                TextInput::make('nama')
                    ->label('Nama Dokter')
                    ->required()
                    ->maxLength(255),
                TextInput::make('specialis')
                    ->label('Spesialis')
                    ->required()
                    ->maxLength(255),
                TextInput::make('no_hp')
                    ->label('Nomor HP')
                    ->tel()
                    ->required()
                    ->maxLength(20),
            ]);
    }
}

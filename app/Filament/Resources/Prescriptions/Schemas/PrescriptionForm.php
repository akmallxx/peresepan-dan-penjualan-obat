<?php

namespace App\Filament\Resources\Prescriptions\Schemas;

use App\Models\Doctor;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PrescriptionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Select::make('patient_id')
                    ->label('Pasien')
                    ->options(Patient::pluck('nama', 'id'))
                    ->required()
                    ->searchable(),
                Select::make('doctor_id')
                    ->label('Dokter')
                    ->options(Doctor::pluck('nama', 'id'))
                    ->required()
                    ->searchable(),
                Select::make('user_id')
                    ->label('User')
                    ->options(User::pluck('name', 'id'))
                    ->required()
                    ->searchable(),
                TextInput::make('jumlah')
                    ->label('Jumlah')
                    ->numeric()
                    ->required(),
                DatePicker::make('tanggal_resep')
                    ->label('Tanggal Resep')
                    ->required(),
                Textarea::make('catatan')
                    ->label('Catatan')
                    ->nullable(),
                Repeater::make('detailRecipes')
                    ->label('Daftar Obat-Obatan')
                    ->relationship('detailRecipes')
                    ->schema([
                        Select::make('medicine_id')
                            ->label('Obat')
                            ->options(Medicine::pluck('nama_obat', 'id'))
                            ->required()
                            ->distinct()
                            ->disableOptionsWhenSelectedInSiblingRepeaterItems(),
                        TextInput::make('jumlah')
                            ->label('Jumlah')
                            ->numeric()
                            ->required(),
                        TextInput::make('aturan_pakai')
                            ->label('Aturan Pakai')
                            ->required(),
                    ]),
            ]);
    }
}

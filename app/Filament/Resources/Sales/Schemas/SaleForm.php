<?php

namespace App\Filament\Resources\Sales\Schemas;

use App\Models\Medicine;
use App\Models\Patient;
use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class SaleForm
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
                Select::make('user_id')
                    ->label('User')
                    ->options(User::pluck('name', 'id'))
                    ->required()
                    ->searchable(),
                TextInput::make('total_harga')
                    ->label('Total Harga')
                    ->numeric()
                    ->default(0)
                    ->disabled()
                    ->dehydrated()
                    ->step(0.01),
                DatePicker::make('tanggal_penjualan')
                    ->label('Tanggal Penjualan')
                    ->required(),
                Repeater::make('detailSales')
                    ->label('Daftar Obat-Obatan')
                    ->relationship('detailSales')
                    ->live()
                    ->schema([
                        Select::make('medicine_id')
                            ->label('Obat')
                            ->options(Medicine::pluck('nama_obat', 'id'))
                            ->required()
                            ->distinct()
                            ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if ($state) {
                                    $medicine = Medicine::find($state);
                                    if ($medicine) {
                                        $set('harga', $medicine->harga);
                                    }
                                }
                            }),
                        TextInput::make('jumlah')
                            ->label('Jumlah')
                            ->numeric()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (Get $get, callable $set) {
                                $jumlah = $get('jumlah');
                                $harga  = $get('harga');

                                if ($jumlah && $harga) {
                                    $set('subtotal', (float) $jumlah * (float) $harga);
                                }

                                static::hitungTotal($get, $set);
                            }),
                        TextInput::make('harga')
                            ->label('Harga Satuan')
                            ->numeric()
                            ->required()
                            ->step(0.01)
                            ->live()
                            ->afterStateUpdated(function (Get $get, callable $set) {
                                $jumlah = $get('jumlah');
                                $harga  = $get('harga');

                                if ($jumlah && $harga) {
                                    $set('subtotal', (float) $jumlah * (float) $harga);
                                }

                                static::hitungTotal($get, $set);
                            }),
                        TextInput::make('subtotal')
                            ->label('Subtotal')
                            ->numeric()
                            ->disabled()
                            ->dehydrated()
                            ->step(0.01),
                    ]),
            ]);
    }

    protected static function hitungTotal(Get $get, callable $set): void
    {
        $items = $get('../../detailSales') ?? [];

        $total = collect($items)->sum(function ($item) {
            return (float) ($item['subtotal'] ?? 0);
        });

        $set('../../total_harga', $total);
    }
}

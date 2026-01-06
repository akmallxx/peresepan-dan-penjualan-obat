<?php

namespace App\Filament\Resources\Sales\Schemas;

use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class SaleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('patient.nama')
                    ->label('Pasien'),
                TextEntry::make('user.name')
                    ->label('User'),
                TextEntry::make('total_harga')
                    ->label('Total Harga')
                    ->money('IDR'),
                TextEntry::make('tanggal_penjualan')
                    ->label('Tanggal Penjualan')
                    ->date(),
                RepeatableEntry::make('medicines')
                    ->label('Daftar Obat')
                    ->schema([
                        TextEntry::make('nama_obat')
                            ->label('Nama Obat'),
                        TextEntry::make('harga')
                            ->label('Harga Obat')
                            ->money('IDR'),
                        TextEntry::make('pivot.jumlah')
                            ->label('Jumlah'),
                        TextEntry::make('pivot.harga')
                            ->label('Harga Satuan')
                            ->money('IDR'),
                        TextEntry::make('pivot.subtotal')
                            ->label('Subtotal')
                            ->money('IDR'),
                    ]),
                TextEntry::make('created_at')
                    ->label('Dibuat')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime(),
            ]);
    }
}

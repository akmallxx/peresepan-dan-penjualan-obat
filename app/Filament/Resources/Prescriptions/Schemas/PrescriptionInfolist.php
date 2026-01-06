<?php

namespace App\Filament\Resources\Prescriptions\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Schemas\Schema;

class PrescriptionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('patient.nama')
                    ->label('Pasien'),
                TextEntry::make('doctor.nama')
                    ->label('Dokter'),
                TextEntry::make('user.name')
                    ->label('User'),
                TextEntry::make('jumlah')
                    ->label('Jumlah'),
                TextEntry::make('tanggal_resep')
                    ->label('Tanggal Resep')
                    ->date(),
                TextEntry::make('catatan')
                    ->label('Catatan'),
                RepeatableEntry::make('medicines')
                    ->label('Daftar Obat')
                    ->schema([
                        TextEntry::make('nama_obat')
                            ->label('Nama Obat'),
                        TextEntry::make('pivot.jumlah')
                            ->label('Jumlah'),
                        TextEntry::make('pivot.aturan_pakai')
                            ->label('Aturan Pakai'),
                        TextEntry::make('harga')
                            ->label('Harga')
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

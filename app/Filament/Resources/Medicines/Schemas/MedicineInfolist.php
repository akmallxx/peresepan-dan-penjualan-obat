<?php

namespace App\Filament\Resources\Medicines\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class MedicineInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nama_obat')
                    ->label('Nama Obat'),
                TextEntry::make('stok')
                    ->label('Stok'),
                TextEntry::make('harga')
                    ->label('Harga')
                    ->money('IDR'),
                TextEntry::make('created_at')
                    ->label('Dibuat')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime(),
            ]);
    }
}

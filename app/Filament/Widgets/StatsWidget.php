<?php

namespace App\Filament\Widgets;

use App\Models\Doctor;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Sale;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Jumlah Obat', Medicine::count())
                ->description('Total obat di apotek')
                ->descriptionIcon('heroicon-m-beaker')
                ->color('success'),
            Stat::make('Jumlah Pasien', Patient::count())
                ->description('Total pasien terdaftar')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('info'),
            Stat::make('Jumlah Dokter', Doctor::count())
                ->description('Total dokter terdaftar')
                ->descriptionIcon('heroicon-m-user')
                ->color('warning'),
            Stat::make('Jumlah Penjualan', Sale::count())
                ->description('Total transaksi penjualan')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('danger'),
        ];
    }
}

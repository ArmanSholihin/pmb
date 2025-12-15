<?php

namespace App\Filament\Widgets;

use App\Models\CalonMahasiswa;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsDashboard extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Pendaftar', CalonMahasiswa::count())
                ->description('Jumlah seluruh pendaftar')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),

            Stat::make('Pendaftar Hari Ini', CalonMahasiswa::whereDate('created_at', today())->count())
                ->description('Pendaftar baru hari ini')
                ->descriptionIcon('heroicon-m-user-plus')
                ->color('success'),

            Stat::make('Belum Bayar', CalonMahasiswa::where('status_pembayaran', 'pending')->count())
                ->description('Pendaftar yang belum membayar')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
                
            Stat::make('Sudah Bayar', CalonMahasiswa::where('status_pembayaran', 'paid')->count())
                ->description('Pendaftar yang sudah membayar')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),


        ];
    }
}

<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use app\Models\Transaction;
class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $income = Transaction::where('type', 'income')->sum('amount');

        // Hitung total pengeluaran
        $expense = Transaction::where('type', 'expense')->sum('amount');
        
        $balance = $income - $expense;

        return [
            Stat::make('Total Pemasukan', 'Rp.' . number_format($income, 0, ',', '.')),
            Stat::make('Total Pengeluaran', 'Rp.' . number_format($expense, 0, ',', '.')),
            Stat::make('Kondisi', 'Rp.' . number_format($balance, 0, ',', '.'))
            ->description( $balance >= 300000 ? 'Aman' : 'Kurangin Belanja Bro!')
            ->color($balance >= 300000 ? 'success' : 'danger'),
        ];
    }
}

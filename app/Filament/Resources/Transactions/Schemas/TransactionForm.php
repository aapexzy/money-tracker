<?php

namespace App\Filament\Resources\Transactions\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;


class TransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required(),
                TextInput::make('amount')->required()
                ->integer(),
                Select::make('type')
                ->options([
                    'expense' => 'expense',
                    'income' => 'income',
                ])
                ->required(),
                // TextInput::make('type')->required(),
                DatePicker::make('date')
                ->label('Tanggal')
                ->default(now())
                ->required(),
            // ...
            ]);
    }
}

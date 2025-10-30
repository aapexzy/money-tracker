<?php

namespace App\Filament\Resources\Transactions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;

class TransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Name'), 
                TextColumn::make('amount')
                ->label('Amount')
                ->money('IDR'), 
                TextColumn::make('date')
                ->date()
                ->sortable(), 
                TextColumn::make('type')
                ->color(fn (string $state): string => match ($state) {
                    'income' => 'success',
                    'expense' => 'danger',
                }),
                
            ])

            
            ->filters([
                TrashedFilter::make(),
                SelectFilter::make('type')
                ->options([
                    'income' => 'Income',
                    'expense' => 'Expense',
                ])
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}

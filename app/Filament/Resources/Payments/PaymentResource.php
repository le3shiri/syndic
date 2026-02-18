<?php

namespace App\Filament\Resources\Payments;

use App\Filament\Resources\Payments\Pages\ListPayments;
use App\Models\Payment;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Actions\Action;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;
    public static function getNavigationIcon(): string|\BackedEnum|\Illuminate\Contracts\Support\Htmlable|null
    {
        return 'heroicon-o-banknotes';
    }
    public static function getNavigationGroup(): ?string
    {
        return 'Finance';
    }
    protected static ?int $navigationSort = 2;

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('syndic.name')->searchable()->sortable()->label('Syndic'),
                TextColumn::make('invoice.number')->searchable()->label('Invoice'),
                TextColumn::make('amount')->money('mad')->sortable(),
                TextColumn::make('paid_at')->date()->sortable(),
                TextColumn::make('method'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'validated' => 'success',
                        'pending' => 'warning',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'validated' => 'Validated',
                        'pending' => 'Pending',
                        'rejected' => 'Rejected',
                    ]),
                SelectFilter::make('syndic')
                    ->relationship('syndic', 'name'),
            ])
            ->actions([
                \Filament\Actions\Action::make('validate')
                    ->action(fn(Payment $record) => $record->update(['status' => 'validated']))
                    ->requiresConfirmation()
                    ->color('success')
                    ->visible(fn(Payment $record) => $record->status === 'pending'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPayments::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}

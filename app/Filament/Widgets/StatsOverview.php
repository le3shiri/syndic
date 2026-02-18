<?php

namespace App\Filament\Widgets;

use App\Models\Invoice;
use App\Models\Residence;
use App\Models\Subscription;
use App\Models\Syndic;
use App\Models\Unit;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Syndics', Syndic::count())
                ->description('Active companies')
                ->descriptionIcon('heroicon-m-building-office-2')
                ->color('success'),
            Stat::make('Total Residences', Residence::count())
                ->description('Managed buildings')
                ->descriptionIcon('heroicon-m-home'),
            Stat::make('Total Units', Unit::count())
                ->description('Apartments/Offices')
                ->descriptionIcon('heroicon-m-key'),
            Stat::make('Total Users', User::count())
                ->description('All roles included'),
            Stat::make('MRR (Estimated)', number_format(Subscription::join('plans', 'subscriptions.plan_id', '=', 'plans.id')->where('subscriptions.status', 'active')->sum('plans.price'), 2) . ' DH')
                ->description('Monthly Recurring Revenue')
                ->color('success'),
            Stat::make('Invoices Paid (This Month)', number_format(Invoice::where('status', 'paid')->whereMonth('created_at', now()->month)->sum('amount'), 2) . ' DH')
                ->description('Collected revenue')
                ->color('success'),
            Stat::make('Invoices Unpaid (Total)', number_format(Invoice::where('status', 'unpaid')->sum('amount'), 2) . ' DH')
                ->description('Total outstanding debt')
                ->color('danger'),
        ];
    }
}

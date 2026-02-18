<?php

namespace App\Filament\Syndic\Widgets;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\Expense;
use App\Models\Residence;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Illuminate\Support\Facades\Auth;

class StatsOverview extends BaseWidget
{
    use InteractsWithPageFilters;

    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $syndicId = Auth::user()->syndic_id;
        $residenceId = $this->filters['residence_id'] ?? null;

        $unpaidQuery = Invoice::where('syndic_id', $syndicId)->where('status', 'unpaid');
        $paymentQuery = Payment::where('syndic_id', $syndicId)->where('status', 'pending');
        // Assuming 'closed' and 'resolved' are final statuses. If ticket status unknown, assume 'open'/'new'/'in_progress' are active
        $ticketQuery = Ticket::where('syndic_id', $syndicId)->whereNotIn('status', ['closed', 'resolved']);
        $expenseQuery = Expense::where('syndic_id', $syndicId)->whereMonth('date', now()->month);
        $revenueQuery = Payment::where('syndic_id', $syndicId)->where('status', 'validated')->whereMonth('paid_at', now()->month);
        $residenceCount = Residence::where('syndic_id', $syndicId)->count();

        if ($residenceId) {
            $unpaidQuery->where('residence_id', $residenceId);
            $paymentQuery->whereHas('invoice', fn($q) => $q->where('residence_id', $residenceId));
            $ticketQuery->where('residence_id', $residenceId);
            $expenseQuery->where('residence_id', $residenceId);
            $revenueQuery->whereHas('invoice', fn($q) => $q->where('residence_id', $residenceId));
            $residenceCount = Residence::where('id', $residenceId)->count();
        }

        return [
            Stat::make('Unpaid Invoices', $unpaidQuery->count())
                ->description(number_format($unpaidQuery->sum('amount'), 2) . ' DH')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('danger'),
            Stat::make('Pending Payments', $paymentQuery->count())
                ->description('To be validated')
                ->color('warning'),
            Stat::make('Open Tickets', $ticketQuery->count())
                ->description('Active tickets')
                ->color('info'),
            Stat::make('Expenses (Month)', number_format($expenseQuery->sum('amount'), 2) . ' DH')
                ->description('This month'),
            Stat::make('Revenue (Month)', number_format($revenueQuery->sum('amount'), 2) . ' DH')
                ->description('Validated only')
                ->color('success'),
            Stat::make('Residences', $residenceCount)
                ->description('Managed buildings'),
        ];
    }
}

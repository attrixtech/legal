<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LegalCase;
use App\Models\Client;
use App\Models\Hearing;
use App\Models\Payment;
use App\Models\Invoice;
use App\Models\Expense;
use App\Models\Task;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->toDateString();
        $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
        $endOfMonth = Carbon::now()->endOfMonth()->toDateString();

        // Key Metrics
        $totalCases = LegalCase::count();
        $activeCases = LegalCase::whereNotIn('status', ['disposed', 'closed'])->count();
        $pendingCases = LegalCase::whereIn('status', ['pre_filing', 'active', 'hearing', 'evidence', 'arguments', 'order_reserved'])->count();
        $disposedCases = LegalCase::whereIn('status', ['disposed', 'closed'])->count();
        $totalClients = Client::count();

        // Hearings
        $todayHearings = Hearing::with(['legalCase.client'])
            ->whereDate('hearing_date', $today)
            ->orderBy('hearing_time', 'asc')
            ->get();

        $upcomingHearings = Hearing::with(['legalCase.client'])
            ->where('hearing_date', '>', $today)
            ->where('hearing_date', '<=', Carbon::today()->addDays(7)->toDateString())
            ->where('status', 'scheduled')
            ->orderBy('hearing_date', 'asc')
            ->orderBy('hearing_time', 'asc')
            ->limit(6)
            ->get();

        // Financials
        $monthCollections = Payment::where('status', 'completed')
            ->whereBetween('payment_date', [$startOfMonth, $endOfMonth])
            ->sum('amount');

        $monthExpenses = Expense::whereBetween('expense_date', [$startOfMonth, $endOfMonth])
            ->sum('amount');

        $monthNetIncome = $monthCollections - $monthExpenses;

        $pendingPayments = Invoice::with(['client', 'legalCase'])
            ->whereIn('status', ['unpaid', 'partially_paid'])
            ->orderBy('due_date', 'asc')
            ->limit(5)
            ->get();

        $totalPendingBalance = Invoice::whereIn('status', ['unpaid', 'partially_paid'])
            ->sum('balance_amount');

        // Tasks
        $pendingTasks = Task::with(['legalCase', 'assignedUser'])
            ->whereIn('status', ['pending', 'in_progress'])
            ->orderBy('due_date', 'asc')
            ->limit(5)
            ->get();

        // Recent Activities
        $recentActivities = ActivityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        // Monthly Financial Trend (Last 6 Months)
        $monthlyTrend = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $mStart = $month->copy()->startOfMonth()->toDateString();
            $mEnd = $month->copy()->endOfMonth()->toDateString();

            $income = (float) Payment::where('status', 'completed')
                ->whereBetween('payment_date', [$mStart, $mEnd])
                ->sum('amount');

            $exp = (float) Expense::whereBetween('expense_date', [$mStart, $mEnd])
                ->sum('amount');

            $monthlyTrend[] = [
                'month' => $month->format('M Y'),
                'income' => $income,
                'expense' => $exp,
                'profit' => $income - $exp,
            ];
        }

        // Cases by Category Breakdown
        $categoryBreakdown = DB::table('cases')
            ->leftJoin('case_categories', 'cases.case_category_id', '=', 'case_categories.id')
            ->select(
                DB::raw('COALESCE(case_categories.name, "Uncategorized") as category_name'),
                DB::raw('COALESCE(case_categories.color, "#64748b") as color'),
                DB::raw('count(cases.id) as case_count')
            )
            ->whereNull('cases.deleted_at')
            ->groupBy('category_name', 'color')
            ->orderByDesc('case_count')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'totalCases',
            'activeCases',
            'pendingCases',
            'disposedCases',
            'totalClients',
            'todayHearings',
            'upcomingHearings',
            'monthCollections',
            'monthExpenses',
            'monthNetIncome',
            'pendingPayments',
            'totalPendingBalance',
            'pendingTasks',
            'recentActivities',
            'monthlyTrend',
            'categoryBreakdown'
        ));
    }
}

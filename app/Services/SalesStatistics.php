<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderDetail;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

/**
 * Sales numbers for the admin dashboard and the report page.
 * Every month filter uses the full date range (year and month), never the month number alone.
 */
class SalesStatistics
{
    /** @return array{0: CarbonImmutable, 1: CarbonImmutable} */
    public static function thisMonth(): array
    {
        $now = CarbonImmutable::now();

        return [$now->startOfMonth(), $now->endOfMonth()];
    }

    /** @return array{0: CarbonImmutable, 1: CarbonImmutable} */
    public static function lastMonth(): array
    {
        $lastMonth = CarbonImmutable::now()->subMonthNoOverflow();

        return [$lastMonth->startOfMonth(), $lastMonth->endOfMonth()];
    }

    /** @param  array{0: CarbonInterface, 1: CarbonInterface}|null  $period  null means all time */
    public function orderCount(?array $period = null): int
    {
        return Order::when($period, fn ($query) => $query->whereBetween('created_at', $period))->count();
    }

    /** Money taken in: the sum of the order totals (subtotals with PPN). */
    public function revenue(?array $period = null): float
    {
        return (float) Order::when($period, fn ($query) => $query->whereBetween('created_at', $period))->sum('total');
    }

    /** Number of items sold: the sum of the quantities, not the number of order lines. */
    public function productsSold(?array $period = null): int
    {
        return (int) OrderDetail::when($period, fn ($query) => $query->whereBetween('created_at', $period))->sum('quantity');
    }

    /**
     * Change from the previous period in percent, for example 50.0 for "+50%".
     * When the previous period is 0 there is nothing to divide by: any sale counts as +100%.
     */
    public static function growth(float $current, float $previous): float
    {
        if ($previous == 0.0) {
            return $current > 0 ? 100.0 : 0.0;
        }

        return round(($current - $previous) / $previous * 100, 1);
    }

    /**
     * Orders per day for the last $days days, today included. Days without orders are 0.
     *
     * @return list<array{y: string, a: int}>
     */
    public function dailyOrders(int $days = 7): array
    {
        $start = CarbonImmutable::today()->subDays($days - 1);

        $counts = Order::where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupBy(DB::raw('DATE(created_at)'))
            ->pluck('total', 'day');

        return collect(range(0, $days - 1))
            ->map(function (int $offset) use ($start, $counts) {
                $day = $start->addDays($offset)->toDateString();

                return ['y' => $day, 'a' => (int) ($counts[$day] ?? 0)];
            })
            ->all();
    }
}

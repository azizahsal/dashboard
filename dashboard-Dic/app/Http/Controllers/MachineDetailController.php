<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class MachineDetailController extends Controller
{
    public function index(Request $request): View
    {
        return view('production.machine-detail', $this->buildPayload($request));
    }

    public function data(Request $request): JsonResponse
    {
        return response()->json($this->buildPayload($request));
    }

    private function buildPayload(Request $request): array
    {
        $year = (int) $request->input('year', 2026);
        $month = (int) $request->input('month', 11);
        $factory = (string) $request->input('factory', 'All Factories');

        $months = [
            1 => 'January',
            2 => 'February',
            3 => 'March',
            4 => 'April',
            5 => 'May',
            6 => 'June',
            7 => 'July',
            8 => 'August',
            9 => 'September',
            10 => 'October',
            11 => 'November',
            12 => 'December',
        ];

        $factories = ['All Factories'];
        if (Schema::hasTable('tb_production')) {
            $dbFactories = DB::table('tb_production')
                ->whereNotNull('Factory')
                ->whereRaw("TRIM(Factory) != ''")
                ->distinct()
                ->orderBy('Factory')
                ->pluck('Factory')
                ->all();

            if (!empty($dbFactories)) {
                $factories = array_merge($factories, $dbFactories);
            }
        }

        $machines = $this->resolveMachines($year, $month, $factory);

        $totalMachine = count($machines);
        $totalPlan = array_sum(array_column($machines, 'plan'));
        $totalActual = array_sum(array_column($machines, 'actual'));
        $persenTotal = $totalPlan > 0 ? round(($totalActual / $totalPlan) * 100, 1) : 0.0;

        return [
            'year' => $year,
            'month' => $month,
            'factory' => $factory,
            'years' => [2024, 2025, 2026, 2027],
            'months' => $months,
            'factories' => $factories,
            'summary' => [
                'total_machine' => $totalMachine,
                'total_plan' => $totalPlan,
                'total_actual' => $totalActual,
                'persen_total' => $persenTotal,
            ],
            'machines' => $machines,
        ];
    }

    private function resolveMachines(int $year, int $month, string $factory): array
    {
        if (!Schema::hasTable('tb_production')) {
            return [];
        }

        $rows = DB::table('tb_production')
            ->select([
                DB::raw("COALESCE(NULLIF(TRIM(MachineName), ''), 'Unknown Machine') as name"),
                DB::raw("COALESCE(NULLIF(TRIM(Factory), ''), 'Factory 1') as factory"),
                DB::raw('SUM(COALESCE(TargetQty, 0)) as total_plan'),
                DB::raw('SUM(COALESCE(ResultQty, 0)) as total_actual'),
            ])
            ->whereNotNull('ScheduleDate')
            ->whereYear('ScheduleDate', $year)
            ->whereMonth('ScheduleDate', $month)
            ->whereNotNull('MachineName')
            ->whereRaw("TRIM(MachineName) != ''")
            ->when($factory !== '' && $factory !== 'All Factories', function ($q) use ($factory) {
                $q->where('Factory', $factory);
            })
            ->groupBy('MachineName', 'Factory')
            ->orderBy('MachineName')
            ->get();

        if ($rows->isEmpty()) {
            return [];
        }

        return $rows->map(function ($row) {
            $plan = (float) ($row->total_plan ?? 0);
            $actual = (float) ($row->total_actual ?? 0);
            $rate = $plan > 0 ? round(($actual / $plan) * 100, 2) : 0.00;

            if ($rate >= 100.0) {
                $status = 'on_target';
                $badgeText = 'ON TARGET';
            } elseif ($rate >= 70.0) {
                $status = 'warning';
                $badgeText = 'WARNING';
            } else {
                $status = 'below_target';
                $badgeText = 'BELOW TARGET';
            }

            $formattedRate = ((float) $rate === (float) (int) $rate)
                ? (string) (int) $rate . '%'
                : number_format($rate, 2) . '%';

            return [
                'name' => (string) $row->name,
                'factory' => (string) $row->factory,
                'actual' => $actual,
                'plan' => $plan,
                'running_ratio' => $rate,
                'formatted_ratio' => $formattedRate,
                'bar_width' => min(100, max(0, $rate)),
                'status' => $status,
                'badge_text' => $badgeText,
            ];
        })->all();
    }
}
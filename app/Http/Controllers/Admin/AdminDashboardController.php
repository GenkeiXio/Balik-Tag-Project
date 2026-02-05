<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Item;
use App\Models\Admin;
use Illuminate\Support\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Basic stats
        $totalStudents = Student::count();
        $totalItems = Item::count();
        $lostItems = Item::where('status', 'lost')->count();
        $totalAdmins = Admin::where('status', 'active')->count();

        // Item status overview
        $itemStatus = [
            'registered' => Item::where('status','registered')->count(),
            'lost'       => Item::where('status','lost')->count(),
            'found'      => Item::where('status','found')->count(),
            'returned'   => Item::where('status','returned')->count(),
        ];

        // Chart Data
        $monthlyData = $this->getMonthlyData();
        $quarterlyData = $this->getQuarterlyData();
        $yearlyData = $this->getYearlyData();

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalItems',
            'lostItems',
            'totalAdmins',
            'itemStatus',
            'monthlyData',
            'quarterlyData',
            'yearlyData'
        ));
    }

    /**
     * Monthly report (for current month, each day)
     */
    private function getMonthlyData()
    {
        $month = now()->month;
        $year = now()->year;
        $statuses = ['registered','lost','found','returned'];
        $daysInMonth = Carbon::create($year, $month)->daysInMonth;

        $data = [];
        foreach ($statuses as $status) {
            $data[$status] = [];
            for($day=1; $day<=$daysInMonth; $day++){
                $data[$status][] = Item::where('status', $status)
                    ->whereYear('created_at', $year)
                    ->whereMonth('created_at', $month)
                    ->whereDay('created_at', $day)
                    ->count();
            }
        }

        return $data;
    }

    /**
     * Quarterly report (4 quarters)
     */
    private function getQuarterlyData()
    {
        $year = now()->year;
        $statuses = ['registered','lost','found','returned'];
        $data = [];

        foreach ($statuses as $status) {
            $data[$status] = [];
            for($q=1; $q<=4; $q++){
                $startMonth = ($q - 1) * 3 + 1;
                $endMonth = $startMonth + 2;
                $data[$status][] = Item::where('status', $status)
                    ->whereYear('created_at', $year)
                    ->whereMonth('created_at', '>=', $startMonth)
                    ->whereMonth('created_at', '<=', $endMonth)
                    ->count();
            }
        }

        return $data;
    }

    /**
     * Yearly report (Jan-Dec)
     */
    private function getYearlyData()
    {
        $year = now()->year;
        $statuses = ['registered','lost','found','returned'];
        $data = [];

        foreach ($statuses as $status) {
            $data[$status] = [];
            for($month=1; $month<=12; $month++){
                $data[$status][] = Item::where('status', $status)
                    ->whereYear('created_at', $year)
                    ->whereMonth('created_at', $month)
                    ->count();
            }
        }

        return $data;
    }
}

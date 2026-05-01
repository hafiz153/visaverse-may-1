<?php

namespace App\Http\Controllers\Admin;

use App\Exports\AnalyticsExport;
use App\Http\Controllers\Controller;
use App\Http\Traits\QueryTraits;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class AnalyticsController extends Controller
{
    use QueryTraits;

    public function dashboard()
    {
        // Logic for analytics dashboard
        $data['user'] = $this->getUser();
        $data['username'] = $this->getUserName();
        $data['todayRevenue'] = $this->getTodayRevenue();
        $data['weeklyRevenue'] = $this->getWeeklyRevenue();
        $data['monthlyRevenue'] = $this->getMonthlyRevenue();
        $data['totalRevenue'] = $this->getTotalRevenue();
        $data['topServices'] = $this->getTopPerformingServices();

        // dd($data);

        return view('admin.analytics.dashboard', $data);
    }

    public function reports()
    {
        // Logic for analytics reports
        $data['user'] = $this->getUser();
        $data['username'] = $this->getUserName();
        $data['todayRevenue'] = $this->getTodayRevenue();
        $data['weeklyRevenue'] = $this->getWeeklyRevenue();
        $data['monthlyRevenue'] = $this->getMonthlyRevenue();
        $data['totalRevenue'] = $this->getTotalRevenue();
        $data['topServices'] = $this->getTopPerformingServices();
        $data['earnings'] = $this->getEarnings();

        
        // dd($data);

        // Export data to Excel/CSV
        $fileName = 'analytics_report_' . date('Y-m-d') . '.xlsx';
        return Excel::download(new AnalyticsExport($data), $fileName);

        // return view('admin.analytics.reports');
    }

    public function earnings()
    {
        // Logic for analytics earnings
        $data['user'] = $this->getUser();
        $data['username'] = $this->getUserName();
        $data['earnings'] = $this->getEarnings();

        // dd($data);
        return view('admin.analytics.earnings', $data);
    }
}

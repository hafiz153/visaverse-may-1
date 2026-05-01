<?php

namespace App\Http\Traits;

use Auth;
use Bouncer;
use App\Models\Page;
use App\Models\User;
use App\Models\Service;
use App\Models\Categories;
use App\Models\Purchase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

trait QueryTraits
{
    /**
     * Get Current User Name
     *
     * @return void
     */
    public function getUserName()
    {
        $name = Auth::user()->name;
        return $name;
    }

    /**
     * Get User Permission
     *
     * @param [string] $role
     * @return void
     */
    public function getUserPermission($role)
    {
        $userId = Auth::id();
        $user = User::find($userId);
        $permission = Bouncer::is($user)->a($role);
        return $permission;
    }

    /**
     * Get User Details
     *
     * @return void
     */
    public function getUser()
    {
        $userId = Auth::id();
        $user = User::find($userId);
        return $user;
    }

    /**
     * Get User Id
     *
     * @return void
     */
    public function getUserId()
    {
        $userId = Auth::id();
        return $userId;
    }

    public function getTotalPages()
    {

        return Page::count();
    }


    public function getTotalUsers()
    {
        return User::count();
    }

    public function getTotalRCIC()
    {
        return User::where('type', 'rcic')->count();
    }

    /**
     * Get total revenue for today
     *
     * @return float
     */
    /**
     * Get total revenue for today
     *
     * @return float
     */
    public function getTodayRevenue()
    {
        return Purchase::join('services', 'purchases.services', '=', 'services.id')
        ->join('submissions', 'purchases.submission_id', '=', 'submissions.id')
            ->whereDate('purchases.created_at', now()->toDateString())
            ->sum(DB::raw('CAST((submissions.total - services.commission) AS DECIMAL(10,2))'));
    }

    /**
     * Get total revenue for current week
     *
     * @return float
     */
    public function getWeeklyRevenue()
    {
        return Purchase::join('services', 'purchases.services', '=', 'services.id')
            ->join('submissions', 'purchases.submission_id', '=', 'submissions.id')
            ->whereBetween('purchases.created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->sum(DB::raw('CAST((submissions.total - services.commission) AS DECIMAL(10,2))'));
    }


    /**
     * Get top 3 performing services based on purchase count
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getTopPerformingServices()
    {
        return Purchase::select(
            'services.name',
            'services.id',
            DB::raw('COUNT(*) as purchase_count'),
            DB::raw('SUM(submissions.total) as total_price')
        )
            ->join('services', 'purchases.services', '=', 'services.id')
            ->join('submissions', 'purchases.submission_id', '=', 'submissions.id')
            ->groupBy('services.id', 'services.name')
            ->orderBy('purchase_count', 'desc')
            ->limit(3)
            ->get();
    }




    public function getTotalAdmin()
    {
        return User::where('type', 'client')->count();
    }
    public function getTotalNormalUsers()
    {
        return User::where('type', '!=', 'client')->count();
    }
    public function getTotalServicePurchases()
    {
        return Purchase::count();
    }

    /**
     * Get total revenue for the current month
     *
     * @return float
     */
    public function getMonthlyRevenue()
    {
        $currentMonth = now()->month;
        $currentYear = now()->year;

        return Purchase::join('services', 'purchases.services', '=', 'services.id')
        ->join('submissions', 'purchases.submission_id', '=', 'submissions.id')
            ->whereMonth('purchases.created_at', $currentMonth)
            ->whereYear('purchases.created_at', $currentYear)
            ->sum(DB::raw('CAST((submissions.total - services.commission) AS DECIMAL(10,2))'));
    }

    /**
     * Get total revenue from all purchases
     *
     * @return float
     */
    public function getTotalRevenue()
    {
        return Purchase::join('services', 'purchases.services', '=', 'services.id')
        ->join('submissions', 'purchases.submission_id', '=', 'submissions.id')
            ->sum(DB::raw('CAST((submissions.total - services.commission) AS DECIMAL(10,2))'));
    }

    /**
     * Get total earnings from all purchases
     *
     * @return float
     */
    public function getEarnings()
    {
        return Purchase::join('services', 'purchases.services', '=', 'services.id')
            ->join('submissions', 'purchases.submission_id', '=', 'submissions.id')
            ->with('rcic:id,name', 'servicess', 'submissions')
            ->select('purchases.*', 'submissions.total', 'services.commission')
            ->get();
    }

    /**
     * Get total number of pending RCIC approvals
     * 
     * @return int
     */
    public function getPendingRCICApprovals()
    {
        return Purchase::where('status', 'pending')->count();
    }

    /**
     * Get total number of ongoing RCIC applications
     *
     * @return int
     */
    public function getOngoingRCICApplications()
    {
        return Purchase::whereNotIn('status', ['Completed', 'Rejected', 'Cancelled'])
            ->count();
    }

    /**
     * Get total number of form submissions
     *
     * @return int
     */
    public function getTotalFormSubmissions()
    {
        return Purchase::whereNotNull('formurl')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
    }

    /**
     * Get total number of consultations for today
     *
     * @return int
     */
    public function getConsultationsToday()
    {
        return Purchase::whereRaw("DATE(JSON_UNQUOTE(JSON_EXTRACT(meeting_time, '$.consultant_time'))) = ?", [now()->toDateString()])
            ->count();
    }



    public function getTotalCategories()
    {
        return Categories::count();
    }

    /**
     * @param $text
     * @return string
     */
    public function slugify($text): string
    {
        // replace non letter or digits by -
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);

        // transliterate
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);

        // remove unwanted characters
        $text = preg_replace('~[^-\w]+~', '', $text);

        // trim
        $text = trim($text, '-');

        // remove duplicate -
        $text = preg_replace('~-+~', '-', $text);

        // lowercase
        $text = strtolower($text);

        if (empty($text)) {
            return 'n-a';
        }

        return $text;
    }


    /**
     * Generate a unique file name for the file being uploaded.
     *
     * @param UploadedFile $file
     * @param string $path
     * @return string
     */
    protected function generateUniqueFileName($file, $path)
    {
        $originalName = $file->getClientOriginalName();
        $filename = pathinfo($originalName, PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();

        $i = 1;
        $newFileName = $originalName;
        while (Storage::exists($path . '/' . $newFileName)) {
            $newFileName = $filename . $i . '.' . $extension;
            $i++;
        }

        return $newFileName;
    }
}

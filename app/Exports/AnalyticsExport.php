<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Illuminate\Support\Collection;

class AnalyticsExport implements FromCollection, WithHeadings, WithMapping, WithEvents
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Return the collection of data.
     *
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $rows = new Collection();

        // Extract user and revenue data
        $username = $this->data['username'];
        $todayRevenue = $this->data['todayRevenue'];
        $weeklyRevenue = $this->data['weeklyRevenue'];
        $monthlyRevenue = $this->data['monthlyRevenue'];
        $totalRevenue = $this->data['totalRevenue'];

        // Add revenue title and rows
        $rows->push([
            'revenue' => 'Revenue Summary',
            'service_id' => null,
            'service_name' => null,
            'purchase_count' => null,
            'service_total_price_revenue' => null,
        ]);

        $rows->push([
            'revenue' => 'Today Revenue',
            'service_id' => null,
            'service_name' => null,
            'purchase_count' => null,
            'service_total_price_revenue' => number_format($todayRevenue, 2),
        ]);

        $rows->push([
            'revenue' => 'Weekly Revenue',
            'service_id' => null,
            'service_name' => null,
            'purchase_count' => null,
            'service_total_price_revenue' => number_format($weeklyRevenue, 2),
        ]);

        $rows->push([
            'revenue' => 'Monthly Revenue',
            'service_id' => null,
            'service_name' => null,
            'purchase_count' => null,
            'service_total_price_revenue' => number_format($monthlyRevenue, 2),
        ]);

        $rows->push([
            'revenue' => 'Total Revenue',
            'service_id' => null,
            'service_name' => null,
            'purchase_count' => null,
            'service_total_price_revenue' => number_format($totalRevenue, 2),
        ]);

        // Add empty rows for separation
        $rows->push(['revenue' => null, 'service_id' => null, 'service_name' => null, 'purchase_count' => null, 'service_total_price_revenue' => null]);
        $rows->push(['revenue' => null, 'service_id' => null, 'service_name' => null, 'purchase_count' => null, 'service_total_price_revenue' => null]);

        // Add service data title and rows
        $rows->push([
            'revenue' => 'Top Services',
            'service_id' => null,
            'service_name' => null,
            'purchase_count' => null,
            'service_total_price_revenue' => null,
        ]);

        // Process top services
        $topServices = $this->data['topServices'] ?? collect([]);
        foreach ($topServices as $service) {
            $rows->push([
                'revenue' => $username,
                'service_id' => $service->id,
                'service_name' => $service->name,
                'purchase_count' => $service->purchase_count,
                'service_total_price_revenue' => $service->total_price,
            ]);
        }

        return $rows;
    }

    /**
     * Define the headings for the Excel sheet.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'Revenue',
            'Service ID',
            'Service Name',
            'Purchase Count',
            'Service Total Price Revenue',
        ];
    }

    /**
     * Map the data for each row.
     *
     * @param mixed $row
     * @return array
     */
    public function map($row): array
    {
        return [
            $row['revenue'],
            $row['service_id'],
            $row['service_name'],
            $row['purchase_count'],
            $row['service_total_price_revenue'] ? number_format($row['service_total_price_revenue'], 2) : null,
        ];
    }

    /**
     * Register events to format the Excel sheet.
     *
     * @return array
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                // Get the highest row with data
                $highestRow = $event->sheet->getHighestRow();
                $highestColumn = 'E'; // Based on 5 columns (A to E)

                // Bold the header row
                $event->sheet->getStyle('A1:' . $highestColumn . '1')->getFont()->setBold(true);

                // Bold the revenue title and labels
                $event->sheet->getStyle('A2:A6')->getFont()->setBold(true);

                // Apply background color to revenue section (light gray)
                $event->sheet->getStyle('A2:E6')->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('FFF0F0F0');

                // Apply borders to revenue section
                $event->sheet->getStyle('A2:E6')->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => 'FF000000'],
                        ],
                    ],
                ]);

                // Bold the service data title
                $event->sheet->getStyle('A8')->getFont()->setBold(true);

                // Apply styling to service data rows (starting from row 9)
                $serviceStartRow = 9;
                if ($highestRow >= $serviceStartRow) {
                    $event->sheet->getStyle('A' . $serviceStartRow . ':' . $highestColumn . $highestRow)->getFont()->setBold(true);
                    $event->sheet->getStyle('A' . $serviceStartRow . ':' . $highestColumn . $highestRow)->getFill()
                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setARGB('FFDFF0D8'); // Light green background
                    $event->sheet->getStyle('A' . $serviceStartRow . ':' . $highestColumn . $highestRow)->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                'color' => ['argb' => 'FF000000'],
                            ],
                        ],
                    ]);
                }

                // Set column widths
                $event->sheet->getColumnDimension('A')->setWidth(20);
                $event->sheet->getColumnDimension('B')->setWidth(12);
                $event->sheet->getColumnDimension('C')->setWidth(30);
                $event->sheet->getColumnDimension('D')->setWidth(15);
                $event->sheet->getColumnDimension('E')->setWidth(25);

                // Freeze the header row
                $event->sheet->freezePane('A2');
            },
        ];
    }
}
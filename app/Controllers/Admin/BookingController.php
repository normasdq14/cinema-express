<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\BookingService;

class BookingController extends BaseController
{
    protected BookingService $bookingService;

    public function __construct()
    {
        $this->bookingService = new BookingService();
    }

    public function index()
    {
        $filters = [
            'search' => $this->request->getGet('search'),
            'status' => $this->request->getGet('status'),
            'date'   => $this->request->getGet('date'),
        ];

        $perPage = 15;
        $bookings = $this->bookingService->getAllBookings($filters, $perPage);
        // Retrieve pager directly from the BookingModel class after paginate() is called
        $pager = model(\App\Models\BookingModel::class)->pager;

        return view('admin/bookings/index', [
            'title'       => 'Booking Management',
            'breadcrumbs' => ['Bookings' => '#'],
            'bookings'    => $bookings,
            'pager'       => $pager,
            'filters'     => $filters,
        ]);
    }

    public function show($id)
    {
        try {
            $booking = $this->bookingService->getBookingDetailById((int)$id);
            
            // Get audit logs for this booking
            $db = \Config\Database::connect();
            $logs = $db->table('audit_logs')
                       ->select('audit_logs.*, users.name as admin_name')
                       ->join('users', 'users.id = audit_logs.user_id', 'left')
                       ->where('module', 'bookings')
                       ->where('record_id', $id)
                       ->orderBy('created_at', 'DESC')
                       ->get()->getResult();

            $headerActions = '
            <a href="'.base_url('admin/bookings').'" class="inline-flex items-center gap-2 bg-card hover:bg-zinc-700 border border-zinc-700 text-zinc-400 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                <i class="fa-solid fa-arrow-left"></i> Back
            </a>
            ';

            return view('admin/bookings/show', [
                'title'          => 'Booking Details',
                'breadcrumbs'    => ['Bookings' => base_url('admin/bookings'), 'Details' => '#'],
                'header_actions' => $headerActions,
                'booking'        => $booking,
                'logs'           => $logs,
            ]);
        } catch (\Exception $e) {
            return redirect()->to(base_url('admin/bookings'))->with('error', $e->getMessage());
        }
    }

    public function updateStatus($id)
    {
        $status = $this->request->getPost('status');
        $validStatuses = ['pending', 'paid', 'approved', 'rejected', 'cancelled', 'expired'];
        
        if (!in_array($status, $validStatuses)) {
            return redirect()->back()->with('error', 'Invalid status.');
        }

        try {
            $adminId = session()->get('userId');
            $this->bookingService->updateStatus((int)$id, $status, $adminId);
            return redirect()->back()->with('success', 'Booking status updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Export all filtered bookings as a downloadable CSV file.
     */
    public function exportCsv()
    {
        $filters = [
            'search' => $this->request->getGet('search'),
            'status' => $this->request->getGet('status'),
            'date'   => $this->request->getGet('date'),
        ];

        // Fetch all (no pagination) for export
        $bookings = $this->bookingService->getAllBookings($filters, 99999);

        $filename = 'bookings_export_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        // UTF-8 BOM so Excel opens it correctly
        fputs($output, "\xEF\xBB\xBF");

        // Header row
        fputcsv($output, [
            'Booking Code', 'Customer Name', 'Customer Email',
            'Movie', 'Cinema', 'Show Date', 'Start Time',
            'Total Tickets', 'Total Price (Rp)', 'Discount (Rp)', 'Final Amount (Rp)',
            'Status', 'Booked At'
        ]);

        foreach ($bookings as $b) {
            fputcsv($output, [
                $b->booking_code,
                $b->user_name,
                $b->user_email,
                $b->movie_title,
                $b->cinema_name ?? '-',
                $b->show_date ?? '-',
                isset($b->start_time) ? date('H:i', strtotime($b->start_time)) : '-',
                $b->total_tickets,
                $b->total_price,
                $b->discount_amount ?? 0,
                $b->final_amount,
                strtoupper($b->status),
                date('d/m/Y H:i', strtotime($b->created_at))
            ]);
        }

        fclose($output);
        exit;
    }

    /**
     * Export a PDF summary report of filtered bookings.
     */
    public function exportPdf()
    {
        $filters = [
            'search' => $this->request->getGet('search'),
            'status' => $this->request->getGet('status'),
            'date'   => $this->request->getGet('date'),
        ];

        $bookings = $this->bookingService->getAllBookings($filters, 99999);

        // Calculate summary stats
        $totalRevenue  = array_sum(array_map(fn($b) => $b->final_amount, $bookings));
        $totalTickets  = array_sum(array_map(fn($b) => $b->total_tickets, $bookings));
        $totalBookings = count($bookings);

        $html = view('admin/bookings/export_pdf', [
            'bookings'      => $bookings,
            'filters'       => $filters,
            'totalRevenue'  => $totalRevenue,
            'totalTickets'  => $totalTickets,
            'totalBookings' => $totalBookings,
            'generatedAt'   => date('d M Y, H:i'),
        ]);

        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $filename = 'bookings_report_' . date('Ymd_His') . '.pdf';

        return service('response')
            ->setContentType('application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($dompdf->output());
    }
}

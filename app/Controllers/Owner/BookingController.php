<?php

namespace App\Controllers\Owner;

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

        return view('owner/bookings/index', [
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

            return view('owner/bookings/show', [
                'title'       => 'Booking Details',
                'breadcrumbs' => ['Bookings' => base_url('owner/bookings'), 'Details' => '#'],
                'booking'     => $booking,
                'logs'        => $logs,
            ]);
        } catch (\Exception $e) {
            return redirect()->to(base_url('owner/bookings'))->with('error', $e->getMessage());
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
}

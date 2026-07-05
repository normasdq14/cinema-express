<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Services\VoucherService;

class VoucherController extends BaseController
{
    public function index()
    {
        $userId = session()->get('userId');
        if (!$userId) return redirect()->to(base_url('login'));

        $voucherService = new VoucherService();
        $myVouchers = $voucherService->getUserClaimedVouchers($userId);

        $available = [];
        $history = [];
        
        $today = date('Y-m-d');
        foreach ($myVouchers as $v) {
            if ($v->is_used == 0 && $today <= $v->end_date) {
                $available[] = $v;
            } else {
                $history[] = $v;
            }
        }

        return view('customer/vouchers/index', [
            'available' => $available,
            'history'   => $history
        ]);
    }

    public function claim()
    {
        $userId = session()->get('userId');
        if (!$userId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Silakan login terlebih dahulu.']);
        }

        $voucherId = (int) $this->request->getPost('voucher_id');
        $voucherService = new VoucherService();

        try {
            $voucherService->claimVoucher($voucherId, $userId);
            return $this->response->setJSON(['success' => true, 'message' => 'Voucher berhasil diklaim! Cek di menu My Vouchers.']);
        } catch (\Exception $e) {
            return $this->response->setJSON(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}

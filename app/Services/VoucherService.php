<?php

namespace App\Services;

use App\Repositories\VoucherRepository;

class VoucherService extends BaseService
{
    protected VoucherRepository $voucherRepo;

    public function __construct()
    {
        parent::__construct();
        $this->voucherRepo = new VoucherRepository();
    }

    public function getAllVouchers(array $filters = [], int $perPage = 15)
    {
        return $this->voucherRepo->getAllVouchers($filters, $perPage);
    }

    public function getVoucherDetail(int $id)
    {
        $voucher = $this->voucherRepo->findById($id);
        if (!$voucher) throw new \Exception("Voucher not found.");
        return $voucher;
    }

    public function createVoucher(array $data): int
    {
        $code = strtoupper(trim($data['code']));
        
        // Business logic validation for percentage value
        if ($data['type'] === 'percentage' && $data['value'] > 100) {
            throw new \Exception("Percentage value cannot exceed 100%.");
        }

        return $this->voucherRepo->create([
            'code'           => $code,
            'type'           => $data['type'],
            'discount_value' => $data['discount_value'],
            'max_discount'   => empty($data['max_discount']) ? null : $data['max_discount'],
            'min_purchase'   => empty($data['min_purchase']) ? 0 : $data['min_purchase'],
            'usage_limit'    => $data['quota'],
            'start_date'     => date('Y-m-d', strtotime($data['start_date'])),
            'end_date'       => date('Y-m-d', strtotime($data['end_date'])),
        ]);
    }

    public function updateVoucher(int $id, array $data): bool
    {
        $code = strtoupper(trim($data['code']));

        if ($data['type'] === 'percentage' && $data['value'] > 100) {
            throw new \Exception("Percentage value cannot exceed 100%.");
        }

        return $this->voucherRepo->update($id, [
            'code'           => $code,
            'type'           => $data['type'],
            'discount_value' => $data['discount_value'],
            'max_discount'   => empty($data['max_discount']) ? null : $data['max_discount'],
            'min_purchase'   => empty($data['min_purchase']) ? 0 : $data['min_purchase'],
            'usage_limit'    => $data['quota'],
            'start_date'     => date('Y-m-d', strtotime($data['start_date'])),
            'end_date'       => date('Y-m-d', strtotime($data['end_date'])),
        ]);
    }

    public function deleteVoucher(int $id): bool
    {
        return (bool) $this->voucherRepo->softDelete($id);
    }
    
    // Logic for frontend checking voucher validity
    public function checkVoucherValidity(string $code, float $purchaseAmount)
    {
        $voucher = $this->voucherRepo->findByCode($code);
        
        if (!$voucher) {
            throw new \Exception("Invalid voucher code.");
        }
        


        $now = date('Y-m-d H:i:s');
        if ($now < $voucher->start_date || $now > $voucher->end_date) {
             throw new \Exception("Voucher is expired or not yet valid.");
        }

        $usedCount = \Config\Database::connect()->table('voucher_usages')->where('voucher_id', $voucher->id)->countAllResults();
        if ($usedCount >= $voucher->usage_limit) {
            throw new \Exception("Voucher quota has been reached.");
        }

        if ($purchaseAmount < $voucher->min_purchase) {
             throw new \Exception("Minimum purchase amount not met for this voucher. (Min: Rp " . number_format($voucher->min_purchase, 0, ',', '.') . ")");
        }

        // Calculate discount
        $discountAmount = 0;
        if ($voucher->type === 'nominal') {
            $discountAmount = $voucher->discount_value;
        } else if ($voucher->type === 'percentage') {
            $discountAmount = ($voucher->discount_value / 100) * $purchaseAmount;
            if ($voucher->max_discount !== null && $discountAmount > $voucher->max_discount) {
                $discountAmount = $voucher->max_discount;
            }
        }

        return [
            'voucher' => $voucher,
            'discount_amount' => $discountAmount,
            'final_price' => max(0, $purchaseAmount - $discountAmount)
        ];
    }

    public function getPager()
    {
        return model(\App\Models\VoucherModel::class)->pager;
    }
}

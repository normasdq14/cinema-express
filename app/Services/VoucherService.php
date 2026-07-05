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

    public function getUserClaimedVouchers(int $userId): array
    {
        return $this->voucherRepo->getUserClaimedVouchers($userId);
    }

    public function claimVoucher(int $voucherId, int $userId): bool
    {
        $voucher = $this->getVoucherDetail($voucherId);
        
        if (isset($voucher->status) && $voucher->status === 'inactive') {
            throw new \Exception("Voucher ini sedang tidak aktif.");
        }

        $today = date('Y-m-d');
        if ($today > $voucher->end_date) {
            throw new \Exception("Voucher sudah kedaluwarsa.");
        }

        if ($voucher->voucher_type !== 'claim_required') {
            throw new \Exception("Voucher ini tidak perlu diklaim.");
        }

        if ($this->voucherRepo->hasUserClaimed($voucherId, $userId)) {
            throw new \Exception("Anda sudah mengklaim voucher ini.");
        }

        if (!empty($voucher->claim_limit)) {
            $globalClaims = $this->voucherRepo->countGlobalClaims($voucherId);
            if ($globalClaims >= $voucher->claim_limit) {
                throw new \Exception("Kuota klaim voucher ini telah habis.");
            }
        }

        return $this->voucherRepo->claimVoucher($voucherId, $userId);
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

    /**
     * Get voucher detail along with full usage history (for admin detail page).
     */
    public function getVoucherWithHistory(int $id): array
    {
        $voucher = $this->voucherRepo->findById($id);
        if (!$voucher) {
            throw new \Exception("Voucher not found.");
        }

        $history = $this->voucherRepo->getUsageHistory($id);
        $totalClaimed = $this->voucherRepo->countGlobalClaims($id);

        $voucher->total_claimed = $totalClaimed;

        return [
            'voucher' => $voucher,
            'history' => $history,
        ];
    }

    public function createVoucher(array $data)
    {
        $code = strtoupper(trim($data['code']));

        if ($data['type'] === 'percentage' && $data['discount_value'] > 100) {
            throw new \Exception("Percentage value cannot exceed 100%.");
        }
        $validDays = isset($data['valid_days']) && is_array($data['valid_days']) ? json_encode($data['valid_days']) : null;
        
        $insertData = [
            'code'               => strtoupper($data['code']),
            'status'             => $data['status'] ?? 'active',
            'voucher_type'       => $data['voucher_type'] ?? 'public_code',
            'type'               => $data['type'],
            'discount_value'     => $data['discount_value'],
            'max_discount'       => !empty($data['max_discount']) ? $data['max_discount'] : null,
            'min_purchase'       => !empty($data['min_purchase']) ? $data['min_purchase'] : null,
            'usage_limit'        => !empty($data['usage_limit']) ? $data['usage_limit'] : null,
            'claim_limit'        => !empty($data['claim_limit']) ? $data['claim_limit'] : null,
            'usage_per_user'     => !empty($data['usage_per_user']) ? $data['usage_per_user'] : null,
            'first_booking_only' => !empty($data['first_booking_only']) ? 1 : 0,
            'valid_days'         => $validDays,
            'movie_id'           => !empty($data['movie_id']) ? $data['movie_id'] : null,
            'cinema_id'          => !empty($data['cinema_id']) ? $data['cinema_id'] : null,
            'start_date'         => date('Y-m-d H:i:s', strtotime($data['start_date'])),
            'end_date'           => date('Y-m-d H:i:s', strtotime($data['end_date'])),
        ];

        return $this->voucherRepo->create($insertData);
    }

    public function updateVoucher(int $id, array $data)
    {
        $validDays = isset($data['valid_days']) && is_array($data['valid_days']) ? json_encode($data['valid_days']) : null;

        $updateData = [
            'code'               => strtoupper($data['code']),
            'status'             => $data['status'] ?? 'active',
            'voucher_type'       => $data['voucher_type'] ?? 'public_code',
            'type'               => $data['type'],
            'discount_value'     => $data['discount_value'],
            'max_discount'       => !empty($data['max_discount']) ? $data['max_discount'] : null,
            'min_purchase'       => !empty($data['min_purchase']) ? $data['min_purchase'] : null,
            'usage_limit'        => !empty($data['usage_limit']) ? $data['usage_limit'] : null,
            'claim_limit'        => !empty($data['claim_limit']) ? $data['claim_limit'] : null,
            'usage_per_user'     => !empty($data['usage_per_user']) ? $data['usage_per_user'] : null,
            'first_booking_only' => !empty($data['first_booking_only']) ? 1 : 0,
            'valid_days'         => $validDays,
            'movie_id'           => !empty($data['movie_id']) ? $data['movie_id'] : null,
            'start_date'         => date('Y-m-d H:i:s', strtotime($data['start_date'])),
            'end_date'           => date('Y-m-d H:i:s', strtotime($data['end_date'])),
        ];
        
        if (array_key_exists('cinema_id', $data)) {
            $updateData['cinema_id'] = $data['cinema_id'] ?: null;
        }

        return $this->voucherRepo->update($id, $updateData);
    }

    public function deleteVoucher(int $id): bool
    {
        return (bool) $this->voucherRepo->softDelete($id);
    }

    /**
     * Core voucher validation — applied on BOTH the API check AND server-side booking process.
     *
     * All validations happen server-side so they cannot be bypassed from the client.
     *
     * @param string   $code          Voucher code
     * @param float    $purchaseAmount Total purchase amount (before discount)
     * @param int|null $userId        ID of the authenticated user (required for per-user checks)
     * @param int|null $movieId       ID of the movie being booked (required for movie restriction)
     *
     * @throws \Exception With a clear, human-readable message for each failure reason
     */
    public function checkVoucherValidity(string $code, float $purchaseAmount, ?int $userId = null, ?int $movieId = null): array
    {
        // 1. Voucher must exist
        $voucher = $this->voucherRepo->findByCode($code);
        if (!$voucher) {
            throw new \Exception("Kode voucher tidak valid.");
        }

        // 2. Voucher must be active (status check)
        if (isset($voucher->status) && $voucher->status === 'inactive') {
            throw new \Exception("Voucher ini sedang tidak aktif.");
        }

        // 3. Date range validity
        $today = date('Y-m-d');
        if ($today < $voucher->start_date || $today > $voucher->end_date) {
            throw new \Exception("Voucher sudah kedaluwarsa atau belum berlaku.");
        }

        // 4. Global usage_limit check
        if (!empty($voucher->usage_limit)) {
            $globalUsage = $this->voucherRepo->countGlobalUsage($voucher->id);
            if ($globalUsage >= $voucher->usage_limit) {
                throw new \Exception("Kuota penggunaan voucher ini telah habis.");
            }
        }

        // 4.1. Claim Required check
        if ($voucher->voucher_type === 'claim_required') {
            if ($userId === null) {
                throw new \Exception("Voucher ini memerlukan login untuk digunakan.");
            }
            if (!$this->voucherRepo->hasUserClaimed($voucher->id, $userId)) {
                throw new \Exception("Anda belum mengklaim voucher ini.");
            }
            // Check if already used in user_claimed_vouchers
            // We can fetch the claimed record to check is_used
            $db = \Config\Database::connect();
            $claimRecord = $db->table('user_claimed_vouchers')
                              ->where('voucher_id', $voucher->id)
                              ->where('user_id', $userId)
                              ->where('deleted_at', null)
                              ->get();
            $claimRecord = $claimRecord ? $claimRecord->getRow() : null;
            if ($claimRecord && $claimRecord->is_used == 1) {
                throw new \Exception("Voucher ini sudah Anda gunakan.");
            }
        }

        // 5. Minimum purchase check
        if (!empty($voucher->min_purchase) && $purchaseAmount < $voucher->min_purchase) {
            throw new \Exception("Minimum pembelian untuk voucher ini adalah Rp " . number_format($voucher->min_purchase, 0, ',', '.') . ".");
        }

        // === Per-user validations (require userId) ===
        if ($userId !== null) {

            // 6. Per-user usage limit
            if (!empty($voucher->usage_per_user)) {
                $userUsageCount = $this->voucherRepo->countUsageByUser($voucher->id, $userId);
                if ($userUsageCount >= $voucher->usage_per_user) {
                    if ($voucher->usage_per_user == 1) {
                        throw new \Exception("Voucher ini sudah pernah Anda gunakan.");
                    }
                    throw new \Exception("Anda telah mencapai batas penggunaan voucher ini ({$voucher->usage_per_user}x).");
                }
            }

            // 7. First booking only
            if (!empty($voucher->first_booking_only)) {
                $bookingCount = $this->voucherRepo->countUserBookings($userId);
                if ($bookingCount > 0) {
                    throw new \Exception("Voucher ini hanya berlaku untuk pembelian pertama Anda.");
                }
            }
        }

        // 8. Valid days check (JSON array of day abbreviations e.g. ["Mon","Tue","Sat"])
        if (!empty($voucher->valid_days)) {
            $validDays = json_decode($voucher->valid_days, true);
            if (is_array($validDays) && !empty($validDays)) {
                $todayAbbr = date('D'); // e.g. "Mon", "Tue"
                if (!in_array($todayAbbr, $validDays)) {
                    $dayNames = [
                        'Mon' => 'Senin', 'Tue' => 'Selasa', 'Wed' => 'Rabu',
                        'Thu' => 'Kamis', 'Fri' => 'Jumat', 'Sat' => 'Sabtu', 'Sun' => 'Minggu'
                    ];
                    $readableDays = implode(', ', array_map(fn($d) => $dayNames[$d] ?? $d, $validDays));
                    throw new \Exception("Voucher ini hanya berlaku di hari: {$readableDays}.");
                }
            }
        }

        // 9. Movie-specific restriction
        if (!empty($voucher->movie_id) && $movieId !== null) {
            if ((int)$voucher->movie_id !== (int)$movieId) {
                throw new \Exception("Voucher ini hanya berlaku untuk film tertentu.");
            }
        }

        // === Calculate discount ===
        $discountAmount = 0;
        if ($voucher->type === 'nominal') {
            $discountAmount = (float)$voucher->discount_value;
        } elseif ($voucher->type === 'percentage') {
            $discountAmount = ((float)$voucher->discount_value / 100) * $purchaseAmount;
            if (!empty($voucher->max_discount) && $discountAmount > $voucher->max_discount) {
                $discountAmount = (float)$voucher->max_discount;
            }
        }

        return [
            'voucher'         => $voucher,
            'discount_amount' => $discountAmount,
            'final_price'     => max(0, $purchaseAmount - $discountAmount),
        ];
    }

    public function getPager()
    {
        return model(\App\Models\VoucherModel::class)->pager;
    }
}

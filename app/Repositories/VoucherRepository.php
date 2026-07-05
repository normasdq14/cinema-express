<?php

namespace App\Repositories;

use App\Models\VoucherModel;

class VoucherRepository extends ScopedRepository
{
    public function __construct()
    {
        $this->model = new VoucherModel();
    }

    public function getAllVouchers(array $filters = [], int $perPage = 15)
    {
        $builder = $this->model->select('vouchers.*, (SELECT COUNT(id) FROM voucher_usages WHERE voucher_id = vouchers.id) as used_count');

        if (!empty($filters['search'])) {
            $builder = $builder->like('code', $filters['search']);
        }

        if (!empty($filters['status'])) {
            $builder = $builder->where('status', $filters['status']);
        }

        return $builder->orderBy('id', 'DESC')->paginate($perPage, 'default');
    }

    public function findByCode(string $code)
    {
        return $this->model->where('code', strtoupper($code))->first();
    }

    /**
     * Count how many times a specific user has used a specific voucher.
     * Uses the voucher_usages table (already exists in the database).
     */
    public function countUsageByUser(int $voucherId, int $userId): int
    {
        return (int) \Config\Database::connect()
            ->table('voucher_usages')
            ->where('voucher_id', $voucherId)
            ->where('user_id', $userId)
            ->countAllResults();
    }

    /**
     * Count total global usages of a voucher from voucher_usages.
     * FIX: The old incrementUsage() was trying to update a non-existent `used_count`
     *      column. All usage counting is now done via the voucher_usages table.
     */
    public function countGlobalUsage(int $voucherId): int
    {
        return (int) \Config\Database::connect()
            ->table('voucher_usages')
            ->where('voucher_id', $voucherId)
            ->countAllResults();
    }

    /**
     * Count how many completed bookings a user has ever made.
     * Used for the first_booking_only restriction.
     */
    public function countUserBookings(int $userId): int
    {
        return (int) \Config\Database::connect()
            ->table('bookings')
            ->where('user_id', $userId)
            ->whereNotIn('status', ['cancelled', 'expired'])
            ->where('deleted_at', null)
            ->countAllResults();
    }

    /**
     * Record a voucher usage into the voucher_usages table.
     * Called after a booking is successfully created.
     */
    public function recordUsage(int $voucherId, int $userId, int $bookingId, float $discountApplied): bool
    {
        $now = date('Y-m-d H:i:s');
        $db = \Config\Database::connect();
        $db->table('voucher_usages')
            ->insert([
                'voucher_id'       => $voucherId,
                'user_id'          => $userId,
                'booking_id'       => $bookingId,
                'discount_applied' => $discountApplied,
                'created_at'       => $now,
                'updated_at'       => $now,
            ]);

        // If this voucher was claimed by this user, mark it as used
        $this->updateClaimAsUsed($voucherId, $userId, $bookingId);

        return true;
    }

    /**
     * Get the full usage history for a voucher (for admin detail page).
     * Joins users, bookings, movies to show rich detail.
     */
    public function getUsageHistory(int $voucherId): array
    {
        return \Config\Database::connect()
            ->table('voucher_usages vu')
            ->select('vu.id, vu.discount_applied, vu.created_at as used_at,
                      u.name as user_name, u.email as user_email,
                      b.booking_code, b.status as booking_status,
                      m.title as movie_title,
                      (SELECT claimed_at FROM user_claimed_vouchers ucv WHERE ucv.user_id = vu.user_id AND ucv.voucher_id = vu.voucher_id LIMIT 1) as claimed_at')
            ->join('users u',    'u.id = vu.user_id',    'left')
            ->join('bookings b', 'b.id = vu.booking_id', 'left')
            ->join('schedules s', 's.id = b.schedule_id', 'left')
            ->join('movies m',   'm.id = s.movie_id',    'left')
            ->where('vu.voucher_id', $voucherId)
            ->where('vu.deleted_at', null)
            ->orderBy('vu.created_at', 'DESC')
            ->get()
            ->getResult();
    }

    /**
     * CLAIM SYSTEM METHODS
     */

    public function countGlobalClaims(int $voucherId): int
    {
        return (int) \Config\Database::connect()
            ->table('user_claimed_vouchers')
            ->where('voucher_id', $voucherId)
            ->where('deleted_at', null)
            ->countAllResults();
    }

    public function hasUserClaimed(int $voucherId, int $userId): bool
    {
        $count = \Config\Database::connect()
            ->table('user_claimed_vouchers')
            ->where('voucher_id', $voucherId)
            ->where('user_id', $userId)
            ->where('deleted_at', null)
            ->countAllResults();
        return $count > 0;
    }

    public function claimVoucher(int $voucherId, int $userId): bool
    {
        $now = date('Y-m-d H:i:s');
        return \Config\Database::connect()
            ->table('user_claimed_vouchers')
            ->insert([
                'user_id'    => $userId,
                'voucher_id' => $voucherId,
                'is_used'    => 0,
                'claimed_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
    }

    public function getUserClaimedVouchers(int $userId): array
    {
        return \Config\Database::connect()
            ->table('user_claimed_vouchers ucv')
            ->select('ucv.*, v.code, v.type, v.discount_value, v.max_discount, v.min_purchase, v.start_date, v.end_date, v.movie_id')
            ->join('vouchers v', 'v.id = ucv.voucher_id')
            ->where('ucv.user_id', $userId)
            ->where('ucv.deleted_at', null)
            ->where('v.deleted_at', null)
            ->orderBy('ucv.claimed_at', 'DESC')
            ->get()
            ->getResult();
    }

    public function updateClaimAsUsed(int $voucherId, int $userId, int $bookingId): bool
    {
        return \Config\Database::connect()
            ->table('user_claimed_vouchers')
            ->where('voucher_id', $voucherId)
            ->where('user_id', $userId)
            ->where('is_used', 0)
            ->where('deleted_at', null)
            ->update([
                'is_used'    => 1,
                'used_at'    => date('Y-m-d H:i:s'),
                'booking_id' => $bookingId,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
    }

    protected function applyScopeFilter($builder, int $cinemaId)
    {
        $builder->groupStart()
                ->where('vouchers.cinema_id', $cinemaId)
                ->orWhere('vouchers.cinema_id', null)
                ->groupEnd();
    }
}

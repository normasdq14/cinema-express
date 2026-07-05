<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Services\UserManagementService;

class ProfileController extends BaseController
{
    protected UserManagementService $userService;

    public function __construct()
    {
        $this->userService = new UserManagementService();
    }

    public function index()
    {
        $userId = session('userId');
        try {
            $db = \Config\Database::connect();
            
            // Get user's total paid bookings (transaction count)
            $totalPaidBookings = $db->table('bookings')
                ->where('user_id', $userId)
                ->where('status', 'paid')
                ->countAllResults();
                
            // Get total spending
            $totalSpending = $db->table('bookings')
                ->selectSum('final_amount')
                ->where('user_id', $userId)
                ->where('status', 'paid')
                ->get()->getRow()->final_amount ?? 0;

            // Fetch all membership levels ordered by min_transactions ASC
            $levels = $db->table('membership_levels')
                ->where('deleted_at', null)
                ->orderBy('min_transactions', 'ASC')
                ->get()->getResult();

            $currentLevel = null;
            $nextLevel = null;
            $progress = 0;
            $needed = 0;

            foreach ($levels as $i => $lvl) {
                if ($totalPaidBookings >= $lvl->min_transactions) {
                    $currentLevel = $lvl;
                    $nextLevel = $levels[$i + 1] ?? null;
                }
            }
            
            if (!$currentLevel && count($levels) > 0) {
                $currentLevel = $levels[0];
                $nextLevel = $levels[1] ?? null;
            }

            if ($nextLevel) {
                $needed = $nextLevel->min_transactions - $totalPaidBookings;
                $range = $nextLevel->min_transactions - $currentLevel->min_transactions;
                $currentProgress = $totalPaidBookings - $currentLevel->min_transactions;
                $progress = ($range > 0) ? ($currentProgress / $range) * 100 : 0;
                $progress = min(100, max(0, $progress));
            } else {
                $progress = 100; // Max level reached
            }

            // Sync user's membership_level_id if changed
            if ($currentLevel) {
                $detail = $this->userService->getUserDetail((int) $userId);
                if ($detail->user->membership_level_id !== $currentLevel->id) {
                    $this->userService->updateMembership((int) $userId, (int) $currentLevel->id);
                    $detail = $this->userService->getUserDetail((int) $userId); // refetch
                }
            } else {
                $detail = $this->userService->getUserDetail((int) $userId);
            }

            return view('customer/profile/index', [
                'user'              => $detail->user,
                'userRoles'         => $detail->roles,
                'membership'        => $currentLevel, // overriding with dynamic one
                'nextLevel'         => $nextLevel,
                'progress'          => $progress,
                'needed'            => $needed,
                'totalPaidBookings' => $totalPaidBookings,
                'totalSpending'     => $totalSpending,
            ]);
        } catch (\Exception $e) {
            return redirect()->to(base_url())->with('error', $e->getMessage());
        }
    }

    public function update()
    {
        $userId = session('userId');

        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
        ];

        if (!empty($this->request->getPost('password'))) {
            $rules['password']         = 'min_length[8]';
            $rules['confirm_password'] = 'matches[password]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $this->userService->updateProfile((int) $userId, $this->request->getPost());

            // Update session name
            session()->set('userName', $this->request->getPost('name'));

            return redirect()->to(base_url('profile'))->with('success', 'Profile updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }
}

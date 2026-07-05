<?php

namespace App\Services;

class DashboardStateService extends BaseService
{
    public const STATE_PENDING_REGISTRATION = 'PENDING_REGISTRATION';
    public const STATE_NEED_REVISION = 'NEED_REVISION';
    public const STATE_APPROVED = 'APPROVED';
    public const STATE_ACTIVE = 'ACTIVE';
    public const STATE_SUSPENDED = 'SUSPENDED';

    protected $registrationRepo;
    protected $cinemaRepo;
    
    public function __construct()
    {
        parent::__construct();
        $this->registrationRepo = new \App\Repositories\CinemaRegistrationRepository();
        $this->cinemaRepo = new \App\Repositories\CinemaRepository();
    }

    /**
     * Determine the current Dashboard State for the given User and Role
     */
    public function determineState($user, string $role): string
    {
        if (!$user) {
            return self::STATE_SUSPENDED;
        }

        if ($user->account_status === 'suspended' || $user->account_status === 'locked') {
            return self::STATE_SUSPENDED;
        }

        if ($role === 'owner') {
            // Check registration
            $registration = $this->registrationRepo->findByUserId($user->id);
            if ($registration) {
                if ($registration->status === 'pending') {
                    return self::STATE_PENDING_REGISTRATION;
                }
                if ($registration->status === 'revision') {
                    return self::STATE_NEED_REVISION;
                }
            }

            // Check cinema
            $activeCinemaId = \App\Services\CinemaContext::id();
            if ($activeCinemaId) {
                $cinema = $this->cinemaRepo->findById($activeCinemaId);
                if ($cinema) {
                    // Since cinemas table doesn't have status, we check if they have studios
                    $studioRepo = new \App\Repositories\StudioRepository();
                    $studioCount = count($studioRepo->getStudiosByCinema($activeCinemaId));
                    
                    if ($studioCount === 0) {
                        return self::STATE_APPROVED; // Show empty state / setup wizard
                    }
                    
                    return self::STATE_ACTIVE;
                }
            }

            if ($user->account_status === 'pending') {
                return self::STATE_PENDING_REGISTRATION;
            }
        }

        if ($role === 'branch_manager') {
            $activeCinemaId = \App\Services\CinemaContext::id();
            if ($activeCinemaId) {
                $cinema = $this->cinemaRepo->findById($activeCinemaId);
                if ($cinema) {
                    $studioRepo = new \App\Repositories\StudioRepository();
                    $studioCount = count($studioRepo->getStudiosByCinema($activeCinemaId));
                    
                    if ($studioCount === 0) {
                        return self::STATE_APPROVED; // Show empty state
                    }
                    
                    return self::STATE_ACTIVE;
                }
            }
        }

        return self::STATE_ACTIVE;
    }
}

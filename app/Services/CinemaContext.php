<?php

namespace App\Services;

class CinemaContext
{
    private static $cachedCinema = null;

    /**
     * Set the selected cinema context in the session.
     * Deprecated: Should be handled by UserScopeService now.
     */
    public static function setCinema($cinema)
    {
        // For backwards compatibility during transition, we can still set it,
        // but ideally this is managed via UserScopeService::setActiveScope
        session()->set('selected_cinema', [
            'id' => (int)$cinema->id,
            'name' => $cinema->name,
            'city' => $cinema->city ?? null
        ]);
        self::$cachedCinema = null;
    }

    /**
     * Clear the cinema context.
     */
    public static function clear()
    {
        session()->remove('selected_cinema');
        self::$cachedCinema = null;
    }

    /**
     * Get the current cinema ID from UserScopeService.
     */
    public static function id(): ?int
    {
        $scope = UserScopeService::getActiveScope();
        if ($scope && !empty($scope['cinema_id'])) {
            return (int)$scope['cinema_id'];
        }
        
        // Fallback for backwards compatibility
        $context = session()->get('selected_cinema');
        return $context ? (int)$context['id'] : null;
    }

    /**
     * Get the full cinema data using the active ID.
     */
    public static function current(): ?object
    {
        $id = self::id();
        if (!$id) return null;

        if (self::$cachedCinema && self::$cachedCinema->id == $id) {
            return self::$cachedCinema;
        }

        $db = \Config\Database::connect();
        self::$cachedCinema = $db->table('cinemas')->where('id', $id)->get()->getRow();
        
        return self::$cachedCinema;
    }

    /**
     * Get the name of the currently selected cinema.
     */
    public static function name(): ?string
    {
        $cinema = self::current();
        return $cinema ? $cinema->name : null;
    }

    /**
     * Get the city of the currently selected cinema.
     */
    public static function city(): ?string
    {
        $cinema = self::current();
        return $cinema ? $cinema->city : null;
    }
}


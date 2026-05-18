<?php

namespace Framework\Middleware;

use Framework\Session;

class Authorize
{
    /**
     * Check if user is authenticated
     */
    public function isAuthenticated(): bool
    {
        return Session::has('user');
    }

    /**
     * Handle authorization based on role
     */
    public function handle(string $role): bool
    {
        // If role is 'guest', only allow non-authenticated users
        if ($role === 'guest' && $this->isAuthenticated()) {
            redirect('/');
            return false;
        }

        // If role is 'auth', only allow authenticated users
        if ($role === 'auth' && !$this->isAuthenticated()) {
            redirect('/login');
            return false;
        }

        return true;
    }

    /**
     * Check if user is the owner of a listing
     */
    public function isOwner($listing, $user = null): bool
    {
        if (!$user) {
            return false;
        }
        
        $user_id = isset($user['user_id']) ? (int)$user['user_id'] : 0;
        $listing_user_id = isset($listing->user_id) ? (int)$listing->user_id : 0;
        
        return $user_id === $listing_user_id && $user_id > 0;
    }
 }
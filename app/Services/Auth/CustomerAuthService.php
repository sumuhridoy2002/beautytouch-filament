<?php

namespace App\Services\Auth;

use App\Models\Customer;

class CustomerAuthService
{
    public function logout(Customer $customer): void
    {
        $customer->currentAccessToken()?->delete();
    }

    public function getProfile(Customer $customer): Customer
    {
        return $customer;
    }
}

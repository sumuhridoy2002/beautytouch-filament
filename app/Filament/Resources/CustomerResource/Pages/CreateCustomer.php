<?php

namespace App\Filament\Resources\CustomerResource\Pages;

use App\DTOs\CreateCustomerDTO;
use App\Filament\Resources\CustomerResource;
use App\Services\Customer\CustomerService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateCustomer extends CreateRecord
{
    protected static string $resource = CustomerResource::class;

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordCreation(array $data): Model
    {
        return app(CustomerService::class)->create(CreateCustomerDTO::fromArray($data));
    }
}

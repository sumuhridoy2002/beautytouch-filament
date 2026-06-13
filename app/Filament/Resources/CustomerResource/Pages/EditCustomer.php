<?php

namespace App\Filament\Resources\CustomerResource\Pages;

use App\DTOs\UpdateCustomerDTO;
use App\Filament\Resources\CustomerResource;
use App\Services\Customer\CustomerService;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditCustomer extends EditRecord
{
    protected static string $resource = CustomerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->action(function (): void {
                    app(CustomerService::class)->delete($this->getRecord()->id);

                    $this->redirect(CustomerResource::getUrl('index'));
                }),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return app(CustomerService::class)->update($record->id, UpdateCustomerDTO::fromArray($data))
            ?? $record;
    }
}

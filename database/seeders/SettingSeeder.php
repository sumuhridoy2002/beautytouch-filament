<?php

namespace Database\Seeders;

use App\Contracts\Repositories\SettingRepositoryInterface;
use App\Enums\SettingKey;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settingRepository = app(SettingRepositoryInterface::class);

        $defaults = [
            SettingKey::SiteName->value => 'BeautyTouch',
            SettingKey::SiteDescription->value => 'Premium beauty and skincare products delivered to your door.',
            SettingKey::WhatsAppNumber->value => '+8801712345678',
            SettingKey::FacebookUrl->value => 'https://facebook.com/beautytouch',
            SettingKey::InstagramUrl->value => 'https://instagram.com/beautytouch',
            SettingKey::TwitterUrl->value => 'https://twitter.com/beautytouch',
            SettingKey::DeliveryCharge->value => '5.00',
            SettingKey::ContactEmail->value => 'admin@beautytouch.com',
            SettingKey::ContactPhone->value => '+8801712345678',
        ];

        foreach ($defaults as $key => $value) {
            $settingRepository->upsert($key, $value);
        }
    }
}

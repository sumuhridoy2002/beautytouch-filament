<?php

namespace App\Enums;

enum SettingKey: string
{
    case SiteName = 'site_name';
    case SiteDescription = 'site_description';
    case WhatsAppNumber = 'whatsapp_number';
    case FacebookUrl = 'facebook_url';
    case InstagramUrl = 'instagram_url';
    case TwitterUrl = 'twitter_url';
    case DeliveryCharge = 'delivery_charge';
    case ContactEmail = 'contact_email';
    case ContactPhone = 'contact_phone';

    public function label(): string
    {
        return match ($this) {
            self::SiteName => 'Site Name',
            self::SiteDescription => 'Site Description',
            self::WhatsAppNumber => 'WhatsApp Number',
            self::FacebookUrl => 'Facebook URL',
            self::InstagramUrl => 'Instagram URL',
            self::TwitterUrl => 'Twitter URL',
            self::DeliveryCharge => 'Default Delivery Charge',
            self::ContactEmail => 'Contact Email',
            self::ContactPhone => 'Contact Phone',
        };
    }

    public function isPublic(): bool
    {
        return true;
    }
}

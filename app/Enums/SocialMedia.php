<?php

namespace App\Enums;

use BackedEnum;
use Filafly\Icons\FontAwesome\FontAwesomeIcons;
use Illuminate\Contracts\Support\Htmlable;

enum SocialMedia: string implements \Filament\Support\Contracts\HasIcon, \Filament\Support\Contracts\HasLabel
{
    case Facebook = 'facebook';
    case Instagram = 'instagram';
    case XTwitter = 'xtwitter';
    case Youtube = 'youtube';
    case Linkedin = 'linkedin';
    case Threads = 'threads';
    case Tiktok = 'tiktok';
    case Snapchat = 'snapchat';
    case Whatsapp = 'whatsapp';

    case Telegram = 'telegram';

    public function getIcon(): string|BackedEnum|Htmlable|null
    {
        return match ($this) {
            self::Facebook => 'fab-facebook',
            self::Instagram => 'fab-instagram',
            self::XTwitter => 'fab-x-twitter',
            self::Youtube => 'fab-youtube',
            self::Linkedin => 'fab-linkedin',
            self::Threads => 'fab-threads',
            self::Tiktok => 'fab-tiktok',
            self::Snapchat => 'fab-snapchat',
            self::Whatsapp => 'fab-whatsapp',
            self::Telegram => 'fab-telegram',
            default => null,
        };
    }

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::Facebook => 'Facebook',
            self::Instagram => 'Instagram',
            self::XTwitter => 'X (Twitter)',
            self::Youtube => 'YouTube',
            self::Linkedin => 'LinkedIn',
            self::Threads => 'Threads',
            self::Tiktok => 'TikTok',
            self::Snapchat => 'Snapchat',
            self::Whatsapp => 'WhatsApp',
            self::Telegram => 'Telegram',
            default => null,
        };
    }
}

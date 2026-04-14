<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CertificateSetting extends Model
{
    protected $fillable = [
        'show_company_logo',
        'show_school_logo',
        'certificate_title',
        'certificate_footer_text',
        'primary_color',
        'secondary_color',
    ];

    protected $casts = [
        'show_company_logo' => 'boolean',
        'show_school_logo' => 'boolean',
    ];

    /**
     * Get the singleton settings instance
     */
    public static function getSettings(): self
    {
        return self::firstOrCreate([], [
            'show_company_logo' => true,
            'show_school_logo' => true,
            'certificate_title' => 'SERTIFIKAT',
            'certificate_footer_text' => 'Sertifikat ini diterbitkan secara elektronik oleh PKL Portal System',
            'primary_color' => '#2b7a78',
            'secondary_color' => '#3aa8a5',
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WebSectionPermission;

class WebSectionPermissionSeeder extends Seeder
{
    public function run()
    {
        $sections = [
            "default",
            "section-1-banner-1",
            "section-1-banner-2",
            "section-1-banner-3",
            "section-2-about-us-counter",
            "section-3-services",
            "section-4-why-choose-us",
            "section-5-process",
            "section-6-client-feedback",
            "section-7-call-to-action",
            "section-8-blogs",

            "section-1-about-us",
            "section-2-about-us",
            "section-3-portfolio",
            "section-4-process",
            "section-5-our-team",

            "section-1-testimonial",
            "general-setting-support",
            "section-1-career",
            "section-2-career"
        ];

        $commaSeparated = implode(',', $sections);

        WebSectionPermission::create([
            'permissions' => $commaSeparated,
        ]);
    }
}

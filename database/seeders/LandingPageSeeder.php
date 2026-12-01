<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LandingPage;

class LandingPageSeeder extends Seeder
{
    /**
     * The 14 towns in our radius. Existing admin edits are preserved because
     * rows are only created when the slug does not already exist.
     */
    public function run(): void
    {
        $cities = [
            'Chesterfield', 'Sheffield', 'Dronfield', 'Rotherham', 'Mansfield', 'Worksop', 'Matlock',
            'Bakewell', 'Buxton', 'Derby', 'Nottingham', 'Doncaster', 'Bolsover', 'Alfreton',
        ];

        foreach ($cities as $city) {
            $slug = 'mobile-tyre-fitting-' . strtolower($city);
            LandingPage::firstOrCreate(['slug' => $slug], [
                'city' => $city,
                'headline' => '24/7 Mobile Tyre Fitting in ' . $city,
                'subheadline' => 'Mobile tyre fitting at your home, workplace or roadside location across ' . $city . '.',
                'intro' => 'No More Flats is a Chesterfield-based mobile tyre fitting service covering ' . $city . ' and surrounding areas. Call or WhatsApp to check availability and obtain a quote.',
                'meta_title' => 'Mobile Tyre Fitting ' . $city . ' | No More Flats',
                'meta_description' => 'Need mobile tyre fitting in ' . $city . '? No More Flats provides 24/7 roadside tyre assistance. Call 07400 799942 to confirm availability.',
                'is_active' => true,
                'indexable' => false,
            ]);
        }
    }
}

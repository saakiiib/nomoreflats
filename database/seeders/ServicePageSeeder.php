<?php

namespace Database\Seeders;

use App\Models\ServicePage;
use Illuminate\Database\Seeder;

class ServicePageSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'slug' => 'emergency-mobile-tyre-fitting',
                'title' => 'Emergency Mobile Tyre Fitting',
                'icon' => '🛞',
                'short_description' => "Flat, blowout, or a tyre that won't hold air. We bring the tyre and fit it where the car is — roadside, drive or car park, day or night.",
                'details' => "Flat, blowout, or a tyre that won't hold air. We bring the tyre and fit it where the car is — roadside, drive or car park, day or night.\n\nCall or WhatsApp us with your location and tyre size. We confirm availability, call-out fee and the total price before we travel.",
                'image' => 'assets/placeholders/emergency-mobile-tyre-fitting.svg',
                'sort_order' => 1,
            ],
            [
                'slug' => 'mobile-tyre-fitting',
                'title' => 'Mobile Tyre Fitting',
                'icon' => '🚐',
                'short_description' => 'New tyres without sitting in a garage. Pick a morning or afternoon and we fit them on your drive or at work.',
                'details' => "New tyres without sitting in a garage. Pick a morning or afternoon and we fit them on your drive or at work.\n\nWe supply budget and premium tyres subject to size and availability, and fit them at a location that suits you.",
                'image' => 'assets/placeholders/mobile-tyre-fitting.svg',
                'sort_order' => 2,
            ],
            [
                'slug' => 'emergency-puncture-repair',
                'title' => 'Emergency Puncture Repair',
                'icon' => '🔧',
                'short_description' => 'Repaired from the inside. Paid when you book — a lot less than a new tyre.',
                'details' => "Repaired from the inside. Paid when you book — a lot less than a new tyre.\n\nTo British Standard AU159. Plug and patch from the inside — not a string plug pushed in from outside.\n\nChecked inside first. Damage you can't see from outside is why a tyre gets taken off.\n\nIf it can't be repaired, we show you why. Part of the price covers the trip out; the rest is refunded.",
                'image' => 'assets/placeholders/emergency-puncture-repair.svg',
                'sort_order' => 3,
            ],
            [
                'slug' => 'locking-wheel-nut-removal',
                'title' => 'Locking Wheel Nut Removal',
                'icon' => '🔩',
                'short_description' => "Lost the key, or the nut's rounded off. We come to you and get it off.",
                'details' => "Lost the key, or the nut's rounded off. We come to you and get it off.\n\nWe use the right tools for the job at your home, workplace or a safe roadside location, so you are not left stranded.",
                'image' => 'assets/placeholders/locking-wheel-nut-removal.svg',
                'sort_order' => 4,
            ],
            [
                'slug' => 'tpms-diagnostics',
                'title' => 'TPMS Diagnostics',
                'icon' => '📟',
                'short_description' => 'Tyre pressure monitoring system diagnostics and resets at your location.',
                'details' => "Tyre pressure monitoring system diagnostics and resets at your location.\n\nIf your TPMS warning light is on, we check the system, explain the fault and carry out a reset where appropriate.",
                'image' => 'assets/placeholders/tpms-diagnostics.svg',
                'sort_order' => 5,
            ],
            [
                'slug' => 'spare-wheel-change',
                'title' => 'Spare Wheel Change',
                'icon' => '🚗',
                'short_description' => 'Quick spare wheel change assistance to get you moving safely.',
                'details' => "Quick spare wheel change assistance to get you moving safely.\n\nWe come to you, fit the spare and check it is suitable to get you to a safe place or a tyre fitting appointment.",
                'image' => 'assets/placeholders/spare-wheel-change.svg',
                'sort_order' => 6,
            ],
            [
                'slug' => '24-7-call-out',
                'title' => '24/7 Call Out',
                'icon' => '☎',
                'short_description' => 'Day or night emergency support across Nottingham, South Yorkshire and nearby areas.',
                'details' => "Day or night emergency support across Nottingham, South Yorkshire and nearby areas.\n\nTell us where you are and what happened. We confirm availability and the call-out fee before dispatch.",
                'image' => 'assets/placeholders/24-7-call-out.svg',
                'sort_order' => 7,
            ],
            [
                'slug' => 'jumpstarts',
                'title' => 'Jumpstarts',
                'icon' => '🔋',
                'short_description' => 'Flat battery? We come to you and get you started — at home, work or roadside.',
                'details' => "Flat battery? We come to you and get you started — at home, work or roadside.\n\nWe bring professional jump-start equipment to your location and get your vehicle running again. If the battery needs replacing, we advise on the next step.",
                'image' => 'assets/placeholders/jumpstarts.svg',
                'sort_order' => 8,
            ],
        ];

        foreach ($services as $data) {
            $data['meta_title'] = $data['title'] . ' | No More Flats';
            $data['meta_description'] = $data['short_description'];
            $data['image_alt'] = $data['title'] . ' service';
            $data['is_active'] = true;
            $data['indexable'] = true;

            ServicePage::firstOrCreate(['slug' => $data['slug']], $data);
        }
    }
}

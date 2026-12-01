<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LandingPage;

class LandingPageSeeder extends Seeder
{
    /**
     * Rich, per-town descriptions (used on the homepage master cards and the
     * area detail pages). Rows are only created when the slug is missing, so
     * admin edits are never overwritten by re-running the seeder.
     */
    private const BLURBS = [
        'Chesterfield' => 'The Crooked Spire, Whittington Moor and the M1 at junctions 29 and 30. We cover Brampton, Walton, Hasland, Brimington, Newbold, Wingerworth, Staveley and Clay Cross.',
        'Sheffield' => 'Hillsborough, Broomhill, Crookes, Fulwood, Norton, Mosborough, Chapeltown and Stocksbridge. We come to your drive or workplace.',
        'Dronfield' => 'Dronfield Woodhouse, Coal Aston, Gosforth Valley, Holmesfield, Barlow and Apperknowle on the Sheffield side of the city boundary.',
        'Rotherham' => 'Maltby, Dinnington, Rawmarsh, Swinton, Wath upon Dearne and Wickersley across the northern edge of our 15-mile band.',
        'Mansfield' => 'Mansfield Woodhouse, Forest Town, Clipstone, Warsop and Edwinstowe. Common sizes are carried on the van for these postcodes.',
        'Worksop' => 'Worksop, Manton, Blyth, Hodsock and Carlton in Lindrick in north Nottinghamshire, within easy reach of the A57 and M1.',
        'Matlock' => 'Matlock Bath, Darley Dale, Rowsley, Riber and Tansley in the Derwent Valley, at the western edge of the outer ring.',
        'Bakewell' => 'Ashford, Youlgreave, Great Longstone and the surrounding Peak District villages. We cover the whole DE45 patch.',
        'Buxton' => 'Buxton, Dove Holes, Peak Forest, Chapel-en-le-Frith and Tideswell out towards the high Peak boundary.',
        'Derby' => 'Derby city centre, Chaddesden, Oakwood, Allestree, Alvaston, Boulton and Middleton across the DE postcode area.',
        'Nottingham' => 'Nottingham city, Bulwell, Bestwood, Hucknall, Arnold, Gedling and West Bridgford on the eastern edge of the radius.',
        'Doncaster' => 'Doncaster centre, Conisbrough, Mexborough, Thorne, Moorends and Hatfield at the outer 25-mile boundary.',
        'Bolsover' => 'Bolsover, Shirebrook, Clowne, Barlborough and Whitwell — all inside the inner ring, with fast access off the M1 at junction 30.',
        'Alfreton' => 'Alfreton, Somercotes, Riddings, Ironville, Pinxton and South Normanton between Chesterfield and the Nottinghamshire border.',
    ];

    public function run(): void
    {
        $cities = array_keys(self::BLURBS);

        foreach ($cities as $city) {
            $slug = 'mobile-tyre-fitting-' . strtolower($city);
            $intro = 'No More Flats is a Chesterfield-based mobile tyre fitting service covering ' . $city
                . ' and surrounding areas. ' . self::BLURBS[$city];
            LandingPage::firstOrCreate(['slug' => $slug], [
                'city' => $city,
                'headline' => '24/7 Mobile Tyre Fitting in ' . $city,
                'subheadline' => 'Mobile tyre fitting at your home, workplace or roadside location across ' . $city . '.',
                'intro' => $intro,
                'meta_title' => 'Mobile Tyre Fitting ' . $city . ' | No More Flats',
                'meta_description' => 'Need mobile tyre fitting in ' . $city . '? No More Flats provides 24/7 roadside tyre assistance. Call 07400 799942 to confirm availability.',
                'is_active' => true,
                'indexable' => false,
            ]);
        }
    }
}

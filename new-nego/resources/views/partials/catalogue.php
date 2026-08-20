<?php

/*
|--------------------------------------------------------------------------
| Property catalogue — one source of truth for the buyer journey
|--------------------------------------------------------------------------
|
| Plain PHP so both sides can read the same rows:
|
|   Blade   @php $catalogue = require resource_path('views/partials/catalogue.php'); @endphp
|   Alpine  properties: {{ \Illuminate\Support\Js::from(array_values($catalogue)) }}
|
| Before this existed, the Discover grid held its listings in Alpine while every
| downstream page read a single hardcoded fixture — so opening a negotiation on the
| Sarjapur plot showed the Bandra apartment. Keeping one array on the PHP side and
| handing it to Alpine means the grid, the detail page and all seven negotiation
| steps cannot disagree.
|
| Field names match the shape the existing views already expect (price_lakh,
| area_sqft, bedrooms…), so nothing downstream had to be renamed.
|
| Keyed by id: resolving ?property=PRC-4402 is a direct lookup.
*/

/*
| Wrapped in a closure on purpose: `require` runs in the CALLING scope, so without
| this every local below would leak into the including Blade view. The foreach
| destructuring alone would overwrite $seller, $title, $id, $status and $offers —
| which silently replaced the agreement page's $seller array with a name string.
*/
return (static function (): array {

$img = fn (string $id, int $w = 900) => "https://images.unsplash.com/{$id}?auto=format&fit=crop&w={$w}&q=72";

$rows = [
    // [id, title, locality, city, type, price, fair, beds, baths, sqft, status, offers, days, current, seller, unsplash id]
    ['PRC-2291', '3BHK Sea-View Apartment',      'Bandra West',    'Mumbai',    'apartment', 56,  54,  3, 3, 1450, 'counter', 4, 34, 53.8, 'Anita Sharma',  'photo-1545324418-cc1a3fa10c00'],
    ['PRC-4417', '2BHK Garden Residency',        'Koregaon Park',  'Pune',      'apartment', 48,  49,  2, 2, 1120, 'pending', 2, 12, 45.5, 'Rajesh Kumar',  'photo-1502672260266-1c1ef2d93688'],
    ['PRC-6620', '4BHK Sky Villa',               'Whitefield',     'Bengaluru', 'villa',     92,  95,  4, 4, 2780, 'new',     0, 3,  null, 'Meera Iyer',    'photo-1560448204-e02f11c3d0e2'],
    ['PRC-8823', '3BHK Lakefront Home',          'Gachibowli',     'Hyderabad', 'villa',     50,  52,  3, 3, 1620, 'new',     1, 6,  null, 'Suresh Reddy',  'photo-1600566753190-17f0baa2a6c3'],
    ['PRC-1180', '2BHK Metro Corner',            'Noida',          'Delhi NCR', 'apartment', 41,  40,  2, 2, 980,  'new',     0, 9,  null, 'Kavita Singh',  'photo-1556909212-d5b604d0c90d'],
    ['PRC-7731', '3BHK Hilltop Terrace',         'Baner',          'Pune',      'apartment', 61,  63,  3, 3, 1610, 'new',     0, 2,  null, 'Nikhil Joshi',  'photo-1616594039964-ae9021a400a0'],
    ['PRC-9042', '2BHK Riverside Flat',          'Adyar',          'Chennai',   'apartment', 44,  43,  2, 2, 1120, 'pending', 2, 21, 42.0, 'Lakshmi Rao',   'photo-1600607687939-ce8a6c25118c'],
    ['PRC-3355', '4BHK Park Facing Duplex',      'Indiranagar',    'Bengaluru', 'builder',   88,  91,  4, 4, 2240, 'new',     0, 5,  null, 'Arjun Nair',    'photo-1600585154340-be6161a56a0c'],
    ['PRC-5514', '1BHK Studio Loft',             'Andheri West',   'Mumbai',    'apartment', 33,  32,  1, 1, 610,  'new',     1, 14, null, 'Priya Shah',    'photo-1522708323590-d24dbb6b0267'],
    ['PRC-2098', '3BHK Skyline Apartment',       'Gurugram',       'Delhi NCR', 'apartment', 52,  55,  3, 3, 1240, 'new',     0, 4,  null, 'Rohit Malhotra','photo-1613977257363-707ba9348227'],
    ['PRC-6677', '4BHK Palm Grove Villa',        'ECR',            'Chennai',   'villa',     115, 112, 4, 5, 3400, 'new',     0, 18, null, 'Deepa Menon',   'photo-1512917774080-9991f1c4c750'],
    ['PRC-4402', 'Residential Plot',             'Sarjapur',       'Bengaluru', 'plot',      26,  28,  0, 0, 2400, 'new',     0, 27, null, 'Ganesh Murthy', 'photo-1500382017468-9049fed747ef'],
    ['PRC-7788', '3BHK Powai Lakeview',          'Powai',          'Mumbai',    'apartment', 64,  62,  3, 3, 1520, 'new',     2, 7,  null, 'Sneha Kapoor',  'photo-1493809842364-78817add7ffb'],
    ['PRC-1290', '2BHK Kondapur Nest',           'Kondapur',       'Hyderabad', 'apartment', 35,  37,  2, 2, 1040, 'new',     0, 11, null, 'Vivek Sharma',  'photo-1568605114967-8130f3a36994'],
    ['PRC-8109', '3BHK Viman Nagar Suite',       'Viman Nagar',    'Pune',      'builder',   45,  46,  3, 2, 1120, 'new',     0, 16, null, 'Aditi Kulkarni','photo-1580587771525-78b9dba3b914'],
    ['PRC-3016', '4BHK Noida Expressway Villa',  'Sector 150',     'Delhi NCR', 'villa',     98,  96,  4, 4, 2650, 'new',     1, 22, null, 'Manish Gupta',  'photo-1570129477492-45c003edd2be'],
];

/* A small gallery per listing: its own photo first, then three stand-ins. */
$fillers = [
    'photo-1600607687939-ce8a6c25118c',
    'photo-1600585154340-be6161a56a0c',
    'photo-1580587771525-78b9dba3b914',
];

$catalogue = [];

foreach ($rows as $i => [$id, $title, $locality, $city, $type, $price, $fair, $beds, $baths, $sqft, $status, $offers, $days, $current, $seller, $photo]) {
    $catalogue[$id] = [
        'id'              => $id,
        'title'           => $title,
        'locality'        => $locality,
        'city'            => $city,
        'location'        => "{$locality}, {$city}",
        'type'            => $type,
        'price_lakh'      => $price,
        'fair_value_lakh' => $fair,
        'bedrooms'        => $beds,
        'bathrooms'       => $baths,
        'area_sqft'       => $sqft,
        'days_on_market'  => $days,
        'status'          => $status,
        'offers'          => $offers,
        'current'         => $current,
        'seller'          => ['id' => 'S-' . (77 + $i), 'name' => $seller],

        /*
        | Which mediator covers this deal. Assigned by city so the specialist who
        | turns up in the room is plausibly local, and deterministically so the
        | same listing always shows the same person.
        */
        'specialist_id'   => [
            'Mumbai' => 'sp1', 'Pune' => 'sp2', 'Bengaluru' => 'sp3',
            'Hyderabad' => 'sp3', 'Chennai' => 'sp3', 'Delhi NCR' => 'sp1',
        ][$city] ?? 'sp1',

        // Keys the Alpine listing-card reads.
        'price'           => $price,
        'fair'            => $fair,
        'beds'            => $beds,
        'baths'           => $baths,
        'area'            => number_format($sqft) . ' sq.ft',
        'days'            => $days,
        'image'           => $img($photo, 600),

        // Key <x-property-gallery> reads.
        'images'          => array_merge([$img($photo)], array_map(fn ($f) => $img($f), $fillers)),
    ];
}

return $catalogue;

})();

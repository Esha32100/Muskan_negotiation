<?php

/*
|--------------------------------------------------------------------------
| Cast — the people in a negotiation, and how they connect
|--------------------------------------------------------------------------
|
| A negotiation has exactly three sides, and until now each page invented its
| own version of them. The shell said the seller was always Anita Sharma and the
| specialist always Vikram Rao, while the catalogue gave every listing its own
| seller and the room picked a specialist from a separate fixture. So the same
| deal showed different people depending on which page you were on.
|
| This file is the single roster, and `deal` links a listing to its trio:
|
|   $cast = require resource_path('views/partials/cast.php');
|   $trio = $cast['deal']($property);   // ['buyer' => …, 'seller' => …, 'specialist' => …]
|
| Every person carries the same shape — id, name, initials, email, role, phone —
| so a card, an avatar, a chat header and a contract row can all render any of
| them without special-casing.
|
| Wrapped in a closure because `require` executes in the caller's scope.
*/

return (static function (): array {

    $person = function (string $id, string $role, string $name, string $email, string $phone, array $extra = []) : array {
        $initials = collect(explode(' ', $name))
            ->map(fn ($w) => mb_substr($w, 0, 1))
            ->take(2)->implode('');

        return array_merge([
            'id'       => $id,
            'role'     => $role,
            'name'     => $name,
            'initials' => mb_strtoupper($initials),
            'email'    => $email,
            'phone'    => $phone,
        ], $extra);
    };

    /* The signed-in buyer. One person, because the demo is told from their side. */
    $buyer = $person('B-104', 'buyer', 'Rohan Mehta', 'rohan.mehta@example.com', '+91 98200 41123', [
        'city'    => 'Mumbai, Maharashtra',
        'budget'  => 'Up to ₹8 Cr',
        'tagline' => 'Looking for a 3BHK near the Bandra seafront. Loan pre-approved, can close in 45 days.',
    ]);

    /* Mediators. Ids match MockData::specialists() so the room and the picker agree. */
    $specialists = [
        'sp1' => $person('sp1', 'specialist', 'Vikram Rao', 'vikram.rao@propcid.com', '+91 90083 69617', [
            'city' => 'Mumbai', 'experience' => 8, 'rating' => 4.9, 'success' => 91, 'deals' => 254,
            'languages' => ['English', 'Hindi', 'Marathi'], 'speciality' => 'Residential resale',
        ]),
        'sp2' => $person('sp2', 'specialist', 'Neha Kulkarni', 'neha.kulkarni@propcid.com', '+91 90045 22118', [
            'city' => 'Pune', 'experience' => 5, 'rating' => 4.7, 'success' => 87, 'deals' => 168,
            'languages' => ['English', 'Hindi', 'Marathi'], 'speciality' => 'First-time buyers',
        ]),
        'sp3' => $person('sp3', 'specialist', 'Farhan Ali', 'farhan.ali@propcid.com', '+91 90112 77340', [
            'city' => 'Bengaluru', 'experience' => 11, 'rating' => 4.8, 'success' => 94, 'deals' => 311,
            'languages' => ['English', 'Hindi', 'Kannada'], 'speciality' => 'Luxury and villas',
        ]),
    ];

    /*
    | Resolve the three people for one listing.
    |
    | The seller travels with the property (each row in the catalogue names its own),
    | and the specialist is whichever id that row carries — falling back to sp1 so a
    | page reached without a property still has a complete trio.
    */
    $deal = function (?array $property = null) use ($buyer, $specialists, $person): array {
        $sellerName = $property['seller']['name'] ?? 'Anita Sharma';
        $sellerId   = $property['seller']['id'] ?? 'S-77';
        $slug       = \Illuminate\Support\Str::slug($sellerName, '.');

        $seller = $person($sellerId, 'seller', $sellerName, $slug . '@example.com', '+91 98670 33421', [
            'city'     => $property['city'] ?? 'Mumbai',
            'listings' => 1,
            'plan'     => 'Free seller',
        ]);

        $specialistId = $property['specialist_id'] ?? 'sp1';

        return [
            'buyer'      => $buyer,
            'seller'     => $seller,
            'specialist' => $specialists[$specialistId] ?? $specialists['sp1'],
        ];
    };

    return [
        'buyer'       => $buyer,
        'specialists' => $specialists,
        'deal'        => $deal,
    ];

})();

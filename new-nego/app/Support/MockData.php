<?php

namespace App\Support;

/**
 * Static mock/demo data for the frontend prototype.
 * No database is used — every screen is driven from here so the whole
 * negotiation journey can be demoed without a backend.
 */
class MockData
{
    public static function property(): array
    {
        return [
            'id' => 'PRC-2291',
            'title' => '3BHK Sea-View Apartment',
            'location' => 'Bandra West, Mumbai',
            'area_sqft' => 1450,
            'bedrooms' => 3,
            'bathrooms' => 3,
            'price_lakh' => 56,
            'fair_value_lakh' => 54,
            'days_on_market' => 34,
            'seller' => self::seller(),
        ];
    }

    public static function buyer(): array
    {
        return ['id' => 'B-104', 'name' => 'Rohan Mehta'];
    }

    public static function seller(): array
    {
        return ['id' => 'S-77', 'name' => 'Anita Sharma'];
    }

    public static function specialists(): array
    {
        return [
            [
                'id' => 'sp1', 'name' => 'Vikram Rao', 'initials' => 'VR',
                'rating' => 4.9, 'experience_years' => 8, 'deals_closed' => 212,
                'success_rate' => 91, 'avg_response_min' => 4,
                'languages' => ['English', 'Hindi', 'Marathi'],
                'expertise' => ['Residential', 'Luxury'],
                'workload' => 3, 'location_match' => true, 'priority_score' => 96,
            ],
            [
                'id' => 'sp2', 'name' => 'Neha Kulkarni', 'initials' => 'NK',
                'rating' => 4.7, 'experience_years' => 5, 'deals_closed' => 148,
                'success_rate' => 87, 'avg_response_min' => 7,
                'languages' => ['English', 'Hindi'],
                'expertise' => ['Residential', 'Commercial'],
                'workload' => 5, 'location_match' => true, 'priority_score' => 88,
            ],
            [
                'id' => 'sp3', 'name' => 'Farhan Ali', 'initials' => 'FA',
                'rating' => 4.8, 'experience_years' => 11, 'deals_closed' => 301,
                'success_rate' => 94, 'avg_response_min' => 9,
                'languages' => ['English', 'Hindi', 'Urdu'],
                'expertise' => ['Luxury', 'Land'],
                'workload' => 6, 'location_match' => false, 'priority_score' => 79,
            ],
        ];
    }

    public static function specialistById(?string $id): array
    {
        if ($id === null || $id === 'auto') {
            return self::autoAssignedSpecialist();
        }

        foreach (self::specialists() as $specialist) {
            if ($specialist['id'] === $id) {
                return $specialist;
            }
        }

        return self::autoAssignedSpecialist();
    }

    public static function autoAssignedSpecialist(): array
    {
        return self::specialists()[0];
    }

    public static function sellerTimeSlots(): array
    {
        return [
            ['id' => 'slot1', 'label' => 'Today, 5:00 PM - 5:30 PM'],
            ['id' => 'slot2', 'label' => 'Tomorrow, 11:00 AM - 11:30 AM'],
            ['id' => 'slot3', 'label' => 'Tomorrow, 6:00 PM - 6:30 PM'],
        ];
    }

    public static function slotById(string $id): array
    {
        foreach (self::sellerTimeSlots() as $slot) {
            if ($slot['id'] === $id) {
                return $slot;
            }
        }

        return self::sellerTimeSlots()[0];
    }

    public static function offersTimeline(float $buyerOffer): array
    {
        return [
            ['by' => 'buyer', 'label' => 'Initial Offer', 'amount' => $buyerOffer, 'time' => '10:02 AM'],
            ['by' => 'seller', 'label' => 'Listed Price', 'amount' => 56, 'time' => '10:04 AM'],
            ['by' => 'ai', 'label' => 'Market Average', 'amount' => 54, 'time' => '10:04 AM'],
        ];
    }

    public static function chatSeed(float $buyerOffer): array
    {
        $gap = round(56 - $buyerOffer, 1);

        return [
            ['sender' => 'buyer', 'name' => 'Rohan (Buyer)', 'text' => "I'd like to offer \u{20B9}{$buyerOffer}L for the property.", 'time' => '10:02 AM'],
            ['sender' => 'seller', 'name' => 'Anita (Seller)', 'text' => 'Thanks for the offer — the listed price of ₹56L reflects the location and recent renovation.', 'time' => '10:05 AM'],
            ['sender' => 'ai', 'name' => 'AI Assistant', 'text' => "Current gap is ₹{$gap}L. Market average for this locality is ₹54L, based on 12 comparable sales.", 'time' => '10:05 AM'],
            ['sender' => 'specialist', 'name' => 'Vikram (Specialist)', 'text' => 'I recommend a counter of ₹54.5L — close to market average and likely to move the seller.', 'time' => '10:06 AM'],
        ];
    }

    public static function notifications(): array
    {
        return [
            ['text' => 'Buyer increased offer to ₹54L', 'time' => '2 min ago'],
            ['text' => 'Seller viewed your last message', 'time' => '5 min ago'],
            ['text' => 'Specialist Vikram Rao joined the room', 'time' => '12 min ago'],
            ['text' => 'Offer expires in 2 hours', 'time' => 'just now'],
        ];
    }

    public static function plans(): array
    {
        return [
            [
                'name' => 'Free', 'price' => '₹0', 'period' => 'always',
                'tagline' => 'Negotiate yourself, with AI guidance.',
                'features' => ['AI price & offer suggestions', 'Basic buyer-seller chat', 'Offer tracking dashboard'],
                'cta' => 'Start Free', 'highlighted' => false,
            ],
            [
                'name' => 'Premium', 'price' => '₹999', 'period' => 'per deal',
                'tagline' => 'Bring in an expert human negotiator.',
                'features' => ['Everything in Free', 'Dedicated expert specialist', 'Priority response (< 10 min)', 'Video call negotiation'],
                'cta' => 'Go Premium', 'highlighted' => true,
            ],
            [
                'name' => 'VIP', 'price' => '₹2,999', 'period' => 'per deal',
                'tagline' => 'White-glove, end-to-end deal support.',
                'features' => ['Everything in Premium', 'Dedicated personal negotiator', 'Unlimited negotiation rounds', 'End-to-end paperwork support'],
                'cta' => 'Go VIP', 'highlighted' => false,
            ],
        ];
    }
}

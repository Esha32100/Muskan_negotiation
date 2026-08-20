<?php

namespace App\Http\Controllers;

use App\Support\MockData;
use Illuminate\Http\Request;

/**
 * Every step below reads its inputs from the query string and forwards them
 * as hidden fields into the next step's form. This keeps the whole buyer <-> seller
 * journey demoable end-to-end without a database, per the "frontend only" scope.
 */
class NegotiationController extends Controller
{
    public function offerSent(Request $request)
    {
        return view('negotiation.offer-sent', [
            'property' => MockData::property(),
            'offer' => (float) $request->query('offer', 52),
            'reason' => (string) $request->query('reason', ''),
            'financing' => (string) $request->query('financing', 'loan'),
            'closing' => (string) $request->query('closing', '30'),
        ]);
    }

    public function sellerSlots(Request $request)
    {
        return view('negotiation.seller-slots', [
            'property' => MockData::property(),
            'offer' => (float) $request->query('offer', 52),
            'reason' => (string) $request->query('reason', ''),
            'financing' => (string) $request->query('financing', 'loan'),
            'closing' => (string) $request->query('closing', '30'),
            'slots' => MockData::sellerTimeSlots(),
        ]);
    }

    public function chooseSlot(Request $request)
    {
        $chosenIds = (array) $request->query('seller_slots', []);
        $allSlots = MockData::sellerTimeSlots();
        $shared = array_values(array_filter($allSlots, fn ($s) => in_array($s['id'], $chosenIds)));

        if (empty($shared)) {
            $shared = $allSlots;
        }

        return view('negotiation.choose-slot', [
            'offer' => (float) $request->query('offer', 52),
            'reason' => (string) $request->query('reason', ''),
            'financing' => (string) $request->query('financing', 'loan'),
            'closing' => (string) $request->query('closing', '30'),
            'shared' => $shared,
        ]);
    }

    public function entry(Request $request)
    {
        return view('negotiation.entry', [
            'offer' => (float) $request->query('offer', 52),
            'reason' => (string) $request->query('reason', ''),
            'financing' => (string) $request->query('financing', 'loan'),
            'closing' => (string) $request->query('closing', '30'),
            'slot' => MockData::slotById((string) $request->query('slot', 'slot1')),
            'specialists' => MockData::specialists(),
        ]);
    }

    public function meeting(Request $request)
    {
        return view('negotiation.meeting', [
            'property' => MockData::property(),
            'offer' => (float) $request->query('offer', 52),
            'specialist' => MockData::specialistById($request->query('specialist')),
            'entryPaid' => $request->query('entry', '0') === '1',
        ]);
    }

    public function room(Request $request)
    {
        $offer = (float) $request->query('offer', 52);

        return view('negotiation.room', [
            'property' => MockData::property(),
            'buyer' => MockData::buyer(),
            'seller' => MockData::seller(),
            'specialist' => MockData::specialistById($request->query('specialist')),
            'offer' => $offer,
            'timeline' => MockData::offersTimeline($offer),
            'chat' => MockData::chatSeed($offer),
            'notifications' => MockData::notifications(),
        ]);
    }

    public function agreement(Request $request)
    {
        $finalPrice = (float) $request->query('final', 54.5);

        return view('negotiation.agreement', [
            'property' => MockData::property(),
            'buyer' => MockData::buyer(),
            'seller' => MockData::seller(),
            'specialist' => MockData::specialistById($request->query('specialist')),
            'finalPrice' => $finalPrice,
            'tokenAmount' => round($finalPrice * 0.02, 2),
        ]);
    }
}

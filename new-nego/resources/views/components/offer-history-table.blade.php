{{--
    OfferHistoryTable — every move in a negotiation, oldest to newest.

    The one table both sides read, so it must be neutral: each row states who moved,
    to what, and how far that is from the listed price. Deltas are signed against the
    previous round rather than the listing, because the size of each concession is the
    thing that predicts where a deal lands.

      <x-offer-history-table :listed="56" :rows="$history" />

    Each row: ['by' => 'buyer'|'seller', 'name' => 'Rohan Mehta', 'amount' => 53.0,
               'at' => '11:15 AM', 'note' => '…', 'status' => 'countered']
--}}
@props([
    'rows' => [],
    'listed' => null,
    'title' => 'Offer history',
    'subtitle' => null,
])

@php
    $money = fn ($v) => '₹' . rtrim(rtrim(number_format((float) $v, 2), '0'), '.') . 'L';

    $statuses = [
        'countered' => ['Countered', 'bg-brand-50 text-brand-700 ring-brand-200'],
        'pending'   => ['Awaiting response', 'bg-amber-50 text-amber-700 ring-amber-200'],
        'accepted'  => ['Accepted', 'bg-emerald-50 text-emerald-700 ring-emerald-200'],
        'rejected'  => ['Rejected', 'bg-rose-50 text-rose-700 ring-rose-200'],
        'expired'   => ['Expired', 'bg-slate-100 text-slate-500 ring-slate-200'],
    ];
@endphp

<section {{ $attributes->merge(['class' => 'rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm overflow-hidden']) }}>

    <div class="flex flex-wrap items-end justify-between gap-3 px-4 sm:px-5 py-4 border-b border-slate-100">
        <div class="min-w-0">
            <h2 class="text-[13.5px] font-bold text-slate-900">{{ $title }}</h2>
            <p class="text-[11.5px] text-slate-400 mt-0.5">
                {{ $subtitle ?? count($rows) . ' ' . \Illuminate\Support\Str::plural('move', count($rows)) . ' across this negotiation' }}
            </p>
        </div>

        @if($listed)
            <p class="text-[11.5px] text-slate-400 shrink-0">
                Listed at <span class="font-bold text-slate-700 tabular-nums">{{ $money($listed) }}</span>
            </p>
        @endif
    </div>

    @if(! count($rows))
        <div class="px-4 sm:px-5 py-10 text-center">
            <span class="w-12 h-12 rounded-2xl bg-slate-50 ring-1 ring-slate-100 flex items-center justify-center mx-auto mb-3">
                <x-icon name="scale" class="w-5 h-5 text-slate-300" />
            </span>
            <p class="text-[13px] font-bold text-slate-900">No offers yet</p>
            <p class="text-[12px] text-slate-500 mt-1">The first move will appear here.</p>
        </div>
    @else
        <div class="overflow-x-auto chat-scroll">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70">
                        @foreach(['#', 'From', 'Amount', 'Move', 'vs listed', 'Status', 'Time'] as $col)
                            <th class="px-4 sm:px-5 py-2.5 text-[10.5px] font-bold uppercase tracking-wide text-slate-400 whitespace-nowrap">
                                {{ $col }}
                            </th>
                        @endforeach
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-50">
                    @foreach($rows as $i => $row)
                        @php
                            $prev  = $i > 0 ? (float) $rows[$i - 1]['amount'] : null;
                            $amt   = (float) $row['amount'];
                            $delta = $prev !== null ? round($amt - $prev, 2) : null;
                            $vs    = $listed ? round((($listed - $amt) / $listed) * 100, 1) : null;
                            $isBuyer = ($row['by'] ?? 'buyer') === 'buyer';
                            [$sLabel, $sChip] = $statuses[$row['status'] ?? 'pending'] ?? $statuses['pending'];
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-4 sm:px-5 py-3.5 text-[11.5px] font-bold text-slate-300 tabular-nums">{{ $i + 1 }}</td>

                            <td class="px-4 sm:px-5 py-3.5">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $isBuyer ? 'bg-brand-500' : 'bg-emerald-500' }}"></span>
                                    <div class="min-w-0">
                                        <p class="text-[12.5px] font-semibold text-slate-800 truncate">{{ $row['name'] ?? ($isBuyer ? 'Buyer' : 'Seller') }}</p>
                                        <p class="text-[10.5px] text-slate-400">{{ $isBuyer ? 'Buyer' : 'Seller' }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-4 sm:px-5 py-3.5">
                                <p class="text-[13px] font-bold text-slate-900 tabular-nums">{{ $money($amt) }}</p>
                                @if(! empty($row['note']))
                                    <p class="text-[10.5px] text-slate-400 max-w-[16rem] truncate" title="{{ $row['note'] }}">{{ $row['note'] }}</p>
                                @endif
                            </td>

                            <td class="px-4 sm:px-5 py-3.5 whitespace-nowrap">
                                @if($delta === null)
                                    <span class="text-[11.5px] text-slate-400">Opening</span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-[11.5px] font-bold tabular-nums
                                                 {{ $delta > 0 ? 'text-emerald-600' : ($delta < 0 ? 'text-rose-600' : 'text-slate-400') }}">
                                        <x-icon :name="$delta > 0 ? 'arrow-trending-up' : 'arrow-trending-down'" class="w-3 h-3" />
                                        {{ ($delta > 0 ? '+' : '') . rtrim(rtrim(number_format($delta, 2), '0'), '.') }}L
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 sm:px-5 py-3.5 whitespace-nowrap">
                                @if($vs === null)
                                    <span class="text-[11.5px] text-slate-400">—</span>
                                @else
                                    <span class="text-[11.5px] font-semibold tabular-nums {{ $vs > 0 ? 'text-slate-600' : 'text-amber-600' }}">
                                        {{ $vs > 0 ? number_format($vs, 1) . '% below' : ($vs < 0 ? number_format(abs($vs), 1) . '% above' : 'at listed') }}
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 sm:px-5 py-3.5">
                                <span class="inline-flex items-center h-6 px-2.5 rounded-full text-[10.5px] font-bold ring-1 ring-inset whitespace-nowrap {{ $sChip }}">
                                    {{ $sLabel }}
                                </span>
                            </td>

                            <td class="px-4 sm:px-5 py-3.5 text-[11.5px] text-slate-400 whitespace-nowrap tabular-nums">
                                {{ $row['at'] ?? '—' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>

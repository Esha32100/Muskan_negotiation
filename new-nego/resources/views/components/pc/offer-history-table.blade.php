{{--
    OfferHistoryTable — the round-by-round ledger shown in the negotiation room,
    the deal summary and the admin monitoring view.

        <x-pc.offer-history-table :rows="[
            ['round' => 1, 'by' => 'Buyer', 'party' => 'Rohan Mehta', 'amount' => '₹52.0L',
             'change' => '-7.1%', 'trend' => 'down', 'at' => '12 Mar, 10:02', 'status' => 'countered'],
        ]" />
--}}
@props([
    'rows' => [],
    'title' => 'Offer history',
    'subtitle' => null,
])

<x-pc.data-table id="pc-offer-history" :title="$title" :subtitle="$subtitle"
    :columns="['Round', 'By', 'Amount', 'Change', 'When', 'Status']"
    empty-title="No offers yet" empty-icon="cash-stack" {{ $attributes }}>

    @forelse($rows as $row)
        <tr data-pc-row>
            <td class="fw-bold pc-text-ink">#{{ $row['round'] }}</td>

            <td>
                <div class="d-flex align-items-center gap-2">
                    <x-pc.avatar size="sm" :initials="$row['initials'] ?? mb_substr($row['party'] ?? '?', 0, 1)"
                                 :tone="($row['by'] ?? '') === 'Buyer' ? 'brand' : (($row['by'] ?? '') === 'Specialist' ? 'violet' : 'green')" />
                    <div class="min-w-0">
                        <p class="pc-text-xs fw-semibold pc-text-ink mb-0 pc-truncate">{{ $row['party'] ?? '—' }}</p>
                        <p class="pc-text-xs pc-text-muted mb-0">{{ $row['by'] ?? '' }}</p>
                    </div>
                </div>
            </td>

            <td class="fw-bold pc-text-ink text-nowrap">{{ $row['amount'] }}</td>

            <td>
                @isset($row['change'])
                    <span class="pc-stat__delta pc-stat__delta--{{ $row['trend'] ?? 'flat' }}">{{ $row['change'] }}</span>
                @else
                    <span class="pc-text-muted">—</span>
                @endisset
            </td>

            <td class="pc-text-xs pc-text-muted text-nowrap">{{ $row['at'] ?? '—' }}</td>

            <td>@isset($row['status'])<x-pc.status-badge :status="$row['status']" />@endisset</td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="p-0">
                <x-pc.empty-state bare icon="cash-stack" title="No offers yet"
                                  message="The first offer on this property will open the ledger." />
            </td>
        </tr>
    @endforelse

    <x-slot:footer>{{ $footer ?? '' }}</x-slot:footer>
</x-pc.data-table>

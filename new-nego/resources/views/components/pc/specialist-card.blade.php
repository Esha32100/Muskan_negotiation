{{--
    SpecialistCard — directory tile and the "assign a specialist" picker.

        <x-pc.specialist-card :specialist="[
            'name' => 'Vikram Rao', 'initials' => 'VR', 'verified' => true,
            'expertise' => ['Residential', 'Luxury'], 'languages' => ['English', 'Hindi'],
            'rating' => 4.9, 'reviews' => 212, 'success' => 91, 'experience' => 8,
            'price' => '₹2,500 / session', 'available' => 'Available today', 'href' => '#',
        ]" />
--}}
@props(['specialist' => []])

@php $s = $specialist; @endphp

<article {{ $attributes->class(['pc-card pc-card--hover p-3 h-100 d-flex flex-column position-relative']) }}>
    <div class="d-flex align-items-start gap-3">
        <x-pc.avatar :initials="$s['initials'] ?? '··'" :src="$s['photo'] ?? null" tone="violet" size="lg"
                     :verified="(bool) ($s['verified'] ?? false)" />

        <div class="min-w-0 flex-grow-1">
            <h3 class="pc-text-sm fw-bold pc-text-ink mb-0 pc-truncate">
                <a class="stretched-link text-decoration-none pc-text-ink" href="{{ $s['href'] ?? '#' }}">{{ $s['name'] ?? 'Specialist' }}</a>
            </h3>

            <div class="d-flex align-items-center gap-1 mt-1">
                <i class="bi bi-star-fill" style="color:#f59e0b;font-size:.75rem"></i>
                <span class="pc-text-xs fw-bold pc-text-ink">{{ number_format((float) ($s['rating'] ?? 0), 1) }}</span>
                @isset($s['reviews'])<span class="pc-text-xs pc-text-muted">({{ $s['reviews'] }} deals)</span>@endisset
            </div>

            @isset($s['available'])
                <span class="pc-badge pc-tone-green mt-2"><span class="pc-badge__dot"></span>{{ $s['available'] }}</span>
            @endisset
        </div>
    </div>

    @isset($s['expertise'])
        <div class="d-flex flex-wrap gap-1 mt-3">
            @foreach($s['expertise'] as $tag)
                <span class="pc-badge pc-tone-slate">{{ $tag }}</span>
            @endforeach
        </div>
    @endisset

    <dl class="row g-2 pc-text-xs mb-0 mt-3">
        @isset($s['experience'])
            <div class="col-6"><dt class="pc-text-muted fw-normal">Experience</dt><dd class="fw-bold pc-text-ink mb-0">{{ $s['experience'] }} yrs</dd></div>
        @endisset
        @isset($s['success'])
            <div class="col-6"><dt class="pc-text-muted fw-normal">Success rate</dt><dd class="fw-bold pc-text-ink mb-0">{{ $s['success'] }}%</dd></div>
        @endisset
        @isset($s['languages'])
            <div class="col-12"><dt class="pc-text-muted fw-normal">Languages</dt><dd class="fw-bold pc-text-ink mb-0">{{ implode(', ', $s['languages']) }}</dd></div>
        @endisset
    </dl>

    <div class="d-flex align-items-center justify-content-between gap-2 mt-3 pt-3 border-top">
        <span class="pc-text-sm fw-bold pc-text-ink">{{ $s['price'] ?? '—' }}</span>
        {{ $actions ?? '' }}
    </div>

    {{ $slot }}
</article>

{{--
    Breadcrumbs. Pass an array of [label, href] pairs; a null href renders the
    current page.

        ['breadcrumbs' => [['Seller', route('seller.dashboard')], ['Properties', null]]]
--}}
<nav aria-label="Breadcrumb">
    <ol class="breadcrumb pc-breadcrumb">
        @foreach($breadcrumbs as [$label, $href])
            <li class="breadcrumb-item @if(! $href) active @endif" @if(! $href) aria-current="page" @endif>
                @if($href)<a href="{{ $href }}">{{ $label }}</a>@else{{ $label }}@endif
            </li>
        @endforeach
    </ol>
</nav>

@props(['rating' => 0, 'size' => 'fs-5', 'showNumber' => false, 'reviews' => null])

@php
    $fullStars = floor($rating);
    $halfStar = ($rating - $fullStars) >= 0.5;
    $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
    $displayNumber = $rating == floor($rating) ? (int) $rating : number_format($rating, 1, ',', '.');
@endphp

<span class="d-flex align-items-center gap-1">
    @if($showNumber)
        <span class="{{ $size }} fw-bold text-white">{{ $displayNumber }}</span>
    @endif
    <span class="text-warning {{ $size }}">
        @for($i = 0; $i < $fullStars; $i++)
            <i class="bi bi-star-fill"></i>
        @endfor
        @if($halfStar)
            <i class="bi bi-star-half"></i>
        @endif
        @for($i = 0; $i < $emptyStars; $i++)
            <i class="bi bi-star"></i>
        @endfor
    </span>
</span>
@if($reviews)
    <span class="text-grey small">({{ $reviews }} ulasan)</span>
@endif

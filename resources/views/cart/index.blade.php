@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
<h1>Keranjang</h1>
@php $total = 0; @endphp
@forelse($items as $item)
@php $total += $item->book->price * $item->quantity; @endphp
<div class="bg-navy rounded-libby p-3 mb-3 d-flex gap-3 align-items-center">
  @if($item->book->image)
  <img src="{{ asset('storage/' . $item->book->image) }}" style="width:80px;height:100px;object-fit:cover;" class="rounded-libby">
  @endif
  <div class="flex-grow-1">
    <h6 class="text-white-libby mb-1">{{ $item->book->title }}</h6>
    <p class="text-grey small mb-1">{{ $item->book->author }}</p>
    <p class="text-blue fw-bold mb-1">Rp {{ number_format($item->book->price, 0, ',', '.') }}</p>
    <p class="text-grey small mb-0">Stok: {{ $item->book->stock }}</p>
  </div>
  <div>
    <form method="POST" action="{{ route('cart.update', $item) }}" class="d-flex gap-2 align-items-center">
      @csrf
      @method('PATCH')
      <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->book->stock }}" class="form-control-libby" style="width:80px;">
      <button class="btn btn-outline-libby btn-sm" type="submit">Update</button>
    </form>
    <form method="POST" action="{{ route('cart.destroy', $item) }}" class="mt-2">
      @csrf
      @method('DELETE')
      <button class="btn btn-danger-libby btn-sm">Hapus</button>
    </form>
  </div>
</div>
@empty
<p>Keranjang kosong.</p>
@endforelse

@if($items->count())
<div class="bg-navy rounded-libby p-3">
  <div class="d-flex justify-content-between mb-3">
    <strong class="text-white-libby">Total</strong>
    <strong class="text-blue">Rp {{ number_format($total, 0, ',', '.') }}</strong>
  </div>
  <a href="{{ route('checkout', $items->first()->book) }}" class="btn btn-primary-libby w-100">Checkout</a>
</div>
@endif
@endsection
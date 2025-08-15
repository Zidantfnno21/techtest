@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<div class="row g-3">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <h6 class="text-muted">Jumlah User</h6>
        <h2 class="mb-0">{{ $userCount }}</h2>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <h6 class="text-muted">Jumlah Produk</h6>
        <h2 class="mb-0">{{ $productCount }}</h2>
      </div>
    </div>
  </div>
</div>
@endsection

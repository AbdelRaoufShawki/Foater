@extends('layouts.app')

@section('title','المنتجات')

@section('content')

<main class="main">

  <header>
    <h1>📦 قائمة المنتجات</h1>
    <a href="{{ route('add_product') }}" class="btn primary"><i class="fa-solid fa-plus"></i>اضافه منتج</a>

  </header>

  <main class="products-container">
    <!-- كرت منتج افتراضي -->
    @foreach ($product as $product)

    <div class="product-card">
        <img src="https://via.placeholder.com/150" alt="صورة المنتج">
        <h2>اسم المنتج:{{$product->name}}</h2>
        <p>الفئه: {{$product->cats}}</p>
        <p>السعر: 2{{$product->price}}</p>
        <p>الكمية: {{ $product->quantity }} </p>
        <p>التفاصيل: {{ $product->details }} </p>
        
    </div>
    @endforeach
  </main>

@endsection

<!doctype html>
<lang="ar" dir="rtl">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <title>@yield('title')</title>
  </head>
  <>








<aside class="sidebar" aria-label="القائمة">
  <div class="brand">
    <div class="logo">
      <i class="fa-solid fa-circle-nodes"></i>
    </div>
    <div class="brand-text">
      <div class="brand-title">MyApp</div>
      <div class="brand-sub">منظومة الفواتير</div>
    </div>
  </div>

  <nav class="nav">
    <a href="{{ route('index') }}" class="nav-item active"><i class="fa-solid fa-chart-pie"></i><span>الرئيسية</span></a>
    <a href="{{ route('invoices') }}" class="nav-item"><i class="fa-solid fa-file-invoice"></i><span>الفواتير</span></a >
    <a href="{{ route('client') }}" class="nav-item"><i class="fa-solid fa-users"></i><span>العملاء</span></a >
    <a href="{{ route("staf") }}" class="nav-item"><i class="fa-solid fa-users"></i><span>الموظفين</span></a >
    <a href="{{ route('products') }}" class="nav-item"><i class="fa-solid fa-users"></i><span>المنتجات</span></a >
    <a href="{{ route('suppliers') }}" class="nav-item"><i class="fa-solid fa-users"></i><span>الموردين</span></a >
    <a href="{{ route('reports') }}" class="nav-item"><i class="fa-solid fa-chart-line"></i><span>التقارير</span></a >
    <a href="" class="nav-item"><i class="fa-solid fa-gear"></i><span>الإعدادات</span></a>
  </nav>
</aside>




@yield('content')


  <script src="{{ asset('js/main.js') }}"></script>

  </body>
</html>


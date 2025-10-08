@extends('layouts.app')

@section('title','لوجه التحكم')


@section('content')
  <main class="main">
    <header class="topbar">
      <div class="left">
        <h1 class="page-title">لوحة التحكم</h1>
        <p class="page-sub">نظرة عامة وإحصاءات سريعة</p>
      </div>
    </header>
    <!-- CARDS: أربعة جنب بعض -->
    <section class="cards">
      <article class="card" data-card="sales">
        <div class="card-top">
          <div class="card-icon"><i class="fa-solid fa-wallet"></i></div>
          <div class="card-title">إجمالي المبيعات</div>
        </div>
        <div class="card-value">{{\App\Models\Invoice::sum('total')}}<span class="card-currency">ج.م</span></div>
        <div class="card-sub">خلال 30 يوم</div>
      </article>

      <article class="card" data-card="invoices">
        <div class="card-top">
          <div class="card-icon"><i class="fa-solid fa-file-invoice"></i></div>
          <div class="card-title">الفواتير</div>
        </div>
        <div class="card-value">{{\App\Models\Invoice::count() }}</div>
        <div class="card-sub">مصدرة</div>
      </article>

      <article class="card" data-card="customers">
        <div class="card-top">
          <div class="card-icon"><i class="fa-solid fa-users"></i></div>
          <div class="card-title">العملاء</div>
        </div>
        <div class="card-value">{{\App\Models\Client::count() }}</div>
        <div class="card-sub">نشطون</div>
      </article>

      <article class="card" data-card="revenue">
        <div class="card-top">
          <div class="card-icon"><i class="fa-solid fa-coins"></i></div>
          <div class="card-title">اجمالي المرتبات</div>
        </div>
        <div class="card-value">{{\App\Models\Staf::sum('salary')}}<span class="card-currency">ج.م</span></div>
        <div class="card-sub">هذا الشهر</div>
      </article>
      <article class="card" data-card="sales">
        <div class="card-top">
          <div class="card-icon"><i class="fa-solid fa-wallet"></i></div>
          <div class="card-title">إجمالي المنتجات</div>
        </div>
        <div class="card-value">{{\App\Models\Product::count() }}<span class="card-currency"></span></div>
      </article>

      <article class="card" data-card="invoices">
        <div class="card-top">
          <div class="card-icon"><i class="fa-solid fa-file-invoice"></i></div>
          <div class="card-title">الموردين</div>
        </div>
        <div class="card-value">{{\App\Models\Supplier::count() }}</div>
        <div class="card-sub">مصدرة</div>
      </article>

      <article class="card" data-card="customers">
        <div class="card-top">
          <div class="card-icon"><i class="fa-solid fa-users"></i></div>
          <div class="card-title">الموظفين</div>
        </div>
        <div class="card-value">{{\App\Models\Staf::count() }}</div>
        <div class="card-sub">نشطون</div>
      </article>

      <article class="card" data-card="revenue">
        <div class="card-top">
          <div class="card-icon"><i class="fa-solid fa-coins"></i></div>
          <div class="card-title">المصروفات</div>
        </div>
        <div class="card-value">{{\App\Models\Supplier::sum('balance')}}<span class="card-currency">ج.م</span></div>
        <div class="card-sub">هذا الشهر</div>
      </article>
    </section>

    <!-- جدول الفواتير تحت الكروت -->
    <section class="table-card">
      <div class="table-head">
        <h3>أحدث الفواتير</h3>
        <div class="table-actions">
          <input id="search" placeholder="ابحث بالرقم أو اسم العميل..." />
          <button class="btn ghost" id="exportBtn"><i class="fa-solid fa-file-export"></i> تصدير</button>
        </div>
      </div>

      <div class="table-wrap">
        <table class="invoices-table" aria-label="قائمة الفواتير">
          <thead>
            <tr>
              <th>الرقم</th>
              <th>العميل</th>
              <th>الهاتف</th>
              <th>التاريخ</th>
              <th>الإجمالي</th>
              <th>التحكم</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($invoices as $invoice)
            <tr>
                <td>{{$invoice->id}}</td>
                <td>{{$invoice->name}}</td>
                <td>{{$invoice->phone}}</td>
                <td>{{$invoice->created_at}}</td>
                <td>{{$invoice->total}}</td>
                <td>
                    <a href="{{ route('edit_invoice',$invoice->id) }}" class="edit">Edit</a>
                    <a href="{{ route('delete_invoice',$invoice->id) }}" class="delete">Delete</a>
                </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </section>
    {{-- <section class="table-card">
      <div class="table-head">
        <h3>أحدث الفواتير</h3>
        <div class="table-actions">
          <input id="search" placeholder="ابحث بالرقم أو اسم العميل..." />
          <button class="btn ghost" id="exportBtn"><i class="fa-solid fa-file-export"></i> تصدير</button>
        </div>
      </div>

      <div class="table-wrap">
        <table class="staf-table" aria-label="قائمة العمال">
          <thead>
            <tr>
              <th>الرقم</th>
              <th>العامل</th>
              <th>الهاتف</th>
              <th>العنوان</th>
              <th>المرتب</th>
              <th>التحكم</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($staf as $staf)
            <tr>
                <td>{{$staf->id}}</td>
                <td>{{$staf->name}}</td>
                <td>{{$staf->phone}}</td>
                <td>{{$staf->created_at}}</td>
                <td>{{$staf->total}}</td>
                <td>
                    <a href="{{ route('edit_staf',$staf->id) }}" class="edit">Edit</a>
                    <a href="{{ route('delete_staf',$staf->id) }}" class="delete">Delete</a>
                </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </section> --}}
  </main>

@endsection

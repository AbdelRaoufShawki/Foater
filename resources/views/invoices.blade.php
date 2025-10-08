@extends('layouts.app')
@section('title','الفواتير')

@section('content')
  <main class="main">
    <header class="topbar">
      <div class="left">
        <h1 class="page-title">الفواتير</h1>
        <p class="page-sub">نظرة عامة علي الاحصائيات</p>
      </div>

      <div class="right">
        <div class="actions">
          <a href="{{ route('create_invoice') }}" class="btn primary"><i class="fa-solid fa-plus"></i> إنشاء فاتورة</a>
          <button class="icon-btn" id="notifBtn" title="الإشعارات"><i class="fa-solid fa-bell"></i></button>
        </div>
      </div>
    </header>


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
          <tbody >
            @foreach ($invoice as $invoice)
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

  </main>

@endsection

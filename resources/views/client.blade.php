@extends('layouts.app')

@section('title','العملاء')

@section('content')
  <main class="main">
    <header class="topbar">
      <div class="left">
        <h1 class="page-title">العملاء</h1>
        <p class="page-sub">نظرة عامة علي العملاء</p>
      </div>

      <div class="right">
        <div class="actions">
          <a href="{{ route('add_client') }}" class="btn primary"><i class="fa-solid fa-plus"></i>اضافه عميل</a>
          <button class="icon-btn" id="notifBtn" title="الإشعارات"><i class="fa-solid fa-bell"></i></button>
        </div>
      </div>
    </header>


    <!-- جدول الفواتير تحت الكروت -->
    <main class="main-content">
        <!-- Clients Section -->
        <section id="clients" class="content-section active">
            <div class="section-header">
                <h1 data-translate="clients.title">Client Management</h1>
            </div>

            <div class="clients-grid">
            @foreach ($client as $client)

                <div class="client-card">
                    <div class="client-avatar">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="client-info">
                        <h3>{{$client->name}}</h3>
                        <p> رقم الهاتف  {{$client->phone}} </p>
                        <p> رقم القومي {{$client->nid}}</p>
                        <p> العنوان  {{$client->address}}</p>
                    </div>
                    <div class="client-stats">
                        <div class="stat">
                            <span class="stat-label" data-translate="clients.invoices">الفواتير</span>
                            <span class="stat-value">5</span>
                        </div>
                        <div class="stat">
                            <span class="stat-label" data-translate="clients.total">اجمالي الفلوس</span>
                            <span class="stat-value">12,500</span>
                        </div>
                    </div>
                    <div class="client-actions">
                    <a href="{{ route('edit_client',$client->id) }}" class="edit">Edit</a>
                    <a href="{{ route('delete_client',$client->id) }}" class="delete">Delete</a>
                    </div>
                </div>
                @endforeach

            </div>
        </section>

        <!-- Create Invoice Section -->

    </main>

  </main>

@endsection

@extends('layouts.app')

@section('title','الموظفين')
@section('content')


  <main class="main">
    <header class="topbar">
      <div class="left">
        <h1 class="page-title">العاملين</h1>
        <p class="page-sub">نظرة عامة علي العمال</p>
      </div>

      <div class="right">
        <div class="actions">
          <a href="{{ route('add_staf') }}" class="btn primary"><i class="fa-solid fa-plus"></i>اضافه عامل</a>
          <button class="icon-btn" id="notifBtn" title="الإشعارات"><i class="fa-solid fa-bell"></i></button>
        </div>
      </div>
    </header>


    <!-- جدول الفواتير تحت الكروت -->
    <main class="main-content">
        <!-- Clients Section -->
        <section id="clients" class="content-section active">
            <div class="section-header">
                <h1 data-translate="clients.title">Staf Management</h1>
            </div>

            <div class="clients-grid">
                @foreach ($staf as $staf)

                <div class="client-card">
                    <div class="client-avatar">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="client-info">
                        <h3>اسم الموظف: {{$staf->name}}</h3>
                        <p>اسم الوظيفه: {{$staf->JobName}}</p>
                        <p>رقم الهاتف: {{$staf->phone}}</p>
                        <p>الرقم القومي: {{$staf->nid}}</p>
                        <p>المرتب: {{$staf->salary}}</p>
                        <p>التاريخ: {{$staf->created_at}}</p>
                    </div>

                    <div class="client-actions">
                    <a href="{{ route('edit_staf',$staf->id) }}" class="edit">Edit</a>
                    <a href="{{ route('delete_staf',$staf->id) }}" class="delete">Delete</a>
                    </div>
                </div>

                @endforeach
            </div>
        </section>

        <!-- Create Invoice Section -->

    </main>

  </main>

  @endsection

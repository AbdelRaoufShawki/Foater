@extends('layouts.app')

@section('title','الموردين')

@section('content')
  <main class="main">
<main>
  <div class="container">
    <header>
      <h1>📦 إدارة الموردين</h1>
      <a href="{{ route('add_supplier') }}" id="addSupplierBtn">➕ إضافة مورد</a>
    </header>

    <table id="suppliersTable">
      <thead>
        <tr>
          <th>الاسم</th>
          <th>رقم الهاتف</th>
          <th>الرقم القومي</th>
          <th>العنوان</th>
          <th>الرصيد</th>
          <th>إجراءات</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($supplier as $supplier)
        <tr>
            <td>{{$supplier->name}}</td>
            <td>{{$supplier->phone}}</td>
            <td>{{$supplier->nid}}</td>
            <td>{{$supplier->address}}</td>
            <td>{{$supplier->balance}}</td>
                <td>
                    <a href="{{ route('edit_supplier',$supplier->id) }}" class="edit">Edit</a>
                    <a href="{{ route('delete_supplier',$supplier->id) }}" class="delete">Delete</a>
                </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</main>

@endsection

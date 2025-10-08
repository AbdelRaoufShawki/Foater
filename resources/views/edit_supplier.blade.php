<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>إضافة مورد جديد</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div class="sup">
  <div class="container-add">
    <h1 >➕ تعديل المورد </h1>

    <form id="addSupplierForm" action="{{ route('update_supplier',$supplier->id) }}" method="POST">
        @csrf
      <div class="form-group">
        <label for="name">اسم المورد</label>
        <input type="text" id="name" name="name" value="{{ $supplier->name }}"   required>
      </div>

      <div class="form-group">
        <label for="phone">رقم الهاتف</label>
        <input type="text" id="phone" name="phone" value="{{ $supplier->phone }}" required>
      </div>

      <div class="form-group">
        <label for="nid">الرقم القومي</label>
        <input type="text" id="nid" name="nid" value="{{ $supplier->nid }}" required>
      </div>

      <div class="form-group">
        <label for="address">العنوان</label>
        <input type="text" id="address" name="address" value="{{ $supplier->address }}" required>
      </div>

      <div class="form-group">
        <label for="balance">الرصيد الابتدائي</label>
        <input type="number" id="balance" name="balance" value="{{ $supplier->balance }}" required>
      </div>

      <div class="btns">
        <button type="submit">💾 تعديل المورد</button>
        <button type="button" onclick="window.location.href='suppliers.html'">🔙 رجوع</button>
      </div>
    </form>
  </div>
</div>

  <script src="js/main.js"></script>
</body>
</html>

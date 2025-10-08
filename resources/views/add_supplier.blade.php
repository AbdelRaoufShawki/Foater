<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>إضافة مورد جديد</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="sup">
  <div class="container-add">
    <h1 >➕ إضافة مورد جديد</h1>

    <form id="addSupplierForm" action="{{ route('supplier_store') }}" method="POST">
        @csrf
      <div class="form-group">
        <label for="name">اسم المورد</label>
        <input type="text" id="name" name="name" placeholder="ادخل اسم المورد" required>
      </div>

      <div class="form-group">
        <label for="phone">رقم الهاتف</label>
        <input type="text" id="phone" name="phone" placeholder="ادخل رقم الهاتف" required>
      </div>

      <div class="form-group">
        <label for="nid">الرقم القومي</label>
        <input type="text" id="nid" name="nid" placeholder="ادخل الرقم القومي" required>
      </div>

      <div class="form-group">
        <label for="address">العنوان</label>
        <input type="text" id="address" name="address" placeholder="ادخل عنوان المورد" required>
      </div>

      <div class="form-group">
        <label for="balance">الرصيد الابتدائي</label>
        <input type="number" id="balance" name="balance" placeholder="ادخل الرصيد" required>
      </div>

      <div class="btns">
        <button type="submit">💾 حفظ المورد</button>
        <button type="button" onclick="window.location.href='suppliers.html'">🔙 رجوع</button>
      </div>
    </form>
  </div>
</div>

  <script src="main.js"></script>
</body>
</html>

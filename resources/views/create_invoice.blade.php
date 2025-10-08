<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>تسجيل فاتورة</title>
  <style>
    body {
      font-family: "Cairo", sans-serif;
      background-color: #121212;
      color: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    form {
      background-color: #1e1e1e;
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 0 15px rgba(0, 255, 255, 0.1);
      width: 320px;
    }

    h2 {
      text-align: center;
      color: #00e6e6;
      margin-bottom: 20px;
    }

    label {
      display: block;
      margin-bottom: 5px;
      color: #bbb;
    }

    input {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: none;
      border-radius: 8px;
      background-color: #2a2a2a;
      color: #fff;
    }

    button {
      width: 100%;
      padding: 10px;
      border: none;
      border-radius: 8px;
      background-color: #00e6e6;
      color: #000;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background-color: #00cccc;
    }
  </style>
</head>
<body>

  <form action="{{ route('invoice_store') }}" method="POST">
    @csrf
    <h2>فاتورة جديدة</h2>

    <label for="name">اسم العميل</label>
    <input type="text" id="name" name="name" placeholder="ادخل اسم العميل" required>

    <label for="phone">رقم العميل</label>
    <input type="text" id="phone" name="phone" placeholder="ادخل رقم العميل" required>

    <label for="product">اسم المنتج</label>
    <input type="text" id="product" name="product" placeholder="ادخل اسم المنتج" required>

    <label for="qty">الكمية</label>
    <input type="number" id="qty" name="qty" placeholder="ادخل الكمية" required>

    <label for="price">السعر</label>
    <input type="number" id="price" name="price" placeholder="ادخل السعر" required>

    <label for="total">الإجمالي</label>
    <input type="number" id="total" name="total" placeholder="الإجمالي" readonly>

    <button type="submit">تسجيل الفاتورة</button>
  </form>

  <script>
    const qty = document.getElementById('qty');
    const price = document.getElementById('price');
    const total = document.getElementById('total');

    function calcTotal() {
      total.value = (qty.value * price.value) || 0;
    }

    qty.addEventListener('input', calcTotal);
    price.addEventListener('input', calcTotal);
  </script>

</body>
</html>

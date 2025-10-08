<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>إضافة منتج جديد</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="adpr">
  <div class="container-apr">
    <h1>إضافة منتج جديد</h1>

    <form action="{{ route('product_store') }}" method="post" enctype="multipart/form-data" class="product-form">
        @csrf
      <div class="form-group">
        <label for="name">اسم المنتج <span>*</span></label>
        <input type="text" id="name" name="name" placeholder="اكتب اسم المنتج" required>
      </div>

      <div class="form-group">
        <label for="category">التصنيف</label>
        <input type="text" name="cats" id="">
      </div>

      <div class="form-group">
        <label for="price">السعر (EGP) <span>*</span></label>
        <input type="number" id="price" name="price" placeholder="أدخل السعر" required>
      </div>

      <div class="form-group">
        <label for="quantity">الكمية</label>
        <input type="number" id="quantity" name="quantity" placeholder="أدخل الكمية">
      </div>

      <div class="form-group full">
        <label for="details">وصف المنتج</label>
        <textarea id="description" name="details" rows="4" placeholder="اكتب وصف المنتج"></textarea>
      </div>

      <div class="actions">
        <button type="submit" class="btn-primary">حفظ المنتج</button>
        <button type="reset" class="btn-secondary">إعادة تعيين</button>
      </div>
    </form>
  </div>
  </div>
</body>
</html>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>إضافة عميل</title>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@500&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Cairo', sans-serif;
      background-color: #0d1117;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }

    .form-container {
      background-color: #161b22;
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0 0 25px rgba(0,0,0,0.4);
      width: 350px;
      transition: 0.3s;
    }

    .form-container:hover {
      box-shadow: 0 0 35px rgba(255,255,255,0.1);
      transform: translateY(-3px);
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #58a6ff;
    }

    label {
      display: block;
      margin-bottom: 5px;
      font-size: 15px;
      color: #c9d1d9;
    }

    input {
      width: 100%;
      padding: 10px;
      margin-bottom: 20px;
      border: none;
      border-radius: 10px;
      background-color: #21262d;
      color: #fff;
      font-size: 14px;
      transition: 0.2s;
    }

    input:focus {
      outline: none;
      background-color: #30363d;
      box-shadow: 0 0 0 2px #58a6ff;
    }

    button {
      width: 100%;
      background-color: #238636;
      border: none;
      padding: 12px;
      border-radius: 10px;
      color: #fff;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background-color: #2ea043;
    }
  </style>
</head>
<body>

  <div class="form-container">
    <h2>تعديل بيانات الموظف </h2>
    <form action="{{ route('update_staf',$staf->id) }}" method="POST">
        @csrf
      <label for="name">اسم العامل</label>
      <input type="text" id="name" name="name"  value="{{ $staf->name }}" required>

      <label for="JobName">اسم الوظيفه</label>
      <input type="text" id="JobName" name="JobName" value="{{ $staf->JobName }}" required>

      <label for="phone">رقم الهاتف</label>
      <input type="text" id="phone" name="phone" value="{{ $staf->phone }}" required>

      <label for="nid">الرقم القومي</label>
      <input type="text" id="nid" name="nid" value="{{ $staf->nid }}" required>

      <label for="salary">المرتب</label>
      <input type="text" id="salary" name="salary" value="{{ $staf->salary }}">

      <button type="submit">تعديل العامل</button>
    </form>
  </div>

</body>
</html>

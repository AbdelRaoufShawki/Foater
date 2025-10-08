@extends('layouts.app')

@section('title','التقارير')

@section('content')

  <main class="main">

  <header class="topbar">
    <h1>لوحة التقارير</h1>
    <div class="controls">
      <label for="monthSelect">اختر شهر:</label>
      <input type="month" id="monthSelect" />
      <button id="refreshBtn">تحديث</button>
      <button id="exportCsvBtn">تصدير CSV</button>
    </div>
  </header>

  <main class="container-rep">
    <!-- KPI Boxes -->
    <section class="kpis">
      <div class="kpi-card">
        <div class="kpi-title">إجمالي الإيرادات</div>
        <div id="kpiRevenue" class="kpi-value">{{\App\Models\Invoice::sum('total')}} ج.م</div>
      </div>
      <div class="kpi-card">
        <div class="kpi-title">إجمالي الضرائب</div>
        <div id="kpiTax" class="kpi-value">0 ج.م</div>
      </div>
      <div class="kpi-card">
        <div class="kpi-title">عدد الفواتير</div>
        <div id="kpiInvoices" class="kpi-value">{{\App\Models\Invoice::count() }}</div>
      </div>
      <div class="kpi-card">
        <div class="kpi-title">فواتير متأخرة</div>
        <div id="kpiOverdue" class="kpi-value">0</div>
      </div>
    </section>

    <!-- Chart + Top Clients -->
    <section class="middle-row">
      <div class="chart-card">
        <h3>المبيعات حسب الشهر</h3>
        <canvas id="salesChart" width="600" height="300"></canvas>
      </div>

      <div class="top-clients-card">
        <h3>أكتر العملاء شراءً</h3>
        <ol id="topClientsList">
          <!-- تتم تعبئتها ديناميكياً -->
        </ol>
      </div>
    </section>

    <!-- Table -->
    <section class="table-card">
      <h3>قائمة الفواتير</h3>
      <div class="table-controls">
        <input id="searchInput" placeholder="ابحث عن رقم الفاتورة أو العميل..." />
        <select id="statusFilter">
          <option value="all">كل الحالات</option>
          <option value="paid">مدفوعة</option>
          <option value="unpaid">غير مدفوعة</option>
          <option value="partial">مدفوعة جزئياً</option>
          <option value="overdue">متأخرة</option>
        </select>
      </div>
      <table id="invoicesTable">
        <thead>
          <tr>
            <th>رقم الفاتورة</th>
            <th>العميل</th>
            <th>التاريخ</th>
            <th>الاستحقاق</th>
            <th>الحالة</th>
            <th>الإجمالي</th>
          </tr>
        </thead>
        <tbody>
          <!-- تتم تعبئتها ديناميكياً -->
        </tbody>
      </table>
    </section>
  </main>
  </main>
  <footer class="footer">
    <small>نظام تقارير الفواتير — تم التصميم بـ HTML/CSS/JS</small>
  </footer>

@endsection

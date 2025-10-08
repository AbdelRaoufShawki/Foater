/* صفحة عربية فقط — لا تغير لغة
   - يملأ جدول الفواتير كمثال
   - أنيميشن الدخول على الكروت
   - بحث بسيط في الجدول
*/

(() => {
  const invoicesBody = document.getElementById('invoicesBody');
  const searchInput = document.getElementById('search');

  // بيانات تجريبية للفواتير
  const invoices = [
    { id: '0001', customer: 'علي أحمد', date: '2025-10-01', total: 250.00, status: 'paid' },
    { id: '0002', customer: 'منى محمد', date: '2025-10-02', total: 120.50, status: 'pending' },
    { id: '0003', customer: 'شركة النيل', date: '2025-10-03', total: 980.25, status: 'paid' },
    { id: '0004', customer: 'سارة علي', date: '2025-10-05', total: 45.00, status: 'cancel' }
  ];

  function renderInvoices(list = invoices) {
    invoicesBody.innerHTML = '';
    list.forEach(inv => {
      const tr = document.createElement('tr');
      const statusClass = inv.status === 'paid' ? 'status-paid' : (inv.status === 'pending' ? 'status-pending' : 'status-cancel');
      tr.innerHTML = `
        <td>#${inv.id}</td>
        <td>${escapeHtml(inv.customer)}</td>
        <td>${inv.date}</td>
        <td>${inv.total.toFixed(2)} ج.م</td>
        <td><span class="status-pill ${statusClass}">${statusText(inv.status)}</span></td>
      `;
      invoicesBody.appendChild(tr);
    });
  }

  function statusText(s) {
    if (s === 'paid') return 'مدفوعة';
    if (s === 'pending') return 'معلقة';
    return 'ملغاة';
  }

  function escapeHtml(s){ return String(s).replace(/[&<>"']/g, c=> ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":"&#39;"}[c])); }

  // بحث فوري
  if (searchInput) {
    searchInput.addEventListener('input', e => {
      const q = e.target.value.trim().toLowerCase();
      if (!q) return renderInvoices();
      const filtered = invoices.filter(inv => inv.id.includes(q) || inv.customer.toLowerCase().includes(q));
      renderInvoices(filtered);
    });
  }

  // أنيميشن دخول: أضف كلاس anim للكروت مع تأخيرات
  document.querySelectorAll('.card').forEach((el, i) => {
    el.style.animationDelay = (i * 120) + 'ms';
    el.classList.add('anim');
  });

  // init
  renderInvoices();
})();


// create

// بيانات تجريبية مثال (لو حتوصل بيانات من الباك إند، غيّر الجزء ده بحيث يعمل fetch للـ API)
const sampleData = {
  invoices: [
    { id: 1, number: "INV-001", customer: "شركة النيل", date: "2025-09-05", due_date: "2025-09-20", status: "paid", total: 15000, tax: 2250 },
    { id: 2, number: "INV-002", customer: "مؤسسة الشرق", date: "2025-09-12", due_date: "2025-10-12", status: "unpaid", total: 8000, tax: 1200 },
    { id: 3, number: "INV-003", customer: "ش. تراسة", date: "2025-08-21", due_date: "2025-09-05", status: "overdue", total: 3200, tax: 480 },
    { id: 4, number: "INV-004", customer: "شركة النيل", date: "2025-09-03", due_date: "2025-09-30", status: "partial", total: 5000, tax: 750 },
    { id: 5, number: "INV-005", customer: "مؤسسة الشرق", date: "2025-07-15", due_date: "2025-08-15", status: "paid", total: 4200, tax: 630 },
    // ضيف بيانات أكتر لو حبّيت
  ]
};

/* ----- Helpers ----- */
const formatCurrency = (v) => {
  return new Intl.NumberFormat('ar-EG', { style: 'currency', currency: 'EGP', maximumFractionDigits: 2 }).format(v);
};

const el = (id) => document.getElementById(id);

/* ----- DOM Elements ----- */
const kpiRevenue = el('kpiRevenue');
const kpiTax = el('kpiTax');
const kpiInvoices = el('kpiInvoices');
const kpiOverdue = el('kpiOverdue');
const invoicesTableBody = document.querySelector('#invoicesTable tbody');
const topClientsList = el('topClientsList');
const searchInput = el('searchInput');
const statusFilter = el('statusFilter');
const monthSelect = el('monthSelect');
const refreshBtn = el('refreshBtn');
const exportCsvBtn = el('exportCsvBtn');

/* ----- Main render function ----- */
function render(data) {
  // KPIs
  const totalRevenue = data.invoices.reduce((s, inv) => s + inv.total, 0);
  const totalTax = data.invoices.reduce((s, inv) => s + (inv.tax || 0), 0);
  const invoicesCount = data.invoices.length;
  const overdueCount = data.invoices.filter(i => i.status === 'overdue').length;

  kpiRevenue.textContent = formatCurrency(totalRevenue);
  kpiTax.textContent = formatCurrency(totalTax);
  kpiInvoices.textContent = invoicesCount;
  kpiOverdue.textContent = overdueCount;

  // Table
  invoicesTableBody.innerHTML = '';
  data.invoices.forEach(inv => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${inv.number}</td>
      <td>${inv.customer}</td>
      <td>${inv.date}</td>
      <td>${inv.due_date}</td>
      <td class="status-${inv.status}">${statusLabel(inv.status)}</td>
      <td>${formatCurrency(inv.total)}</td>
    `;
    invoicesTableBody.appendChild(tr);
  });

  // Top clients
  const clientsAgg = {};
  data.invoices.forEach(i => {
    clientsAgg[i.customer] = (clientsAgg[i.customer] || 0) + i.total;
  });
  const sortedClients = Object.entries(clientsAgg)
    .sort((a,b)=> b[1]-a[1])
    .slice(0,5);
  topClientsList.innerHTML = '';
  sortedClients.forEach(([name, amt])=>{
    const li = document.createElement('li');
    li.textContent = `${name} — ${formatCurrency(amt)}`;
    topClientsList.appendChild(li);
  });

  // Chart
  renderChart(data.invoices);
}

/* ----- Status label helper ----- */
function statusLabel(s){
  switch(s){
    case 'paid': return 'مدفوعة';
    case 'unpaid': return 'غير مدفوعة';
    case 'partial': return 'مدفوعة جزئياً';
    case 'overdue': return 'متأخرة';
    default: return s;
  }
}

/* ----- Simple canvas chart (مبيعات كل شهر) ----- */
function renderChart(invoices) {
  const canvas = el('salesChart');
  const ctx = canvas.getContext('2d');
  // تحضير بيانات للأشهر الستة الأخيرة
  const months = getLastNMonthsLabels(6);
  const totals = months.map(m => {
    // m like "2025-09"
    return invoices
      .filter(i => i.date.startsWith(m))
      .reduce((s,inv)=> s + inv.total, 0);
  });

  // مسح الكانڤاس
  ctx.clearRect(0,0,canvas.width,canvas.height);

  // إعدادات الرسم
  const padding = 40;
  const chartW = canvas.width - padding*2;
  const chartH = canvas.height - padding*2;
  const maxVal = Math.max(...totals, 100);
  // محاور
  ctx.strokeStyle = '#e6e9ef';
  ctx.lineWidth = 1;
  // خطوط الشبكة الأفقية
  for(let i=0;i<=4;i++){
    const y = padding + (chartH/4)*i;
    ctx.beginPath();
    ctx.moveTo(padding, y);
    ctx.lineTo(padding+chartW, y);
    ctx.stroke();
  }

  // رسم الخط البياني
  ctx.beginPath();
  totals.forEach((v, idx) => {
    const x = padding + (chartW/(months.length-1 || 1)) * idx;
    const y = padding + chartH - (v / maxVal) * chartH;
    if(idx===0) ctx.moveTo(x,y); else ctx.lineTo(x,y);
  });
  ctx.strokeStyle = '#0d6efd';
  ctx.lineWidth = 3;
  ctx.stroke();

  // نقاط
  totals.forEach((v, idx) => {
    const x = padding + (chartW/(months.length-1 || 1)) * idx;
    const y = padding + chartH - (v / maxVal) * chartH;
    ctx.beginPath();
    ctx.arc(x,y,4,0,Math.PI*2);
    ctx.fillStyle = '#0d6efd';
    ctx.fill();
    // القيمة فوق النقطة
    ctx.font = '12px Tahoma';
    ctx.fillStyle = '#374151';
    ctx.textAlign = 'center';
    ctx.fillText(formatSimpleNumber(v), x, y - 10);
  });

  // تسميات المحور السفلي
  months.forEach((m, idx) => {
    const x = padding + (chartW/(months.length-1 || 1)) * idx;
    ctx.font = '12px Tahoma';
    ctx.fillStyle = '#6b7280';
    ctx.textAlign = 'center';
    ctx.fillText(monthLabelShort(m), x, padding + chartH + 18);
  });
}

function formatSimpleNumber(n){
  if (n >= 1000000) return (n/1000000).toFixed(1)+'M';
  if (n >= 1000) return (n/1000).toFixed(1)+'k';
  return n;
}
function monthLabelShort(m){ // m = "YYYY-MM"
  const [y,mm] = m.split('-');
  const monthsAr = ['يناير','فبراير','مارس','أبريل','مايو','يونيو','يوليو','أغسطس','سبتمبر','أكتوبر','نوفمبر','ديسمبر'];
  return monthsAr[Number(mm)-1].slice(0,3) + ' ' + y;
}
function getLastNMonthsLabels(n){
  const res = [];
  const now = new Date();
  for(let i = n-1; i >= 0; i--){
    const d = new Date(now.getFullYear(), now.getMonth() - i, 1);
    const y = d.getFullYear();
    const m = String(d.getMonth()+1).padStart(2,'0');
    res.push(`${y}-${m}`);
  }
  return res;
}

/* ----- Filters & Search ----- */
function applyFiltersAndRender(){
  let data = JSON.parse(JSON.stringify(sampleData)); // clone
  const q = searchInput.value.trim().toLowerCase();
  const status = statusFilter.value;
  const month = monthSelect.value; // YYYY-MM

  data.invoices = data.invoices.filter(inv => {
    let ok = true;
    if(q){
      ok = inv.number.toLowerCase().includes(q) || inv.customer.toLowerCase().includes(q);
    }
    if(ok && status !== 'all'){
      ok = inv.status === status;
    }
    if(ok && month){
      ok = inv.date.startsWith(month);
    }
    return ok;
  });

  render(data);
}

/* ----- Export CSV ----- */
function exportToCSV(){
  // export the currently visible table rows
  const rows = Array.from(document.querySelectorAll('#invoicesTable tbody tr'));
  if(rows.length === 0) { alert('مافيش بيانات للتصدير'); return; }
  const csv = [];
  csv.push(['رقم الفاتورة','العميل','التاريخ','الاستحقاق','الحالة','الإجمالي']);
  rows.forEach(r=>{
    const cols = Array.from(r.children).map(td => td.textContent.replace(/,/g,''));
    csv.push(cols);
  });
  const csvContent = csv.map(e => e.join(',')).join('\n');
  const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = `invoices_${new Date().toISOString().slice(0,10)}.csv`;
  a.click();
  URL.revokeObjectURL(url);
}

/* ----- Events ----- */
searchInput.addEventListener('input', applyFiltersAndRender);
statusFilter.addEventListener('change', applyFiltersAndRender);
monthSelect.addEventListener('change', applyFiltersAndRender);
refreshBtn.addEventListener('click', applyFiltersAndRender);
exportCsvBtn.addEventListener('click', exportToCSV);

/* ----- Init ----- */
(function init(){
  // ضع قيمة افتراضية للشهر الحالي
  const now = new Date();
  monthSelect.value = `${now.getFullYear()}-${String(now.getMonth()+1).padStart(2,'0')}`;
  applyFiltersAndRender();
})();


// start suppliers

const addSupplierBtn = document.getElementById("addSupplierBtn");
const addSupplierModal = document.getElementById("addSupplierModal");
const cancelBtn = document.getElementById("cancelBtn");
const supplierForm = document.getElementById("supplierForm");
const suppliersTable = document.getElementById("suppliersTable").querySelector("tbody");

// فتح المودال
addSupplierBtn.onclick = () => {
  addSupplierModal.style.display = "flex";
};

// إغلاق المودال
cancelBtn.onclick = () => {
  addSupplierModal.style.display = "none";
};

// حفظ المورد الجديد
supplierForm.onsubmit = (e) => {
  e.preventDefault();

  const name = document.getElementById("name").value;
  const phone = document.getElementById("phone").value;
  const email = document.getElementById("email").value;
  const address = document.getElementById("address").value;
  const balance = document.getElementById("balance").value;

  const row = document.createElement("tr");
  row.innerHTML = `
    <td>${name}</td>
    <td>${phone}</td>
    <td>${email}</td>
    <td>${address}</td>
    <td>${balance}</td>
    <td class="actions">
      <button onclick="editSupplier(this)">✏️</button>
      <button onclick="deleteSupplier(this)">🗑️</button>
    </td>
  `;

  suppliersTable.appendChild(row);
  supplierForm.reset();
  addSupplierModal.style.display = "none";
};

// حذف المورد
function deleteSupplier(btn) {
  btn.closest("tr").remove();
}

// تعديل المورد (بسيطة للتجربة)
function editSupplier(btn) {
  alert("ميزة التعديل هتضاف قريبًا 😎");
}


// 


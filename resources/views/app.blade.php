<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Leo AI – سیستم گیم‌نت</title>
<style>
  :root { --bg:#f6f7f9; --card:#fff; --text:#1c1f26; --muted:#6b7280; --line:#e5e7eb; --accent:#4f46e5; --ok:#16a34a; --bad:#dc2626; }
  @media (prefers-color-scheme: dark) {
    :root { --bg:#111317; --card:#1a1d23; --text:#e8eaee; --muted:#9aa1ad; --line:#2a2e37; --accent:#818cf8; --ok:#4ade80; --bad:#f87171; }
  }
  * { box-sizing:border-box; }
  body { margin:0; font-family:Tahoma,system-ui,sans-serif; background:var(--bg); color:var(--text); }
  header { display:flex; justify-content:space-between; align-items:center; padding:14px 20px; border-bottom:1px solid var(--line); background:var(--card); }
  h1 { font-size:18px; margin:0; } h2 { font-size:15px; margin:0 0 10px; }
  main { max-width:1100px; margin:20px auto; padding:0 16px; display:grid; gap:16px; grid-template-columns:repeat(auto-fit,minmax(320px,1fr)); }
  .card { background:var(--card); border:1px solid var(--line); border-radius:10px; padding:14px; }
  .wide { grid-column:1/-1; }
  .row { display:flex; gap:8px; align-items:center; flex-wrap:wrap; margin:6px 0; }
  .row.between { justify-content:space-between; }
  input, select, button { font:inherit; padding:7px 10px; border-radius:7px; border:1px solid var(--line); background:var(--bg); color:var(--text); }
  button { cursor:pointer; background:var(--accent); color:#fff; border:0; }
  button.ghost { background:transparent; color:var(--bad); border:1px solid var(--line); padding:3px 8px; }
  button.ok { background:var(--ok); }
  .dev { display:inline-flex; gap:6px; align-items:center; padding:4px 10px; border:1px solid var(--line); border-radius:20px; margin:3px; font-size:13px; }
  .dot { width:9px; height:9px; border-radius:50%; background:var(--ok); } .dot.busy { background:var(--bad); }
  .muted { color:var(--muted); font-size:13px; }
  table { width:100%; border-collapse:collapse; font-size:14px; } td,th { padding:6px; border-bottom:1px solid var(--line); text-align:right; }
  #msg { position:fixed; bottom:16px; left:16px; background:var(--bad); color:#fff; padding:8px 14px; border-radius:8px; display:none; }
</style>
</head>
<body>
<header>
  <h1>🎮 Leo AI – مدیریت گیم‌نت</h1>
  <div>درآمد امروز: <b id="income">0</b> تومان</div>
</header>

<main>
  <section class="card">
    <h2>دسته‌بندی و دستگاه‌ها</h2>
    <div class="row">
      <input id="catName" placeholder="نام دسته (مثلاً PS5)">
      <input id="catRate" type="number" min="0" placeholder="نرخ ساعتی">
      <button onclick="addCategory()">افزودن</button>
    </div>
    <div id="categories"></div>
  </section>

  <section class="card">
    <h2>شروع اجاره</h2>
    <div class="row">
      <select id="rentDevice"></select>
      <input id="rentCustomer" placeholder="نام مشتری (اختیاری)">
      <button onclick="startRental()">شروع</button>
    </div>
    <h2 style="margin-top:16px">اجاره‌های فعال</h2>
    <table><tbody id="active"></tbody></table>
  </section>

  <section class="card wide">
    <h2>مانده‌حساب‌ها</h2>
    <table><thead><tr><th>دستگاه</th><th>مشتری</th><th>مبلغ</th><th>پرداخت‌شده</th><th>مانده</th><th></th></tr></thead>
    <tbody id="unpaid"></tbody></table>
  </section>

  <section class="card wide">
    <h2>گزارش</h2>
    <div class="row">
      <label>از <input id="from" type="date"></label>
      <label>تا <input id="to" type="date"></label>
      <button onclick="loadReport()">نمایش</button>
    </div>
    <table><thead><tr><th>دسته</th><th>تعداد اجاره</th><th>مبلغ</th></tr></thead><tbody id="report"></tbody></table>
    <p class="muted" id="reportSum"></p>
  </section>
</main>
<div id="msg"></div>

<script>
const token = document.querySelector('meta[name=csrf-token]').content;
const fmt = n => Number(n).toLocaleString('fa-IR');
const $ = id => document.getElementById(id);
let state = { categories: [], active: [], unpaid: [] };

async function api(url, method = 'GET', body) {
  const res = await fetch('/api/' + url, {
    method,
    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
    body: body ? JSON.stringify(body) : undefined,
  });
  const data = await res.json().catch(() => ({}));
  if (!res.ok) {
    const m = $('msg'); m.textContent = data.message || 'خطا در انجام عملیات'; m.style.display = 'block';
    setTimeout(() => m.style.display = 'none', 3500);
    throw new Error(data.message);
  }
  return data;
}

async function refresh() {
  state = await api('state');
  $('income').textContent = fmt(state.today_income);

  $('categories').innerHTML = state.categories.map(c => `
    <div style="margin:10px 0">
      <div class="row between"><b>${esc(c.name)}</b>
        <span class="muted">${fmt(c.hourly_rate)} / ساعت
          <button class="ghost" onclick="delCategory(${c.id})">حذف</button></span></div>
      ${c.devices.map(d => `<span class="dev"><span class="dot ${d.status === 'busy' ? 'busy' : ''}"></span>${esc(d.name)}
        <button class="ghost" onclick="delDevice(${d.id})">×</button></span>`).join('')}
      <div class="row"><input id="dev-${c.id}" placeholder="نام دستگاه جدید"><button onclick="addDevice(${c.id})">+ دستگاه</button></div>
    </div>`).join('') || '<p class="muted">هنوز دسته‌ای ثبت نشده است.</p>';

  $('rentDevice').innerHTML = state.categories.flatMap(c =>
    c.devices.filter(d => d.status === 'available').map(d => `<option value="${d.id}">${esc(d.name)}</option>`)).join('');

  renderActive();

  $('unpaid').innerHTML = state.unpaid.map(r => `<tr>
    <td>${esc(r.device)}</td><td>${esc(r.customer || '-')}</td><td>${fmt(r.total)}</td><td>${fmt(r.paid)}</td><td>${fmt(r.due)}</td>
    <td><button class="ok" onclick="pay(${r.id}, ${r.due})">دریافت</button></td></tr>`).join('')
    || '<tr><td colspan="6" class="muted">مانده‌ای وجود ندارد.</td></tr>';
}

function renderActive() {
  $('active').innerHTML = state.active.map(r => {
    const mins = Math.max(1, Math.ceil((Date.now() - new Date(r.started_at)) / 60000));
    const cost = Math.round(mins / 60 * r.hourly_rate);
    return `<tr><td>${esc(r.device)}</td><td>${esc(r.customer || '-')}</td>
      <td>${fmt(mins)} دقیقه</td><td>${fmt(cost)}</td>
      <td><button onclick="stopRental(${r.id})">پایان</button></td></tr>`;
  }).join('') || '<tr><td colspan="5" class="muted">اجاره فعالی نیست.</td></tr>';
}

function esc(s) { return String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }

const addCategory = async () => { await api('categories', 'POST', { name: $('catName').value, hourly_rate: +$('catRate').value }); $('catName').value = $('catRate').value = ''; refresh(); };
const delCategory = async id => { if (confirm('حذف شود؟')) { await api('categories/' + id, 'DELETE'); refresh(); } };
const addDevice = async cid => { await api('devices', 'POST', { category_id: cid, name: $('dev-' + cid).value }); refresh(); };
const delDevice = async id => { if (confirm('حذف شود؟')) { await api('devices/' + id, 'DELETE'); refresh(); } };
const startRental = async () => { await api('rentals', 'POST', { device_id: +$('rentDevice').value, customer: $('rentCustomer').value }); $('rentCustomer').value = ''; refresh(); };
const stopRental = async id => { await api('rentals/' + id + '/stop', 'POST'); refresh(); };
const pay = async (id, due) => {
  const v = prompt('مبلغ دریافتی:', due); if (!v) return;
  await api('rentals/' + id + '/payments', 'POST', { amount: parseInt(v, 10) }); refresh();
};
async function loadReport() {
  const q = new URLSearchParams({ from: $('from').value, to: $('to').value });
  [...q.keys()].forEach(k => !q.get(k) && q.delete(k));
  const r = await api('report?' + q);
  $('report').innerHTML = r.rows.map(x => `<tr><td>${esc(x.category)}</td><td>${fmt(x.rentals)}</td><td>${fmt(x.total)}</td></tr>`).join('')
    || '<tr><td colspan="3" class="muted">داده‌ای نیست.</td></tr>';
  $('reportSum').textContent = `جمع صورتحساب: ${fmt(r.billed)} | دریافتی: ${fmt(r.received)}`;
}

refresh(); loadReport();
setInterval(renderActive, 30000);
</script>
</body>
</html>

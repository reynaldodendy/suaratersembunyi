<?php
// impact_map.php
// mengikuti pola session & koneksi pada homePage.php
session_set_cookie_params(0, "/", "", false, true);
session_start();

// login guard (sesuaikan jika peta boleh diakses publik — tapi ikut pola homePage.php)
if (!isset($_SESSION['user_id'])) {
    header("Location: formlogin.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'User';

// koneksi DB (sama seperti project mu)
$connect = mysqli_connect("localhost", "phpmyadmin", " ", "suaratersembunyi");
if (!$connect) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// --- mapping provinsi -> koordinat (gunakan nama provinsi sesuai kolom `location` di DB)
$coords = [
  'Aceh' => [5.5483,95.3238],
  'Sumatera Utara' => [3.5952,98.6722],
  'Sumatera Barat' => [-0.9471,100.4172],
  'Riau' => [0.5070,101.4478],
  'Jambi' => [-1.6103,103.6134],
  'Sumatera Selatan' => [-3.3194,104.9145],
  'Bengkulu' => [-3.8006,102.2655],
  'Lampung' => [-5.3971,105.2669],
  'Kepulauan Bangka Belitung' => [-2.7410,106.4406],
  'Kepulauan Riau' => [0.1548,104.5807],
  'DKI Jakarta' => [-6.2088,106.8456],
  'Banten' => [-6.1200,106.1500],
  'Jawa Barat' => [-6.9175,107.6191],
  'Jawa Tengah' => [-7.1500,110.1403],
  'DI Yogyakarta' => [-7.7971,110.3704],
  'Jawa Timur' => [-7.2575,112.7521],
  'Bali' => [-8.4095,115.1889],
  'Nusa Tenggara Barat' => [-8.6400,116.2450],
  'Nusa Tenggara Timur' => [-10.1786,123.5795],
  'Kalimantan Barat' => [-0.0264,109.3425],
  'Kalimantan Tengah' => [-1.6850,113.9020],
  'Kalimantan Selatan' => [-3.3240,114.5906],
  'Kalimantan Timur' => [0.5020,117.1537],
  'Kalimantan Utara' => [2.4992,117.1537],
  'Sulawesi Utara' => [1.4453,124.8421],
  'Sulawesi Tengah' => [-0.8980,119.8705],
  'Sulawesi Selatan' => [-5.1477,119.4327],
  'Sulawesi Tenggara' => [-3.9726,122.5120],
  'Gorontalo' => [0.5410,123.0591],
  'Sulawesi Barat' => [-2.9850,118.9120],
  'Maluku' => [-3.4120,128.0530],
  'Maluku Utara' => [1.4547,125.2257],
  'Papua' => [-4.2692,137.0800],
  'Papua Barat' => [-1.0226,133.8067],
  'Papua Selatan' => [-7.5000,139.5000],
  'Papua Tengah' => [-3.5000,136.5000],
  'Papua Pegunungan' => [-4.0830,138.9500],
  'Papua Barat Daya' => [-1.3333,131.2500]
];

// --- ambil jumlah posting per provinsi dari DB (kolom location digunakan)
$sql = "SELECT location, COUNT(*) AS cnt FROM posts GROUP BY location";
$res = mysqli_query($connect, $sql);

$counts = [];
if ($res) {
    while ($r = mysqli_fetch_assoc($res)) {
        $prov = trim($r['location']);
        if ($prov !== '') $counts[$prov] = (int)$r['cnt'];
    }
}

// --- siapkan array provinces untuk JS (hanya provinsi di mapping coords)
$provinces = [];
foreach ($coords as $name => $coord) {
    $provinces[] = [
        'id' => strtolower(str_replace([' ', '.'], ['_', ''], $name)),
        'name' => $name,
        'coords' => $coord,
        'count' => isset($counts[$name]) ? $counts[$name] : 0
    ];
}

$provinces_json = json_encode($provinces, JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Impact Map — Suara Tersembunyi</title>

  <!-- Leaflet CSS (tidak diubah) -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
  <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css"/>
  <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css"/>

  <!-- Tetap gunakan styleHomePage.css (tidak diubah) -->
  <link rel="stylesheet" href="./styleHomePage.css" />

  <style>
    /* tambahan minimal layout panel supaya sesuai tampilan peta yang sebelumnya;
       tetap jangan ubah aturan global di styleHomePage.css */
    :root{ --accent:#2b7bd3; --muted:#666 }
    html,body,#map { height:100%; margin:0; padding:0; }
    body{ font-family: Lato, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; }
    .app { display:flex; height:100vh; }
    #map { flex:1; }
    .panel { width:380px; max-width:45%; background:#fff; box-shadow: 0 6px 18px rgba(0,0,0,0.12); display:flex; flex-direction:column; }
    .panel-header{ padding:14px 18px; border-bottom:1px solid #eee; display:flex; align-items:center; gap:8px }
    .title{ font-weight:700; font-size:18px }
    .subtitle{ font-size:13px; color:var(--muted) }
    .controls{ padding:12px 18px; border-bottom:1px solid #f2f2f2; display:flex; gap:8px; align-items:center }
    .controls input{ flex:1; padding:8px 10px; border:1px solid #ddd; border-radius:6px }
    .controls select{ padding:8px 10px; border:1px solid #ddd; border-radius:6px }
    .list{ padding:12px 18px; overflow:auto; flex:1 }
    .province-card{ border:1px solid #f0f0f0; padding:10px; border-radius:8px; margin-bottom:10px; cursor:pointer }
    .province-card h4{ margin:0 0 6px 0 }
    .count{ font-weight:700; color:var(--accent) }
    .footer{ padding:10px 14px; border-top:1px solid #eee; font-size:13px; color:var(--muted) }
    @media (max-width:880px){ .panel{ width:100%; position:absolute; z-index:400; height:46%; bottom:0; border-top-left-radius:10px; border-top-right-radius:10px } #map{ height:54% } }
    .btn{ background:var(--accent); color:#fff; padding:8px 10px; border-radius:6px; border:none; cursor:pointer; text-decoration:none; display:inline-block }
  </style>
</head>
<body>
  <div class="app">
    <div class="panel" id="panel">
      <div class="panel-header">
        <div>
          <div class="title">Impact Map — Suara Tersembunyi</div>
          <div class="subtitle">Klik pin di peta untuk lihat postingan per provinsi</div>
        </div>
      </div>

      <div class="controls">
        <input id="search" placeholder="Cari provinsi atau kata kunci..." />
        <select id="filter">
          <option value="all">Semua provinsi</option>
          <option value="with-posts">Hanya yang punya posting</option>
        </select>
        <button class="btn" id="resetBtn" type="button">Reset</button>
      </div>

      <div class="list" id="list">
        <!-- province cards di-generate JS -->
      </div>

      <div class="footer">Tip: klik "Lihat posting" untuk diarahkan ke halaman khusus provinsi.</div>
    </div>

    <div id="map"></div>
  </div>

  <!-- leaflet + markercluster -->
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>

  <script>
    // provinces datang dari PHP (berisi coords + count)
    const provinces = <?php echo $provinces_json; ?>;

    const map = L.map('map', { zoomControl:true }).setView([-2.5, 118], 5);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 18,
      attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    const markers = L.markerClusterGroup();
    const markerById = {};

    // membuat marker + popup (popup berisi tombol link ke posts_by_province.php)
    provinces.forEach(p => {
      const marker = L.marker(p.coords, { title: p.name });
      const popupHtml = `<strong>${p.name}</strong>
        <div>Posting: <span class='count'>${p.count}</span></div>
        <div style='margin-top:8px'><a class="btn" href="posts_by_province.php?province=${encodeURIComponent(p.name)}">Lihat posting</a></div>`;
      marker.bindPopup(popupHtml);
      markers.addLayer(marker);
      markerById[p.id] = marker;
    });

    map.addLayer(markers);

    // build list in side panel (mirip homePage.php feed style)
    const listEl = document.getElementById('list');
    function renderList(filter='all', query='') {
      listEl.innerHTML = '';
      const q = query.trim().toLowerCase();
      provinces.forEach(p => {
        if (filter === 'with-posts' && p.count === 0) return;
        if (q) {
          // cari di nama provinsi
          if (!p.name.toLowerCase().includes(q)) return;
        }
        const card = document.createElement('div');
        card.className = 'province-card';
        card.innerHTML = `<h4>${p.name} <span style='float:right' class='count'>${p.count}</span></h4><div class='posts' id='posts-${p.id}'></div>`;
        card.addEventListener('click', ()=> {
          const m = markerById[p.id];
          if (m) { map.setView(m.getLatLng(), 7); m.openPopup(); }
          // arahkan ke halaman posting per provinsi (mirip tampilan posts_by_province.php)
          window.location.href = `posts_by_province.php?province=${encodeURIComponent(p.name)}`;
        });
        listEl.appendChild(card);
      });
    }

    // wire search + filter
    document.getElementById('search').addEventListener('input', (e)=> renderList(document.getElementById('filter').value, e.target.value));
    document.getElementById('filter').addEventListener('change', (e)=> renderList(e.target.value, document.getElementById('search').value));
    document.getElementById('resetBtn').addEventListener('click', ()=> {
      document.getElementById('search').value=''; document.getElementById('filter').value='all'; renderList(); map.setView([-2.5,118],5);
    });

    // initial render
    renderList();
  </script>

  <!-- bottomNav dan footer tetap dimuat seperti homePage.php -->
  <div id="bottomNav"></div>
  <script>
    fetch("bottomNav.php").then(res=>res.text()).then(html=>{document.getElementById("bottomNav").outerHTML = html;});
  </script>

  <div id="footer"></div>
  <script>
    fetch("footer.php").then(res=>res.text()).then(html=>{document.getElementById("footer").outerHTML = html;});
  </script>
</body>
</html>
    
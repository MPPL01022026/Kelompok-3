@extends('layouts.app')

@section('page_title', 'Digital Twin')

@section('content')

<style>
    .dt-page {
        color: #26323a;
        font-family: Inter, sans-serif;
    }

    .dt-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 5px;
    }

    .dt-heading h1 {
        margin: 0 0 5px;
        color: #24543d;
        font-size: 25px;
        font-weight: 750;
    }

    .dt-heading p {
        margin: 0;
        color: #78847d;
        font-size: 13px;
    }

    .dt-live {
        padding: 8px 12px;
        background: #e8f3eb;
        color: #24543d;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .dt-live i {
        display: inline-block;
        width: 7px;
        height: 7px;
        margin-right: 6px;
        background: #27a36a;
        border-radius: 50%;
    }

    .dt-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 285px;
        gap: 16px;
        align-items: start;
    }

    .dt-card {
        background: #fff;
        border: 1px solid #e6ebe6;
        border-radius: 14px;
        overflow: hidden;
    }

    .dt-card-header {
        padding: 15px 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid #edf0eb;
    }

    .dt-card-header h3,
    .dt-side h3 {
        margin: 0;
        font-size: 14px;
        font-weight: 750;
        color: #26323a;
    }

    .dt-card-header small {
        display: block;
        color: #89948d;
        font-size: 10px;
        margin-top: 4px;
    }

    .dt-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .dt-btn {
        padding: 9px 12px;
        border: 0;
        border-radius: 8px;
        background: #24543d;
        color: white;
        font-size: 11px;
        font-weight: 650;
        cursor: pointer;
    }

    .dt-btn.secondary {
        background: #edf2ed;
        color: #24543d;
    }

    .dt-btn:hover {
        filter: brightness(.94);
    }

    #psc-scene {
        position: relative;
        width: 100%;
        height: 720px;
        background: linear-gradient(145deg, #e9eee8 0%, #dce5dc 55%, #cbd8ce 100%);
        overflow: hidden;
    }

    #psc-scene canvas {
        display: block;
        width: 100%;
        height: 100%;
        outline: none;
    }

    .dt-hint {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        padding: 11px 16px;
        color: #78847d;
        font-size: 10px;
        border-top: 1px solid #edf0eb;
    }

    .dt-side {
        padding: 17px;
    }

    .dt-stats {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 9px;
        margin: 13px 0 22px;
    }

    .dt-stat {
        padding: 12px;
        border-radius: 9px;
        background: #f5f6f1;
    }

    .dt-stat span {
        display: block;
        color: #77847b;
        font-size: 10px;
    }

    .dt-stat strong {
        display: block;
        margin-top: 5px;
        color: #24543d;
        font-size: 23px;
    }

    .dt-legend {
        display: grid;
        gap: 12px;
        margin: 14px 0 21px;
    }

    .dt-legend-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 11px;
        color: #56645b;
    }

    .dt-legend-label {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .dt-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
    }

    .dt-info {
        margin-top: 13px;
        padding: 14px;
        min-height: 150px;
        border-radius: 10px;
        background: #f5f6f1;
        font-size: 11px;
        line-height: 1.8;
    }

    .dt-info strong {
        color: #24543d;
        font-size: 14px;
    }

    .dt-info p {
        margin: 5px 0;
        color: #647168;
    }

    .dt-note {
        color: #87928a;
        font-size: 10px;
        line-height: 1.6;
        margin-top: 14px;
    }

    .dt-loading {
        position: absolute;
        inset: 0;
        z-index: 5;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e8eee9;
        color: #24543d;
        font-size: 13px;
    }

    @media(max-width: 1050px) {
        .dt-layout {
            grid-template-columns: 1fr;
        }

        #psc-scene {
            height: 560px;
        }
    }

    @media(max-width: 600px) {
        #psc-scene {
            height: 430px;
        }

        .dt-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .dt-card-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .dt-hint {
            flex-direction: column;
        }
    }

    /* =========================================================
       SIKAP DIGITAL TWIN — Dark forest green dashboard theme
       ========================================================= */
    .dt-page {
        --dt-green: #24543D;
        --dt-deep: #193F2D;
        --dt-mid: #326B4B;
        --dt-mint: #A9E3BA;
        --dt-pale: #E8F4EB;
        font-family: Inter, sans-serif;
        animation: dtPageIn .55s ease both;
    }

    @keyframes dtPageIn {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .dt-card {
        border: 1px solid rgba(169, 227, 186, .22);
        border-radius: 13px;
        background: linear-gradient(145deg, #193F2D 0%, #24543D 58%, #2B6043 100%);
        box-shadow: 0 6px 18px rgba(25, 63, 45, .14);
        animation: dtPageIn .55s ease both;
        transition: border-color .22s ease, box-shadow .22s ease, transform .22s ease;
    }

    .dt-card:hover {
        border-color: rgba(169, 227, 186, .42);
        box-shadow: 0 10px 24px rgba(25, 63, 45, .18);
    }

    .dt-card-header {
        border-bottom: 1px solid rgba(222, 245, 229, .14);
        background:
            radial-gradient(circle at 90% 0%, rgba(169, 227, 186, .12), transparent 32%),
            rgba(15, 49, 33, .22);
    }

    .dt-card-header h3,
    .dt-side h3 {
        color: #F3FAF5;
        font-weight: 750;
        letter-spacing: -.2px;
    }

    .dt-card-header small {
        color: #BBD8C4;
    }

    .dt-actions .dt-btn {
        border: 1px solid rgba(197, 235, 207, .28);
        border-radius: 7px;
        background: linear-gradient(135deg, #2D7650, #24543D);
        color: #F5FBF7;
        box-shadow: 0 3px 8px rgba(8, 32, 18, .14);
        transition: transform .2s ease, box-shadow .2s ease, filter .2s ease;
    }

    .dt-actions .dt-btn.secondary {
        border-color: rgba(211, 239, 219, .2);
        background: rgba(235, 248, 239, .12);
        color: #E4F5E9;
    }

    .dt-actions .dt-btn:hover {
        transform: translateY(-2px);
        filter: brightness(1.12);
        box-shadow: 0 6px 13px rgba(8, 32, 18, .2);
    }

    .dt-side {
        color: #EAF4ED;
    }

    .dt-stats {
        margin-top: 13px;
    }

    .dt-stat {
        border: 1px solid rgba(194, 231, 204, .18);
        border-radius: 9px;
        background: linear-gradient(145deg, rgba(239, 250, 242, .14), rgba(225, 245, 231, .08));
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, .04);
        transition: transform .2s ease, background .2s ease, border-color .2s ease;
    }

    .dt-stat:hover {
        transform: translateY(-2px);
        border-color: rgba(169, 227, 186, .38);
        background: rgba(235, 248, 239, .17);
    }

    .dt-stat span {
        color: #C0D9C8;
    }

    .dt-stat strong {
        color: #B8F2CE;
        font-size: 23px;
        font-weight: 800;
    }

    .dt-legend-item {
        color: #E1EEE5;
    }

    .dt-legend-item strong {
        color: #C5EBD0;
        font-weight: 750;
    }

    .dt-info {
        border: 1px solid rgba(193, 229, 202, .2);
        background: linear-gradient(145deg, #F0F8F1, #E4F1E7);
        color: #263A30;
        box-shadow: inset 0 1px 2px rgba(25, 63, 45, .04);
    }

    .dt-info strong {
        color: #24543D;
    }

    .dt-info p {
        color: #617468;
    }

    .dt-note {
        color: #BBD4C3;
    }

    .dt-hint {
        border-top: 1px solid rgba(222, 245, 229, .14);
        background: rgba(15, 49, 33, .2);
        color: #C5DDCC;
    }

    .dt-loading {
        background: linear-gradient(135deg, #193F2D, #24543D);
        color: #EAF7ED;
    }

    .dt-side hr {
        border-top-color: rgba(222, 245, 229, .18) !important;
    }

    @media (prefers-reduced-motion: reduce) {
        .dt-page, .dt-page *, .dt-page *::before, .dt-page *::after {
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: .01ms !important;
        }
    }

</style>

<div class="dt-page">

    <!-- <div class="dt-heading">

        <div class="dt-live">
            <i></i> 3D INTERACTIVE
        </div>
    </div> -->

    <div class="dt-layout">

        <section class="dt-card">

            <div class="dt-card-header">
                <div>
                    <h3>Visualisasi Bangunan PSC Coffee</h3>
                    <small>Model 3D interaktif · Indoor dan Outdoor</small>
                </div>

                <div class="dt-actions">
                    <button type="button" class="dt-btn secondary" id="dt-top">
                        Tampak Atas
                    </button>

                    <button type="button" class="dt-btn secondary" id="dt-front">
                        Tampak Depan
                    </button>

                    <button type="button" class="dt-btn" id="dt-reset">
                        Reset Kamera
                    </button>
                </div>
            </div>

            <div id="psc-scene">
                <div class="dt-loading" id="dt-loading">
                    Menyiapkan model 3D PSC Coffee...
                </div>
            </div>

            <div class="dt-hint">
                <span>Orbit: drag kiri · Zoom: scroll · Geser: drag kanan</span>
                <span>Klik meja untuk melihat informasi</span>
            </div>

        </section>

        <aside class="dt-card dt-side">

            <h3>Ringkasan Area</h3>

            <div class="dt-stats">
                <div class="dt-stat">
                    <span>Total Meja</span>
                    <strong>{{ $tables->count() }}</strong>
                </div>

                <div class="dt-stat">
                    <span>Kapasitas Kursi</span>
                    <strong>{{ $tables->sum('seats') }}</strong>
                </div>

                <div class="dt-stat">
                    <span>Meja Indoor</span>
                    <strong>{{ $tables->where('area', 'Indoor')->count() }}</strong>
                </div>

                <div class="dt-stat">
                    <span>Meja Outdoor</span>
                    <strong>{{ $tables->where('area', 'Outdoor')->count() }}</strong>
                </div>
            </div>

            <h3>Status Meja</h3>

            <div class="dt-legend">
                @php
                    $statusLabels = [
                        'available' => 'Tersedia',
                        'occupied' => 'Terpakai',
                        'reserved' => 'Dipesan',
                        'dirty' => 'Perlu Dibersihkan',
                        'inactive' => 'Tidak Aktif',
                    ];

                    $statusColors = [
                        'available' => '#27a36a',
                        'occupied' => '#3186c9',
                        'reserved' => '#8960ce',
                        'dirty' => '#ed9239',
                        'inactive' => '#929292',
                    ];
                @endphp

                @foreach($statusLabels as $key => $label)
                    <div class="dt-legend-item">
                        <span class="dt-legend-label">
                            <i class="dt-dot" style="background:{{ $statusColors[$key] }}"></i>
                            {{ $label }}
                        </span>
                        <strong>{{ $tables->where('status', $key)->count() }}</strong>
                    </div>
                @endforeach
            </div>

            <hr style="border:0;border-top:1px solid #edf0eb;margin:18px 0">

            <h3>Informasi Meja</h3>

            <div class="dt-info" id="dt-info">
                <strong>Belum ada meja dipilih</strong>
                <p>Klik meja pada model 3D untuk melihat kode, area, jenis meja, kapasitas, dan statusnya.</p>
            </div>

            <p class="dt-note">
                Warna meja menunjukkan status operasional. Perubahan status tetap dikelola melalui fitur pengelolaan meja yang terhubung ke database.
            </p>

        </aside>

    </div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/controls/OrbitControls.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const container = document.getElementById('psc-scene');
    const loading = document.getElementById('dt-loading');

    if (!window.THREE || !THREE.OrbitControls) {
        loading.textContent = 'Three.js gagal dimuat. Periksa koneksi internet.';
        return;
    }

    const tables = @json($tableData);

    const scene = new THREE.Scene();
    scene.background = new THREE.Color('#e8eee9');

    const camera = new THREE.PerspectiveCamera(
        38,
        container.clientWidth / container.clientHeight,
        0.1,
        300
    );

    camera.position.set(25, 23, 29);

    const renderer = new THREE.WebGLRenderer({
        antialias: true,
        alpha: false
    });

    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.setSize(container.clientWidth, container.clientHeight);
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    renderer.physicallyCorrectLights = true;
    renderer.outputEncoding = THREE.sRGBEncoding;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.22;

    container.appendChild(renderer.domElement);

    const controls = new THREE.OrbitControls(camera, renderer.domElement);

    controls.target.set(0, 0.8, 3.2);
    controls.enableDamping = true;
    controls.dampingFactor = 0.055;
    controls.minDistance = 10;
    controls.maxDistance = 58;
    controls.maxPolarAngle = Math.PI / 2.02;

    controls.update();

    // Pencahayaan realistis.
    scene.add(new THREE.HemisphereLight(0xffffff, 0x77766b, 1.8));

    const sunlight = new THREE.DirectionalLight(0xfff4df, 2.4);
    sunlight.position.set(-12, 26, 15);
    sunlight.castShadow = true;
    sunlight.shadow.mapSize.set(4096, 4096);
    sunlight.shadow.bias = -0.00015;
    sunlight.shadow.normalBias = 0.025;
    sunlight.shadow.camera.left = -25;
    sunlight.shadow.camera.right = 25;
    sunlight.shadow.camera.top = 25;
    sunlight.shadow.camera.bottom = -25;
    scene.add(sunlight);

    const ambient = new THREE.AmbientLight(0xffffff, 0.35);
    scene.add(ambient);

    // Material.
    const material = (color, roughness = 0.75, metalness = 0) => {
        return new THREE.MeshStandardMaterial({
            color,
            roughness,
            metalness
        });
    };

    const M = {
        floor: material('#d8d1c3', 0.88),
        outdoorFloor: material('#b9c4b5', 0.92),
        grout: material('#b8b1a4', 0.95),
        wall: material('#eee9df', 0.9),
        wallDark: material('#303735'),
        black: material('#1c2221'),
        frame: material('#242b29'),
        glass: new THREE.MeshStandardMaterial({
            color: '#9fc8ce',
            transparent: true,
            opacity: 0.22,
            roughness: 0.12,
            metalness: 0.15
        }),
        wood: material('#503727', 0.82),
        woodLight: material('#a87543', 0.62),
        counter: material('#252927', 0.55),
        red: material('#a63a30'),
        sofa: material('#7c3028', 0.82),
        sofaLight: material('#9a4035', 0.78),
        blue: material('#245b9b', 0.82),
        ceramic: material('#777d7c', 0.38),
        steel: material('#777d7b'),
        white: material('#f5f1e8'),
        green: material('#315a42'),
        carRed: material('#c8202a', 0.32, 0.15)
    };

    const root = new THREE.Group();
    scene.add(root);

    const clickableObjects = [];
    const tableGroups = [];

    function block(parent, x, y, z, w, h, d, mat, name = '') {
        const mesh = new THREE.Mesh(
            new THREE.BoxGeometry(w, h, d),
            mat
        );

        mesh.position.set(x, y, z);
        mesh.castShadow = true;
        mesh.receiveShadow = true;
        mesh.name = name;

        parent.add(mesh);

        return mesh;
    }

    function cylinder(parent, x, y, z, radius, height, mat, segments = 24) {
        const mesh = new THREE.Mesh(
            new THREE.CylinderGeometry(radius, radius, height, segments),
            mat
        );

        mesh.position.set(x, y, z);
        mesh.castShadow = true;
        mesh.receiveShadow = true;

        parent.add(mesh);

        return mesh;
    }

    function addLabel(parent, text, x, y, z, color = '#ffffff') {
        const canvas = document.createElement('canvas');
        canvas.width = 512;
        canvas.height = 128;

        const ctx = canvas.getContext('2d');
        ctx.fillStyle = 'rgba(30,40,34,0.82)';
        ctx.fillRect(0, 0, 512, 128);

        ctx.fillStyle = color;
        ctx.font = 'bold 42px Arial';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(text, 256, 64);

        const texture = new THREE.CanvasTexture(canvas);
        texture.encoding = THREE.sRGBEncoding;

        const sprite = new THREE.Sprite(
            new THREE.SpriteMaterial({
                map: texture,
                transparent: true,
                depthTest: false
            })
        );

        sprite.position.set(x, y, z);
        sprite.scale.set(2.4, 0.6, 1);

        parent.add(sprite);

        return sprite;
    }

    // Lantai indoor dan area outdoor.
    block(root, 0, -0.2, 11.5, 26, 0.4, 8, M.outdoorFloor, 'Lantai outdoor');
    block(root, 0, -0.2, 0, 26, 0.4, 15, M.outdoorFloor, 'Lantai outdoor');

    // Jalur sirkulasi outdoor di tengah dua kelompok meja.
    const pathMat = material('#d7d9cf', 0.95);
    block(root, -1.35, 0.015, 11.5, 1.25, 0.035, 7.7, pathMat, 'Jalur sirkulasi outdoor');

    // Garis nat lantai.
    for (let x = -8.25; x <= 8.25; x += 1.5) {
        block(root, x, 0.008, 0, 0.018, 0.012, 15, M.grout);
    }

    for (let z = -6.75; z <= 6.75; z += 1.5) {
        block(root, 0, 0.008, z, 18, 0.012, 0.018, M.grout);
    }

    for (let x = -9; x <= 9; x += 1.5) {
        block(root, x, 0.008, 11.5, 0.018, 0.012, 8, M.grout);
    }

    // Dinding belakang dan kiri.
    block(root, 0, 1.75, -7.45, 18, 3.5, 0.22, M.wall, 'Dinding belakang');
    block(root, -8.9, 1.75, 0, 0.22, 3.5, 15, M.wall, 'Dinding kiri');

    // Dinding kanan belakang.
    block(root, 8.9, 1.75, -2.2, 0.22, 3.5, 10.5, M.wall, 'Dinding kanan');

    // Fasad kaca depan dan rangka hitam.
    const front = 3.35;

    // Bukaan pintu utama berada pada fasad depan, sedikit di kiri-tengah,
    // sesuai celah pintu pada denah yang dilampirkan.
    for (let x = -8.1; x <= 8.1; x += 2) {
        if (x > -3.7 && x < 0.5) continue;

        block(root, x, 1.72, front, 0.1, 3.35, 0.14, M.frame, 'Rangka kaca');
    }

    for (let x = -8; x < 8; x += 2) {
        const mid = x + 1;

        if (mid > -3.6 && mid < 0.4) continue;

        block(root, mid, 1.72, front, 1.88, 3.12, 0.035, M.glass, 'Kaca depan');
    }

    // Pintu kaca dua daun pada posisi bukaan denah.
    block(root, -2.65, 1.65, front - 0.035, 1.7, 3, 0.035, M.glass, 'Pintu kaca kiri');
    block(root, -0.95, 1.65, front - 0.035, 1.7, 3, 0.035, M.glass, 'Pintu kaca kanan');
    block(root, -1.80, 1.55, front - 0.11, 0.035, 0.42, 0.04, M.steel, 'Handle pintu');
    block(root, -1.60, 1.55, front - 0.11, 0.035, 0.42, 0.04, M.steel, 'Handle pintu');

    // Kusen kaca sisi kanan.
    for (let z = -6.4; z <= 2; z += 2) {
        block(root, 8.78, 1.7, z, 0.14, 3.35, 0.12, M.frame);
    }

    for (let z = -5.4; z <= 1; z += 2) {
        block(root, 8.78, 1.7, z, 0.035, 3, 1.85, M.glass);
    }

    // Area BAR dan KASIR bersifat terbuka, bukan ruangan tertutup.
    // Tidak ada dinding atau partisi yang membatasi area bar; hanya counter/meja bar.
    // Tidak menambahkan pilar interior yang tidak ditunjukkan pada denah.

    // BAR dan KASIR: satu counter terbuka di sisi kiri-belakang bangunan.
    const bar = new THREE.Group();
    root.add(bar);
    bar.position.z += 3;

    block(bar, -6.55, 0.72, -4.95, 4.55, 1.42, 1.25, M.counter, 'Meja bar');

    for (let y = 0.35; y <= 1.12; y += 0.32) {
        block(bar, -6.55, y, -4.3, 4.35, 0.16, 0.06, M.woodLight);
    }

    block(bar, -6.55, 1.48, -4.95, 4.7, 0.16, 1.34, M.steel, 'Top bar');

    // Mesin kopi dan grinder.
    block(bar, -7.85, 1.82, -5.05, 0.55, 0.55, 0.55, M.red, 'Mesin kopi');
    cylinder(bar, -7, 1.86, -5, 0.18, 0.48, M.steel);
    block(bar, -5.95, 1.85, -5.05, 0.75, 0.58, 0.12, M.white, 'Monitor kasir');


    // AREA SOFA LOUNGE: konfigurasi L yang dipadatkan agar tidak ada ruang kosong lebar.
    // Sofa depan menghadap bar; sofa sisi kiri membentuk sudut L dan menghadap ke kanan.
    const lounge = new THREE.Group();
    root.add(lounge);
    lounge.position.z += 3;

    // Sofa depan digeser mendekati kelompok kursi biru dan bar.
    block(lounge, -6.05, 0.48, -0.35, 3.75, 0.48, 0.92, M.sofa, 'Sofa depan menghadap bar');
    block(lounge, -6.05, 0.98, 0.07, 3.75, 0.92, 0.18, M.sofaLight, 'Sandaran sofa depan');
    block(lounge, -7.72, 0.72, -0.35, 0.22, 0.38, 0.92, M.sofaLight, 'Lengan sofa depan kiri');
    block(lounge, -4.38, 0.72, -0.35, 0.22, 0.38, 0.92, M.sofaLight, 'Lengan sofa depan kanan');

    // Sofa sisi kiri dirapatkan ke sofa depan untuk membentuk lounge berbentuk L.
    block(lounge, -7.92, 0.48, -2.20, 0.92, 0.48, 3.55, M.sofa, 'Sofa sisi kiri');
    block(lounge, -8.34, 0.98, -2.20, 0.18, 0.92, 3.55, M.sofaLight, 'Sandaran sofa sisi kiri');
    block(lounge, -7.92, 0.72, -3.87, 0.92, 0.38, 0.22, M.sofaLight, 'Lengan sofa kiri belakang');
    block(lounge, -7.92, 0.72, -0.53, 0.92, 0.38, 0.22, M.sofaLight, 'Lengan sofa kiri depan');

    // Bantal sofa dekoratif mengikuti posisi lounge yang baru.
    block(lounge, -7.15, 0.88, -0.08, 0.52, 0.20, 0.42, M.white, 'Bantal sofa depan 1');
    block(lounge, -6.05, 0.88, -0.08, 0.52, 0.20, 0.42, M.white, 'Bantal sofa depan 2');
    block(lounge, -5.00, 0.88, -0.08, 0.52, 0.20, 0.42, M.white, 'Bantal sofa depan 3');
    block(lounge, -8.05, 0.88, -3.05, 0.42, 0.20, 0.52, M.white, 'Bantal sofa kiri 1');
    block(lounge, -8.05, 0.88, -1.70, 0.42, 0.20, 0.52, M.white, 'Bantal sofa kiri 2');

    // Meja tengah dibuat kecil dan ditempatkan rapat di sudut dalam sofa L.
    block(lounge, -6.15, 0.48, -1.55, 1.05, 0.12, 0.65, M.woodLight, 'Meja tengah lounge');
    for (const x of [-6.55, -5.75]) {
        for (const z of [-1.82, -1.28]) {
            block(lounge, x, 0.23, z, 0.07, 0.46, 0.07, M.black, 'Kaki meja tengah');
        }
    }

    // TV gantung dihapus sesuai arahan pengguna.

    // Tiga kursi busa biru disusun berjejer rapat di depan meja bar.
    // Sisi sandaran menghadap meja bar (-Z), sedangkan sisi duduk
    // menghadap ke sofa depan/lounge (+Z). Kursi dibuat berdempetan
    // tanpa ruang kosong lebar di antara masing-masing kursi.
    function foamChair(parent, x, z) {
        const g = new THREE.Group();

        // Dudukan busa biru.
        block(g, 0, 0.35, 0, 0.88, 0.55, 0.88, M.blue, 'Kursi busa biru');
        // Sandaran berada di sisi meja bar.
        block(g, 0, 0.75, -0.34, 0.88, 0.65, 0.20, M.blue, 'Sandaran kursi busa biru');

        g.position.set(x, 0, z);
        parent.add(g);
    }

    // Bar memiliki lebar 4.55 unit; tiga kursi dirapatkan di sepanjang depannya.
    const chairs = new THREE.Group();
root.add(chairs);

foamChair(chairs, -6.95, -3.88);
foamChair(chairs, -6.00, -3.88);
foamChair(chairs, -5.05, -3.88);

chairs.position.z += 3;

    // Status meja.
    // Warna status dibuat lebih tegas agar seluruh set meja mudah dibedakan.
    const statusColors = {
        available: '#16A34A', // Hijau: tersedia
        occupied: '#2563EB',  // Biru: terpakai
        reserved: '#9333EA',  // Ungu: dipesan
        dirty: '#EA580C',     // Oranye: perlu dibersihkan
        inactive: '#64748B'   // Abu-abu: tidak aktif
    };

    // Terapkan warna status ke seluruh bagian meja dan kursinya.
    // Penanda status tetap menggunakan material tersendiri.
    function applyTableStatus(group, status) {
        const color = statusColors[status] || statusColors.available;
        const marker = group.userData.marker;

        group.traverse(object => {
            if (!object.isMesh || object === marker) return;

            if (!object.userData.originalStatusMaterial) {
                object.userData.originalStatusMaterial = object.material.clone();
            }

            object.material = object.userData.originalStatusMaterial.clone();
            object.material.color.set(color);
        });

        if (marker) {
            marker.material.color.set(color);
        }
    }

    const statusLabels = {
        available: 'Tersedia',
        occupied: 'Terpakai',
        reserved: 'Dipesan',
        dirty: 'Perlu Dibersihkan',
        inactive: 'Tidak Aktif'
    };

    function createChair(parent, x, z, rotation = 0, style = 'wood') {
        const g = new THREE.Group();
        const seatMat = style === 'blue' ? M.blue : M.wood;

        block(g, 0, 0.57, 0, 0.58, 0.13, 0.58, seatMat);
        block(g, 0, 0.91, -0.24, 0.58, 0.72, 0.12, seatMat);

        [-0.21, 0.21].forEach(dx => {
            [-0.21, 0.21].forEach(dz => {
                block(g, dx, 0.29, dz, 0.055, 0.55, 0.055, M.black);
            });
        });

        g.position.set(x, 0, z);
        g.rotation.y = rotation;
        parent.add(g);
    }

    function createTable(data, x, z, kind) {
        const group = new THREE.Group();

        const ceramic = kind === 'ceramic';
        const outdoor = kind === 'outdoor';

        const width = ceramic ? 2.0 : 1.65;
        const depth = ceramic ? 1.35 : 1.15;

        const topMaterial = ceramic ? M.ceramic : M.woodLight;

        // Permukaan meja.
        const top = block(
            group, 0, 1.02, 0,
            width, 0.16, depth,
            topMaterial, data.name
        );

        // Kaki meja.
        [-width / 2 + 0.13, width / 2 - 0.13].forEach(dx => {
            [-depth / 2 + 0.13, depth / 2 - 0.13].forEach(dz => {
                block(group, dx, 0.51, dz, 0.075, 1, 0.075, M.black);
            });
        });

        const count = Number(data.seats) || 4;
        const radiusX = width / 2 + 0.43;
        const radiusZ = depth / 2 + 0.43;

        for (let i = 0; i < count; i++) {
            const angle = (Math.PI * 2 * i) / count;

            createChair(
                group,
                Math.cos(angle) * radiusX,
                Math.sin(angle) * radiusZ,
                -angle
            );
        }

        // Penanda warna status.
        const marker = new THREE.Mesh(
            new THREE.CircleGeometry(0.16, 24),
            new THREE.MeshBasicMaterial({
                color: statusColors[data.status] || statusColors.available
            })
        );

        marker.rotation.x = -Math.PI / 2;
        marker.position.set(0, 1.115, 0);
        group.add(marker);

        group.position.set(x, 0, z);
        group.userData.table = data;
        group.userData.marker = marker;

        group.traverse(object => {
            if (object.isMesh) {
                object.userData.tableGroup = group;
                object.castShadow = true;
                object.receiveShadow = true;
            }
        });

        // Warna awal seluruh meja dan kursi mengikuti status dari database.
        applyTableStatus(group, data.status);

        root.add(group);
        tableGroups.push(group);
        clickableObjects.push(...group.children);
    }

    // Posisi objek mengikuti denah referensi pengguna (tampak atas):
    // BAR di kiri-belakang, lounge di kiri-tengah, dua meja keramik di kanan-belakang,
    // lima meja kayu di area tengah/kanan, dan 12 meja outdoor dalam dua kelompok.
    const positions = {
        'IN-KR-01': [1.7, -5.35],
        'IN-KR-02': [5.8, -5.35],

        'IN-KY-01': [0.8, -1.25],
        'IN-KY-02': [3.7, -3.0],
        'IN-KY-03': [7.0, -3.0],
        'IN-KY-04': [3.7, 1.0],
        'IN-KY-05': [7.0, 1.0],

        'OUT-01': [-7.0, 5.25],
        'OUT-02': [-4.3, 5.25],
        'OUT-03': [1.5, 5.25],
        'OUT-04': [4.2, 5.25],
        'OUT-05': [6.9, 5.25],
        'OUT-06': [9.6, 5.25],

        'OUT-07': [-7.0, 9.45],
        'OUT-08': [-4.3, 9.45],
        'OUT-09': [1.5, 9.45],
        'OUT-10': [4.2, 9.45],
        'OUT-11': [6.9, 9.45],
        'OUT-12': [9.6, 9.45]
    };

    tables.forEach(data => {
        const p = positions[data.code];

        if (!p) return;

        let kind = 'wood';

        if (data.code.startsWith('IN-KR')) {
            kind = 'ceramic';
        } else if (data.code.startsWith('OUT')) {
            kind = 'outdoor';
        }

        createTable(data, p[0], p[1], kind);
    });

    // Gerobak makanan di sisi luar.
    function createCart(x, z) {
        const g = new THREE.Group();

        block(g, 0, 0.85, 0, 0.95, 1.25, 1.15, M.woodLight, 'Gerobak makanan');
        block(g, 0, 1.52, 0, 1.12, 0.12, 1.32, M.black);

        for (const dx of [-0.4, 0.4]) {
            const wheel = new THREE.Mesh(
                new THREE.CylinderGeometry(0.16, 0.16, 0.12, 20),
                M.black
            );

            wheel.rotation.z = Math.PI / 2;
            wheel.position.set(dx, 0.2, 0.48);
            g.add(wheel);
        }

        g.position.set(x, 0, z);
        root.add(g);
    }

    createCart(-10.15, 8.9);
    createCart(-10.15, 12.0);

    // Mobil ICON PSC di area luar — posisi tetap dipertahankan.
    // Model kendaraan dibuat lebih detail: bodi, kabin, kaca, bumper,
    // lampu, roda, velg, spion, handle pintu, dan garis jendela.
    const car = new THREE.Group();
    const carBodyMat = material('#b71925', 0.28, 0.22);
    const carDarkMat = material('#202426', 0.48, 0.12);
    const carGlassMat = new THREE.MeshStandardMaterial({
        color: '#8eb8c5', roughness: 0.16, metalness: 0.18,
        transparent: true, opacity: 0.82
    });
    const chromeMat = material('#c5c9c8', 0.22, 0.8);
    const headLampMat = new THREE.MeshStandardMaterial({
        color: '#fff4cf', emissive: '#fff0bd', emissiveIntensity: 0.55
    });
    const tailLampMat = new THREE.MeshStandardMaterial({
        color: '#e31c2b', emissive: '#9d0711', emissiveIntensity: 0.35
    });

    // Sasis dan bodi utama.
    block(car, 0, 0.63, 0, 2.08, 0.72, 4.25, carBodyMat, 'Bodi mobil ICON PSC');
    block(car, 0, 0.91, -1.45, 1.98, 0.28, 1.05, carBodyMat, 'Kap mesin');
    block(car, 0, 0.91, 1.48, 1.98, 0.28, 0.92, carBodyMat, 'Bagasi');

    // Kabin dengan kaca depan/belakang dan jendela samping.
    const cabin = new THREE.Mesh(
        new THREE.BoxGeometry(1.72, 0.82, 2.15), carBodyMat
    );
    cabin.position.set(0, 1.28, -0.05);
    cabin.castShadow = true;
    cabin.receiveShadow = true;
    car.add(cabin);

    // Kaca depan dan belakang.
    block(car, 0, 1.34, -1.12, 1.58, 0.58, 0.055, carGlassMat, 'Kaca depan');
    block(car, 0, 1.34, 1.05, 1.55, 0.55, 0.055, carGlassMat, 'Kaca belakang');

    // Kaca samping kanan dan kiri.
    [-0.89, 0.89].forEach(x => {
        block(car, x, 1.34, -0.48, 0.045, 0.55, 0.88, carGlassMat, 'Kaca samping depan');
        block(car, x, 1.34, 0.48, 0.045, 0.55, 0.82, carGlassMat, 'Kaca samping belakang');
        block(car, x * 1.08, 0.91, -0.02, 0.055, 0.08, 0.22, chromeMat, 'Handle pintu mobil');
        block(car, x * 1.08, 1.02, -1.05, 0.18, 0.16, 0.28, carBodyMat, 'Spion mobil');
    });

    // Bumper depan dan belakang.
    block(car, 0, 0.42, -2.16, 2.12, 0.22, 0.16, carDarkMat, 'Bumper depan');
    block(car, 0, 0.42, 2.16, 2.12, 0.22, 0.16, carDarkMat, 'Bumper belakang');

    // Lampu depan dan lampu belakang.
    [-0.72, 0.72].forEach(x => {
        block(car, x, 0.78, -2.18, 0.42, 0.2, 0.055, headLampMat, 'Lampu depan');
        block(car, x, 0.78, 2.18, 0.42, 0.2, 0.055, tailLampMat, 'Lampu belakang');
        block(car, x, 0.51, -2.19, 0.3, 0.07, 0.04, chromeMat, 'Lampu kabut');
    });

    // Roda karet dan velg logam pada empat sudut.
    [-1, 1].forEach(x => {
        [-1.38, 1.38].forEach(z => {
            const tire = new THREE.Mesh(
                new THREE.CylinderGeometry(0.39, 0.39, 0.22, 32), carDarkMat
            );
            tire.rotation.z = Math.PI / 2;
            tire.position.set(x * 1.02, 0.39, z);
            tire.castShadow = true;
            car.add(tire);

            const rim = new THREE.Mesh(
                new THREE.CylinderGeometry(0.22, 0.22, 0.235, 24), chromeMat
            );
            rim.rotation.z = Math.PI / 2;
            rim.position.set(x * 1.02, 0.39, z);
            car.add(rim);

            const hub = new THREE.Mesh(
                new THREE.CylinderGeometry(0.075, 0.075, 0.245, 16), carDarkMat
            );
            hub.rotation.z = Math.PI / 2;
            hub.position.set(x * 1.02, 0.39, z);
            car.add(hub);
        });
    });

    // Garis pemisah pintu dan detail kecil bodi.
    [-0.9, 0.9].forEach(x => {
        block(car, x, 0.77, -0.02, 0.025, 0.52, 0.025, carDarkMat, 'Garis pintu');
    });
    block(car, 0, 0.98, -2.19, 0.55, 0.08, 0.035, chromeMat, 'Gril depan');

    // Tulisan identitas sederhana pada bagian samping mobil.

    car.position.set(11.5, 0, -1.5);
    car.rotation.y = 0;
    root.add(car);

    // Lampu plafon.
    const ceilingLights = [];

    for (let x = -6; x <= 6; x += 4) {
        for (let z = -5; z <= 4; z += 4) {
            const lamp = new THREE.Mesh(
                new THREE.CircleGeometry(0.22, 24),
                material('#fff1c9', 0.25)
            );

            lamp.rotation.x = -Math.PI / 2;
            lamp.position.set(x, 3.42, z);
            root.add(lamp);

            const light = new THREE.PointLight(0xffe8bd, 0.4, 5);
            light.position.set(x, 3.15, z);
            root.add(light);
            ceilingLights.push(light);
        }
    }

    // Tidak ada kipas angin di dalam model, sesuai revisi pengguna.

    // Informasi meja dan pilihan perubahan status.
    function showTable(data, group) {
        const info = document.getElementById('dt-info');

        info.innerHTML = `
            <strong>${data.name}</strong>
            <p>Kode meja: ${data.code}</p>
            <p>Area: ${data.area}</p>
            <p>Jenis: ${data.type}</p>
            <p>Kapasitas: ${data.seats} kursi</p>
            <p>Status saat ini:
                <strong style="color:${statusColors[data.status] || '#24543d'}">
                    ${statusLabels[data.status] || data.status}
                </strong>
            </p>

            <label for="dt-status" style="display:block;margin-top:12px;font-weight:700;color:#26323a;">
                Ubah Status Meja
            </label>
            <select id="dt-status" style="width:100%;padding:9px;margin-top:5px;border:1px solid #d8e0d8;border-radius:7px;background:#fff;color:#26323a;">
                <option value="available" ${data.status === 'available' ? 'selected' : ''}>Tersedia</option>
                <option value="occupied" ${data.status === 'occupied' ? 'selected' : ''}>Terpakai</option>
                <option value="reserved" ${data.status === 'reserved' ? 'selected' : ''}>Dipesan</option>
                <option value="dirty" ${data.status === 'dirty' ? 'selected' : ''}>Perlu Dibersihkan</option>
                <option value="inactive" ${data.status === 'inactive' ? 'selected' : ''}>Tidak Aktif</option>
            </select>

            <button type="button" id="dt-save-status" class="dt-btn" style="width:100%;margin-top:9px;">
                Simpan Status
            </button>
            <p id="dt-status-message" role="status" style="margin-top:7px;"></p>
        `;

        tableGroups.forEach(table => {
            table.scale.set(1, 1, 1);
        });

        group.scale.set(1.06, 1.06, 1.06);
    }

    // Klik meja menggunakan raycaster.
    const raycaster = new THREE.Raycaster();
    const pointer = new THREE.Vector2();

    let selectedGroup = null;

    // Simpan perubahan status meja ke database melalui route Laravel.
    document.getElementById('dt-info').addEventListener('click', async function(event) {
        if (event.target.id !== 'dt-save-status') return;
        if (!selectedGroup) return;

        const select = document.getElementById('dt-status');
        const message = document.getElementById('dt-status-message');
        const button = event.target;
        const table = selectedGroup.userData.table;
        const newStatus = select.value;

        button.disabled = true;
        button.textContent = 'Menyimpan...';
        message.textContent = '';

        try {
            const response = await fetch(
                `/digital-twin/tables/${encodeURIComponent(table.code)}/status`,
                {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': @json(csrf_token())
                    },
                    body: JSON.stringify({ status: newStatus })
                }
            );

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Gagal memperbarui status meja.');
            }

            // Perbarui data dan warna seluruh bagian meja beserta kursinya.
            table.status = result.status;
            applyTableStatus(selectedGroup, result.status);

            // Render ulang panel informasi, lalu tampilkan pesan berhasil.
            showTable(table, selectedGroup);
            const updatedMessage = document.getElementById('dt-status-message');
            if (updatedMessage) {
                updatedMessage.textContent = result.message || 'Status meja berhasil disimpan.';
                updatedMessage.style.color = '#24543d';
            }
        } catch (error) {
            const currentMessage = document.getElementById('dt-status-message');
            if (currentMessage) {
                currentMessage.textContent = error.message || 'Terjadi kesalahan saat menyimpan status.';
                currentMessage.style.color = '#c0392b';
            }

            button.disabled = false;
            button.textContent = 'Simpan Status';
        }
    });

    renderer.domElement.addEventListener('click', function(event) {
        const rect = renderer.domElement.getBoundingClientRect();

        pointer.x = ((event.clientX - rect.left) / rect.width) * 2 - 1;
        pointer.y = -((event.clientY - rect.top) / rect.height) * 2 + 1;

        raycaster.setFromCamera(pointer, camera);

        const hits = raycaster.intersectObjects(clickableObjects, true);

        if (!hits.length) return;

        const group = hits[0].object.userData.tableGroup;

        if (!group) return;

        selectedGroup = group;
        showTable(group.userData.table, group);
    });

    // Animasi kamera dan kontrol sudut.
    function moveCamera(position, target) {
        camera.position.set(position[0], position[1], position[2]);
        controls.target.set(target[0], target[1], target[2]);
        controls.update();
    }

    document.getElementById('dt-reset').addEventListener('click', function() {
        moveCamera([25, 23, 29], [0, 0.8, 3.2]);
    });

    document.getElementById('dt-top').addEventListener('click', function() {
        moveCamera([0, 38, 8], [0, 0, 3.5]);
    });

    document.getElementById('dt-front').addEventListener('click', function() {
        moveCamera([0, 12, 32], [0, 1, 1]);
    });

    // Resize otomatis.
    function resizeScene() {
        const width = container.clientWidth;
        const height = container.clientHeight;

        camera.aspect = width / height;
        camera.updateProjectionMatrix();

        renderer.setSize(width, height);
    }

    window.addEventListener('resize', resizeScene);

    if (window.ResizeObserver) {
        const observer = new ResizeObserver(resizeScene);
        observer.observe(container);
    }

    // Render dan animasi berkelanjutan.
    const clock = new THREE.Clock();

    function animate() {
        requestAnimationFrame(animate);

        const elapsed = clock.getElapsedTime();

        controls.update();
        renderer.render(scene, camera);
    }

    loading.style.display = 'none';
    animate();

});
</script>

@endsection

(function () {
    'use strict';

    const JSPDF_URL = 'https://cdn.jsdelivr.net/npm/jspdf@4.2.1/dist/jspdf.umd.min.js';
    const AUTOTABLE_URL = 'https://cdn.jsdelivr.net/npm/jspdf-autotable@5.0.9/dist/jspdf.plugin.autotable.min.js';

    const PALETTE = ['#7e3af2', '#0694a2', '#ff5a1f', '#e3a008', '#31c48d', '#e74694', '#3f83f8'];
    const nf = new Intl.NumberFormat('id-ID');
    const MONTH_LONG_ID = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    const LIGHT = {
        bg: '#ffffff',
        surface: '#f9fafb',
        headerBg: '#f3f4f6',
        border: '#e5e7eb',
        borderStrong: '#d1d5db',
        text: '#111827',
        textSecondary: '#374151',
        muted: '#6b7280',
        faint: '#9ca3af',
        accent: '#7e3af2',
        accentSoft: '#f3e8ff',
        green: '#047857',
        greenBg: '#def7ec',
        red: '#b91c1c',
        redBg: '#fde8e8',
        blue: '#1d4ed8',
        orange: '#c2410c',
        font: 'Inter, Nunito, "Segoe UI", Arial, sans-serif'
    };

    const MAX_CANVAS_HEIGHT = 15000;
    const MAX_CANVAS_AREA = 60000000;

    let stateGetter = null;
    let pdfLibsPromise = null;
    let activeMenuEl = null;
    let activeTriggerEl = null;
    let isExporting = false;
    let toastTimer = null;

    function fmtRp(v) {
        if (v === null || v === undefined || Number.isNaN(Number(v))) return '-';
        return 'Rp ' + nf.format(Math.round(Number(v)));
    }

    function fmtRpShort(v) {
        if (v === null || v === undefined || Number.isNaN(Number(v))) return '-';
        const n = Number(v);
        const a = Math.abs(n);
        if (a >= 1e9) return 'Rp ' + (n / 1e9).toFixed(2).replace('.', ',') + ' M';
        if (a >= 1e6) return 'Rp ' + (n / 1e6).toFixed(1).replace('.', ',') + ' Jt';
        if (a >= 1e3) return 'Rp ' + (n / 1e3).toFixed(0) + ' Rb';
        return 'Rp ' + nf.format(Math.round(n));
    }

    function fmtAxisRp(v) {
        const n = Number(v);
        const a = Math.abs(n);
        if (a >= 1e9) return 'Rp ' + (n / 1e9).toFixed(1).replace('.', ',') + 'M';
        if (a >= 1e6) return 'Rp ' + (n / 1e6).toFixed(0) + 'Jt';
        if (a >= 1e3) return 'Rp ' + (n / 1e3).toFixed(0) + 'Rb';
        return 'Rp ' + n;
    }

    function fmtNum(v) {
        if (v === null || v === undefined || Number.isNaN(Number(v))) return '-';
        return nf.format(Number(v));
    }

    function fmtPct(v) {
        if (v === null || v === undefined || Number.isNaN(Number(v))) return '-';
        const n = Number(v);
        const arrow = n >= 0 ? '▲ ' : '▼ ';
        return arrow + Math.abs(n).toFixed(2).replace('.', ',') + '%';
    }

    function fmtPctPlain(v) {
        if (v === null || v === undefined || Number.isNaN(Number(v))) return '-';
        return Number(v).toFixed(2).replace('.', ',') + '%';
    }

    function fmtNet(v) {
        const n = Number(v || 0);
        return n >= 0 ? '+' + nf.format(n) : nf.format(n);
    }

    function fmtNow() {
        const d = new Date();
        const pad = (x) => String(x).padStart(2, '0');
        return `${pad(d.getDate())} ${MONTH_LONG_ID[d.getMonth()]} ${d.getFullYear()}, ${pad(d.getHours())}:${pad(d.getMinutes())}`;
    }

    function dateStamp() {
        const d = new Date();
        const pad = (x) => String(x).padStart(2, '0');
        return `${d.getFullYear()}${pad(d.getMonth() + 1)}${pad(d.getDate())}_${pad(d.getHours())}${pad(d.getMinutes())}`;
    }

    function slugify(str) {
        return String(str || '')
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '') || 'data';
    }

    function getState() {
        if (typeof stateGetter !== 'function') {
            throw new Error('Data Analisa Historis belum siap. Muat ulang halaman lalu coba kembali.');
        }
        const s = stateGetter();
        if (!s || !s.capaian || !s.operasional) {
            throw new Error('Data laporan belum tersedia.');
        }
        return s;
    }

    // ─── Toast Notification ───────────────────────────────────────────
    function showToast(message, type) {
        let el = document.getElementById('histExportToast');
        if (!el) {
            el = document.createElement('div');
            el.id = 'histExportToast';
            el.className = 'hist-dl-toast';
            document.body.appendChild(el);
        }
        el.textContent = message;
        el.setAttribute('data-type', type || 'info');
        el.classList.add('is-visible');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => {
            el.classList.remove('is-visible');
        }, type === 'error' ? 4500 : 2800);
    }

    // ─── Script Loader for jsPDF & AutoTable ──────────────────────────
    function loadScript(src) {
        return new Promise((resolve, reject) => {
            const existing = document.querySelector(`script[data-hist-src="${src}"]`);
            if (existing) {
                if (existing.getAttribute('data-loaded') === '1') return resolve();
                existing.addEventListener('load', () => resolve(), { once: true });
                existing.addEventListener('error', () => reject(new Error('Gagal memuat ' + src)), { once: true });
                return;
            }
            const script = document.createElement('script');
            script.src = src;
            script.async = true;
            script.setAttribute('data-hist-src', src);
            script.onload = () => {
                script.setAttribute('data-loaded', '1');
                resolve();
            };
            script.onerror = () => {
                script.remove();
                reject(new Error('Gagal memuat library PDF dari CDN. Periksa koneksi internet Anda.'));
            };
            document.head.appendChild(script);
        });
    }

    function ensurePdfLibs() {
        if (window.jspdf && window.jspdf.jsPDF && hasAutoTable()) {
            return Promise.resolve();
        }
        if (!pdfLibsPromise) {
            pdfLibsPromise = loadScript(JSPDF_URL)
                .then(() => loadScript(AUTOTABLE_URL))
                .then(() => {
                    if (!window.jspdf || !window.jspdf.jsPDF) {
                        throw new Error('Library jsPDF tidak tersedia setelah dimuat.');
                    }
                    if (!hasAutoTable()) {
                        throw new Error('Plugin AutoTable tidak tersedia setelah dimuat.');
                    }
                })
                .catch((err) => {
                    pdfLibsPromise = null;
                    throw err;
                });
        }
        return pdfLibsPromise;
    }

    function hasAutoTable() {
        const jsPDF = window.jspdf && window.jspdf.jsPDF;
        return Boolean(
            (jsPDF && jsPDF.API && typeof jsPDF.API.autoTable === 'function') ||
            (window.jspdfAutoTable && typeof window.jspdfAutoTable.default === 'function') ||
            (typeof window.autoTable === 'function')
        );
    }

    function runAutoTable(doc, options) {
        if (typeof doc.autoTable === 'function') {
            doc.autoTable(options);
        } else if (window.jspdfAutoTable && typeof window.jspdfAutoTable.default === 'function') {
            window.jspdfAutoTable.default(doc, options);
        } else if (typeof window.autoTable === 'function') {
            window.autoTable(doc, options);
        } else {
            throw new Error('Fungsi AutoTable tidak ditemukan.');
        }
        return doc.lastAutoTable ? doc.lastAutoTable.finalY : (options.startY || 40);
    }

    // ─── Offscreen Print-Ready Chart.js Renderer ──────────────────────
    const whiteBgPlugin = {
        id: 'histExportWhiteBg',
        beforeDraw(chart) {
            const ctx = chart.ctx;
            ctx.save();
            ctx.setTransform(1, 0, 0, 1, 0, 0);
            ctx.fillStyle = LIGHT.bg;
            ctx.fillRect(0, 0, chart.canvas.width, chart.canvas.height);
            ctx.restore();
        }
    };

    function chartBaseOptions(extraScales, maxXTicks, isCountAxis) {
        return {
            responsive: false,
            animation: false,
            devicePixelRatio: 2,
            maintainAspectRatio: false,
            layout: {
                padding: { top: 8, right: 12, bottom: 4, left: 6 }
            },
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: LIGHT.textSecondary,
                        boxWidth: 14,
                        padding: 14,
                        font: { family: LIGHT.font, size: 12, weight: '500' }
                    }
                },
                tooltip: { enabled: false }
            },
            scales: Object.assign({
                x: {
                    grid: { display: false },
                    ticks: {
                        color: LIGHT.muted,
                        font: { family: LIGHT.font, size: 11 },
                        maxRotation: 40,
                        minRotation: 0,
                        autoSkip: true,
                        maxTicksLimit: maxXTicks || 18
                    }
                },
                y: {
                    grid: { color: LIGHT.border },
                    ticks: {
                        color: LIGHT.muted,
                        font: { family: LIGHT.font, size: 11 },
                        maxTicksLimit: 8,
                        callback: isCountAxis ? (v) => nf.format(v) : fmtAxisRp
                    }
                }
            }, extraScales || {})
        };
    }

    function pctAxis() {
        return {
            y1: {
                position: 'right',
                grid: { drawOnChartArea: false },
                ticks: {
                    color: LIGHT.muted,
                    font: { family: LIGHT.font, size: 11 },
                    maxTicksLimit: 8,
                    callback: (v) => v + '%'
                }
            }
        };
    }

    function buildChartSpec(chartKey, state) {
        const d = state.capaian;
        const op = state.operasional;
        const momYear = state.momYear || 'all';
        const yearsAll = d.yearsAll || [];
        const yearRange = yearsAll.length ? `${yearsAll[0]} - ${yearsAll[yearsAll.length - 1]}` : '';

        switch (chartKey) {
            case 'mom': {
                const filteredMom = momYear === 'all'
                    ? d.mom
                    : d.mom.filter((r) => String(r.tahun) === String(momYear));
                return {
                    key: 'mom',
                    title: `Capaian Month to Month (MoM) — ${d.jenisLabel}`,
                    subtitle: `Batang: nilai capaian per bulan. Garis: pertumbuhan dari bulan sebelumnya (%). Filter tahun: ${momYear === 'all' ? 'Semua' : momYear}.`,
                    width: 1200,
                    height: 440,
                    config: {
                        type: 'bar',
                        data: {
                            labels: filteredMom.map((r) => r.label + (r.berjalan ? '*' : '')),
                            datasets: [{
                                type: 'line',
                                label: 'MoM (%)',
                                data: filteredMom.map((r) => r.mom),
                                yAxisID: 'y1',
                                borderColor: '#ff5a1f',
                                backgroundColor: '#ff5a1f',
                                borderWidth: 2,
                                pointRadius: 3,
                                tension: 0.3,
                                order: 0
                            }, {
                                type: 'bar',
                                label: d.jenisLabel,
                                data: filteredMom.map((r) => r.nilai),
                                backgroundColor: filteredMom.map((r) => {
                                    const c = PALETTE[Math.max(0, d.years.indexOf(r.tahun)) % PALETTE.length];
                                    return r.berjalan ? c + '66' : c + 'cc';
                                }),
                                borderRadius: 3,
                                yAxisID: 'y',
                                order: 1
                            }]
                        },
                        options: chartBaseOptions(pctAxis(), momYear === 'all' ? 24 : 12, false)
                    }
                };
            }
            case 'yoy_monthly':
                return {
                    key: 'yoy_monthly',
                    title: `Perbandingan Bulanan Year on Year — ${d.jenisLabel}`,
                    subtitle: 'Perbandingan capaian bulan yang sama antar tahun (Jan - Des).',
                    width: 1100,
                    height: 420,
                    config: {
                        type: 'line',
                        data: {
                            labels: d.bulanLabels,
                            datasets: d.years.map((y, i) => ({
                                label: String(y),
                                data: d.yoyMonthly[y],
                                borderColor: PALETTE[i % PALETTE.length],
                                backgroundColor: PALETTE[i % PALETTE.length] + '22',
                                borderWidth: 3,
                                pointRadius: 3,
                                tension: 0.3,
                                spanGaps: false
                            }))
                        },
                        options: chartBaseOptions({}, 12, false)
                    }
                };
            case 'yoy_growth': {
                const opts = chartBaseOptions({}, 12, false);
                opts.scales.y.ticks.callback = (v) => v + '%';
                return {
                    key: 'yoy_growth',
                    title: `Pertumbuhan YoY per Bulan (%) — ${d.jenisLabel}`,
                    subtitle: 'Persentase kenaikan/penurunan dibanding bulan yang sama tahun sebelumnya.',
                    width: 1100,
                    height: 420,
                    config: {
                        type: 'bar',
                        data: {
                            labels: d.bulanLabels,
                            datasets: d.years.map((y, i) => ({
                                label: y + ' vs ' + (y - 1),
                                data: d.bulanLabels.map((_, idx) => {
                                    const row = d.mom.find((r) => r.tahun === y && r.bulan === idx + 1);
                                    return row ? row.yoy : null;
                                }),
                                backgroundColor: PALETTE[i % PALETTE.length] + 'cc',
                                borderRadius: 3
                            }))
                        },
                        options: opts
                    }
                };
            }
            case 'yearly': {
                const datasets = [{
                    type: 'line',
                    label: 'Pertumbuhan YoY (%)',
                    data: d.yearly.map((r) => r.berjalan ? r.yoy_ytd : r.yoy),
                    yAxisID: 'y1',
                    borderColor: '#ff5a1f',
                    backgroundColor: '#ff5a1f',
                    borderWidth: 2,
                    pointRadius: 3,
                    tension: 0.3,
                    order: 0
                }, {
                    type: 'bar',
                    label: 'Realisasi Setahun',
                    data: d.yearly.map((r) => r.total),
                    backgroundColor: '#7e3af2cc',
                    borderRadius: 3,
                    order: 3
                }, {
                    type: 'bar',
                    label: `YTD (${d.ytdLabel})`,
                    data: d.yearly.map((r) => r.ytd),
                    backgroundColor: '#0694a2cc',
                    borderRadius: 3,
                    order: 4
                }];
                if (d.jenis === 'total') {
                    datasets.push({
                        type: 'line',
                        label: 'Target',
                        data: d.yearly.map((r) => r.target),
                        borderColor: '#6b7280',
                        backgroundColor: 'transparent',
                        borderDash: [6, 5],
                        borderWidth: 2,
                        pointRadius: 4,
                        order: 1
                    });
                    datasets.push({
                        type: 'line',
                        label: 'Potensi',
                        data: d.yearly.map((r) => r.potensi),
                        borderColor: '#3f83f8',
                        backgroundColor: 'transparent',
                        borderWidth: 2,
                        pointRadius: 4,
                        tension: 0.3,
                        order: 2
                    });
                }
                return {
                    key: 'yearly',
                    title: `Tren Tahunan: Capaian Year to Year${d.jenis === 'total' ? ', Target & Potensi' : ''} (${yearRange})`,
                    subtitle: `Perbandingan total setahun, YTD (${d.ytdLabel})${d.jenis === 'total' ? ', Target, dan Potensi Tahunan' : ''}. (*) Tahun berjalan menggunakan YTD.`,
                    width: 1200,
                    height: 440,
                    config: {
                        type: 'bar',
                        data: {
                            labels: d.yearly.map((r) => r.tahun + (r.berjalan ? '*' : '')),
                            datasets: datasets
                        },
                        options: chartBaseOptions(pctAxis(), 12, false)
                    }
                };
            }
            case 'growth':
                return {
                    key: 'growth',
                    title: `Tren Pertumbuhan Jukir & Titik Aktif (${yearRange})`,
                    subtitle: 'Jumlah juru parkir aktif dan titik lokasi aktif per akhir tahun.',
                    width: 1100,
                    height: 420,
                    config: {
                        type: 'line',
                        data: {
                            labels: op.growthData.map((r) => r.tahun),
                            datasets: [{
                                label: 'Jukir Aktif',
                                data: op.growthData.map((r) => r.jukir_aktif),
                                borderColor: '#ff5a1f',
                                backgroundColor: '#ff5a1f22',
                                borderWidth: 3,
                                pointRadius: 4,
                                tension: 0.35,
                                fill: true
                            }, {
                                label: 'Titik Aktif',
                                data: op.growthData.map((r) => r.titik_aktif),
                                borderColor: '#0e9f6e',
                                backgroundColor: '#0e9f6e22',
                                borderWidth: 3,
                                pointRadius: 4,
                                tension: 0.35,
                                fill: true
                            }]
                        },
                        options: chartBaseOptions({}, 12, true)
                    }
                };
            case 'jukir_activity':
                return {
                    key: 'jukir_activity',
                    title: 'Tren Registrasi & Non-Aktif Juru Parkir',
                    subtitle: 'Perbandingan jukir terdaftar baru dan jukir dinonaktifkan per tahun.',
                    width: 1100,
                    height: 420,
                    config: {
                        type: 'line',
                        data: {
                            labels: op.jukirStats.map((r) => r.tahun),
                            datasets: [{
                                label: 'Jukir Terdaftar',
                                data: op.jukirStats.map((r) => r.reg),
                                borderColor: '#3f83f8',
                                backgroundColor: '#3f83f822',
                                borderWidth: 3,
                                pointRadius: 4,
                                tension: 0.35,
                                fill: true
                            }, {
                                label: 'Jukir Non-Aktif',
                                data: op.jukirStats.map((r) => r.nonactive),
                                borderColor: '#e02424',
                                backgroundColor: '#e0242422',
                                borderWidth: 3,
                                pointRadius: 4,
                                tension: 0.35,
                                fill: true
                            }]
                        },
                        options: chartBaseOptions({}, 12, true)
                    }
                };
            case 'titik_activity':
                return {
                    key: 'titik_activity',
                    title: 'Perbandingan Titik Baru vs Dinonaktifkan',
                    subtitle: 'Dinamika penambahan titik parkir baru dan penonaktifan per tahun.',
                    width: 1100,
                    height: 420,
                    config: {
                        type: 'line',
                        data: {
                            labels: op.titikStats.map((r) => r.tahun),
                            datasets: [{
                                label: 'Titik Baru',
                                data: op.titikStats.map((r) => r.baru),
                                borderColor: '#3f83f8',
                                backgroundColor: '#3f83f822',
                                borderWidth: 3,
                                pointRadius: 4,
                                tension: 0.35,
                                fill: true
                            }, {
                                label: 'Titik Dinonaktifkan',
                                data: op.titikStats.map((r) => r.dinonaktifkan),
                                borderColor: '#e02424',
                                backgroundColor: '#e0242422',
                                borderWidth: 3,
                                pointRadius: 4,
                                tension: 0.35,
                                fill: true
                            }]
                        },
                        options: chartBaseOptions({}, 12, true)
                    }
                };
            default:
                throw new Error(`Jenis grafik tidak dikenali: ${chartKey}`);
        }
    }

    function renderChartOffscreen(chartKey, state) {
        if (typeof window.Chart !== 'function') {
            throw new Error('Chart.js belum siap. Periksa koneksi internet Anda lalu muat ulang halaman.');
        }
        const spec = buildChartSpec(chartKey, state);
        const canvas = document.createElement('canvas');
        canvas.width = spec.width;
        canvas.height = spec.height;
        canvas.style.width = spec.width + 'px';
        canvas.style.height = spec.height + 'px';
        const ctx = canvas.getContext('2d');

        const chart = new window.Chart(ctx, Object.assign({}, spec.config, {
            plugins: [whiteBgPlugin]
        }));
        if (typeof chart.update === 'function') {
            chart.update('none');
        }

        // Snapshot pixels before chart.destroy() clears the Chart.js canvas
        const snapshot = document.createElement('canvas');
        snapshot.width = canvas.width;
        snapshot.height = canvas.height;
        const snapCtx = snapshot.getContext('2d');
        snapCtx.fillStyle = LIGHT.bg;
        snapCtx.fillRect(0, 0, snapshot.width, snapshot.height);
        snapCtx.drawImage(canvas, 0, 0);

        const dataUrl = typeof chart.toBase64Image === 'function'
            ? chart.toBase64Image('image/png', 1)
            : snapshot.toDataURL('image/png');
        chart.destroy();

        return {
            key: spec.key,
            title: spec.title,
            subtitle: spec.subtitle,
            width: spec.width,
            height: spec.height,
            canvas: snapshot,
            dataUrl: dataUrl
        };
    }

    // ─── Structured Table Builders ────────────────────────────────────
    function makeCell(text, opts) {
        const o = opts || {};
        return {
            text: text == null ? '-' : String(text),
            sub: o.sub || null,
            align: o.align || 'left',
            color: o.color || LIGHT.textSecondary,
            bold: Boolean(o.bold),
            bg: o.bg || null
        };
    }

    function buildTableSpec(tableKey, state) {
        const d = state.capaian;
        const op = state.operasional;
        const rincianYear = state.rincianYear || 'all';
        const yearsAll = d.yearsAll || [];
        const yearRange = yearsAll.length ? `${yearsAll[0]} - ${yearsAll[yearsAll.length - 1]}` : '';

        switch (tableKey) {
            case 'rekap_yearly': {
                const isTotal = d.jenis === 'total';
                const columns = [
                    { label: 'Tahun', align: 'left', weight: 1.0 },
                    { label: 'Realisasi', align: 'right', weight: 1.45 },
                    { label: 'YoY', align: 'right', weight: 1.05 },
                    { label: `YTD (${d.ytdLabel})`, align: 'right', weight: 1.45 },
                    { label: 'YoY YTD', align: 'right', weight: 1.05 }
                ];
                if (isTotal) {
                    columns.push(
                        { label: 'Pencapaian (Adj.)', align: 'right', weight: 1.45 },
                        { label: 'Target', align: 'right', weight: 1.45 },
                        { label: 'Potensi', align: 'right', weight: 1.45 },
                        { label: 'Capaian (%)', align: 'right', weight: 1.05 }
                    );
                }
                const rows = d.yearly.map((r) => {
                    const cells = [
                        makeCell(String(r.tahun), {
                            bold: true,
                            color: LIGHT.text,
                            sub: r.berjalan ? `berjalan (${r.jumlah_bulan} bln)` : null
                        }),
                        makeCell(fmtRp(r.total), { align: 'right', bold: true, color: LIGHT.text }),
                        makeCell(fmtPct(r.yoy), {
                            align: 'right',
                            bold: r.yoy !== null,
                            color: r.yoy === null ? LIGHT.faint : (r.yoy >= 0 ? LIGHT.green : LIGHT.red)
                        }),
                        makeCell(fmtRp(r.ytd), { align: 'right' }),
                        makeCell(fmtPct(r.yoy_ytd), {
                            align: 'right',
                            bold: r.yoy_ytd !== null,
                            color: r.yoy_ytd === null ? LIGHT.faint : (r.yoy_ytd >= 0 ? LIGHT.green : LIGHT.red)
                        })
                    ];
                    if (isTotal) {
                        cells.push(
                            makeCell(fmtRp(r.pencapaian_adjusted), { align: 'right', bold: true, color: LIGHT.green }),
                            makeCell(fmtRp(r.target), {
                                align: 'right',
                                color: LIGHT.muted,
                                sub: r.is_perubahan && r.target_awal ? `Awal: ${fmtRp(r.target_awal)}` : null
                            }),
                            makeCell(fmtRp(r.potensi), { align: 'right', bold: true, color: LIGHT.blue }),
                            makeCell(r.capaian_adjusted !== null ? fmtPctPlain(r.capaian_adjusted) : '-', {
                                align: 'right',
                                bold: r.capaian_adjusted !== null,
                                color: r.capaian_adjusted !== null ? LIGHT.accent : LIGHT.faint,
                                sub: r.is_perubahan && r.capaian_awal ? `Awal: ${fmtPctPlain(r.capaian_awal)}` : null
                            })
                        );
                    }
                    return cells;
                });
                return {
                    key: 'rekap_yearly',
                    title: `Rekap Year to Year (${yearRange}) — ${d.jenisLabel}`,
                    subtitle: `Perbandingan tahunan realisasi, YTD (${d.ytdLabel})${isTotal ? ', pencapaian adjusted, target, potensi, dan persentase capaian' : ''}.`,
                    columns: columns,
                    rows: rows
                };
            }
            case 'rincian_mom': {
                const reversed = d.mom.slice().reverse();
                const filtered = rincianYear === 'all'
                    ? reversed
                    : reversed.filter((r) => String(r.tahun) === String(rincianYear));
                const columns = [
                    { label: 'Bulan', align: 'left', weight: 1.2 },
                    { label: 'Capaian', align: 'right', weight: 1.45 },
                    { label: 'Bulan Sebelumnya', align: 'right', weight: 1.45 },
                    { label: 'MoM', align: 'right', weight: 1.05 },
                    { label: 'Bulan Sama Tahun Lalu', align: 'right', weight: 1.5 },
                    { label: 'YoY', align: 'right', weight: 1.05 }
                ];
                const rows = filtered.map((r) => [
                    makeCell(r.label, {
                        bold: true,
                        color: LIGHT.text,
                        sub: r.berjalan ? '(berjalan)' : null
                    }),
                    makeCell(fmtRp(r.nilai), { align: 'right', bold: true, color: LIGHT.text }),
                    makeCell(fmtRp(r.sebelumnya), { align: 'right', color: LIGHT.muted }),
                    makeCell(fmtPct(r.mom), {
                        align: 'right',
                        bold: r.mom !== null,
                        color: r.mom === null ? LIGHT.faint : (r.mom >= 0 ? LIGHT.green : LIGHT.red)
                    }),
                    makeCell(fmtRp(r.tahun_lalu), { align: 'right', color: LIGHT.muted }),
                    makeCell(fmtPct(r.yoy), {
                        align: 'right',
                        bold: r.yoy !== null,
                        color: r.yoy === null ? LIGHT.faint : (r.yoy >= 0 ? LIGHT.green : LIGHT.red)
                    })
                ]);
                return {
                    key: 'rincian_mom',
                    title: `Rincian Month to Month — ${d.jenisLabel}`,
                    subtitle: `Filter tahun: ${rincianYear === 'all' ? `Semua (${filtered.length} bulan)` : `${rincianYear} (${filtered.length} bulan)`}.`,
                    columns: columns,
                    rows: rows
                };
            }
            case 'growth_table':
                return {
                    key: 'growth_table',
                    title: `Pertumbuhan Jukir & Titik Aktif (${yearRange})`,
                    subtitle: 'Rekap jumlah jukir aktif dan titik lokasi aktif per tahun.',
                    columns: [
                        { label: 'Tahun', align: 'left', weight: 1.0 },
                        { label: 'Jukir Aktif', align: 'right', weight: 1.2 },
                        { label: 'Titik Aktif', align: 'right', weight: 1.2 }
                    ],
                    rows: op.growthData.map((r) => [
                        makeCell(String(r.tahun), { bold: true, color: LIGHT.text }),
                        makeCell(fmtNum(r.jukir_aktif), { align: 'right', bold: true, color: LIGHT.orange }),
                        makeCell(fmtNum(r.titik_aktif), { align: 'right', bold: true, color: LIGHT.green })
                    ])
                };
            case 'jukir_table':
                return {
                    key: 'jukir_table',
                    title: 'Registrasi & Non-Aktif Juru Parkir',
                    subtitle: 'Jumlah jukir terdaftar dan dinonaktifkan per tahun.',
                    columns: [
                        { label: 'Tahun', align: 'left', weight: 1.0 },
                        { label: 'Jukir Terdaftar', align: 'right', weight: 1.2 },
                        { label: 'Jukir Non-Aktif', align: 'right', weight: 1.2 }
                    ],
                    rows: op.jukirStats.map((r) => [
                        makeCell(String(r.tahun), { bold: true, color: LIGHT.text }),
                        makeCell(fmtNum(r.reg), { align: 'right', bold: true, color: LIGHT.blue }),
                        makeCell(fmtNum(r.nonactive), { align: 'right', bold: true, color: LIGHT.red })
                    ])
                };
            case 'titik_table':
                return {
                    key: 'titik_table',
                    title: 'Perbandingan Titik Baru vs Dinonaktifkan',
                    subtitle: 'Jumlah titik parkir baru, dinonaktifkan, dan pertumbuhan bersih per tahun.',
                    columns: [
                        { label: 'Tahun', align: 'left', weight: 1.0 },
                        { label: 'Titik Baru', align: 'right', weight: 1.2 },
                        { label: 'Dinonaktifkan', align: 'right', weight: 1.2 },
                        { label: 'Net Growth', align: 'right', weight: 1.2 }
                    ],
                    rows: op.titikStats.map((r) => {
                        const net = Number(r.baru || 0) - Number(r.dinonaktifkan || 0);
                        return [
                            makeCell(String(r.tahun), { bold: true, color: LIGHT.text }),
                            makeCell(fmtNum(r.baru), { align: 'right', bold: true, color: LIGHT.blue }),
                            makeCell(fmtNum(r.dinonaktifkan), { align: 'right', bold: true, color: LIGHT.red }),
                            makeCell(fmtNet(net), {
                                align: 'right',
                                bold: true,
                                color: net >= 0 ? LIGHT.green : LIGHT.red
                            })
                        ];
                    })
                };
            default:
                throw new Error(`Jenis tabel tidak dikenali: ${tableKey}`);
        }
    }

    // ─── KPI Summary Builders ─────────────────────────────────────────
    function buildKpiCards(tab, state) {
        if (tab === 'capaian') {
            const d = state.capaian;
            const currentRow = d.yearly.length ? d.yearly[d.yearly.length - 1] : null;
            const lastMom = d.mom.length ? d.mom[d.mom.length - 1] : null;
            const yoyVal = currentRow ? currentRow.yoy_ytd : null;
            const momVal = lastMom ? lastMom.mom : null;
            return [
                {
                    label: `${d.jenisLabel} ${currentRow ? currentRow.tahun : ''}`,
                    sublabel: `Periode ${d.ytdLabel}`,
                    value: fmtRp(currentRow ? currentRow.ytd : null),
                    valueColor: LIGHT.text,
                    note: `Total ${currentRow ? currentRow.jumlah_bulan : 0} bulan berjalan`
                },
                {
                    label: `YoY YTD vs ${currentRow ? currentRow.tahun - 1 : ''}`,
                    sublabel: `Periode ${d.ytdLabel}`,
                    value: fmtPct(yoyVal),
                    valueColor: yoyVal === null ? LIGHT.muted : (yoyVal >= 0 ? LIGHT.green : LIGHT.red),
                    note: `${currentRow ? currentRow.tahun - 1 : ''}: ${fmtRp(currentRow ? currentRow.ytd_tahun_lalu : null)}`
                },
                {
                    label: `MoM ${lastMom ? lastMom.label : '-'}`,
                    sublabel: lastMom && lastMom.berjalan ? 'Bulan berjalan' : 'Bulan terakhir',
                    value: fmtPct(momVal),
                    valueColor: momVal === null ? LIGHT.muted : (momVal >= 0 ? LIGHT.green : LIGHT.red),
                    note: fmtRp(lastMom ? lastMom.nilai : null)
                },
                {
                    label: `Capaian Target ${currentRow ? currentRow.tahun : ''}`,
                    sublabel: 'Terhadap target tahunan',
                    value: currentRow && currentRow.capaian_target !== null ? fmtPctPlain(currentRow.capaian_target) : '-',
                    valueColor: currentRow && currentRow.capaian_target !== null ? LIGHT.accent : LIGHT.muted,
                    note: currentRow && currentRow.target
                        ? `Target: ${fmtRpShort(currentRow.target)}${currentRow.is_perubahan && currentRow.target_awal ? ` (Awal: ${fmtRpShort(currentRow.target_awal)})` : ''}`
                        : 'Hanya untuk Total Pendapatan'
                }
            ];
        }

        const op = state.operasional;
        const lastGrowth = op.growthData.length ? op.growthData[op.growthData.length - 1] : { tahun: '', jukir_aktif: 0, titik_aktif: 0 };
        const lastTitik = op.titikStats.length ? op.titikStats[op.titikStats.length - 1] : { baru: 0, dinonaktifkan: 0 };
        const netLatest = Number(lastTitik.baru || 0) - Number(lastTitik.dinonaktifkan || 0);
        return [
            {
                label: `Jukir Aktif (${lastGrowth.tahun})`,
                sublabel: 'Akumulasi aktif',
                value: `${fmtNum(lastGrowth.jukir_aktif)} Jukir`,
                valueColor: LIGHT.orange,
                note: 'Data akhir periode'
            },
            {
                label: `Titik Aktif (${lastGrowth.tahun})`,
                sublabel: 'Lokasi parkir aktif',
                value: `${fmtNum(lastGrowth.titik_aktif)} Lokasi`,
                valueColor: LIGHT.green,
                note: 'Data akhir periode'
            },
            {
                label: `Net Growth (${lastGrowth.tahun})`,
                sublabel: 'Titik baru - dinonaktifkan',
                value: `${fmtNet(netLatest)} Titik`,
                valueColor: netLatest >= 0 ? LIGHT.green : LIGHT.red,
                note: `Baru: ${fmtNum(lastTitik.baru)} • Nonaktif: ${fmtNum(lastTitik.dinonaktifkan)}`
            }
        ];
    }

    // ─── Export Job Descriptor ────────────────────────────────────────
    function buildExportJob(scope, state) {
        const d = state.capaian;
        const jenisSlug = slugify(d.jenis);
        const momYear = state.momYear || 'all';
        const rincianYear = state.rincianYear || 'all';
        const tab = state.activeTab === 'operasional' ? 'operasional' : 'capaian';

        const momFilterText = momYear === 'all' ? 'Semua Tahun' : momYear;
        const rincianFilterText = rincianYear === 'all' ? 'Semua Tahun' : rincianYear;

        if (scope === 'full') {
            if (tab === 'capaian') {
                return {
                    title: `Laporan Lengkap Capaian Pendapatan — ${d.jenisLabel}`,
                    meta: `Tab: Capaian Pendapatan  •  Komponen: ${d.jenisLabel}  •  Filter MoM: ${momFilterText}  •  Filter Rincian: ${rincianFilterText}`,
                    filenameBase: `sijukir-historis-capaian-${jenisSlug}-lengkap`,
                    kpis: buildKpiCards('capaian', state),
                    blocks: [
                        { type: 'chart', key: 'mom' },
                        { type: 'chart', key: 'yoy_monthly' },
                        { type: 'chart', key: 'yoy_growth' },
                        { type: 'chart', key: 'yearly' },
                        { type: 'table', key: 'rekap_yearly' },
                        { type: 'table', key: 'rincian_mom' }
                    ]
                };
            }
            return {
                title: 'Laporan Lengkap Jukir & Titik Parkir',
                meta: 'Tab: Jukir & Titik Parkir  •  Seluruh grafik & tabel historis',
                filenameBase: 'sijukir-historis-operasional-lengkap',
                kpis: buildKpiCards('operasional', state),
                blocks: [
                    { type: 'chart', key: 'growth' },
                    { type: 'table', key: 'growth_table' },
                    { type: 'chart', key: 'jukir_activity' },
                    { type: 'table', key: 'jukir_table' },
                    { type: 'chart', key: 'titik_activity' },
                    { type: 'table', key: 'titik_table' }
                ]
            };
        }

        if (scope === 'all_charts') {
            if (tab === 'capaian') {
                return {
                    title: `Semua Grafik Capaian Pendapatan — ${d.jenisLabel}`,
                    meta: `Tab: Capaian Pendapatan  •  Komponen: ${d.jenisLabel}  •  Filter MoM: ${momFilterText}`,
                    filenameBase: `sijukir-historis-capaian-${jenisSlug}-grafik`,
                    kpis: null,
                    blocks: [
                        { type: 'chart', key: 'mom' },
                        { type: 'chart', key: 'yoy_monthly' },
                        { type: 'chart', key: 'yoy_growth' },
                        { type: 'chart', key: 'yearly' }
                    ]
                };
            }
            return {
                title: 'Semua Grafik Jukir & Titik Parkir',
                meta: 'Tab: Jukir & Titik Parkir',
                filenameBase: 'sijukir-historis-operasional-grafik',
                kpis: null,
                blocks: [
                    { type: 'chart', key: 'growth' },
                    { type: 'chart', key: 'jukir_activity' },
                    { type: 'chart', key: 'titik_activity' }
                ]
            };
        }

        if (scope === 'all_tables') {
            if (tab === 'capaian') {
                return {
                    title: `Semua Tabel Capaian Pendapatan — ${d.jenisLabel}`,
                    meta: `Tab: Capaian Pendapatan  •  Komponen: ${d.jenisLabel}  •  Filter Rincian: ${rincianFilterText}`,
                    filenameBase: `sijukir-historis-capaian-${jenisSlug}-tabel`,
                    kpis: null,
                    blocks: [
                        { type: 'table', key: 'rekap_yearly' },
                        { type: 'table', key: 'rincian_mom' }
                    ]
                };
            }
            return {
                title: 'Semua Tabel Jukir & Titik Parkir',
                meta: 'Tab: Jukir & Titik Parkir',
                filenameBase: 'sijukir-historis-operasional-tabel',
                kpis: null,
                blocks: [
                    { type: 'table', key: 'growth_table' },
                    { type: 'table', key: 'jukir_table' },
                    { type: 'table', key: 'titik_table' }
                ]
            };
        }

        // Individual items
        const singleMap = {
            chart_mom: {
                title: `Capaian Month to Month (MoM) — ${d.jenisLabel}`,
                meta: `Komponen: ${d.jenisLabel}  •  Filter Tahun: ${momFilterText}`,
                filenameBase: `sijukir-historis-grafik-mom-${jenisSlug}-${slugify(momYear)}`,
                blocks: [{ type: 'chart', key: 'mom' }]
            },
            chart_yoy_monthly: {
                title: `Perbandingan Bulanan Year on Year — ${d.jenisLabel}`,
                meta: `Komponen: ${d.jenisLabel}`,
                filenameBase: `sijukir-historis-grafik-yoy-bulanan-${jenisSlug}`,
                blocks: [{ type: 'chart', key: 'yoy_monthly' }]
            },
            chart_yoy_growth: {
                title: `Pertumbuhan YoY per Bulan (%) — ${d.jenisLabel}`,
                meta: `Komponen: ${d.jenisLabel}`,
                filenameBase: `sijukir-historis-grafik-yoy-persen-${jenisSlug}`,
                blocks: [{ type: 'chart', key: 'yoy_growth' }]
            },
            chart_yearly: {
                title: `Tren Tahunan Year to Year — ${d.jenisLabel}`,
                meta: `Komponen: ${d.jenisLabel}`,
                filenameBase: `sijukir-historis-grafik-tahunan-${jenisSlug}`,
                blocks: [{ type: 'chart', key: 'yearly' }]
            },
            table_rekap_yearly: {
                title: `Rekap Year to Year — ${d.jenisLabel}`,
                meta: `Komponen: ${d.jenisLabel}`,
                filenameBase: `sijukir-historis-tabel-rekap-yoy-${jenisSlug}`,
                blocks: [{ type: 'table', key: 'rekap_yearly' }]
            },
            table_rincian_mom: {
                title: `Rincian Month to Month — ${d.jenisLabel}`,
                meta: `Komponen: ${d.jenisLabel}  •  Filter Tahun: ${rincianFilterText}`,
                filenameBase: `sijukir-historis-tabel-rincian-mom-${jenisSlug}-${slugify(rincianYear)}`,
                blocks: [{ type: 'table', key: 'rincian_mom' }]
            },
            op_growth_both: {
                title: 'Tren Pertumbuhan Jukir & Titik Aktif',
                meta: 'Tab: Jukir & Titik Parkir  •  Grafik & Tabel',
                filenameBase: 'sijukir-historis-pertumbuhan-jukir-titik',
                blocks: [{ type: 'chart', key: 'growth' }, { type: 'table', key: 'growth_table' }]
            },
            op_growth_chart: {
                title: 'Grafik Pertumbuhan Jukir & Titik Aktif',
                meta: 'Tab: Jukir & Titik Parkir  •  Grafik',
                filenameBase: 'sijukir-historis-grafik-pertumbuhan-jukir-titik',
                blocks: [{ type: 'chart', key: 'growth' }]
            },
            op_growth_table: {
                title: 'Tabel Pertumbuhan Jukir & Titik Aktif',
                meta: 'Tab: Jukir & Titik Parkir  •  Tabel',
                filenameBase: 'sijukir-historis-tabel-pertumbuhan-jukir-titik',
                blocks: [{ type: 'table', key: 'growth_table' }]
            },
            op_jukir_both: {
                title: 'Registrasi & Non-Aktif Juru Parkir',
                meta: 'Tab: Jukir & Titik Parkir  •  Grafik & Tabel',
                filenameBase: 'sijukir-historis-registrasi-nonaktif-jukir',
                blocks: [{ type: 'chart', key: 'jukir_activity' }, { type: 'table', key: 'jukir_table' }]
            },
            op_jukir_chart: {
                title: 'Grafik Registrasi & Non-Aktif Juru Parkir',
                meta: 'Tab: Jukir & Titik Parkir  •  Grafik',
                filenameBase: 'sijukir-historis-grafik-registrasi-nonaktif-jukir',
                blocks: [{ type: 'chart', key: 'jukir_activity' }]
            },
            op_jukir_table: {
                title: 'Tabel Registrasi & Non-Aktif Juru Parkir',
                meta: 'Tab: Jukir & Titik Parkir  •  Tabel',
                filenameBase: 'sijukir-historis-tabel-registrasi-nonaktif-jukir',
                blocks: [{ type: 'table', key: 'jukir_table' }]
            },
            op_titik_both: {
                title: 'Perbandingan Titik Baru vs Dinonaktifkan',
                meta: 'Tab: Jukir & Titik Parkir  •  Grafik & Tabel',
                filenameBase: 'sijukir-historis-titik-baru-vs-nonaktif',
                blocks: [{ type: 'chart', key: 'titik_activity' }, { type: 'table', key: 'titik_table' }]
            },
            op_titik_chart: {
                title: 'Grafik Titik Baru vs Dinonaktifkan',
                meta: 'Tab: Jukir & Titik Parkir  •  Grafik',
                filenameBase: 'sijukir-historis-grafik-titik-baru-vs-nonaktif',
                blocks: [{ type: 'chart', key: 'titik_activity' }]
            },
            op_titik_table: {
                title: 'Tabel Titik Baru vs Dinonaktifkan',
                meta: 'Tab: Jukir & Titik Parkir  •  Tabel',
                filenameBase: 'sijukir-historis-tabel-titik-baru-vs-nonaktif',
                blocks: [{ type: 'table', key: 'titik_table' }]
            }
        };

        const job = singleMap[scope];
        if (!job) throw new Error(`Target ekspor tidak dikenali: ${scope}`);
        return Object.assign({ kpis: null }, job);
    }

    // ─── Canvas Drawing Helpers (PNG / JPG Composer) ──────────────────
    function roundRect(ctx, x, y, w, h, r) {
        const radius = Math.min(r, w / 2, h / 2);
        ctx.beginPath();
        ctx.moveTo(x + radius, y);
        ctx.arcTo(x + w, y, x + w, y + h, radius);
        ctx.arcTo(x + w, y + h, x, y + h, radius);
        ctx.arcTo(x, y + h, x, y, radius);
        ctx.arcTo(x, y, x + w, y, radius);
        ctx.closePath();
    }

    function wrapLines(ctx, text, maxWidth) {
        const str = String(text || '');
        if (!str) return [''];
        const words = str.split(/\s+/);
        const lines = [];
        let line = '';
        for (let i = 0; i < words.length; i++) {
            const test = line ? line + ' ' + words[i] : words[i];
            if (ctx.measureText(test).width > maxWidth && line) {
                lines.push(line);
                line = words[i];
            } else {
                line = test;
            }
        }
        if (line) lines.push(line);
        return lines;
    }

    function computeTableLayout(ctx, spec, innerWidth) {
        const totalWeight = spec.columns.reduce((sum, c) => sum + (c.weight || 1), 0);
        const colWidths = spec.columns.map((c) => (innerWidth * (c.weight || 1)) / totalWeight);
        const headerH = 38;
        const rowHeights = spec.rows.map((row) => {
            const hasSub = row.some((c) => c.sub);
            return hasSub ? 46 : 32;
        });
        const bodyH = spec.rows.length ? rowHeights.reduce((a, b) => a + b, 0) : 40;
        const titleBlockH = 54;
        const pad = 16;
        return {
            colWidths: colWidths,
            headerH: headerH,
            rowHeights: rowHeights,
            bodyH: bodyH,
            titleBlockH: titleBlockH,
            pad: pad,
            totalH: pad + titleBlockH + headerH + bodyH + pad
        };
    }

    function triggerDownload(blobOrUrl, filename) {
        const a = document.createElement('a');
        if (typeof blobOrUrl === 'string') {
            a.href = blobOrUrl;
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            a.remove();
            return;
        }
        const url = URL.createObjectURL(blobOrUrl);
        a.href = url;
        a.download = filename;
        document.body.appendChild(a);
        a.click();
        a.remove();
        setTimeout(() => URL.revokeObjectURL(url), 1500);
    }

    function exportImage(job, state, format) {
        const W = 1280;
        const PAD = 32;
        const INNER_W = W - PAD * 2;
        const GAP = 22;
        const HEADER_H = 100;
        const KPI_H = job.kpis ? 104 : 0;
        const FOOTER_H = 44;
        const timestamp = fmtNow();

        // Measure pass
        const measureCanvas = document.createElement('canvas');
        const mCtx = measureCanvas.getContext('2d');
        const renderedBlocks = [];

        let contentH = 0;
        for (let i = 0; i < job.blocks.length; i++) {
            const b = job.blocks[i];
            if (b.type === 'chart') {
                const chart = renderChartOffscreen(b.key, state);
                const drawW = INNER_W - 32;
                const drawH = Math.round((chart.height / chart.width) * drawW);
                const cardH = 18 + 50 + drawH + 18;
                renderedBlocks.push({ type: 'chart', chart: chart, drawW: drawW, drawH: drawH, cardH: cardH });
                contentH += cardH + GAP;
            } else {
                const spec = buildTableSpec(b.key, state);
                const layout = computeTableLayout(mCtx, spec, INNER_W - 32);
                renderedBlocks.push({ type: 'table', spec: spec, layout: layout, cardH: layout.totalH });
                contentH += layout.totalH + GAP;
            }
        }

        const totalH = PAD + HEADER_H + (KPI_H ? KPI_H + GAP : 0) + Math.max(0, contentH - GAP) + 18 + FOOTER_H;

        // Protect against browser canvas size limits on very tall exports
        let scale = 2;
        if (totalH * scale > MAX_CANVAS_HEIGHT) {
            scale = MAX_CANVAS_HEIGHT / totalH;
        }
        if (W * totalH * scale * scale > MAX_CANVAS_AREA) {
            scale = Math.sqrt(MAX_CANVAS_AREA / (W * totalH));
        }
        scale = Math.max(0.75, Math.min(2, scale));

        const canvas = document.createElement('canvas');
        canvas.width = Math.round(W * scale);
        canvas.height = Math.round(totalH * scale);
        const ctx = canvas.getContext('2d');
        ctx.scale(scale, scale);

        // Full opaque white background (essential for JPG)
        ctx.fillStyle = LIGHT.bg;
        ctx.fillRect(0, 0, W, totalH);

        // Top accent bar
        ctx.fillStyle = LIGHT.accent;
        ctx.fillRect(0, 0, W, 6);

        // Header
        let y = PAD;
        ctx.fillStyle = LIGHT.accent;
        ctx.font = `700 12px ${LIGHT.font}`;
        ctx.textAlign = 'left';
        ctx.textBaseline = 'top';
        ctx.fillText('SIJUKIR  •  ANALISA HISTORIS & CAPAIAN PARKIR', PAD, y);

        ctx.fillStyle = LIGHT.muted;
        ctx.font = `400 12px ${LIGHT.font}`;
        ctx.textAlign = 'right';
        ctx.fillText(`Diunduh: ${timestamp}`, W - PAD, y);

        ctx.textAlign = 'left';
        ctx.fillStyle = LIGHT.text;
        ctx.font = `700 24px ${LIGHT.font}`;
        ctx.fillText(job.title, PAD, y + 22);

        ctx.fillStyle = LIGHT.muted;
        ctx.font = `400 13px ${LIGHT.font}`;
        const metaLines = wrapLines(ctx, job.meta, INNER_W);
        ctx.fillText(metaLines[0] || '', PAD, y + 56);

        ctx.strokeStyle = LIGHT.border;
        ctx.lineWidth = 1.5;
        ctx.beginPath();
        ctx.moveTo(PAD, y + 82);
        ctx.lineTo(W - PAD, y + 82);
        ctx.stroke();

        y += HEADER_H;

        // KPI Cards
        if (job.kpis && job.kpis.length) {
            const count = job.kpis.length;
            const kGap = 14;
            const kW = (INNER_W - kGap * (count - 1)) / count;
            for (let i = 0; i < count; i++) {
                const k = job.kpis[i];
                const kx = PAD + i * (kW + kGap);
                ctx.fillStyle = LIGHT.surface;
                roundRect(ctx, kx, y, kW, KPI_H, 10);
                ctx.fill();
                ctx.strokeStyle = LIGHT.border;
                ctx.lineWidth = 1;
                ctx.stroke();

                ctx.textAlign = 'left';
                ctx.fillStyle = LIGHT.muted;
                ctx.font = `600 11px ${LIGHT.font}`;
                ctx.fillText(k.label, kx + 14, y + 14, kW - 28);

                ctx.fillStyle = LIGHT.faint;
                ctx.font = `400 10px ${LIGHT.font}`;
                ctx.fillText(k.sublabel || '', kx + 14, y + 30, kW - 28);

                ctx.fillStyle = k.valueColor || LIGHT.text;
                ctx.font = `700 19px ${LIGHT.font}`;
                ctx.fillText(k.value, kx + 14, y + 50, kW - 28);

                ctx.fillStyle = LIGHT.muted;
                ctx.font = `400 11px ${LIGHT.font}`;
                ctx.fillText(k.note || '', kx + 14, y + 78, kW - 28);
            }
            y += KPI_H + GAP;
        }

        // Content blocks
        for (let i = 0; i < renderedBlocks.length; i++) {
            const block = renderedBlocks[i];
            ctx.fillStyle = LIGHT.bg;
            roundRect(ctx, PAD, y, INNER_W, block.cardH, 10);
            ctx.fill();
            ctx.strokeStyle = LIGHT.border;
            ctx.lineWidth = 1;
            ctx.stroke();

            if (block.type === 'chart') {
                const cx = PAD + 16;
                const cy = y + 18;
                ctx.textAlign = 'left';
                ctx.fillStyle = LIGHT.text;
                ctx.font = `700 16px ${LIGHT.font}`;
                ctx.fillText(block.chart.title, cx, cy, INNER_W - 32);

                ctx.fillStyle = LIGHT.muted;
                ctx.font = `400 12px ${LIGHT.font}`;
                ctx.fillText(block.chart.subtitle, cx, cy + 23, INNER_W - 32);

                ctx.drawImage(block.chart.canvas, cx, cy + 48, block.drawW, block.drawH);
            } else {
                const spec = block.spec;
                const layout = block.layout;
                const tx = PAD + 16;
                let ty = y + layout.pad;

                ctx.textAlign = 'left';
                ctx.fillStyle = LIGHT.text;
                ctx.font = `700 16px ${LIGHT.font}`;
                ctx.fillText(spec.title, tx, ty, INNER_W - 32);

                ctx.fillStyle = LIGHT.muted;
                ctx.font = `400 12px ${LIGHT.font}`;
                ctx.fillText(spec.subtitle, tx, ty + 23, INNER_W - 32);
                ty += layout.titleBlockH;

                // Header bar
                ctx.fillStyle = LIGHT.headerBg;
                ctx.fillRect(tx, ty, INNER_W - 32, layout.headerH);
                ctx.strokeStyle = LIGHT.borderStrong;
                ctx.lineWidth = 1;
                ctx.beginPath();
                ctx.moveTo(tx, ty + layout.headerH);
                ctx.lineTo(tx + INNER_W - 32, ty + layout.headerH);
                ctx.stroke();

                let colX = tx;
                ctx.fillStyle = LIGHT.textSecondary;
                ctx.font = `700 11px ${LIGHT.font}`;
                ctx.textBaseline = 'middle';
                for (let c = 0; c < spec.columns.length; c++) {
                    const col = spec.columns[c];
                    const cw = layout.colWidths[c];
                    ctx.textAlign = col.align === 'right' ? 'right' : 'left';
                    const px = col.align === 'right' ? colX + cw - 10 : colX + 10;
                    ctx.fillText(col.label.toUpperCase(), px, ty + layout.headerH / 2, cw - 20);
                    colX += cw;
                }
                ty += layout.headerH;

                if (!spec.rows.length) {
                    ctx.textAlign = 'center';
                    ctx.fillStyle = LIGHT.muted;
                    ctx.font = `400 12px ${LIGHT.font}`;
                    ctx.fillText('Tidak ada data untuk filter ini.', tx + (INNER_W - 32) / 2, ty + 20);
                } else {
                    for (let r = 0; r < spec.rows.length; r++) {
                        const row = spec.rows[r];
                        const rh = layout.rowHeights[r];
                        if (r % 2 === 1) {
                            ctx.fillStyle = LIGHT.surface;
                            ctx.fillRect(tx, ty, INNER_W - 32, rh);
                        }
                        colX = tx;
                        for (let c = 0; c < row.length; c++) {
                            const cell = row[c];
                            const cw = layout.colWidths[c];
                            ctx.textAlign = cell.align === 'right' ? 'right' : 'left';
                            const px = cell.align === 'right' ? colX + cw - 10 : colX + 10;
                            ctx.fillStyle = cell.color || LIGHT.textSecondary;
                            ctx.font = `${cell.bold ? '700' : '400'} 12px ${LIGHT.font}`;
                            if (cell.sub) {
                                ctx.textBaseline = 'top';
                                ctx.fillText(cell.text, px, ty + 8, cw - 20);
                                ctx.fillStyle = LIGHT.faint;
                                ctx.font = `italic 400 10px ${LIGHT.font}`;
                                ctx.fillText(cell.sub, px, ty + 26, cw - 20);
                            } else {
                                ctx.textBaseline = 'middle';
                                ctx.fillText(cell.text, px, ty + rh / 2, cw - 20);
                            }
                            colX += cw;
                        }
                        ctx.strokeStyle = LIGHT.border;
                        ctx.lineWidth = 0.75;
                        ctx.beginPath();
                        ctx.moveTo(tx, ty + rh);
                        ctx.lineTo(tx + INNER_W - 32, ty + rh);
                        ctx.stroke();
                        ty += rh;
                    }
                }
            }

            y += block.cardH + GAP;
        }

        // Footer
        const footY = totalH - FOOTER_H + 8;
        ctx.strokeStyle = LIGHT.border;
        ctx.lineWidth = 1;
        ctx.beginPath();
        ctx.moveTo(PAD, footY - 8);
        ctx.lineTo(W - PAD, footY - 8);
        ctx.stroke();

        ctx.textBaseline = 'top';
        ctx.fillStyle = LIGHT.faint;
        ctx.font = `400 11px ${LIGHT.font}`;
        ctx.textAlign = 'left';
        ctx.fillText('SIJUKIR — Analisa Historis & Capaian Parkir', PAD, footY + 4);
        ctx.textAlign = 'right';
        ctx.fillText(`Dicetak: ${timestamp}`, W - PAD, footY + 4);

        const mime = format === 'jpg' ? 'image/jpeg' : 'image/png';
        const ext = format === 'jpg' ? 'jpg' : 'png';
        const filename = `${job.filenameBase}-${dateStamp()}.${ext}`;

        return new Promise((resolve, reject) => {
            try {
                if (canvas.toBlob) {
                    canvas.toBlob((blob) => {
                        if (!blob) {
                            const url = canvas.toDataURL(mime, format === 'jpg' ? 0.92 : undefined);
                            triggerDownload(url, filename);
                            return resolve(filename);
                        }
                        triggerDownload(blob, filename);
                        resolve(filename);
                    }, mime, format === 'jpg' ? 0.92 : undefined);
                } else {
                    const url = canvas.toDataURL(mime, format === 'jpg' ? 0.92 : undefined);
                    triggerDownload(url, filename);
                    resolve(filename);
                }
            } catch (err) {
                reject(err);
            }
        });
    }

    // ─── PDF Generator (jsPDF + AutoTable, A4 Landscape) ──────────────
    async function exportPdf(job, state) {
        await ensurePdfLibs();
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF({
            orientation: 'landscape',
            unit: 'mm',
            format: 'a4',
            compress: true
        });

        const pageW = doc.internal.pageSize.getWidth();
        const pageH = doc.internal.pageSize.getHeight();
        const M = 12;
        const contentW = pageW - M * 2;
        const bottomLimit = pageH - 14;
        const timestamp = fmtNow();

        function drawPageHeader(isFirst) {
            doc.setFillColor(126, 58, 242);
            doc.rect(0, 0, pageW, isFirst ? 3 : 2, 'F');

            if (isFirst) {
                doc.setFont('helvetica', 'bold');
                doc.setFontSize(8.5);
                doc.setTextColor(126, 58, 242);
                doc.text('SIJUKIR  •  ANALISA HISTORIS & CAPAIAN PARKIR', M, 10);

                doc.setFont('helvetica', 'normal');
                doc.setFontSize(8);
                doc.setTextColor(107, 114, 128);
                doc.text(`Diunduh: ${timestamp}`, pageW - M, 10, { align: 'right' });

                doc.setFont('helvetica', 'bold');
                doc.setFontSize(14);
                doc.setTextColor(17, 24, 39);
                const titleLines = doc.splitTextToSize(job.title, contentW);
                doc.text(titleLines[0], M, 17);

                doc.setFont('helvetica', 'normal');
                doc.setFontSize(8.5);
                doc.setTextColor(107, 114, 128);
                doc.text(job.meta, M, 22.5, { maxWidth: contentW });

                doc.setDrawColor(229, 231, 235);
                doc.setLineWidth(0.3);
                doc.line(M, 25.5, pageW - M, 25.5);
                return 30;
            }

            doc.setFont('helvetica', 'bold');
            doc.setFontSize(8);
            doc.setTextColor(107, 114, 128);
            doc.text(job.title, M, 8, { maxWidth: contentW - 50 });
            doc.setFont('helvetica', 'normal');
            doc.text('SIJUKIR', pageW - M, 8, { align: 'right' });
            doc.setDrawColor(229, 231, 235);
            doc.setLineWidth(0.25);
            doc.line(M, 10, pageW - M, 10);
            return 14;
        }

        let y = drawPageHeader(true);

        // KPI Summary boxes (first page only)
        if (job.kpis && job.kpis.length) {
            const count = job.kpis.length;
            const kGap = 4;
            const kW = (contentW - kGap * (count - 1)) / count;
            const kH = 22;
            for (let i = 0; i < count; i++) {
                const k = job.kpis[i];
                const kx = M + i * (kW + kGap);
                doc.setFillColor(249, 250, 251);
                doc.setDrawColor(229, 231, 235);
                doc.setLineWidth(0.25);
                doc.roundedRect(kx, y, kW, kH, 2, 2, 'FD');

                doc.setFont('helvetica', 'bold');
                doc.setFontSize(7);
                doc.setTextColor(107, 114, 128);
                doc.text(String(k.label), kx + 3, y + 4.5, { maxWidth: kW - 6 });

                doc.setFont('helvetica', 'normal');
                doc.setFontSize(6.2);
                doc.setTextColor(156, 163, 175);
                doc.text(String(k.sublabel || ''), kx + 3, y + 8, { maxWidth: kW - 6 });

                const rgb = hexToRgb(k.valueColor || LIGHT.text);
                doc.setFont('helvetica', 'bold');
                doc.setFontSize(10.5);
                doc.setTextColor(rgb[0], rgb[1], rgb[2]);
                doc.text(String(k.value), kx + 3, y + 14.5, { maxWidth: kW - 6 });

                doc.setFont('helvetica', 'normal');
                doc.setFontSize(6.5);
                doc.setTextColor(107, 114, 128);
                doc.text(String(k.note || ''), kx + 3, y + 19.2, { maxWidth: kW - 6 });
            }
            y += kH + 7;
        }

        function ensureSpace(neededH) {
            if (y + neededH > bottomLimit) {
                doc.addPage();
                y = drawPageHeader(false);
            }
        }

        for (let i = 0; i < job.blocks.length; i++) {
            const b = job.blocks[i];
            if (b.type === 'chart') {
                const chart = renderChartOffscreen(b.key, state);
                const maxImgH = Math.min(108, contentW * (chart.height / chart.width));
                const boxH = maxImgH + 16;
                ensureSpace(boxH);

                doc.setDrawColor(229, 231, 235);
                doc.setLineWidth(0.25);
                doc.setFillColor(255, 255, 255);
                doc.roundedRect(M, y, contentW, boxH, 2, 2, 'FD');

                doc.setFont('helvetica', 'bold');
                doc.setFontSize(10);
                doc.setTextColor(17, 24, 39);
                doc.text(chart.title, M + 4, y + 5.8, { maxWidth: contentW - 8 });

                doc.setFont('helvetica', 'normal');
                doc.setFontSize(7.5);
                doc.setTextColor(107, 114, 128);
                doc.text(chart.subtitle, M + 4, y + 10, { maxWidth: contentW - 8 });

                const imgW = (chart.width / chart.height) * maxImgH;
                const drawW = Math.min(contentW - 6, imgW);
                const drawH = (chart.height / chart.width) * drawW;
                const imgX = M + (contentW - drawW) / 2;
                doc.addImage(chart.dataUrl, 'PNG', imgX, y + 13, drawW, drawH, undefined, 'FAST');

                y += boxH + 6;
            } else {
                const spec = buildTableSpec(b.key, state);
                ensureSpace(28);

                doc.setFont('helvetica', 'bold');
                doc.setFontSize(10);
                doc.setTextColor(17, 24, 39);
                doc.text(spec.title, M, y + 4, { maxWidth: contentW });

                doc.setFont('helvetica', 'normal');
                doc.setFontSize(7.5);
                doc.setTextColor(107, 114, 128);
                doc.text(spec.subtitle, M, y + 8.2, { maxWidth: contentW });

                const columnStyles = {};
                spec.columns.forEach((col, idx) => {
                    columnStyles[idx] = { halign: col.align === 'right' ? 'right' : 'left' };
                });

                const bodyRows = spec.rows.length
                    ? spec.rows.map((row) => row.map((cell) => (cell.sub ? `${cell.text}\n${cell.sub}` : cell.text)))
                    : [[{ content: 'Tidak ada data untuk filter ini.', colSpan: spec.columns.length, styles: { halign: 'center', textColor: [107, 114, 128] } }]];

                const finalY = runAutoTable(doc, {
                    startY: y + 10.5,
                    margin: { left: M, right: M, top: 15, bottom: 14 },
                    head: [spec.columns.map((c) => c.label.toUpperCase())],
                    body: bodyRows,
                    theme: 'striped',
                    styles: {
                        font: 'helvetica',
                        fontSize: spec.columns.length > 7 ? 7.2 : 8,
                        cellPadding: 2.3,
                        textColor: [55, 65, 81],
                        lineColor: [229, 231, 235],
                        lineWidth: 0.15,
                        valign: 'middle'
                    },
                    headStyles: {
                        fillColor: [243, 244, 246],
                        textColor: [55, 65, 81],
                        fontStyle: 'bold',
                        fontSize: spec.columns.length > 7 ? 6.8 : 7.5
                    },
                    alternateRowStyles: {
                        fillColor: [249, 250, 251]
                    },
                    columnStyles: columnStyles,
                    didDrawPage: (data) => {
                        if (data.pageNumber > 1) {
                            drawPageHeader(false);
                        }
                    },
                    didParseCell: (data) => {
                        if (data.section === 'body' && spec.rows[data.row.index]) {
                            const cellMeta = spec.rows[data.row.index][data.column.index];
                            if (cellMeta) {
                                // jsPDF built-in Helvetica cannot render ▲/▼ cleanly; swap to +/- prefix in PDF
                                if (typeof data.cell.text[0] === 'string') {
                                    data.cell.text = data.cell.text.map((line) =>
                                        line.replace(/^▲\s*/, '+').replace(/^▼\s*/, '-')
                                    );
                                }
                                data.cell.styles.textColor = hexToRgb(cellMeta.color || LIGHT.textSecondary);
                                if (cellMeta.bold) data.cell.styles.fontStyle = 'bold';
                            }
                        }
                        if (data.section === 'head' && spec.columns[data.column.index]) {
                            data.cell.styles.halign = spec.columns[data.column.index].align === 'right' ? 'right' : 'left';
                        }
                    }
                });

                y = finalY + 8;
            }
        }

        // Stamp page footers on all pages
        const pageCount = doc.internal.getNumberOfPages();
        for (let p = 1; p <= pageCount; p++) {
            doc.setPage(p);
            doc.setDrawColor(229, 231, 235);
            doc.setLineWidth(0.25);
            doc.line(M, pageH - 10, pageW - M, pageH - 10);

            doc.setFont('helvetica', 'normal');
            doc.setFontSize(7.5);
            doc.setTextColor(156, 163, 175);
            doc.text('SIJUKIR — Analisa Historis & Capaian Parkir', M, pageH - 6);
            doc.text(`Halaman ${p} dari ${pageCount}`, pageW - M, pageH - 6, { align: 'right' });
        }

        const filename = `${job.filenameBase}-${dateStamp()}.pdf`;
        doc.save(filename);
        return filename;
    }

    function hexToRgb(hex) {
        const clean = String(hex || '#374151').replace('#', '');
        const full = clean.length === 3
            ? clean.split('').map((c) => c + c).join('')
            : clean.slice(0, 6);
        const n = parseInt(full, 16);
        if (Number.isNaN(n)) return [55, 65, 81];
        return [(n >> 16) & 255, (n >> 8) & 255, n & 255];
    }

    // ─── Public Download Runner ───────────────────────────────────────
    async function download(scope, format) {
        if (isExporting) {
            showToast('Sedang memproses unduhan sebelumnya...', 'info');
            return;
        }
        const fmt = String(format || '').toLowerCase();
        if (['pdf', 'png', 'jpg'].indexOf(fmt) === -1) {
            showToast('Format unduhan tidak didukung.', 'error');
            return;
        }

        closeMenu();
        isExporting = true;
        showToast(`Menyiapkan file ${fmt.toUpperCase()}...`, 'info');

        // Let browser paint toast/menu close before heavy canvas work
        await new Promise((r) => setTimeout(r, 30));

        try {
            const state = getState();
            const job = buildExportJob(scope, state);
            const filename = fmt === 'pdf'
                ? await exportPdf(job, state)
                : await exportImage(job, state, fmt);
            showToast(`Berhasil diunduh: ${filename}`, 'success');
        } catch (err) {
            console.error('[HistorisExport]', err);
            showToast(err && err.message ? err.message : 'Gagal membuat file unduhan.', 'error');
        } finally {
            isExporting = false;
        }
    }

    // ─── Floating Popover Menu (never clipped by overflow-hidden) ─────
    function closeMenu() {
        if (activeMenuEl) {
            activeMenuEl.remove();
            activeMenuEl = null;
        }
        if (activeTriggerEl) {
            activeTriggerEl.setAttribute('aria-expanded', 'false');
            activeTriggerEl = null;
        }
    }

    function getMenuSections(menuKey, state) {
        if (menuKey === 'top') {
            const isCapaian = state.activeTab !== 'operasional';
            const subtitle = isCapaian
                ? `Capaian Pendapatan • ${state.capaian.jenisLabel}`
                : 'Jukir & Titik Parkir';
            return {
                heading: `Unduh Laporan (${subtitle})`,
                rows: [
                    { label: 'Laporan Lengkap', desc: 'KPI + semua grafik & tabel', scope: 'full' },
                    { label: 'Semua Grafik', desc: isCapaian ? '4 grafik tab aktif' : '3 grafik tab aktif', scope: 'all_charts' },
                    { label: 'Semua Tabel', desc: isCapaian ? 'Rekap YoY & Rincian MoM' : '3 tabel tab aktif', scope: 'all_tables' }
                ]
            };
        }

        const presets = {
            chart_mom: { heading: 'Unduh Grafik MoM', rows: [{ label: 'Grafik MoM', desc: `Filter: ${state.momYear === 'all' ? 'Semua Tahun' : state.momYear}`, scope: 'chart_mom' }] },
            chart_yoy_monthly: { heading: 'Unduh Grafik YoY Bulanan', rows: [{ label: 'Grafik Perbandingan', desc: 'Jan - Des antar tahun', scope: 'chart_yoy_monthly' }] },
            chart_yoy_growth: { heading: 'Unduh Grafik Pertumbuhan YoY', rows: [{ label: 'Grafik YoY (%)', desc: 'Persentase kenaikan/penurunan', scope: 'chart_yoy_growth' }] },
            chart_yearly: { heading: 'Unduh Grafik Tren Tahunan', rows: [{ label: 'Grafik Year to Year', desc: state.capaian.jenis === 'total' ? 'Realisasi, YTD, Target & Potensi' : 'Realisasi & YTD', scope: 'chart_yearly' }] },
            table_rekap_yearly: { heading: 'Unduh Tabel Rekap YoY', rows: [{ label: 'Tabel Rekap Tahunan', desc: state.capaian.jenisLabel, scope: 'table_rekap_yearly' }] },
            table_rincian_mom: { heading: 'Unduh Tabel Rincian MoM', rows: [{ label: 'Tabel Rincian Bulanan', desc: `Filter: ${state.rincianYear === 'all' ? 'Semua Tahun' : state.rincianYear}`, scope: 'table_rincian_mom' }] },
            op_growth: {
                heading: 'Pertumbuhan Jukir & Titik Aktif',
                rows: [
                    { label: 'Grafik & Tabel', desc: 'Gabungan keduanya', scope: 'op_growth_both' },
                    { label: 'Grafik Saja', desc: 'Tren garis pertumbuhan', scope: 'op_growth_chart' },
                    { label: 'Tabel Saja', desc: 'Rekap jumlah per tahun', scope: 'op_growth_table' }
                ]
            },
            op_jukir: {
                heading: 'Registrasi & Non-Aktif Jukir',
                rows: [
                    { label: 'Grafik & Tabel', desc: 'Gabungan keduanya', scope: 'op_jukir_both' },
                    { label: 'Grafik Saja', desc: 'Tren registrasi & non-aktif', scope: 'op_jukir_chart' },
                    { label: 'Tabel Saja', desc: 'Rekap jumlah per tahun', scope: 'op_jukir_table' }
                ]
            },
            op_titik: {
                heading: 'Titik Baru vs Dinonaktifkan',
                rows: [
                    { label: 'Grafik & Tabel', desc: 'Gabungan keduanya', scope: 'op_titik_both' },
                    { label: 'Grafik Saja', desc: 'Tren titik baru & non-aktif', scope: 'op_titik_chart' },
                    { label: 'Tabel Saja', desc: 'Termasuk net growth', scope: 'op_titik_table' }
                ]
            }
        };
        return presets[menuKey] || null;
    }

    function openMenu(triggerEl, menuKey) {
        if (activeTriggerEl === triggerEl) {
            closeMenu();
            return;
        }
        closeMenu();

        let state;
        try {
            state = getState();
        } catch (err) {
            showToast(err.message, 'error');
            return;
        }

        const config = getMenuSections(menuKey, state);
        if (!config) return;

        const menu = document.createElement('div');
        menu.className = 'hist-dl-menu';
        menu.setAttribute('role', 'menu');

        const header = document.createElement('div');
        header.className = 'hist-dl-menu-head';
        header.textContent = config.heading;
        menu.appendChild(header);

        config.rows.forEach((row) => {
            const rowEl = document.createElement('div');
            rowEl.className = 'hist-dl-menu-row';

            const info = document.createElement('div');
            info.className = 'hist-dl-menu-info';
            const title = document.createElement('div');
            title.className = 'hist-dl-menu-label';
            title.textContent = row.label;
            const desc = document.createElement('div');
            desc.className = 'hist-dl-menu-desc';
            desc.textContent = row.desc;
            info.appendChild(title);
            info.appendChild(desc);

            const btns = document.createElement('div');
            btns.className = 'hist-dl-menu-formats';
            ['pdf', 'png', 'jpg'].forEach((fmt) => {
                const b = document.createElement('button');
                b.type = 'button';
                b.className = `hist-dl-pill hist-dl-pill-${fmt}`;
                b.textContent = fmt.toUpperCase();
                b.addEventListener('click', (ev) => {
                    ev.stopPropagation();
                    download(row.scope, fmt);
                });
                btns.appendChild(b);
            });

            rowEl.appendChild(info);
            rowEl.appendChild(btns);
            menu.appendChild(rowEl);
        });

        document.body.appendChild(menu);

        // Position menu near trigger button within viewport bounds
        const rect = triggerEl.getBoundingClientRect();
        const menuW = Math.min(316, window.innerWidth - 16);
        menu.style.width = menuW + 'px';
        const menuH = menu.offsetHeight || 180;

        let left = rect.right - menuW;
        if (left < 8) left = 8;
        if (left + menuW > window.innerWidth - 8) left = window.innerWidth - menuW - 8;

        let top = rect.bottom + 6;
        if (top + menuH > window.innerHeight - 8 && rect.top - menuH - 6 > 8) {
            top = rect.top - menuH - 6;
        }
        menu.style.left = Math.round(left) + 'px';
        menu.style.top = Math.round(top) + 'px';

        activeMenuEl = menu;
        activeTriggerEl = triggerEl;
        triggerEl.setAttribute('aria-expanded', 'true');
    }

    // Delegate click handler for all buttons with data-hist-export-menu
    document.addEventListener('click', (ev) => {
        const trigger = ev.target.closest('[data-hist-export-menu]');
        if (trigger) {
            ev.preventDefault();
            ev.stopPropagation();
            openMenu(trigger, trigger.getAttribute('data-hist-export-menu'));
            return;
        }
        if (activeMenuEl && !activeMenuEl.contains(ev.target)) {
            closeMenu();
        }
    });

    document.addEventListener('keydown', (ev) => {
        if (ev.key === 'Escape' && activeMenuEl) {
            closeMenu();
        }
    });

    window.addEventListener('scroll', (ev) => {
        if (activeMenuEl && !activeMenuEl.contains(ev.target)) {
            closeMenu();
        }
    }, true);

    window.addEventListener('resize', () => {
        if (activeMenuEl) closeMenu();
    });

    window.HistorisExport = {
        setStateGetter(fn) {
            stateGetter = fn;
        },
        download: download,
        closeMenu: closeMenu
    };
})();

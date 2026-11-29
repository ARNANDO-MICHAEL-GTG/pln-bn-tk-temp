/**
 * Dashboard Analytics - PLN BBN
 * Semua data chart berasal dari atribut data-* pada elemen Blade (data database).
 */

'use strict';

import ApexCharts from 'apexcharts';
import '../css/dashboard.css';

document.addEventListener('DOMContentLoaded', function () {
  const root = document.querySelector('.dash');
  if (!root) return;

  // Warna dan ukuran dibaca dari variabel CSS .dash agar hanya didefinisikan di satu tempat
  const styles = getComputedStyle(root);
  const cssVar = name => styles.getPropertyValue(name).trim();
  const cssPx = (name, fallback) => {
    const value = parseFloat(cssVar(name));
    return Number.isFinite(value) ? value : fallback;
  };
  const color = {
    primary: cssVar('--dash-primary'),
    primarySoft: cssVar('--dash-primary-muted'),
    ink: cssVar('--dash-ink'),
    muted: cssVar('--dash-muted'),
    success: cssVar('--dash-success'),
    danger: cssVar('--dash-danger'),
    statusDraft: cssVar('--dash-status-draft'),
    statusReview: cssVar('--dash-status-review'),
    statusApproved: cssVar('--dash-status-approved'),
    statusPublished: cssVar('--dash-status-published')
  };
  const size = {
    donut: cssPx('--dash-donut-height', 210),
    donutSm: cssPx('--dash-donut-height-sm', 190),
    barRow: cssPx('--dash-bar-row', 52)
  };
  const fontFamily = window.config && window.config.fontFamily ? window.config.fontFamily : 'inherit';
  const reducedMotion =
    typeof window.matchMedia === 'function' && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const animations = { enabled: !reducedMotion };

  const toNumber = value => Number(value) || 0;
  const sum = list => list.reduce((total, v) => total + v, 0);
  // Format Indonesia: 66,7
  const formatPercent = (value, total) =>
    (total > 0 ? (value / total) * 100 : 0).toLocaleString('id-ID', {
      minimumFractionDigits: 1,
      maximumFractionDigits: 1
    });

  function parseList(raw) {
    try {
      const list = JSON.parse(raw || '[]');
      return Array.isArray(list) ? list : [];
    } catch (e) {
      return [];
    }
  }

  // Donut chart (dipakai untuk gender dan stok souvenir)
  function renderDonut(el, { labels, values, colors, centerLabel, unit }) {
    const total = sum(values);

    new ApexCharts(el, {
      series: values,
      labels,
      colors,
      chart: { type: 'donut', height: size.donut, fontFamily, toolbar: { show: false }, animations },
      stroke: { width: 3, colors: ['#ffffff'] },
      dataLabels: { enabled: false },
      legend: { show: false },
      tooltip: {
        y: { formatter: val => `${val} ${unit} (${formatPercent(val, total)}%)` }
      },
      plotOptions: {
        pie: {
          donut: {
            size: '72%',
            labels: {
              show: true,
              name: { show: true, fontSize: '12px', fontFamily, color: color.muted, offsetY: 16 },
              value: {
                show: true,
                fontSize: '24px',
                fontFamily,
                fontWeight: 700,
                color: color.ink,
                offsetY: -12,
                formatter: val => Math.round(val)
              },
              total: {
                show: true,
                showAlways: true,
                label: centerLabel,
                fontSize: '12px',
                fontFamily,
                color: color.muted,
                formatter: () => total
              }
            }
          }
        }
      },
      responsive: [{ breakpoint: 576, options: { chart: { height: size.donutSm } } }]
    }).render();
  }

  /**
   * Bar horizontal (status pegawai dan status content plan).
   *
   * Posisi label dibuat deterministik tanpa bergantung pada penempatan label
   * bawaan ApexCharts: setiap bar diberi segmen "pengisi" transparan di
   * sebelah kanannya, dan label angka digambar di tengah segmen itu. Dengan
   * begitu label selalu berada tepat setelah ujung bar dan tidak pernah
   * terpotong, baik untuk nilai besar, kecil, maupun 0.
   */
  function renderHorizontalBar(el, { labels, values, colors, seriesName, unit, showPercent }) {
    const total = sum(values);
    const maxValue = Math.max(...values, 1);
    const pad = Math.max(maxValue * 0.5, 1); // ruang untuk label di kanan bar
    const barColor = index => (colors.length > 1 ? colors[index] || colors[0] : colors[0]);
    const height = Math.max(150, labels.length * size.barRow + 24);

    // Label ringkas (hanya angka) saat chart sempit, misalnya di ponsel
    const isCompactWidth = () => el.clientWidth > 0 && el.clientWidth < 460;
    const labelText = (index, compact) => {
      const value = values[index];
      return showPercent && !compact ? `${value} (${formatPercent(value, total)}%)` : `${value}`;
    };

    const buildOptions = compact => ({
      series: [
        { name: seriesName, data: values },
        { name: 'label', data: values.map(() => pad) }
      ],
      colors: [({ dataPointIndex }) => barColor(dataPointIndex), color.muted],
      fill: { opacity: [1, 0] },
      stroke: { width: 0 },
      chart: {
        type: 'bar',
        stacked: true,
        height,
        fontFamily,
        toolbar: { show: false },
        animations,
        parentHeightOffset: 0
      },
      plotOptions: {
        bar: {
          horizontal: true,
          barHeight: '42%',
          borderRadius: 4,
          borderRadiusApplication: 'end',
          borderRadiusWhenStacked: 'all'
        }
      },
      dataLabels: {
        enabled: true,
        enabledOnSeries: [1],
        formatter: (val, opts) => labelText(opts.dataPointIndex, compact),
        style: { fontSize: '13px', fontWeight: 600, colors: [color.ink] },
        background: { enabled: false },
        dropShadow: { enabled: false }
      },
      legend: { show: false },
      grid: {
        show: false,
        padding: { left: 4, right: 8 }
      },
      xaxis: {
        categories: labels,
        min: 0,
        max: maxValue + pad,
        labels: { show: false },
        axisBorder: { show: false },
        axisTicks: { show: false },
        tooltip: { enabled: false }
      },
      yaxis: {
        labels: {
          style: { colors: color.ink, fontSize: '13px', fontFamily },
          maxWidth: compact ? 100 : 150
        }
      },
      tooltip: {
        shared: false,
        enabledOnSeries: [0],
        y: { formatter: val => `${val} ${unit} (${formatPercent(val, total)}%)` }
      },
      states: { hover: { filter: { type: 'none' } }, active: { filter: { type: 'none' } } }
    });

    let compact = isCompactWidth();
    const chart = new ApexCharts(el, buildOptions(compact));
    chart.render();

    // Ganti format label bila lebar chart melewati batas (rotasi layar, resize jendela)
    if (typeof ResizeObserver === 'function') {
      let timer = null;
      new ResizeObserver(() => {
        clearTimeout(timer);
        timer = setTimeout(() => {
          const next = isCompactWidth();
          if (next !== compact) {
            compact = next;
            chart.updateOptions(buildOptions(compact));
          }
        }, 150);
      }).observe(el);
    }
  }

  // Komposisi jenis kelamin (ID dan atribut data dipertahankan)
  const genderEl = document.querySelector('#employeeGenderChart');
  if (genderEl) {
    renderDonut(genderEl, {
      labels: ['Laki-laki', 'Perempuan'],
      values: [toNumber(genderEl.dataset.lakiLaki), toNumber(genderEl.dataset.perempuan)],
      colors: [color.primary, color.primarySoft],
      centerLabel: 'Total Pegawai',
      unit: 'pegawai'
    });
  }

  // Distribusi status pegawai
  const statusEl = document.querySelector('#employeeStatusChart');
  if (statusEl) {
    const labels = parseList(statusEl.dataset.labels);
    const values = parseList(statusEl.dataset.values).map(toNumber);
    if (labels.length > 0 && labels.length === values.length) {
      renderHorizontalBar(statusEl, {
        labels,
        values,
        colors: [color.primary],
        seriesName: 'Pegawai',
        unit: 'pegawai',
        showPercent: true
      });
    }
  }

  // Persediaan souvenir
  const stockEl = document.querySelector('#souvenirStockChart');
  if (stockEl) {
    renderDonut(stockEl, {
      labels: ['Tersedia', 'Stok habis'],
      values: [toNumber(stockEl.dataset.tersedia), toNumber(stockEl.dataset.habis)],
      colors: [color.success, color.danger],
      centerLabel: 'Jenis Souvenir',
      unit: 'jenis'
    });
  }

  // Content plan per status
  const contentEl = document.querySelector('#contentPlanStatusChart');
  if (contentEl) {
    renderHorizontalBar(contentEl, {
      labels: ['Draft', 'Review', 'Approved', 'Published'],
      values: [
        toNumber(contentEl.dataset.draft),
        toNumber(contentEl.dataset.review),
        toNumber(contentEl.dataset.approved),
        toNumber(contentEl.dataset.published)
      ],
      colors: [color.statusDraft, color.statusReview, color.statusApproved, color.statusPublished],
      seriesName: 'Konten',
      unit: 'konten',
      showPercent: false
    });
  }
});

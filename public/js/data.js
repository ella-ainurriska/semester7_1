// Data bersama untuk dasbor SIG (memuat dari /api/topsis/ranking)
const API_BASE = '/api';
let allData = [];
let isLoaded = false;
const listeners = [];

async function loadData() {
  if (isLoaded) return allData;
  try {
    const res = await fetch(`${API_BASE}/topsis/ranking`);
    const json = await res.json();
    allData = Array.isArray(json.data) ? json.data : [];
  } catch (err) {
    console.error('Gagal memuat data TOPSIS:', err);
    allData = [];
  }
  isLoaded = true;
  listeners.forEach(fn => fn(allData));
  return allData;
}

function onDataReady(fn) {
  if (isLoaded) {
    fn(allData);
  } else {
    listeners.push(fn);
  }
}

function getAll() {
  return allData;
}

window.AppData = { loadData, onDataReady, getAll };

const TOTAL_KECAMATAN_PAMEKASAN = 13;

const KECAMATAN = [
  { nama: 'Batumarmar', wilayah: 'Pantai Utara',   lat: -6.92,  lng: 113.51,  dPlus: 0,      dMin: 0.1968, v: 1,      program: 'Alokasi PKH, BLT-DD, RTLH Darurat' },
  { nama: 'Proppo',     wilayah: 'Pedalaman Barat Daya', lat: -7.135, lng: 113.43,  dPlus: 0.0587, dMin: 0.1387, v: 0.7027, program: 'Penguatan Sanitasi & Air Bersih' },
  { nama: 'Kadur',      wilayah: 'Pedalaman Timur', lat: -7.085, lng: 113.56,  dPlus: 0.1212, dMin: 0.0761, v: 0.3858, program: 'Pelatihan Wirausaha & Akses Modal' },
  { nama: 'Tlanakan',   wilayah: 'Pesisir Selatan', lat: -7.21,  lng: 113.46,  dPlus: 0.1621, dMin: 0.035,  v: 0.1778, program: 'Monitoring Berkala Pesisir' },
  { nama: 'Pademawu',   wilayah: 'Pesisir Tenggara & Sentra Garam', lat: -7.18, lng: 113.515, dPlus: 0.1968, dMin: 0, v: 0, program: 'Wilayah Pembanding Terstabil' }
];

const STATUS_STYLE = {
  Tinggi: { color: '#dc2626', badge: 'bg-red-100 text-red-700',     bar: 'bg-red-600',     card: 'border-red-200 bg-red-50/40' },
  Sedang: { color: '#f59e0b', badge: 'bg-amber-100 text-amber-700', bar: 'bg-amber-500',   card: 'border-amber-200 bg-amber-50/40' },
  Rendah: { color: '#16a34a', badge: 'bg-green-100 text-green-700', bar: 'bg-green-600',   card: 'border-green-200 bg-green-50/40' }
};

const getStatus = v => (v >= 0.66 ? 'Tinggi' : v >= 0.33 ? 'Sedang' : 'Rendah');
const fmt = n => Number(n).toFixed(4);

const DATA = KECAMATAN
  .map(k => ({ ...k, status: getStatus(k.v) }))
  .sort((a, b) => b.v - a.v)
  .map((k, i) => ({ ...k, rank: i + 1 }));
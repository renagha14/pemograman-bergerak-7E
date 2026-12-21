if ('serviceWorker' in navigator) {
  window.addEventListener('load', () => navigator.serviceWorker.register('/sw.js').catch(err => console.warn('PWA service worker:', err)));
}
const networkStatus = document.getElementById('networkStatus');
function updateNetworkStatus() {
  if (!networkStatus) return;
  networkStatus.textContent = navigator.onLine ? '● Terhubung' : '● Offline';
  networkStatus.style.color = navigator.onLine ? '#39815f' : '#b8792e';
}
window.addEventListener('online', updateNetworkStatus);
window.addEventListener('offline', updateNetworkStatus);
updateNetworkStatus();

const form = document.getElementById('transactionForm');
const draftKey = 'kasdesa_transaction_draft_v1';
if (form) {
  const saveButton = document.getElementById('saveOfflineDraft');
  const restoreButton = document.getElementById('restoreOfflineDraft');
  saveButton?.addEventListener('click', () => {
    const data = {};
    new FormData(form).forEach((value, key) => {
      if (key !== '_token' && key !== 'attachment' && key !== 'action') data[key] = value;
    });
    localStorage.setItem(draftKey, JSON.stringify(data));
    alert('Draf disimpan di perangkat ini. Lampiran file perlu dipilih kembali saat mengirim.');
  });
  restoreButton?.addEventListener('click', () => {
    const raw = localStorage.getItem(draftKey);
    if (!raw) return alert('Belum ada draf tersimpan di perangkat ini.');
    const data = JSON.parse(raw);
    Object.entries(data).forEach(([key, value]) => {
      const field = form.elements.namedItem(key);
      if (field && field.type !== 'file') field.value = value;
    });
    alert('Draf berhasil dipulihkan. Periksa kembali data dan pilih ulang lampiran jika diperlukan.');
  });
  form.addEventListener('submit', () => localStorage.removeItem(draftKey));
}

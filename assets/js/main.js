// Small UI helpers
function toast(msg, type='info'){
  const t = document.createElement('div');
  t.textContent = msg;
  t.className = 'fixed bottom-6 right-6 bg-slate-800 text-white p-3 rounded shadow';
  document.body.appendChild(t);
  setTimeout(()=>t.remove(), 4000);
}
window.firealert = { toast };

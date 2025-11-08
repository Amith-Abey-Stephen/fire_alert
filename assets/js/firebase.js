// Minimal Firebase RTDB poller using REST API; replace FIREBASE_URL and optionally move to server-side
async function fetchNode(nodeId){
  const base = window.FIREBASE_URL || '';
  if(!base) return null;
  try{
    const res = await fetch(`${base}/nodes/${nodeId}/sensors.json`);
    return await res.json();
  } catch(e){ console.error(e); return null; }
}

export { fetchNode };

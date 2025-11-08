// Small UI helpers
function toast(msg, type='info'){
  const t = document.createElement('div');
  t.className = 'theme-toast';
  // content
  const inner = document.createElement('div');
  inner.textContent = msg;
  inner.style.marginBottom = '6px';
  t.appendChild(inner);

  // progress bar
  const progress = document.createElement('div');
  progress.style.height = '4px';
  progress.style.background = 'linear-gradient(90deg, #fbbf24, #f59e0b)';
  progress.style.width = '100%';
  progress.style.borderRadius = '4px';
  t.appendChild(progress);

  // type styling
  if (type === 'success') t.style.border = '1px solid rgba(16,185,129,0.15)';
  if (type === 'error') t.style.border = '1px solid rgba(239,68,68,0.15)';

  document.body.appendChild(t);

  // animate progress
  const duration = 4000;
  const start = Date.now();
  const raf = () => {
    const elapsed = Date.now() - start;
    const pct = Math.max(0, 1 - elapsed / duration);
    progress.style.width = (pct * 100) + '%';
    if (pct > 0) requestAnimationFrame(raf);
    else t.remove();
  };
  requestAnimationFrame(raf);
}
window.firealert = { toast };

// Particles: subtle sine motion for elements with class .particle inside a container
function initParticles(containerSelector){
  const container = document.querySelector(containerSelector);
  if (!container) return;
  const parts = Array.from(container.querySelectorAll('.particle'));
  const particles = parts.map(p => ({ el: p, amp: 6 + Math.random()*14, speed: 0.001 + Math.random()*0.003, phase: Math.random()*Math.PI*2, ox: parseFloat(p.style.left)||0, oy: parseFloat(p.style.top)||0 }));
  let start = null;
  function step(ts){
    if (!start) start = ts;
    const t = ts - start;
    particles.forEach(pt => {
      const y = Math.sin(t * pt.speed + pt.phase) * pt.amp;
      const x = Math.cos(t * (pt.speed*0.6) + pt.phase) * (pt.amp*0.3);
      pt.el.style.transform = `translate(${x}px, ${y}px)`;
    });
    requestAnimationFrame(step);
  }
  requestAnimationFrame(step);
}

// IntersectionObserver for entrance animations
function initScrollAnimations(){
  if (!('IntersectionObserver' in window)) return;
  const obs = new IntersectionObserver((entries)=>{
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('animate-slide-up'); obs.unobserve(e.target); } });
  }, { threshold: 0.12 });
  document.querySelectorAll('.animate-on-scroll').forEach(el => obs.observe(el));
}

// initialize on DOM ready
document.addEventListener('DOMContentLoaded', function(){
  initParticles('.particles');
  initScrollAnimations();
  initModalA11y();
});

// expose helpers
// Modal a11y / focus trap
function getFocusableElements(container){
  const sel = 'a[href], area[href], input:not([disabled]):not([type=hidden]), select:not([disabled]), textarea:not([disabled]), button:not([disabled]), iframe, [tabindex]:not([tabindex="-1"])';
  return Array.from(container.querySelectorAll(sel)).filter(el => el.offsetWidth > 0 || el.offsetHeight > 0 || el === document.activeElement);
}

function activateFocusTrap(modal){
  if (!modal) return;
  if (modal._trapActive) return;
  const previouslyFocused = document.activeElement;
  const focusable = getFocusableElements(modal);
  const first = focusable[0] || modal;
  const last = focusable[focusable.length - 1] || modal;

  function onKey(e){
    if (e.key === 'Tab'){
      if (focusable.length === 0){ e.preventDefault(); return; }
      if (e.shiftKey){ // backward
        if (document.activeElement === first || document.activeElement === modal){
          e.preventDefault(); last.focus();
        }
      } else { // forward
        if (document.activeElement === last){ e.preventDefault(); first.focus(); }
      }
    } else if (e.key === 'Escape'){
      // close modal if a dismiss button exists with data-close or .close
      const closeBtn = modal.querySelector('[data-close], .close, button[aria-label="close"]');
      if (closeBtn) closeBtn.click();
      else modal.classList.add('hidden');
    }
  }

  // remember and attach
  modal._trapData = { previouslyFocused, onKey };
  document.addEventListener('keydown', onKey);
  // focus first
  try { first.focus(); } catch(e){}
  modal._trapActive = true;
}

function deactivateFocusTrap(modal){
  if (!modal || !modal._trapActive) return;
  const data = modal._trapData || {};
  if (data.onKey) document.removeEventListener('keydown', data.onKey);
  try { if (data.previouslyFocused && data.previouslyFocused.focus) data.previouslyFocused.focus(); } catch(e){}
  modal._trapActive = false;
  modal._trapData = null;
}

function initModalA11y(){
  const dialogs = Array.from(document.querySelectorAll('[role="dialog"]'));
  dialogs.forEach(modal => {
    // ensure modal has aria-hidden when hidden
    const setHidden = (hidden) => modal.setAttribute('aria-hidden', hidden ? 'true' : 'false');
    setHidden(modal.classList.contains('hidden'));

    // watch for class changes (hidden toggling)
    const mo = new MutationObserver(muts => {
      muts.forEach(m => {
        if (m.attributeName === 'class'){
          const hidden = modal.classList.contains('hidden');
          setHidden(hidden);
          if (!hidden) activateFocusTrap(modal); else deactivateFocusTrap(modal);
        }
      });
    });
    mo.observe(modal, { attributes: true, attributeFilter: ['class'] });

    // also trap clicks on backdrop to close if clicked outside modal content
    modal.addEventListener('click', function(e){
      if (!e.target.closest('.glass-effect') && !e.target.closest('[role="dialog"] *')){
        // clicked backdrop
        const closeBtn = modal.querySelector('[data-close], .close, button[aria-label="close"]');
        if (closeBtn) closeBtn.click();
        else modal.classList.add('hidden');
      }
    });
  });
  // observe future dialogs
  const bodyMo = new MutationObserver(muts => {
    muts.forEach(m => {
      m.addedNodes && m.addedNodes.forEach(n => {
        if (n.nodeType === 1 && n.matches('[role="dialog"]')){
          initModalA11y();
        }
      });
    });
  });
  bodyMo.observe(document.body, { childList: true, subtree: true });
}

// expose helpers
window.firealert = Object.assign(window.firealert||{}, { initParticles, initScrollAnimations, initModalA11y });

// script.js
document.addEventListener('DOMContentLoaded', () => {
  // tab switchers
  window.switchAuthTab = (e) => {
    const target = e.currentTarget.dataset.tab;
    document.querySelectorAll('.tab-btn').forEach(b=>b.classList.remove('active'));
    e.currentTarget.classList.add('active');
    document.querySelectorAll('.tab-panel').forEach(p=>p.classList.remove('active'));
    document.getElementById(target).classList.add('active');
  };
  window.switchToLogin = () => document.querySelector('.tab-btn[data-tab="loginTab"]').click();

  // quick track on pages that have forms
  window.quickTrack = (ev) => {
    ev.preventDefault();
    let input = ev.target.querySelector('input') || document.getElementById('quickTrackInput') || document.getElementById('homeQuickInput');
    if(!input) return false;
    const tn = input.value.trim();
    if(!tn){ alert('Enter tracking number'); return false; }
    window.location.href = 'quick_track.php?trackNum=' + encodeURIComponent(tn);
    return false;
  };

  // attach handler for quick forms
  document.querySelectorAll('form.quick-track, form.home-quick').forEach(f => {
    f.addEventListener('submit', quickTrack);
  });
});

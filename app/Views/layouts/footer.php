</div>
</section>
</div>
<footer class="main-footer"><strong>&copy; <?= date('Y') ?> Seakumb Digital.</strong>
    <span class="ml-2">Developer: Malick Umair Rehan</span>
    <span class="ml-2"><a href="https://graphtick.com/" target="_blank" rel="noopener">Seakumb Digital</a></span>
    <div class="float-right d-none d-sm-inline">GraphTick Attendance Management System</div>
</footer>
</div>
<script src="assets/vendor/jquery.min.js"></script>
<script src="assets/vendor/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/adminlte.min.js"></script>
<script src="assets/vendor/sweetalert2.all.min.js"></script>
<div id="seakumbConnectivity" style="position:fixed;right:12px;bottom:12px;z-index:1080;display:none;padding:6px 10px;border-radius:999px;background:#fff3cd;color:#856404;font-size:.78rem;box-shadow:0 2px 8px rgba(0,0,0,.12)" aria-live="polite"></div>
<script>
document.querySelectorAll('form[data-confirm]').forEach(f => f.addEventListener('submit', e => {e.preventDefault(); Swal.fire({title: 'Are you sure?', text: f.dataset.confirm || 'This action cannot be undone.', icon: 'warning', showCancelButton: true, confirmButtonText: 'Continue'}).then(r => {if (r.isConfirmed) f.submit()})}));
(function(){const badge=document.getElementById('seakumbConnectivity');function update(){if(!badge)return;badge.textContent=navigator.onLine?'Online':'Offline: server data unavailable';badge.style.display=navigator.onLine?'none':'block'}window.addEventListener('online',update);window.addEventListener('offline',update);update();if('serviceWorker' in navigator)navigator.serviceWorker.register('./sw.js',{scope:'./'}).catch(()=>{});})();
</script>
<?php if (!empty($pageScript))
    echo $pageScript; ?></body>

</html>


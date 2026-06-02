<?php ?>
    </div>
    <footer class="main-footer" style="background:var(--sys-bg2)!important;border-top:1px solid var(--sys-border)!important;color:var(--sys-text3)!important;">
        <div class="float-right d-none d-sm-inline" style="display:flex;align-items:center;gap:6px;">
            <img src="/TalentTrack/logo.png" alt="TS" style="width:55px;height:55px;border-radius:8px;object-fit:contain;">
            <strong>TECNO SUR S.A.</strong> v1.0
        </div>
        <strong>Copyright &copy; <?= date('Y') ?>.</strong> Todos los derechos reservados.
    </footer>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.1/dist/chart.min.js"></script>
<script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/js/adminlte.min.js"></script>
<?php if (!empty($extra_js)): ?>
<?= $extra_js ?>
<?php endif; ?>
<script>
function showBlockedModal(prereq,modulo){
    var e=document.querySelector('.tt-overlay');if(e)e.remove();
    var o=document.createElement('div');
    o.style.cssText='position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:99999;display:flex;align-items:center;justify-content:center;';
    o.innerHTML='<div style="background:#111827;border-radius:24px;padding:48px 40px 36px;max-width:420px;width:90%;text-align:center;border:1px solid rgba(255,255,255,.07);box-shadow:0 25px 60px rgba(0,0,0,.4);position:relative;">'+
        '<div style="width:72px;height:72px;margin:0 auto 20px;border-radius:20px;background:rgba(239,68,68,.1);display:flex;align-items:center;justify-content:center;"><svg viewBox="0 0 24 24" width="34" height="34" fill="none" stroke="#ef4444" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/><circle cx="12" cy="16" r="1" fill="#ef4444"/></svg></div>'+
        '<div style="font-size:1.15rem;font-weight:800;margin:0 0 8px;"><span style="background:linear-gradient(135deg,#f87171,#fb923c);-webkit-background-clip:text;-webkit-text-fill-color:transparent;">Acceso Bloqueado</span></div>'+
        '<p style="font-size:.82rem;color:#94a3b8;margin:0 0 24px;line-height:1.5;">Completa el m\u00f3dulo anterior para desbloquear este contenido.</p>'+
        '<div style="display:flex;flex-direction:column;align-items:center;gap:4px;margin-bottom:28px;">'+
            '<div style="display:flex;align-items:center;gap:12px;padding:10px 16px;border-radius:12px;width:100%;border:1px solid rgba(255,255,255,.07);background:#1a2235;">'+
                '<div style="width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:.7rem;background:rgba(16,185,129,.12);color:#34d399;border:2px solid rgba(16,185,129,.25);"><i class="fas fa-check-circle"></i></div>'+
                '<div style="font-size:.78rem;font-weight:600;color:#f1f5f9;text-align:left;line-height:1.3;">'+prereq+'<span style="display:block;font-weight:400;font-size:.62rem;color:#64748b;margin-top:2px;">Completar primero</span></div></div>'+
            '<div style="color:#475569;font-size:.6rem;padding:2px 0;display:flex;align-items:center;justify-content:center;height:28px;"><i class="fas fa-chevron-down" style="background:#111827;padding:0 4px;position:relative;z-index:1;"></i></div>'+
            '<div style="display:flex;align-items:center;gap:12px;padding:10px 16px;border-radius:12px;width:100%;border:1px solid rgba(255,255,255,.07);background:#1a2235;">'+
                '<div style="width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:.7rem;background:rgba(239,68,68,.1);color:#f87171;border:2px solid rgba(239,68,68,.18);"><i class="fas fa-lock"></i></div>'+
                '<div style="font-size:.78rem;font-weight:600;color:#f1f5f9;text-align:left;line-height:1.3;">'+modulo+'<span style="display:block;font-weight:400;font-size:.62rem;color:#64748b;margin-top:2px;">Bloqueado</span></div></div></div>'+
        '<button style="display:inline-flex;align-items:center;gap:8px;padding:12px 32px;border-radius:12px;border:none;background:linear-gradient(135deg,#0ea5e9,#2563eb);color:#fff;font-weight:700;font-size:.82rem;cursor:pointer;box-shadow:0 4px 16px rgba(14,165,233,.3);">Entendido <i class="fas fa-arrow-right"></i></button></div>';
    document.body.appendChild(o);
    o.addEventListener('click',function(e){if(e.target===o)o.remove();});
    o.querySelector('button').onclick=function(){o.remove();};
}
(function(){
    var saved = localStorage.getItem('tec_sur_theme') || 'dark';
    document.documentElement.setAttribute('data-theme', saved);
})();
function fixScrollJump() {
    document.body.style.setProperty('padding-right', '0px', 'important');
}
$(document).on('show.bs.modal shown.bs.modal hide.bs.modal hidden.bs.modal', fixScrollJump);
(function () {
    var observer = new MutationObserver(function (mutations) {
        mutations.forEach(function (m) {
            if (m.type === 'attributes' && m.attributeName === 'style') {
                var pr = document.body.style.paddingRight;
                if (pr && pr !== '0px') {
                    document.body.style.setProperty('padding-right', '0px', 'important');
                }
            }
            if (m.type === 'attributes' && m.attributeName === 'class') {
                fixScrollJump();
            }
        });
    });
    observer.observe(document.body, { attributes: true, attributeFilter: ['style', 'class'] });
})();

// ── Fix stacking context de AdminLTE layout-fixed ──────────────────────────
// AdminLTE aplica overflow:hidden al .wrapper vía JS; lo revertimos
$(document).ready(function() {
    // Forzar overflow visible en wrapper y content-wrapper
    function fixAdminLTEOverflow() {
        var wrapper = document.querySelector('.wrapper');
        var cw = document.querySelector('.content-wrapper');
        if (wrapper) {
            wrapper.style.setProperty('overflow', 'visible', 'important');
        }
        if (cw) {
            cw.style.setProperty('overflow', 'visible', 'important');
        }
    }
    fixAdminLTEOverflow();

    // Mover todos los modales al body para evitar stacking contexts
    $('[id$="Modal"], .modal').each(function() {
        if (this.parentNode !== document.body) {
            document.body.appendChild(this);
        }
    });

    // Al abrir cualquier modal, asegurar z-index correcto
    $(document).on('show.bs.modal', '.modal', function() {
        fixAdminLTEOverflow();
        // Asegurar que el backdrop tenga z-index correcto
        setTimeout(function() {
            $('.modal-backdrop').css('z-index', '2000');
        }, 10);
    });
});
</script>
</body>
</html>

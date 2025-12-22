
<!-- Floating Customer Support Icon with Hide (X) Button -->
<div id="customer-support-float" class="customer-support-float" aria-label="Customer Support">
    <i class="fas fa-headset"></i>
    <button id="hide-support-float" aria-label="Hide" style="position:absolute;top:-8px;right:-8px;background:#fff;color:#0B1B3D;border-radius:50%;width:22px;height:22px;border:none;box-shadow:0 1px 4px rgba(0,0,0,0.12);font-size:1rem;display:flex;align-items:center;justify-content:center;z-index:51;">
        <span style="font-weight:bold;">&times;</span>
    </button>
</div>

<script>
// Hide support icon if previously closed
if (sessionStorage.getItem('hideSupportFloat')) {
    document.addEventListener('DOMContentLoaded', function() {
        var el = document.getElementById('customer-support-float');
        if (el) el.style.display = 'none';
    });
}
document.addEventListener('DOMContentLoaded', function() {
    var btn = document.getElementById('hide-support-float');
    if (btn) {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            var el = document.getElementById('customer-support-float');
            if (el) el.style.display = 'none';
            sessionStorage.setItem('hideSupportFloat', '1');
        });
    }
});
</script>
<style>
.customer-support-float {
    position: fixed;
    right: 1.25rem;
    z-index: 1050;
    background: #FFCD00;
    color: #0B1B3D;
    border-radius: 50%;
    width: 56px;
    height: 56px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 16px rgba(0,0,0,0.18);
    font-size: 2rem;
    transition: background 0.2s, color 0.2s, transform 0.2s;
    border: 2px solid #fff;
    cursor: pointer;
}
.customer-support-float:hover {
    background: #0B1B3D;
    color: #FFCD00;
    transform: scale(1.08);
}
@media (max-width: 640px) {
    .customer-support-float {
        bottom: 84px; /* Place above menu bar, adjust if menu bar height changes */
        right: 1.25rem;
    }
}
@media (min-width: 641px) {
    .customer-support-float {
        bottom: 2rem;
    }
}
</style>

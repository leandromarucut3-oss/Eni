<!-- Customer Support Modal -->
<div id="customer-support-modal" class="fixed inset-0 z-[1100] flex items-end sm:items-center justify-center bg-black/40 hidden">
    <div class="bg-white rounded-t-2xl sm:rounded-2xl shadow-xl w-full max-w-sm mx-auto p-6 relative animate-fade-in-up">
        <button id="close-support-modal" class="absolute top-3 right-3 text-eni-dark text-2xl font-bold hover:text-eni-yellow" aria-label="Close">&times;</button>
        <h2 class="text-xl font-bold text-eni-dark mb-4 flex items-center"><i class="fas fa-headset mr-2 text-eni-yellow"></i>Customer Support</h2>
        <ul class="space-y-4">
            <li><a href="/support/request" class="block text-eni-dark hover:text-eni-yellow font-medium"><i class="fas fa-paper-plane mr-2"></i>Submit a Request</a></li>
            <li><a href="/support/live-chat" class="block text-eni-dark hover:text-eni-yellow font-medium"><i class="fas fa-comments mr-2"></i>Live Chat</a></li>
            <li><a href="tel:+1234567890" class="block text-eni-dark hover:text-eni-yellow font-medium"><i class="fas fa-phone-alt mr-2"></i>Call Customer Care</a></li>
            <li><a href="/support/safety-quality" class="block text-eni-dark hover:text-eni-yellow font-medium"><i class="fas fa-shield-alt mr-2"></i>Safety & Quality Reporting</a></li>
            <li><a href="/support/privacy" class="block text-eni-dark hover:text-eni-yellow font-medium"><i class="fas fa-user-shield mr-2"></i>Data Privacy Notice</a></li>
        </ul>
    </div>
</div>

<style>
@keyframes fade-in-up {
    from { opacity: 0; transform: translateY(40px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in-up { animation: fade-in-up 0.25s cubic-bezier(.4,0,.2,1); }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var float = document.getElementById('customer-support-float');
    var modal = document.getElementById('customer-support-modal');
    var closeBtn = document.getElementById('close-support-modal');
    if (float && modal) {
        float.addEventListener('click', function(e) {
            // Only open modal if not clicking the X button
            if (e.target.closest('#hide-support-float')) return;
            modal.classList.remove('hidden');
        });
    }
    if (closeBtn && modal) {
        closeBtn.addEventListener('click', function() {
            modal.classList.add('hidden');
        });
    }
    // Optional: close modal on background click
    modal && modal.addEventListener('click', function(e) {
        if (e.target === modal) modal.classList.add('hidden');
    });
});
</script>

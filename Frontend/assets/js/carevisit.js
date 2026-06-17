/**
 * CareVisit Monitor — Global Frontend JavaScript
 */

// ── Modal Toggle ─────────────────────────────────────────────
function toggleModal(id) {
    const modal = document.getElementById(id);
    if (!modal) return;
    const hidden = modal.classList.contains('hidden');
    modal.classList.toggle('hidden');
    document.body.classList.toggle('overflow-hidden', hidden);
}

// ── Close modals on Escape key ────────────────────────────────
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.fixed.inset-0.z-50:not(.hidden)').forEach(function (modal) {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        });
    }
});

// ── Auto-dismiss flash messages ──────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.flash-message').forEach(function (el) {
        setTimeout(function () {
            el.style.transition = 'opacity 0.5s';
            el.style.opacity = '0';
            setTimeout(function () { el.remove(); }, 500);
        }, 4000);
    });
});

// ── Print helper ──────────────────────────────────────────────
function printPage() { window.print(); }

// ── Confirm delete helper ─────────────────────────────────────
function confirmDelete(message) {
    return confirm(message || 'Yakin ingin menghapus data ini?');
}

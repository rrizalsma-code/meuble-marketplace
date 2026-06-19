<!-- Loading Overlay -->
<div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center">
    <div class="loader"></div>
</div>

<style>
.loader {
    width: 15px;
    aspect-ratio: 1;
    background: #BC9867;
    box-shadow: 0 0 60px 15px #BC9867;
    transform: translate(-80px);
    clip-path: inset(0);
    animation:
        l4-1 0.5s ease-in-out infinite alternate,
        l4-2 1s ease-in-out infinite;
}

@keyframes l4-1 {
    100% { transform: translateX(80px); }
}

@keyframes l4-2 {
    33% { clip-path: inset(0 0 0 -100px); }
    50% { clip-path: inset(0 0 0 0); }
    83% { clip-path: inset(0 -100px 0 0); }
}

#loadingOverlay {
    display: none;
}

#loadingOverlay.show {
    display: flex;
}

.hidden {
    display: none !important;
}
</style>

<script>
// Global loader functions
function showLoader() {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) {
        overlay.classList.add('show');
        overlay.classList.remove('hidden');
    }
}

function hideLoader() {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) {
        overlay.classList.remove('show');
        overlay.classList.add('hidden');
    }
}
</script>


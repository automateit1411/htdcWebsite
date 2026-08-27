<div id="page-loader" class="fixed inset-0 z-[9999] flex flex-col items-center justify-center bg-[#0d3a37] transition-opacity duration-500">
    <div class="relative w-32 h-32 mb-4">
        <!-- Color logo (revealed by scan) -->
        <img src="{{ asset('images/logo.svg') }}" alt="Loading" class="w-32 h-32 absolute inset-0">
        <!-- Gray logo (on top, clipped by scan) -->
        <img src="{{ asset('images/logo.svg') }}" alt="Loading" class="w-32 h-32 absolute inset-0 grayscale opacity-70 scan-reveal">
        <!-- Scan line -->
        <div class="scan-line absolute w-full h-[2px] bg-gradient-to-r from-transparent via-white to-transparent shadow-[0_0_12px_rgba(255,255,255,0.9)] z-10"></div>
    </div>
    <div class="flex gap-1.5">
        <span class="block w-2.5 h-2.5 rounded-full bg-white/60 dot1"></span>
        <span class="block w-2.5 h-2.5 rounded-full bg-white/60 dot2"></span>
        <span class="block w-2.5 h-2.5 rounded-full bg-white/60 dot3"></span>
    </div>
    <style>
        .scan-line {
            animation: scanDown 2s ease-in-out infinite;
        }
        .scan-reveal {
            clip-path: inset(0 0 0 0);
            animation: revealColor 2s ease-in-out infinite;
        }
        @keyframes scanDown {
            0% { top: 0; opacity: 0; }
            5% { opacity: 1; }
            95% { opacity: 1; }
            100% { top: 100%; opacity: 0; }
        }
        @keyframes revealColor {
            0% { clip-path: inset(0 0 100% 0); }
            100% { clip-path: inset(0 0 0% 0); }
        }
        .dot1 { animation: dotBounce 1.2s ease-in-out infinite 0s; }
        .dot2 { animation: dotBounce 1.2s ease-in-out infinite 0.2s; }
        .dot3 { animation: dotBounce 1.2s ease-in-out infinite 0.4s; }
        @keyframes dotBounce {
            0%, 80%, 100% { transform: scale(0.6); opacity: 0.4; }
            40% { transform: scale(1); opacity: 1; }
        }
    </style>
</div>
<script>
    window.addEventListener('load', function() {
        var loader = document.getElementById('page-loader');
        if (loader) {
            setTimeout(function() {
                loader.style.opacity = '0';
                setTimeout(function() { loader.remove(); }, 500);
            }, 600);
        }
    });
</script>

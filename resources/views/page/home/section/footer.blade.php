{{-- resources/views/pages/home/sections/footer.blade.php --}}
<footer class="relative z-10" style="border-top:1px solid var(--border);">
    <div class="max-w-6xl mx-auto px-6 py-8 flex flex-col sm:flex-row justify-between items-center gap-4">

        <span style="font-family:'Share Tech Mono',monospace;font-size:0.7rem;color:rgba(255,255,255,0.18);letter-spacing:0.15em;">
            © {{ date('Y') }} —VINCENT.DEV
        </span>

        <div class="flex gap-6">
            <a href="#hero" style="font-family:'Share Tech Mono',monospace;font-size:0.7rem;color:rgba(255,255,255,0.18);letter-spacing:0.12em;text-decoration:none;transition:color 0.2s;"
               onmouseover="this.style.color='var(--cyan)'" onmouseout="this.style.color='rgba(255,255,255,0.18)'">
                BACK TO TOP ↑
            </a>
        </div>

        <span style="font-family:'Share Tech Mono',monospace;font-size:0.7rem;color:rgba(255,255,255,0.12);letter-spacing:0.1em;">
            BUILT WITH LARAVEL · TAILWIND · ALPINE.JS
        </span>

    </div>
</footer>
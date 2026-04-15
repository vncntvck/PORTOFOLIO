{{-- resources/views/pages/home/sections/hero.blade.php --}}
<section id="hero" class="relative min-h-screen flex items-center pt-14 overflow-hidden">

    {{-- Ambient orbs --}}
    <div class="orb" style="width:520px;height:520px;background:rgba(0,255,231,0.06);top:-120px;right:-160px;"></div>
    <div class="orb" style="width:320px;height:320px;background:rgba(255,0,92,0.05);bottom:80px;left:-80px;"></div>

    <div class="max-w-6xl mx-auto px-6 w-full relative z-10">
        <div class="max-w-3xl">

            <p class="reveal" style="font-family:'Share Tech Mono',monospace;font-size:0.78rem;letter-spacing:0.3em;color:var(--cyan);text-transform:uppercase;margin-bottom:1rem;">
                Hello, World — I'm
            </p>

            <h1
                class="reveal"
                style="font-size:clamp(3rem,10vw,7rem);font-weight:800;line-height:0.95;letter-spacing:-0.02em;background:linear-gradient(135deg,#fff 40%,rgba(0,255,231,0.55));-webkit-background-clip:text;-webkit-text-fill-color:transparent;margin-bottom:1rem;transition-delay:0.1s;"
            >
                Vincent
            </h1>

            <p
                class="reveal"
                style="font-family:'Share Tech Mono',monospace;font-size:clamp(0.82rem,2.2vw,1rem);color:rgba(255,255,255,0.4);letter-spacing:0.15em;margin-bottom:2rem;transition-delay:0.2s;"
            >
                Front End Web Developer &amp; Back End Developer 
            </p>

            <p
                class="reveal"
                style="max-width:460px;color:rgba(255,255,255,0.42);line-height:1.75;font-size:0.93rem;transition-delay:0.3s;"
            >
                Hi everyone, I am a front-end developer who is interested in UI/UX design and enjoys turning ideas into vibrant and interactive website displays.
            </p>

            <div class="flex gap-4 mt-10 flex-wrap reveal" style="transition-delay:0.4s;">
                <a href="#projects" class="cta-btn"><span>View My Work →</span></a>
                <a href="#contact"  class="cta-btn" style="border-color:rgba(255,255,255,0.15);color:rgba(255,255,255,0.45);">
                    <span>Get In Touch</span>
                </a>
            </div>
        </div>

        {{-- Decorative code snippet (desktop only) --}}
        <div
            class="absolute right-0 top-1/2 -translate-y-1/2 hidden xl:block select-none"
            style="font-family:'Share Tech Mono',monospace;font-size:0.78rem;color:rgba(0,255,231,0.18);line-height:2.1;"
        >
            <p><span style="color:rgba(255,0,92,0.4)">const</span> dev = {</p>
            <p>&nbsp;&nbsp;name:&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:rgba(0,255,231,0.45)">"Vincentius Vicko"</span>,</p>
            <p>&nbsp;&nbsp;stack:&nbsp;&nbsp;&nbsp;<span style="color:rgba(0,255,231,0.45)">["Laravel","Vue","Node"]</span>,</p>
            <p>&nbsp;&nbsp;passion: <span style="color:rgba(0,255,231,0.45)">"clean code"</span>,</p>
            <p>&nbsp;&nbsp;available: <span style="color:rgba(255,0,92,0.5)">true</span>,</p>
            <p>};</p>
        </div>
    </div>

    {{-- Scroll hint --}}
    <div
        class="absolute bottom-10 left-1/2 -translate-x-1/2"
        style="font-family:'Share Tech Mono',monospace;font-size:0.65rem;color:rgba(255,255,255,0.2);letter-spacing:0.25em;text-align:center;"
    >
        SCROLL DOWN<br>
        <span style="display:block;margin-top:6px;width:1px;height:28px;background:linear-gradient(var(--cyan),transparent);margin-inline:auto;"></span>
    </div>

</section>
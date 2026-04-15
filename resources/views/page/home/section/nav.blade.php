{{-- resources/views/pages/home/sections/nav.blade.php --}}
<nav>
    <div class="max-w-6xl mx-auto px-6 h-14 flex items-center justify-between">

        <a href="#hero" style="font-family:'Share Tech Mono',monospace; font-size:0.82rem; color:var(--cyan); letter-spacing:0.2em; text-decoration:none;">
            &lt;DEV /&gt;
        </a>

        {{-- Mobile menu toggle (Alpine) --}}
        <div x-data="{ open: false }" class="relative">

            {{-- Desktop links --}}
            <div class="hidden md:flex gap-8">
                <a href="#about"    class="nav-link">About</a>
                <a href="#skills"   class="nav-link">Skills</a>
                <a href="#projects" class="nav-link">Projects</a>
                <a href="#contact"  class="nav-link">Contact</a>
            </div>

            {{-- Mobile hamburger --}}
            <button
                class="md:hidden flex flex-col gap-1.5 p-2"
                @click="open = !open"
                style="background:none;border:none;cursor:pointer;"
            >
                <span style="display:block;width:20px;height:1px;background:var(--cyan);"></span>
                <span style="display:block;width:20px;height:1px;background:var(--cyan);"></span>
                <span style="display:block;width:20px;height:1px;background:var(--cyan);"></span>
            </button>

            {{-- Mobile dropdown --}}
            <div
                x-show="open"
                x-transition
                @click.outside="open = false"
                style="position:absolute;right:0;top:calc(100% + 8px);background:var(--surface);border:1px solid var(--border);min-width:180px;z-index:200;"
            >
                <a href="#about"    class="nav-link" style="display:block;padding:0.85rem 1.2rem;">About</a>
                <a href="#skills"   class="nav-link" style="display:block;padding:0.85rem 1.2rem;">Skills</a>
                <a href="#projects" class="nav-link" style="display:block;padding:0.85rem 1.2rem;">Projects</a>
                <a href="#contact"  class="nav-link" style="display:block;padding:0.85rem 1.2rem;">Contact</a>
            </div>
        </div>

    </div>
</nav>
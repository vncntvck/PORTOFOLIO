{{-- resources/views/pages/home/sections/about.blade.php --}}
<section id="about" class="relative py-28 z-10">
    <div class="max-w-6xl mx-auto px-6">
        <div class="grid md:grid-cols-2 gap-16 items-center">

            {{-- Text --}}
            <div class="reveal">
                <h2 class="section-title mb-6">Who I Am</h2>

                <p style="color:rgba(255,255,255,0.48);line-height:1.8;font-size:0.93rem;" class="mb-4">
                    I'm a front-end developer who enjoys building clean, modern, and user-friendly websites.
                    I usually work with Laravel, Tailwind CSS, and a bit of JavaScript to bring ideas to life.
                </p>

                <p style="color:rgba(255,255,255,0.48);line-height:1.8;font-size:0.93rem;">
                    Currently, I'm focused on improving my skills and working on small projects to grow and start my freelance journey.
                </p>

                {{-- Stats --}}
                {{-- <div class="flex gap-10 mt-10">
                    @foreach([['3+','Years Exp.'], ['20+','Projects'], ['10+','Clients']] as [$val, $label])
                    <div>
                        <p style="font-size:2rem;font-weight:800;color:var(--cyan);">{{ $val }}</p>
                        <p style="font-size:0.72rem;color:rgba(255,255,255,0.3);letter-spacing:0.1em;">{{ $label }}</p>
                    </div>
                    @endforeach
                </div> --}}
            </div>

            {{-- Photo placeholder --}}
            <div class="reveal" style="transition-delay:0.15s;">
                <div style="aspect-ratio:1;background:var(--surface);border:1px solid var(--border);position:relative;overflow:hidden;max-width:380px;margin:0 auto;">
                    <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-family:'Share Tech Mono',monospace;color:rgba(0,255,231,0.25);font-size:0.75rem;letter-spacing:0.2em;">
                        [ YOUR PHOTO ]
                    </div>
                    {{-- Corner brackets --}}
                    <div style="position:absolute;top:14px;left:14px;width:22px;height:22px;border-top:2px solid var(--cyan);border-left:2px solid var(--cyan);"></div>
                    <div style="position:absolute;top:14px;right:14px;width:22px;height:22px;border-top:2px solid var(--cyan);border-right:2px solid var(--cyan);"></div>
                    <div style="position:absolute;bottom:14px;left:14px;width:22px;height:22px;border-bottom:2px solid var(--cyan);border-left:2px solid var(--cyan);"></div>
                    <div style="position:absolute;bottom:14px;right:14px;width:22px;height:22px;border-bottom:2px solid var(--cyan);border-right:2px solid var(--cyan);"></div>
                </div>
            </div>

        </div>
    </div>
</section>
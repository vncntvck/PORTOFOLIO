{{-- resources/views/pages/home/sections/projects.blade.php --}}
<section id="projects" class="relative py-28 z-10">
    <div class="max-w-6xl mx-auto px-6">

        <div class="text-center mb-16 reveal">
            <h2 class="section-title mx-auto">Selected Work</h2>
        </div>

        <div
            class="grid md:grid-cols-2 lg:grid-cols-3 gap-6"
            x-data="{
                projects: [
                    {
                        title: 'Pecah Kelereng Rules Website',
                        desc:  'A simple and clean website that presents the rules of the traditional “Pacah-Kelereng” game in a modern and user-friendly way',
                        tags:  ['HTML', 'CSS', 'responsive design'],
                        link:  'https://github.com/vncntvck/pacah-kelereng',
                    },
                    {
                        title: 'Movie App (In Progress)',
                        desc:  'A movie browsing application currently in development, focused on clean UI and smooth user experience.',
                        tags:  ['In Progress'],
                        link:  '#',
                    },
                    {{-- {
                        title: 'REST API Service',
                        desc:  'Scalable microservice API handling 50k+ req/day. JWT auth, rate limiting, full test coverage.',
                        tags:  ['Laravel', 'Redis', 'Docker'],
                        link:  '#',
                    }, --}}
                ]
            }"
        >
            <template x-for="(proj, i) in projects" :key="i">
                <div class="project-card reveal" :style="`transition-delay: ${i * 0.08}s`">

                    {{-- Screenshot placeholder --}}
                    <div style="aspect-ratio:16/9;background:linear-gradient(135deg,rgba(0,255,231,0.04),rgba(255,0,92,0.04));display:flex;align-items:center;justify-content:center;font-family:'Share Tech Mono',monospace;color:rgba(255,255,255,0.08);font-size:0.72rem;letter-spacing:0.18em;">
                        [ SCREENSHOT ]
                    </div>

                    <div class="p-5">
                        <div class="flex flex-wrap gap-2 mb-3">
                            <template x-for="tag in proj.tags" :key="tag">
                                <span class="project-tag" x-text="tag"></span>
                            </template>
                        </div>
                        <h3 style="font-size:0.95rem;font-weight:700;margin-bottom:0.45rem;" x-text="proj.title"></h3>
                        <p style="font-size:0.78rem;color:rgba(255,255,255,0.38);line-height:1.6;" x-text="proj.desc"></p>
                        <a
                            :href="proj.link"
                            style="display:inline-block;margin-top:1.1rem;font-family:'Share Tech Mono',monospace;font-size:0.7rem;color:var(--cyan);letter-spacing:0.15em;text-decoration:none;"
                        >
                            VIEW PROJECT →
                        </a>
                    </div>
                </div>
            </template>
        </div>

    </div>
</section>
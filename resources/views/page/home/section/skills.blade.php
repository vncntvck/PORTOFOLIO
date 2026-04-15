{{-- resources/views/pages/home/sections/skills.blade.php --}}
<section id="skills" class="relative py-28 z-10" style="background:rgba(13,17,23,0.6);">
    <div class="max-w-6xl mx-auto px-6">

        <div class="text-center mb-16 reveal">
            <h2 class="section-title mx-auto">Tech Stack</h2>
        </div>

        <div
            class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5"
            x-data="{
                skills: [
                    { name: 'PHP / Laravel', icon: 'server', category: 'Backend' },
                    { name: 'JavaScript', icon: 'code', category: 'Frontend' },
                    { name: 'Vue.js / Alpine', icon: 'layout', category: 'Frontend' },
                    { name: 'Tailwind CSS', icon: 'paintbrush', category: 'Styling' },
                    { name: 'MySQL / Redis', icon: 'database', category: 'Database' },
                    { name: 'Git / GitHub', icon: 'git-branch', category: 'Version Control' },
                ]
            }"
        >
            <template x-for="(skill, i) in skills" :key="i">
                <div class="skill-card reveal text-center" :style="`transition-delay: ${i * 0.07}s`">
                    <div class="mb-2">
                        <i :data-lucide="skill.icon" class="w-8 h-8 mx-auto"></i>
                    </div>
                    <span style="font-size:0.88rem;font-weight:700;" x-text="skill.name"></span>
                    <p style="font-size:0.72rem;color:rgba(255,255,255,0.28);margin-top:0.3rem;font-family:'Share Tech Mono',monospace;" x-text="skill.category"></p>
                </div>
            </template>
        </div>

    </div>
</section>
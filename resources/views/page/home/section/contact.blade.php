{{-- resources/views/pages/home/sections/contact.blade.php --}}
<section id="contact" class="relative py-28 z-10" style="background:rgba(13,17,23,0.6);">
    <div class="max-w-6xl mx-auto px-6">
        <div class="grid md:grid-cols-2 gap-16">

            {{-- Left: Info --}}
            <div class="reveal">
                <h2 class="section-title mb-6">Let's Build<br>Something.</h2>
                <p style="color:rgba(255,255,255,0.4);line-height:1.8;font-size:0.93rem;max-width:350px;">
                    Open for freelance projects, full-time roles, and interesting collaborations. Let's talk.
                </p>

                <div class="mt-10 space-y-4">
                    @foreach([
                        ['EMAIL',   'vincentiusvicko4@gmail.com'],
                        ['GITHUB',  'vncntvck'],
                        // ['LINKEDIN','linkedin.com/in/yourname'],
                    ] as [$label, $value])
                    <div style="font-family:'Share Tech Mono',monospace;font-size:0.78rem;color:rgba(255,255,255,0.28);">
                        <span style="color:var(--cyan);margin-right:0.75rem;">{{ $label }}</span>{{ $value }}
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Right: Form --}}
            <div class="reveal" style="transition-delay:0.15s;" x-data="contactForm()">
                <div class="space-y-4">
                    <input
                        type="text"
                        class="contact-input"
                        placeholder="Your Name"
                        x-model="form.name"
                    >
                    <input
                        type="email"
                        class="contact-input"
                        placeholder="your@email.com"
                        x-model="form.email"
                    >
                    <textarea
                        class="contact-input"
                        rows="5"
                        placeholder="Tell me about your project..."
                        x-model="form.message"
                    ></textarea>

                    <button
                        class="cta-btn w-full justify-center"
                        @click="submit()"
                        :disabled="sending"
                    >
                        <span x-text="sending ? 'Sending...' : 'Send Message →'"></span>
                    </button>

                    <p
                        x-show="sent"
                        x-transition
                        style="font-family:'Share Tech Mono',monospace;font-size:0.72rem;color:var(--cyan);letter-spacing:0.15em;text-align:center;"
                    >
                        ✓ MESSAGE SENT — I'll get back to you soon.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

@push('scripts')
<script>
function contactForm() {
    return {
        form: { name: '', email: '', message: '' },
        sending: false,
        sent: false,

        submit() {
            if (!this.form.name || !this.form.email || !this.form.message) return;
            this.sending = true;

            // Replace with your actual form submission logic / API call
            setTimeout(() => {
                this.sending = false;
                this.sent = true;
                this.form = { name: '', email: '', message: '' };
            }, 1200);
        }
    }
}
</script>
@endpush
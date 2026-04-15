{{-- resources/views/pages/loading/index.blade.php --}}
@extends('layout.app')

@section('title', 'Loading...')

@push('styles')
<style>
    /* ── LOADING SCREEN STYLES ── */
    body { overflow: hidden; }

    #loader {
        position: fixed;
        inset: 0;
        background: var(--bg);
        z-index: 9999;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 1.5rem;
    }

    /* Scanlines overlay */
    #loader::after {
        content: '';
        position: absolute;
        inset: 0;
        background: repeating-linear-gradient(
            0deg,
            transparent,
            transparent 2px,
            rgba(0,255,231,0.025) 2px,
            rgba(0,255,231,0.025) 4px
        );
        pointer-events: none;
    }

    /* ── GLITCH TEXT ── */
    .glitch-text {
        font-size: clamp(2.5rem, 8vw, 5.5rem);
        font-weight: 800;
        font-family: 'Share Tech Mono', monospace;
        color: #fff;
        letter-spacing: 0.05em;
        position: relative;
    }

    .glitch-text::before,
    .glitch-text::after {
        content: attr(data-text);
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
    }

    .glitch-text::before {
        color: var(--cyan);
        animation: glitch-top 0.55s infinite linear alternate-reverse;
        clip-path: polygon(0 0, 100% 0, 100% 38%, 0 38%);
    }

    .glitch-text::after {
        color: var(--magenta);
        animation: glitch-bot 0.75s infinite linear alternate-reverse;
        clip-path: polygon(0 62%, 100% 62%, 100% 100%, 0 100%);
    }

    @keyframes glitch-top {
        0%   { transform: translate(-4px,  0);   opacity: 0.9; }
        20%  { transform: translate( 4px, -2px); opacity: 0.7; }
        40%  { transform: translate(-2px,  2px); opacity: 1;   }
        60%  { transform: translate( 3px,  0);   opacity: 0.8; }
        80%  { transform: translate(-1px, -1px); opacity: 0.9; }
        100% { transform: translate( 0,   1px);  opacity: 1;   }
    }

    @keyframes glitch-bot {
        0%   { transform: translate( 4px,  0);   opacity: 0.9; }
        25%  { transform: translate(-4px,  2px); opacity: 0.8; }
        50%  { transform: translate( 2px, -1px); opacity: 1;   }
        75%  { transform: translate(-1px,  1px); opacity: 0.7; }
        100% { transform: translate( 1px,  0);   opacity: 0.9; }
    }

    /* Blink */
    .blink { animation: blink 1s step-end infinite; }
    @keyframes blink { 50% { opacity: 0; } }

    /* Tag label */
    .mono-tag {
        font-family: 'Share Tech Mono', monospace;
        font-size: 0.75rem;
        letter-spacing: 0.3em;
        text-transform: uppercase;
    }

    /* ── PROGRESS BAR ── */
    .progress-bar {
        width: clamp(220px, 38vw, 360px);
        height: 2px;
        background: rgba(255,255,255,0.07);
        border-radius: 999px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, var(--cyan), var(--magenta));
        border-radius: 999px;
        box-shadow: 0 0 14px var(--cyan);
        transition: width 0.04s linear;
    }

    /* ── EXIT ANIMATION ── */
    .loader-exit {
        animation: slideUp 0.65s cubic-bezier(0.4, 0, 0.2, 1) forwards;
    }

    @keyframes slideUp {
        0%   { opacity: 1; clip-path: inset(0 0 0% 0); }
        100% { opacity: 0; clip-path: inset(0 0 100% 0); }
    }

    /* Corner decorations */
    .corner {
        position: absolute;
        width: 24px;
        height: 24px;
        opacity: 0.4;
    }
    .corner-tl { top: 24px; left: 24px; border-top: 1px solid var(--cyan); border-left: 1px solid var(--cyan); }
    .corner-tr { top: 24px; right: 24px; border-top: 1px solid var(--cyan); border-right: 1px solid var(--cyan); }
    .corner-bl { bottom: 24px; left: 24px; border-bottom: 1px solid var(--cyan); border-left: 1px solid var(--cyan); }
    .corner-br { bottom: 24px; right: 24px; border-bottom: 1px solid var(--cyan); border-right: 1px solid var(--cyan); }
</style>
@endpush

@section('content')

<div
    id="loader"
    x-data="loader()"
    x-init="init()"
    :class="{ 'loader-exit': exiting }"
>
    {{-- Corner brackets --}}
    <div class="corner corner-tl"></div>
    <div class="corner corner-tr"></div>
    <div class="corner corner-bl"></div>
    <div class="corner corner-br"></div>

    {{-- Top label --}}
    <p class="mono-tag blink" style="color: var(--cyan);">// initializing portfolio_v1.0</p>

    {{-- Glitch title --}}
    <div class="text-center" style="position:relative; z-index:1;">
        <h1 class="glitch-text" data-text="WELCOME.">WELCOME.</h1>
        <p class="mt-3" style="font-family:'Share Tech Mono',monospace; font-size:0.8rem; color:rgba(255,255,255,0.25); letter-spacing:0.25em;" x-text="phrase"></p>
    </div>

    {{-- Progress --}}
    <div class="flex flex-col items-center gap-2">
        <div class="progress-bar">
            <div class="progress-fill" :style="`width: ${progress}%`"></div>
        </div>
        <div class="flex justify-between w-full" style="width: clamp(220px, 38vw, 360px);">
            <span class="mono-tag" style="color:rgba(255,255,255,0.2); font-size:0.65rem;">STATUS</span>
            <span class="mono-tag" style="color:rgba(255,255,255,0.2); font-size:0.65rem;" x-text="progress + '%'"></span>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function loader() {
    return {
        progress: 0,
        exiting: false,
        phrase: 'loading assets...',

        phrases: [
            'loading assets...',
            'compiling stylesheets...',
            'mounting components...',
            'establishing connection...',
            'rendering portfolio...',
            'ready.',
        ],

        init() {
            const interval = setInterval(() => {
                const step = Math.random() < 0.12 ? 0 : Math.ceil(Math.random() * 3);
                this.progress = Math.min(this.progress + step, 100);

                const idx = Math.floor((this.progress / 100) * (this.phrases.length - 1));
                this.phrase = this.phrases[idx];

                if (this.progress >= 100) {
                    clearInterval(interval);
                    this.phrase = 'ready.';

                    setTimeout(() => {
                        this.exiting = true;

                        // ─── Navigate to home after exit animation ───
                        setTimeout(() => {
                            window.location.href = '{{ route("home") }}';
                        }, 700);
                    }, 500);
                }
            }, 38);
        }
    }
}
</script>
@endpush
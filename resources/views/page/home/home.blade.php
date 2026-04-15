{{-- resources/views/pages/home/index.blade.php --}}
@extends('layout.app')

@section('title', 'Portfolio — Web Developer')

@push('styles')
<style>
    /* ── SHARED COMPONENT STYLES ── */

    /* Nav */
    nav {
        position: fixed; top: 0; left: 0; right: 0;
        z-index: 100;
        backdrop-filter: blur(16px);
        border-bottom: 1px solid var(--border);
        background: rgba(5,10,14,0.85);
        transition: border-color 0.3s;
    }

    .nav-link {
        font-family: 'Share Tech Mono', monospace;
        font-size: 0.78rem;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: rgba(255,255,255,0.45);
        text-decoration: none;
        transition: color 0.2s, text-shadow 0.2s;
    }
    .nav-link:hover {
        color: var(--cyan);
        text-shadow: 0 0 12px var(--cyan);
    }

    /* CTA Button */
    .cta-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.8rem;
        border: 1px solid var(--cyan);
        color: var(--cyan);
        font-family: 'Share Tech Mono', monospace;
        font-size: 0.78rem;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        text-decoration: none;
        position: relative;
        overflow: hidden;
        transition: color 0.3s;
    }
    .cta-btn::before {
        content: '';
        position: absolute; inset: 0;
        background: var(--cyan);
        transform: translateX(-101%);
        transition: transform 0.3s cubic-bezier(0.4,0,0.2,1);
    }
    .cta-btn:hover { color: #000; }
    .cta-btn:hover::before { transform: translateX(0); }
    .cta-btn span { position: relative; z-index: 1; }

    /* Section labels & titles */
    .section-label {
        font-family: 'Share Tech Mono', monospace;
        font-size: 0.72rem;
        letter-spacing: 0.35em;
        color: var(--cyan);
        text-transform: uppercase;
        margin-bottom: 0.5rem;
    }
    .section-title {
        font-size: clamp(1.7rem, 4vw, 2.8rem);
        font-weight: 800;
        letter-spacing: -0.02em;
        display: inline-block;
    }
    .section-title::after {
        content: '';
        display: block;
        margin-top: 0.4rem;
        height: 2px; width: 3rem;
        background: var(--cyan);
        box-shadow: 0 0 10px var(--cyan);
    }

    /* Skill card */
    .skill-card {
        background: var(--surface);
        border: 1px solid var(--border);
        padding: 1.4rem;
        position: relative;
        overflow: hidden;
        transition: border-color 0.3s, transform 0.3s;
    }
    .skill-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; height: 1px;
        background: linear-gradient(90deg, transparent, var(--cyan), transparent);
        opacity: 0; transition: opacity 0.3s;
    }
    .skill-card:hover { border-color: rgba(0,255,231,0.4); transform: translateY(-3px); }
    .skill-card:hover::before { opacity: 1; }

    .skill-bar-bg { background: rgba(255,255,255,0.06); height: 3px; border-radius: 999px; overflow: hidden; margin-top: 1rem; }
    .skill-bar-fill { height: 100%; border-radius: 999px; background: linear-gradient(90deg, var(--cyan), rgba(0,255,231,0.35)); box-shadow: 0 0 8px var(--cyan); }

    /* Project card */
    .project-card {
        background: var(--surface);
        border: 1px solid var(--border);
        overflow: hidden;
        transition: border-color 0.3s, transform 0.3s;
    }
    .project-card:hover { border-color: rgba(0,255,231,0.35); transform: translateY(-4px); }

    .project-tag {
        font-family: 'Share Tech Mono', monospace;
        font-size: 0.62rem;
        letter-spacing: 0.12em;
        color: var(--cyan);
        border: 1px solid rgba(0,255,231,0.25);
        padding: 0.18rem 0.55rem;
        text-transform: uppercase;
    }

    /* Contact input */
    .contact-input {
        width: 100%;
        background: var(--surface);
        border: 1px solid var(--border);
        color: #e2e8f0;
        padding: 0.85rem 1rem;
        font-family: 'Share Tech Mono', monospace;
        font-size: 0.82rem;
        outline: none;
        transition: border-color 0.3s, box-shadow 0.3s;
        resize: none;
    }
    .contact-input:focus {
        border-color: var(--cyan);
        box-shadow: 0 0 0 1px var(--cyan), inset 0 0 20px rgba(0,255,231,0.03);
    }
    .contact-input::placeholder { color: rgba(255,255,255,0.18); }

    /* Glow orb */
    .orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        pointer-events: none;
    }

    /* Reveal on scroll */
    .reveal {
        opacity: 0;
        transform: translateY(28px);
        transition: opacity 0.7s ease, transform 0.7s ease;
    }
    .reveal.in-view { opacity: 1; transform: translateY(0); }
</style>
@endpush

@section('content')

{{-- ── NAVIGATION ── --}}
@include('page.home.section.nav')

{{-- ── HERO ── --}}
@include('page.home.section.hero')

{{-- ── ABOUT ── --}}
@include('page.home.section.about')

{{-- ── SKILLS ── --}}
@include('page.home.section.skills')

{{-- ── PROJECTS ── --}}
@include('page.home.section.projects')

{{-- ── CONTACT ── --}}
@include('page.home.section.contact')

{{-- ── FOOTER ── --}}
@include('page.home.section.footer')

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

    // ── Scroll reveal ──
    const observer = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (e.isIntersecting) e.target.classList.add('in-view');
        });
    }, { threshold: 0.08 });

    // Hero reveals immediately
    document.querySelectorAll('#hero .reveal').forEach(el => el.classList.add('in-view'));

    // Other sections observe
    document.querySelectorAll('.reveal:not(#hero .reveal)').forEach(el => observer.observe(el));

    // ── Nav glow on scroll ──
    const nav = document.querySelector('nav');
    window.addEventListener('scroll', () => {
        nav.style.borderBottomColor = window.scrollY > 50
            ? 'rgba(0,255,231,0.25)'
            : 'var(--border)';
    }, { passive: true });

    // ── Smooth scroll for nav links ──
    document.querySelectorAll('a[href^="#"]').forEach(link => {
        link.addEventListener('click', e => {
            e.preventDefault();
            const target = document.querySelector(link.getAttribute('href'));
            if (target) target.scrollIntoView({ behavior: 'smooth' });
        });
    });

});
</script>
@endpush
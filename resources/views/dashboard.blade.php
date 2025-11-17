@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

    <!-- SVG Filter untuk efek wave morphing -->
    <svg width="0" height="0" style="position:absolute;">
        <defs>
            <filter id="waveFilter">
                <feTurbulence type="fractalNoise" baseFrequency="0.02 0.05" numOctaves="3" result="turbulence" seed="53" />
                <feDisplacementMap in2="turbulence" in="SourceGraphic" scale="15" xChannelSelector="R"
                    yChannelSelector="G" />
            </filter>
        </defs>
    </svg>

    <div class="overlay" id="overlay">
        <div class="wave wave-top-left" id="wave1"></div>
        <div class="wave wave-bottom-right" id="wave2"></div>
        <div class="particles" id="particles"></div>
    </div>
    <div class="content" id="content">
        <h1>Selamat Datang</h1>
        <p>Pengalaman baru menanti Anda di platform kami</p>

        <div class="feature-grid">
            <div class="feature-card">
                <h3>Desain Modern</h3>
                <p>Antarmuka pengguna yang elegan dan intuitif untuk pengalaman terbaik</p>
            </div>
            <div class="feature-card">
                <h3>Teknologi Canggih</h3>
                <p>Dibangun dengan framework terbaru untuk performa optimal</p>
            </div>
            <div class="feature-card">
                <h3>Responsif</h3>
                <p>Tampilan sempurna di semua perangkat dan ukuran layar</p>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('content').addEventListener('mousemove', (e) => {
            const cards = document.querySelectorAll('.feature-card');
            cards.forEach(card => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;

                card.style.setProperty('--mouse-x', `${x / rect.width * 100}%`);
                card.style.setProperty('--mouse-y', `${y / rect.height * 100}%`);
            });
        });
        
        document.addEventListener('DOMContentLoaded', function() {
            const overlay = document.getElementById('overlay');
            const content = document.getElementById('content');
            const wave1 = document.getElementById('wave1');
            const wave2 = document.getElementById('wave2');
            const particles = document.getElementById('particles');

            // Create particles
            for (let i = 0; i < 50; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');
                particle.style.width = `${Math.random() * 8 + 2}px`;
                particle.style.height = particle.style.width;
                particle.style.left = `${Math.random() * 100}%`;
                particle.style.top = `${Math.random() * 100}%`;
                particle.style.opacity = Math.random() * 0.5 + 0.3;
                particle.style.animationDelay = `${Math.random() * 5}s`;
                particles.appendChild(particle);
            }

            // Set initial state with slight morphing
            wave1.style.transform = 'translate(0, 0) rotate(0deg)';
            wave2.style.transform = 'translate(0, 0) rotate(0deg)';

            // Animate waves
            setTimeout(() => {
                wave1.style.transform = 'translate(-100%, -100%) rotate(-15deg)';
                wave2.style.transform = 'translate(100%, 100%) rotate(15deg)';

                // Add ripple effect to particles
                document.querySelectorAll('.particle').forEach(particle => {
                    particle.style.animation = 'float 3s ease-in-out forwards';
                });

                // Show content
                setTimeout(() => {
                    overlay.style.opacity = '0';
                    setTimeout(() => {
                        overlay.style.display = 'none';
                        content.style.display = 'block';
                    }, 1000);
                }, 1800);
            }, 300);
        });
    </script>
@endsection

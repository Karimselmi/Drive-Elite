<?php
require_once 'config/db.php';
$pageTitle = 'About Us — DriveElite';
?>
<?php include 'includes/header.php'; ?>

<div class="page-hero">
    <div class="page-hero-content">
        <div class="page-hero-tag">◈ Our Story</div>
        <h1 class="page-hero-title">About DriveElite</h1>
        <p class="page-hero-sub">Tunisia's premier premium car rental service since 2020</p>
    </div>
</div>

<div class="section">
    <div class="about-grid">
        <div>
            <div class="section-tag">— Who We Are</div>
            <h2 class="section-title" style="margin-bottom:20px">More Than Just Car Rental</h2>
            <p style="color:var(--text-secondary);line-height:1.8;margin-bottom:20px">
                DriveElite was born from a simple idea: everyone deserves to experience the joy of driving an exceptional vehicle. We curate a fleet of premium, meticulously maintained cars across every category — from practical economy vehicles to exotic sports cars.
            </p>
            <p style="color:var(--text-secondary);line-height:1.8;margin-bottom:32px">
                Based in Tunis, we serve clients across the entire country with seamless online booking, transparent pricing, and a commitment to service excellence that has earned us thousands of loyal customers.
            </p>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);padding:20px;text-align:center">
                    <div style="font-family:var(--font-display);font-size:2.5rem;color:var(--accent)">2020</div>
                    <div style="font-size:0.8rem;color:var(--text-secondary)">Founded</div>
                </div>
                <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);padding:20px;text-align:center">
                    <div style="font-family:var(--font-display);font-size:2.5rem;color:var(--accent)">50+</div>
                    <div style="font-size:0.8rem;color:var(--text-secondary)">Premium Cars</div>
                </div>
                <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);padding:20px;text-align:center">
                    <div style="font-family:var(--font-display);font-size:2.5rem;color:var(--accent)">5000+</div>
                    <div style="font-size:0.8rem;color:var(--text-secondary)">Happy Clients</div>
                </div>
                <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);padding:20px;text-align:center">
                    <div style="font-family:var(--font-display);font-size:2.5rem;color:var(--accent)">4.9★</div>
                    <div style="font-size:0.8rem;color:var(--text-secondary)">Average Rating</div>
                </div>
            </div>
        </div>
        <div class="about-img">
            <svg viewBox="0 0 500 375" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:100%">
                <rect width="500" height="375" fill="#0f1419"/>
                <rect x="0" y="0" width="500" height="375" fill="url(#imgGrad)" opacity="0.5"/>
                <defs>
                    <linearGradient id="imgGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#e8c84a;stop-opacity:0.2"/>
                        <stop offset="100%" style="stop-color:#0f1419;stop-opacity:0"/>
                    </linearGradient>
                </defs>
                <!-- Road -->
                <rect x="0" y="260" width="500" height="115" fill="#151c24"/>
                <line x1="250" y1="260" x2="250" y2="375" stroke="#e8c84a" stroke-width="3" stroke-dasharray="20,15" opacity="0.6"/>
                <!-- Mountain silhouette -->
                <path d="M0 260 L80 160 L160 220 L240 100 L320 200 L400 130 L500 220 L500 260 Z" fill="#0f1419"/>
                <!-- Stars -->
                <circle cx="50" cy="50" r="2" fill="#e8c84a" opacity="0.8"/>
                <circle cx="150" cy="30" r="1.5" fill="white" opacity="0.6"/>
                <circle cx="300" cy="60" r="2.5" fill="#e8c84a" opacity="0.9"/>
                <circle cx="420" cy="40" r="1.5" fill="white" opacity="0.7"/>
                <circle cx="80" cy="120" r="1" fill="white" opacity="0.5"/>
                <circle cx="380" cy="90" r="2" fill="#e8c84a" opacity="0.6"/>
                <!-- Moon -->
                <circle cx="440" cy="80" r="25" fill="#1a2030"/>
                <circle cx="452" cy="72" r="20" fill="#0f1419"/>
                <!-- Car silhouette on road -->
                <path d="M150 255 L150 270 L350 270 L350 255 Z" fill="#e8c84a" opacity="0.9"/>
                <path d="M185 255 L200 230 Q215 220 240 218 L300 218 Q320 220 330 230 L345 255 Z" fill="#e8c84a" opacity="0.9"/>
                <circle cx="195" cy="272" r="16" fill="#151c24"/>
                <circle cx="195" cy="272" r="10" fill="#e8c84a" opacity="0.4"/>
                <circle cx="305" cy="272" r="16" fill="#151c24"/>
                <circle cx="305" cy="272" r="10" fill="#e8c84a" opacity="0.4"/>
                <!-- Headlights beam -->
                <path d="M350 258 L460 240 L460 265 L350 265 Z" fill="#fef3c7" opacity="0.15"/>
                <text x="250" y="340" text-anchor="middle" font-family="Bebas Neue,sans-serif" font-size="18" fill="#e8c84a" opacity="0.5" letter-spacing="4">DRIVE ELITE</text>
            </svg>
        </div>
    </div>
</div>

<!-- Values -->
<div style="background:var(--bg-card);border-top:1px solid var(--border);border-bottom:1px solid var(--border);padding:80px 40px">
    <div style="max-width:1200px;margin:0 auto">
        <div class="section-header text-center"><div class="section-tag" style="text-align:center">— Our Values</div><h2 class="section-title">What Drives Us</h2></div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon"><i class="fa fa-gem"></i></div>
                <div class="feature-title">Quality First</div>
                <p class="feature-text">Every car undergoes thorough inspection before each rental. We maintain only the finest vehicles.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fa fa-handshake"></i></div>
                <div class="feature-title">Transparency</div>
                <p class="feature-text">No hidden fees, no surprises. The price you see is the price you pay — always.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fa fa-leaf"></i></div>
                <div class="feature-title">Sustainability</div>
                <p class="feature-text">We're expanding our electric and hybrid fleet to offer greener options for eco-conscious drivers.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fa fa-heart"></i></div>
                <div class="feature-title">Customer Love</div>
                <p class="feature-text">We build lasting relationships, not one-time transactions. Your experience is our top priority.</p>
            </div>
        </div>
    </div>
</div>

<div class="section" style="text-align:center">
    <div class="section-tag">— Join Us</div>
    <h2 class="section-title" style="margin-bottom:20px">Ready for Your Journey?</h2>
    <a href="cars.php" class="btn-primary" style="font-size:1rem;padding:16px 40px">Explore Our Fleet</a>
</div>

<?php include 'includes/footer.php'; ?>
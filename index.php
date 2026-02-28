<?php
/**
 * Main Index - Loads content dynamically from database
 */
require_once 'db.php';

// Get settings
$settings = [];
$settingsRows = getRows("SELECT * FROM settings");
foreach ($settingsRows as $s) {
    $settings[$s['setting_key']] = $s['setting_value'];
}

// Get services
$services = getRows("SELECT * FROM services WHERE status = 'active' ORDER BY display_order ASC");

// Get pricing
$pricing = getRows("SELECT * FROM pricing WHERE status = 'active' ORDER BY category, display_order ASC");

// Get testimonials
$testimonials = getRows("SELECT * FROM testimonials WHERE status = 'active' ORDER BY display_order ASC");

// Get portfolio
$portfolio = getRows("SELECT * FROM portfolio WHERE status = 'active' ORDER BY display_order ASC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($settings['site_name']) ? htmlspecialchars($settings['site_name']) : 'Hair by Megan Essig'; ?> | <?php echo isset($settings['site_tagline']) ? htmlspecialchars($settings['site_tagline']) : 'Balayage & Hair Color Specialist'; ?></title>
    <meta name="description" content="<?php echo isset($settings['site_description']) ? htmlspecialchars($settings['site_description']) : 'Professional hair styling services'; ?>">
    <meta name="keywords" content="balayage, hair color, haircuts, hairstylist, Orlando, Florida">
    <meta name="robots" content="index, follow">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400;1,500&family=Jost:wght@200;300;400;500&family=Cormorant:ital,wght@1,300;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0 }
        :root {
            --cream: #faf8f5; --ivory: #f4f0ea; --pearl: #ede8df;
            --stone: #d4cdc2; --mist: #b8b0a4; --taupe: #8a7f72;
            --mocha: #5c4e42; --espresso: #2d2118; --ink: #1a1410;
            --gold: #c9a96e; --gold-light: #e0c898; --gold-dark: #a8844a;
            --blush: #e8ddd4; --sage: #c4bfb5; --accent: #7a6a58;
        }
        html { scroll-behavior: smooth }
        body { background: var(--cream); color: var(--espresso); font-family: 'Jost', sans-serif; font-weight: 300; overflow-x: hidden; font-size: 15px; line-height: 1.6 }
        ::selection { background: var(--gold-light); color: var(--ink) }
        img { display: block; max-width: 100% }
        a { text-decoration: none }
        
        /* Navigation */
        nav { position: fixed; top: 0; left: 0; right: 0; z-index: 1000; height: 72px; display: flex; align-items: center; justify-content: space-between; padding: 0 5vw; transition: all .5s ease; }
        nav.scrolled { background: rgba(250, 248, 245, .96); backdrop-filter: blur(20px); box-shadow: 0 1px 0 rgba(180, 165, 145, .2); height: 64px; }
        .nav-logo { font-family: 'Cormorant Garamond', serif; font-size: 1.15rem; font-weight: 400; letter-spacing: .08em; color: rgba(250, 248, 245, .9); transition: color .4s; white-space: nowrap; }
        nav.scrolled .nav-logo { color: var(--espresso) }
        .nav-links { display: flex; align-items: center; gap: 2.4rem; list-style: none }
        .nav-links a { font-size: .6rem; letter-spacing: .22em; text-transform: uppercase; font-weight: 400; color: rgba(250, 248, 245, .65); transition: color .3s; }
        nav.scrolled .nav-links a { color: var(--taupe) }
        .nav-links a:hover { color: var(--gold-light) }
        nav.scrolled .nav-links a:hover { color: var(--gold-dark) }
        .nav-cta { background: var(--gold) !important; color: var(--ink) !important; padding: .4rem 1.3rem; font-weight: 500 !important; border-radius: 1px; letter-spacing: .18em !important; }
        .hamburger { display: none; flex-direction: column; gap: 5px; cursor: pointer; padding: 8px; background: none; border: none }
        .hamburger span { display: block; width: 24px; height: 1px; background: rgba(250, 248, 245, .85); transition: all .35s }
        nav.scrolled .hamburger span { background: var(--espresso) }
        
        /* Mobile Menu */
        .mob-menu { position: fixed; inset: 0; z-index: 999; background: var(--espresso); display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 2rem; transform: translateY(-100%); transition: transform .55s cubic-bezier(.77, 0, .18, 1); }
        .mob-menu.open { transform: translateY(0) }
        .mob-menu a { font-family: 'Cormorant Garamond', serif; font-size: 2rem; font-weight: 300; color: var(--cream); letter-spacing: .06em; }
        .mob-menu a:hover { color: var(--gold-light) }
        .mob-close { position: absolute; top: 1.5rem; right: 1.8rem; background: none; border: none; color: var(--mist); font-size: 1.1rem; cursor: pointer }
        
        /* Hero */
        .hero { position: relative; height: 100svh; min-height: 600px; display: flex; align-items: flex-end; padding: 0 5vw 8vh; overflow: hidden; }
        .hero-bg { position: absolute; inset: 0; background: url('https://images.unsplash.com/photo-1560066984-138dadb4c035?w=1920&q=85') center 25%/cover no-repeat; }
        .hero-overlay { position: absolute; inset: 0; background: rgba(26, 20, 16, 0.804); }
        .hero-content { position: relative; max-width: 720px }
        .hero-eyebrow { display: flex; align-items: center; gap: 1rem; margin-bottom: 1.4rem; opacity: 0; animation: riseUp .7s .2s ease forwards; }
        .hero-eyebrow::before { content: ''; width: 40px; height: 1px; background: var(--gold); opacity: .7 }
        .hero-eyebrow span { font-size: .58rem; letter-spacing: .32em; text-transform: uppercase; color: var(--gold-light); font-weight: 400 }
        .hero-h1 { font-family: 'Cormorant Garamond', serif; font-size: clamp(3rem, 7vw, 6rem); font-weight: 300; line-height: .95; color: var(--cream); opacity: 0; animation: riseUp .9s .35s ease forwards; }
        .hero-h1 em { font-style: italic; color: var(--gold-light) }
        .hero-sub { font-size: .7rem; letter-spacing: .2em; text-transform: uppercase; color: rgba(250, 248, 245, .45); margin-top: 1.4rem; display: flex; align-items: center; gap: .6rem; opacity: 0; animation: riseUp .7s .55s ease forwards; }
        .hero-ctas { display: flex; gap: 1rem; margin-top: 2.4rem; flex-wrap: wrap; opacity: 0; animation: riseUp .7s .7s ease forwards; }
        
        @keyframes riseUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        
        /* Buttons */
        .btn { display: inline-flex; align-items: center; gap: .6rem; font-family: 'Jost', sans-serif; font-size: .6rem; letter-spacing: .22em; text-transform: uppercase; font-weight: 500; padding: .75rem 1.8rem; transition: all .35s; cursor: pointer; border: none; }
        .btn-gold { background: var(--gold); color: var(--ink) }
        .btn-gold:hover { background: var(--cream); color: var(--espresso) }
        .btn-outline { background: transparent; color: var(--cream); border: 1px solid rgba(250, 248, 245, .28) }
        .btn-outline:hover { border-color: var(--gold); color: var(--gold-light) }
        
        /* Section */
        .sec-label { display: flex; align-items: center; gap: .9rem; margin-bottom: .7rem; }
        .sec-label::before { content: ''; width: 28px; height: 1px; background: var(--gold); flex-shrink: 0 }
        .sec-label span { font-size: .57rem; letter-spacing: .28em; text-transform: uppercase; color: var(--gold-dark); font-weight: 400 }
        .sec-h { font-family: 'Cormorant Garamond', serif; font-size: clamp(1.8rem, 3.5vw, 3rem); font-weight: 300; color: var(--espresso); line-height: 1.1; }
        .sec-h em { font-style: italic; font-weight: 300 }
        
        /* Services */
        .services { background: var(--ivory) }
        .services-inner { max-width: 1200px; margin: 0 auto; padding: 7rem 5vw }
        .services-head { display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: end; margin-bottom: 4rem; }
        .services-head p { color: var(--taupe); line-height: 1.85; font-size: .88rem; max-width: 420px; justify-self: end }
        .svc-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 3px }
        .svc { position: relative; overflow: hidden; cursor: pointer }
        .svc img { width: 100%; aspect-ratio: 3/4; object-fit: cover; transition: transform .8s ease; filter: brightness(.82) }
        .svc:hover img { transform: scale(1.07); filter: brightness(.6) }
        .svc-body { position: absolute; inset: 0; display: flex; flex-direction: column; justify-content: flex-end; padding: 1.6rem 1.4rem; background: linear-gradient(to top, rgba(26, 20, 16, .9) 0%, rgba(26, 20, 16, .2) 50%, transparent 100%); }
        .svc-cat { font-size: .52rem; letter-spacing: .26em; text-transform: uppercase; color: var(--gold-light); margin-bottom: .4rem }
        .svc-name { font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; font-weight: 300; color: var(--cream); line-height: 1.2 }
        .svc-detail { font-size: .72rem; color: rgba(250, 248, 245, .6); line-height: 1.65; margin-top: .5rem; max-height: 0; overflow: hidden; opacity: 0; transition: max-height .45s ease, opacity .4s ease; }
        .svc:hover .svc-detail { max-height: 80px; opacity: 1 }
        .svc-price { font-family: 'Cormorant Garamond', serif; font-size: 1.1rem; color: var(--gold); margin-top: .3rem }
        
        /* Pricing */
        .pricing { background: var(--ivory); padding: 7rem 5vw }
        .pricing-inner { max-width: 900px; margin: 0 auto }
        .pricing-head { text-align: center; margin-bottom: 4rem }
        .pricing-head .sec-label { justify-content: center }
        .pricing-head p { color: var(--taupe); font-size: .85rem; line-height: 1.85; margin-top: .8rem; max-width: 480px; margin-left: auto; margin-right: auto }
        .p-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5px }
        
        /* Testimonials */
        .testi { background: var(--cream); padding: 7rem 5vw }
        .testi-inner { max-width: 1200px; margin }
        .testi-head { text: 0 auto-align: center; margin-bottom: 4rem }
        .testi-head .sec-label { justify-content: center }
        .tgrid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5px }
        .tcard { background: var(--ivory); padding: 2.5rem 2rem 2rem; position: relative }
        .tcard::before { content: '\201C'; font-family: 'Cormorant Garamond', serif; font-size: 5rem; line-height: .7; color: var(--gold); opacity: .15; position: absolute; top: 1rem; left: 1.4rem; }
        .tcard-stars { color: var(--gold); font-size: .65rem; letter-spacing: .15em; margin-bottom: 1rem }
        .tcard-q { font-family: 'Cormorant Garamond', serif; font-size: 1rem; font-weight: 300; font-style: italic; color: var(--mocha); line-height: 1.75; }
        .tcard-who { margin-top: 1.4rem; font-size: .58rem; letter-spacing: .18em; text-transform: uppercase; color: var(--mist); display: flex; align-items: center; gap: .6rem; }
        .tcard-who::before { content: ''; display: inline-block; width: 18px; height: 1px; background: var(--gold) }
        
        /* Contact */
        .contact { background: var(--espresso); padding: 7rem 5vw }
        .contact-inner { max-width: 600px; margin: 0 auto; text-align: center }
        .contact .sec-label::before { background: var(--gold-light) }
        .contact .sec-label span { color: var(--gold-light) }
        .contact .sec-h { color: var(--cream) }
        .contact-info { margin-top: 3rem; color: rgba(250, 248, 245, .7); font-size: .9rem; line-height: 2 }
        .contact-info a { color: var(--gold-light); }
        .contact-info i { color: var(--gold); margin-right: .6rem; width: 18px; }
        
        /* Footer */
        footer { background: var(--ink); padding: 2rem 5vw; text-align: center; color: rgba(250, 248, 245, .4); font-size: .7rem; letter-spacing: .1em; }
        
        @media (max-width: 900px) {
            .nav-links { display: none }
            .hamburger { display: flex }
            .svc-grid { grid-template-columns: repeat(2, 1fr) }
            .tgrid { grid-template-columns: 1fr }
            .p-grid { grid-template-columns: 1fr }
            .services-head { grid-template-columns: 1fr; gap: 2rem }
        }
    </style>
</head>
<body>

<!-- Navigation -->
<nav id="nav">
    <div class="nav-logo"><?php echo isset($settings['site_name']) ? htmlspecialchars($settings['site_name']) : 'Hair by Megan Essig'; ?></div>
    <ul class="nav-links">
        <li><a href="#services">Services</a></li>
        <li><a href="#pricing">Pricing</a></li>
        <li><a href="#testimonials">Testimonials</a></li>
        <li><a href="#contact">Contact</a></li>
        <li><a href="#booking" class="nav-cta">Book Now</a></li>
    </ul>
    <button class="hamburger" id="hamburger"><span></span><span></span><span></span></button>
</nav>

<!-- Mobile Menu -->
<div class="mob-menu" id="mobMenu">
    <button class="mob-close" id="mobClose">&times;</button>
    <a href="#services">Services</a>
    <a href="#pricing">Pricing</a>
    <a href="#testimonials">Testimonials</a>
    <a href="#contact">Contact</a>
    <a href="#booking">Book Now</a>
</div>

<!-- Hero -->
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="hero-eyebrow"><span><?php echo isset($settings['site_tagline']) ? htmlspecialchars($settings['site_tagline']) : 'Balayage Specialist'; ?></span></div>
        <h1 class="hero-h1">Create Your <em>Perfect</em> Look</h1>
        <div class="hero-sub"><i class="fas fa-map-marker-alt"></i> Orlando, Florida</div>
        <div class="hero-ctas">
            <a href="#booking" class="btn btn-gold">Book Appointment</a>
            <a href="#services" class="btn btn-outline">View Services</a>
        </div>
    </div>
</section>

<!-- Services -->
<section class="services" id="services">
    <div class="services-inner">
        <div class="services-head">
            <div>
                <div class="sec-label"><span>What We Offer</span></div>
                <h2 class="sec-h">Premium Hair <em>Services</em></h2>
            </div>
            <p>From stunning balayage to precision cuts, we offer a comprehensive range of hair services tailored to bring out your natural beauty.</p>
        </div>
        <div class="svc-grid">
            <?php foreach ($services as $service): ?>
            <div class="svc">
                <img src="<?php echo $service['image'] ?: 'https://images.unsplash.com/photo-1560066984-138dadb4c035?w=400&q=80'; ?>" alt="<?php echo htmlspecialchars($service['name']); ?>">
                <div class="svc-body">
                    <div class="svc-cat"><?php echo htmlspecialchars($service['category']); ?></div>
                    <div class="svc-name"><?php echo htmlspecialchars($service['name']); ?></div>
                    <div class="svc-detail"><?php echo htmlspecialchars($service['description'] ?? ''); ?></div>
                    <div class="svc-price">$<?php echo number_format($service['price'], 0); ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Pricing -->
<section class="pricing" id="pricing">
    <div class="pricing-inner">
        <div class="pricing-head">
            <div class="sec-label"><span>Investment</span></div>
            <h2 class="sec-h">Our <em>Pricing</em></h2>
            <p>Transparent pricing for all our premium services. Final price may vary based on hair length and complexity.</p>
        </div>
        <div class="p-grid">
            <?php 
            $currentCategory = '';
            foreach ($pricing as $item): 
                if ($item['category'] !== $currentCategory): 
                    if ($currentCategory !== '') echo '</div></div>';
                    $currentCategory = $item['category'];
            ?>
            <div style="background:var(--cream);padding:2rem;">
                <h3 style="font-family:'Cormorant Garamond',serif;font-size:1.4rem;margin-bottom:1.5rem;color:var(--espresso);"><?php echo htmlspecialchars($currentCategory); ?></h3>
                <?php endif; ?>
                <div style="display:flex;justify-content:space-between;align-items:center;padding:.75rem 0;border-bottom:1px solid var(--pearl);">
                    <span style="color:var(--mocha);"><?php echo htmlspecialchars($item['service_name']); ?></span>
                    <span style="font-weight:500;color:var(--espresso);">$<?php echo number_format($item['price'], 0); ?></span>
                </div>
            <?php endforeach; ?>
            <?php if ($currentCategory): ?></div></div><?php endif; ?>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="testi" id="testimonials">
    <div class="testi-inner">
        <div class="testi-head">
            <div class="sec-label"><span>Client Love</span></div>
            <h2 class="sec-h">What They <em>Say</em></h2>
        </div>
        <div class="tgrid">
            <?php foreach ($testimonials as $testimonial): ?>
            <div class="tcard">
                <div class="tcard-stars"><?php echo str_repeat('★', $testimonial['rating']); ?></div>
                <p class="tcard-q">"<?php echo htmlspecialchars($testimonial['text']); ?>"</p>
                <div class="tcard-who"><?php echo htmlspecialchars($testimonial['name']); ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Contact -->
<section class="contact" id="contact">
    <div class="contact-inner">
        <div class="sec-label"><span>Get In Touch</span></div>
        <h2 class="sec-h">Let's Create Something <em>Beautiful</em></h2>
        <div class="contact-info">
            <?php if (!empty($settings['contact_address'])): ?>
            <div><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($settings['contact_address']); ?></div>
            <?php endif; ?>
            <?php if (!empty($settings['contact_phone'])): ?>
            <div><i class="fas fa-phone"></i> <a href="tel:<?php echo htmlspecialchars($settings['contact_phone']); ?>"><?php echo htmlspecialchars($settings['contact_phone']); ?></a></div>
            <?php endif; ?>
            <?php if (!empty($settings['contact_email'])): ?>
            <div><i class="fas fa-envelope"></i> <a href="mailto:<?php echo htmlspecialchars($settings['contact_email']); ?>"><?php echo htmlspecialchars($settings['contact_email']); ?></a></div>
            <?php endif; ?>
            <?php if (!empty($settings['business_hours'])): ?>
            <div><i class="fas fa-clock"></i> <?php echo htmlspecialchars($settings['business_hours']); ?></div>
            <?php endif; ?>
        </div>
    </div>
</section>

<footer>
    <p>&copy; <?php echo date('Y'); ?> <?php echo isset($settings['site_name']) ? htmlspecialchars($settings['site_name']) : 'Hair by Megan Essig'; ?>. All rights reserved.</p>
</footer>

<script>
    // Navigation scroll effect
    const nav = document.getElementById('nav');
    window.addEventListener('scroll', () => {
        nav.classList.toggle('scrolled', window.scrollY > 50);
    });

    // Mobile menu
    const hamburger = document.getElementById('hamburger');
    const mobMenu = document.getElementById('mobMenu');
    const mobClose = document.getElementById('mobClose');
    
    hamburger.addEventListener('click', () => mobMenu.classList.add('open'));
    mobClose.addEventListener('click', () => mobMenu.classList.remove('open'));
    mobMenu.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => mobMenu.classList.remove('open'));
    });
</script>

</body>
</html>

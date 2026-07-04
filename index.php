<?php
$pageTitle = "VivahSangam - Trusted Matrimonial Service";
include 'includes/header.php';
?>

<!-- HERO -->
<section class="hero">
    <div class="hero-content">
        <div class="hero-eyebrow">🇮🇳 India's Trusted Matrimonial Platform</div>
        <h1>Find Your<br><em>Perfect Life Partner</em></h1>
        <div class="hero-cta-row">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="profiles.php" class="btn-primary">Browse Profiles</a>
            <?php else: ?>
                <a href="register.php" class="btn-primary">Register Free</a>
                <a href="profiles.php" class="btn-outline-hero">Browse Profiles</a>
            <?php endif; ?>
        </div>
        <div class="hero-badges">
            <div class="hero-badge">✅ <span>5000+</span> Profiles</div>
            <div class="hero-badge">🔒 <span>Verified</span> Members</div>
            <div class="hero-badge">⭐ <span>Since</span> 2019</div>
            <div class="hero-badge">📞 <span>24×7</span> Support</div>
        </div>
    </div>
</section>

<!-- SEARCH -->
<section class="search-section">
    <h2>Find Your Match</h2>
    <p class="search-sub">Search from thousands of verified profiles</p>
    <div class="search-box">
        <select id="religion-select">
            <option value="">Religion</option>
            <option value="Hindu">Hindu</option>
            <option value="Muslim">Muslim</option>
            <option value="Sikh">Sikh</option>
            <option value="Christian">Christian</option>
            <option value="Jain">Jain</option>
            <option value="Buddhist">Buddhist</option>
        </select>
        <select id="community-select">
            <option value="">Community</option>
        </select>
        <select>
            <option value="">State</option>
            <option>Bihar</option>
            <option>Jharkhand</option>
            <option>Delhi</option>
            <option>West Bengal</option>
            <option>Uttar Pradesh</option>
            <option>Odisha</option>
            <option>Chhattisgarh</option>
            <option>Madhya Pradesh</option>
            <option>Gujarat</option>
            <option>Haryana</option>
            <option>Rajasthan</option>
            <option>Punjab</option>
            <option>Maharashtra</option>
            <option>Uttarakhand</option>
            <option>Himachal Pradesh</option>
            <option>Jammu & Kashmir</option>
            <option>Assam</option>
            <option>Sikkim</option>
            <option>Meghalaya</option>
            <option>Manipur</option>
            <option>Arunachal Pradesh</option>
            <option>Nagaland</option>
            <option>Mizoram</option>
            <option>Tripura</option>
            <option>Telangana</option>
            <option>Goa</option>
            <option>Karnataka</option>
            <option>Andhra Pradesh</option>
            <option>Tamil Nadu</option>
            <option>Kerala</option>
        </select>
        <button class="search-btn">🔍 Search</button>
    </div>
</section>

<!-- WHY CHOOSE US -->
<section class="why-us">
    <h2 class="section-title">Why Choose VivahSangam?</h2>
    <div class="cards">

        <div class="card">
            <div class="card-icon">✅</div>
            <h3>Verified Profiles</h3>
            <p>Every profile undergoes manual verification checks to ensure authenticity and trust.</p>
        </div>

        <div class="card">
            <div class="card-icon">🔒</div>
            <h3>Privacy First</h3>
            <p>Your personal information is protected with strong privacy controls at every step.</p>
        </div>

        <div class="card">
            <div class="card-icon">💡</div>
            <h3>Smart Matchmaking</h3>
            <p>Community and preference based intelligent suggestions for better compatibility.</p>
        </div>

        <div class="card">
            <div class="card-icon">🏆</div>
            <h3>Trusted Since 2019</h3>
            <p>Years of strong offline matrimonial experience now brought online.</p>
        </div>

        <div class="card">
            <div class="card-icon">💬</div>
            <h3>Secure Communication</h3>
            <p>Connect safely through our platform with privacy-protected messaging.</p>
        </div>

        <div class="card">
            <div class="card-icon">🤝</div>
            <h3>Dedicated Support</h3>
            <p>Our support team assists you throughout your entire matchmaking journey.</p>
        </div>

    </div>
</section>

<!-- MEMBERSHIP PREVIEW -->
<section class="membership">
    <h2 class="section-title">Membership Plans</h2>
    <p class="membership-sub">Choose a plan that works for you. Upgrade anytime.</p>

    <div class="plan-container">

        <div class="plan-card">
            <div class="plan-card-icon">🆓</div>
            <h3>Free</h3>
            <p>Basic Access — Get Started</p>
            <h4>₹0</h4>
            <ul class="plan-feat-list">
                <li>✓ Create Profile</li>
                <li>✓ Upload Photos</li>
                <li>✓ Basic Search</li>
            </ul>
            <a href="register.php" class="plan-btn">Start Free</a>
        </div>

        <div class="plan-card premium">
            <div class="premium-badge">Most Popular</div>
            <div class="plan-card-icon">🥇</div>
            <h3>Gold</h3>
            <p>Unlimited Chat & Contact Access</p>
            <h4>₹3,499</h4>
            <ul class="plan-feat-list">
                <li>✓ 60 Contact Views</li>
                <li>✓ Unlimited Interests</li>
                <li>✓ Profile Highlight</li>
            </ul>
            <a href="membership.php" class="plan-btn">Get Gold</a>
        </div>

        <div class="plan-card">
            <div class="plan-card-icon">💎</div>
            <h3>Platinum</h3>
            <p>Priority Matchmaking & Support</p>
            <h4>₹4,999</h4>
            <ul class="plan-feat-list">
                <li>✓ 90 Contact Views</li>
                <li>✓ Verified Badge</li>
                <li>✓ Dedicated Assistance</li>
            </ul>
            <a href="membership.php" class="plan-btn">Be Platinum</a>
        </div>

    </div>

    <div class="membership-see-all">
        <a href="membership.php" class="see-all-link">
            View All Plans including Diamond →
        </a>
    </div>
</section>

<!-- ABOUT PREVIEW -->
<section class="home-about">
    <div class="home-about-inner">
        <div class="home-about-text">
            <div class="home-about-eyebrow">Our Story</div>
            <h2>Connecting Hearts<br>Since 2019</h2>
            <p>VivahSangam began as an offline matrimonial service dedicated to helping genuine individuals and families find suitable life partners. Over the years, we have successfully connected numerous families through personalized matchmaking and trusted guidance.</p>
            <p>Today, VivahSangam combines traditional values with modern technology to provide a secure, transparent, and user-friendly matrimonial platform.</p>
            <a href="about.php" class="btn-primary" style="margin-top:24px;display:inline-flex;">
                Learn About Us →
            </a>
        </div>
        <div class="home-about-cards">
            <div class="home-about-card">
                <div class="ha-icon">🎯</div>
                <h4>Our Mission</h4>
                <p>To create meaningful and lasting relationships by connecting verified and compatible individuals through a trustworthy matrimonial platform.</p>
            </div>
            <div class="home-about-card">
                <div class="ha-icon">🌟</div>
                <h4>Our Vision</h4>
                <p>To become India's most trusted matrimonial platform by focusing on authenticity, privacy, and successful matchmaking.</p>
            </div>
        </div>
    </div>
</section>

<!-- TESTIMONIALS -->
<section class="testimonials">
    <h2 class="section-title">Success Stories</h2>
    <div class="testimonials-grid">

        <div class="testimonial-box">
            <p>"VivahSangam helped us find the perfect partner with genuine profiles. The verification process gave us full confidence."</p>
            <h4>— Rahul & Sneha, Dhanbad</h4>
        </div>

        <div class="testimonial-box">
            <p>"We found each other on VivahSangam within just 2 months. The team's personal support made the journey very smooth."</p>
            <h4>— Amit & Priya, Ranchi</h4>
        </div>

        <div class="testimonial-box">
            <p>"Trusted platform with real profiles. The matchmaking suggestions were very accurate to our family preferences."</p>
            <h4>— Vikram & Anjali, Patna</h4>
        </div>

    </div>
</section>

<!-- CONTACT PREVIEW -->
<section class="home-contact">
    <div class="home-contact-inner">
        <div class="home-contact-text">
            <h2>Need Help?<br>We're Here For You</h2>
            <p>Our team is available Monday to Saturday, 9 AM – 7 PM to assist with your matchmaking journey.</p>
            <div class="home-contact-details">
                <div class="hc-item">
                    <span class="hc-icon">📞</span>
                    <a href="tel:+919931228583">+91 99312 28583</a>
                </div>
                <div class="hc-item">
                    <span class="hc-icon">✉️</span>
                    <a href="mailto:support@vivahsangam.com">support@vivahsangam.com</a>
                </div>
                <div class="hc-item">
                    <span class="hc-icon">📍</span>
                    <span>Dhanbad, Jharkhand, India</span>
                </div>
            </div>
            <div class="home-contact-btns">
                <a href="contact.php" class="btn-primary">Contact Us</a>
                <a href="https://wa.me/919931228583" target="_blank" class="btn-whatsapp">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    WhatsApp Us
                </a>
            </div>
        </div>
    </div>
</section>

<!-- CTA BANNER -->
<section class="home-cta">
    <div class="home-cta-inner">
        <h2>Ready to Find Your Life Partner?</h2>
        <p>Join VivahSangam Today — Free, Trusted, Verified.</p>
        <a href="register.php" class="btn-primary btn-cta-lg">Create Free Profile</a>
    </div>
</section>

<!-- Install Popup -->
<div class="install-popup" id="installPopup">
    <p>Install VivahSangam App for Better Experience</p>
    <button onclick="closePopup()">Close</button>
</div>

<?php include 'includes/footer.php'; ?>

<?php
$pageTitle = "Home";
require_once 'config/database.php';
include 'includes/header.php';
?>

<!-- HERO SECTION -->
<div style="background:linear-gradient(135deg,#667eea,#764ba2); color:#fff; padding:100px 20px; text-align:center;">

    <div style="max-width:1200px; margin:0 auto;">
        <h1 style="font-size:42px; margin-bottom:15px;">
            Welcome to Migrant Workers Hub
        </h1>

        <p style="font-size:18px; margin-bottom:25px;">
            Your trusted resource for rights, support, and community
        </p>

        <?php if (!isLoggedIn()): ?>
            <div style="display:flex; gap:15px; justify-content:center; flex-wrap:wrap;">
                
                <a href="register.php"
                   style="padding:12px 25px; background:#4a90e2; color:#fff; border-radius:6px; text-decoration:none; transition:0.3s;"
                   onmouseover="this.style.background='#357abd'"
                   onmouseout="this.style.background='#4a90e2'">
                   Join Our Community
                </a>

                <a href="pages/rights.php"
                   style="padding:12px 25px; border:2px solid #fff; color:#fff; border-radius:6px; text-decoration:none; transition:0.3s;"
                   onmouseover="this.style.background='#fff'; this.style.color='#4a90e2'"
                   onmouseout="this.style.background='transparent'; this.style.color='#fff'">
                   Know Your Rights
                </a>

            </div>
        <?php endif; ?>
    </div>
</div>

<!-- FEATURES SECTION -->
<div style="padding:70px 20px; background:#fff;">

    <div style="max-width:1200px; margin:0 auto;">

        <h2 style="text-align:center; margin-bottom:40px; font-size:32px; color:#333;">
            How We Can Help
        </h2>

        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px,1fr)); gap:25px;">

            <!-- CARD -->
            <div style="text-align:center; padding:30px 20px; background:#f8f9fa; border-radius:10px; transition:0.3s;"
                 onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 5px 20px rgba(0,0,0,0.1)'"
                 onmouseout="this.style.transform='none'; this.style.boxShadow='none'">

                <i class="fas fa-gavel" style="font-size:40px; color:#4a90e2; margin-bottom:15px;"></i>
                <h3 style="margin-bottom:10px;">Legal Rights</h3>
                <p style="color:#666;">Know your rights as a migrant worker. Access legal resources and guidance.</p>

                <a href="pages/rights.php"
                   style="display:inline-block; margin-top:10px; color:#4a90e2; text-decoration:none; font-weight:500;">
                   Learn More →
                </a>
            </div>

            <div style="text-align:center; padding:30px 20px; background:#f8f9fa; border-radius:10px; transition:0.3s;"
                 onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 5px 20px rgba(0,0,0,0.1)'"
                 onmouseout="this.style.transform='none'; this.style.boxShadow='none'">

                <i class="fas fa-briefcase" style="font-size:40px; color:#4a90e2; margin-bottom:15px;"></i>
                <h3 style="margin-bottom:10px;">Job Opportunities</h3>
                <p style="color:#666;">Find ethical employers and job opportunities that respect your rights.</p>

                <a href="pages/jobs.php"
                   style="display:inline-block; margin-top:10px; color:#4a90e2; text-decoration:none; font-weight:500;">
                   Find Jobs →
                </a>
            </div>

            <div style="text-align:center; padding:30px 20px; background:#f8f9fa; border-radius:10px; transition:0.3s;"
                 onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 5px 20px rgba(0,0,0,0.1)'"
                 onmouseout="this.style.transform='none'; this.style.boxShadow='none'">

                <i class="fas fa-hand-holding-heart" style="font-size:40px; color:#4a90e2; margin-bottom:15px;"></i>
                <h3 style="margin-bottom:10px;">Support Services</h3>
                <p style="color:#666;">24/7 helpline, counseling, and emergency assistance when you need it.</p>

                <a href="pages/help.php"
                   style="display:inline-block; margin-top:10px; color:#4a90e2; text-decoration:none; font-weight:500;">
                   Get Support →
                </a>
            </div>

            <div style="text-align:center; padding:30px 20px; background:#f8f9fa; border-radius:10px; transition:0.3s;"
                 onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 5px 20px rgba(0,0,0,0.1)'"
                 onmouseout="this.style.transform='none'; this.style.boxShadow='none'">

                <i class="fas fa-users" style="font-size:40px; color:#4a90e2; margin-bottom:15px;"></i>
                <h3 style="margin-bottom:10px;">Community Stories</h3>
                <p style="color:#666;">Read inspiring stories from fellow migrant workers and share your own.</p>

                <a href="pages/stories.php"
                   style="display:inline-block; margin-top:10px; color:#4a90e2; text-decoration:none; font-weight:500;">
                   Read Stories →
                </a>
            </div>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
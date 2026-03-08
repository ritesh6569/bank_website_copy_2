<?php
/**
 * About Us - Shri Shantappanna Miraji Urban Co-op. Bank Ltd.
 */
$page_title = 'About Us | Miraji Bank';
$current_page = 'about';

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/data-fetcher.php';
include __DIR__ . '/../includes/notices-fetcher.php';

$leadership = $data_fetcher->getLeadership();
$board      = $data_fetcher->getBoardOfDirectors();
$bom        = $data_fetcher->getBoardOfManagement();
$notices    = getActiveNotices();
?>

<!-- ══ PAGE HEADER ══ -->
<section style="background:linear-gradient(160deg,#0A1628 0%,#1E3A6E 100%);padding:4.5rem 0 3.5rem;position:relative;overflow:hidden;">
    <div style="position:absolute;right:-80px;top:-80px;width:360px;height:360px;border-radius:50%;border:1px solid rgba(212,160,23,0.1);pointer-events:none;"></div>
    <div style="position:absolute;right:40px;top:40px;width:180px;height:180px;border-radius:50%;border:1px solid rgba(212,160,23,0.07);pointer-events:none;"></div>
    <div class="container-lg" style="position:relative;z-index:1;">
        <nav aria-label="breadcrumb" style="margin-bottom:1rem;">
            <ol class="breadcrumb mb-0" style="background:none;padding:0;">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>" style="color:rgba(255,255,255,0.55);text-decoration:none;font-size:0.8rem;">Home</a></li>
                <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.85);font-size:0.8rem;">About Us</li>
            </ol>
        </nav>
        <div style="display:inline-block;background:rgba(212,160,23,0.15);border:1px solid rgba(212,160,23,0.3);color:#D4A017;font-size:0.7rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;padding:0.3rem 0.9rem;border-radius:20px;margin-bottom:1rem;">Who We Are</div>
        <h1 style="font-size:clamp(1.8rem,4vw,2.8rem);font-weight:800;color:#fff;line-height:1.2;margin-bottom:0.75rem;">
            Shri Shantappanna Miraji<br><span style="color:#D4A017;">Urban Co-op. Bank Ltd.</span>
        </h1>
        <p style="color:rgba(255,255,255,0.65);font-size:0.97rem;max-width:550px;line-height:1.75;margin:0;">
            Chikodi, Belagavi Karnataka — Built on honest effort and abounding faith, serving the community since <strong style="color:#fff;">1961</strong>.
        </p>
    </div>
</section>

<!-- ══ KEY STATS BAR ══ -->
<div style="background:#D4A017;">
    <div class="container-lg">
        <div class="row g-0 text-center" style="border-collapse:collapse;">
            <?php foreach([['65+','Years of Trust'],['14','Branch Offices'],['A Grade','RBI Audit 2024-25'],['Rs.5 Lakh','DICGC Insurance'],['1961','Founded']] as $st): ?>
            <div class="col" style="padding:1rem 0.5rem;border-right:1px solid rgba(10,22,40,0.12);">
                <div style="font-size:1.3rem;font-weight:800;color:#0A1628;line-height:1;"><?php echo $st[0]; ?></div>
                <div style="font-size:0.7rem;font-weight:600;color:rgba(10,22,40,0.65);margin-top:3px;text-transform:uppercase;letter-spacing:0.05em;"><?php echo $st[1]; ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>


<!-- ══ THE BANK ══ -->
<section style="background:#fff;padding:5rem 0;" id="the-bank">
    <div class="container-lg">
        <div class="row g-5">
            <div class="col-lg-7">
                <span style="display:inline-block;background:#E8EDF6;color:#1E3A6E;font-size:0.7rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;padding:0.3rem 0.9rem;border-radius:20px;margin-bottom:1rem;">The Bank</span>
                <h2 style="font-size:1.9rem;font-weight:800;color:#0A1628;margin-bottom:1.25rem;line-height:1.25;">The Zeal and Vision</h2>
                <p style="color:#4A5568;line-height:1.85;font-size:0.95rem;margin-bottom:1rem;">
                    It was owing to the abounding zeal and vision of our Founder Shri Shantappanna Miraji — realizing the need of Banking service to the local area and surrounding Rural area — that the Bank achieved commendable faith with honest effort.
                </p>
                <div style="border-left:4px solid #D4A017;padding:1rem 1.5rem;background:#F4F6FA;border-radius:0 12px 12px 0;margin:1.75rem 0;">
                    <h6 style="color:#0A1628;font-weight:700;margin-bottom:0.5rem;">Our Mission</h6>
                    <p style="color:#4A5568;line-height:1.8;font-size:0.9rem;margin:0;">
                        To help customers achieve economic success and financial security, thereby building vibrant and prosperous communities, sustained by values of integrity and good governance.
                    </p>
                </div>
                <p style="color:#4A5568;line-height:1.85;font-size:0.95rem;margin-bottom:1rem;">
                    Bank has continued to register steady growth in business and earnings. The management realized the vital need to extend its area of operation so as to carry Banking business across the whole district.
                </p>
            </div>
            <div class="col-lg-5">
                <div style="display:flex;flex-direction:column;gap:1rem;">
                    <?php foreach([
                        ['fa-bullseye','#1E3A6E','Our Vision','Help customers achieve economic success and financial security through integrity and good governance.'],
                        ['fa-calendar-check','#D4A017','Founded 1961','Established in Chikodi, Belagavi, Karnataka. Over 65 years of trusted community banking.'],
                        ['fa-map-marker-alt','#0A1628','Head Office','944-945, Guruwar Peth Chikodi, Belagavi, Karnataka 591201'],
                        ['fa-shield-alt','#1E3A6E','RBI Regulated','Fully regulated by the Reserve Bank of India. Deposits insured under DICGC up to Rs.5 Lakh.'],
                    ] as $card): ?>
                    <div style="background:#F4F6FA;border:1px solid #E8EDF6;border-radius:14px;padding:1.25rem;display:flex;align-items:flex-start;gap:1rem;">
                        <div style="width:42px;height:42px;border-radius:10px;background:<?php echo $card[1]; ?>;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fas <?php echo $card[0]; ?>" style="color:#D4A017;font-size:0.95rem;"></i>
                        </div>
                        <div>
                            <h6 style="font-weight:700;color:#0A1628;margin-bottom:0.3rem;font-size:0.88rem;"><?php echo $card[2]; ?></h6>
                            <p style="color:#64748B;font-size:0.82rem;line-height:1.6;margin:0;"><?php echo $card[3]; ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ══ FOUNDER – Timeline-style ══ -->
<section style="background:#F4F6FA;padding:5rem 0;" id="our-founder">
    <div class="container-lg">
        <div class="text-center mb-5">
            <span style="display:inline-block;background:#E8EDF6;color:#1E3A6E;font-size:0.7rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;padding:0.3rem 0.9rem;border-radius:20px;margin-bottom:0.75rem;">Legacy</span>
            <h2 style="font-size:1.9rem;font-weight:800;color:#0A1628;margin:0;">Our Founder</h2>
        </div>
        <div style="max-width:820px;margin:0 auto;">
            <!-- Name banner -->
            <div style="background:linear-gradient(135deg,#0A1628,#1E3A6E);border-radius:20px;padding:2rem 2.5rem;margin-bottom:2rem;display:flex;align-items:center;gap:2rem;flex-wrap:wrap;">
                <div style="width:80px;height:80px;border-radius:50%;background:rgba(212,160,23,0.2);border:3px solid rgba(212,160,23,0.4);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="fas fa-user-circle" style="font-size:3rem;color:rgba(212,160,23,0.7);"></i>
                </div>
                <div>
                    <h3 style="color:#fff;font-weight:800;margin-bottom:0.25rem;">Late Shri Shantappanna Miraji</h3>
                    <span style="background:rgba(212,160,23,0.2);border:1px solid rgba(212,160,23,0.4);color:#D4A017;font-size:0.78rem;font-weight:700;padding:0.25rem 0.85rem;border-radius:20px;">Founder – 1961 · "Pratham Sahakara Ratna"</span>
                </div>
            </div>
            <!-- Story blocks -->
            <div style="display:flex;flex-direction:column;gap:1.25rem;">
                <?php foreach([
                    ['1961','A leading Co-operative Bank of the Belagavi district was founded by visionary Shri Shantappanna Miraji to cater to the Banking needs of a common man. He was a true co-operator who established and developed the Bank on true co-operative principles.'],
                    ['Financial Inclusion','He had done the so-called "Financial Inclusion" 61 years back by opening branches in Rural areas with less than 1000 population — the first to open a Branch at Belagavi when others doubted.'],
                    ['Values','He is one of the most uncommon leaders who never added a single penny to his wealth, but spent almost all his resources for the growth of society by establishing co-operative, educational, social and charitable institutions.'],
                ] as $block): ?>
                <div style="background:#fff;border-radius:14px;padding:1.5rem;display:flex;gap:1.25rem;align-items:flex-start;border:1px solid #E8EDF6;">
                    <div style="background:#0A1628;color:#D4A017;font-size:0.72rem;font-weight:800;padding:0.4rem 0.7rem;border-radius:8px;white-space:nowrap;flex-shrink:0;letter-spacing:0.03em;"><?php echo $block[0]; ?></div>
                    <p style="color:#4A5568;font-size:0.92rem;line-height:1.8;margin:0;"><?php echo $block[1]; ?></p>
                </div>
                <?php endforeach; ?>
            </div>
            <div style="background:linear-gradient(135deg,#0A1628,#1E3A6E);border-radius:14px;padding:1.5rem 2rem;margin-top:1.5rem;">
                <p style="color:rgba(255,255,255,0.9);font-size:1rem;font-style:italic;margin:0;line-height:1.75;text-align:center;">
                    "So he always deserves to be the Fore Father of many values essential for social life."
                </p>
            </div>
        </div>
    </div>
</section>


<!-- ══ CHAIRMAN ══ -->
<section style="background:#fff;padding:5rem 0;" id="chairman">
    <div class="container-lg">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <div style="background:linear-gradient(160deg,#0A1628,#1E3A6E);border-radius:20px;padding:3rem 2rem;text-align:center;">
                    <div style="width:100px;height:100px;border-radius:50%;background:rgba(212,160,23,0.15);border:3px solid rgba(212,160,23,0.3);display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;">
                        <i class="fas fa-user-tie" style="font-size:3rem;color:rgba(212,160,23,0.7);"></i>
                    </div>
                    <h3 style="color:#fff;font-weight:800;font-size:1.2rem;margin-bottom:0.5rem;">Mr. Mahantesh Gangadhar Bhate</h3>
                    <span style="background:rgba(212,160,23,0.15);border:1px solid rgba(212,160,23,0.3);color:#D4A017;font-size:0.75rem;font-weight:700;padding:0.3rem 1rem;border-radius:20px;display:inline-block;margin-bottom:0.75rem;">Chairman</span>
                    <p style="color:rgba(255,255,255,0.6);font-size:0.85rem;margin:0;">
                        <i class="fas fa-phone me-1" style="color:#D4A017;"></i>9448349272
                    </p>
                </div>
            </div>
            <div class="col-lg-7">
                <span style="display:inline-block;background:#E8EDF6;color:#1E3A6E;font-size:0.7rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;padding:0.3rem 0.9rem;border-radius:20px;margin-bottom:1rem;">Chairman's Message</span>
                <h2 style="font-size:1.9rem;font-weight:800;color:#0A1628;margin-bottom:1rem;line-height:1.25;">We listen, while our<br><span style="color:#D4A017;">Balance Sheet talks!</span></h2>
                <p style="color:#4A5568;line-height:1.85;font-size:0.95rem;margin-bottom:1.75rem;">
                    We ended year <strong>2024-2025</strong> on a success note, with <strong>"A" grade in Audit remarks</strong>. It is indeed a proud moment — soon we will announce our AGM-2024-25 dates. Download our Financial Statements from the Media page.
                </p>
                <div class="row g-3">
                    <?php foreach([
                        ['fa-check-circle','#1E3A6E','"A" Grade Audit 2024-25','Strong financial health'],
                        ['fa-university','#D4A017','Full Banking Services','Deposits, loans &amp; transfers'],
                        ['fa-percent','#0A1628','Attractive Interest Rates','Best rates for members'],
                        ['fa-map-marker-alt','#1E3A6E','14 Branch Network','Belagavi district-wide'],
                    ] as $cs): ?>
                    <div class="col-sm-6">
                        <div style="background:#F4F6FA;border:1px solid #E8EDF6;border-radius:12px;padding:1rem 1.25rem;display:flex;align-items:flex-start;gap:0.85rem;">
                            <div style="width:38px;height:38px;border-radius:9px;background:<?php echo $cs[1]; ?>;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="fas <?php echo $cs[0]; ?>" style="color:#D4A017;font-size:0.85rem;"></i>
                            </div>
                            <div>
                                <div style="font-weight:700;color:#0A1628;font-size:0.85rem;"><?php echo $cs[2]; ?></div>
                                <div style="color:#64748B;font-size:0.75rem;margin-top:2px;"><?php echo $cs[3]; ?></div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ══ BOARD OF DIRECTORS ══ -->
<section style="background:#F4F6FA;padding:5rem 0;" id="board-of-directors">
    <div class="container-lg">
        <div class="text-center mb-5">
            <span style="display:inline-block;background:#E8EDF6;color:#1E3A6E;font-size:0.7rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;padding:0.3rem 0.9rem;border-radius:20px;margin-bottom:0.75rem;">Governance</span>
            <h2 style="font-size:1.9rem;font-weight:800;color:#0A1628;margin-bottom:0.5rem;">Board of Directors</h2>
            <p style="color:#64748B;font-size:0.93rem;max-width:480px;margin:0 auto;">Experienced professionals guiding the bank's vision and long-term strategy.</p>
        </div>
        <div class="row g-3">
            <?php foreach ($board as $director): ?>
            <div class="col-md-6 col-xl-4">
                <div style="background:#fff;border-radius:14px;padding:1.25rem 1.5rem;display:flex;align-items:center;gap:1rem;border:1px solid #E8EDF6;transition:box-shadow 0.2s,transform 0.2s;" onmouseover="this.style.boxShadow='0 8px 24px rgba(10,22,40,0.09)';this.style.transform='translateY(-2px)'" onmouseout="this.style.boxShadow='none';this.style.transform='none'">
                    <div style="width:50px;height:50px;border-radius:50%;background:linear-gradient(135deg,#0A1628,#1E3A6E);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas fa-user" style="color:rgba(212,160,23,0.75);font-size:1.2rem;"></i>
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div style="font-weight:700;color:#0A1628;font-size:0.9rem;margin-bottom:0.15rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?php echo htmlspecialchars($director['name']); ?></div>
                        <span style="background:#E8EDF6;color:#1E3A6E;font-size:0.7rem;font-weight:600;padding:0.15rem 0.5rem;border-radius:20px;"><?php echo htmlspecialchars($director['position']); ?></span>
                        <?php if(!empty($director['phone'])): ?>
                        <div style="margin-top:0.3rem;">
                            <a href="tel:<?php echo htmlspecialchars($director['phone']); ?>" style="color:#64748B;font-size:0.75rem;text-decoration:none;">
                                <i class="fas fa-phone me-1" style="color:#D4A017;font-size:0.65rem;"></i><?php echo htmlspecialchars($director['phone']); ?>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<!-- ══ BOARD OF MANAGEMENT ══ -->
<section style="background:#fff;padding:5rem 0;" id="board-of-management">
    <div class="container-lg">
        <div class="text-center mb-5">
            <span style="display:inline-block;background:#E8EDF6;color:#1E3A6E;font-size:0.7rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;padding:0.3rem 0.9rem;border-radius:20px;margin-bottom:0.75rem;">Management</span>
            <h2 style="font-size:1.9rem;font-weight:800;color:#0A1628;margin-bottom:0.5rem;">Board of Management</h2>
            <p style="color:#64748B;font-size:0.93rem;max-width:480px;margin:0 auto;">The committee steering day-to-day operations of the bank.</p>
        </div>
        <div class="row g-4 justify-content-center">
            <?php foreach ($bom as $member): ?>
            <div class="col-md-6 col-lg-4">
                <div style="background:#F4F6FA;border:1px solid #E8EDF6;border-top:4px solid #D4A017;border-radius:14px;padding:2rem 1.5rem;text-align:center;height:100%;transition:box-shadow 0.2s;" onmouseover="this.style.boxShadow='0 8px 24px rgba(10,22,40,0.09)'" onmouseout="this.style.boxShadow='none'">
                    <div style="width:68px;height:68px;border-radius:50%;background:linear-gradient(135deg,#1E3A6E,#0A1628);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;border:3px solid #fff;box-shadow:0 4px 14px rgba(10,22,40,0.15);">
                        <i class="fas fa-user-tie" style="color:rgba(212,160,23,0.7);font-size:1.5rem;"></i>
                    </div>
                    <h6 style="font-weight:700;color:#0A1628;margin-bottom:0.3rem;font-size:0.92rem;"><?php echo htmlspecialchars($member['name']); ?></h6>
                    <span style="display:inline-block;background:#E8EDF6;color:#1E3A6E;font-size:0.72rem;font-weight:600;padding:0.2rem 0.65rem;border-radius:20px;margin-bottom:0.5rem;"><?php echo htmlspecialchars($member['position']); ?></span>
                    <?php if(!empty($member['phone'])): ?>
                    <p style="margin:0;">
                        <a href="tel:<?php echo htmlspecialchars($member['phone']); ?>" style="color:#64748B;font-size:0.78rem;text-decoration:none;">
                            <i class="fas fa-phone me-1" style="color:#D4A017;font-size:0.7rem;"></i><?php echo htmlspecialchars($member['phone']); ?>
                        </a>
                    </p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<!-- ══ GENERAL MANAGER ══ -->
<section style="background:#0A1628;padding:5rem 0;" id="general-manager">
    <div class="container-lg">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.1);border-radius:20px;padding:3rem 2rem;text-align:center;">
                    <div style="width:100px;height:100px;border-radius:50%;background:rgba(212,160,23,0.12);border:3px solid rgba(212,160,23,0.3);display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;">
                        <i class="fas fa-user-tie" style="font-size:3rem;color:rgba(212,160,23,0.7);"></i>
                    </div>
                    <h3 style="color:#fff;font-weight:800;font-size:1.2rem;margin-bottom:0.5rem;">Mr. Rajendra S Vandure</h3>
                    <span style="background:rgba(212,160,23,0.15);border:1px solid rgba(212,160,23,0.3);color:#D4A017;font-size:0.75rem;font-weight:700;padding:0.3rem 1rem;border-radius:20px;display:inline-block;">General Manager</span>
                </div>
            </div>
            <div class="col-lg-7">
                <span style="display:inline-block;background:rgba(212,160,23,0.15);border:1px solid rgba(212,160,23,0.3);color:#D4A017;font-size:0.7rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;padding:0.3rem 0.9rem;border-radius:20px;margin-bottom:1rem;">General Manager's Message</span>
                <h2 style="font-size:1.9rem;font-weight:800;color:#fff;margin-bottom:1.25rem;line-height:1.25;">
                    Welcome, <span style="color:#D4A017;">dear customers!</span>
                </h2>
                <div style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);border-radius:14px;padding:1.5rem;margin-bottom:1.5rem;">
                    <p style="color:rgba(255,255,255,0.82);line-height:1.85;font-size:0.95rem;margin:0;">
                        I am excited to welcome you all to our Bank. I guarantee a realm of services to your complete Banking needs. Here I am always ready to help you. Reach me for any query — I will be happy to address them.
                    </p>
                </div>
                <div style="display:flex;flex-wrap:wrap;gap:0.75rem;margin-bottom:2rem;">
                    <?php foreach(['Open to all enquiries','Customer-first approach','Transparent operations'] as $tag): ?>
                    <span style="background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.12);border-radius:8px;padding:0.55rem 1rem;display:inline-flex;align-items:center;gap:0.5rem;">
                        <i class="fas fa-check" style="color:#D4A017;font-size:0.7rem;"></i>
                        <span style="color:#fff;font-size:0.83rem;font-weight:600;"><?php echo $tag; ?></span>
                    </span>
                    <?php endforeach; ?>
                </div>
                <a href="<?php echo SITE_URL; ?>pages/contact.php" style="display:inline-flex;align-items:center;gap:0.5rem;background:#D4A017;color:#0A1628;padding:0.8rem 1.75rem;border-radius:8px;font-weight:700;font-size:0.9rem;text-decoration:none;" onmouseover="this.style.background='#E6B220'" onmouseout="this.style.background='#D4A017'">
                    <i class="fas fa-envelope"></i> Get In Touch
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ══ STICKY SUB-NAV JS ══ -->
<script>
(function(){
    var sections=['the-bank','our-founder','chairman','board-of-directors','board-of-management','general-manager'];
    function setScrollMargins(){
        var nb=document.querySelector('.navbar');
        if(!nb) return;
        sections.forEach(function(id){
            var el=document.getElementById(id);
            if(el) el.style.scrollMarginTop=(nb.offsetHeight+16)+'px';
        });
    }
    window.addEventListener('load',setScrollMargins);
    window.addEventListener('resize',setScrollMargins);
})();
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>

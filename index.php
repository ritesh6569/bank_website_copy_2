<?php
/**
 * Home Page - Shri Shantappanna Miraji Urban Co-op. Bank Ltd.
 */
$page_title = 'Home | Miraji Bank – Trusted Since 1961';
$current_page = 'home';

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/data-fetcher.php';
include __DIR__ . '/includes/notices-fetcher.php';

$notices   = getActiveNotices();
$offers    = $data_fetcher->getOffers();
$downloads = $data_fetcher->getDownloads();
$gallery   = $data_fetcher->getGallery();
?>

<!-- ══════════════════════════════════════════════════════
     HERO – Full-width Navy gradient, left-aligned
     ══════════════════════════════════════════════════════ -->
<section style="background:linear-gradient(160deg,#0A1628 0%,#1E3A6E 65%,#0A1628 100%);min-height:88vh;display:flex;align-items:center;position:relative;overflow:hidden;padding:6rem 0 4rem;">
    <div style="position:absolute;top:0;left:0;width:100%;height:100%;pointer-events:none;overflow:hidden;">
        <div style="position:absolute;top:-120px;right:-120px;width:520px;height:520px;border-radius:50%;border:1px solid rgba(212,160,23,0.08);"></div>
        <div style="position:absolute;top:-60px;right:-60px;width:350px;height:350px;border-radius:50%;border:1px solid rgba(212,160,23,0.06);"></div>
        <div style="position:absolute;bottom:-80px;left:5%;width:280px;height:280px;border-radius:50%;background:rgba(212,160,23,0.04);"></div>
        <div style="position:absolute;top:0;right:28%;width:2px;height:100%;background:linear-gradient(to bottom,transparent,rgba(212,160,23,0.12),transparent);"></div>
    </div>
    <div class="container-lg" style="position:relative;z-index:2;">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <div style="display:inline-flex;align-items:center;gap:0.5rem;background:rgba(212,160,23,0.12);border:1px solid rgba(212,160,23,0.3);padding:0.35rem 1rem;border-radius:30px;margin-bottom:1.5rem;">
                    <span style="width:6px;height:6px;border-radius:50%;background:#D4A017;display:inline-block;"></span>
                    <span style="color:#D4A017;font-size:0.72rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;">Trusted Since 1961 · Chikodi, Belagavi</span>
                </div>
                <h1 style="font-size:clamp(2rem,5vw,3.2rem);font-weight:800;color:#fff;line-height:1.15;margin-bottom:1.25rem;">
                    Banking Built on<br><span style="color:#D4A017;">Honesty &amp; Faith</span>
                </h1>
                <p style="color:rgba(255,255,255,0.68);font-size:1.05rem;line-height:1.8;max-width:500px;margin-bottom:2rem;">
                    Shri Shantappanna Miraji Urban Co-op. Bank — 65+ years of serving the community with competitive rates, DICGC-insured deposits, and member-first banking.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?php echo SITE_URL; ?>pages/deposits.php" style="display:inline-flex;align-items:center;gap:0.5rem;background:#D4A017;color:#0A1628;padding:0.85rem 1.75rem;border-radius:8px;font-weight:700;font-size:0.9rem;text-decoration:none;" onmouseover="this.style.background='#E6B220'" onmouseout="this.style.background='#D4A017'">
                        <i class="fas fa-piggy-bank"></i> Open an Account
                    </a>
                    <a href="<?php echo SITE_URL; ?>pages/loans.php" style="display:inline-flex;align-items:center;gap:0.5rem;background:transparent;color:#fff;padding:0.85rem 1.75rem;border-radius:8px;font-weight:700;font-size:0.9rem;text-decoration:none;border:2px solid rgba(255,255,255,0.3);" onmouseover="this.style.borderColor='#D4A017';this.style.color='#D4A017'" onmouseout="this.style.borderColor='rgba(255,255,255,0.3)';this.style.color='#fff'">
                        <i class="fas fa-hand-holding-usd"></i> Apply for Loan
                    </a>
                </div>
                <div style="display:flex;flex-wrap:wrap;gap:1.5rem;margin-top:3rem;padding-top:2rem;border-top:1px solid rgba(255,255,255,0.1);">
                    <?php foreach([['65+','Years of Service'],['Rs.5L','DICGC Cover'],['8.50%','Best FD Rate'],['1961','Est. Year']] as $s): ?>
                    <div>
                        <div style="font-size:1.4rem;font-weight:800;color:#D4A017;"><?php echo $s[0]; ?></div>
                        <div style="font-size:0.72rem;color:rgba(255,255,255,0.5);font-weight:500;margin-top:1px;"><?php echo $s[1]; ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                    <?php
                    $heroCards = [
                        ['fa-shield-alt','DICGC Insured','Deposits insured up to Rs.5 lakh per depositor'],
                        ['fa-percentage','Up to 8.50% p.a.','Highest returns on Fixed Deposits'],
                        ['fa-bolt','Quick Disbursal','Same-day gold loan processing'],
                        ['fa-award','"A" Grade Audit','Rated A in RBI audit 2024-25'],
                        ['fa-map-marker-alt','14 Branches','Across Belagavi district'],
                        ['fa-mobile-alt','RTGS / NEFT','Free electronic fund transfers'],
                    ];
                    foreach($heroCards as $i => $hc):
                    ?>
                    <div style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);border-radius:14px;padding:1.25rem;<?php echo $i===0?'grid-column:span 2;display:flex;gap:1rem;align-items:center;':''; ?>">
                        <div style="width:44px;height:44px;min-width:44px;border-radius:10px;background:rgba(212,160,23,0.15);border:1px solid rgba(212,160,23,0.25);display:flex;align-items:center;justify-content:center;">
                            <i class="fas <?php echo $hc[0]; ?>" style="color:#D4A017;font-size:1rem;"></i>
                        </div>
                        <div style="<?php echo $i===0?'':'margin-top:0.75rem;'; ?>">
                            <div style="color:#fff;font-weight:700;font-size:0.88rem;"><?php echo $hc[1]; ?></div>
                            <div style="color:rgba(255,255,255,0.5);font-size:0.75rem;margin-top:2px;line-height:1.4;"><?php echo $hc[2]; ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ══ QUICK SERVICES ══ -->
<section style="background:#F4F6FA;padding:4rem 0;">
    <div class="container-lg">
        <div class="text-center mb-4">
            <span style="display:inline-block;background:#E8EDF6;color:#1E3A6E;font-size:0.7rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;padding:0.3rem 0.9rem;border-radius:20px;margin-bottom:0.75rem;">What We Offer</span>
            <h2 style="font-size:1.75rem;font-weight:800;color:#0A1628;margin:0;">Banking at Your Fingertips</h2>
        </div>
        <div class="row g-3 row-cols-2 row-cols-sm-4 row-cols-lg-8 justify-content-center">
            <?php
            $qsItems = [
                ['fa-piggy-bank',   'Savings',      'pages/deposits.php#savings'],
                ['fa-lock',         'Fixed Deposit','pages/deposits.php#fixed'],
                ['fa-calendar-alt', 'RD',           'pages/deposits.php#recurring'],
                ['fa-home',         'Home Loan',    'pages/loans.php#housing'],
                ['fa-coins',        'Gold Loan',    'pages/loans.php#gold'],
                ['fa-car',          'Vehicle Loan', 'pages/loans.php#vehicle'],
                ['fa-exchange-alt', 'RTGS / NEFT',  'pages/services.php#rtgs'],
                ['fa-receipt',      'Pay Order',    'pages/services.php#payorder'],
            ];
            foreach($qsItems as $qi):
            ?>
            <div class="col">
                <a href="<?php echo SITE_URL . $qi[2]; ?>" style="display:flex;flex-direction:column;align-items:center;gap:0.6rem;padding:1.25rem 0.5rem;background:#fff;border-radius:14px;text-decoration:none;border:1px solid #E8EDF6;transition:all 0.2s;" onmouseover="this.style.boxShadow='0 8px 24px rgba(10,22,40,0.1)';this.style.borderColor='#D4A017';this.style.transform='translateY(-2px)'" onmouseout="this.style.boxShadow='none';this.style.borderColor='#E8EDF6';this.style.transform='none'">
                    <div style="width:46px;height:46px;border-radius:11px;background:#0A1628;display:flex;align-items:center;justify-content:center;">
                        <i class="fas <?php echo $qi[0]; ?>" style="color:#D4A017;font-size:1rem;"></i>
                    </div>
                    <span style="color:#0A1628;font-size:0.78rem;font-weight:700;text-align:center;line-height:1.3;"><?php echo $qi[1]; ?></span>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<!-- ══ ABOUT ══ -->
<section style="padding:5rem 0;background:#fff;">
    <div class="container-lg">
        <div class="row g-0 align-items-stretch" style="border-radius:20px;overflow:hidden;box-shadow:0 4px 40px rgba(10,22,40,0.08);">
            <div class="col-lg-4 d-none d-lg-flex flex-column justify-content-center align-items-center text-center p-5" style="background:linear-gradient(160deg,#0A1628,#1E3A6E);">
                <div style="width:90px;height:90px;border-radius:50%;background:rgba(212,160,23,0.15);border:2px solid rgba(212,160,23,0.3);display:flex;align-items:center;justify-content:center;margin-bottom:1.5rem;">
                    <i class="fas fa-landmark" style="color:#D4A017;font-size:2rem;"></i>
                </div>
                <h3 style="color:#fff;font-weight:800;font-size:1.3rem;margin-bottom:0.5rem;">Est. 1961</h3>
                <p style="color:rgba(255,255,255,0.6);font-size:0.85rem;line-height:1.6;margin-bottom:2rem;">Shri Shantappanna Miraji Urban Co-op. Bank Ltd., Chikodi, Belagavi</p>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;width:100%;">
                    <?php foreach([['65+','Years'],['14','Branches'],['Rs.5L','Insured'],['A','Audit Grade']] as $as): ?>
                    <div style="background:rgba(255,255,255,0.07);border-radius:10px;padding:0.85rem 0.5rem;text-align:center;">
                        <div style="color:#D4A017;font-size:1.2rem;font-weight:800;"><?php echo $as[0]; ?></div>
                        <div style="color:rgba(255,255,255,0.5);font-size:0.7rem;margin-top:2px;"><?php echo $as[1]; ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-lg-8 p-4 p-lg-5" style="background:#fff;">
                <span style="display:inline-block;background:#E8EDF6;color:#1E3A6E;font-size:0.7rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;padding:0.3rem 0.9rem;border-radius:20px;margin-bottom:1rem;">About the Bank</span>
                <h2 style="font-size:1.8rem;font-weight:800;color:#0A1628;margin-bottom:1rem;line-height:1.25;">Honesty &amp; Faith — Our Founding Principles</h2>
                <p style="color:#4A5568;line-height:1.85;font-size:0.95rem;margin-bottom:1rem;">Founded in 1961 by visionary Shri Shantappanna Miraji, our bank is one of the most trusted Urban Co-operative Banks in Belagavi district, Karnataka — regulated by the Reserve Bank of India.</p>
                <p style="color:#4A5568;line-height:1.85;font-size:0.95rem;margin-bottom:1.5rem;">Rated "A" grade in audit, we provide full banking services — deposits, loans, RTGS/NEFT, and more — to individuals, businesses, and institutions.</p>
                <div style="display:flex;flex-direction:column;gap:0.65rem;margin-bottom:2rem;">
                    <?php foreach(['RBI Regulated &amp; DICGC Insured up to Rs.5 Lakh','Competitive interest rates on all deposit schemes','Quick loan processing — Gold loans disbursed same day','14 branch network across Belagavi district'] as $fi): ?>
                    <div style="display:flex;align-items:flex-start;gap:0.75rem;">
                        <div style="width:22px;height:22px;min-width:22px;border-radius:6px;background:#1E3A6E;display:flex;align-items:center;justify-content:center;margin-top:1px;">
                            <i class="fas fa-check" style="color:#D4A017;font-size:0.6rem;"></i>
                        </div>
                        <span style="color:#0A1628;font-size:0.88rem;font-weight:500;"><?php echo $fi; ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <a href="<?php echo SITE_URL; ?>pages/about.php" style="display:inline-flex;align-items:center;gap:0.5rem;background:#0A1628;color:#fff;padding:0.8rem 1.75rem;border-radius:8px;font-weight:700;font-size:0.88rem;text-decoration:none;" onmouseover="this.style.background='#1E3A6E'" onmouseout="this.style.background='#0A1628'">
                    <i class="fas fa-arrow-right"></i> Learn More About Us
                </a>
            </div>
        </div>
    </div>
</section>


<!-- ══ PRODUCTS / RATES ══ -->
<section style="background:#F4F6FA;padding:5rem 0;">
    <div class="container-lg">
        <div class="text-center mb-4">
            <span style="display:inline-block;background:#E8EDF6;color:#1E3A6E;font-size:0.7rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;padding:0.3rem 0.9rem;border-radius:20px;margin-bottom:0.75rem;">Interest Rates</span>
            <h2 style="font-size:1.75rem;font-weight:800;color:#0A1628;margin:0 0 0.5rem;">Competitive Rates for Members</h2>
            <p style="color:#64748B;font-size:0.93rem;">Earn more on deposits · Pay less on loans</p>
        </div>
        <div style="display:flex;justify-content:center;margin-bottom:2rem;">
            <div style="background:#fff;border:1px solid #E8EDF6;border-radius:50px;padding:4px;display:inline-flex;gap:4px;box-shadow:0 2px 12px rgba(10,22,40,0.06);">
                <button onclick="switchTab('deposits-tab','loans-tab',this,document.getElementById('btn-loans'))" id="btn-deposits" style="padding:0.5rem 1.5rem;border-radius:50px;border:none;font-size:0.85rem;font-weight:700;cursor:pointer;background:#0A1628;color:#fff;transition:all 0.2s;">Deposits</button>
                <button onclick="switchTab('loans-tab','deposits-tab',this,document.getElementById('btn-deposits'))" id="btn-loans" style="padding:0.5rem 1.5rem;border-radius:50px;border:none;font-size:0.85rem;font-weight:700;cursor:pointer;background:transparent;color:#64748B;transition:all 0.2s;">Loans</button>
            </div>
        </div>
        <div id="deposits-tab">
            <div class="row g-3">
                <?php foreach([['Savings (General)','3.00% p.a.'],['Savings (Senior Citizen)','3.50% p.a.'],['Fixed Deposit – 1 Year','7.50% p.a.'],['Fixed Deposit – 2 Years','8.00% p.a.'],['Fixed Deposit – 3 Years','8.50% p.a.'],['Recurring Deposit','7.00% p.a.'],['Kalyan Nidhi Certificate','8.25% p.a.'],['Pigmy Daily','7.50% p.a.']] as $dr): ?>
                <div class="col-md-6 col-lg-3">
                    <div style="background:#fff;border-radius:12px;padding:1.25rem;border:1px solid #E8EDF6;display:flex;justify-content:space-between;align-items:center;height:100%;">
                        <div style="display:flex;align-items:center;gap:0.65rem;"><div style="width:8px;height:8px;border-radius:50%;background:#D4A017;flex-shrink:0;"></div><span style="color:#0A1628;font-size:0.85rem;font-weight:600;"><?php echo $dr[0]; ?></span></div>
                        <span style="color:#1E3A6E;font-weight:800;font-size:0.88rem;white-space:nowrap;margin-left:0.5rem;"><?php echo $dr[1]; ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-3"><a href="<?php echo SITE_URL; ?>pages/deposits.php" style="color:#1E3A6E;font-size:0.85rem;font-weight:700;text-decoration:none;">View All Deposit Schemes <i class="fas fa-arrow-right ms-1"></i></a></div>
        </div>
        <div id="loans-tab" style="display:none;">
            <div class="row g-3">
                <?php foreach([['Gold Loan','9.00% p.a.'],['Personal / Surety','13.00% p.a.'],['Housing Loan','10.50% p.a.'],['Vehicle – 2 Wheeler','11.00% p.a.'],['Vehicle – 4 Wheeler','11.50% p.a.'],['Cash Credit / OD','14.00% p.a.'],['MSME / Industrial','12.00% p.a.'],['Pigmy Loan','15.00% p.a.']] as $lr): ?>
                <div class="col-md-6 col-lg-3">
                    <div style="background:#fff;border-radius:12px;padding:1.25rem;border:1px solid #E8EDF6;display:flex;justify-content:space-between;align-items:center;height:100%;">
                        <div style="display:flex;align-items:center;gap:0.65rem;"><div style="width:8px;height:8px;border-radius:50%;background:#D4A017;flex-shrink:0;"></div><span style="color:#0A1628;font-size:0.85rem;font-weight:600;"><?php echo $lr[0]; ?></span></div>
                        <span style="color:#1E3A6E;font-weight:800;font-size:0.88rem;white-space:nowrap;margin-left:0.5rem;"><?php echo $lr[1]; ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-3"><a href="<?php echo SITE_URL; ?>pages/loans.php" style="color:#1E3A6E;font-size:0.85rem;font-weight:700;text-decoration:none;">View All Loan Products <i class="fas fa-arrow-right ms-1"></i></a></div>
        </div>
    </div>
</section>
<script>
function switchTab(showId,hideId,activeBtn,inactiveBtn){
    document.getElementById(showId).style.display='block';
    document.getElementById(hideId).style.display='none';
    activeBtn.style.background='#0A1628'; activeBtn.style.color='#fff';
    inactiveBtn.style.background='transparent'; inactiveBtn.style.color='#64748B';
}
</script>


<!-- ══ NOTICES ══ -->
<?php if (!empty($notices)): ?>
<section style="background:#fff;padding:4.5rem 0;">
    <div class="container-lg">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span style="display:inline-block;background:#E8EDF6;color:#1E3A6E;font-size:0.7rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;padding:0.3rem 0.9rem;border-radius:20px;margin-bottom:0.6rem;">Latest</span>
                <h2 style="font-size:1.7rem;font-weight:800;color:#0A1628;margin:0;">Notices &amp; Updates</h2>
            </div>
        </div>
        <div class="row g-3">
        <?php foreach(array_slice($notices,0,6) as $notice): ?>
            <div class="col-md-6 col-lg-4">
                <div style="background:#F4F6FA;border-radius:14px;padding:1.5rem;height:100%;border-top:3px solid #D4A017;cursor:pointer;transition:box-shadow 0.2s,transform 0.2s;" onclick="document.getElementById('nm-<?php echo $notice['id']; ?>').style.display='flex'" onmouseover="this.style.boxShadow='0 8px 24px rgba(10,22,40,0.1)';this.style.transform='translateY(-2px)'" onmouseout="this.style.boxShadow='none';this.style.transform='none'">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:0.75rem;margin-bottom:0.75rem;">
                        <span style="background:#0A1628;color:#D4A017;font-size:0.7rem;font-weight:700;padding:0.25rem 0.65rem;border-radius:6px;white-space:nowrap;"><?php echo date('d M Y',strtotime($notice['created_at'])); ?></span>
                        <?php if(!empty($notice['is_urgent'])): ?><span style="background:#FEF3C7;color:#92400E;font-size:0.68rem;font-weight:700;padding:0.2rem 0.5rem;border-radius:20px;">Urgent</span><?php endif; ?>
                    </div>
                    <h6 style="font-weight:700;color:#0A1628;font-size:0.9rem;margin-bottom:0.5rem;line-height:1.4;"><?php echo htmlspecialchars($notice['title']); ?></h6>
                    <p style="color:#64748B;font-size:0.82rem;line-height:1.6;margin:0;"><?php echo htmlspecialchars(substr($notice['content'],0,100)); ?>...</p>
                </div>
                <div id="nm-<?php echo $notice['id']; ?>" style="display:none;position:fixed;inset:0;z-index:2000;background:rgba(10,22,40,0.7);align-items:center;justify-content:center;padding:1rem;" onclick="if(event.target===this)this.style.display='none'">
                    <div style="background:#fff;border-radius:16px;max-width:540px;width:100%;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,0.3);">
                        <div style="background:linear-gradient(135deg,#0A1628,#1E3A6E);padding:1.5rem 1.75rem;display:flex;justify-content:space-between;align-items:flex-start;">
                            <h5 style="color:#fff;margin:0;font-weight:700;line-height:1.4;font-size:1rem;"><?php echo htmlspecialchars($notice['title']); ?></h5>
                            <button onclick="this.closest('[id^=nm-]').style.display='none'" style="background:rgba(255,255,255,0.15);border:none;color:#fff;width:30px;height:30px;border-radius:50%;cursor:pointer;font-size:1rem;line-height:1;flex-shrink:0;margin-left:1rem;">&times;</button>
                        </div>
                        <div style="padding:1.5rem 1.75rem;">
                            <p style="color:#4A5568;line-height:1.8;font-size:0.93rem;margin:0;"><?php echo nl2br(htmlspecialchars($notice['content'])); ?></p>
                            <p style="color:#94A3B8;font-size:0.78rem;margin-top:1rem;margin-bottom:0;">Posted: <?php echo date('d F Y',strtotime($notice['created_at'])); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>


<!-- ══ OFFERS ══ -->
<?php if (!empty($offers)): ?>
<section style="background:#F4F6FA;padding:4.5rem 0;">
    <div class="container-lg">
        <div class="text-center mb-4">
            <span style="display:inline-block;background:#E8EDF6;color:#1E3A6E;font-size:0.7rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;padding:0.3rem 0.9rem;border-radius:20px;margin-bottom:0.6rem;">Special</span>
            <h2 style="font-size:1.7rem;font-weight:800;color:#0A1628;margin:0;">Current Offers</h2>
        </div>
        <div class="row g-4">
        <?php foreach(array_slice($offers,0,3) as $offer): ?>
            <div class="col-md-4">
                <div style="background:#fff;border-radius:16px;overflow:hidden;height:100%;border:1px solid #E8EDF6;transition:box-shadow 0.2s,transform 0.2s;" onmouseover="this.style.boxShadow='0 12px 32px rgba(10,22,40,0.12)';this.style.transform='translateY(-3px)'" onmouseout="this.style.boxShadow='none';this.style.transform='none'">
                    <div style="height:5px;background:linear-gradient(90deg,#D4A017,#1E3A6E);"></div>
                    <div style="padding:1.75rem;">
                        <div style="width:44px;height:44px;border-radius:10px;background:#E8EDF6;display:flex;align-items:center;justify-content:center;margin-bottom:1rem;">
                            <i class="fas fa-tag" style="color:#1E3A6E;font-size:1rem;"></i>
                        </div>
                        <h5 style="font-weight:700;color:#0A1628;font-size:1rem;margin-bottom:0.5rem;"><?php echo htmlspecialchars($offer['title'] ?? $offer['name'] ?? 'Special Offer'); ?></h5>
                        <p style="color:#64748B;font-size:0.84rem;line-height:1.7;margin:0;"><?php echo htmlspecialchars($offer['description'] ?? ''); ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>


<!-- ══ DOWNLOADS ══ -->
<?php if (!empty($downloads)): ?>
<section style="background:#fff;padding:4.5rem 0;">
    <div class="container-lg">
        <div class="mb-4">
            <span style="display:inline-block;background:#E8EDF6;color:#1E3A6E;font-size:0.7rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;padding:0.3rem 0.9rem;border-radius:20px;margin-bottom:0.6rem;">Resources</span>
            <h2 style="font-size:1.7rem;font-weight:800;color:#0A1628;margin:0;">Downloads</h2>
        </div>
        <div style="border:1px solid #E8EDF6;border-radius:16px;overflow:hidden;">
        <?php foreach(array_slice($downloads,0,5) as $i => $dl):
            $fname = $dl['file_name'] ?? $dl['filename'] ?? $dl['title'] ?? 'Download';
            $fpath = $dl['file_path'] ?? $dl['filepath'] ?? '';
        ?>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:1rem 1.5rem;<?php echo $i>0?'border-top:1px solid #E8EDF6;':''; ?>background:<?php echo $i%2===0?'#fff':'#F4F6FA'; ?>;">
                <div style="display:flex;align-items:center;gap:0.85rem;">
                    <div style="width:38px;height:38px;border-radius:8px;background:#1E3A6E;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas fa-file-pdf" style="color:#D4A017;font-size:0.9rem;"></i>
                    </div>
                    <span style="color:#0A1628;font-weight:600;font-size:0.88rem;"><?php echo htmlspecialchars($fname); ?></span>
                </div>
                <a href="<?php echo SITE_URL . 'uploads/downloads/' . htmlspecialchars(basename($fpath)); ?>" download style="display:inline-flex;align-items:center;gap:0.4rem;background:#0A1628;color:#fff;padding:0.45rem 1rem;border-radius:6px;font-size:0.78rem;font-weight:700;text-decoration:none;" onmouseover="this.style.background='#1E3A6E'" onmouseout="this.style.background='#0A1628'">
                    <i class="fas fa-download"></i> Download
                </a>
            </div>
        <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>


<!-- ══ GALLERY ══ -->
<?php if (!empty($gallery)): ?>
<section style="background:#F4F6FA;padding:4.5rem 0;">
    <div class="container-lg">
        <div class="text-center mb-4">
            <span style="display:inline-block;background:#E8EDF6;color:#1E3A6E;font-size:0.7rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;padding:0.3rem 0.9rem;border-radius:20px;margin-bottom:0.6rem;">Gallery</span>
            <h2 style="font-size:1.7rem;font-weight:800;color:#0A1628;margin:0;">Our Bank in Pictures</h2>
        </div>
        <div class="row g-3">
        <?php foreach(array_slice($gallery,0,8) as $img):
            $src = SITE_URL . 'uploads/gallery/' . htmlspecialchars(basename($img['image_path'] ?? $img['filename'] ?? ''));
        ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div style="border-radius:12px;overflow:hidden;aspect-ratio:4/3;position:relative;">
                    <img src="<?php echo $src; ?>" alt="<?php echo htmlspecialchars($img['title'] ?? 'Gallery'); ?>" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform 0.4s;" onmouseover="this.style.transform='scale(1.06)'" onmouseout="this.style.transform='scale(1)'">
                </div>
            </div>
        <?php endforeach; ?>
        </div>
        <div class="text-center mt-3">
            <a href="<?php echo SITE_URL; ?>pages/media.php" style="color:#1E3A6E;font-size:0.88rem;font-weight:700;text-decoration:none;">View Full Gallery <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
    </div>
</section>
<?php endif; ?>


<!-- ══ CONTACT STRIP ══ -->
<section style="background:linear-gradient(150deg,#0A1628,#1E3A6E,#0A1628);padding:4rem 0;">
    <div class="container-lg">
        <div class="row g-4 align-items-center">
            <div class="col-lg-4 text-center text-lg-start">
                <h2 style="font-size:1.7rem;font-weight:800;color:#fff;margin-bottom:0.5rem;">Get in Touch</h2>
                <p style="color:rgba(255,255,255,0.6);font-size:0.9rem;margin-bottom:1.5rem;">Our team is ready to assist you with all your banking needs.</p>
                <a href="<?php echo SITE_URL; ?>pages/contact.php" style="display:inline-flex;align-items:center;gap:0.5rem;background:#D4A017;color:#0A1628;padding:0.8rem 1.75rem;border-radius:8px;font-weight:700;font-size:0.9rem;text-decoration:none;" onmouseover="this.style.background='#E6B220'" onmouseout="this.style.background='#D4A017'">
                    <i class="fas fa-paper-plane"></i> Contact Us
                </a>
            </div>
            <div class="col-lg-8">
                <div class="row g-3">
                    <?php foreach([['fa-map-marker-alt','Address','944-945, Guruwar Peth Chikodi, Belagavi, Karnataka 591201'],['fa-phone','Phone','+91 83382 73169 &nbsp;|&nbsp; +91 84949 03886'],['fa-envelope','Email','shantappanna@mirajibank.com']] as $ci): ?>
                    <div class="col-md-4">
                        <div style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);border-radius:12px;padding:1.25rem;text-align:center;">
                            <div style="width:44px;height:44px;border-radius:10px;background:rgba(212,160,23,0.15);border:1px solid rgba(212,160,23,0.25);display:flex;align-items:center;justify-content:center;margin:0 auto 0.75rem;">
                                <i class="fas <?php echo $ci[0]; ?>" style="color:#D4A017;font-size:1rem;"></i>
                            </div>
                            <div style="color:rgba(255,255,255,0.5);font-size:0.7rem;font-weight:600;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:0.4rem;"><?php echo $ci[1]; ?></div>
                            <div style="color:#fff;font-size:0.82rem;line-height:1.5;"><?php echo $ci[2]; ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

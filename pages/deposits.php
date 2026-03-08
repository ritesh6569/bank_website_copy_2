<?php
/**
 * Deposits - Shri Shantappanna Miraji Urban Co-op. Bank Ltd.
 */
$page_title = 'Deposits | Miraji Bank';
$current_page = 'deposits';

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/data-fetcher.php';
include __DIR__ . '/../includes/notices-fetcher.php';

$notices = getActiveNotices();

$term_deposit_rates = [];
try {
    $pdo = getDBConnection();
    if ($pdo) {
        $stmt = $pdo->prepare("SELECT * FROM deposit_rates WHERE status = 'active' AND deposit_type = 'Term Deposit' ORDER BY display_order, id");
        $stmt->execute();
        $term_deposit_rates = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (Exception $e) { /* silent */ }
?>

<!-- ══ PAGE HEADER ══ -->
<section style="background:linear-gradient(160deg,#0A1628 0%,#1E3A6E 100%);padding:4.5rem 0 3.5rem;position:relative;overflow:hidden;">
    <div style="position:absolute;right:-80px;top:-80px;width:360px;height:360px;border-radius:50%;border:1px solid rgba(212,160,23,0.1);pointer-events:none;"></div>
    <div class="container-lg" style="position:relative;z-index:1;">
        <nav aria-label="breadcrumb" style="margin-bottom:1rem;">
            <ol class="breadcrumb mb-0" style="background:none;padding:0;">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>" style="color:rgba(255,255,255,0.55);text-decoration:none;font-size:0.8rem;">Home</a></li>
                <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.85);font-size:0.8rem;">Deposits</li>
            </ol>
        </nav>
        <div style="display:inline-block;background:rgba(212,160,23,0.15);border:1px solid rgba(212,160,23,0.3);color:#D4A017;font-size:0.7rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;padding:0.3rem 0.9rem;border-radius:20px;margin-bottom:1rem;">Banking Products</div>
        <h1 style="font-size:clamp(1.8rem,4vw,2.8rem);font-weight:800;color:#fff;line-height:1.2;margin-bottom:0.75rem;">Deposit Schemes</h1>
        <p style="color:rgba(255,255,255,0.65);font-size:0.97rem;max-width:550px;line-height:1.75;margin:0;">
            Grow your savings with competitive rates, flexible tenures, and DICGC-insured security.
        </p>
    </div>
</section>

<!-- ══ STATS STRIP ══ -->
<div style="background:#D4A017;">
    <div class="container-lg">
        <div class="row g-0 text-center">
            <?php foreach([['8.50%','Best FD Rate'],['3.50%','Senior SB Rate'],['Rs.5L','DICGC Insured'],['6','Deposit Schemes'],['65+','Years Trusted']] as $st): ?>
            <div class="col" style="padding:0.9rem 0.5rem;border-right:1px solid rgba(10,22,40,0.12);">
                <div style="font-size:1.2rem;font-weight:800;color:#0A1628;line-height:1;"><?php echo $st[0]; ?></div>
                <div style="font-size:0.68rem;font-weight:600;color:rgba(10,22,40,0.6);margin-top:3px;text-transform:uppercase;letter-spacing:0.05em;"><?php echo $st[1]; ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>


<!-- ══ SCHEME CARDS ══ -->
<section style="background:#F4F6FA;padding:5rem 0;">
    <div class="container-lg">
        <div class="text-center mb-5">
            <span style="display:inline-block;background:#E8EDF6;color:#1E3A6E;font-size:0.7rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;padding:0.3rem 0.9rem;border-radius:20px;margin-bottom:0.75rem;">Choose Your Plan</span>
            <h2 style="font-size:1.8rem;font-weight:800;color:#0A1628;margin:0;">Our Deposit Schemes</h2>
        </div>

        <!-- ── Savings ── -->
        <div id="savings" style="background:#fff;border-radius:18px;border:1px solid #E8EDF6;overflow:hidden;margin-bottom:1.5rem;box-shadow:0 2px 16px rgba(10,22,40,0.05);">
            <div style="background:linear-gradient(135deg,#0A1628,#1E3A6E);padding:1.5rem 2rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
                <div style="display:flex;align-items:center;gap:1rem;">
                    <div style="width:48px;height:48px;border-radius:12px;background:rgba(212,160,23,0.2);border:1px solid rgba(212,160,23,0.35);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas fa-piggy-bank" style="color:#D4A017;font-size:1.1rem;"></i>
                    </div>
                    <div>
                        <h4 style="color:#fff;font-weight:800;margin:0;font-size:1.1rem;">Savings Deposit</h4>
                        <p style="color:rgba(255,255,255,0.6);font-size:0.82rem;margin:0;">Daily-use account with competitive interest</p>
                    </div>
                </div>
                <span style="background:#D4A017;color:#0A1628;font-weight:800;font-size:0.9rem;padding:0.4rem 1rem;border-radius:8px;">3.00% – 3.50% p.a.</span>
            </div>
            <div class="row g-0" style="padding:2rem;">
                <div class="col-md-6 pe-md-4">
                    <h6 style="font-weight:700;color:#0A1628;margin-bottom:1rem;">Interest Rates</h6>
                    <?php foreach([['General (Below 60)','3.00% p.a.'],['Senior Citizen (60+)','3.50% p.a.']] as $r): ?>
                    <div style="display:flex;justify-content:space-between;padding:0.65rem 0;border-bottom:1px solid #F4F6FA;">
                        <span style="color:#4A5568;font-size:0.88rem;"><?php echo $r[0]; ?></span>
                        <span style="color:#1E3A6E;font-weight:700;font-size:0.88rem;"><?php echo $r[1]; ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="col-md-6 ps-md-4 mt-4 mt-md-0" style="border-left:1px solid #F4F6FA;">
                    <h6 style="font-weight:700;color:#0A1628;margin-bottom:1rem;">Key Features</h6>
                    <?php foreach(['Passbook facility provided','Nomination facility available','Cheque book on request','ATM/Debit card facility','RTGS/NEFT enabled','Interest calculated daily, paid quarterly'] as $f): ?>
                    <div style="display:flex;align-items:center;gap:0.6rem;padding:0.35rem 0;">
                        <i class="fas fa-check-circle" style="color:#D4A017;font-size:0.75rem;flex-shrink:0;"></i>
                        <span style="color:#4A5568;font-size:0.85rem;"><?php echo $f; ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- ── Current ── -->
        <div id="current" style="background:#fff;border-radius:18px;border:1px solid #E8EDF6;overflow:hidden;margin-bottom:1.5rem;box-shadow:0 2px 16px rgba(10,22,40,0.05);">
            <div style="background:linear-gradient(135deg,#1E3A6E,#2E5090);padding:1.5rem 2rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
                <div style="display:flex;align-items:center;gap:1rem;">
                    <div style="width:48px;height:48px;border-radius:12px;background:rgba(212,160,23,0.2);border:1px solid rgba(212,160,23,0.35);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas fa-briefcase" style="color:#D4A017;font-size:1.1rem;"></i>
                    </div>
                    <div>
                        <h4 style="color:#fff;font-weight:800;margin:0;font-size:1.1rem;">Current Deposit</h4>
                        <p style="color:rgba(255,255,255,0.6);font-size:0.82rem;margin:0;">For businesses and high-frequency transactions</p>
                    </div>
                </div>
                <span style="background:#D4A017;color:#0A1628;font-weight:800;font-size:0.9rem;padding:0.4rem 1rem;border-radius:8px;">Unlimited Transactions</span>
            </div>
            <div style="padding:2rem;">
                <div class="row g-3">
                    <?php foreach([['fa-infinity','No Transaction Limit','Unlimited deposits and withdrawals'],['fa-file-invoice','Overdraft Facility','OD limit available for businesses'],['fa-exchange-alt','RTGS / NEFT','Free fund transfers'],['fa-id-card','Personalised Cheques','Custom chequebook on request']] as $cf): ?>
                    <div class="col-sm-6 col-lg-3">
                        <div style="background:#F4F6FA;border-radius:12px;padding:1.25rem;text-align:center;">
                            <i class="fas <?php echo $cf[0]; ?>" style="color:#1E3A6E;font-size:1.3rem;margin-bottom:0.6rem;display:block;"></i>
                            <div style="font-weight:700;color:#0A1628;font-size:0.85rem;"><?php echo $cf[1]; ?></div>
                            <div style="color:#64748B;font-size:0.75rem;margin-top:2px;"><?php echo $cf[2]; ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- ── Fixed Deposit ── -->
        <div id="fixed" style="background:#fff;border-radius:18px;border:1px solid #E8EDF6;overflow:hidden;margin-bottom:1.5rem;box-shadow:0 2px 16px rgba(10,22,40,0.05);">
            <div style="background:linear-gradient(135deg,#0A1628,#1E3A6E);padding:1.5rem 2rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
                <div style="display:flex;align-items:center;gap:1rem;">
                    <div style="width:48px;height:48px;border-radius:12px;background:rgba(212,160,23,0.2);border:1px solid rgba(212,160,23,0.35);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas fa-lock" style="color:#D4A017;font-size:1.1rem;"></i>
                    </div>
                    <div>
                        <h4 style="color:#fff;font-weight:800;margin:0;font-size:1.1rem;">Fixed Deposit</h4>
                        <p style="color:rgba(255,255,255,0.6);font-size:0.82rem;margin:0;">Earn up to 8.50% p.a. on term deposits</p>
                    </div>
                </div>
                <span style="background:#D4A017;color:#0A1628;font-weight:800;font-size:0.9rem;padding:0.4rem 1rem;border-radius:8px;">Up to 8.50% p.a.</span>
            </div>
            <div style="padding:2rem;">
                <?php
                $fdRates = !empty($term_deposit_rates) ? $term_deposit_rates : [
                    ['period'=>'7 – 14 Days',    'rate_general'=>'4.50%', 'rate_senior'=>'5.00%'],
                    ['period'=>'15 – 45 Days',   'rate_general'=>'5.00%', 'rate_senior'=>'5.50%'],
                    ['period'=>'46 – 179 Days',  'rate_general'=>'6.00%', 'rate_senior'=>'6.50%'],
                    ['period'=>'180 – 364 Days', 'rate_general'=>'7.00%', 'rate_senior'=>'7.50%'],
                    ['period'=>'1 Year',         'rate_general'=>'7.50%', 'rate_senior'=>'8.00%'],
                    ['period'=>'2 Years',        'rate_general'=>'8.00%', 'rate_senior'=>'8.50%'],
                    ['period'=>'3 Years',        'rate_general'=>'8.50%', 'rate_senior'=>'9.00%'],
                ];
                ?>
                <div style="border-radius:12px;overflow:hidden;border:1px solid #E8EDF6;">
                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;background:#0A1628;padding:0.75rem 1.25rem;">
                        <span style="color:rgba(255,255,255,0.7);font-size:0.75rem;font-weight:700;text-transform:uppercase;">Period</span>
                        <span style="color:rgba(255,255,255,0.7);font-size:0.75rem;font-weight:700;text-transform:uppercase;text-align:center;">General</span>
                        <span style="color:rgba(255,255,255,0.7);font-size:0.75rem;font-weight:700;text-transform:uppercase;text-align:center;">Senior Citizen</span>
                    </div>
                    <?php foreach($fdRates as $i => $row): ?>
                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;padding:0.75rem 1.25rem;background:<?php echo $i%2===0?'#fff':'#F4F6FA'; ?>;border-top:1px solid #E8EDF6;">
                        <span style="color:#0A1628;font-size:0.88rem;font-weight:600;"><?php echo htmlspecialchars($row['period'] ?? $row['tenure'] ?? ''); ?></span>
                        <span style="color:#1E3A6E;font-size:0.88rem;font-weight:700;text-align:center;"><?php echo htmlspecialchars($row['rate_general'] ?? $row['interest_rate'] ?? ''); ?></span>
                        <span style="color:#D4A017;font-size:0.88rem;font-weight:700;text-align:center;"><?php echo htmlspecialchars($row['rate_senior'] ?? ''); ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <p style="color:#64748B;font-size:0.78rem;margin-top:0.75rem;margin-bottom:0;"><i class="fas fa-info-circle me-1" style="color:#D4A017;"></i>Rates subject to change. Contact branch for latest rates.</p>
            </div>
        </div>

        <!-- ── Remaining schemes (Kalyan, Recurring, Pigmy) ── -->
        <?php
        $otherSchemes = [
            ['kalyan',    'fa-certificate',  'Kalyan Nidhi Certificates', '8.25% p.a.', 'Long-term wealth creation certificates. Ideal for disciplined goal-based saving.', [
                'Minimum investment: Rs.1,000','Flexible tenure options','Ideal for long-term goals','Nomination facility available','Loan against certificate possible',
            ]],
            ['recurring', 'fa-calendar-alt', 'Recurring Deposit',         '7.00% p.a.', 'Build savings habit with monthly fixed deposits.', [
                'Minimum Rs.100 per month','Tenure: 12 to 120 months','Premature withdrawal allowed','Interest compounded quarterly','Auto-debit facility',
            ]],
            ['pigmy',     'fa-hand-holding-usd','Yeshwant Pigmy Deposit', '7.50% p.a.', 'Daily doorstep collection scheme — perfect for small daily savings.', [
                'Doorstep daily collection','Any amount per day','Tenure: 1 to 5 years','Loan against Pigmy balance','Special scheme for low-income members',
            ]],
        ];
        foreach($otherSchemes as $s):
        ?>
        <div id="<?php echo $s[0]; ?>" style="background:#fff;border-radius:18px;border:1px solid #E8EDF6;overflow:hidden;margin-bottom:1.5rem;box-shadow:0 2px 16px rgba(10,22,40,0.05);">
            <div style="background:linear-gradient(135deg,#0A1628,#1E3A6E);padding:1.5rem 2rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
                <div style="display:flex;align-items:center;gap:1rem;">
                    <div style="width:48px;height:48px;border-radius:12px;background:rgba(212,160,23,0.2);border:1px solid rgba(212,160,23,0.35);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas <?php echo $s[1]; ?>" style="color:#D4A017;font-size:1.1rem;"></i>
                    </div>
                    <div>
                        <h4 style="color:#fff;font-weight:800;margin:0;font-size:1.1rem;"><?php echo $s[2]; ?></h4>
                        <p style="color:rgba(255,255,255,0.6);font-size:0.82rem;margin:0;"><?php echo $s[4]; ?></p>
                    </div>
                </div>
                <span style="background:#D4A017;color:#0A1628;font-weight:800;font-size:0.9rem;padding:0.4rem 1rem;border-radius:8px;"><?php echo $s[3]; ?></span>
            </div>
            <div style="padding:2rem;">
                <div class="row g-2">
                    <?php foreach($s[5] as $feat): ?>
                    <div class="col-md-6">
                        <div style="display:flex;align-items:center;gap:0.6rem;padding:0.5rem 0.75rem;background:#F4F6FA;border-radius:8px;">
                            <i class="fas fa-check-circle" style="color:#D4A017;font-size:0.75rem;flex-shrink:0;"></i>
                            <span style="color:#0A1628;font-size:0.85rem;font-weight:500;"><?php echo $feat; ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

    </div>
</section>


<!-- ══ DICGC NOTICE ══ -->
<section style="background:#0A1628;padding:3rem 0;">
    <div class="container-lg">
        <div style="display:flex;align-items:flex-start;gap:1.5rem;flex-wrap:wrap;">
            <div style="width:56px;height:56px;border-radius:14px;background:rgba(212,160,23,0.15);border:1px solid rgba(212,160,23,0.3);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas fa-shield-alt" style="color:#D4A017;font-size:1.3rem;"></i>
            </div>
            <div>
                <h4 style="color:#fff;font-weight:700;margin-bottom:0.5rem;">DICGC Insurance — Your Money is Safe</h4>
                <p style="color:rgba(255,255,255,0.65);font-size:0.9rem;line-height:1.75;margin:0;max-width:700px;">
                    All deposits with Shri Shantappanna Miraji Urban Co-op. Bank are insured by the Deposit Insurance and Credit Guarantee Corporation (DICGC) up to <strong style="color:#D4A017;">Rs.5,00,000</strong> per depositor. This includes savings, fixed, and recurring deposits.
                </p>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>

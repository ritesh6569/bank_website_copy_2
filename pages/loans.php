<?php
/**
 * Loans - Shri Shantappanna Miraji Urban Co-op. Bank Ltd.
 */
$page_title = 'Loans | Miraji Bank';
$current_page = 'loans';

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/data-fetcher.php';
include __DIR__ . '/../includes/notices-fetcher.php';

$notices = getActiveNotices();

$loan_rates_db = [];
$grouped_rates = [];
try {
    $pdo = getDBConnection();
    if ($pdo) {
        $stmt = $pdo->prepare("SELECT * FROM loan_rates WHERE status = 'active' ORDER BY display_order, id");
        $stmt->execute();
        $loan_rates_db = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($loan_rates_db as $row) {
            $grouped_rates[$row['category']][] = $row;
        }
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
                <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.85);font-size:0.8rem;">Loans</li>
            </ol>
        </nav>
        <div style="display:inline-block;background:rgba(212,160,23,0.15);border:1px solid rgba(212,160,23,0.3);color:#D4A017;font-size:0.7rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;padding:0.3rem 0.9rem;border-radius:20px;margin-bottom:1rem;">Banking Products</div>
        <h1 style="font-size:clamp(1.8rem,4vw,2.8rem);font-weight:800;color:#fff;line-height:1.2;margin-bottom:0.75rem;">Loan Products</h1>
        <p style="color:rgba(255,255,255,0.65);font-size:0.97rem;max-width:560px;line-height:1.75;margin:0 0 2rem;">
            Fulfil your dreams with our wide range of loans — competitive rates, quick processing, and flexible repayment.
        </p>
        <!-- Quick anchor pills -->
        <div class="d-flex flex-wrap gap-2">
            <?php foreach([['#surety','Personal'],['#cash-credit','Cash Credit'],['#gold','Gold Loan'],['#vehicle','Vehicle'],['#housing','Housing'],['#industrial','MSME'],['#other-loans','Others']] as $a): ?>
            <a href="<?php echo $a[0]; ?>" style="background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.15);color:rgba(255,255,255,0.8);font-size:0.78rem;font-weight:600;padding:0.35rem 0.9rem;border-radius:20px;text-decoration:none;" onmouseover="this.style.background='rgba(212,160,23,0.15)';this.style.borderColor='rgba(212,160,23,0.4)';this.style.color='#D4A017'" onmouseout="this.style.background='rgba(255,255,255,0.08)';this.style.borderColor='rgba(255,255,255,0.15)';this.style.color='rgba(255,255,255,0.8)'"><?php echo $a[1]; ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ══ STATS STRIP ══ -->
<div style="background:#D4A017;">
    <div class="container-lg">
        <div class="row g-0 text-center">
            <?php foreach([['9.00%','Gold Loan From'],['10.50%','Housing From'],['Same Day','Gold Disbursal'],['9','Loan Products'],['14','Branches']] as $st): ?>
            <div class="col" style="padding:0.9rem 0.5rem;border-right:1px solid rgba(10,22,40,0.12);">
                <div style="font-size:1.1rem;font-weight:800;color:#0A1628;line-height:1;"><?php echo $st[0]; ?></div>
                <div style="font-size:0.68rem;font-weight:600;color:rgba(10,22,40,0.6);margin-top:3px;text-transform:uppercase;letter-spacing:0.05em;"><?php echo $st[1]; ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>


<!-- ══ WHY CHOOSE BANNER ══ -->
<section style="background:#fff;padding:3.5rem 0;">
    <div class="container-lg">
        <div class="row g-3">
            <?php foreach([
                ['fa-bolt','#D4A017','Fast Processing','Gold loans processed and disbursed on the same day you apply.'],
                ['fa-percent','#1E3A6E','Low Interest Rates','Competitive rates starting from 9% p.a. — lower than most NBFCs.'],
                ['fa-file-alt','#0A1628','Minimal Paperwork','Simple documentation, quick verification, and speedy approval.'],
                ['fa-handshake','#D4A017','Flexible Repayment','EMI options tailored to your income and repayment capacity.'],
            ] as $w): ?>
            <div class="col-sm-6 col-lg-3">
                <div style="background:#F4F6FA;border-radius:14px;padding:1.5rem;height:100%;border:1px solid #E8EDF6;">
                    <div style="width:46px;height:46px;border-radius:11px;background:<?php echo $w[1]; ?>;display:flex;align-items:center;justify-content:center;margin-bottom:1rem;">
                        <i class="fas <?php echo $w[0]; ?>" style="color:#D4A017;font-size:1rem;<?php echo $w[1]==='#D4A017'?'color:#0A1628;':''; ?>"></i>
                    </div>
                    <h6 style="font-weight:700;color:#0A1628;margin-bottom:0.4rem;"><?php echo $w[2]; ?></h6>
                    <p style="color:#64748B;font-size:0.83rem;line-height:1.6;margin:0;"><?php echo $w[3]; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<!-- ══ LOAN SCHEME CARDS ══ -->
<section style="background:#F4F6FA;padding:4rem 0;">
    <div class="container-lg">
        <div class="text-center mb-5">
            <span style="display:inline-block;background:#E8EDF6;color:#1E3A6E;font-size:0.7rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;padding:0.3rem 0.9rem;border-radius:20px;margin-bottom:0.75rem;">Our Loan Products</span>
            <h2 style="font-size:1.8rem;font-weight:800;color:#0A1628;margin:0;">Choose the Right Loan for You</h2>
        </div>

        <?php
        $loanSchemes = [
            ['surety',      'fa-user-friends', 'Surety / Personal Loan',    '13.00%', [
                'Loan against personal guarantee',
                'For salaried / business individuals',
                'Up to Rs.10 Lakh',
                'Tenure: 1–5 years',
                'Minimum documentation required',
            ], 'Quick personal finance without collateral'],
            ['cash-credit', 'fa-credit-card',  'Cash Credit / Overdraft',   '14.00%', [
                'Working capital for businesses',
                'Revolving credit limit',
                'Interest only on amount used',
                'Against stock / book debts',
                'Renewable every year',
            ], 'Flexible credit line for business operations'],
            ['gold',        'fa-coins',        'Gold Loan',                 '9.00%', [
                'Loan against gold ornaments / jewellery',
                'Up to 75% of gold value',
                'Lowest rate — 9% p.a.',
                'Same-day disbursal',
                'Safe custody of gold',
            ], 'Fast, low-cost loan against your gold'],
            ['vehicle',     'fa-car',          'Vehicle Loan',              '11.00%', [
                'Two-wheeler & four-wheeler loans',
                'Up to 85% of vehicle cost',
                'Tenure: up to 5 years',
                'EMI starts low',
                'New & used vehicles',
            ], 'Drive your dream vehicle home today'],
            ['housing',     'fa-home',         'Housing Loan',              '10.50%', [
                'Purchase / construction / renovation',
                'Up to Rs.50 Lakh',
                'Tenure: up to 15 years',
                'Tax benefit under Sec 80C',
                'Flexible EMI plans',
            ], 'Finance your dream home affordably'],
            ['industrial',  'fa-industry',     'MSME / Industrial Loan',    '12.00%', [
                'Term loan for MSME units',
                'Plant & machinery finance',
                'CGTMSE coverage available',
                'Working capital support',
                'Up to Rs.25 Lakh',
            ], 'Grow your business with affordable credit'],
        ];
        foreach($loanSchemes as $ls):
        ?>
        <div id="<?php echo $ls[0]; ?>" style="background:#fff;border-radius:18px;border:1px solid #E8EDF6;overflow:hidden;margin-bottom:1.5rem;box-shadow:0 2px 16px rgba(10,22,40,0.05);scroll-margin-top:100px;">
            <div style="background:linear-gradient(135deg,#0A1628,#1E3A6E);padding:1.5rem 2rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
                <div style="display:flex;align-items:center;gap:1rem;">
                    <div style="width:48px;height:48px;border-radius:12px;background:rgba(212,160,23,0.2);border:1px solid rgba(212,160,23,0.35);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas <?php echo $ls[1]; ?>" style="color:#D4A017;font-size:1.1rem;"></i>
                    </div>
                    <div>
                        <h4 style="color:#fff;font-weight:800;margin:0;font-size:1.1rem;"><?php echo $ls[2]; ?></h4>
                        <p style="color:rgba(255,255,255,0.6);font-size:0.82rem;margin:0;"><?php echo $ls[5]; ?></p>
                    </div>
                </div>
                <span style="background:#D4A017;color:#0A1628;font-weight:800;font-size:0.9rem;padding:0.4rem 1rem;border-radius:8px;">From <?php echo $ls[3]; ?> p.a.</span>
            </div>
            <div style="padding:2rem;">
                <div class="row g-2">
                    <?php foreach($ls[4] as $feat): ?>
                    <div class="col-md-6">
                        <div style="display:flex;align-items:center;gap:0.6rem;padding:0.5rem 0.75rem;background:#F4F6FA;border-radius:8px;">
                            <i class="fas fa-check-circle" style="color:#D4A017;font-size:0.75rem;flex-shrink:0;"></i>
                            <span style="color:#0A1628;font-size:0.85rem;font-weight:500;"><?php echo $feat; ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <?php if(!empty($grouped_rates)): ?>
                <?php
                $catMap = ['surety'=>'Personal/Surety','cash-credit'=>'Cash Credit','gold'=>'Gold Loan','vehicle'=>'Vehicle Loan','housing'=>'Housing Loan','industrial'=>'MSME'];
                $cat = $catMap[$ls[0]] ?? '';
                $rows = !empty($cat) && !empty($grouped_rates[$cat]) ? $grouped_rates[$cat] : [];
                if(!empty($rows)):
                ?>
                <div style="margin-top:1.25rem;border:1px solid #E8EDF6;border-radius:12px;overflow:hidden;">
                    <div style="background:#0A1628;display:grid;grid-template-columns:1fr 1fr;padding:0.65rem 1.25rem;">
                        <span style="color:rgba(255,255,255,0.7);font-size:0.72rem;font-weight:700;text-transform:uppercase;">Loan Type</span>
                        <span style="color:rgba(255,255,255,0.7);font-size:0.72rem;font-weight:700;text-transform:uppercase;text-align:right;">Rate</span>
                    </div>
                    <?php foreach($rows as $i => $r): ?>
                    <div style="display:grid;grid-template-columns:1fr 1fr;padding:0.65rem 1.25rem;background:<?php echo $i%2===0?'#fff':'#F4F6FA'; ?>;border-top:1px solid #E8EDF6;">
                        <span style="color:#0A1628;font-size:0.86rem;"><?php echo htmlspecialchars($r['loan_type'] ?? $r['type'] ?? ''); ?></span>
                        <span style="color:#1E3A6E;font-weight:700;font-size:0.86rem;text-align:right;"><?php echo htmlspecialchars($r['interest_rate'] ?? ''); ?>%</span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; endif; ?>

                <div style="margin-top:1.25rem;">
                    <a href="<?php echo SITE_URL; ?>pages/contact.php" style="display:inline-flex;align-items:center;gap:0.5rem;background:#0A1628;color:#fff;padding:0.65rem 1.5rem;border-radius:8px;font-weight:700;font-size:0.85rem;text-decoration:none;" onmouseover="this.style.background='#1E3A6E'" onmouseout="this.style.background='#0A1628'">
                        <i class="fas fa-paper-plane"></i> Enquire Now
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

        <!-- Other Loans -->
        <div id="other-loans" style="background:#fff;border-radius:18px;border:1px solid #E8EDF6;overflow:hidden;margin-bottom:1.5rem;box-shadow:0 2px 16px rgba(10,22,40,0.05);scroll-margin-top:100px;">
            <div style="background:linear-gradient(135deg,#1E3A6E,#2E5090);padding:1.5rem 2rem;">
                <div style="display:flex;align-items:center;gap:1rem;">
                    <div style="width:48px;height:48px;border-radius:12px;background:rgba(212,160,23,0.2);border:1px solid rgba(212,160,23,0.35);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas fa-layer-group" style="color:#D4A017;font-size:1.1rem;"></i>
                    </div>
                    <div>
                        <h4 style="color:#fff;font-weight:800;margin:0;font-size:1.1rem;">Other Loan Products</h4>
                        <p style="color:rgba(255,255,255,0.6);font-size:0.82rem;margin:0;">Additional financing solutions for special needs</p>
                    </div>
                </div>
            </div>
            <div style="padding:2rem;">
                <div class="row g-3">
                    <?php foreach([
                        ['fa-leaf','Staff Loan','Low-cost loans for bank staff members.'],
                        ['fa-hand-holding-usd','Pigmy Loan','Loan against Pigmy deposit balance.'],
                        ['fa-laptop','Consumer / Durables','Appliances, electronics, and equipment finance.'],
                    ] as $ol): ?>
                    <div class="col-md-4">
                        <div style="background:#F4F6FA;border-radius:12px;padding:1.25rem;text-align:center;height:100%;">
                            <i class="fas <?php echo $ol[0]; ?>" style="color:#1E3A6E;font-size:1.4rem;margin-bottom:0.75rem;display:block;"></i>
                            <h6 style="font-weight:700;color:#0A1628;margin-bottom:0.3rem;"><?php echo $ol[1]; ?></h6>
                            <p style="color:#64748B;font-size:0.82rem;line-height:1.6;margin:0;"><?php echo $ol[2]; ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

    </div>
</section>


<!-- ══ CTA ══ -->
<section style="background:linear-gradient(135deg,#0A1628,#1E3A6E);padding:3.5rem 0;">
    <div class="container-lg text-center">
        <h3 style="color:#fff;font-weight:800;margin-bottom:0.75rem;">Ready to Apply?</h3>
        <p style="color:rgba(255,255,255,0.65);font-size:0.95rem;margin-bottom:1.75rem;max-width:500px;margin-left:auto;margin-right:auto;">
            Visit your nearest branch or contact us. Our team will guide you through the entire process.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="<?php echo SITE_URL; ?>pages/contact.php" style="display:inline-flex;align-items:center;gap:0.5rem;background:#D4A017;color:#0A1628;padding:0.85rem 2rem;border-radius:8px;font-weight:700;text-decoration:none;" onmouseover="this.style.background='#E6B220'" onmouseout="this.style.background='#D4A017'">
                <i class="fas fa-paper-plane"></i> Contact Branch
            </a>
            <a href="tel:+918338273169" style="display:inline-flex;align-items:center;gap:0.5rem;background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.2);color:#fff;padding:0.85rem 2rem;border-radius:8px;font-weight:700;text-decoration:none;">
                <i class="fas fa-phone"></i> +91 83382 73169
            </a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<?php
/**
 * Services - Shri Shantappanna Miraji Urban Co-op. Bank Ltd.
 */
$page_title = 'Services | Miraji Bank';
$current_page = 'services';

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/notices-fetcher.php';

$notices = getActiveNotices();
?>

<!-- ══ PAGE HEADER ══ -->
<section style="background:linear-gradient(160deg,#0A1628 0%,#1E3A6E 100%);padding:4.5rem 0 3.5rem;position:relative;overflow:hidden;">
    <div style="position:absolute;right:-80px;top:-80px;width:360px;height:360px;border-radius:50%;border:1px solid rgba(212,160,23,0.1);pointer-events:none;"></div>
    <div class="container-lg" style="position:relative;z-index:1;">
        <nav aria-label="breadcrumb" style="margin-bottom:1rem;">
            <ol class="breadcrumb mb-0" style="background:none;padding:0;">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>" style="color:rgba(255,255,255,0.55);text-decoration:none;font-size:0.8rem;">Home</a></li>
                <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.85);font-size:0.8rem;">Services</li>
            </ol>
        </nav>
        <div style="display:inline-block;background:rgba(212,160,23,0.15);border:1px solid rgba(212,160,23,0.3);color:#D4A017;font-size:0.7rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;padding:0.3rem 0.9rem;border-radius:20px;margin-bottom:1rem;">Banking Services</div>
        <h1 style="font-size:clamp(1.8rem,4vw,2.8rem);font-weight:800;color:#fff;line-height:1.2;margin-bottom:0.75rem;">Modern Services<br><span style="color:#D4A017;">for All Your Needs</span></h1>
        <p style="color:rgba(255,255,255,0.65);font-size:0.97rem;max-width:560px;line-height:1.75;margin:0;">
            From electronic fund transfers to guaranteed payment instruments — comprehensive banking for members and customers.
        </p>
    </div>
</section>


<!-- ══ SERVICES OVERVIEW GRID ══ -->
<section style="background:#F4F6FA;padding:5rem 0;">
    <div class="container-lg">
        <div class="text-center mb-5">
            <span style="display:inline-block;background:#E8EDF6;color:#1E3A6E;font-size:0.7rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;padding:0.3rem 0.9rem;border-radius:20px;margin-bottom:0.75rem;">What We Offer</span>
            <h2 style="font-size:1.8rem;font-weight:800;color:#0A1628;margin:0;">Our Banking Services</h2>
        </div>
        <div class="row g-4">
            <?php
            $svcCards = [
                ['cts',              'fa-shield-alt',   'CTS Cheques',           'CTS-2010 compliant cheques for faster, safer clearing with RBI-mandated security features.'],
                ['rtgs',             'fa-exchange-alt', 'RTGS / NEFT',           'Instant and batch electronic fund transfers to any bank account in India, free of charge.'],
                ['emi',              'fa-calendar-check','EMI Facility',          'Repay your loans in easy, fixed Equated Monthly Instalments tailored to your capacity.'],
                ['payorder',         'fa-receipt',       'Pay Order',             'Bank-guaranteed payment instruments for high-value, fraud-proof transactions.'],
                ['personal-cheques', 'fa-id-card',       'Personalized Cheques',  'Your name and account details pre-printed on every secure cheque leaf.'],
                ['branches',         'fa-map-marker-alt','14 Branch Network',     'Serving Belagavi district with 14 convenient branch locations for easy access.'],
            ];
            foreach($svcCards as $sc):
            ?>
            <div class="col-md-6 col-lg-4">
                <a href="#<?php echo $sc[0]; ?>" style="display:block;text-decoration:none;">
                    <div style="background:#fff;border-radius:16px;padding:2rem;height:100%;border:1px solid #E8EDF6;transition:box-shadow 0.2s,transform 0.2s,border-color 0.2s;" onmouseover="this.style.boxShadow='0 12px 32px rgba(10,22,40,0.1)';this.style.transform='translateY(-3px)';this.style.borderColor='#D4A017'" onmouseout="this.style.boxShadow='none';this.style.transform='none';this.style.borderColor='#E8EDF6'">
                        <div style="width:52px;height:52px;border-radius:13px;background:#0A1628;display:flex;align-items:center;justify-content:center;margin-bottom:1.25rem;">
                            <i class="fas <?php echo $sc[1]; ?>" style="color:#D4A017;font-size:1.1rem;"></i>
                        </div>
                        <h5 style="font-weight:700;color:#0A1628;margin-bottom:0.6rem;font-size:1rem;"><?php echo $sc[2]; ?></h5>
                        <p style="color:#64748B;font-size:0.86rem;line-height:1.7;margin:0;"><?php echo $sc[3]; ?></p>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<!-- ══ SERVICE DETAILS ══ -->
<section style="background:#fff;padding:5rem 0;">
    <div class="container-lg">

        <!-- CTS -->
        <div id="cts" style="margin-bottom:4rem;scroll-margin-top:100px;">
            <div class="row g-5 align-items-center">
                <div class="col-lg-5">
                    <div style="background:linear-gradient(135deg,#0A1628,#1E3A6E);border-radius:20px;padding:3rem;text-align:center;">
                        <i class="fas fa-shield-alt" style="font-size:4rem;color:#D4A017;margin-bottom:1.5rem;display:block;"></i>
                        <h4 style="color:#fff;font-weight:800;margin-bottom:0.5rem;">CTS Cheques</h4>
                        <p style="color:rgba(255,255,255,0.6);font-size:0.9rem;margin:0;">Cheque Truncation System</p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <span style="display:inline-block;background:#E8EDF6;color:#1E3A6E;font-size:0.7rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;padding:0.3rem 0.9rem;border-radius:20px;margin-bottom:1rem;">RBI Mandated</span>
                    <h3 style="font-size:1.6rem;font-weight:800;color:#0A1628;margin-bottom:1rem;">CTS-2010 Compliant Cheques</h3>
                    <p style="color:#4A5568;font-size:0.95rem;line-height:1.8;margin-bottom:1rem;">Our cheques comply with RBI's CTS-2010 standard — making clearing faster, safer, and more secure. The system digitally transmits images of cheques instead of physical movement, reducing fraud risk significantly.</p>
                    <div class="row g-2">
                        <?php foreach(['Faster clearing cycle (same / next day)','Reduced fraud and duplication risk','RBI CTS-2010 security features','Applicable at all member bank branches','UV-reactive security ink','Void pantograph printing'] as $f): ?>
                        <div class="col-md-6">
                            <div style="display:flex;align-items:center;gap:0.6rem;">
                                <i class="fas fa-check-circle" style="color:#D4A017;font-size:0.78rem;flex-shrink:0;"></i>
                                <span style="color:#4A5568;font-size:0.86rem;"><?php echo $f; ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <hr style="border-color:#F4F6FA;margin:0 0 4rem;">

        <!-- RTGS / NEFT -->
        <div id="rtgs" style="margin-bottom:4rem;scroll-margin-top:100px;">
            <div class="row g-5 align-items-center flex-row-reverse">
                <div class="col-lg-5">
                    <div style="background:linear-gradient(135deg,#1E3A6E,#2E5090);border-radius:20px;padding:3rem;text-align:center;">
                        <i class="fas fa-exchange-alt" style="font-size:4rem;color:#D4A017;margin-bottom:1.5rem;display:block;"></i>
                        <h4 style="color:#fff;font-weight:800;margin-bottom:0.5rem;">RTGS / NEFT</h4>
                        <p style="color:rgba(255,255,255,0.6);font-size:0.9rem;margin:0;">Electronic Fund Transfers</p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <span style="display:inline-block;background:#E8EDF6;color:#1E3A6E;font-size:0.7rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;padding:0.3rem 0.9rem;border-radius:20px;margin-bottom:1rem;">Free Service</span>
                    <h3 style="font-size:1.6rem;font-weight:800;color:#0A1628;margin-bottom:1rem;">Instant Fund Transfers Nationwide</h3>
                    <p style="color:#4A5568;font-size:0.95rem;line-height:1.8;margin-bottom:1.5rem;">Transfer money instantly to any bank account in India using RTGS (Real Time Gross Settlement) for large amounts, or NEFT (National Electronic Funds Transfer) for all amounts.</p>
                    <div style="border-radius:12px;overflow:hidden;border:1px solid #E8EDF6;">
                        <div style="background:#0A1628;display:grid;grid-template-columns:1fr 1fr 1fr;padding:0.65rem 1.25rem;">
                            <span style="color:rgba(255,255,255,0.7);font-size:0.72rem;font-weight:700;">System</span>
                            <span style="color:rgba(255,255,255,0.7);font-size:0.72rem;font-weight:700;">Min Amount</span>
                            <span style="color:rgba(255,255,255,0.7);font-size:0.72rem;font-weight:700;">Speed</span>
                        </div>
                        <?php foreach([['NEFT','Re.1','2 hours (batch)'],['RTGS','Rs.2 Lakh','Real-time']] as $i => $t): ?>
                        <div style="background:<?php echo $i%2===0?'#fff':'#F4F6FA'; ?>;display:grid;grid-template-columns:1fr 1fr 1fr;padding:0.75rem 1.25rem;border-top:1px solid #E8EDF6;">
                            <span style="color:#1E3A6E;font-weight:700;font-size:0.88rem;"><?php echo $t[0]; ?></span>
                            <span style="color:#0A1628;font-size:0.88rem;"><?php echo $t[1]; ?></span>
                            <span style="color:#0A1628;font-size:0.88rem;"><?php echo $t[2]; ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <hr style="border-color:#F4F6FA;margin:0 0 4rem;">

        <!-- EMI -->
        <div id="emi" style="margin-bottom:4rem;scroll-margin-top:100px;">
            <div class="row g-5 align-items-center">
                <div class="col-lg-5">
                    <div style="background:linear-gradient(135deg,#0A1628,#1E3A6E);border-radius:20px;padding:3rem;text-align:center;">
                        <i class="fas fa-calendar-check" style="font-size:4rem;color:#D4A017;margin-bottom:1.5rem;display:block;"></i>
                        <h4 style="color:#fff;font-weight:800;margin-bottom:0.5rem;">EMI Facility</h4>
                        <p style="color:rgba(255,255,255,0.6);font-size:0.9rem;margin:0;">Easy Monthly Instalments</p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <span style="display:inline-block;background:#E8EDF6;color:#1E3A6E;font-size:0.7rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;padding:0.3rem 0.9rem;border-radius:20px;margin-bottom:1rem;">Flexible Repayment</span>
                    <h3 style="font-size:1.6rem;font-weight:800;color:#0A1628;margin-bottom:1rem;">Repay Comfortably Every Month</h3>
                    <p style="color:#4A5568;font-size:0.95rem;line-height:1.8;margin-bottom:1rem;">All our loan products come with the EMI facility — fixed monthly payments spread over your chosen tenure. Our officers will help you choose the right EMI plan that fits your income.</p>
                    <div class="row g-2">
                        <?php foreach(['Fixed monthly payment','Tenure 12–180 months','Auto-debit from savings account','Early repayment allowed','No hidden charges'] as $f): ?>
                        <div class="col-md-6"><div style="display:flex;align-items:center;gap:0.6rem;"><i class="fas fa-check-circle" style="color:#D4A017;font-size:0.78rem;flex-shrink:0;"></i><span style="color:#4A5568;font-size:0.86rem;"><?php echo $f; ?></span></div></div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <hr style="border-color:#F4F6FA;margin:0 0 4rem;">

        <!-- Pay Order & Personal Cheques side by side -->
        <div class="row g-4 mb-4">
            <div class="col-lg-6" id="payorder" style="scroll-margin-top:100px;">
                <div style="background:#F4F6FA;border-radius:18px;padding:2rem;height:100%;border:1px solid #E8EDF6;">
                    <div style="width:52px;height:52px;border-radius:13px;background:#0A1628;display:flex;align-items:center;justify-content:center;margin-bottom:1.25rem;">
                        <i class="fas fa-receipt" style="color:#D4A017;font-size:1.1rem;"></i>
                    </div>
                    <h4 style="font-weight:800;color:#0A1628;margin-bottom:0.75rem;">Pay Order</h4>
                    <p style="color:#4A5568;font-size:0.9rem;line-height:1.8;margin-bottom:1rem;">Bank-guaranteed payment instruments for high-value, secure transactions. Cannot be dishonoured like personal cheques.</p>
                    <?php foreach(['Guaranteed by the bank','Ideal for property / large purchases','Cannot be returned unpaid','Quick processing at branch'] as $f): ?>
                    <div style="display:flex;align-items:center;gap:0.6rem;padding:0.35rem 0;"><i class="fas fa-check-circle" style="color:#D4A017;font-size:0.75rem;flex-shrink:0;"></i><span style="color:#4A5568;font-size:0.85rem;"><?php echo $f; ?></span></div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-lg-6" id="personal-cheques" style="scroll-margin-top:100px;">
                <div style="background:#F4F6FA;border-radius:18px;padding:2rem;height:100%;border:1px solid #E8EDF6;">
                    <div style="width:52px;height:52px;border-radius:13px;background:#1E3A6E;display:flex;align-items:center;justify-content:center;margin-bottom:1.25rem;">
                        <i class="fas fa-id-card" style="color:#D4A017;font-size:1.1rem;"></i>
                    </div>
                    <h4 style="font-weight:800;color:#0A1628;margin-bottom:0.75rem;">Personalized Cheques</h4>
                    <p style="color:#4A5568;font-size:0.9rem;line-height:1.8;margin-bottom:1rem;">Your name and account details are pre-printed on every leaf of the chequebook, making transactions easier and more professional.</p>
                    <?php foreach(['Name &amp; account pre-printed','CTS-2010 compliant','Available for all account holders','Available at branch on request'] as $f): ?>
                    <div style="display:flex;align-items:center;gap:0.6rem;padding:0.35rem 0;"><i class="fas fa-check-circle" style="color:#D4A017;font-size:0.75rem;flex-shrink:0;"></i><span style="color:#4A5568;font-size:0.85rem;"><?php echo $f; ?></span></div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Branch Network -->
        <div id="branches" style="scroll-margin-top:100px;background:linear-gradient(135deg,#0A1628,#1E3A6E);border-radius:18px;padding:3rem;">
            <div class="row g-4 align-items-center">
                <div class="col-lg-5 text-center text-lg-start">
                    <div style="width:72px;height:72px;border-radius:16px;background:rgba(212,160,23,0.15);border:1px solid rgba(212,160,23,0.3);display:flex;align-items:center;justify-content:center;margin:0 auto 1.25rem;margin-left:0 !important;">
                        <i class="fas fa-map-marker-alt" style="color:#D4A017;font-size:1.5rem;"></i>
                    </div>
                    <h3 style="color:#fff;font-weight:800;margin-bottom:0.5rem;">14-Branch Network</h3>
                    <p style="color:rgba(255,255,255,0.65);font-size:0.9rem;line-height:1.7;margin-bottom:1.5rem;">All branches spread across Belagavi district, Karnataka. Each branch offers full banking services.</p>
                    <a href="<?php echo SITE_URL; ?>pages/contact.php" style="display:inline-flex;align-items:center;gap:0.5rem;background:#D4A017;color:#0A1628;padding:0.75rem 1.5rem;border-radius:8px;font-weight:700;font-size:0.88rem;text-decoration:none;">
                        <i class="fas fa-map-marker-alt"></i> Find Nearest Branch
                    </a>
                </div>
                <div class="col-lg-7">
                    <div class="row g-3">
                        <?php foreach(['Chikodi (Head Office)','Nippani','Sankeshwar','Athani','Mudalagi','Kagwad','Boragaon','Gokak','Hidkal','Raibag','Hukkeri','Chikodi Rural','Belagavi City','Dharwad'] as $i => $br): ?>
                        <div class="col-6 col-md-4">
                            <div style="background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.1);border-radius:8px;padding:0.6rem 0.85rem;display:flex;align-items:center;gap:0.5rem;">
                                <div style="width:6px;height:6px;border-radius:50%;background:#D4A017;flex-shrink:0;"></div>
                                <span style="color:#fff;font-size:0.82rem;"><?php echo $br; ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>

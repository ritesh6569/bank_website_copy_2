<?php
/**
 * Media Centre - Shri Shantappanna Miraji Urban Co-op. Bank Ltd.
 * Gallery | Downloads | Deposit Rates | Loan Rates | Service Charges
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/db.php';

$page_title       = 'Media Centre | Miraji Bank';
$current_page     = 'media';
$meta_description = 'Photo gallery, downloads, deposit & loan rates, and service charges.';

// ── DB queries ──────────────────────────────────────────────────────────────
$gallery_items = [];
$download_items = [];
$deposit_rates = [];
$loan_rates_raw = [];
$loan_rates = [];

try {
    $pdo = getDBConnection();

    $gallery_items = $pdo->query(
        "SELECT * FROM gallery WHERE status='active' ORDER BY display_order ASC, created_at DESC LIMIT 24"
    )->fetchAll(PDO::FETCH_ASSOC);

    $download_items = $pdo->query(
        "SELECT * FROM downloads WHERE status='active' ORDER BY created_at DESC"
    )->fetchAll(PDO::FETCH_ASSOC);

    $deposit_rates = $pdo->query(
        "SELECT * FROM deposit_rates WHERE status='active' ORDER BY display_order ASC, id ASC"
    )->fetchAll(PDO::FETCH_ASSOC);

    $loan_rates_raw = $pdo->query(
        "SELECT * FROM loan_rates WHERE status='active' ORDER BY display_order ASC, id ASC"
    )->fetchAll(PDO::FETCH_ASSOC);

    foreach ($loan_rates_raw as $row) {
        $loan_rates[$row['category']][] = $row;
    }
} catch (Exception $e) {
    error_log('Media page error: ' . $e->getMessage());
}

// ── Service Charges (hardcoded) ─────────────────────────────────────────────
$charge_sections = [
    'Membership & Share' => [
        ['Admission Fee – Individual',      'Rs. 500',  ''],
        ['Admission Fee – Firm / Company',  'Rs. 1,000',''],
        ['Share Capital (Minimum)',         'Rs. 500',  ''],
    ],
    'Savings & Current Account' => [
        ['Account Opening – Savings',       'Free',     ''],
        ['Account Opening – Current',       'Rs. 200',  ''],
        ['Minimum Balance – Savings',       'Rs. 500',  'Non-maintenance penalty Rs. 50/qtr'],
        ['Minimum Balance – Current',       'Rs. 2,000','Non-maintenance penalty Rs. 150/qtr'],
        ['Duplicate Passbook',              'Rs. 50',   ''],
        ['Duplicate Statement (per page)',  'Rs. 100',  ''],
        ['SMS Alerts',                      'Rs. 10',   'Per month'],
    ],
    'Cheque & Instruments' => [
        ['Cheque Return – Inward',          'Rs. 200',  'Per instrument'],
        ['Cheque Return – Outward',         'Rs. 100',  'Per instrument'],
        ['Pay Order / DD (up to Rs.10K)',   'Rs. 50',   ''],
        ['Pay Order / DD (Rs.10K–1 Lakh)',  'Rs. 100',  ''],
        ['Pay Order / DD (above 1 Lakh)',   'Rs. 200',  ''],
        ['Stop Payment Instruction',        'Rs. 50',   'Per request'],
    ],
    'RTGS / NEFT / IMPS' => [
        ['NEFT (up to Rs. 10,000)',         'Rs. 2.50', 'Plus GST'],
        ['NEFT (Rs. 10K – 1 Lakh)',         'Rs. 5.00', 'Plus GST'],
        ['NEFT (Rs. 1 Lakh – 2 Lakh)',      'Rs. 15.00','Plus GST'],
        ['NEFT (above Rs. 2 Lakh)',         'Rs. 25.00','Plus GST'],
        ['RTGS (Rs. 2 Lakh – 5 Lakh)',      'Rs. 25.00','Plus GST'],
        ['RTGS (above Rs. 5 Lakh)',         'Rs. 50.00','Plus GST'],
    ],
    'Locker' => [
        ['Small Locker Annual Rent',        'Rs. 500',  'Plus GST'],
        ['Medium Locker Annual Rent',       'Rs. 1,000','Plus GST'],
        ['Large Locker Annual Rent',        'Rs. 2,000','Plus GST'],
        ['Locker Break-open Charges',       'Actual',   'Plus GST'],
    ],
];

include __DIR__ . '/../includes/header.php';
?>

<!-- ══ PAGE HEADER ══ -->
<section style="background:linear-gradient(160deg,#0A1628 0%,#1E3A6E 100%);padding:4.5rem 0 3.5rem;position:relative;overflow:hidden;">
    <div style="position:absolute;right:-80px;top:-80px;width:360px;height:360px;border-radius:50%;border:1px solid rgba(212,160,23,0.1);pointer-events:none;"></div>
    <div class="container-lg" style="position:relative;z-index:1;">
        <nav aria-label="breadcrumb" style="margin-bottom:1rem;">
            <ol class="breadcrumb mb-0" style="background:none;padding:0;">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>" style="color:rgba(255,255,255,0.55);text-decoration:none;font-size:0.8rem;">Home</a></li>
                <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.85);font-size:0.8rem;">Media Centre</li>
            </ol>
        </nav>
        <div style="display:inline-block;background:rgba(212,160,23,0.15);border:1px solid rgba(212,160,23,0.3);color:#D4A017;font-size:0.7rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;padding:0.3rem 0.9rem;border-radius:20px;margin-bottom:1rem;">Resources</div>
        <h1 style="font-size:clamp(1.8rem,4vw,2.8rem);font-weight:800;color:#fff;line-height:1.2;margin-bottom:0.75rem;">Media <span style="color:#D4A017;">Centre</span></h1>
        <p style="color:rgba(255,255,255,0.65);font-size:0.97rem;max-width:550px;line-height:1.75;margin:0;">
            Gallery, downloads, current interest rates, and service charge schedule — all in one place.
        </p>
        <!-- Tab Pills -->
        <div style="margin-top:2rem;display:flex;flex-wrap:wrap;gap:0.5rem;">
            <?php foreach([['gallery-tab','fa-images','Gallery'],['downloads-tab','fa-download','Downloads'],['rates-tab','fa-percent','Interest Rates'],['charges-tab','fa-receipt','Service Charges']] as $idx => $tp): ?>
            <a href="#<?php echo $tp[0]; ?>" onclick="showTab('<?php echo $tp[0]; ?>',this)" class="media-tab-pill" style="display:inline-flex;align-items:center;gap:0.4rem;background:<?php echo $idx===0?'rgba(212,160,23,0.9)':'rgba(255,255,255,0.08)'; ?>;border:1px solid <?php echo $idx===0?'rgba(212,160,23,0.9)':'rgba(255,255,255,0.25)'; ?>;color:<?php echo $idx===0?'#0A1628':'rgba(255,255,255,0.8)'; ?>;padding:0.45rem 1rem;border-radius:30px;font-size:0.8rem;font-weight:700;text-decoration:none;transition:all 0.2s;">
                <i class="fas <?php echo $tp[1]; ?>" style="font-size:0.75rem;"></i><?php echo $tp[2]; ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<!-- ══ TAB CONTENT ══ -->
<div class="media-tab-section" id="gallery-tab" style="background:#F4F6FA;padding:5rem 0;">
    <div class="container-lg">
        <div style="text-align:center;margin-bottom:2.5rem;">
            <span style="display:inline-block;background:#E8EDF6;color:#1E3A6E;font-size:0.68rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;padding:0.3rem 0.9rem;border-radius:20px;margin-bottom:0.75rem;">Photo Gallery</span>
            <h2 style="font-size:clamp(1.6rem,3.5vw,2.2rem);font-weight:800;color:#0A1628;">Life at Miraji Bank</h2>
        </div>

        <?php if (!empty($gallery_items)): ?>
        <div class="row g-3">
            <?php foreach ($gallery_items as $img): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div style="border-radius:14px;overflow:hidden;aspect-ratio:1;background:#0A1628;position:relative;cursor:pointer;box-shadow:0 2px 12px rgba(10,22,40,0.1);" onclick="openLightbox('<?php echo SITE_URL . '/uploads/gallery/' . htmlspecialchars($img['image_path']); ?>','<?php echo htmlspecialchars(addslashes($img['title'] ?? '')); ?>')">
                    <img src="<?php echo SITE_URL . '/uploads/gallery/' . htmlspecialchars($img['image_path']); ?>"
                         alt="<?php echo htmlspecialchars($img['title'] ?? 'Gallery'); ?>"
                         loading="lazy"
                         style="width:100%;height:100%;object-fit:cover;transition:transform 0.4s;"
                         onmouseover="this.style.transform='scale(1.06)'" onmouseout="this.style.transform='scale(1)'">
                    <?php if (!empty($img['title'])): ?>
                    <div style="position:absolute;bottom:0;left:0;right:0;background:linear-gradient(transparent,rgba(10,22,40,0.9));padding:1rem 0.75rem 0.7rem;opacity:0;transition:opacity 0.3s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0'">
                        <p style="color:#fff;font-size:0.78rem;margin:0;font-weight:600;"><?php echo htmlspecialchars($img['title']); ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div style="text-align:center;padding:4rem;color:#64748B;">
            <i class="fas fa-images" style="font-size:3rem;margin-bottom:1rem;opacity:0.3;display:block;"></i>
            <p style="font-size:0.95rem;">Gallery photos will appear here shortly.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Lightbox -->
<div id="lb-overlay" onclick="closeLightbox()" style="display:none;position:fixed;inset:0;background:rgba(5,10,20,0.95);z-index:9999;align-items:center;justify-content:center;flex-direction:column;gap:1rem;">
    <button onclick="closeLightbox()" style="position:absolute;top:1.25rem;right:1.5rem;background:none;border:none;color:#fff;font-size:1.5rem;cursor:pointer;"><i class="fas fa-times"></i></button>
    <img id="lb-img" src="" alt="" style="max-width:90vw;max-height:80vh;border-radius:10px;box-shadow:0 8px 40px rgba(0,0,0,0.6);">
    <p id="lb-caption" style="color:rgba(255,255,255,0.6);font-size:0.85rem;text-align:center;margin:0;"></p>
</div>


<div class="media-tab-section" id="downloads-tab" style="background:#fff;padding:5rem 0;display:none;">
    <div class="container-lg">
        <div style="text-align:center;margin-bottom:2.5rem;">
            <span style="display:inline-block;background:#E8EDF6;color:#1E3A6E;font-size:0.68rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;padding:0.3rem 0.9rem;border-radius:20px;margin-bottom:0.75rem;">Documents & Forms</span>
            <h2 style="font-size:clamp(1.6rem,3.5vw,2.2rem);font-weight:800;color:#0A1628;">Downloads</h2>
        </div>

        <?php if (!empty($download_items)): ?>
        <div class="row g-3">
            <?php foreach ($download_items as $dl):
                $ext = strtolower(pathinfo($dl['file_path'] ?? '', PATHINFO_EXTENSION));
                $icon_map = ['pdf'=>'fa-file-pdf','doc'=>'fa-file-word','docx'=>'fa-file-word','xls'=>'fa-file-excel','xlsx'=>'fa-file-excel','jpg'=>'fa-file-image','png'=>'fa-file-image'];
                $icon = $icon_map[$ext] ?? 'fa-file';
                $color_map = ['pdf'=>'#DC2626','doc'=>'#2563EB','docx'=>'#2563EB','xls'=>'#16A34A','xlsx'=>'#16A34A','jpg'=>'#7C3AED','png'=>'#7C3AED'];
                $ic = $color_map[$ext] ?? '#64748B';
            ?>
            <div class="col-md-6 col-lg-4">
                <div style="background:#F4F6FA;border-radius:14px;padding:1.25rem 1.5rem;border:1px solid #E8EDF6;display:flex;align-items:center;gap:1rem;transition:box-shadow 0.2s;" onmouseover="this.style.boxShadow='0 4px 20px rgba(10,22,40,0.08)'" onmouseout="this.style.boxShadow='none'">
                    <div style="width:46px;height:46px;border-radius:11px;background:#fff;border:1px solid #E8EDF6;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas <?php echo $icon; ?>" style="color:<?php echo $ic; ?>;font-size:1.2rem;"></i>
                    </div>
                    <div style="flex:1;min-width:0;">
                        <p style="font-weight:700;color:#0A1628;font-size:0.88rem;margin:0 0 0.2rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?php echo htmlspecialchars($dl['title']); ?></p>
                        <?php if (!empty($dl['description'])): ?>
                        <p style="color:#64748B;font-size:0.77rem;margin:0;"><?php echo htmlspecialchars($dl['description']); ?></p>
                        <?php endif; ?>
                    </div>
                    <a href="<?php echo SITE_URL . '/uploads/downloads/' . htmlspecialchars($dl['file_path']); ?>" download style="width:34px;height:34px;border-radius:8px;background:#0A1628;display:flex;align-items:center;justify-content:center;flex-shrink:0;text-decoration:none;" title="Download">
                        <i class="fas fa-download" style="color:#D4A017;font-size:0.8rem;"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div style="text-align:center;padding:4rem;color:#64748B;">
            <i class="fas fa-folder-open" style="font-size:3rem;margin-bottom:1rem;opacity:0.3;display:block;"></i>
            <p style="font-size:0.95rem;">No documents available at this time.</p>
        </div>
        <?php endif; ?>
    </div>
</div>


<div class="media-tab-section" id="rates-tab" style="background:#F4F6FA;padding:5rem 0;display:none;">
    <div class="container-lg">
        <div style="text-align:center;margin-bottom:2.5rem;">
            <span style="display:inline-block;background:#E8EDF6;color:#1E3A6E;font-size:0.68rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;padding:0.3rem 0.9rem;border-radius:20px;margin-bottom:0.75rem;">Current Rates</span>
            <h2 style="font-size:clamp(1.6rem,3.5vw,2.2rem);font-weight:800;color:#0A1628;">Interest Rates</h2>
        </div>

        <div class="row g-4">
            <!-- Deposit Rates -->
            <div class="col-lg-6">
                <div style="background:#fff;border-radius:18px;border:1px solid #E8EDF6;overflow:hidden;box-shadow:0 2px 16px rgba(10,22,40,0.05);">
                    <div style="background:#0A1628;padding:1.25rem 1.5rem;display:flex;align-items:center;gap:0.75rem;">
                        <i class="fas fa-piggy-bank" style="color:#D4A017;font-size:1.1rem;"></i>
                        <h5 style="color:#fff;margin:0;font-weight:800;font-size:1rem;">Deposit Interest Rates</h5>
                    </div>
                    <?php if (!empty($deposit_rates)): ?>
                    <table style="width:100%;border-collapse:collapse;font-size:0.85rem;">
                        <thead>
                            <tr style="background:#F4F6FA;border-bottom:2px solid #E8EDF6;">
                                <th style="padding:0.75rem 1.25rem;text-align:left;color:#0A1628;font-weight:700;font-size:0.78rem;text-transform:uppercase;letter-spacing:0.05em;">Scheme</th>
                                <th style="padding:0.75rem 1.25rem;text-align:right;color:#0A1628;font-weight:700;font-size:0.78rem;text-transform:uppercase;letter-spacing:0.05em;">Rate (% p.a.)</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($deposit_rates as $i => $dr): ?>
                            <tr style="border-bottom:1px solid #F4F6FA;background:<?php echo $i%2===0?'#fff':'#FAFBFE'; ?>">
                                <td style="padding:0.7rem 1.25rem;color:#374151;">
                                    <?php echo htmlspecialchars($dr['scheme_name'] ?? $dr['period'] ?? $dr['label'] ?? 'Scheme'); ?>
                                    <?php if (!empty($dr['min_period'])): ?><br><span style="font-size:0.75rem;color:#64748B;"><?php echo htmlspecialchars($dr['min_period']); ?></span><?php endif; ?>
                                </td>
                                <td style="padding:0.7rem 1.25rem;text-align:right;font-weight:700;color:#1E3A6E;">
                                    <?php echo htmlspecialchars($dr['rate'] ?? $dr['interest_rate'] ?? '—'); ?>%
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                    <div style="padding:2rem;text-align:center;color:#64748B;font-size:0.88rem;">
                        <i class="fas fa-info-circle" style="display:block;font-size:1.5rem;margin-bottom:0.5rem;opacity:0.4;"></i>
                        Rate data not available.
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Loan Rates -->
            <div class="col-lg-6">
                <div style="background:#fff;border-radius:18px;border:1px solid #E8EDF6;overflow:hidden;box-shadow:0 2px 16px rgba(10,22,40,0.05);">
                    <div style="background:#1E3A6E;padding:1.25rem 1.5rem;display:flex;align-items:center;gap:0.75rem;">
                        <i class="fas fa-hand-holding-usd" style="color:#D4A017;font-size:1.1rem;"></i>
                        <h5 style="color:#fff;margin:0;font-weight:800;font-size:1rem;">Loan Interest Rates</h5>
                    </div>
                    <?php if (!empty($loan_rates)): ?>
                    <?php foreach ($loan_rates as $cat => $rows): ?>
                        <div style="background:#F4F6FA;padding:0.5rem 1.25rem;border-bottom:1px solid #E8EDF6;">
                            <span style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:#1E3A6E;"><?php echo htmlspecialchars($cat); ?></span>
                        </div>
                        <?php foreach ($rows as $i => $lr): ?>
                        <div style="display:flex;justify-content:space-between;align-items:center;padding:0.65rem 1.25rem;border-bottom:1px solid #F4F6FA;background:<?php echo $i%2===0?'#fff':'#FAFBFE'; ?>">
                            <span style="color:#374151;font-size:0.85rem;"><?php echo htmlspecialchars($lr['scheme_name'] ?? $lr['loan_type'] ?? $lr['label'] ?? 'Loan'); ?></span>
                            <span style="font-weight:700;color:#1E3A6E;font-size:0.85rem;"><?php echo htmlspecialchars($lr['rate'] ?? $lr['interest_rate'] ?? '—'); ?>%</span>
                        </div>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <div style="padding:2rem;text-align:center;color:#64748B;font-size:0.88rem;">
                        <i class="fas fa-info-circle" style="display:block;font-size:1.5rem;margin-bottom:0.5rem;opacity:0.4;"></i>
                        Rate data not available.
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <p style="text-align:center;margin-top:1.5rem;color:#64748B;font-size:0.82rem;">
            <i class="fas fa-info-circle me-1"></i> Rates are indicative and subject to change. Please contact the bank for confirmed rates.
        </p>
    </div>
</div>


<div class="media-tab-section" id="charges-tab" style="background:#fff;padding:5rem 0;display:none;">
    <div class="container-lg">
        <div style="text-align:center;margin-bottom:2.5rem;">
            <span style="display:inline-block;background:#E8EDF6;color:#1E3A6E;font-size:0.68rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;padding:0.3rem 0.9rem;border-radius:20px;margin-bottom:0.75rem;">Fee Schedule</span>
            <h2 style="font-size:clamp(1.6rem,3.5vw,2.2rem);font-weight:800;color:#0A1628;">Service Charges</h2>
            <p style="color:#64748B;font-size:0.9rem;">Effective as of current fiscal year. All charges exclusive of GST unless stated.</p>
        </div>

        <div class="row g-4">
            <?php foreach ($charge_sections as $section_name => $rows): ?>
            <div class="col-lg-6">
                <div style="background:#F4F6FA;border-radius:18px;border:1px solid #E8EDF6;overflow:hidden;">
                    <div style="background:#0A1628;padding:1rem 1.5rem;">
                        <h6 style="color:#D4A017;margin:0;font-weight:800;font-size:0.88rem;text-transform:uppercase;letter-spacing:0.06em;"><?php echo htmlspecialchars($section_name); ?></h6>
                    </div>
                    <table style="width:100%;border-collapse:collapse;font-size:0.85rem;">
                        <tbody>
                        <?php foreach ($rows as $i => $row): ?>
                            <tr style="border-bottom:1px solid #E8EDF6;background:<?php echo $i%2===0?'#fff':'#F8FAFC'; ?>">
                                <td style="padding:0.65rem 1.25rem;color:#374151;width:55%;"><?php echo $row[0]; ?></td>
                                <td style="padding:0.65rem 1rem;font-weight:700;color:#0A1628;white-space:nowrap;"><?php echo $row[1]; ?></td>
                                <td style="padding:0.65rem 1rem;color:#64748B;font-size:0.78rem;"><?php echo $row[2]; ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <p style="text-align:center;margin-top:1.75rem;color:#64748B;font-size:0.82rem;background:#F4F6FA;padding:1rem;border-radius:10px;border:1px solid #E8EDF6;">
            <i class="fas fa-exclamation-circle me-1" style="color:#D4A017;"></i>
            Charges are subject to revision. Please visit the branch or call us for the latest schedule.
        </p>
    </div>
</div>


<!-- ══ CTA STRIP ══ -->
<section style="background:linear-gradient(135deg,#0A1628 0%,#1E3A6E 100%);padding:3.5rem 0;text-align:center;">
    <div class="container-lg">
        <p style="color:rgba(255,255,255,0.5);font-size:0.75rem;text-transform:uppercase;letter-spacing:0.12em;margin-bottom:0.5rem;">Have Questions?</p>
        <h3 style="color:#fff;font-weight:800;font-size:1.7rem;margin-bottom:1.5rem;">Talk to Our <span style="color:#D4A017;">Banking Experts</span></h3>
        <a href="<?php echo SITE_URL; ?>/pages/contact.php" style="display:inline-flex;align-items:center;gap:0.5rem;background:#D4A017;color:#0A1628;padding:0.85rem 2rem;border-radius:10px;font-weight:800;font-size:0.95rem;text-decoration:none;">
            <i class="fas fa-envelope"></i> Contact Us
        </a>
    </div>
</section>


<script>
function showTab(id, el) {
    // hide all sections
    document.querySelectorAll('.media-tab-section').forEach(s => s.style.display = 'none');
    // show selected
    var sec = document.getElementById(id);
    if (sec) sec.style.display = 'block';
    // update pill styles
    document.querySelectorAll('.media-tab-pill').forEach(function(p) {
        p.style.background = 'rgba(255,255,255,0.08)';
        p.style.borderColor = 'rgba(255,255,255,0.25)';
        p.style.color = 'rgba(255,255,255,0.8)';
    });
    if (el) {
        el.style.background = 'rgba(212,160,23,0.9)';
        el.style.borderColor = 'rgba(212,160,23,0.9)';
        el.style.color = '#0A1628';
    }
    return false;
}
function openLightbox(src, caption) {
    document.getElementById('lb-img').src = src;
    document.getElementById('lb-caption').textContent = caption;
    var ov = document.getElementById('lb-overlay');
    ov.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}
function closeLightbox() {
    document.getElementById('lb-overlay').style.display = 'none';
    document.body.style.overflow = '';
}
document.addEventListener('keydown', function(e){ if(e.key==='Escape') closeLightbox(); });
// Activate from URL hash
document.addEventListener('DOMContentLoaded', function() {
    var hash = window.location.hash.replace('#','');
    var validTabs = ['gallery-tab','downloads-tab','rates-tab','charges-tab'];
    if (hash && validTabs.indexOf(hash) > -1) {
        var pill = document.querySelector('a[href="#' + hash + '"]');
        showTab(hash, pill);
    }
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>

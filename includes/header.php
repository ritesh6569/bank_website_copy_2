<?php
/**
 * Header - Shri Shantappanna Miraji Urban Co-op. Bank Ltd., Chikodi
 * Two-level navbar: utility bar (top) + main nav (sticky)
 */
if (!defined('SITE_URL')) {
    require_once __DIR__ . '/../config.php';
}
$page_title   = isset($page_title)   ? $page_title   : 'Miraji Bank';
$current_page = isset($current_page) ? $current_page : 'home';
$base = rtrim(SITE_URL, '/') . '/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo isset($meta_description) ? htmlspecialchars($meta_description) : 'Shri Shantappanna Miraji Urban Co-op. Bank Ltd., Chikodi - Trusted banking since 1961.'; ?>">
    <meta name="keywords" content="Miraji Bank, Chikodi, Urban Co-operative Bank, fixed deposit, loans, savings, Belagavi Karnataka">
    <meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="<?php echo $base; ?>css/professional-theme.css" rel="stylesheet">
    <style>
    /* ─── Reset / Base ─────────────────────────────────────────── */
    *, *::before, *::after { box-sizing: border-box; }
    body { font-family: 'Inter', sans-serif; margin: 0; }

    /* ─── Utility Bar ───────────────────────────────────────────── */
    .hdr-utility {
        background: #030A16;
        border-bottom: 1px solid rgba(255,255,255,0.06);
        padding: 7px 0;
        font-size: 0.75rem;
        color: rgba(255,255,255,0.58);
        font-family: 'Inter', sans-serif;
    }
    .hdr-utility a {
        color: rgba(255,255,255,0.58);
        text-decoration: none;
        transition: color .2s;
    }
    .hdr-utility a:hover { color: #D4A017; }
    .hdr-utility .util-icon {
        color: #D4A017;
        margin-right: 4px;
        font-size: 0.7rem;
    }

    /* ─── Main Navbar Shell ─────────────────────────────────────── */
    .hdr-main {
        background: #0A1628;
        border-bottom: 2px solid rgba(212,160,23,0.18);
        padding: 0;
        position: sticky;
        top: 0;
        z-index: 1040;
        box-shadow: 0 3px 24px rgba(0,0,0,0.4);
        font-family: 'Inter', sans-serif;
    }
    .hdr-main > .container-lg {
        display: flex;
        align-items: stretch;
        min-height: 66px;
    }

    /* ─── Brand ─────────────────────────────────────────────────── */
    .hdr-brand {
        display: flex;
        align-items: center;
        gap: 0.7rem;
        padding: 0.55rem 0;
        text-decoration: none;
        flex-shrink: 0;
        margin-right: 2rem;
        border-bottom: 3px solid transparent; /* keeps height consistent with nav items */
    }
    .hdr-brand img {
        height: 46px;
        width: auto;
        object-fit: contain;
        display: block;
    }
    .hdr-brand-text { line-height: 1.25; }
    .hdr-brand-text .b-name {
        display: block;
        font-size: 0.8rem;
        font-weight: 800;
        color: #fff;
        letter-spacing: 0.01em;
        white-space: nowrap;
    }
    .hdr-brand-text .b-sub {
        display: block;
        font-size: 0.63rem;
        font-weight: 500;
        color: #D4A017;
        letter-spacing: 0.05em;
        white-space: nowrap;
        margin-top: 2px;
    }

    /* ─── Nav Wrap (desktop: flex row) ─────────────────────────── */
    .hdr-nav-wrap {
        display: flex;
        align-items: stretch;
        flex: 1;
        min-width: 0;
    }

    /* ─── Nav List ──────────────────────────────────────────────── */
    .hdr-nav {
        display: flex;
        align-items: stretch;
        list-style: none;
        margin: 0;
        padding: 0;
        flex: 1;
        min-width: 0;
    }
    .hdr-nav > li {
        display: flex;
        align-items: stretch;
        position: relative;
    }

    /* ─── Nav Links & Toggle Buttons ────────────────────────────── */
    .hdr-nav > li > a,
    .hdr-nav > li > .hdr-dd-toggle {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: rgba(255,255,255,0.72);
        font-size: 0.83rem;
        font-weight: 600;
        letter-spacing: 0.01em;
        padding: 0 1rem;
        text-decoration: none;
        white-space: nowrap;
        background: none;
        border: none;
        border-bottom: 3px solid transparent;
        border-radius: 0;
        cursor: pointer;
        transition: color .2s, background .2s, border-color .2s;
        line-height: 1;
    }
    .hdr-nav > li > a:hover,
    .hdr-nav > li > .hdr-dd-toggle:hover {
        color: #fff;
        background: rgba(255,255,255,0.06);
    }
    .hdr-nav > li > a.active,
    .hdr-nav > li > .hdr-dd-toggle.active {
        color: #D4A017;
        border-bottom-color: #D4A017;
        background: rgba(212,160,23,0.06);
    }

    /* ─── Caret ─────────────────────────────────────────────────── */
    .dd-caret {
        font-size: 0.58rem;
        opacity: 0.55;
        margin-left: 1px;
        transition: transform .22s ease;
    }
    .hdr-nav > li.open > .hdr-dd-toggle .dd-caret {
        transform: rotate(180deg);
    }

    /* ─── Dropdown Panel ────────────────────────────────────────── */
    .hdr-dropdown {
        display: none;
        position: absolute;
        top: calc(100% + 1px);
        left: 0;
        min-width: 230px;
        background: #0D1F3C;
        border: 1px solid rgba(255,255,255,0.09);
        border-top: 3px solid #D4A017;
        border-radius: 0 0 14px 14px;
        padding: 6px 0;
        box-shadow: 0 14px 44px rgba(0,0,0,0.45);
        z-index: 1050;
    }
    .hdr-nav > li.open > .hdr-dropdown {
        display: block;
    }

    /* ─── Dropdown Items ────────────────────────────────────────── */
    .hdr-dropdown a {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        color: rgba(255,255,255,0.7);
        font-size: 0.8rem;
        font-weight: 500;
        padding: 0.6rem 1.1rem;
        text-decoration: none;
        transition: background .15s, color .15s;
        white-space: nowrap;
    }
    .hdr-dropdown a:hover {
        background: rgba(255,255,255,0.06);
        color: #fff;
    }
    .hdr-dropdown a:hover .dd-ico {
        background: rgba(212,160,23,0.22);
    }
    .dd-ico {
        width: 24px;
        height: 24px;
        border-radius: 6px;
        background: rgba(212,160,23,0.11);
        border: 1px solid rgba(212,160,23,0.18);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.63rem;
        color: #D4A017;
        flex-shrink: 0;
        transition: background .15s;
    }
    .dd-divider {
        height: 1px;
        background: rgba(255,255,255,0.07);
        margin: 5px 0;
    }

    /* ─── Desktop CTA Button ────────────────────────────────────── */
    .hdr-cta {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #D4A017;
        color: #0A1628 !important;
        font-size: 0.78rem;
        font-weight: 800;
        letter-spacing: 0.02em;
        padding: 0.48rem 1.1rem;
        border-radius: 8px;
        text-decoration: none;
        white-space: nowrap;
        border: none;
        cursor: pointer;
        align-self: center;
        flex-shrink: 0;
        transition: background .2s, transform .15s;
    }
    .hdr-cta:hover {
        background: #E6B820;
        transform: translateY(-1px);
    }
    .hdr-cta-wrap-desktop {
        display: flex;
        align-items: center;
        padding-left: 1rem;
        flex-shrink: 0;
    }

    /* ─── Mobile Toggler ────────────────────────────────────────── */
    .hdr-toggler {
        display: none;
        background: none;
        border: 1px solid rgba(255,255,255,0.15);
        border-radius: 7px;
        padding: 6px 10px;
        color: #fff;
        font-size: 1.1rem;
        cursor: pointer;
        margin-left: auto;
        align-self: center;
        transition: border-color .2s, background .2s;
    }
    .hdr-toggler:hover {
        border-color: #D4A017;
        background: rgba(212,160,23,0.08);
    }

    /* ─── Mobile Responsive ─────────────────────────────────────── */
    @media (max-width: 991px) {
        .hdr-main > .container-lg {
            flex-wrap: wrap;
            padding-top: 0.4rem;
            padding-bottom: 0.4rem;
        }
        .hdr-toggler {
            display: inline-flex;
            align-items: center;
        }
        .hdr-cta-wrap-desktop {
            display: none !important;
        }
        /* Nav wrap drops to full-width row below brand */
        .hdr-nav-wrap {
            display: none;
            width: 100%;
            flex-direction: column;
            background: #0C1B33;
            border-top: 1px solid rgba(255,255,255,0.07);
            margin: 0 -12px; /* bleed to container edges */
            padding: 0 12px;
        }
        .hdr-nav-wrap.open {
            display: flex;
        }
        .hdr-nav {
            flex-direction: column;
            width: 100%;
        }
        .hdr-nav > li {
            flex-direction: column;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .hdr-nav > li > a,
        .hdr-nav > li > .hdr-dd-toggle {
            padding: 0.8rem 0.25rem;
            border-bottom: none;
            justify-content: space-between;
            width: 100%;
        }
        /* Mobile dropdown: static, indented */
        .hdr-dropdown {
            position: static;
            border: none;
            border-top: none;
            border-radius: 0;
            box-shadow: none;
            background: rgba(255,255,255,0.03);
            min-width: 100%;
            padding: 2px 0 8px 1rem;
        }
        .hdr-dropdown a {
            padding: 0.5rem 0.5rem;
            font-size: 0.82rem;
        }
        .hdr-mobile-cta {
            padding: 0.85rem 0.25rem;
            border-top: 1px solid rgba(255,255,255,0.07);
        }
    }

    @media (max-width: 575px) {
        .hdr-brand img { height: 38px; }
    }
    </style>
</head>
<body>
<div class="hdr-utility d-none d-md-block">
    <div class="container-lg d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex align-items-center gap-3">
            <span><i class="fas fa-map-marker-alt util-icon"></i>944-945, Guruwar Peth, Chikodi, Belagavi - KA 591201</span>
            <span><i class="fas fa-clock util-icon"></i>Mon-Sat: 9:30 AM - 4:30 PM</span>
        </div>
        <div class="d-flex align-items-center gap-3">
            <a href="tel:+918338273169"><i class="fas fa-phone util-icon"></i>+91 83382 73169</a>
            <a href="mailto:shantappanna@mirajibank.com"><i class="fas fa-envelope util-icon"></i>shantappanna@mirajibank.com</a>
            <a href="<?php echo $base; ?>admin/login.php" style="color:#D4A017;font-weight:700;"><i class="fas fa-lock util-icon" style="color:#D4A017;"></i>Admin</a>
        </div>
    </div>
</div>
<header class="hdr-main">
    <div class="container-lg">
        <a class="hdr-brand" href="<?php echo $base; ?>index.php">
            <img src="<?php echo $base; ?>assets/images/logo.png" alt="Miraji Bank Logo">
            <div class="hdr-brand-text d-none d-sm-block">
                <span class="b-name">Shri Shantappanna Miraji</span>
                <span class="b-sub">Urban Co-op. Bank Ltd., Chikodi</span>
            </div>
        </a>
        <button class="hdr-toggler" id="hdrToggler" aria-label="Toggle navigation" onclick="toggleMobileMenu()">
            <i class="fas fa-bars" id="hdrToggleIcon"></i>
        </button>
        <div class="hdr-nav-wrap" id="hdrNavWrap">
            <ul class="hdr-nav">
                <li>
                    <a href="<?php echo $base; ?>index.php" class="<?php echo $current_page==='home'?'active':''; ?>">
                        <i class="fas fa-home" style="font-size:0.72rem;"></i> Home
                    </a>
                </li>
                <li id="dd-about">
                    <button class="hdr-dd-toggle <?php echo $current_page==='about'?'active':''; ?>" onclick="toggleDD('dd-about')">
                        About Us <i class="fas fa-chevron-down dd-caret"></i>
                    </button>
                    <div class="hdr-dropdown">
                        <a href="<?php echo $base; ?>pages/about.php#the-bank"><span class="dd-ico"><i class="fas fa-university"></i></span>The Bank</a>
                        <a href="<?php echo $base; ?>pages/about.php#our-founder"><span class="dd-ico"><i class="fas fa-star"></i></span>Our Founder</a>
                        <a href="<?php echo $base; ?>pages/about.php#chairman"><span class="dd-ico"><i class="fas fa-user-tie"></i></span>Chairman</a>
                        <div class="dd-divider"></div>
                        <a href="<?php echo $base; ?>pages/about.php#board-of-directors"><span class="dd-ico"><i class="fas fa-users"></i></span>Board of Directors</a>
                        <a href="<?php echo $base; ?>pages/about.php#board-of-management"><span class="dd-ico"><i class="fas fa-sitemap"></i></span>Board of Management</a>
                        <a href="<?php echo $base; ?>pages/about.php#general-manager"><span class="dd-ico"><i class="fas fa-id-badge"></i></span>General Manager</a>
                    </div>
                </li>
                <li id="dd-deposits">
                    <button class="hdr-dd-toggle <?php echo $current_page==='deposits'?'active':''; ?>" onclick="toggleDD('dd-deposits')">
                        Deposits <i class="fas fa-chevron-down dd-caret"></i>
                    </button>
                    <div class="hdr-dropdown">
                        <a href="<?php echo $base; ?>pages/deposits.php#savings"><span class="dd-ico"><i class="fas fa-piggy-bank"></i></span>Savings Account</a>
                        <a href="<?php echo $base; ?>pages/deposits.php#current"><span class="dd-ico"><i class="fas fa-briefcase"></i></span>Current Account</a>
                        <a href="<?php echo $base; ?>pages/deposits.php#fixed"><span class="dd-ico"><i class="fas fa-lock"></i></span>Fixed Deposit</a>
                        <div class="dd-divider"></div>
                        <a href="<?php echo $base; ?>pages/deposits.php#recurring"><span class="dd-ico"><i class="fas fa-sync-alt"></i></span>Recurring Deposit</a>
                        <a href="<?php echo $base; ?>pages/deposits.php#kalyan"><span class="dd-ico"><i class="fas fa-heart"></i></span>Kalyan Deposit</a>
                        <a href="<?php echo $base; ?>pages/deposits.php#pigmy"><span class="dd-ico"><i class="fas fa-coins"></i></span>Pigmy Deposit</a>
                    </div>
                </li>
                <li id="dd-loans">
                    <button class="hdr-dd-toggle <?php echo $current_page==='loans'?'active':''; ?>" onclick="toggleDD('dd-loans')">
                        Loans <i class="fas fa-chevron-down dd-caret"></i>
                    </button>
                    <div class="hdr-dropdown">
                        <a href="<?php echo $base; ?>pages/loans.php#gold"><span class="dd-ico"><i class="fas fa-gem"></i></span>Gold Loan</a>
                        <a href="<?php echo $base; ?>pages/loans.php#personal"><span class="dd-ico"><i class="fas fa-user"></i></span>Personal Loan</a>
                        <a href="<?php echo $base; ?>pages/loans.php#housing"><span class="dd-ico"><i class="fas fa-home"></i></span>Housing Loan</a>
                        <div class="dd-divider"></div>
                        <a href="<?php echo $base; ?>pages/loans.php#vehicle"><span class="dd-ico"><i class="fas fa-car"></i></span>Vehicle Loan</a>
                        <a href="<?php echo $base; ?>pages/loans.php#cash-credit"><span class="dd-ico"><i class="fas fa-money-bill-wave"></i></span>Cash Credit</a>
                        <a href="<?php echo $base; ?>pages/loans.php#msme"><span class="dd-ico"><i class="fas fa-industry"></i></span>MSME / Business</a>
                    </div>
                </li>
                <li id="dd-services">
                    <button class="hdr-dd-toggle <?php echo $current_page==='services'?'active':''; ?>" onclick="toggleDD('dd-services')">
                        Services <i class="fas fa-chevron-down dd-caret"></i>
                    </button>
                    <div class="hdr-dropdown">
                        <a href="<?php echo $base; ?>pages/services.php#cts"><span class="dd-ico"><i class="fas fa-file-invoice"></i></span>Cheque (CTS)</a>
                        <a href="<?php echo $base; ?>pages/services.php#rtgs-neft"><span class="dd-ico"><i class="fas fa-exchange-alt"></i></span>RTGS / NEFT</a>
                        <a href="<?php echo $base; ?>pages/services.php#emi"><span class="dd-ico"><i class="fas fa-calculator"></i></span>EMI Collection</a>
                        <a href="<?php echo $base; ?>pages/services.php#pay-order"><span class="dd-ico"><i class="fas fa-stamp"></i></span>Pay Order</a>
                        <a href="<?php echo $base; ?>pages/services.php#branches"><span class="dd-ico"><i class="fas fa-map-marked-alt"></i></span>Branch Network</a>
                    </div>
                </li>
                <li id="dd-media">
                    <button class="hdr-dd-toggle <?php echo $current_page==='media'?'active':''; ?>" onclick="toggleDD('dd-media')">
                        Media <i class="fas fa-chevron-down dd-caret"></i>
                    </button>
                    <div class="hdr-dropdown">
                        <a href="<?php echo $base; ?>pages/media.php#gallery-tab"><span class="dd-ico"><i class="fas fa-images"></i></span>Gallery</a>
                        <a href="<?php echo $base; ?>pages/media.php#downloads-tab"><span class="dd-ico"><i class="fas fa-download"></i></span>Downloads</a>
                        <a href="<?php echo $base; ?>pages/media.php#rates-tab"><span class="dd-ico"><i class="fas fa-percent"></i></span>Interest Rates</a>
                        <a href="<?php echo $base; ?>pages/media.php#charges-tab"><span class="dd-ico"><i class="fas fa-receipt"></i></span>Service Charges</a>
                    </div>
                </li>
                <li>
                    <a href="<?php echo $base; ?>pages/contact.php" class="<?php echo $current_page==='contact'?'active':''; ?>">
                        Contact Us
                    </a>
                </li>
            </ul>
            <div class="hdr-mobile-cta d-lg-none">
                <a href="<?php echo $base; ?>admin/login.php" class="hdr-cta" style="display:inline-flex;">
                    <i class="fas fa-lock"></i> Admin Login
                </a>
            </div>
        </div>
        <div class="hdr-cta-wrap-desktop d-none d-lg-flex align-items-center ms-2">
            <a href="<?php echo $base; ?>pages/contact.php" class="hdr-cta">
                <i class="fas fa-paper-plane"></i> Enquire
            </a>
        </div>
    </div>
</header>
<script>
function toggleMobileMenu(){var w=document.getElementById('hdrNavWrap'),i=document.getElementById('hdrToggleIcon');w.classList.toggle('open');i.className=w.classList.contains('open')?'fas fa-times':'fas fa-bars';}
function toggleDD(id){var li=document.getElementById(id);if(!li)return;var was=li.classList.contains('open');document.querySelectorAll('.hdr-nav>li.open').forEach(function(e){e.classList.remove('open');});if(!was)li.classList.add('open');}
document.addEventListener('click',function(e){if(!e.target.closest('.hdr-nav>li'))document.querySelectorAll('.hdr-nav>li.open').forEach(function(e){e.classList.remove('open');});});
document.addEventListener('keydown',function(e){if(e.key==='Escape'){document.querySelectorAll('.hdr-nav>li.open').forEach(function(el){el.classList.remove('open');});var w=document.getElementById('hdrNavWrap');if(w)w.classList.remove('open');var i=document.getElementById('hdrToggleIcon');if(i)i.className='fas fa-bars';}});
if(window.innerWidth>=992){document.querySelectorAll('.hdr-nav>li').forEach(function(li){li.addEventListener('mouseenter',function(){document.querySelectorAll('.hdr-nav>li.open').forEach(function(e){e.classList.remove('open');});if(li.querySelector('.hdr-dropdown'))li.classList.add('open');});li.addEventListener('mouseleave',function(){li.classList.remove('open');});});}
</script>
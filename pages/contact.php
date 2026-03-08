<?php
/**
 * Contact Us - Shri Shantappanna Miraji Urban Co-op. Bank Ltd.
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/db.php';

$page_title = 'Contact Us | Miraji Bank';
$current_page = 'contact';
$meta_description = 'Get in touch with Shri Shantappanna Miraji Urban Co-op. Bank Ltd., Chikodi. Phone, email, and address.';

$form_submitted = false;
$form_message = '';
$form_message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_form'])) {
    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $phone   = trim($_POST['phone']   ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($message) || empty($subject)) {
        $form_message = 'Please fill in all required fields.';
        $form_message_type = 'danger';
    } elseif (!isValidEmail($email)) {
        $form_message = 'Please enter a valid email address.';
        $form_message_type = 'danger';
    } else {
        try {
            $pdo  = getDBConnection();
            $stmt = $pdo->prepare("INSERT INTO contact_submissions (name, email, phone, subject, message, status) VALUES (?, ?, ?, ?, ?, 'new')");
            if ($stmt->execute([$name, $email, $phone, $subject, $message])) {
                $form_submitted  = true;
                $form_message    = 'Thank you! Your message has been received. We will respond within 1-2 business days.';
                $form_message_type = 'success';
            } else {
                $form_message = 'There was a problem sending your message. Please try again.';
                $form_message_type = 'danger';
            }
        } catch (Exception $e) {
            error_log('Contact form error: ' . $e->getMessage());
            $form_message = 'Service temporarily unavailable. Please call us directly.';
            $form_message_type = 'warning';
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<!-- ══ PAGE HEADER ══ -->
<section style="background:linear-gradient(160deg,#0A1628 0%,#1E3A6E 100%);padding:4.5rem 0 3.5rem;position:relative;overflow:hidden;">
    <div style="position:absolute;right:-80px;top:-80px;width:360px;height:360px;border-radius:50%;border:1px solid rgba(212,160,23,0.1);pointer-events:none;"></div>
    <div class="container-lg" style="position:relative;z-index:1;">
        <nav aria-label="breadcrumb" style="margin-bottom:1rem;">
            <ol class="breadcrumb mb-0" style="background:none;padding:0;">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>" style="color:rgba(255,255,255,0.55);text-decoration:none;font-size:0.8rem;">Home</a></li>
                <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.85);font-size:0.8rem;">Contact Us</li>
            </ol>
        </nav>
        <div style="display:inline-block;background:rgba(212,160,23,0.15);border:1px solid rgba(212,160,23,0.3);color:#D4A017;font-size:0.7rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;padding:0.3rem 0.9rem;border-radius:20px;margin-bottom:1rem;">Get In Touch</div>
        <h1 style="font-size:clamp(1.8rem,4vw,2.8rem);font-weight:800;color:#fff;line-height:1.2;margin-bottom:0.75rem;">We'd Love to Hear <br><span style="color:#D4A017;">from You</span></h1>
        <p style="color:rgba(255,255,255,0.65);font-size:0.97rem;max-width:500px;line-height:1.75;margin:0;">
            Whether it's a query, feedback, or you'd like to open an account — our team is always available.
        </p>
    </div>
</section>


<!-- ══ QUICK CONTACT STRIP ══ -->
<div style="background:#D4A017;">
    <div class="container-lg">
        <div class="row g-0">
            <?php foreach([['fa-phone','Call Us','+91 83382 73169 | +91 84949 03886'],['fa-envelope','Email Us','shantappanna@mirajibank.com'],['fa-clock','Working Hours','Mon–Sat: 9:30 AM – 4:30 PM']] as $qi): ?>
            <div class="col-md-4" style="padding:1rem 1.5rem;border-right:1px solid rgba(10,22,40,0.1);">
                <div style="display:flex;align-items:center;gap:0.75rem;">
                    <i class="fas <?php echo $qi[0]; ?>" style="color:#0A1628;font-size:1.1rem;"></i>
                    <div>
                        <div style="font-size:0.65rem;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:rgba(10,22,40,0.6);"><?php echo $qi[1]; ?></div>
                        <div style="font-size:0.85rem;font-weight:700;color:#0A1628;"><?php echo $qi[2]; ?></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>


<!-- ══ MAIN CONTENT ══ -->
<section style="background:#F4F6FA;padding:5rem 0;">
    <div class="container-lg">
        <div class="row g-5">

            <!-- Contact Form -->
            <div class="col-lg-7">
                <div style="background:#fff;border-radius:20px;padding:2.5rem;border:1px solid #E8EDF6;box-shadow:0 4px 24px rgba(10,22,40,0.06);">
                    <h3 style="font-weight:800;color:#0A1628;margin-bottom:0.5rem;">Send Us a Message</h3>
                    <p style="color:#64748B;font-size:0.9rem;margin-bottom:2rem;">We respond within 1–2 business days.</p>

                    <?php if (!empty($form_message)): ?>
                    <div style="background:<?php echo $form_message_type==='success'?'#ECFDF5':'($form_message_type==="danger"?"#FEF2F2":"#FFFBEB")'; ?>;border:1px solid <?php echo $form_message_type==='success'?'#A7F3D0':'($form_message_type==="danger"?"#FECACA":"#FDE68A")'; ?>;border-radius:10px;padding:1rem 1.25rem;margin-bottom:1.5rem;display:flex;align-items:flex-start;gap:0.75rem;">
                        <i class="fas <?php echo $form_message_type==='success'?'fa-check-circle':'fa-exclamation-triangle'; ?>" style="color:<?php echo $form_message_type==='success'?'#059669':'#DC2626'; ?>;font-size:1rem;margin-top:2px;flex-shrink:0;"></i>
                        <p style="margin:0;color:<?php echo $form_message_type==='success'?'#065F46':'#991B1B'; ?>;font-size:0.9rem;line-height:1.6;"><?php echo htmlspecialchars($form_message); ?></p>
                    </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <input type="hidden" name="contact_form" value="1">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label style="display:block;font-size:0.8rem;font-weight:700;color:#0A1628;margin-bottom:0.4rem;">Full Name <span style="color:#DC2626;">*</span></label>
                                <input type="text" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" placeholder="Your full name" required style="width:100%;padding:0.7rem 1rem;border:1.5px solid #E8EDF6;border-radius:9px;font-size:0.9rem;outline:none;transition:border-color 0.2s;" onfocus="this.style.borderColor='#1E3A6E'" onblur="this.style.borderColor='#E8EDF6'">
                            </div>
                            <div class="col-md-6">
                                <label style="display:block;font-size:0.8rem;font-weight:700;color:#0A1628;margin-bottom:0.4rem;">Email Address <span style="color:#DC2626;">*</span></label>
                                <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" placeholder="you@email.com" required style="width:100%;padding:0.7rem 1rem;border:1.5px solid #E8EDF6;border-radius:9px;font-size:0.9rem;outline:none;transition:border-color 0.2s;" onfocus="this.style.borderColor='#1E3A6E'" onblur="this.style.borderColor='#E8EDF6'">
                            </div>
                            <div class="col-md-6">
                                <label style="display:block;font-size:0.8rem;font-weight:700;color:#0A1628;margin-bottom:0.4rem;">Phone Number</label>
                                <input type="tel" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" placeholder="+91 XXXXX XXXXX" style="width:100%;padding:0.7rem 1rem;border:1.5px solid #E8EDF6;border-radius:9px;font-size:0.9rem;outline:none;transition:border-color 0.2s;" onfocus="this.style.borderColor='#1E3A6E'" onblur="this.style.borderColor='#E8EDF6'">
                            </div>
                            <div class="col-md-6">
                                <label style="display:block;font-size:0.8rem;font-weight:700;color:#0A1628;margin-bottom:0.4rem;">Subject <span style="color:#DC2626;">*</span></label>
                                <select name="subject" required style="width:100%;padding:0.7rem 1rem;border:1.5px solid #E8EDF6;border-radius:9px;font-size:0.9rem;outline:none;background:#fff;transition:border-color 0.2s;" onfocus="this.style.borderColor='#1E3A6E'" onblur="this.style.borderColor='#E8EDF6'">
                                    <option value="">-- Select Subject --</option>
                                    <option <?php echo ($_POST['subject']??'')==='Account Enquiry'?'selected':''; ?>>Account Enquiry</option>
                                    <option <?php echo ($_POST['subject']??'')==='Loan Enquiry'?'selected':''; ?>>Loan Enquiry</option>
                                    <option <?php echo ($_POST['subject']??'')==='Deposit Enquiry'?'selected':''; ?>>Deposit Enquiry</option>
                                    <option <?php echo ($_POST['subject']??'')==='Service Feedback'?'selected':''; ?>>Service Feedback</option>
                                    <option <?php echo ($_POST['subject']??'')==='General Query'?'selected':''; ?>>General Query</option>
                                    <option <?php echo ($_POST['subject']??'')==='Other'?'selected':''; ?>>Other</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label style="display:block;font-size:0.8rem;font-weight:700;color:#0A1628;margin-bottom:0.4rem;">Message <span style="color:#DC2626;">*</span></label>
                                <textarea name="message" rows="5" placeholder="Write your message here..." required style="width:100%;padding:0.7rem 1rem;border:1.5px solid #E8EDF6;border-radius:9px;font-size:0.9rem;outline:none;resize:vertical;transition:border-color 0.2s;" onfocus="this.style.borderColor='#1E3A6E'" onblur="this.style.borderColor='#E8EDF6'"><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" style="display:inline-flex;align-items:center;gap:0.5rem;background:#0A1628;color:#fff;padding:0.85rem 2rem;border-radius:9px;border:none;font-weight:700;font-size:0.95rem;cursor:pointer;transition:background 0.2s;" onmouseover="this.style.background='#1E3A6E'" onmouseout="this.style.background='#0A1628'">
                                    <i class="fas fa-paper-plane"></i> Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Sidebar Info -->
            <div class="col-lg-5">

                <!-- Visit us card -->
                <div style="background:#0A1628;border-radius:18px;padding:2rem;margin-bottom:1.25rem;">
                    <h5 style="color:#fff;font-weight:800;margin-bottom:1.25rem;display:flex;align-items:center;gap:0.6rem;">
                        <i class="fas fa-university" style="color:#D4A017;"></i> Head Office
                    </h5>
                    <div style="display:flex;flex-direction:column;gap:1rem;">
                        <?php foreach([
                            ['fa-map-marker-alt','Address','944-945, Guruwar Peth Chikodi, Belagavi, Karnataka 591201'],
                            ['fa-phone','Phone','+91 83382 73169 &nbsp;|&nbsp; +91 84949 03886'],
                            ['fa-envelope','Email','shantappanna@mirajibank.com'],
                            ['fa-globe','Website','www.shantappannamirajibank.com'],
                        ] as $ci): ?>
                        <div style="display:flex;align-items:flex-start;gap:0.85rem;">
                            <div style="width:36px;height:36px;border-radius:9px;background:rgba(212,160,23,0.15);border:1px solid rgba(212,160,23,0.25);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="fas <?php echo $ci[0]; ?>" style="color:#D4A017;font-size:0.85rem;"></i>
                            </div>
                            <div>
                                <div style="color:rgba(255,255,255,0.5);font-size:0.68rem;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;"><?php echo $ci[1]; ?></div>
                                <div style="color:#fff;font-size:0.86rem;margin-top:2px;line-height:1.5;"><?php echo $ci[2]; ?></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Working Hours -->
                <div style="background:#fff;border-radius:18px;padding:2rem;border:1px solid #E8EDF6;margin-bottom:1.25rem;">
                    <h5 style="font-weight:800;color:#0A1628;margin-bottom:1.25rem;display:flex;align-items:center;gap:0.6rem;">
                        <i class="fas fa-clock" style="color:#D4A017;"></i> Working Hours
                    </h5>
                    <div style="display:flex;flex-direction:column;gap:0.5rem;">
                        <?php foreach([
                            ['Monday – Friday',  '9:30 AM – 4:30 PM', true],
                            ['Saturday',         '9:30 AM – 2:30 PM', true],
                            ['Sunday',           'Closed',             false],
                            ['Public Holidays',  'Closed',             false],
                        ] as $hr): ?>
                        <div style="display:flex;justify-content:space-between;align-items:center;padding:0.5rem 0;border-bottom:1px solid #F4F6FA;">
                            <span style="color:#4A5568;font-size:0.86rem;"><?php echo $hr[0]; ?></span>
                            <span style="color:<?php echo $hr[2]?'#1E3A6E':'#DC2626'; ?>;font-weight:700;font-size:0.86rem;"><?php echo $hr[1]; ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Emergency -->
                <div style="background:linear-gradient(135deg,#D4A017,#E6B220);border-radius:18px;padding:1.5rem 2rem;text-align:center;">
                    <i class="fas fa-headset" style="font-size:2rem;color:#0A1628;margin-bottom:0.75rem;display:block;"></i>
                    <h6 style="font-weight:800;color:#0A1628;margin-bottom:0.25rem;">Customer Support</h6>
                    <p style="color:rgba(10,22,40,0.7);font-size:0.82rem;margin-bottom:0.75rem;">For urgent banking matters</p>
                    <a href="tel:+918338273169" style="display:inline-block;background:#0A1628;color:#fff;padding:0.6rem 1.25rem;border-radius:8px;font-weight:700;font-size:0.88rem;text-decoration:none;">
                        <i class="fas fa-phone me-1"></i> Call Now
                    </a>
                </div>

            </div>

        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>

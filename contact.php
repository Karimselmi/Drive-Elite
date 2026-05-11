<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

$pageTitle = 'Contact — DriveElite';

$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // In production: send email via mail() or SMTP
    $name    = sanitize($conn, $_POST['name']);
    $email   = sanitize($conn, $_POST['email']);
    $subject = sanitize($conn, $_POST['subject']);
    $message = sanitize($conn, $_POST['message']);

    // Simulate sending
    if ($name && $email && $message) {
        $success = true;
        flash('success', 'Message sent! We\'ll get back to you within 24 hours.');
        header('Location: contact.php');
        exit;
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="page-hero">
    <div class="page-hero-content">
        <div class="page-hero-tag">◈ Get In Touch</div>
        <h1 class="page-hero-title">Contact Us</h1>
        <p class="page-hero-sub">We're here to help. Reach out anytime.</p>
    </div>
</div>

<div class="section">
    <div class="contact-grid">
        <div class="contact-info">
            <div class="section-tag">— Reach Us</div>
            <h2 class="section-title" style="margin-bottom:16px">Let's Talk</h2>
            <p style="color:var(--text-secondary);line-height:1.8;margin-bottom:36px">
                Whether you have a question about our fleet, need help with a booking, or just want to say hello — our team is ready to assist you.
            </p>
            <div class="contact-detail">
                <div class="contact-detail-icon"><i class="fa fa-map-marker-alt"></i></div>
                <div>
                    <h4>Location</h4>
                    <p>Avenue Habib Bourguiba, Tunis 1000, Tunisia</p>
                </div>
            </div>
            <div class="contact-detail">
                <div class="contact-detail-icon"><i class="fa fa-phone"></i></div>
                <div>
                    <h4>Phone</h4>
                    <p>+216 51 829 102</p>
                    <p>+216 99 427 180(WhatsApp)</p>
                </div>
            </div>
            <div class="contact-detail">
                <div class="contact-detail-icon"><i class="fa fa-envelope"></i></div>
                <div>
                    <h4>Email</h4>
                    <p>hello@driveelite.tn</p>
                    <p>reservations@driveelite.tn</p>
                </div>
            </div>
            <div class="contact-detail">
                <div class="contact-detail-icon"><i class="fa fa-clock"></i></div>
                <div>
                    <h4>Hours</h4>
                    <p>Mon – Sat: 8:00 AM – 8:00 PM</p>
                    <p>Sunday: 9:00 AM – 5:00 PM</p>
                </div>
            </div>

            <!-- Map placeholder -->
            <div style="margin-top:32px;background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);overflow:hidden;aspect-ratio:16/9;display:flex;align-items:center;justify-content:center">
                <div style="text-align:center;color:var(--text-secondary)">
                    <i class="fa fa-map" style="font-size:2rem;color:var(--accent);margin-bottom:8px;display:block"></i>
                    <p style="font-size:0.875rem">Tunis, Tunisia</p>
                    <p style="font-size:0.8rem;color:var(--text-muted)">Embed Google Maps here</p>
                </div>
            </div>
        </div>

        <div class="contact-form-wrap">
            <h3>Send a Message</h3>
            <form method="POST">
                <div class="form-group">
                    <label class="form-label">Your Name</label>
                    <div class="input-wrap">
                        <i class="fa fa-user input-icon"></i>
                        <input type="text" name="name" class="form-control" placeholder="John Doe" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <div class="input-wrap">
                        <i class="fa fa-envelope input-icon"></i>
                        <input type="email" name="email" class="form-control" placeholder="your@email.com" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Subject</label>
                    <div class="input-wrap">
                        <i class="fa fa-tag input-icon"></i>
                        <select name="subject" class="form-control">
                            <option>General Inquiry</option>
                            <option>Reservation Question</option>
                            <option>Fleet Information</option>
                            <option>Pricing & Packages</option>
                            <option>Complaint / Feedback</option>
                            <option>Partnership</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Message</label>
                    <textarea name="message" class="form-control" rows="6"
                              placeholder="How can we help you?" required></textarea>
                </div>
                <button type="submit" class="btn-primary btn-full">
                    <i class="fa fa-paper-plane"></i> Send Message
                </button>
            </form>
        </div>
    </div>
</div>

<!-- FAQ -->
<div style="background:var(--bg-card);border-top:1px solid var(--border);padding:80px 40px">
    <div style="max-width:800px;margin:0 auto">
        <div class="section-tag" style="text-align:center">— FAQ</div>
        <h2 class="section-title" style="text-align:center;margin-bottom:40px">Common Questions</h2>
        <?php
        $faqs = [
            ["What documents do I need to rent a car?", "You need a valid driver's license (minimum 2 years), your national ID or passport, and a credit card for the deposit."],
            ["Is there a minimum age?", "The minimum age to rent a car with us is 21 years old. For luxury and sports vehicles, the minimum age is 25."],
            ["Can I cancel my reservation?", "Yes. Cancellations made 48+ hours before the pickup date are free. Later cancellations may incur a fee."],
            ["Is insurance included?", "Yes, basic comprehensive insurance is included in all rentals. Additional coverage options are available."],
            ["Do you offer airport pickup?", "Yes, we offer pickup and delivery to Tunis-Carthage Airport. Contact us to arrange this service."],
        ];
        foreach ($faqs as $i => [$q, $a]):
        ?>
        <div style="border:1px solid var(--border);border-radius:var(--radius);margin-bottom:12px;overflow:hidden">
            <button onclick="this.nextElementSibling.style.display=this.nextElementSibling.style.display==='none'?'':'none';this.querySelector('.fa').className='fa fa-'+(this.nextElementSibling.style.display===''?'minus':'plus')"
                    style="width:100%;display:flex;justify-content:space-between;align-items:center;padding:16px 20px;background:var(--bg-elevated);border:none;color:var(--text-primary);font-family:var(--font-body);font-size:0.95rem;font-weight:600;cursor:pointer;text-align:left">
                <?= htmlspecialchars($q) ?>
                <i class="fa fa-plus" style="color:var(--accent);flex-shrink:0;margin-left:16px"></i>
            </button>
            <div style="padding:16px 20px;color:var(--text-secondary);font-size:0.9rem;line-height:1.7;display:none">
                <?= htmlspecialchars($a) ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
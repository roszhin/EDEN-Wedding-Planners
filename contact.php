<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

$pageTitle = "Contact Us";
$activePage = "contact";
include 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    if (!empty($name) && !empty($email) && !empty($message)) {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'edenweddinggroups1@gmail.com'; // your Gmail
            $mail->Password = 'your-app-password'; // use app password
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom($email, $name);
            $mail->addAddress('edenweddinggroups1@gmail.com', 'Eden Wedding');

            $mail->isHTML(false);
            $mail->Subject = "Contact Form Submission: $subject";
            $mail->Body    = "Name: $name\nEmail: $email\nPhone: $phone\n\nMessage:\n$message";

            $mail->send();
            $success = true;
        } catch (Exception $e) {
            $error = "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    } else {
        $error = "Please fill in all required fields.";
    }
}
?>

<style>
.page-header {
    background: url('images/contact.jpeg') center/cover no-repeat;
    padding: 160px 0 100px;
    color: white;
    text-align: center;
    position: relative;
    overflow: hidden;
    border-bottom: 4px solid #d4af37;
}
.page-header::before {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.5);
    z-index: 0;
}
.page-header .container {
    position: relative;
    z-index: 1;
}
.contact-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
    gap: 40px;
    padding: 60px 0;
}
.contact-info, .contact-form {
    background: #ffffff;
    padding: 40px;
    border-radius: 16px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    transition: transform 0.3s ease;
}
.contact-info:hover, .contact-form:hover {
    transform: translateY(-5px);
}
.contact-method {
    display: flex;
    align-items: flex-start;
    margin-bottom: 25px;
}
.contact-icon {
    font-size: 1.8rem;
    margin-right: 18px;
    color: #d4af37;
    margin-top: 4px;
}
.form-group {
    margin-bottom: 25px;
}
.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #333;
}
.form-group input, .form-group select, .form-group textarea {
    width: 100%;
    padding: 12px 14px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 1rem;
    transition: border-color 0.2s ease;
}
.form-group input:focus, .form-group select:focus, .form-group textarea:focus {
    outline: none;
    border-color: #d4af37;
}
.alert.success {
    background-color: #d4edda;
    color: #155724;
    padding: 12px;
    margin-bottom: 20px;
    border-radius: 8px;
}
.alert.error {
    background-color: #f8d7da;
    color: #721c24;
    padding: 12px;
    margin-bottom: 20px;
    border-radius: 8px;
}
.map-section {
    padding: 60px 0;
    background: #f8f9fa;
    text-align: center;
    border-top: 2px solid #eee;
}
.map-section .container {
    max-width: 1000px;
    margin: auto;
}
.map-section h2 {
    font-size: 2.2rem;
    margin-bottom: 30px;
    color: #333;
}
.map-container iframe {
    width: 100%;
    height: 450px;
    border: none;
    border-radius: 16px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
}
</style>

<section class="page-header">
    <div class="container">
        <h1>Contact Us</h1>
        <p>We'd love to hear from you</p>
    </div>
</section>

<section class="contact-section">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-info">
                <h2>Get in Touch</h2>
                <p>Have questions about our services or ready to start planning your wedding? Reach out via the form or contact info below.</p>

                <div class="contact-method">
                    <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="contact-details">
                        <h3>Our Office</h3>
                        <p>Kolemcode Road, Urambu, near Fathima Traders</p>
                    </div>
                </div>

                <div class="contact-method">
                    <div class="contact-icon"><i class="fas fa-phone"></i></div>
                    <div class="contact-details">
                        <h3>Call Us</h3>
                        <p>+91 9750372642</p>
                    </div>
                </div>

                <div class="contact-method">
                    <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                    <div class="contact-details">
                        <h3>Email Us</h3>
                        <p>edenweddinggroups1@gmail.com</p>
                    </div>
                </div>

                <div class="contact-method">
                    <div class="contact-icon"><i class="fas fa-clock"></i></div>
                    <div class="contact-details">
                        <h3>Working Hours</h3>
                        <p>Mon - Fri: 9am - 6pm<br>Saturday: 10am - 4pm<br>Sunday: Closed</p>
                    </div>
                </div>
            </div>

            <div class="contact-form">
                <h2>Send Us a Message</h2>
                <?php if (isset($success)): ?>
                    <div class="alert success">Thank you for your message! We'll get back to you soon.</div>
                <?php elseif (isset($error)): ?>
                    <div class="alert error"><?php echo $error; ?></div>
                <?php endif; ?>

                <form action="contact.php" method="POST">
                    <div class="form-group">
                        <label for="name">Your Name *</label>
                        <input type="text" id="name" name="name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Your Email *</label>
                        <input type="email" id="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone">
                    </div>

                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <select id="subject" name="subject">
                            <option value="General Inquiry">General Inquiry</option>
                            <option value="Wedding Planning">Wedding Planning</option>
                            <option value="Stage Decoration">Stage Decoration</option>
                            <option value="Catering">Catering</option>
                            <option value="Snack Stations">Snack Stations</option>
                            <option value="Bridal Makeup">Bridal Makeup</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="message">Your Message *</label>
                        <textarea id="message" name="message" rows="5" required></textarea>
                    </div>

                    <button type="submit" class="btn-primary">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
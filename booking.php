<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';
require 'phpmailer/src/Exception.php';

$pageTitle = "Booking";
$activePage = "booking";
include 'includes/header.php';

// Initialize variables
$name = $email = $phone = $event_date = $message = '';
$services = [];
$guests = '';
$success = false;
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars($_POST['name'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars($_POST['phone'] ?? '');
    $event_date = htmlspecialchars($_POST['event_date'] ?? '');
    $services = $_POST['services'] ?? [];
    $guests = intval($_POST['guests'] ?? 0);
    $message = htmlspecialchars($_POST['message'] ?? '');

    if (empty($name)) {
        $error = "Please enter your name";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address";
    } elseif (empty($phone)) {
        $error = "Please enter your phone number";
    } elseif (empty($event_date)) {
        $error = "Please select your event date";
    } elseif (empty($services)) {
        $error = "Please select at least one service";
    } elseif ($guests < 1) {
        $error = "Please enter number of guests";
    }

    if (empty($error)) {
        $services_str = implode(', ', $services);

        $stmt = $conn->prepare("INSERT INTO bookings (name, email, phone, event_date, services, guests, message) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssis", $name, $email, $phone, $event_date, $services_str, $guests, $message);

        if ($stmt->execute()) {
            $success = true;

            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'edenweddinggroups1@gmail.com';
                $mail->Password = 'your-app-password';
                $mail->SMTPSecure = 'tls';
                $mail->Port = 587;

                $mail->setFrom('edenweddinggroups1@gmail.com', 'EDED Wedding Planners');
                $mail->addAddress($email);

                $mail->isHTML(true);
                $mail->Subject = "Your Wedding Booking Confirmation";
                $mail->Body = "<h2>Thank You for Booking!</h2><p>Dear $name,</p><p>We have received your booking details as below:</p><ul><li><strong>Event Date:</strong> $event_date</li><li><strong>Services:</strong> $services_str</li><li><strong>Guests:</strong> $guests</li></ul><p>We'll contact you shortly to discuss further.</p><p>Warm regards,<br>EDED Team</p>";

                $mail->send();
            } catch (Exception $e) {
                $error = "Booking saved but email not sent. Error: {$mail->ErrorInfo}";
            }

            $name = $email = $phone = $event_date = $message = '';
            $services = [];
            $guests = '';
        } else {
            $error = "There was an error submitting your booking. Please try again.";
        }
        $stmt->close();
    }
}
?>
<!-- Rest of your HTML/PHP code remains the same -->
<section class="page-header">
    <div class="container">
        <h1 class="animate__animated animate__fadeInDown"><p style="margin-left: 40px;">Book Our Services</p></h1>
        <p style="margin-left: 40px;"> <class="animate__animated animate__fadeInUp">Let's make your dream wedding come true</p>
    </div>
</section>

<section class="booking-section">
    <div class="container">
        <?php if ($success): ?>
            <div class="booking-success animate__animated animate__fadeIn">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2>Thank You for Your Booking!</h2>
                <p>We've received your booking details and will contact you shortly to confirm.</p>
                <p>A confirmation has been sent to your email.</p>
                <a href="index.php" class="btn-primary">Back to Home</a>
            </div>
        <?php else: ?>
            <div class="booking-form-container animate__animated animate__fadeIn">
                <?php if ($error): ?>
                    <div class="alert error animate__animated animate__shakeX">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <form id="bookingForm" method="POST" class="booking-form">
                    <div class="form-step active" data-step="1">
                        <h2 class="step-title">Your Information</h2>
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" value="<?php echo $name; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" value="<?php echo $email; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" value="<?php echo $phone; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="event_date">Event Date *</label>
                            <input type="date" id="event_date" name="event_date" value="<?php echo $event_date; ?>" min="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="form-navigation">
                            <button type="button" class="btn-next">Next <i class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>
                    
                    <div class="form-step" data-step="2">
                        <h2 class="step-title">Services Needed</h2>
                        <div class="services-grid">
                            <div class="service-option">
                                <input type="checkbox" id="service1" name="services[]" value="Stage Decoration" <?php echo in_array('Stage Decoration', $services) ? 'checked' : ''; ?>>
                                <label for="service1">
                                    <i class="fas fa-archway service-icon"></i>
                                    <span>Stage Decoration</span>
                                </label>
                            </div>
                            <div class="service-option">
                                <input type="checkbox" id="service2" name="services[]" value="Catering Services" <?php echo in_array('Catering Services', $services) ? 'checked' : ''; ?>>
                                <label for="service2">
                                    <i class="fas fa-utensils service-icon"></i>
                                    <span>Catering Services</span>
                                </label>
                            </div>
                            <div class="service-option">
                                <input type="checkbox" id="service3" name="services[]" value="Snack Stations" <?php echo in_array('Snack Stations', $services) ? 'checked' : ''; ?>>
                                <label for="service3">
                                    <i class="fas fa-concierge-bell service-icon"></i>
                                    <span>Snack Stations</span>
                                </label>
                            </div>
                            <div class="service-option">
                                <input type="checkbox" id="service4" name="services[]" value="Bridal Makeup" <?php echo in_array('Bridal Makeup', $services) ? 'checked' : ''; ?>>
                                <label for="service4">
                                    <i class="fas fa-paint-brush service-icon"></i>
                                    <span>Bridal Makeup</span>
                                </label>
                            </div>
                        </div>
                        <div class="form-navigation">
                            <button type="button" class="btn-prev"><i class="fas fa-arrow-left"></i> Previous</button>
                            <button type="button" class="btn-next">Next <i class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>
                    
                    <div class="form-step" data-step="3">
                        <h2 class="step-title">Event Details</h2>
                        <div class="form-group">
                            <label for="guests">Number of Guests *</label>
                            <input type="number" id="guests" name="guests" min="1" value="<?php echo $guests ?: ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="message">Special Requests</label>
                            <textarea id="message" name="message" rows="4"><?php echo $message; ?></textarea>
                        </div>
                        <div class="form-navigation">
                            <button type="button" class="btn-prev"><i class="fas fa-arrow-left"></i> Previous</button>
                            <button type="submit" class="btn-submit">Submit Booking</button>
                        </div>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
/* Booking Section Styles */
.booking-section {
    padding: 60px 0;
    background: #f9f9f9;
}

.booking-form-container {
    max-width: 800px;
    margin: 0 auto;
    background: white;
    border-radius: 10px;
    box-shadow: 0 5px 30px rgba(0,0,0,0.1);
    padding: 40px;
}

.booking-success {
    text-align: center;
    padding: 40px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 5px 30px rgba(0,0,0,0.1);
}

.success-icon {
    font-size: 5rem;
    color: #4CAF50;
    margin-bottom: 20px;
}

.booking-success h2 {
    color: #333;
    margin-bottom: 15px;
}

.booking-success p {
    color: #666;
    margin-bottom: 25px;
}

.alert {
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
}

.alert.error {
    background: #FFEBEE;
    color: #C62828;
    border-left: 4px solid #C62828;
}

.alert i {
    margin-right: 10px;
}

.form-step {
    display: none;
}

.form-step.active {
    display: block;
    animation: fadeIn 0.5s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.step-title {
    color: #d4af37;
    margin-bottom: 30px;
    font-family: 'Playfair Display', serif;
    text-align: center;
}

.form-group {
    margin-bottom: 25px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #555;
}

.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
    border-color: #d4af37;
    outline: none;
    box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.2);
}

.form-group textarea {
    resize: vertical;
}

.services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-bottom: 30px;
}

.service-option {
    position: relative;
}

.service-option input[type="checkbox"] {
    position: absolute;
    opacity: 0;
}

.service-option label {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 20px 15px;
    background: #f5f5f5;
    border-radius: 5px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-align: center;
    height: 100%;
}

.service-option input[type="checkbox"]:checked + label {
    background: rgba(212, 175, 55, 0.1);
    border: 1px solid #d4af37;
    color: #d4af37;
}

.service-icon {
    font-size: 2rem;
    margin-bottom: 10px;
    color: #d4af37;
}

.service-option input[type="checkbox"]:checked + label .service-icon {
    color: #d4af37;
}

.form-navigation {
    display: flex;
    justify-content: space-between;
    margin-top: 40px;
}

.btn-prev,
.btn-next,
.btn-submit {
    padding: 12px 25px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-prev {
    background: #f5f5f5;
    color: #333;
}

.btn-next,
.btn-submit {
    background: #d4af37;
    color: white;
}

.btn-prev:hover {
    background: #e0e0e0;
}

.btn-next:hover,
.btn-submit:hover {
    background: #c9a227;
    transform: translateY(-2px);
}

.btn-submit {
    background: #4CAF50;
}

.btn-submit:hover {
    background: #3e8e41;
}

/* Responsive Styles */
@media (max-width: 768px) {
    .booking-form-container {
        padding: 30px 20px;
    }
    
    .services-grid {
        grid-template-columns: 1fr 1fr;
    }
}

@media (max-width: 480px) {
    .services-grid {
        grid-template-columns: 1fr;
    }
    
    .form-navigation {
        flex-direction: column;
        gap: 10px;
    }
    
    .btn-prev,
    .btn-next,
    .btn-submit {
        width: 100%;
        justify-content: center;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('bookingForm');
    const steps = Array.from(document.querySelectorAll('.form-step'));
    const nextButtons = Array.from(document.querySelectorAll('.btn-next'));
    const prevButtons = Array.from(document.querySelectorAll('.btn-prev'));
    let currentStep = 0;
    
    // Initialize first step
    showStep(currentStep);
    
    // Next button click handler
    nextButtons.forEach(button => {
        button.addEventListener('click', function() {
            if (validateStep(currentStep)) {
                currentStep++;
                showStep(currentStep);
            }
        });
    });
    
    // Previous button click handler
    prevButtons.forEach(button => {
        button.addEventListener('click', function() {
            currentStep--;
            showStep(currentStep);
        });
    });
    
    // Show current step
    function showStep(stepIndex) {
        steps.forEach((step, index) => {
            step.classList.toggle('active', index === stepIndex);
        });
        
        // Update navigation buttons visibility
        if (stepIndex === 0) {
            document.querySelector('.btn-prev').style.visibility = 'hidden';
        } else {
            document.querySelector('.btn-prev').style.visibility = 'visible';
        }
        
        if (stepIndex === steps.length - 1) {
            document.querySelector('.btn-next').style.display = 'none';
            document.querySelector('.btn-submit').style.display = 'inline-flex';
        } else {
            document.querySelector('.btn-next').style.display = 'inline-flex';
            document.querySelector('.btn-submit').style.display = 'none';
        }
    }
    
    // Validate current step before proceeding
    function validateStep(stepIndex) {
        let isValid = true;
        const currentStep = steps[stepIndex];
        const inputs = currentStep.querySelectorAll('input[required], select[required], textarea[required]');
        
        inputs.forEach(input => {
            if (!input.value.trim()) {
                input.style.borderColor = '#C62828';
                input.focus();
                isValid = false;
                
                // Reset border color when user starts typing
                input.addEventListener('input', function() {
                    this.style.borderColor = '#ddd';
                });
            }
        });
        
        // Special validation for step 2 (services)
        if (stepIndex === 1) {
            const checkedServices = form.querySelectorAll('input[name="services[]"]:checked');
            if (checkedServices.length === 0) {
                alert('Please select at least one service');
                isValid = false;
            }
        }
        
        return isValid;
    }
    
    // Form submission
    form.addEventListener('submit', function(e) {
        if (!validateStep(currentStep)) {
            e.preventDefault();
        }
    });
    
    // Date picker minimum date (today)
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('event_date').min = today;
});
</script>

<?php include 'includes/footer.php'; ?>
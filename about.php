<?php
$pageTitle = "About Us";
$activePage = "about";
include 'includes/header.php';
?>

<style>
/* Hero Section */
.page-header {
    background: url('images/bg.about.jpeg') center/cover no-repeat;
    padding: 150px 0 100px;
    color: white;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.page-header::before {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.6);
    z-index: 0;
}
.page-header .container {
    position: relative;
    z-index: 1;
}
.page-header h1 {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 15px;
    animation: fadeInDown 1s ease-in-out;
}
.page-header p {
    font-size: 1.2rem;
    animation: fadeInUp 1s ease-in-out;
}

/* Sections */
section {
    padding: 60px 20px;
    transition: all 0.3s ease-in-out;
}
h2 {
    text-align: center;
    font-size: 2rem;
    margin-bottom: 25px;
    color: #222;
}
p {
    max-width: 900px;
    margin: 0 auto 20px;
    font-size: 1.05rem;
    color: #444;
    line-height: 1.7;
    text-align: center;
}

/* Mission List */
.mission-list {
    max-width: 700px;
    margin: 30px auto 0;
    list-style: none;
    padding: 0;
}
.mission-list li {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
    font-size: 1rem;
    color: #333;
    justify-content: center;
    transition: transform 0.3s ease;
}
.mission-list li:hover {
    transform: scale(1.03);
}
.mission-list i {
    color: #d4af37;
    margin-right: 10px;
    font-size: 1.3rem;
}

/* Backgrounds */
.mission-section {
    background-color: #fdf9f3;
}
.why-choose-us {
    background: linear-gradient(135deg, #fff8e7, #ffffff);
}

/* Animations */
@keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-30px); }
    to { opacity: 1; transform: translateY(0); }
}
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<section class="page-header">
    <div class="container">
        <h1>About EDED Wedding Planners</h1>
        <p>Crafting elegant, unforgettable wedding experiences from dreams to reality.</p>
    </div>
</section>

<section class="about-section">
    <div class="container">
        <h2>Who We Are</h2>
        <p>We are EDED Wedding Planners – a team passionate about love stories, vibrant celebrations, and luxurious design. What began as a small vision has now evolved into a full-service brand trusted by couples who want the extraordinary.</p>
        <p>From romantic traditional weddings to sophisticated destination ceremonies, we craft every detail with heart, precision, and artistry.</p>
    </div>
</section>

<section class="mission-section">
    <div class="container">
        <h2>Our Mission</h2>
        <p>To deliver weddings that are more than events—they’re meaningful journeys woven with love, elegance, and joy.</p>
        <ul class="mission-list">
            <li><i class="fas fa-heart"></i> Celebrate your unique love story</li>
            <li><i class="fas fa-magic"></i> Infuse magic into every detail</li>
            <li><i class="fas fa-hand-holding-heart"></i> Provide stress-free planning</li>
            <li><i class="fas fa-crown"></i> Deliver timeless elegance</li>
        </ul>
    </div>
</section>

<section class="why-choose-us">
    <div class="container">
        <h2>Why Couples Choose Us</h2>
        <p>Because we believe in more than just planning. We believe in crafting once-in-a-lifetime memories, tailored to who you are. From start to finish, we bring artistry, calm, and clarity to your big day.</p>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<?php include('includes/header.php'); ?>

<link rel="stylesheet" href="css/contact.css">

<main>
    <section class="hero">
        <h1>Contact Us</h1>
        <p>We'd love to hear from you! Reach out for support, feedback, or inquiries.</p>
    </section>

    <section class="contact-content">
        <h2>Get in Touch</h2>
        <p>Our team is here to answer questions about the Constitution, rights, and Kenyan history.</p>

        <div class="contact-info">
            <div class="info-box">
                <h3>Email</h3>
                <p>info@kenyalearninghub.co.ke</p>
            </div>
            <div class="info-box">
                <h3>Phone</h3>
                <p>+254 700 000 000</p>
            </div>
            <div class="info-box">
                <h3>Address</h3>
                <p>123 Constitution Road, Nairobi, Kenya</p>
            </div>
        </div>

        <h2>Send Us a Message</h2>
        <form id="contactForm" action="contact_process.php" method="POST">

            <label for="name">Your Name</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required>

            <label for="message">Message</label>
            <textarea id="message" name="message" rows="5" required></textarea>

            <button type="submit">Send Message</button>
        </form>
    </section>
</main>

<script src="js/contact.js"></script>

<?php include('includes/footer.php'); ?>

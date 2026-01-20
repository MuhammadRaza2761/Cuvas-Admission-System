<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- CSS Section in <head> -->
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .hero {
        background-color: #800000;
        color: white;
        padding: 80px 20px;
        text-align: center;
        border-bottom: 5px solid #a52a2a;
    }
    .hero h1 {
        font-size: 3rem;
    }
    .hero p {
        font-size: 1.5rem;
        margin-top: 20px;
    }
    .contact-info h2, .contact-form h2 {
        color: #800000;
        font-weight: bold;
        margin-bottom: 20px;
    }
    .contact-info ul li {
        font-size: 1.1rem;
        margin-bottom: 10px;
    }
    .form-control, .btn {
        border-radius: 10px;
    }
    .form-control:focus, .btn:hover {
        box-shadow: 0 0 10px rgba(128, 0, 0, 0.5);
    }
    .btn-primary {
        background-color: #800000;
        border-color: #800000;
    }
    .btn-primary:hover {
        background-color: #a52a2a;
        border-color: #a52a2a;
    }
    .contact-info, .contact-form {
        background-color: #f5f5f5;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    .contact-info img {
        max-width: 100%;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }
    .footer {
        background-color: #343a40;
        color: #ccc;
        padding: 20px;
        margin-top: 50px;
    }
    .section-img {
        margin-top: 30px;
        width: 100%;
        height: auto;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    }
</style>

</head>
<body>
    <!-- Hero Section -->
    <header class="hero">
        <div class="container">
            <h1>Contact Us</h1>
            <p class="lead">We'd love to hear from you! Get in touch with us for any inquiries.</p>
        </div>
    </header>

    <!-- Contact Us Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <!-- Contact Information Section -->
                <div class="col-md-6 mb-4 contact-info">
                    <h2>Our Contact Information</h2>
                    <ul class="list-unstyled">
                        <li><strong>Address:</strong> Near DHA, Bahawalpur</li>
                        <li><strong>Email:</strong> registrar@cuvas.edu.pk</li>
                        <li><strong>Phone:</strong> 062-9255716</li>
                        <li><strong>Office Hours:</strong> Monday - Friday, 9:00 AM - 5:00 PM</li>
                    </ul>
                    <!-- Added Image for Contact Info Section -->
                    <img src="picture/p7.jpg" alt="University Campus" class="section-img">
                </div>

                <!-- Contact Form Section -->
                <div class="col-md-6 contact-form">
                    <h2>Get In Touch</h2>
                    <form method="POST" action="{{ url('contact-submit') }}">
                    @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Your Name</label>
                            <input type="text" name="name" class="form-control" id="name" placeholder="Enter your name" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Your Email</label>
                            <input type="email" name="email" class="form-control" id="email" placeholder="Enter your email" required>
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label">Your Message</label>
                            <textarea class="form-control" name="message" id="message" rows="5" placeholder="Write your message here" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Section -->
    <footer class="footer text-white text-center py-3">
        <p>&copy; 2024 University Name. All rights reserved. | <a href="privacy-policy" class="text-white">Privacy Policy</a></p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CUVAS Admission System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        .navbar {
            background-color: #800000 !important;
        }
        .navbar-brand,
        .nav-link {
            color: #fff !important;
            font-weight: 500;
        }
        .hero {
            background: linear-gradient(135deg, #800000, #a52a2a);
            color: white;
            text-align: center;
            padding: 80px 20px;
        }
        .hero h1 {
            font-size: 3.5rem;
            font-weight: bold;
        }
        .hero p {
            font-size: 1.3rem;
            margin-top: 15px;
        }
        .cta-button {
            background-color: #ffc107;
            color: #000;
            border: none;
            padding: 12px 35px;
            font-size: 1.2rem;
            border-radius: 30px;
            margin-top: 25px;
            transition: all 0.3s ease-in-out;
        }
        .cta-button:hover {
            background-color: #e0a800;
            transform: scale(1.05);
        }
        .section-title {
            color: #800000;
            font-weight: bold;
            margin-bottom: 30px;
        }
        .gallery img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 10px;
            transition: transform 0.3s ease;
        }
        .gallery img:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        .program-card .card {
            border: none;
            border-radius: 10px;
            transition: transform 0.3s ease;
        }
        .program-card .card:hover {
            transform: translateY(-5px);
        }
        video {
            width: 100%;
            border-radius: 10px;
            margin-top: 30px;
        }
        .footer {
            background-color: #343a40;
            color: #ccc;
            padding: 20px;
            margin-top: 60px;
        }
        .social-icons img {
            width: 24px;
            margin-left: 10px;
            transition: transform 0.3s ease;
        }
        .social-icons img:hover {
            transform: scale(1.2);
        }
        .social-icons {
        background-color: #800000; /* Maroon background */
        padding: 10px 0;
        border-radius: 10px;
    }
    .social-icons a {
        margin-left: 10px;
    }
    .social-icons img {
        width: 24px;
        transition: transform 0.3s ease;
    }
    .social-icons img:hover {
        transform: scale(1.2);
    }
    .social-icons {
        background-color: #800000; /* Maroon background */
        padding: 10px 0;
        border-radius: 50px;
        display: flex; /* Use flexbox to center the items */
        justify-content: center; /* Center the icons horizontally */
        align-items: center; /* Center the icons vertically */
    }
    .social-icons a {
        margin-left: 10px;
        margin-right: 10px;
    }
    .social-icons img {
        width: 24px;
        transition: transform 0.3s ease;
    }
    .social-icons img:hover {
        transform: scale(1.2);
    }
    </style>
</head>
<body>

    <!-- Social Media Links Bar -->
    <!-- Social Media Links Bar -->
<div class="bg-dark py-2">
    <div class="container d-flex justify-content-end social-icons">
        <a href="https://www.facebook.com/itscuvas/" target="_blank">
            <img src="https://cdn-icons-png.flaticon.com/24/733/733547.png" alt="Facebook">
        </a>
        <a href="https://www.instagram.com/reel/DEpPgYPB5AW/" target="_blank">
            <img src="https://cdn-icons-png.flaticon.com/24/2111/2111463.png" alt="Instagram">
        </a>
        <a href="https://cuvas.edu.pk/Admissions/coordinator-details.htm" target="_blank">
            <img src="https://cdn-icons-png.flaticon.com/24/2702/2702602.png" alt="Google">
        </a>
        <a href="https://whatsapp.com/channel/0029VaQ5rMY1dAw1Q5HgZJ2v" target="_blank">
            <img src="https://cdn-icons-png.flaticon.com/24/733/733585.png" alt="WhatsApp">
        </a>
    </div>
</div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">CUVAS Admission System</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon text-white"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="about">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="https://www.dawn.com/news/1852275">Short Courses</a></li>
                    <li class="nav-item"><a class="nav-link" href="program">Programs</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact">Contact</a></li>
                    <li class="nav-item"><a class="nav-link" href="login">Sign In</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <h1>Welcome to CUVAS</h1>
        <p>Empowering the Future with Knowledge and Innovation</p>
        <a href="{{ url('App') }}"><button class="cta-button">Apply Now</button></a>
    </section>

    <!-- Image Gallery -->
    <div class="container gallery my-5">
        <div class="row g-3">
            <div class="col-sm-6 col-md-4"><img src="picture/u1.jpeg" alt="CUVAS Image"></div>
            <div class="col-sm-6 col-md-4"><img src="picture/u2.jpeg" alt="CUVAS Image"></div>
            <div class="col-sm-6 col-md-4"><img src="picture/u3.jpeg" alt="CUVAS Image"></div>
            <div class="col-sm-6 col-md-4"><img src="picture/p7.jpg" alt="CUVAS Image"></div>
            <div class="col-sm-6 col-md-4"><img src="picture/u4.png" alt="CUVAS Image"></div>
            <div class="col-sm-6 col-md-4"><img src="picture/u6.jpeg" alt="CUVAS Image"></div>
        </div>
    </div>

    <!-- Video Section -->
    <div class="container">
        <video controls>
            <source src="picture/v1.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>

    <!-- About Section -->
    <section id="about" class="container my-5 text-center">
        <h2 class="section-title">About Us</h2>
        <p class="lead">CUVAS is a premier institution dedicated to excellence in education, research, and innovation.</p>
    </section>

    <!-- Programs Section -->
    <section id="programs" class="container my-5">
        <h2 class="section-title text-center" href="/program">Our Programs</h2>
        <div class="row mt-4">
            @php
                $images = glob(public_path('images/programs') . '/*.{jpg,png}', GLOB_BRACE);
            @endphp
            @foreach($images as $image)
                <div class="col-md-4 mb-4">
                    <div class="program-card card shadow">
                        <img src="{{ str_replace(public_path(), '', $image) }}" alt="Program Image" class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title">Program Title</h5>
                            <p class="card-text">Short description of the program offered by CUVAS.</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        @if(count($images) === 0)
            <div class="alert alert-warning text-center mt-5">
                <strong>No programs added yet!</strong><br>
                Please upload images to <code>public/images/programs</code> folder.
            </div>
        @endif
    </section>

    <!-- Footer -->
    <footer class="footer text-center">
        <p>&copy; {{ date('Y') }} CUVAS Admission System. All Rights Reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

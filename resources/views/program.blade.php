<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>University Degree Programs</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .hero {
      background-color: #800000;
      color: white;
      padding: 80px 20px;
      text-align: center;
    }
    .hero h1 {
      font-size: 3rem;
    }
    .hero p {
      font-size: 1.5rem;
      margin-top: 20px;
    }
    .section-title {
      color: #800000;
      font-weight: bold;
      margin-bottom: 30px;
      font-size: 2rem;
    }
    .program-card {
      border-radius: 10px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      overflow: hidden;
    }
    .program-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 8px 12px rgba(0,0,0,0.2);
    }
    .program-card img {
      width: 100%;
      height: 250px;
      object-fit: cover; /* image perfect adjust */
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
    }
    .program-card .card-body {
      padding: 20px;
    }
    .program-card h5 {
      font-size: 1.5rem;
    }
    .program-card p {
      font-size: 1rem;
      color: #555;
    }
    .footer {
      background-color: #343a40;
      color: #ccc;
      padding: 20px;
      margin-top: 50px;
    }
    .program-card img {
    width: 100%;
    height: 250px;
    object-fit: cover;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
  }

  /* Sirf CS wali image ke liye */
  .cs-img {
    object-fit: contain;
    background-color:rgb(253, 251, 251); /* White background (ya maroon bhi kar sakte ho) */
  }

  </style>
</head>
<body>

<!-- Hero Section -->
<header class="hero">
  <h1>Our Degree Programs</h1>
  <p class="lead">Explore your academic future with us</p>
</header>

<!-- Degree Programs Section -->
<section class="py-5">
  <div class="container">
    <h2 class="section-title text-center">Degree Programs</h2>
    <div class="row">

      <!-- Degrees List Start -->

      <div class="col-md-4 mb-4">
        <div class="card program-card">
          <img src="picture/pro1.jpeg" alt="Doctor of Veterinary Medicine">
          <div class="card-body">
            <h5 class="card-title">Doctor of Veterinary Medicine</h5>
            <p class="card-text">Comprehensive training in animal health, surgery, and veterinary science.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card program-card">
          <img src="picture/pr1.jpg" alt="Computer Science">
          <div class="card-body">
            <h5 class="card-title">BS Computer Science</h5>
            <p class="card-text">Programming, AI, data science, and software engineering.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card program-card">
          <img src="picture/pr2.jpeg" alt="IT">
          <div class="card-body">
            <h5 class="card-title">BS IT</h5>
            <p class="card-text">Programming, AI, data science, and Information Technology.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card program-card">
          <img src="picture/pro2.jpeg" alt="Applied Microbiology">
          <div class="card-body">
            <h5 class="card-title">BS Applied Microbiology</h5>
            <p class="card-text">Study of microorganisms and their applications in various industries.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card program-card">
          <img src="picture/pro3.jpeg" alt="Medical Laboratory Technology">
          <div class="card-body">
            <h5 class="card-title">BS Medical Laboratory Technology</h5>
            <p class="card-text">Training in clinical laboratory skills, diagnostics, and pathology.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card program-card">
          <img src="picture/pro4.jpeg" alt="Food Science and Technology">
          <div class="card-body">
            <h5 class="card-title">BS Food Science & Technology</h5>
            <p class="card-text">Explore food processing, safety, nutrition, and innovation.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card program-card">
          <img src="picture/pro5.jpeg" alt="Zoology">
          <div class="card-body">
            <h5 class="card-title">BS Zoology</h5>
            <p class="card-text">Study animal biology, evolution, ecology, and behavior.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card program-card">
          <img src="picture/pro6.jpeg" alt="Biochemistry">
          <div class="card-body">
            <h5 class="card-title">BS Biochemistry</h5>
            <p class="card-text">Explore chemical processes within and related to living organisms.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card program-card">
          <img src="picture/pro7.jpeg" alt="Biological Sciences">
          <div class="card-body">
            <h5 class="card-title">BS Biological Sciences</h5>
            <p class="card-text">Focus on the study of life and living organisms.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card program-card">
          <img src="picture/pro8.jpeg" alt="Zoology 5th Semester">
          <div class="card-body">
            <h5 class="card-title">BS Zoology (5th Semester Intake)</h5>
            <p class="card-text">Advance zoological studies for lateral entry students.</p>
          </div>
        </div>
      </div>


      <div class="col-md-4 mb-4">
        <div class="card program-card">
          <img src="picture/pro9.jpeg" alt="BBA 4 Years">
          <div class="card-body">
            <h5 class="card-title">Bachelor of Business Administration (4 Years)</h5>
            <p class="card-text">Comprehensive business education in management, marketing, and finance.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card program-card">
          <img src="picture/pro10.jpeg" alt="BBA 2 Years">
          <div class="card-body">
            <h5 class="card-title">Bachelor of Business Administration (2 Years)</h5>
            <p class="card-text">Fast-track business studies program for career-focused students.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card program-card">
          <img src="picture/pro11.jpeg" alt="Animal Sciences">
          <div class="card-body">
            <h5 class="card-title">BS Animal Sciences</h5>
            <p class="card-text">Learn livestock production, genetics, and animal nutrition.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card program-card">
          <img src="picture/pro12.jpeg" alt="Poultry Science">
          <div class="card-body">
            <h5 class="card-title">BS Poultry Science</h5>
            <p class="card-text">Specialized education in poultry production and management.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card program-card">
          <img src="picture/pro13.jpeg" alt="Chemistry">
          <div class="card-body">
            <h5 class="card-title">BS Chemistry</h5>
            <p class="card-text">Study matter, its properties, reactions, and applications.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card program-card">
          <img src="picture/pro14.jpeg" alt="Biotechnology">
          <div class="card-body">
            <h5 class="card-title">BS Biotechnology</h5>
            <p class="card-text">Combining biology and technology to drive innovation in healthcare and agriculture.</p>
          </div>
        </div>
      </div>

      <!-- Degrees List End -->

    </div>
  </div>
</section>

<!-- Footer -->
<footer class="footer text-center">
  <p>&copy; 2024 University Programs. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

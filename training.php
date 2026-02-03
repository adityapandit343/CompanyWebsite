<?php
include 'config.php';
$query = new Database();

$heroData = $query->select('training_hero');
$hero = !empty($heroData) ? $heroData[0] : ['title' => 'Welcome to SarthTeL', 'subtitle' => 'Modern Web-Sites Creation', 'bg_image' => 'default.jpg'];

$courses = $query->select('courses');
$steps = $query->select('training_process'); 
$benefits = $query->select('training_benefits');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>SarthTeL | Modern Web Creation</title>
  
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/css/main.css" rel="stylesheet">

  <style>
    :root {
      --primary-coral: #e9745e;    /* The 'Welcome' and Button color */
      --dark-charcoal: #3a3a3a;    /* The 'SarthTeL' text color */
      --light-bg: #fdfdfd;
    }

    body {
        font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        color: var(--dark-charcoal);
        background-color: var(--light-bg);
    }

    /* Hero Section matching the image */
    .training-hero {
        padding: 160px 0;
        /* White-wash effect overlay */
        background: linear-gradient(rgba(255, 255, 255, 0.92), rgba(255, 255, 255, 0.92)), 
                    url('assets/img/<?= $hero['bg_image'] ?>') center/cover no-repeat;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 80vh;
    }

    .hero-title {
        font-size: 4rem;
        font-weight: 700;
        color: var(--dark-charcoal);
        letter-spacing: -1px;
    }

    .hero-title span {
        color: var(--primary-coral);
    }

    .hero-subtitle {
        font-size: 1.25rem;
        color: #666;
        margin-top: 20px;
        margin-bottom: 40px;
    }

    /* Button Styling */
    .btn-coral {
        background-color: var(--primary-coral);
        border: none;
        color: white;
        padding: 12px 45px;
        border-radius: 25px;
        font-weight: 500;
        transition: 0.3s all;
        box-shadow: 0 4px 15px rgba(233, 116, 94, 0.3);
    }

    .btn-coral:hover {
        background-color: #d6634d;
        color: white;
        transform: translateY(-2px);
    }

    /* Course Cards */
    .course-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.04);
        transition: 0.3s;
        background: #fff;
        border: 1px solid rgba(0,0,0,0.02);
    }
    .course-card:hover { transform: translateY(-10px); }

    .step-number {
        width: 45px; height: 45px; 
        background: var(--primary-coral); 
        color: #fff;
        border-radius: 50%; 
        display: flex; align-items: center; justify-content: center; 
        margin: -50px auto 20px;
        font-weight: bold;
    }

    .text-coral { color: var(--primary-coral) !important; }
    
    .bg-dark-custom {
        background-color: #222;
    }
  </style>
</head>

<body>

  <?php include 'includes/header.php' ?>

  <main class="main">

    <section class="training-hero text-center">
      <div class="container" data-aos="fade-up">
        <h1 class="hero-title">
            <?php 
                $titleParts = explode(' ', $hero['title'], 2);
                echo "<span>" . $titleParts[0] . "</span> " . ($titleParts[1] ?? '');
            ?>
        </h1>
        <p class="hero-subtitle"><?= $hero['subtitle'] ?></p>
        <a href="#courses" class="btn btn-coral">Start</a>
      </div>
    </section>

    <section id="courses" class="py-5">
      <div class="container py-5">
        <div class="text-center mb-5" data-aos="fade-up">
          <h2 class="fw-bold">Professional Courses</h2>
          <div style="width: 50px; height: 3px; background: var(--primary-coral); margin: 15px auto;"></div>
        </div>

        <div class="row gy-4">
          <?php foreach ($courses as $course): ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up">
              <div class="course-card p-4 text-center">
                <div class="icon fs-1 text-coral mb-3"><i class="<?= $course['icon'] ?>"></i></div>
                <h4 class="fw-bold"><?= htmlspecialchars($course['title']) ?></h4>
                <p class="text-muted small"><?= htmlspecialchars($course['short_description']) ?></p>
                <div class="mb-3">
                    <span class="badge rounded-pill bg-light text-dark px-3"><?= $course['duration'] ?> Months</span>
                </div>
                <!-- <a href="apply.php?id=<?= $course['id'] ?>" class="btn btn-outline-dark w-100 rounded-pill">Enroll Now</a> -->
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="py-5 bg-light">
      <div class="container py-5">
        <div class="text-center mb-5">
          <h2 class="fw-bold">How It Works</h2>
        </div>
        
        <div class="row g-5 mt-4">
          <?php foreach ($steps as $step): ?>
            <div class="col-lg-3 col-md-6" data-aos="zoom-in">
              <div class="card border-0 shadow-sm p-4 text-center h-100" style="border-radius: 15px;">
                <div class="step-number"><?= $step['step_order'] ?></div>
                <h5 class="fw-bold"><?= htmlspecialchars($step['title']) ?></h5>
                <p class="text-muted small mb-0"><?= htmlspecialchars($step['description']) ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

  </main>

  <?php include 'includes/footer.php' ?>

  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script>AOS.init({ duration: 1000, once: true });</script>

</body>
</html>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Elldy - Business & Data Intelligence Platform</title>
  <meta name="description" content="Unlock powerful BI & DI with Elldy. Clean data, analyze instantly, and create smart dashboards with AI-driven insights and forecasts.">
<link rel="icon" type="image/png" href="https://arklytics.in/images/favi.png">

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-WSHDSWJX4M"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-WSHDSWJX4M');
</script>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- AOS -->
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <!-- FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <!-- Add these in your <head> -->
 
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
     
    <link rel="stylesheet" href="{% static 'myapp/css/style.css' %}">

  <style>


    .text-gradient {
      font-size: 24px;
      font-weight: bold;
      background: linear-gradient(90deg, #1cb5e0, #000851);
      background-clip: text;
      -webkit-background-clip: text;
      color: transparent;
      -webkit-text-fill-color: transparent;
    }

    .card-effect {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      border-radius: 20px;
      overflow: hidden;
      background: #fff;
      position: relative;
    }

    .card-effect:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 35px rgba(0, 0, 0, 0.1);
    }

    .card-bg-glow {
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, rgba(0, 123, 255, 0.2), transparent 70%);
      opacity: 0.4;
      z-index: 1;
    }

    .card-effect h5 {
      font-size: 1.1rem;
      margin-bottom: 0.5rem;
      color: #0d1a26;
    }

    .card-effect p {
      font-size: 0.95rem;
      color: #6c757d;
    }

    .card-effect a {
      font-weight: bold;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    .card-effect a:hover {
      color: #0a58ca;
    }

    /* ===== Professional Navbar Polish ===== */

/* Navbar height & typography */
.navbar {
  min-height: 54px;
}

.navbar .nav-link {
  font-size: 0.92rem;
  padding: 0.35rem 0.6rem;
  display: flex;
  align-items: center;
  gap: 4px;
}

/* Navbar icons (top level) */
.navbar .nav-link i {
  font-size: 0.82rem;
  color: rgba(255, 255, 255, 0.85);
}

/* Dropdown menu */
.dropdown-menu {
  padding: 0.35rem 0;
}

/* Dropdown items */
.dropdown-item {
  font-size: 0.88rem;
  padding: 0.45rem 1rem;
  display: flex;
  align-items: center;
  gap: 8px;
}

/* Dropdown icons */
.dropdown-item i {
  font-size: 0.78rem;
  color: #6c757d;
}

/* Dropdown hover */
.dropdown-item:hover i {
  color: #0d6efd;
}

/* Dropdown headers */
.dropdown-header {
  font-size: 0.75rem;
  letter-spacing: 0.03em;
}

.dropdown-header i {
  font-size: 0.75rem;
  color: #0d6efd;
}

/* Buttons */
.navbar .btn {
  font-size: 0.82rem;
  padding: 0.32rem 0.7rem;
}

/* Logo */
.navbar-brand img {
  max-height: 34px;
}

  </style>


</head>

<body>

<nav class="navbar navbar-expand-lg sticky-top py-1"
     style="background: linear-gradient(to right, #5de0e6, #004aad);">
  <div class="container-fluid px-3">

    <!-- Logo -->
    <a class="navbar-brand d-flex align-items-center" href="{% url 'home_website' %}">
      <img src="{% static 'myapp/assets/elldy-logo.png' %}" alt="Elldy Logo">
    </a>

    <!-- Mobile Toggle -->
    <button class="navbar-toggler border-0" type="button"
            data-bs-toggle="collapse" data-bs-target="#nav">
      <i class="bi bi-list text-white fs-4"></i>
    </button>

    <div class="collapse navbar-collapse" id="nav">

      <!-- Center Nav -->
      <ul class="navbar-nav mx-auto align-items-lg-center">

        <li class="nav-item">
          <a class="nav-link text-white fw-semibold" href="home-website.php">
            <i class="bi bi-house-door"></i> Home
          </a>
        </li>

        <!-- Solutions -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-white fw-semibold"
             href="#" data-bs-toggle="dropdown">
            <i class="bi bi-grid-1x2"></i> Solutions
          </a>

          <ul class="dropdown-menu shadow border-0 rounded-3">

            <li class="dropdown-header text-primary fw-bold">
              <i class="bi bi-cpu"></i> Capabilities
            </li>

            <li>
              <a class="dropdown-item" href="{% url 'embedded_dashboards' %}">
                <i class="bi bi-window-stack"></i> Embedded Dashboards
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="{% url 'bi_reporting' %}">
                <i class="bi bi-bar-chart-line"></i> BI & Reporting
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="{% url 'ai_forecasting' %}">
                <i class="bi bi-graph-up-arrow"></i> AI Forecasting & Insights
              </a>
            </li>

            <li><hr class="dropdown-divider"></li>

            <li class="dropdown-header text-primary fw-bold">
              <i class="bi bi-building"></i> Industries
            </li>

            <li>
              <a class="dropdown-item" href="retail-ecomerce.php">
                <i class="bi bi-cart"></i> Retail & E-Commerce
              </a>
            </li>

            <li>
              <a class="dropdown-item active" href="healthcare.php">
                <i class="bi bi-hospital"></i> Healthcare
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="finance.php">
                <i class="bi bi-bank"></i> Finance
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="manufacturing.php">
                <i class="bi bi-gear"></i> Manufacturing
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="education.php">
                <i class="bi bi-mortarboard"></i> Education
              </a>
            </li>
          </ul>
        </li>

        <!-- Platform -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-white fw-semibold"
             href="#" data-bs-toggle="dropdown">
            <i class="bi bi-layers"></i> Platform
          </a>

          <ul class="dropdown-menu shadow border-0 rounded-3">
            <li>
              <a class="dropdown-item" href="{% url 'data_analysts' %}">
                <i class="bi bi-person-workspace"></i> Data Analysts
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="{% url 'business_analysts' %}">
                <i class="bi bi-briefcase"></i> Business Analysts
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="{% url 'developers' %}">
                <i class="bi bi-code-slash"></i> Developers (API & Embed)
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="{% url 'nocode_dashboards' %}">
                <i class="bi bi-magic"></i> No-Code Dashboard Makers
              </a>
            </li>
          </ul>
        </li>

        <li class="nav-item">
          <a class="nav-link text-white fw-semibold" href="{% url 'how_it_works' %}">
            <i class="bi bi-diagram-3"></i> How It Works
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link text-white fw-semibold"
             href="{% url 'documentation' %}" target="_blank">
            <i class="bi bi-journal-code"></i> Docs
            <i class="bi bi-box-arrow-up-right small ms-1"></i>
          </a>
        </li>

      </ul>

      <!-- Right Buttons -->
      <div class="d-flex align-items-center gap-2">
        <a href="{% url 'login' %}" class="btn btn-sm btn-outline-light">
          <i class="bi bi-box-arrow-in-right"></i> Login
        </a>
        <a href="{% url 'signup' %}" class="btn btn-sm btn-light text-primary fw-bold">
          <i class="bi bi-rocket-takeoff"></i> Get Started
        </a>
      </div>

    </div>
  </div>
</nav>

<!-- Your page content here -->

<!-- Bootstrap JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init();
</script>

</body>
</html>
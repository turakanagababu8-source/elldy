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
          <a class="nav-link text-white fw-semibold">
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
              <a class="dropdown-item">
                <i class="bi bi-window-stack"></i> Embedded Dashboards
              </a>
            </li>
            <li>
              <a class="dropdown-item">
                <i class="bi bi-bar-chart-line"></i> BI & Reporting
              </a>
            </li>
            <li>
              <a class="dropdown-item">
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

            <li><a class="dropdown-item active" href="healthcare.php"><i class="bi bi-hospital"></i> Healthcare</a></li>
            <li><a class="dropdown-item"><i class="bi bi-bank"></i> Finance</a></li>
            
            <li><a class="dropdown-item"><i class="bi bi-gear"></i> Manufacturing</a></li>
            <li><a class="dropdown-item"><i class="bi bi-mortarboard"></i> Education</a></li>
          </ul>
        </li>

        <!-- Platform -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-white fw-semibold"
             href="#" data-bs-toggle="dropdown">
            <i class="bi bi-layers"></i> Platform
          </a>

          <ul class="dropdown-menu shadow border-0 rounded-3">
            <li><a class="dropdown-item"><i class="bi bi-person-workspace"></i> Data Analysts</a></li>
            <li><a class="dropdown-item"><i class="bi bi-briefcase"></i> Business Analysts</a></li>
            <li><a class="dropdown-item"><i class="bi bi-code-slash"></i> Developers (API & Embed)</a></li>
            <li><a class="dropdown-item"><i class="bi bi-magic"></i> No-Code Dashboard Makers</a></li>
          </ul>
        </li>

        <li class="nav-item">
          <a class="nav-link text-white fw-semibold">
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





<section class="hero-carousel">
 <div id="elldyHeroCarousel"
     class="carousel slide"
     data-bs-ride="carousel"
     data-bs-interval="6000"
     data-bs-pause="hover">

    <button class="carousel-control-prev" type="button"
        data-bs-target="#elldyHeroCarousel" data-bs-slide="prev">
  <span class="carousel-control-prev-icon"></span>
</button>

<button class="carousel-control-next" type="button"
        data-bs-target="#elldyHeroCarousel" data-bs-slide="next">
  <span class="carousel-control-next-icon"></span>
</button>

    <!-- Indicators -->
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#elldyHeroCarousel" data-bs-slide-to="0"
              class="active"></button>
      <button type="button" data-bs-target="#elldyHeroCarousel" data-bs-slide-to="1"></button>
    </div>

    <div class="carousel-inner">

      <!-- ================= SLIDE 1 ================= -->
      <div class="carousel-item active">
        <section class="py-5"
          style="background: linear-gradient(to right, #e0f7fa, #ffffff);">
          <div class="container">
            <div class="row gx-5 align-items-center">

              <!-- Left -->
              <div class="col-md-6">
                <h4 class="fw-bold text-gradient mb-4"
                    style="font-size: 1.6rem;">
                  Your Cloud-Based Data Intelligence Platform
                </h4>

                <p class="text-muted mb-4">
                  Elldy helps you turn raw data into meaningful intelligence — connect,
                  analyze, and visualize insights in one simple cloud platform.
                  No code. No setup. Just instant business clarity powered by AI.
                </p>

                <ul class="list-unstyled mb-4">
                  <li class="mb-3 d-flex">
                    <i class="fas fa-brain text-primary me-3"></i>
                    <div>
                      <strong>AI-Powered Intelligence</strong><br>
                      Trends, KPIs & insights automatically
                    </div>
                  </li>
                  <li class="mb-3 d-flex">
                    <i class="fas fa-chart-line text-success me-3"></i>
                    <div>
                      <strong>Instant Dashboards</strong><br>
                      Visual analytics without coding
                    </div>
                  </li>
                  <li class="mb-3 d-flex">
                    <i class="fas fa-cloud text-info me-3"></i>
                    <div>
                      <strong>Cloud-First Platform</strong><br>
                      Secure access from anywhere
                    </div>
                  </li>
                </ul>

                <a href="{% url 'signup' %}"
                   class="btn btn-lg fw-bold text-white px-5"
                   style="background: linear-gradient(135deg,#1e88e5,#42a5f5);
                          border-radius: 50px;">
                  Start Analysis
                </a>

                <p class="mt-3 small fw-bold"
                   style="background:#e8f5e9;display:inline-block;
                          padding:6px 14px;border-radius:20px;">
                  ⭐ 21-day free trial available
                </p>
              </div>

              <!-- Right -->
              <div class="col-md-6 text-center">
                <img src="{% static 'myapp/assets/sld1.gif' %}"
                     class="img-fluid rounded shadow">
              </div>

            </div>
          </div>
        </section>
      </div>

      <!-- ================= SLIDE 2 ================= -->
      <div class="carousel-item">
        <section class="py-5"
          style="background: linear-gradient(to right, #ffffff, #e0f7fa);">
          <div class="container">
            <div class="row gx-5 align-items-center">

              <!-- Left -->
              <div class="col-md-6 text-center">
                <img src="{% static 'myapp/assets/sld2.gif' %}"
                     class="img-fluid rounded shadow">
              </div>

              <!-- Right -->
              <div class="col-md-6">
                <h4 class="fw-bold text-gradient mb-4"
                    style="font-size: 1.8rem;">
                  Smart Auto Data Transformation
                </h4>

                <p class="text-muted mb-4">
                  Make raw data production-ready in minutes with AI-driven automation.
                </p>

                <ul class="list-unstyled mb-4">
                  <li class="mb-3 d-flex">
                    <i class="fas fa-broom text-primary me-3"></i>
                    <div>
                      <strong>Automated Cleaning</strong><br>
                      Remove duplicates & noise
                    </div>
                  </li>
                  <li class="mb-3 d-flex">
                    <i class="fas fa-calendar-alt text-warning me-3"></i>
                    <div>
                      <strong>Smart Date Handling</strong><br>
                      Parse & normalize dates
                    </div>
                  </li>
                  <li class="mb-3 d-flex">
                    <i class="fas fa-ban text-danger me-3"></i>
                    <div>
                      <strong>Null Management</strong><br>
                      Intelligent missing value handling
                    </div>
                  </li>
                </ul>

                <a href="{% url 'signup' %}"
                   class="btn btn-lg fw-bold text-white px-5"
                   style="background: linear-gradient(135deg,#1e88e5,#42a5f5);
                          border-radius: 50px;">
                  Start Analysis
                </a>

                <p class="mt-3 small fw-bold"
                   style="background:#e8f5e9;display:inline-block;
                          padding:6px 14px;border-radius:20px;">
                  ⭐ Premium features included
                </p>
              </div>

            </div>
          </div>
        </section>
      </div>

    </div>
  </div>
</section>


<!-- ELLDY INTERNSHIP PROGRAM -->
<section class="py-5" style="background: linear-gradient(to right, #f8fbff, #ffffff);">
  <div class="container" data-aos="fade-up">

    <!-- Section Header -->
    <div class="text-center mb-5">
      <h2 class="fw-bold">
        Elldy <span class="text-primary">Data Intelligence Internship Program</span>
      </h2>
      <p class="text-muted fs-5 mt-2">
        Learn real-world Data Analytics & Business Intelligence using the Elldy platform
      </p>
    </div>

    <div class="row g-4">

      <!-- Who Can Apply -->
      <div class="col-md-4">
        <div class="p-4 bg-white rounded shadow-sm h-100">
          <div class="mb-3 text-primary fs-2">
            <i class="bi bi-people-fill"></i>
          </div>
          <h5 class="fw-bold mb-3">Who Can Apply</h5>
          <ul class="list-unstyled text-muted mb-0">
            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Students & Fresh Graduates</li>
            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Aspiring Data Analysts</li>
            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Business Analyst Aspirants</li>
            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Working Professionals (Upskilling)</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i>No prior coding experience required</li>
          </ul>
        </div>
      </div>

      <!-- What You Will Learn -->
      <div class="col-md-4">
        <div class="p-4 bg-white rounded shadow-sm h-100">
          <div class="mb-3 text-success fs-2">
            <i class="bi bi-journal-text"></i>
          </div>
          <h5 class="fw-bold mb-3">What You Will Learn</h5>
          <ul class="list-unstyled text-muted mb-0">
            <li class="mb-2"><i class="bi bi-bar-chart-line-fill me-2 text-primary"></i>Data Cleaning & Preparation</li>
            <li class="mb-2"><i class="bi bi-diagram-3-fill me-2 text-primary"></i>ETL & Data Modeling Concepts</li>
            <li class="mb-2"><i class="bi bi-graph-up-arrow me-2 text-primary"></i>Business & Trend Analysis</li>
            <li class="mb-2"><i class="bi bi-speedometer2 me-2 text-primary"></i>KPI Creation & Dashboards</li>
            <li><i class="bi bi-cpu-fill me-2 text-primary"></i>AI Insights using Elldy Platform</li>
          </ul>
        </div>
      </div>

      <!-- Benefits -->
      <div class="col-md-4">
        <div class="p-4 bg-white rounded shadow-sm h-100">
          <div class="mb-3 text-warning fs-2">
            <i class="bi bi-award-fill"></i>
          </div>
          <h5 class="fw-bold mb-3">Internship Benefits</h5>
          <ul class="list-unstyled text-muted mb-0">
            <li class="mb-2">
              <i class="bi bi-patch-check-fill text-success me-2"></i>
              Industry Internship Certificate
            </li>
            <li class="mb-2">
              <i class="bi bi-gem text-success me-2"></i>
              <strong>1 Year FREE Elldy Premium Access</strong>
            </li>
            <li class="mb-2">
              <i class="bi bi-laptop-fill text-success me-2"></i>
              Hands-on with Real Business Datasets
            </li>
            <li class="mb-2">
              <i class="bi bi-briefcase-fill text-success me-2"></i>
              Real-world Dashboard Projects
            </li>
            <li>
              <i class="bi bi-lightning-fill text-success me-2"></i>
              Career-focused, Practical Training
            </li>
          </ul>
        </div>
      </div>

    </div>

    <!-- CTA -->
    <div class="text-center mt-5">
      <a href="{% url 'signup' %}"
         class="btn btn-lg fw-bold text-white px-5"
         style="background: linear-gradient(135deg, #1e88e5, #42a5f5);
                border-radius: 50px;
                box-shadow: 0 8px 20px rgba(30,136,229,0.4);">
        <i class="bi bi-person-plus-fill me-2"></i>
        Apply for Internship
      </a>

      <p class="mt-3 text-muted fw-semibold">
        🚀 Learn. Build. Get Certified. Access Elldy Premium for 1 Year – Free.
      </p>
    </div>

  </div>
</section>




<!-- ABOUT US: Elldy BI & DI Platform -->
<section class="py-5" style="background: linear-gradient(to right, #f5f9ff, #ffffff);">
  <div class="container" data-aos="fade-up">

    <!-- Section Title -->
    <div class="text-center mb-4">
      <h2 class="fw-bold" style="color: #1565c0;">
        About <span style="color: #0d47a1;">Elldy BI & DI Platform</span>
      </h2>
      <div style="width: 80px; height: 4px; background: linear-gradient(to right, #42a5f5, #1e88e5); margin: 10px auto; border-radius: 2px;"></div>
    </div>

    <!-- Description -->
    <div class="mx-auto" style="max-width: 950px;">
      <p class="text-muted fs-6 mb-4">
        <strong>Elldy</strong> is an advanced <strong>Business Intelligence (BI)</strong> and <strong>Data Intelligence (DI)</strong> platform designed to transform raw, complex data into actionable insights and interactive dashboards. 
        From cleaning and structuring datasets to applying AI-driven analytics, Elldy empowers organizations to harness the full value of their data.
      </p>
      <p class="text-muted fs-6 mb-4">
        Whether you’re analyzing financials, forecasting growth, or monitoring operations, Elldy enables data-driven decision-making with powerful BI dashboards and DI-driven automation — all without writing a single line of code.
      </p>

      <!-- Feature Points -->
      <div class="row gy-3 mb-4">
        <div class="col-md-6 d-flex align-items-start">
          <i class="fas fa-database text-primary me-2 mt-1"></i>
          <span>Automated Data Preparation, Cleansing & Structuring</span>
        </div>
        <div class="col-md-6 d-flex align-items-start">
          <i class="fas fa-chart-line text-primary me-2 mt-1"></i>
          <span>Interactive BI Dashboards & Real-Time KPIs</span>
        </div>
        <div class="col-md-6 d-flex align-items-start">
          <i class="fas fa-robot text-primary me-2 mt-1"></i>
          <span>AI-Powered DI Insights, Forecasts & Anomaly Detection</span>
        </div>
        <div class="col-md-6 d-flex align-items-start">
          <i class="fas fa-network-wired text-primary me-2 mt-1"></i>
          <span>Seamless Workflow Automation & Multi-Source Integration(CSV/EXCEL)</span>
        </div>
      </div>

      <!-- Closing Line -->
      <p class="fw-bold text-dark mb-4">
        From <span style="color: #1565c0;">data preparation</span> to 
        <span style="color: #1565c0;">business intelligence</span> and 
        <span style="color: #1565c0;">data intelligence</span> — 
        Elldy delivers clarity, automation, and speed in one intelligent platform.
      </p>

      <!-- Arklytics Credit -->
      <div class="p-3 rounded text-center fw-semibold" style="background: #e3f2fd; color: #0d47a1;">
        <i class="fas fa-building me-2"></i>
        Elldy BI & DI is launched and managed by <strong>Arklytics Solutions and Innovations</strong>.
      </div>
    </div>
  </div>
</section>



<section class="container py-5">
  <h2 class="text-center mb-3" style="text-decoration: underline; color:#ff5722;">Pricing Plans</h2>
  <p class="text-muted text-center mb-4 fs-5">
    Start with a <strong>Free Trial</strong> — no credit or debit card required.
    Enjoy full access for <strong>21 days</strong> and explore the power of Elldy BI without any commitments.
  </p>

  <!-- Currency & Billing Selection -->
  <div class="d-flex justify-content-center align-items-center mb-4 gap-3 flex-wrap">
    <div class="d-flex align-items-center gap-2">
      <label class="fw-bold">Currency:</label>
      <select id="currencySelect" class="form-select w-auto">
        <option value="USD"  selected>USD ($)</option>
        <option value="INR">INR (₹)</option>
        
      </select>
    </div>
    <div class="d-flex align-items-center gap-2">
      <label class="fw-bold">Billing:</label>
      <select id="billingSelect" class="form-select w-auto">
        <option value="monthly" selected>Monthly</option>
        <option value="yearly">Yearly (10% off)</option>
      </select>
    </div>
  </div>

  <div class="row justify-content-center">

    <!-- Free Trial -->
    <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
      <div class="card shadow-lg p-4 rounded border-0 h-100">
        <div class="text-center mb-3">
          <h4 style="text-decoration: underline;">Elldy Free Trial</h4>
          <p class="text-success fw-semibold"><i class="bi bi-calendar-check-fill me-2"></i>Free for 21 days</p>
          <h4 class="price text-success" data-inr="0" data-usd="0">₹0</h4>
        </div>
        <ul class="list-unstyled mb-4">
          <li class="mb-2"><i class="bi bi-people-fill text-success me-2"></i>Single User</li>
          <li class="mb-2"><i class="bi bi-hdd-stack-fill text-success me-2"></i>500 MB Storage</li>
          <li class="mb-2"><i class="bi bi-bar-chart-steps text-success me-2"></i>Interactive Dashboards</li>
          <li class="mb-2"><i class="bi bi-link-45deg text-success me-2"></i>Public Link Sharing</li>
          <li class="mb-2"><i class="bi bi-magic text-success me-2"></i>Automatic Data Cleaning</li>
          <li class="mb-2"><i class="bi bi-arrow-repeat text-success me-2"></i>Data Transformation Tools</li>
          <li class="mb-2"><i class="bi bi-graph-up-arrow text-success me-2"></i>Auto-generated KPIs</li>
          <li class="mb-2"><i class="bi bi-envelope-check-fill text-success me-2"></i>Email Support</li>
        </ul>
        <a href="{% url 'signup' %}" class="btn fw-bold text-white"
           style="background:linear-gradient(135deg,#1e88e5,#42a5f5);border-radius:50px;"
           onmouseover="this.style.background='linear-gradient(135deg,#1565c0,#1e88e5)'"
           onmouseout="this.style.background='linear-gradient(135deg,#1e88e5,#42a5f5)'">
          <i class="bi bi-person-plus-fill me-2"></i>Signup Now
        </a>
      </div>
    </div>

    <!-- Choice 1 -->
    <div class="col-md-4 mb-4" data-aos="fade-up">
      <div class="card shadow-lg p-4 rounded border-0 h-100">
        <div class="text-center mb-3">
          <h4 style="text-decoration: underline;">Elldy Choice 1</h4>
          <h4 class="price text-primary" data-inr="999" data-usd="12">₹999 / month</h4>
        </div>
        <ul class="list-unstyled mb-4">
          <li class="mb-2"><i class="bi bi-people-fill text-primary me-2"></i>Team 3 (Incl. Admin)</li>
          <li class="mb-2"><i class="bi bi-hdd-network-fill text-primary me-2"></i>2 GB Storage</li>
          <li class="mb-2"><i class="bi bi-bar-chart-steps text-primary me-2"></i>Interactive Dashboards</li>
          <li class="mb-2"><i class="bi bi-link-45deg text-primary me-2"></i>Public Link Sharing</li>
          <li class="mb-2"><i class="bi bi-magic text-primary me-2"></i>Automatic Data Cleaning</li>
          <li class="mb-2"><i class="bi bi-arrow-repeat text-primary me-2"></i>Data Transformation Tools</li>
          <li class="mb-2"><i class="bi bi-graph-up-arrow text-primary me-2"></i>Auto-generated KPIs</li>
          <li class="mb-2"><i class="bi bi-envelope-check-fill text-primary me-2"></i>Email Support</li>
        </ul>
        <a href="{% url 'signup' %}" class="btn fw-bold text-white"
           style="background:linear-gradient(135deg,#1e88e5,#42a5f5);border-radius:50px;"
           onmouseover="this.style.background='linear-gradient(135deg,#1565c0,#1e88e5)'"
           onmouseout="this.style.background='linear-gradient(135deg,#1e88e5,#42a5f5)'">
          <i class="bi bi-person-plus-fill me-2"></i>Signup Now
        </a>
      </div>
    </div>

    <!-- Business -->
    <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
      <div class="card shadow-lg p-4 rounded border-0 h-100">
        <div class="text-center mb-3">
          <h4 style="text-decoration: underline;">Elldy Business</h4>
          <h4 class="price text-primary" data-inr="5499" data-usd="65">₹5499 / month</h4>
        </div>
        <ul class="list-unstyled mb-4">
          <li class="mb-2"><i class="bi bi-people-fill text-primary me-2"></i>Team 15 (Incl. Admin)</li>
          <li class="mb-2"><i class="bi bi-hdd-network-fill text-primary me-2"></i>Unlimited Storage</li>
          <li class="mb-2"><i class="bi bi-bar-chart-steps text-primary me-2"></i>Interactive Dashboards</li>
          <li class="mb-2"><i class="bi bi-link-45deg text-primary me-2"></i>Public Link Sharing</li>
          <li class="mb-2"><i class="bi bi-magic text-primary me-2"></i>Automatic Data Cleaning</li>
          <li class="mb-2"><i class="bi bi-arrow-repeat text-primary me-2"></i>Data Transformation Tools</li>
          <li class="mb-2"><i class="bi bi-graph-up-arrow text-primary me-2"></i>Auto-generated KPIs</li>
          <li class="mb-2"><i class="bi bi-envelope-check-fill text-primary me-2"></i>Email Support</li>
        </ul>
        <a href="{% url 'signup' %}" class="btn fw-bold text-white"
           style="background:linear-gradient(135deg,#1e88e5,#42a5f5);border-radius:50px;"
           onmouseover="this.style.background='linear-gradient(135deg,#1565c0,#1e88e5)'"
           onmouseout="this.style.background='linear-gradient(135deg,#1e88e5,#42a5f5)'">
          <i class="bi bi-person-plus-fill me-2"></i>Signup Now
        </a>
      </div>
    </div>

  </div>
</section>

<script>
const currencySelect = document.getElementById('currencySelect');
const billingSelect = document.getElementById('billingSelect');

function updatePrices() {
  const currency = currencySelect.value;
  const billing = billingSelect.value;

  document.querySelectorAll('.price').forEach(el => {
    const inr = parseFloat(el.getAttribute('data-inr'));
    const usd = parseFloat(el.getAttribute('data-usd'));
    let price = currency === 'INR' ? inr : usd;

    if(billing === 'yearly') price = (price * 12 * 0.9).toFixed(2); // 10% discount yearly

    el.textContent = currency === 'INR' ? `₹${price} / ${billing}` : `$${price} / ${billing}`;
  });
}

// Initialize prices on page load
updatePrices();

currencySelect.addEventListener('change', updatePrices);
billingSelect.addEventListener('change', updatePrices);

</script>


  <!-- Section: Why Choose Elldy -->
  <section class="py-5 bg-light" id="key-features">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="fw-bold">
          Why Choose <span class="text-success">Elldy</span>?
        </h2>
        <h5 class="text-primary fw-semibold mt-2">
          Empowering Smarter Business Decisions with Seamless Analytics
        </h5>
        <p class="text-muted mt-3">
          From connecting your data to sharing insights securely, Elldy gives you complete control
          and clarity over your analytics journey.
        </p>
      </div>

      <div class="row g-4">

        <!-- Feature 1: Data Integration -->
        <div class="col-md-6" data-aos="fade-right">
          <div class="p-4 bg-white rounded shadow h-100 text-center">
            <img src="https://cdn-icons-png.flaticon.com/512/5974/5974633.png" alt="Data Integration" width="60">
            <h5 class="mt-3 fw-bold">🔌 Multi-Source Data Integration</h5>
            <p class="text-muted">Easily connect to Excel, CSV files, cloud spreadsheets like Google Sheets, and
              databases including MySQL and PostgreSQL. Use APIs to pull in live data from your platforms — no coding
              required. Your data flows into Elldy in real time, clean and ready for action.</p>
          </div>
        </div>

        <!-- Feature 2: Team Collaboration -->
        <div class="col-md-6" data-aos="fade-left">
          <div class="p-4 bg-white rounded shadow h-100 text-center">
            <img src="https://cdn-icons-png.flaticon.com/512/942/942748.png" alt="Team Collaboration" width="60">
            <h5 class="mt-3 fw-bold">🤝 Team Collaboration</h5>
            <p class="text-muted">Work together seamlessly by sharing dashboards with teammates. Add comments, highlight
              insights, and assign actions right inside your reports. With role-based access, everyone sees only what
              they need to — securely and in real time.</p>
          </div>
        </div>

        
        <div class="col-md-6" data-aos="fade-right">
          <div class="p-4 bg-white rounded shadow h-100 text-center">
            <img src="https://cdn-icons-png.flaticon.com/512/929/929564.png" alt="Mobile-Friendly" width="60">
            <h5 class="mt-3 fw-bold">📱 Responsive Dashboards</h5>
            <p class="text-muted">Whether you're on a phone, tablet, or desktop, your dashboards look great and work
              perfectly. Elldy is built with full responsiveness, ensuring fast performance and visual clarity across
              all devices, even on the go.</p>
          </div>
        </div>

        <!-- Feature 4: Security & Privacy -->
        <div class="col-md-6" data-aos="fade-left">
          <div class="p-4 bg-white rounded shadow h-100 text-center">
            <img src="https://cdn-icons-png.flaticon.com/512/3064/3064197.png" alt="Security" width="60">
            <h5 class="mt-3 fw-bold">🔒 Secure by Design</h5>
            <p class="text-muted">Your data is protected with end-to-end encryption and strict access control. Elldy
              follows global compliance frameworks like GDPR, so your privacy is not just a feature — it’s a foundation.
              We don’t just store data; we safeguard it.</p>
          </div>
        </div>

      </div> 
    </div> 
  </section>




<section id="bi-features" class="py-5 bg-light">
  <div class="container" data-aos="fade-up">
    <h2 class="text-center fw-bold mb-4 text-gradient">AI-Powered BI for Analysts and Decision Makers</h2>
    <p class="text-center text-muted mb-5 fs-5">All-in-One BI Engine: Stats, AI, Forecasts & More</p>

    <div class="row g-4">
      <!-- Feature Box -->
      <div class="col-md-6 col-lg-4">
        <div class="p-4 bg-white rounded shadow-sm h-100 text-center feature-box" data-aos="zoom-in">
          <div class="mb-3 fs-1 text-primary"><i class="bi bi-speedometer2"></i></div>
          <h5 class="fw-bold">Quick Stats</h5>
          <p class="text-muted">Instantly see Sum, Mean, Min, Max, and Variations without using formulas.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="p-4 bg-white rounded shadow-sm h-100 text-center feature-box" data-aos="zoom-in">
          <div class="mb-3 fs-1 text-success"><i class="bi bi-diagram-3"></i></div>
          <h5 class="fw-bold">Data Grouping & Aggregation</h5>
          <p class="text-muted">Group by category, region, or time to discover powerful patterns.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="p-4 bg-white rounded shadow-sm h-100 text-center feature-box" data-aos="zoom-in">
          <div class="mb-3 fs-1 text-warning"><i class="bi bi-graph-up-arrow"></i></div>
          <h5 class="fw-bold">Trend Analysis</h5>
          <p class="text-muted">Visually monitor how your metrics change over time to identify trends.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="p-4 bg-white rounded shadow-sm h-100 text-center feature-box" data-aos="zoom-in">
          <div class="mb-3 fs-1 text-danger"><i class="bi bi-link-45deg"></i></div>
          <h5 class="fw-bold">Correlation Analysis</h5>
          <p class="text-muted">Instantly uncover relationships between different metrics.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="p-4 bg-white rounded shadow-sm h-100 text-center feature-box" data-aos="zoom-in">
          <div class="mb-3 fs-1 text-info"><i class="bi bi-sliders"></i></div>
          <h5 class="fw-bold">Comparative Insights</h5>
          <p class="text-muted">Side-by-side comparison across time, categories, or KPIs for benchmarking.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="p-4 bg-white rounded shadow-sm h-100 text-center feature-box" data-aos="zoom-in">
          <div class="mb-3 fs-1 text-secondary"><i class="bi bi-cpu"></i></div>
          <h5 class="fw-bold">AI-Powered Insights</h5>
          <p class="text-muted">Automatically detect outliers, patterns, and hidden growth signals.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="p-4 bg-white rounded shadow-sm h-100 text-center feature-box" data-aos="zoom-in">
          <div class="mb-3 fs-1 text-danger"><i class="bi bi-exclamation-octagon"></i></div>
          <h5 class="fw-bold">Anomaly Detection</h5>
          <p class="text-muted">Spot spikes and dips with built-in AI and statistical algorithms.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="p-4 bg-white rounded shadow-sm h-100 text-center feature-box" data-aos="zoom-in">
          <div class="mb-3 fs-1 text-primary"><i class="bi bi-bar-chart-line"></i></div>
          <h5 class="fw-bold">Forecasting</h5>
          <p class="text-muted">Predict future performance with smart AI forecasting tools.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="p-4 bg-white rounded shadow-sm h-100 text-center feature-box" data-aos="zoom-in">
          <div class="mb-3 fs-1 text-success"><i class="bi bi-pin-angle-fill"></i></div>
          <h5 class="fw-bold">Auto-KPI Generation</h5>
          <p class="text-muted">Track your goals automatically with live Key Performance Indicators.</p>
        </div>
      </div>
    </div>
  </div>
</section>






<!-- FOOTER -->
<footer class="text-white pt-5 pb-4" style="background: linear-gradient(135deg, #1b1f2a, #10131a);">
  <div class="container">
    <div class="row gy-4" data-aos="fade-up">

      <!-- Column 1: Logo & About -->
      <div class="col-lg-4 col-md-6">
        <div class="d-flex align-items-center mb-3">
          <img src="{% static 'myapp/assets/elldy-logo.png' %}" alt="Elldy Logo"
               class="img-fluid me-2" style="width: 150px;">
        </div>
        <p class="text-light opacity-75">
          Elldy BI is your AI-powered partner for transforming raw data into strategic business insights. 
          Seamless, secure, and scalable — built for the modern analyst.
        </p>
      </div>

      <!-- Column 2: Quick Links -->
      <div class="col-lg-2 col-md-6">
        <h6 class="fw-bold text-uppercase text-warning mb-3">Quick Links</h6>
        <ul class="list-unstyled footer-links">
          <li><a href="{% url 'home_website'%}">Home</a></li>
          <li><a href="{%url 'about'%}">About</a></li>
          <li><a href="{%url 'pricing'%}">Pricing</a></li>
          <li><a href="{%url 'contact'%}">Contact</a></li>
        </ul>
      </div>

      <!-- Column 3: Legal -->
      <div class="col-lg-3 col-md-6">
        <h6 class="fw-bold text-uppercase text-warning mb-3">Legal</h6>
        <ul class="list-unstyled footer-links">
          <li><a href="{%url 'terms'%}">Terms of Use</a></li>
          <li><a href="{%url 'privacy'%}">Privacy Policy</a></li>
          <li><a href="{%url 'security'%}">Data Security</a></li>
          <li><a href="{%url 'refund'%}">Refund & Cancellation</a></li>
        </ul>
      </div>

      <!-- Column 4: Contact -->
      <div class="col-lg-3 col-md-6">
        <h6 class="fw-bold text-uppercase text-warning mb-3">Contact</h6>
        <ul class="list-unstyled text-light opacity-75">
          <li class="mb-2"><i class="fas fa-envelope me-2 text-primary"></i> info@arklytics.in</li>
          <li class="mb-2"><i class="fas fa-globe me-2 text-primary"></i> arklytics.in</li>
          <li class="mb-2"><i class="fas fa-globe me-2 text-primary"></i> elldy.com</li>
        </ul>
        <!-- Social Media -->
        <div class="mt-3">
          <a href="#" class="text-light fs-5 me-3"><i class="fab fa-linkedin"></i></a>
          <a href="#" class="text-light fs-5 me-3"><i class="fab fa-twitter"></i></a>
          <a href="#" class="text-light fs-5"><i class="fab fa-facebook"></i></a>
        </div>
      </div>

    </div>

    <!-- Divider -->
    <hr class="border-light opacity-25 mt-4" />

    <!-- Bottom Note -->
    <div class="text-center">
      <p class="mb-0 text-light opacity-75 small">
        © 2025 <strong>elldy.com</strong> — All Rights Reserved | Launched by <strong>Arklytics Solutions & Innovations</strong>
      </p>
    </div>
  </div>
</footer>

<!-- Footer Links Hover Effect -->
<style>
  .footer-links li {
    margin-bottom: 0.6rem;
  }
  .footer-links a {
    color: hsla(182, 100%, 70%, 0.75);
    text-decoration: none;
    transition: color 0.3s ease;
  }
  .footer-links a:hover {
    color: #ffffff;
  }
</style>




  <!-- JS Libraries -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // PIE CHART – What Elldy Automates
  const ctxPie = document.getElementById('elldyAutomationChart').getContext('2d');
  new Chart(ctxPie, {
    type: 'pie',
    data: {
      labels: ['Data Cleaning', 'Data Transformation', 'Data Type Assignment', 'Date Handling'],
      datasets: [{
        data: [60, 20, 10, 10],
        backgroundColor: ['#00acc1', '#26a69a', '#ffa726', '#ef5350'],
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { position: 'bottom' }
      }
    }
  });

  // BAR CHART – What Elldy Delivers
  const ctxBar = document.getElementById('elldyCapabilitiesChart').getContext('2d');
  new Chart(ctxBar, {
    type: 'bar',
    data: {
      labels: ['Data Analysis', 'Visualizations', 'Auto KPIs', 'Dashboards'],
      datasets: [{
        label: 'Capabilities',
        data: [85, 80, 70, 95],
        backgroundColor: ['#42a5f5', '#66bb6a', '#ab47bc', '#ffa726'],
        borderRadius: 6,
        barThickness: 30
      }]
    },
    options: {
      responsive: true,
      indexAxis: 'y',
      scales: {
        x: { beginAtZero: true }
      },
      plugins: {
        legend: { display: false }
      }
    }
  });

  // NEW CHART – Supported Operations
  const ctxOps = document.getElementById('elldyOperationsChart').getContext('2d');
  new Chart(ctxOps, {
    type: 'polarArea',
    data: {
      labels: ['Quick Stats', 'Grouping', 'Trend Analysis', 'Correlation Analysis', 'Comparative Analysis', 'AI Insights'],
      datasets: [{
        label: 'Operations',
        data: [70, 65, 75, 60, 68, 80],
        backgroundColor: [
          '#42a5f5', '#66bb6a', '#ffa726', '#ef5350', '#ab47bc', '#26c6da'
        ]
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { position: 'bottom' }
      }
    }
  });
</script>



  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>AOS.init();</script>




</body>

</html>
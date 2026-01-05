<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Elldy - Education Analytics & Learning Intelligence Platform</title>
  <meta name="description" content="Transform educational outcomes with data-driven insights. Track student performance, optimize learning paths, and improve institutional effectiveness.">
  <link rel="icon" type="image/png" href="https://arklytics.in/images/favi.png">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- AOS -->
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <!-- FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
  
  <style>
    :root {
      --primary-indigo: #3f51b5;
      --secondary-indigo: #5c6bc0;
      --education-blue: #2196f3;
      --success-green: #4caf50;
      --warning-amber: #ff9800;
    }

    .education-hero {
      background: linear-gradient(135deg, #f3f5ff 0%, #e8eaf6 100%);
      padding: 5rem 0;
    }

    .section-title {
      position: relative;
      margin-bottom: 3rem;
    }

    .section-title::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 4px;
      background: linear-gradient(to right, var(--primary-indigo), var(--warning-amber));
      border-radius: 2px;
    }

    .insight-card {
      border: none;
      border-radius: 15px;
      transition: all 0.3s ease;
      overflow: hidden;
      background: white;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .insight-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(63, 81, 181, 0.15);
    }

    .insight-icon {
      width: 70px;
      height: 70px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
      font-size: 30px;
    }

    .insight-1 { background: rgba(63, 81, 181, 0.1); color: var(--primary-indigo); }
    .insight-2 { background: rgba(33, 150, 243, 0.1); color: var(--education-blue); }
    .insight-3 { background: rgba(76, 175, 80, 0.1); color: var(--success-green); }
    .insight-4 { background: rgba(255, 152, 0, 0.1); color: var(--warning-amber); }

    .metric-badge {
      background: linear-gradient(45deg, var(--primary-indigo), var(--secondary-indigo));
      color: white;
      padding: 5px 15px;
      border-radius: 20px;
      font-size: 0.85rem;
      font-weight: 600;
    }

    .use-case-box {
      background: white;
      border-radius: 15px;
      padding: 25px;
      height: 100%;
      border-left: 5px solid var(--primary-indigo);
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .kpi-display {
      background: linear-gradient(135deg, var(--primary-indigo), var(--secondary-indigo));
      color: white;
      border-radius: 15px;
      padding: 30px;
      margin: 20px 0;
    }

    .nav-pills-education .nav-link {
      border-radius: 30px;
      padding: 10px 25px;
      margin: 0 5px;
      font-weight: 600;
    }

    .nav-pills-education .nav-link.active {
      background: linear-gradient(45deg, var(--primary-indigo), var(--warning-amber));
      color: white !important;
    }

    .education-gradient-text {
      background: linear-gradient(45deg, var(--primary-indigo), var(--warning-amber));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    /* Dashboard Visual Styles */
    .dashboard-visual {
      background: linear-gradient(145deg, #ffffff, #f5f7ff);
      border-radius: 12px;
      padding: 2.5rem;
      height: 100%;
      border: 1px solid rgba(63, 81, 181, 0.1);
      box-shadow: 0 10px 40px rgba(63, 81, 181, 0.08);
      position: relative;
      overflow: hidden;
    }
    
    .dashboard-visual::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--primary-indigo), var(--warning-amber));
    }
    
    .chart-placeholder {
      height: 200px;
      background: linear-gradient(135deg, rgba(63, 81, 181, 0.05) 0%, rgba(255, 152, 0, 0.05) 100%);
      border-radius: 8px;
      position: relative;
      margin: 1.5rem 0;
    }
    
    .chart-placeholder::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 0;
      right: 0;
      height: 2px;
      background: rgba(63, 81, 181, 0.1);
      transform: translateY(-50%);
    }
    
    .chart-placeholder::after {
      content: '📚 Learning Analytics Dashboard';
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      color: var(--primary-indigo);
      font-weight: 600;
      font-size: 1.1rem;
      text-align: center;
    }
    
    .data-point {
      display: flex;
      align-items: center;
      margin-bottom: 1rem;
      padding: 0.75rem;
      background: white;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    
    .data-point-icon {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 1rem;
      font-size: 1.2rem;
    }
    
    .metric-value {
      font-size: 1.5rem;
      font-weight: 700;
      background: linear-gradient(45deg, var(--primary-indigo), var(--warning-amber));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    
    .feature-highlight {
      display: flex;
      align-items: flex-start;
      margin-bottom: 1.5rem;
      padding: 1.25rem;
      background: rgba(255, 255, 255, 0.7);
      border-radius: 10px;
      border-left: 4px solid var(--primary-indigo);
    }
    
    .feature-icon {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      background: rgba(63, 81, 181, 0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 1.25rem;
      color: var(--primary-indigo);
      font-size: 1.5rem;
      flex-shrink: 0;
    }
    
    .learning-path {
      background: linear-gradient(135deg, #e8eaf6 0%, #fff3e0 100%);
      border-radius: 10px;
      padding: 1.5rem;
      margin: 1rem 0;
    }
    
    .path-step {
      display: flex;
      align-items: center;
      margin-bottom: 1rem;
      padding: 0.75rem;
      background: white;
      border-radius: 8px;
      position: relative;
    }
    
    .path-step::after {
      content: '→';
      position: absolute;
      right: -15px;
      color: var(--primary-indigo);
      font-weight: bold;
    }
    
    .path-step:last-child::after {
      display: none;
    }
    
    .grade-badge {
      display: inline-flex;
      align-items: center;
      background: linear-gradient(45deg, var(--success-green), #81c784);
      color: white;
      padding: 5px 12px;
      border-radius: 15px;
      font-size: 0.85rem;
      font-weight: 600;
      margin: 0 5px 5px 0;
    }
    
    .subject-tag {
      display: inline-block;
      background: rgba(63, 81, 181, 0.1);
      color: var(--primary-indigo);
      padding: 4px 10px;
      border-radius: 12px;
      font-size: 0.8rem;
      margin: 2px;
    }
  </style>
</head>

<body>

<!-- Include Header -->
<?php include 'header.php'; ?>

<!-- Hero Section -->
<section class="education-hero">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6" data-aos="fade-right">
        <h1 class="fw-bold mb-4 display-5">
          <span class="education-gradient-text">Education Analytics</span>
          <br>Transforming Learning with Data Intelligence
        </h1>
        <p class="lead mb-4 text-muted">
          Drive student success, optimize teaching strategies, and improve institutional effectiveness 
          with Elldy's AI-powered education analytics platform.
        </p>
        <div class="d-flex gap-3 mb-4">
          <div class="metric-badge">25% Improvement in Learning Outcomes</div>
          <div class="metric-badge" style="background: linear-gradient(45deg, #ff9800, #ffb74d);">30% Reduction in Dropout Rates</div>
        </div>
        <a href="signup.php" class="btn btn-lg btn-primary px-5 py-3 fw-bold" style="background: var(--primary-indigo); border-color: var(--primary-indigo);">
          <i class="bi bi-mortarboard-fill me-2"></i> Start Education Trial
        </a>
        <p class="mt-3 small text-muted">Free for academic institutions • FERPA Compliant • LMS Integration</p>
      </div>
      <div class="col-lg-6" data-aos="fade-left">
        <div class="dashboard-visual">
          <h5 class="fw-bold mb-4 education-gradient-text">Learning Analytics Dashboard</h5>
          
          <div class="d-flex justify-content-between mb-4">
            <div class="text-center">
              <div class="metric-value">87.5%</div>
              <div class="small text-muted">Student Engagement</div>
            </div>
            <div class="text-center">
              <div class="metric-value">92.3%</div>
              <div class="small text-muted">Course Completion</div>
            </div>
            <div class="text-center">
              <div class="metric-value">3.8/4.0</div>
              <div class="small text-muted">Average GPA</div>
            </div>
          </div>
          
          <div class="chart-placeholder"></div>
          
          <div class="learning-path">
            <h6 class="fw-bold mb-3">Student Performance Tracking</h6>
            <div class="path-step">
              <i class="bi bi-book text-primary me-3"></i>
              <div>
                <div class="fw-bold">Course Enrollment</div>
                <div class="small text-muted">245 students this semester</div>
              </div>
            </div>
            <div class="path-step">
              <i class="bi bi-clipboard-check text-primary me-3"></i>
              <div>
                <div class="fw-bold">Assessment Performance</div>
                <div class="small text-muted">Avg. score: 82.4%</div>
              </div>
            </div>
            <div class="path-step">
              <i class="bi bi-graph-up text-primary me-3"></i>
              <div>
                <div class="fw-bold">Learning Progression</div>
                <div class="small text-muted">Weekly improvement: +4.2%</div>
              </div>
            </div>
          </div>
          
          <div class="mt-3">
            <span class="subject-tag">Mathematics</span>
            <span class="subject-tag">Science</span>
            <span class="subject-tag">Language Arts</span>
            <span class="subject-tag">History</span>
          </div>
          
          <p class="mt-3 small text-muted">
            <i class="bi bi-shield-check text-success me-1"></i>
            FERPA compliant data protection
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Key Education Insights -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold section-title">Education Intelligence Solutions</h2>
      <p class="text-muted">Comprehensive analytics for modern educational institutions</p>
    </div>

    <div class="row g-4">
      <!-- Insight 1 -->
      <div class="col-md-6 col-lg-3" data-aos="zoom-in">
        <div class="insight-card text-center p-4 h-100">
          <div class="insight-icon insight-1">
            <i class="bi bi-person-video3"></i>
          </div>
          <h5 class="fw-bold">Student Performance</h5>
          <p class="text-muted small">Track individual and cohort performance, identify at-risk students, and personalize learning interventions.</p>
          <ul class="list-unstyled text-start mt-3">
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Early Warning Systems</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Learning Gaps Analysis</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Progress Tracking</li>
          </ul>
        </div>
      </div>

      <!-- Insight 2 -->
      <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="100">
        <div class="insight-card text-center p-4 h-100">
          <div class="insight-icon insight-2">
            <i class="bi bi-clipboard-data"></i>
          </div>
          <h5 class="fw-bold">Curriculum Analytics</h5>
          <p class="text-muted small">Evaluate curriculum effectiveness, identify improvement areas, and optimize learning materials and sequencing.</p>
          <ul class="list-unstyled text-start mt-3">
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Learning Outcome Alignment</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Content Effectiveness</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Skill Progression Mapping</li>
          </ul>
        </div>
      </div>

      <!-- Insight 3 -->
      <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="200">
        <div class="insight-card text-center p-4 h-100">
          <div class="insight-icon insight-3">
            <i class="bi bi-people-fill"></i>
          </div>
          <h5 class="fw-bold">Institutional Effectiveness</h5>
          <p class="text-muted small">Monitor institutional KPIs, track resource utilization, and measure overall educational quality and impact.</p>
          <ul class="list-unstyled text-start mt-3">
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Retention & Graduation Rates</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Resource Allocation</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Accreditation Metrics</li>
          </ul>
        </div>
      </div>

      <!-- Insight 4 -->
      <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="300">
        <div class="insight-card text-center p-4 h-100">
          <div class="insight-icon insight-4">
            <i class="bi bi-lightbulb"></i>
          </div>
          <h5 class="fw-bold">Learning Engagement</h5>
          <p class="text-muted small">Measure student engagement across digital and physical learning environments to optimize teaching strategies.</p>
          <ul class="list-unstyled text-start mt-3">
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Digital Interaction Tracking</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Class Participation</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Learning Behavior Patterns</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Education Use Cases -->
<section class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold section-title">Education Analytics Applications</h2>
    </div>

    <ul class="nav nav-pills justify-content-center nav-pills-education mb-5" id="educationTab" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="k12-tab" data-bs-toggle="tab" data-bs-target="#k12" type="button">
          <i class="bi bi-backpack me-2"></i>K-12 Schools
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="higher-ed-tab" data-bs-toggle="tab" data-bs-target="#higher-ed" type="button">
          <i class="bi bi-mortarboard me-2"></i>Higher Education
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="corporate-tab" data-bs-toggle="tab" data-bs-target="#corporate" type="button">
          <i class="bi bi-briefcase me-2"></i>Corporate Training
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="online-tab" data-bs-toggle="tab" data-bs-target="#online" type="button">
          <i class="bi bi-laptop me-2"></i>Online Learning
        </button>
      </li>
    </ul>

    <div class="tab-content" id="educationTabContent">
      <!-- K-12 Schools Tab -->
      <div class="tab-pane fade show active" id="k12" role="tabpanel">
        <div class="row g-4">
          <div class="col-md-6" data-aos="fade-right">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-graph-up text-primary me-2"></i>Student Progress Monitoring</h5>
              <p>Track individual student growth across subjects and identify learning gaps for targeted interventions.</p>
              <div class="mt-3">
                <span class="badge bg-light text-dark me-2">Progress Tracking</span>
                <span class="badge bg-light text-dark me-2">Intervention Planning</span>
                <span class="badge bg-light text-dark">Parent Reporting</span>
              </div>
              <div class="mt-3">
                <span class="grade-badge">Grade 5-8</span>
                <span class="grade-badge">Grade 9-12</span>
              </div>
            </div>
          </div>
          <div class="col-md-6" data-aos="fade-left">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-flag text-primary me-2"></i>Early Warning System</h5>
              <p>Identify at-risk students using predictive analytics to prevent dropouts and improve graduation rates.</p>
              <div class="mt-3">
                <span class="badge bg-light text-dark me-2">Risk Indicators</span>
                <span class="badge bg-light text-dark me-2">Attendance Patterns</span>
                <span class="badge bg-light text-dark">Behavioral Signals</span>
              </div>
            </div>
          </div>
          <div class="col-md-6" data-aos="fade-right">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-clipboard-check text-primary me-2"></i>Standardized Test Analysis</h5>
              <p>Analyze assessment results to improve test preparation and align curriculum with learning standards.</p>
              <div class="mt-3">
                <span class="badge bg-light text-dark me-2">Score Trends</span>
                <span class="badge bg-light text-dark me-2">Subgroup Analysis</span>
                <span class="badge bg-light text-dark">Performance Gaps</span>
              </div>
            </div>
          </div>
          <div class="col-md-6" data-aos="fade-left">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-people text-primary me-2"></i>Teacher Effectiveness</h5>
              <p>Evaluate teaching strategies and provide data-driven feedback for professional development.</p>
              <div class="mt-3">
                <span class="badge bg-light text-dark me-2">Instructional Methods</span>
                <span class="badge bg-light text-dark me-2">Classroom Management</span>
                <span class="badge bg-light text-dark">Student Outcomes</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Higher Education Tab -->
      <div class="tab-pane fade" id="higher-ed" role="tabpanel">
        <div class="row g-4">
          <div class="col-md-6">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-graduation-cap text-primary me-2"></i>Retention & Graduation Analytics</h5>
              <p>Predict student retention risks and implement strategies to improve graduation rates and time-to-degree.</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-award text-primary me-2"></i>Learning Outcome Assessment</h5>
              <p>Measure program effectiveness and ensure alignment with accreditation requirements and industry standards.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Corporate Training Tab -->
      <div class="tab-pane fade" id="corporate" role="tabpanel">
        <div class="row g-4">
          <div class="col-md-6">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-briefcase text-primary me-2"></i>Training ROI Analysis</h5>
              <p>Measure the business impact of training programs and optimize learning investments.</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-graph-up-arrow text-primary me-2"></i>Skill Gap Analysis</h5>
              <p>Identify organizational skill gaps and align training programs with business objectives.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Online Learning Tab -->
      <div class="tab-pane fade" id="online" role="tabpanel">
        <div class="row g-4">
          <div class="col-md-6">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-laptop text-primary me-2"></i>Engagement Analytics</h5>
              <p>Track learner interaction with digital content and optimize course design for better engagement.</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-speedometer2 text-primary me-2"></i>Course Effectiveness</h5>
              <p>Measure learning outcomes in online environments and continuously improve course quality.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Education KPIs -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold section-title">Critical Education Metrics</h2>
      <p class="text-muted">Monitor educational performance with real-time analytics</p>
    </div>

    <div class="row g-4">
      <div class="col-md-6 col-lg-3" data-aos="fade-up">
        <div class="kpi-display text-center">
          <div class="display-3 fw-bold">CR</div>
          <h5>Course Completion Rate</h5>
          <p class="small">Percentage of students completing courses</p>
          <div class="mt-3">
            <span class="badge bg-light text-dark">Program Analysis</span>
            <span class="badge bg-light text-dark">Demographic Trends</span>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
        <div class="kpi-display text-center" style="background: linear-gradient(135deg, #2196f3 0%, #64b5f6 100%);">
          <div class="display-3 fw-bold">GPA</div>
          <h5>Grade Point Average</h5>
          <p class="small">Academic performance tracking across programs</p>
          <div class="mt-3">
            <span class="badge bg-light text-dark">Trend Analysis</span>
            <span class="badge bg-light text-dark">Department Comparison</span>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
        <div class="kpi-display text-center" style="background: linear-gradient(135deg, #4caf50 0%, #81c784 100%);">
          <div class="display-3 fw-bold">SES</div>
          <h5>Student Engagement Score</h5>
          <p class="small">Quantified measure of student participation</p>
          <div class="mt-3">
            <span class="badge bg-light text-dark">Digital Interaction</span>
            <span class="badge bg-light text-dark">Class Participation</span>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
        <div class="kpi-display text-center" style="background: linear-gradient(135deg, #ff9800 0%, #ffb74d 100%);">
          <div class="display-3 fw-bold">RR</div>
          <h5>Retention Rate</h5>
          <p class="small">Percentage of students continuing enrollment</p>
          <div class="mt-3">
            <span class="badge bg-light text-dark">Year-over-Year</span>
            <span class="badge bg-light text-dark">Program Comparison</span>
          </div>
        </div>
      </div>
    </div>

    <div class="row mt-5">
      <div class="col-md-8 mx-auto">
        <div class="card border-0 shadow-sm">
          <div class="card-body p-4">
            <h5 class="card-title fw-bold"><i class="bi bi-cpu-fill text-warning me-2"></i>AI-Powered Learning Predictions</h5>
            <p class="card-text">Elldy's education AI can predict:</p>
            <div class="row">
              <div class="col-md-6">
                <ul class="list-unstyled">
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Student performance trends</li>
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Dropout risk probability</li>
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Optimal learning pathways</li>
                </ul>
              </div>
              <div class="col-md-6">
                <ul class="list-unstyled">
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Course recommendation</li>
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Intervention effectiveness</li>
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Resource requirements</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Platform Features -->
<section class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold section-title">Education Platform Features</h2>
      <p class="text-muted">Built for the unique needs of educational institutions</p>
    </div>
    
    <div class="row g-4">
      <div class="col-md-6" data-aos="fade-up">
        <div class="feature-highlight">
          <div class="feature-icon">
            <i class="bi bi-shield-lock"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-2">FERPA Compliance</h5>
            <p class="text-muted mb-0">Fully compliant with FERPA regulations ensuring student data privacy and security with role-based access controls.</p>
            <div class="mt-2">
              <span class="badge bg-light text-dark me-2">Data Encryption</span>
              <span class="badge bg-light text-dark me-2">Access Controls</span>
              <span class="badge bg-light text-dark">Audit Logging</span>
            </div>
          </div>
        </div>
      </div>
      
      <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="feature-highlight">
          <div class="feature-icon">
            <i class="bi bi-plug"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-2">LMS Integration</h5>
            <p class="text-muted mb-0">Seamlessly integrate with major Learning Management Systems including Canvas, Blackboard, Moodle, and Google Classroom.</p>
            <div class="mt-2">
              <span class="badge bg-light text-dark me-2">Canvas</span>
              <span class="badge bg-light text-dark me-2">Blackboard</span>
              <span class="badge bg-light text-dark">Moodle</span>
            </div>
          </div>
        </div>
      </div>
      
      <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="feature-highlight">
          <div class="feature-icon">
            <i class="bi bi-bar-chart"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-2">Real-Time Dashboards</h5>
            <p class="text-muted mb-0">Interactive dashboards for administrators, teachers, and students with real-time data updates and customizable views.</p>
            <div class="mt-2">
              <span class="badge bg-light text-dark me-2">Admin View</span>
              <span class="badge bg-light text-dark me-2">Teacher Portal</span>
              <span class="badge bg-light text-dark">Student Access</span>
            </div>
          </div>
        </div>
      </div>
      
      <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
        <div class="feature-highlight">
          <div class="feature-icon">
            <i class="bi bi-bell"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-2">Automated Alerts</h5>
            <p class="text-muted mb-0">Intelligent alerts for at-risk students, attendance issues, and performance declines with suggested interventions.</p>
            <div class="mt-2">
              <span class="badge bg-light text-dark me-2">Early Warnings</span>
              <span class="badge bg-light text-dark me-2">Parent Notifications</span>
              <span class="badge bg-light text-dark">Teacher Alerts</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Data Integration -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold section-title">Education Data Integration</h2>
      <p class="text-muted">Connect with your existing educational systems</p>
    </div>

    <div class="row g-4">
      <div class="col-md-4" data-aos="zoom-in">
        <div class="text-center p-4">
          <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
            <i class="bi bi-laptop fs-1 text-primary"></i>
          </div>
          <h5>Learning Management Systems</h5>
          <p class="text-muted small">Canvas, Blackboard, Moodle, Google Classroom, Schoology</p>
        </div>
      </div>
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
        <div class="text-center p-4">
          <div class="bg-warning bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
            <i class="bi bi-database fs-1 text-warning"></i>
          </div>
          <h5>Student Information Systems</h5>
          <p class="text-muted small">PowerSchool, Infinite Campus, Skyward, Banner, PeopleSoft</p>
        </div>
      </div>
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
        <div class="text-center p-4">
          <div class="bg-success bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
            <i class="bi bi-clipboard-data fs-1 text-success"></i>
          </div>
          <h5>Assessment Platforms</h5>
          <p class="text-muted small">NWEA MAP, i-Ready, College Board, ACT, state testing systems</p>
        </div>
      </div>
    </div>

    <div class="text-center mt-5">
      <div class="alert alert-info d-inline-block">
        <i class="bi bi-mortarboard me-2"></i>
        <strong>Education-grade integration!</strong> We work with your IT and academic teams for seamless implementation
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="py-5" style="background: linear-gradient(135deg, #3f51b5 0%, #283593 100%);">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-8 text-white">
        <h2 class="fw-bold mb-3">Ready to Transform Education with Data?</h2>
        <p class="mb-4">Join 500+ educational institutions using Elldy to improve student outcomes and institutional effectiveness.</p>
        <div class="d-flex gap-3">
          <div class="text-center">
            <div class="display-6 fw-bold">25%</div>
            <div class="small">Improvement in Learning Outcomes</div>
          </div>
          <div class="text-center">
            <div class="display-6 fw-bold">30%</div>
            <div class="small">Reduction in Dropout Rates</div>
          </div>
          <div class="text-center">
            <div class="display-6 fw-bold">40%</div>
            <div class="small">Time Saved in Data Analysis</div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 text-center">
        <a href="signup.php" class="btn btn-light btn-lg px-5 py-3 fw-bold">
          <i class="bi bi-calendar-check me-2"></i> Schedule Demo
        </a>
        <p class="text-white-50 small mt-2">Free Trial for Schools • FERPA Compliant • Training Included</p>
      </div>
    </div>
  </div>
</section>

<!-- FAQ Section -->
<section class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold section-title">Education Analytics FAQs</h2>
    </div>

    <div class="row">
      <div class="col-lg-8 mx-auto">
        <div class="accordion" id="educationFAQ">
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                How does Elldy ensure FERPA compliance for student data?
              </button>
            </h2>
            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#educationFAQ">
              <div class="accordion-body">
                Elldy is fully FERPA compliant with end-to-end encryption, strict access controls, comprehensive audit logging, and data anonymization options. We sign Data Protection Agreements (DPAs) with educational institutions and undergo regular security audits to ensure ongoing compliance.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                Can Elldy integrate with our existing SIS and LMS systems?
              </button>
            </h2>
            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#educationFAQ">
              <div class="accordion-body">
                Yes! We have pre-built connectors for major Student Information Systems (PowerSchool, Infinite Campus, Skyward) and Learning Management Systems (Canvas, Blackboard, Moodle, Google Classroom). Our platform supports standard education data formats (OneRoster, IMS Global) and can work with your IT team for custom integrations.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                What training and support do you provide for educators?
              </button>
            </h2>
            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#educationFAQ">
              <div class="accordion-body">
                We provide comprehensive training for administrators, teachers, and staff including onboarding sessions, video tutorials, user guides, and ongoing support. We also offer professional development workshops on data literacy and using analytics to inform instructional practices. Our education specialists are available to support your implementation.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Include Footer -->
<?php include 'footer.php'; ?>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  // Initialize AOS
  AOS.init({
    duration: 1000,
    once: true
  });
  
  // Tab activation
  document.addEventListener('DOMContentLoaded', function() {
    const educationTab = document.getElementById('educationTab');
    if(educationTab) {
      educationTab.addEventListener('click', function(e) {
        if(e.target.classList.contains('nav-link')) {
          // Remove active class from all tabs
          document.querySelectorAll('.nav-link').forEach(link => {
            link.classList.remove('active');
          });
          // Add active class to clicked tab
          e.target.classList.add('active');
        }
      });
    }
  });
</script>

</body>
</html>
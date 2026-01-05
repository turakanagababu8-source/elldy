<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Elldy - Healthcare Analytics & Patient Intelligence Platform</title>
  <meta name="description" content="Transform healthcare delivery with AI-powered analytics. Improve patient outcomes, optimize operations, and enhance clinical decision-making.">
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
      --primary-teal: #009688;
      --secondary-teal: #4DB6AC;
      --health-blue: #1976D2;
      --patient-green: #43A047;
      --research-purple: #7B1FA2;
    }

    .healthcare-hero {
      background: linear-gradient(135deg, #f0f9ff 0%, #e0f2f1 100%);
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
      background: linear-gradient(to right, var(--primary-teal), var(--health-blue));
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
      box-shadow: 0 15px 30px rgba(0, 150, 136, 0.15);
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

    .insight-1 { background: rgba(0, 150, 136, 0.1); color: var(--primary-teal); }
    .insight-2 { background: rgba(25, 118, 210, 0.1); color: var(--health-blue); }
    .insight-3 { background: rgba(67, 160, 71, 0.1); color: var(--patient-green); }
    .insight-4 { background: rgba(123, 31, 162, 0.1); color: var(--research-purple); }

    .metric-badge {
      background: linear-gradient(45deg, var(--primary-teal), var(--secondary-teal));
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
      border-left: 5px solid var(--primary-teal);
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .kpi-display {
      background: linear-gradient(135deg, var(--primary-teal), var(--secondary-teal));
      color: white;
      border-radius: 15px;
      padding: 30px;
      margin: 20px 0;
    }

    .nav-pills-healthcare .nav-link {
      border-radius: 30px;
      padding: 10px 25px;
      margin: 0 5px;
      font-weight: 600;
    }

    .nav-pills-healthcare .nav-link.active {
      background: linear-gradient(45deg, var(--primary-teal), var(--health-blue));
      color: white !important;
    }

    .health-gradient-text {
      background: linear-gradient(45deg, var(--primary-teal), var(--health-blue));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    /* Dashboard Visual Styles */
    .dashboard-visual {
      background: linear-gradient(145deg, #ffffff, #f0f9f8);
      border-radius: 12px;
      padding: 2.5rem;
      height: 100%;
      border: 1px solid rgba(0, 150, 136, 0.1);
      box-shadow: 0 10px 40px rgba(0, 150, 136, 0.08);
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
      background: linear-gradient(90deg, var(--primary-teal), var(--health-blue));
    }
    
    .chart-placeholder {
      height: 200px;
      background: linear-gradient(135deg, rgba(0, 150, 136, 0.05) 0%, rgba(25, 118, 210, 0.05) 100%);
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
      background: rgba(0, 150, 136, 0.1);
      transform: translateY(-50%);
    }
    
    .chart-placeholder::after {
      content: '📈 Patient Analytics Dashboard';
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      color: var(--primary-teal);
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
      background: linear-gradient(45deg, var(--primary-teal), var(--health-blue));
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
      border-left: 4px solid var(--primary-teal);
    }
    
    .feature-icon {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      background: rgba(0, 150, 136, 0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 1.25rem;
      color: var(--primary-teal);
      font-size: 1.5rem;
      flex-shrink: 0;
    }
    
    .compliance-badge {
      display: inline-flex;
      align-items: center;
      background: rgba(67, 160, 71, 0.1);
      color: var(--patient-green);
      padding: 8px 16px;
      border-radius: 20px;
      font-size: 0.85rem;
      font-weight: 600;
      margin: 0 5px 5px 0;
    }
    
    .patient-flow {
      background: linear-gradient(135deg, #e3f2fd 0%, #f1f8e9 100%);
      border-radius: 10px;
      padding: 1.5rem;
      margin: 1rem 0;
    }
    
    .flow-step {
      display: flex;
      align-items: center;
      margin-bottom: 1rem;
      padding: 0.75rem;
      background: white;
      border-radius: 8px;
      position: relative;
    }
    
    .flow-step::after {
      content: '→';
      position: absolute;
      right: -15px;
      color: var(--primary-teal);
      font-weight: bold;
    }
    
    .flow-step:last-child::after {
      display: none;
    }
  </style>
</head>

<body>

<!-- Include Header -->
<?php include 'header.php'; ?>

<!-- Hero Section -->
<section class="healthcare-hero">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6" data-aos="fade-right">
        <h1 class="fw-bold mb-4 display-5">
          <span class="health-gradient-text">Healthcare Analytics</span>
          <br>Transforming Patient Care with Data
        </h1>
        <p class="lead mb-4 text-muted">
          Drive better patient outcomes, optimize clinical operations, and improve healthcare delivery 
          with Elldy's AI-powered healthcare analytics platform.
        </p>
        <div class="d-flex gap-3 mb-4">
          <div class="metric-badge">30% Reduction in Readmissions</div>
          <div class="metric-badge" style="background: linear-gradient(45deg, #1976D2, #42A5F5);">25% Faster Diagnosis</div>
        </div>
        <a href="signup.php" class="btn btn-lg btn-primary px-5 py-3 fw-bold" style="background: var(--primary-teal); border-color: var(--primary-teal);">
          <i class="bi bi-heart-pulse-fill me-2"></i> Schedule Healthcare Demo
        </a>
        <p class="mt-3 small text-muted">HIPAA Compliant • Enterprise Security • Custom Implementation</p>
      </div>
      <div class="col-lg-6" data-aos="fade-left">
        <div class="dashboard-visual">
          <h5 class="fw-bold mb-4 health-gradient-text">Clinical Analytics Dashboard</h5>
          
          <div class="d-flex justify-content-between mb-4">
            <div class="text-center">
              <div class="metric-value">96.4%</div>
              <div class="small text-muted">Patient Satisfaction</div>
            </div>
            <div class="text-center">
              <div class="metric-value">18min</div>
              <div class="small text-muted">Avg. Wait Time</div>
            </div>
            <div class="text-center">
              <div class="metric-value">8.2%</div>
              <div class="small text-muted">Readmission Rate</div>
            </div>
          </div>
          
          <div class="chart-placeholder"></div>
          
          <div class="patient-flow">
            <h6 class="fw-bold mb-3">Patient Journey Analytics</h6>
            <div class="flow-step">
              <i class="bi bi-calendar-check text-primary me-3"></i>
              <div>
                <div class="fw-bold">Appointment Scheduling</div>
                <div class="small text-muted">94% within 48 hours</div>
              </div>
            </div>
            <div class="flow-step">
              <i class="bi bi-clipboard-pulse text-primary me-3"></i>
              <div>
                <div class="fw-bold">Clinical Assessment</div>
                <div class="small text-muted">Avg. duration: 22 min</div>
              </div>
            </div>
            <div class="flow-step">
              <i class="bi bi-prescription2 text-primary me-3"></i>
              <div>
                <div class="fw-bold">Treatment & Follow-up</div>
                <div class="small text-muted">95% adherence rate</div>
              </div>
            </div>
          </div>
          
          <p class="mt-3 small text-muted">
            <i class="bi bi-shield-check text-success me-1"></i>
            HIPAA compliant real-time data processing
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Key Healthcare Insights -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold section-title">Healthcare Intelligence Solutions</h2>
      <p class="text-muted">Comprehensive analytics for modern healthcare delivery</p>
    </div>

    <div class="row g-4">
      <!-- Insight 1 -->
      <div class="col-md-6 col-lg-3" data-aos="zoom-in">
        <div class="insight-card text-center p-4 h-100">
          <div class="insight-icon insight-1">
            <i class="bi bi-clipboard2-pulse-fill"></i>
          </div>
          <h5 class="fw-bold">Clinical Analytics</h5>
          <p class="text-muted small">Monitor patient outcomes, track treatment effectiveness, and identify best practices across care pathways.</p>
          <ul class="list-unstyled text-start mt-3">
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Readmission Prediction</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Treatment Efficacy</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Clinical Pathway Analysis</li>
          </ul>
        </div>
      </div>

      <!-- Insight 2 -->
      <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="100">
        <div class="insight-card text-center p-4 h-100">
          <div class="insight-icon insight-2">
            <i class="bi bi-hospital-fill"></i>
          </div>
          <h5 class="fw-bold">Operational Excellence</h5>
          <p class="text-muted small">Optimize resource allocation, reduce wait times, and improve facility utilization across departments.</p>
          <ul class="list-unstyled text-start mt-3">
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Bed Occupancy Rates</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Staff Optimization</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Equipment Utilization</li>
          </ul>
        </div>
      </div>

      <!-- Insight 3 -->
      <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="200">
        <div class="insight-card text-center p-4 h-100">
          <div class="insight-icon insight-3">
            <i class="bi bi-graph-up-arrow"></i>
          </div>
          <h5 class="fw-bold">Financial Performance</h5>
          <p class="text-muted small">Track revenue cycles, analyze cost structures, and optimize reimbursement rates with predictive modeling.</p>
          <ul class="list-unstyled text-start mt-3">
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Revenue Cycle Analytics</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Cost per Case Analysis</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Reimbursement Optimization</li>
          </ul>
        </div>
      </div>

      <!-- Insight 4 -->
      <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="300">
        <div class="insight-card text-center p-4 h-100">
          <div class="insight-icon insight-4">
            <i class="bi bi-people-fill"></i>
          </div>
          <h5 class="fw-bold">Population Health</h5>
          <p class="text-muted small">Identify at-risk populations, track disease prevalence, and implement preventive care strategies.</p>
          <ul class="list-unstyled text-start mt-3">
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Risk Stratification</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Preventive Care Metrics</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Chronic Disease Management</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Healthcare Use Cases -->
<section class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold section-title">Healthcare Analytics Applications</h2>
    </div>

    <ul class="nav nav-pills justify-content-center nav-pills-healthcare mb-5" id="healthcareTab" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="hospitals-tab" data-bs-toggle="tab" data-bs-target="#hospitals" type="button">
          <i class="bi bi-hospital me-2"></i>Hospitals
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="clinics-tab" data-bs-toggle="tab" data-bs-target="#clinics" type="button">
          <i class="bi bi-clipboard-pulse me-2"></i>Clinics
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="research-tab" data-bs-toggle="tab" data-bs-target="#research" type="button">
          <i class="bi bi-flask me-2"></i>Research
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="insurance-tab" data-bs-toggle="tab" data-bs-target="#insurance" type="button">
          <i class="bi bi-shield-check me-2"></i>Insurance
        </button>
      </li>
    </ul>

    <div class="tab-content" id="healthcareTabContent">
      <!-- Hospitals Tab -->
      <div class="tab-pane fade show active" id="hospitals" role="tabpanel">
        <div class="row g-4">
          <div class="col-md-6" data-aos="fade-right">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-bed text-primary me-2"></i>Bed Management Optimization</h5>
              <p>Predict patient discharge times and optimize bed allocation to reduce wait times and improve patient flow.</p>
              <div class="mt-3">
                <span class="badge bg-light text-dark me-2">Predictive Discharge</span>
                <span class="badge bg-light text-dark me-2">Capacity Planning</span>
                <span class="badge bg-light text-dark">Turnaround Time</span>
              </div>
              <div class="mt-3">
                <span class="compliance-badge"><i class="bi bi-check-circle me-2"></i>HIPAA Compliant</span>
              </div>
            </div>
          </div>
          <div class="col-md-6" data-aos="fade-left">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-activity text-primary me-2"></i>Readmission Risk Prediction</h5>
              <p>Identify high-risk patients using AI models to implement preventive measures and reduce 30-day readmissions.</p>
              <div class="mt-3">
                <span class="badge bg-light text-dark me-2">Risk Scoring</span>
                <span class="badge bg-light text-dark me-2">Early Intervention</span>
                <span class="badge bg-light text-dark">Outcome Tracking</span>
              </div>
            </div>
          </div>
          <div class="col-md-6" data-aos="fade-right">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-prescription2 text-primary me-2"></i>Medication Adherence Monitoring</h5>
              <p>Track prescription patterns and identify patients at risk of non-adherence for targeted interventions.</p>
              <div class="mt-3">
                <span class="badge bg-light text-dark me-2">Adherence Rates</span>
                <span class="badge bg-light text-dark me-2">Refill Patterns</span>
                <span class="badge bg-light text-dark">Side Effect Tracking</span>
              </div>
            </div>
          </div>
          <div class="col-md-6" data-aos="fade-left">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-people text-primary me-2"></i>Staff Optimization & Scheduling</h5>
              <p>Analyze patient volumes and acuity levels to optimize staff allocation and reduce burnout.</p>
              <div class="mt-3">
                <span class="badge bg-light text-dark me-2">Workload Balance</span>
                <span class="badge bg-light text-dark me-2">Skill Matching</span>
                <span class="badge bg-light text-dark">Shift Planning</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Clinics Tab -->
      <div class="tab-pane fade" id="clinics" role="tabpanel">
        <div class="row g-4">
          <div class="col-md-6">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-clock text-primary me-2"></i>Appointment Optimization</h5>
              <p>Reduce patient wait times and improve clinic efficiency through intelligent scheduling algorithms.</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-calendar-check text-primary me-2"></i>Patient No-Show Prediction</h5>
              <p>Identify patients likely to miss appointments and implement reminder strategies to reduce no-show rates.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Research Tab -->
      <div class="tab-pane fade" id="research" role="tabpanel">
        <div class="row g-4">
          <div class="col-md-6">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-bar-chart text-primary me-2"></i>Clinical Trial Analytics</h5>
              <p>Monitor trial progress, patient recruitment, and treatment outcomes in real-time.</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-dna text-primary me-2"></i>Research Data Integration</h5>
              <p>Combine clinical, genomic, and imaging data for comprehensive research analysis.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Insurance Tab -->
      <div class="tab-pane fade" id="insurance" role="tabpanel">
        <div class="row g-4">
          <div class="col-md-6">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-cash-stack text-primary me-2"></i>Claims Analytics</h5>
              <p>Detect fraud, optimize claims processing, and identify cost-saving opportunities.</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-shield-plus text-primary me-2"></i>Risk Assessment Models</h5>
              <p>Develop accurate risk profiles for underwriting and premium calculation.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Healthcare KPIs -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold section-title">Critical Healthcare Metrics</h2>
      <p class="text-muted">Monitor performance with real-time healthcare KPIs</p>
    </div>

    <div class="row g-4">
      <div class="col-md-6 col-lg-3" data-aos="fade-up">
        <div class="kpi-display text-center">
          <div class="display-3 fw-bold">LOS</div>
          <h5>Length of Stay</h5>
          <p class="small">Average inpatient hospitalization duration</p>
          <div class="mt-3">
            <span class="badge bg-light text-dark">Department Analysis</span>
            <span class="badge bg-light text-dark">DRG Comparison</span>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
        <div class="kpi-display text-center" style="background: linear-gradient(135deg, #1976D2 0%, #42A5F5 100%);">
          <div class="display-3 fw-bold">EDWT</div>
          <h5>Emergency Dept Wait Time</h5>
          <p class="small">Time from arrival to physician assessment</p>
          <div class="mt-3">
            <span class="badge bg-light text-dark">Triage Efficiency</span>
            <span class="badge bg-light text-dark">Peak Hours</span>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
        <div class="kpi-display text-center" style="background: linear-gradient(135deg, #43A047 0%, #81C784 100%);">
          <div class="display-3 fw-bold">HCAHPS</div>
          <h5>Patient Satisfaction</h5>
          <p class="small">Hospital Consumer Assessment scores</p>
          <div class="mt-3">
            <span class="badge bg-light text-dark">Communication</span>
            <span class="badge bg-light text-dark">Cleanliness</span>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
        <div class="kpi-display text-center" style="background: linear-gradient(135deg, #7B1FA2 0%, #BA68C8 100%);">
          <div class="display-3 fw-bold">CMI</div>
          <h5>Case Mix Index</h5>
          <p class="small">Average diagnosis-related group weight</p>
          <div class="mt-3">
            <span class="badge bg-light text-dark">Complexity Score</span>
            <span class="badge bg-light text-dark">Resource Use</span>
          </div>
        </div>
      </div>
    </div>

    <div class="row mt-5">
      <div class="col-md-8 mx-auto">
        <div class="card border-0 shadow-sm">
          <div class="card-body p-4">
            <h5 class="card-title fw-bold"><i class="bi bi-cpu-fill text-warning me-2"></i>AI-Powered Clinical Predictions</h5>
            <p class="card-text">Elldy's healthcare AI can predict:</p>
            <div class="row">
              <div class="col-md-6">
                <ul class="list-unstyled">
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Patient deterioration risk</li>
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Readmission probability</li>
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Optimal treatment pathways</li>
                </ul>
              </div>
              <div class="col-md-6">
                <ul class="list-unstyled">
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Disease progression</li>
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Resource requirements</li>
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Outbreak patterns</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Compliance & Security -->
<section class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold section-title">Healthcare Compliance & Security</h2>
      <p class="text-muted">Built for the unique requirements of healthcare data</p>
    </div>
    
    <div class="row g-4">
      <div class="col-md-6" data-aos="fade-up">
        <div class="feature-highlight">
          <div class="feature-icon">
            <i class="bi bi-shield-lock"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-2">HIPAA Compliance</h5>
            <p class="text-muted mb-0">Fully compliant with HIPAA regulations including data encryption, access controls, audit logging, and business associate agreements.</p>
            <div class="mt-2">
              <span class="compliance-badge"><i class="bi bi-check-circle me-1"></i>Data Encryption</span>
              <span class="compliance-badge"><i class="bi bi-check-circle me-1"></i>Access Logging</span>
              <span class="compliance-badge"><i class="bi bi-check-circle me-1"></i>BA Agreements</span>
            </div>
          </div>
        </div>
      </div>
      
      <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="feature-highlight">
          <div class="feature-icon">
            <i class="bi bi-database-check"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-2">Data Interoperability</h5>
            <p class="text-muted mb-0">Seamlessly integrate with major EHR systems (Epic, Cerner, Allscripts) and support HL7, FHIR, and other healthcare data standards.</p>
            <div class="mt-2">
              <span class="badge bg-light text-dark me-2">HL7</span>
              <span class="badge bg-light text-dark me-2">FHIR</span>
              <span class="badge bg-light text-dark">DICOM</span>
            </div>
          </div>
        </div>
      </div>
      
      <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="feature-highlight">
          <div class="feature-icon">
            <i class="bi bi-person-check"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-2">Role-Based Access Control</h5>
            <p class="text-muted mb-0">Granular permission system ensuring clinicians, administrators, and researchers access only appropriate data based on their roles.</p>
            <div class="mt-2">
              <span class="badge bg-light text-dark me-2">Clinician Access</span>
              <span class="badge bg-light text-dark me-2">Admin Controls</span>
              <span class="badge bg-light text-dark">Audit Trails</span>
            </div>
          </div>
        </div>
      </div>
      
      <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
        <div class="feature-highlight">
          <div class="feature-icon">
            <i class="bi bi-cloud-check"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-2">Cloud & On-Premise Deployment</h5>
            <p class="text-muted mb-0">Flexible deployment options including secure cloud hosting or on-premise installation to meet your organization's specific requirements.</p>
            <div class="mt-2">
              <span class="badge bg-light text-dark me-2">AWS Cloud</span>
              <span class="badge bg-light text-dark me-2">Azure</span>
              <span class="badge bg-light text-dark">On-Premise</span>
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
      <h2 class="fw-bold section-title">Healthcare Data Integration</h2>
      <p class="text-muted">Connect with your existing healthcare systems</p>
    </div>

    <div class="row g-4">
      <div class="col-md-4" data-aos="zoom-in">
        <div class="text-center p-4">
          <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
            <i class="bi bi-clipboard2-data fs-1 text-primary"></i>
          </div>
          <h5>EHR Systems</h5>
          <p class="text-muted small">Epic, Cerner, Allscripts, Meditech, NextGen</p>
        </div>
      </div>
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
        <div class="text-center p-4">
          <div class="bg-warning bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
            <i class="bi bi-cash-coin fs-1 text-warning"></i>
          </div>
          <h5>Revenue Cycle</h5>
          <p class="text-muted small">Billing systems, Claims processors, Payer data</p>
        </div>
      </div>
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
        <div class="text-center p-4">
          <div class="bg-success bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
            <i class="bi bi-activity fs-1 text-success"></i>
          </div>
          <h5>Medical Devices</h5>
          <p class="text-muted small">Vitals monitors, Imaging systems, Lab equipment</p>
        </div>
      </div>
    </div>

    <div class="text-center mt-5">
      <div class="alert alert-success d-inline-block">
        <i class="bi bi-heart-pulse me-2"></i>
        <strong>Healthcare-grade integration!</strong> We work with your IT team to ensure seamless, secure data integration
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="py-5" style="background: linear-gradient(135deg, #009688 0%, #00695C 100%);">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-8 text-white">
        <h2 class="fw-bold mb-3">Ready to Transform Healthcare Delivery with Data?</h2>
        <p class="mb-4">Join 300+ healthcare organizations using Elldy to improve patient outcomes and operational efficiency.</p>
        <div class="d-flex gap-3">
          <div class="text-center">
            <div class="display-6 fw-bold">30%</div>
            <div class="small">Reduction in Readmissions</div>
          </div>
          <div class="text-center">
            <div class="display-6 fw-bold">25%</div>
            <div class="small">Faster Diagnosis Times</div>
          </div>
          <div class="text-center">
            <div class="display-6 fw-bold">40%</div>
            <div class="small">Cost Savings in Operations</div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 text-center">
        <a href="signup.php" class="btn btn-light btn-lg px-5 py-3 fw-bold">
          <i class="bi bi-calendar-check me-2"></i> Schedule Demo
        </a>
        <p class="text-white-50 small mt-2">HIPAA Compliant • Custom Implementation • Training Included</p>
      </div>
    </div>
  </div>
</section>

<!-- FAQ Section -->
<section class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold section-title">Healthcare Analytics FAQs</h2>
    </div>

    <div class="row">
      <div class="col-lg-8 mx-auto">
        <div class="accordion" id="healthcareFAQ">
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                How does Elldy ensure HIPAA compliance?
              </button>
            </h2>
            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#healthcareFAQ">
              <div class="accordion-body">
                Elldy is fully HIPAA compliant with end-to-end encryption, secure data transmission, comprehensive audit logging, role-based access controls, and signed Business Associate Agreements (BAAs). We undergo regular security audits and maintain SOC 2 Type II certification.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                Can Elldy integrate with our existing EHR system?
              </button>
            </h2>
            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#healthcareFAQ">
              <div class="accordion-body">
                Yes! We have pre-built connectors for major EHR systems including Epic, Cerner, Allscripts, Meditech, and more. We support standard healthcare data formats (HL7, FHIR) and can work with your IT team for custom integrations.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                What types of healthcare organizations use Elldy?
              </button>
            </h2>
            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#healthcareFAQ">
              <div class="accordion-body">
                Our platform serves hospitals, health systems, clinics, research institutions, insurance companies, and public health organizations. Solutions are customized for each organization's specific needs and regulatory requirements.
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
    const healthcareTab = document.getElementById('healthcareTab');
    if(healthcareTab) {
      healthcareTab.addEventListener('click', function(e) {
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
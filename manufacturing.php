<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Elldy - Manufacturing Analytics & Industry 4.0 Solution</title>
  <meta name="description" content="Optimize manufacturing operations with Elldy's AI-powered analytics. Get insights on production efficiency, quality control, supply chain, and predictive maintenance.">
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
      --manufacturing-blue: #1e88e5;
      --production-green: #4caf50;
      --quality-orange: #ff9800;
      --maintenance-red: #f44336;
      --efficiency-purple: #9c27b0;
    }

    .manufacturing-hero {
      background: linear-gradient(135deg, #f8f9ff 0%, #e8f4fd 100%);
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
      background: linear-gradient(to right, var(--production-green), var(--manufacturing-blue));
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
      box-shadow: 0 15px 30px rgba(30, 136, 229, 0.15);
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

    .insight-1 { background: rgba(30, 136, 229, 0.1); color: var(--manufacturing-blue); }
    .insight-2 { background: rgba(76, 175, 80, 0.1); color: var(--production-green); }
    .insight-3 { background: rgba(255, 152, 0, 0.1); color: var(--quality-orange); }
    .insight-4 { background: rgba(244, 67, 54, 0.1); color: var(--maintenance-red); }

    .metric-badge {
      background: linear-gradient(45deg, var(--manufacturing-blue), #42a5f5);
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
      border-left: 5px solid var(--manufacturing-blue);
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .kpi-display {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border-radius: 15px;
      padding: 30px;
      margin: 20px 0;
    }

    .nav-pills-manufacturing .nav-link {
      border-radius: 30px;
      padding: 10px 25px;
      margin: 0 5px;
      font-weight: 600;
    }

    .nav-pills-manufacturing .nav-link.active {
      background: linear-gradient(45deg, var(--production-green), var(--manufacturing-blue));
      color: white !important;
    }

    .manufacturing-gradient-text {
      background: linear-gradient(45deg, var(--production-green), var(--manufacturing-blue));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .dashboard-preview {
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0,0,0,0.15);
      transition: transform 0.3s ease;
    }

    .dashboard-preview:hover {
      transform: scale(1.02);
    }
    
    /* Footer links styling */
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
    
    /* New styles for visual content */
    .dashboard-visual {
      background: linear-gradient(145deg, #ffffff, #f0f4f8);
      border-radius: 12px;
      padding: 2.5rem;
      height: 100%;
      border: 1px solid rgba(30, 136, 229, 0.1);
      box-shadow: 0 10px 40px rgba(30, 136, 229, 0.08);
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
      background: linear-gradient(90deg, var(--production-green), var(--manufacturing-blue));
    }
    
    .chart-placeholder {
      height: 200px;
      background: linear-gradient(135deg, rgba(76, 175, 80, 0.05) 0%, rgba(30, 136, 229, 0.05) 100%);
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
      background: rgba(30, 136, 229, 0.1);
      transform: translateY(-50%);
    }
    
    .chart-placeholder::after {
      content: '🏭 Production Dashboard Preview';
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      color: var(--manufacturing-blue);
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
      background: linear-gradient(45deg, var(--production-green), var(--manufacturing-blue));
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
      border-left: 4px solid var(--manufacturing-blue);
    }
    
    .feature-icon {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      background: rgba(30, 136, 229, 0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 1.25rem;
      color: var(--manufacturing-blue);
      font-size: 1.5rem;
      flex-shrink: 0;
    }

    .gauge-container {
      height: 10px;
      background: #e0e0e0;
      border-radius: 5px;
      margin: 10px 0;
      overflow: hidden;
    }

    .gauge-fill {
      height: 100%;
      border-radius: 5px;
      transition: width 0.5s ease;
    }

    .performance-badge {
      font-size: 0.8rem;
      padding: 3px 10px;
      border-radius: 12px;
    }

    .performance-good {
      background-color: rgba(76, 175, 80, 0.1);
      color: #2e7d32;
    }

    .performance-warning {
      background-color: rgba(255, 152, 0, 0.1);
      color: #ef6c00;
    }

    .performance-critical {
      background-color: rgba(244, 67, 54, 0.1);
      color: #c62828;
    }

    .iot-badge {
      background: linear-gradient(45deg, #2196f3, #21cbf3);
      color: white;
      padding: 3px 10px;
      border-radius: 12px;
      font-size: 0.7rem;
      font-weight: 600;
    }
  </style>
</head>

<body>

<!-- Include Header -->
<?php include 'header.php'; ?>

<!-- Hero Section -->
<section class="manufacturing-hero">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6" data-aos="fade-right">
        <h1 class="fw-bold mb-4 display-5">
          <span class="manufacturing-gradient-text">Manufacturing Analytics & Industry 4.0</span>
          <br>Powered by AI
        </h1>
        <p class="lead mb-4 text-muted">
          Transform factory data into operational excellence. Optimize production lines, improve quality control, 
          reduce downtime, and maximize efficiency with Elldy's intelligent manufacturing analytics platform.
        </p>
        <div class="d-flex gap-3 mb-4">
          <div class="metric-badge">+28% Overall Equipment Effectiveness</div>
          <div class="metric-badge" style="background: linear-gradient(45deg, #4caf50, #66bb6a);">-40% Unplanned Downtime</div>
        </div>
        <a href="signup.php" class="btn btn-lg btn-primary px-5 py-3 fw-bold">
          <i class="bi bi-gear-fill me-2"></i> Start Free Manufacturing Trial
        </a>
        <p class="mt-3 small text-muted">No credit card required • 21-day full access</p>
      </div>
      <div class="col-lg-6" data-aos="fade-left">
        <div class="dashboard-visual">
          <h5 class="fw-bold mb-4 manufacturing-gradient-text">Production Floor Dashboard</h5>
          
          <div class="d-flex justify-content-between mb-4">
            <div class="text-center">
              <div class="metric-value">94.2%</div>
              <div class="small text-muted">OEE Score</div>
            </div>
            <div class="text-center">
              <div class="metric-value">98.7%</div>
              <div class="small text-muted">Quality Yield</div>
            </div>
            <div class="text-center">
              <div class="metric-value">2.1%</div>
              <div class="small text-muted">Scrap Rate</div>
            </div>
          </div>
          
          <div class="chart-placeholder"></div>
          
          <div class="row mt-4">
            <div class="col-6">
              <div class="data-point">
                <div class="data-point-icon insight-1">
                  <i class="bi bi-speedometer2"></i>
                </div>
                <div>
                  <div class="fw-bold">825</div>
                  <div class="small text-muted">Units/Hour</div>
                </div>
              </div>
            </div>
            <div class="col-6">
              <div class="data-point">
                <div class="data-point-icon insight-2">
                  <i class="bi bi-clock-history"></i>
                </div>
                <div>
                  <div class="fw-bold">47 min</div>
                  <div class="small text-muted">Avg. Cycle Time</div>
                </div>
              </div>
            </div>
          </div>
          
          <div class="gauge-container mt-3">
            <div class="gauge-fill" style="width: 94.2%; background: linear-gradient(90deg, #4caf50, #8bc34a);"></div>
          </div>
          <div class="d-flex justify-content-between small text-muted">
            <span>Target: 85%</span>
            <span>Current: 94.2%</span>
          </div>
          
          <p class="mt-3 small text-muted">
            <i class="bi bi-cpu-fill text-info me-1"></i>
            IoT sensor data updating every 30 seconds
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Key Manufacturing Insights -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold section-title">Key Manufacturing Insights</h2>
      <p class="text-muted">Drive operational excellence with data-driven decisions</p>
    </div>

    <div class="row g-4">
      <!-- Insight 1 -->
      <div class="col-md-6 col-lg-3" data-aos="zoom-in">
        <div class="insight-card text-center p-4 h-100">
          <div class="insight-icon insight-1">
            <i class="bi bi-speedometer2"></i>
          </div>
          <h5 class="fw-bold">Production Efficiency</h5>
          <p class="text-muted small">Monitor OEE, throughput, cycle times, and identify bottlenecks in real-time across all production lines.</p>
          <ul class="list-unstyled text-start mt-3">
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Overall Equipment Effectiveness</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Production Rate Tracking</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Bottleneck Analysis</li>
          </ul>
        </div>
      </div>

      <!-- Insight 2 -->
      <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="100">
        <div class="insight-card text-center p-4 h-100">
          <div class="insight-icon insight-2">
            <i class="bi bi-clipboard-check"></i>
          </div>
          <h5 class="fw-bold">Quality Control</h5>
          <p class="text-muted small">Track defect rates, analyze root causes, and implement preventive quality measures.</p>
          <ul class="list-unstyled text-start mt-3">
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> First Pass Yield</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Defect Analysis</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Statistical Process Control</li>
          </ul>
        </div>
      </div>

      <!-- Insight 3 -->
      <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="200">
        <div class="insight-card text-center p-4 h-100">
          <div class="insight-icon insight-3">
            <i class="bi bi-tools"></i>
          </div>
          <h5 class="fw-bold">Predictive Maintenance</h5>
          <p class="text-muted small">Predict equipment failures before they happen and optimize maintenance schedules.</p>
          <ul class="list-unstyled text-start mt-3">
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Machine Health Monitoring</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Failure Prediction</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Maintenance Scheduling</li>
          </ul>
        </div>
      </div>

      <!-- Insight 4 -->
      <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="300">
        <div class="insight-card text-center p-4 h-100">
          <div class="insight-icon insight-4">
            <i class="bi bi-box-seam"></i>
          </div>
          <h5 class="fw-bold">Supply Chain Optimization</h5>
          <p class="text-muted small">Manage inventory levels, track supplier performance, and optimize logistics.</p>
          <ul class="list-unstyled text-start mt-3">
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Inventory Turnover</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Supplier Performance</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Logistics Tracking</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- How Analytics Helps Manufacturing -->
<section class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold section-title">How Data Analytics Transforms Manufacturing Operations</h2>
    </div>

    <ul class="nav nav-pills justify-content-center nav-pills-manufacturing mb-5" id="manufacturingTab" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="production-tab" data-bs-toggle="tab" data-bs-target="#production" type="button">
          <i class="bi bi-gear-fill me-2"></i>Production Optimization
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="quality-tab" data-bs-toggle="tab" data-bs-target="#quality" type="button">
          <i class="bi bi-clipboard-check me-2"></i>Quality Management
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="maintenance-tab" data-bs-toggle="tab" data-bs-target="#maintenance" type="button">
          <i class="bi bi-tools me-2"></i>Predictive Maintenance
        </button>
      </li>
    </ul>

    <div class="tab-content" id="manufacturingTabContent">
      <!-- Production Optimization Tab -->
      <div class="tab-pane fade show active" id="production" role="tabpanel">
        <div class="row g-4">
          <div class="col-md-6" data-aos="fade-right">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-speedometer text-primary me-2"></i>OEE Monitoring & Improvement</h5>
              <p>Track Overall Equipment Effectiveness across availability, performance, and quality metrics to identify improvement opportunities.</p>
              <div class="mt-3">
                <span class="badge bg-light text-dark me-2">Availability</span>
                <span class="badge bg-light text-dark me-2">Performance</span>
                <span class="badge bg-light text-dark">Quality</span>
                <span class="iot-badge">IoT Connected</span>
              </div>
            </div>
          </div>
          <div class="col-md-6" data-aos="fade-left">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-funnel text-primary me-2"></i>Bottleneck Analysis</h5>
              <p>Identify and analyze production bottlenecks using real-time machine data and throughput analytics.</p>
              <div class="mt-3">
                <span class="badge bg-light text-dark me-2">Cycle Time Analysis</span>
                <span class="badge bg-light text-dark me-2">Work-in-Progress</span>
                <span class="badge bg-light text-dark">Line Balancing</span>
                <span class="iot-badge">Real-time Data</span>
              </div>
            </div>
          </div>
          <div class="col-md-6" data-aos="fade-right">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-clock-history text-primary me-2"></i>Cycle Time Optimization</h5>
              <p>Analyze and optimize production cycle times to increase throughput without compromising quality.</p>
              <div class="mt-3">
                <span class="badge bg-light text-dark me-2">Setup Time</span>
                <span class="badge bg-light text-dark me-2">Processing Time</span>
                <span class="badge bg-light text-dark">Wait Time</span>
              </div>
            </div>
          </div>
          <div class="col-md-6" data-aos="fade-left">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-lightning-charge text-primary me-2"></i>Energy Consumption Analytics</h5>
              <p>Monitor and optimize energy usage across production equipment to reduce costs and carbon footprint.</p>
              <div class="mt-3">
                <span class="badge bg-light text-dark me-2">Peak Demand</span>
                <span class="badge bg-light text-dark me-2">Energy per Unit</span>
                <span class="badge bg-light text-dark">Cost Analysis</span>
                <span class="iot-badge">Smart Meters</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Quality Management Tab -->
      <div class="tab-pane fade" id="quality" role="tabpanel">
        <div class="row g-4">
          <div class="col-md-6">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-clipboard-data text-primary me-2"></i>SPC - Statistical Process Control</h5>
              <p>Implement control charts and statistical methods to monitor process stability and capability.</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-search text-primary me-2"></i>Root Cause Analysis</h5>
              <p>Use data analytics to identify root causes of quality issues and implement corrective actions.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Predictive Maintenance Tab -->
      <div class="tab-pane fade" id="maintenance" role="tabpanel">
        <div class="row g-4">
          <div class="col-md-6">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-activity text-primary me-2"></i>Machine Health Monitoring</h5>
              <p>Track vibration, temperature, and other sensor data to predict equipment failures before they occur.</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-calendar-check text-primary me-2"></i>Maintenance Scheduling</h5>
              <p>Optimize maintenance schedules based on actual equipment usage and condition rather than fixed intervals.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Key Manufacturing Metrics -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold section-title">Essential Manufacturing KPIs You Can Track</h2>
      <p class="text-muted">Monitor these critical metrics with real-time dashboards</p>
    </div>

    <div class="row g-4">
      <div class="col-md-6 col-lg-3" data-aos="fade-up">
        <div class="kpi-display text-center">
          <div class="display-3 fw-bold">OEE</div>
          <h5>Overall Equipment Effectiveness</h5>
          <p class="small">Combined measure of availability, performance, and quality</p>
          <div class="mt-3">
            <span class="badge bg-light text-dark">Availability</span>
            <span class="badge bg-light text-dark">Performance</span>
            <span class="badge bg-light text-dark">Quality</span>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
        <div class="kpi-display text-center" style="background: linear-gradient(135deg, #4caf50 0%, #66bb6a 100%);">
          <div class="display-3 fw-bold">FPY</div>
          <h5>First Pass Yield</h5>
          <p class="small">Percentage of products meeting quality standards without rework</p>
          <div class="mt-3">
            <span class="badge bg-light text-dark">Quality Rate</span>
            <span class="badge bg-light text-dark">Rework %</span>
            <span class="badge bg-light text-dark">Scrap Rate</span>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
        <div class="kpi-display text-center" style="background: linear-gradient(135deg, #ff9800 0%, #ffb74d 100%);">
          <div class="display-3 fw-bold">MTBF</div>
          <h5>Mean Time Between Failures</h5>
          <p class="small">Average time between equipment failures</p>
          <div class="mt-3">
            <span class="badge bg-light text-dark">Reliability</span>
            <span class="badge bg-light text-dark">Uptime</span>
            <span class="badge bg-light text-dark">Failure Rate</span>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
        <div class="kpi-display text-center" style="background: linear-gradient(135deg, #f44336 0%, #ef5350 100%);">
          <div class="display-3 fw-bold">MTTR</div>
          <h5>Mean Time To Repair</h5>
          <p class="small">Average time required to repair failed equipment</p>
          <div class="mt-3">
            <span class="badge bg-light text-dark">Maintenance Efficiency</span>
            <span class="badge bg-light text-dark">Downtime</span>
            <span class="badge bg-light text-dark">Response Time</span>
          </div>
        </div>
      </div>
    </div>

    <div class="row mt-5">
      <div class="col-md-8 mx-auto">
        <div class="card border-0 shadow-sm">
          <div class="card-body p-4">
            <h5 class="card-title fw-bold"><i class="bi bi-robot text-primary me-2"></i>AI-Powered Manufacturing Predictions</h5>
            <p class="card-text">Elldy's AI engine can predict:</p>
            <div class="row">
              <div class="col-md-6">
                <ul class="list-unstyled">
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Equipment failures 7-14 days in advance</li>
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Optimal production schedules</li>
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Quality deviations before they occur</li>
                </ul>
              </div>
              <div class="col-md-6">
                <ul class="list-unstyled">
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Inventory needs based on demand</li>
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Energy consumption patterns</li>
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Maintenance resource requirements</li>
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
      <h2 class="fw-bold section-title">Industry 4.0 Platform Features</h2>
      <p class="text-muted">Built for modern manufacturing with IoT integration</p>
    </div>
    
    <div class="row g-4">
      <div class="col-md-6" data-aos="fade-up">
        <div class="feature-highlight">
          <div class="feature-icon">
            <i class="bi bi-cpu"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-2">IoT & Sensor Integration</h5>
            <p class="text-muted mb-0">Connect to PLCs, SCADA systems, and IoT sensors for real-time machine data collection and monitoring.</p>
          </div>
        </div>
      </div>
      
      <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="feature-highlight">
          <div class="feature-icon">
            <i class="bi bi-robot"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-2">AI-Powered Predictive Analytics</h5>
            <p class="text-muted mb-0">Machine learning algorithms analyze equipment data to predict failures and optimize maintenance schedules.</p>
          </div>
        </div>
      </div>
      
      <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="feature-highlight">
          <div class="feature-icon">
            <i class="bi bi-shield-check"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-2">Industrial Security</h5>
            <p class="text-muted mb-0">Enterprise-grade security with role-based access, data encryption, and secure IoT connectivity.</p>
          </div>
        </div>
      </div>
      
      <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
        <div class="feature-highlight">
          <div class="feature-icon">
            <i class="bi bi-phone"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-2">Mobile Factory Floor Access</h5>
            <p class="text-muted mb-0">Access dashboards and receive alerts on tablets and smartphones for real-time decision making on the factory floor.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Data Sources Integration -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold section-title">Connect Your Manufacturing Systems</h2>
      <p class="text-muted">Elldy integrates with all major manufacturing platforms</p>
    </div>

    <div class="row g-4">
      <div class="col-md-4" data-aos="zoom-in">
        <div class="text-center p-4">
          <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
            <i class="bi bi-cpu fs-1 text-primary"></i>
          </div>
          <h5>PLC & SCADA Systems</h5>
          <p class="text-muted small">Siemens, Allen-Bradley, Schneider Electric, Mitsubishi</p>
        </div>
      </div>
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
        <div class="text-center p-4">
          <div class="bg-success bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
            <i class="bi bi-clipboard-data fs-1 text-success"></i>
          </div>
          <h5>MES & ERP Systems</h5>
          <p class="text-muted small">SAP, Oracle, Microsoft Dynamics, Infor</p>
        </div>
      </div>
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
        <div class="text-center p-4">
          <div class="bg-warning bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
            <i class="bi bi-wifi fs-1 text-warning"></i>
          </div>
          <h5>IoT Platforms</h5>
          <p class="text-muted small">PTC ThingWorx, Siemens MindSphere, AWS IoT, Azure IoT</p>
        </div>
      </div>
    </div>

    <div class="text-center mt-5">
      <div class="alert alert-info d-inline-block">
        <i class="bi bi-info-circle-fill me-2"></i>
        <strong>No programming required!</strong> Connect via OPC UA, MQTT, REST APIs, or CSV/Excel uploads
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="py-5" style="background: linear-gradient(135deg, #1e88e5 0%, #0d47a1 100%);">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-8 text-white">
        <h2 class="fw-bold mb-3">Ready to Transform Your Manufacturing Operations?</h2>
        <p class="mb-4">Join 400+ manufacturing companies using Elldy to drive operational excellence and Industry 4.0 transformation.</p>
        <div class="d-flex gap-3">
          <div class="text-center">
            <div class="display-6 fw-bold">+28%</div>
            <div class="small">OEE Improvement</div>
          </div>
          <div class="text-center">
            <div class="display-6 fw-bold">-40%</div>
            <div class="small">Unplanned Downtime</div>
          </div>
          <div class="text-center">
            <div class="display-6 fw-bold">-25%</div>
            <div class="small">Quality Defects</div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 text-center">
        <a href="signup.php" class="btn btn-light btn-lg px-5 py-3 fw-bold">
          <i class="bi bi-rocket-takeoff-fill me-2"></i> Start Free Trial
        </a>
        <p class="text-white-50 small mt-2">21-day free trial • No credit card required</p>
      </div>
    </div>
  </div>
</section>

<!-- FAQ Section -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold section-title">Manufacturing Analytics FAQs</h2>
    </div>

    <div class="row">
      <div class="col-lg-8 mx-auto">
        <div class="accordion" id="manufacturingFAQ">
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                How long does it take to implement Elldy in our factory?
              </button>
            </h2>
            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#manufacturingFAQ">
              <div class="accordion-body">
                Most manufacturers see their first dashboard within 2-3 days. Basic implementations with CSV uploads can be ready in hours, while full IoT integrations typically take 2-4 weeks depending on system complexity.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                Can Elldy integrate with our legacy equipment?
              </button>
            </h2>
            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#manufacturingFAQ">
              <div class="accordion-body">
                Yes! We support multiple integration methods including OPC UA for modern equipment, MQTT for IoT sensors, and manual data entry or CSV uploads for legacy systems without digital interfaces.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                How accurate are the predictive maintenance alerts?
              </button>
            </h2>
            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#manufacturingFAQ">
              <div class="accordion-body">
                Our AI models achieve 85-92% accuracy in predicting equipment failures 7-14 days in advance when sufficient sensor data is available. Accuracy improves as the system learns from your specific equipment patterns over time.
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
    const manufacturingTab = document.getElementById('manufacturingTab');
    if(manufacturingTab) {
      manufacturingTab.addEventListener('click', function(e) {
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
<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Elldy - Retail & E-Commerce Analytics Solution</title>
  <meta name="description" content="Boost retail & e-commerce growth with Elldy's AI-powered analytics. Get insights on customer behavior, sales trends, inventory, and marketing ROI.">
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
      --primary-blue: #1e88e5;
      --secondary-blue: #42a5f5;
      --retail-orange: #ff6b35;
      --ecom-purple: #9c27b0;
      --success-green: #4caf50;
    }

    .retail-hero {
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
      background: linear-gradient(to right, var(--retail-orange), var(--ecom-purple));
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

    .insight-1 { background: rgba(30, 136, 229, 0.1); color: var(--primary-blue); }
    .insight-2 { background: rgba(255, 107, 53, 0.1); color: var(--retail-orange); }
    .insight-3 { background: rgba(156, 39, 176, 0.1); color: var(--ecom-purple); }
    .insight-4 { background: rgba(76, 175, 80, 0.1); color: var(--success-green); }

    .metric-badge {
      background: linear-gradient(45deg, var(--primary-blue), var(--secondary-blue));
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
      border-left: 5px solid var(--primary-blue);
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .kpi-display {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border-radius: 15px;
      padding: 30px;
      margin: 20px 0;
    }

    .nav-pills-retail .nav-link {
      border-radius: 30px;
      padding: 10px 25px;
      margin: 0 5px;
      font-weight: 600;
    }

    .nav-pills-retail .nav-link.active {
      background: linear-gradient(45deg, var(--retail-orange), var(--ecom-purple));
      color: white !important;
    }

    .retail-gradient-text {
      background: linear-gradient(45deg, var(--retail-orange), var(--ecom-purple));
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
      background: linear-gradient(90deg, var(--retail-orange), var(--ecom-purple));
    }
    
    .chart-placeholder {
      height: 200px;
      background: linear-gradient(135deg, rgba(30, 136, 229, 0.05) 0%, rgba(156, 39, 176, 0.05) 100%);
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
      content: '📊 Real-time Dashboard Preview';
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      color: var(--primary-blue);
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
      background: linear-gradient(45deg, var(--primary-blue), var(--ecom-purple));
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
      border-left: 4px solid var(--primary-blue);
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
      color: var(--primary-blue);
      font-size: 1.5rem;
      flex-shrink: 0;
    }
  </style>
</head>

<body>

<!-- Include Header -->
<?php include 'header.php'; ?>

<!-- Hero Section -->
<section class="retail-hero">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6" data-aos="fade-right">
        <h1 class="fw-bold mb-4 display-5">
          <span class="retail-gradient-text">Retail & E-Commerce Analytics</span>
          <br>Powered by AI
        </h1>
        <p class="lead mb-4 text-muted">
          Transform raw sales data into actionable insights. Optimize inventory, understand customer behavior, 
          boost conversions, and maximize profits with Elldy's intelligent analytics platform.
        </p>
        <div class="d-flex gap-3 mb-4">
          <div class="metric-badge">+35% Average Revenue Growth</div>
          <div class="metric-badge" style="background: linear-gradient(45deg, #ff6b35, #ff8a65);">-45% Inventory Waste</div>
        </div>
        <a href="signup.php" class="btn btn-lg btn-primary px-5 py-3 fw-bold">
          <i class="bi bi-bar-chart-line-fill me-2"></i> Start Free Retail Trial
        </a>
        <p class="mt-3 small text-muted">No credit card required • 21-day full access</p>
      </div>
      <div class="col-lg-6" data-aos="fade-left">
        <div class="dashboard-visual">
          <h5 class="fw-bold mb-4 retail-gradient-text">Live Dashboard Overview</h5>
          
          <div class="d-flex justify-content-between mb-4">
            <div class="text-center">
              <div class="metric-value">$12.4K</div>
              <div class="small text-muted">Daily Revenue</div>
            </div>
            <div class="text-center">
              <div class="metric-value">3.2%</div>
              <div class="small text-muted">Conversion Rate</div>
            </div>
            <div class="text-center">
              <div class="metric-value">$89</div>
              <div class="small text-muted">Avg. Order Value</div>
            </div>
          </div>
          
          <div class="chart-placeholder"></div>
          
          <div class="row mt-4">
            <div class="col-6">
              <div class="data-point">
                <div class="data-point-icon insight-1">
                  <i class="bi bi-people-fill"></i>
                </div>
                <div>
                  <div class="fw-bold">1,240</div>
                  <div class="small text-muted">Active Customers</div>
                </div>
              </div>
            </div>
            <div class="col-6">
              <div class="data-point">
                <div class="data-point-icon insight-2">
                  <i class="bi bi-cart-check-fill"></i>
                </div>
                <div>
                  <div class="fw-bold">+12%</div>
                  <div class="small text-muted">Week over Week</div>
                </div>
              </div>
            </div>
          </div>
          
          <p class="mt-3 small text-muted">
            <i class="bi bi-lightning-fill text-warning me-1"></i>
            Real-time data updating every 5 minutes
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Key Retail Insights -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold section-title">Key Retail & E-Commerce Insights</h2>
      <p class="text-muted">Drive growth with data-driven decisions across all business functions</p>
    </div>

    <div class="row g-4">
      <!-- Insight 1 -->
      <div class="col-md-6 col-lg-3" data-aos="zoom-in">
        <div class="insight-card text-center p-4 h-100">
          <div class="insight-icon insight-1">
            <i class="bi bi-people-fill"></i>
          </div>
          <h5 class="fw-bold">Customer Behavior Analysis</h5>
          <p class="text-muted small">Track customer journeys, identify buying patterns, segment customers by value, and personalize marketing campaigns.</p>
          <ul class="list-unstyled text-start mt-3">
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Customer Lifetime Value</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Purchase Frequency</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Churn Prediction</li>
          </ul>
        </div>
      </div>

      <!-- Insight 2 -->
      <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="100">
        <div class="insight-card text-center p-4 h-100">
          <div class="insight-icon insight-2">
            <i class="bi bi-bar-chart-fill"></i>
          </div>
          <h5 class="fw-bold">Sales Performance</h5>
          <p class="text-muted small">Monitor real-time sales, identify top products, analyze regional performance, and optimize pricing strategies.</p>
          <ul class="list-unstyled text-start mt-3">
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Revenue by Product</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Sales Trend Analysis</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Conversion Rate Tracking</li>
          </ul>
        </div>
      </div>

      <!-- Insight 3 -->
      <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="200">
        <div class="insight-card text-center p-4 h-100">
          <div class="insight-icon insight-3">
            <i class="bi bi-box-seam-fill"></i>
          </div>
          <h5 class="fw-bold">Inventory Optimization</h5>
          <p class="text-muted small">Predict demand, reduce stockouts, minimize overstock, and automate reorder points with AI forecasting.</p>
          <ul class="list-unstyled text-start mt-3">
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Stock Turnover Ratio</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Demand Forecasting</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Dead Stock Identification</li>
          </ul>
        </div>
      </div>

      <!-- Insight 4 -->
      <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="300">
        <div class="insight-card text-center p-4 h-100">
          <div class="insight-icon insight-4">
            <i class="bi bi-megaphone-fill"></i>
          </div>
          <h5 class="fw-bold">Marketing ROI</h5>
          <p class="text-muted small">Measure campaign effectiveness, track customer acquisition costs, and optimize ad spend across channels.</p>
          <ul class="list-unstyled text-start mt-3">
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> ROI by Campaign</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Customer Acquisition Cost</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Channel Performance</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- How Analytics Helps Retail -->
<section class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold section-title">How Data Analytics Transforms Retail & E-Commerce</h2>
    </div>

    <ul class="nav nav-pills justify-content-center nav-pills-retail mb-5" id="retailTab" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="online-tab" data-bs-toggle="tab" data-bs-target="#online" type="button">
          <i class="bi bi-globe me-2"></i>E-Commerce
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="offline-tab" data-bs-toggle="tab" data-bs-target="#offline" type="button">
          <i class="bi bi-shop me-2"></i>Retail Stores
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="omni-tab" data-bs-toggle="tab" data-bs-target="#omni" type="button">
          <i class="bi bi-arrow-left-right me-2"></i>Omnichannel
        </button>
      </li>
    </ul>

    <div class="tab-content" id="retailTabContent">
      <!-- E-Commerce Tab -->
      <div class="tab-pane fade show active" id="online" role="tabpanel">
        <div class="row g-4">
          <div class="col-md-6" data-aos="fade-right">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-cart-check-fill text-primary me-2"></i>Cart Abandonment Analysis</h5>
              <p>Identify at which stage customers abandon carts and implement recovery strategies. Average recovery rate: 15-20%.</p>
              <div class="mt-3">
                <span class="badge bg-light text-dark me-2">Exit Pages</span>
                <span class="badge bg-light text-dark me-2">Price Sensitivity</span>
                <span class="badge bg-light text-dark">Shipping Costs</span>
              </div>
            </div>
          </div>
          <div class="col-md-6" data-aos="fade-left">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-search-heart-fill text-primary me-2"></i>Product Search Optimization</h5>
              <p>Analyze search terms to optimize product listings, improve SEO, and increase product discoverability.</p>
              <div class="mt-3">
                <span class="badge bg-light text-dark me-2">Search Analytics</span>
                <span class="badge bg-light text-dark me-2">Zero-Result Queries</span>
                <span class="badge bg-light text-dark">Top Searches</span>
              </div>
            </div>
          </div>
          <div class="col-md-6" data-aos="fade-right">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-phone-fill text-primary me-2"></i>Mobile vs Desktop Performance</h5>
              <p>Compare conversion rates and user behavior across devices to optimize mobile experience.</p>
              <div class="mt-3">
                <span class="badge bg-light text-dark me-2">Device Analytics</span>
                <span class="badge bg-light text-dark me-2">Page Load Time</span>
                <span class="badge bg-light text-dark">Mobile Conversion</span>
              </div>
            </div>
          </div>
          <div class="col-md-6" data-aos="fade-left">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-star-fill text-primary me-2"></i>Customer Review Analysis</h5>
              <p>Use sentiment analysis on customer reviews to identify product issues and improvement opportunities.</p>
              <div class="mt-3">
                <span class="badge bg-light text-dark me-2">Sentiment Score</span>
                <span class="badge bg-light text-dark me-2">Common Complaints</span>
                <span class="badge bg-light text-dark">Review Trends</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Retail Stores Tab -->
      <div class="tab-pane fade" id="offline" role="tabpanel">
        <div class="row g-4">
          <div class="col-md-6">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-geo-alt-fill text-primary me-2"></i>Store Performance by Location</h5>
              <p>Compare sales, foot traffic, and profitability across different store locations to optimize operations.</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-clock-fill text-primary me-2"></i>Peak Hour Analysis</h5>
              <p>Identify busy periods to optimize staff scheduling and inventory placement.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Omnichannel Tab -->
      <div class="tab-pane fade" id="omni" role="tabpanel">
        <div class="row g-4">
          <div class="col-md-6">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-arrow-repeat text-primary me-2"></i>Buy Online Pickup In-Store (BOPIS)</h5>
              <p>Track BOPIS performance and optimize inventory allocation between online and physical stores.</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-person-bounding-box text-primary me-2"></i>Unified Customer View</h5>
              <p>Create a single customer profile combining online and offline interactions for personalized marketing.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Key Metrics Dashboard -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold section-title">Essential Retail KPIs You Can Track</h2>
      <p class="text-muted">Monitor these critical metrics with real-time dashboards</p>
    </div>

    <div class="row g-4">
      <div class="col-md-6 col-lg-3" data-aos="fade-up">
        <div class="kpi-display text-center">
          <div class="display-3 fw-bold">AOV</div>
          <h5>Average Order Value</h5>
          <p class="small">Track changes in customer spending patterns</p>
          <div class="mt-3">
            <span class="badge bg-light text-dark">Cross-sell Impact</span>
            <span class="badge bg-light text-dark">Upsell Rate</span>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
        <div class="kpi-display text-center" style="background: linear-gradient(135deg, #ff6b35 0%, #ff8a65 100%);">
          <div class="display-3 fw-bold">CR</div>
          <h5>Conversion Rate</h5>
          <p class="small">Measure website/store effectiveness</p>
          <div class="mt-3">
            <span class="badge bg-light text-dark">Traffic Quality</span>
            <span class="badge bg-light text-dark">Checkout Flow</span>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
        <div class="kpi-display text-center" style="background: linear-gradient(135deg, #9c27b0 0%, #ba68c8 100%);">
          <div class="display-3 fw-bold">CLV</div>
          <h5>Customer Lifetime Value</h5>
          <p class="small">Predict long-term customer profitability</p>
          <div class="mt-3">
            <span class="badge bg-light text-dark">Retention Rate</span>
            <span class="badge bg-light text-dark">Purchase Frequency</span>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
        <div class="kpi-display text-center" style="background: linear-gradient(135deg, #4caf50 0%, #81c784 100%);">
          <div class="display-3 fw-bold">GMROI</div>
          <h5>Gross Margin Return on Inventory</h5>
          <p class="small">Measure inventory investment efficiency</p>
          <div class="mt-3">
            <span class="badge bg-light text-dark">Stock Turnover</span>
            <span class="badge bg-light text-dark">Margin Analysis</span>
          </div>
        </div>
      </div>
    </div>

    <div class="row mt-5">
      <div class="col-md-8 mx-auto">
        <div class="card border-0 shadow-sm">
          <div class="card-body p-4">
            <h5 class="card-title fw-bold"><i class="bi bi-lightning-charge-fill text-warning me-2"></i>AI-Powered Retail Predictions</h5>
            <p class="card-text">Elldy's AI engine can predict:</p>
            <div class="row">
              <div class="col-md-6">
                <ul class="list-unstyled">
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Demand for seasonal products</li>
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Optimal discount percentages</li>
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Customer churn probability</li>
                </ul>
              </div>
              <div class="col-md-6">
                <ul class="list-unstyled">
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Inventory reorder timing</li>
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Price elasticity effects</li>
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Campaign response rates</li>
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
      <h2 class="fw-bold section-title">Enterprise-Grade Platform Features</h2>
      <p class="text-muted">Built for retail professionals with scalability in mind</p>
    </div>
    
    <div class="row g-4">
      <div class="col-md-6" data-aos="fade-up">
        <div class="feature-highlight">
          <div class="feature-icon">
            <i class="bi bi-speedometer2"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-2">Real-Time Analytics</h5>
            <p class="text-muted mb-0">Monitor sales, inventory, and customer behavior with near real-time data updates (1-5 minute latency). Get alerts for critical events as they happen.</p>
          </div>
        </div>
      </div>
      
      <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="feature-highlight">
          <div class="feature-icon">
            <i class="bi bi-robot"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-2">AI-Powered Insights</h5>
            <p class="text-muted mb-0">Our machine learning algorithms analyze patterns and predict trends, giving you actionable recommendations tailored to your business.</p>
          </div>
        </div>
      </div>
      
      <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="feature-highlight">
          <div class="feature-icon">
            <i class="bi bi-shield-check"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-2">Enterprise Security</h5>
            <p class="text-muted mb-0">Bank-level encryption, SOC 2 compliance, and role-based access control ensure your data remains secure and accessible only to authorized personnel.</p>
          </div>
        </div>
      </div>
      
      <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
        <div class="feature-highlight">
          <div class="feature-icon">
            <i class="bi bi-phone-vibrate"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-2">Mobile-First Design</h5>
            <p class="text-muted mb-0">Access your analytics dashboard from any device with a responsive interface optimized for smartphones, tablets, and desktops.</p>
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
      <h2 class="fw-bold section-title">Connect Your Retail Data Sources</h2>
      <p class="text-muted">Elldy integrates with all your retail platforms</p>
    </div>

    <div class="row g-4">
      <div class="col-md-4" data-aos="zoom-in">
        <div class="text-center p-4">
          <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
            <i class="bi bi-shop-window fs-1 text-primary"></i>
          </div>
          <h5>E-Commerce Platforms</h5>
          <p class="text-muted small">Shopify, WooCommerce, Magento, BigCommerce</p>
        </div>
      </div>
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
        <div class="text-center p-4">
          <div class="bg-warning bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
            <i class="bi bi-truck fs-1 text-warning"></i>
          </div>
          <h5>Marketplaces</h5>
          <p class="text-muted small">Amazon, eBay, Etsy, Flipkart</p>
        </div>
      </div>
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
        <div class="text-center p-4">
          <div class="bg-success bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
            <i class="bi bi-megaphone fs-1 text-success"></i>
          </div>
          <h5>Marketing Platforms</h5>
          <p class="text-muted small">Google Analytics, Facebook Ads, Mailchimp</p>
        </div>
      </div>
    </div>

    <div class="text-center mt-5">
      <div class="alert alert-info d-inline-block">
        <i class="bi bi-info-circle-fill me-2"></i>
        <strong>No coding required!</strong> Connect via CSV/Excel uploads, Google Sheets, or direct API connections
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="py-5" style="background: linear-gradient(135deg, #1e88e5 0%, #0d47a1 100%);">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-8 text-white">
        <h2 class="fw-bold mb-3">Ready to Transform Your Retail Business with Data?</h2>
        <p class="mb-4">Join 500+ retail businesses using Elldy to drive growth and increase profitability.</p>
        <div class="d-flex gap-3">
          <div class="text-center">
            <div class="display-6 fw-bold">35%</div>
            <div class="small">Average Revenue Increase</div>
          </div>
          <div class="text-center">
            <div class="display-6 fw-bold">45%</div>
            <div class="small">Reduction in Inventory Costs</div>
          </div>
          <div class="text-center">
            <div class="display-6 fw-bold">60%</div>
            <div class="small">Faster Decision Making</div>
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
      <h2 class="fw-bold section-title">Retail Analytics FAQs</h2>
    </div>

    <div class="row">
      <div class="col-lg-8 mx-auto">
        <div class="accordion" id="retailFAQ">
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                How quickly can I set up retail analytics with Elldy?
              </button>
            </h2>
            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#retailFAQ">
              <div class="accordion-body">
                Most retailers connect their data and see first insights within 2 hours. For basic CSV/Excel uploads, you can have a dashboard running in under 30 minutes.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                Can Elldy predict inventory needs for seasonal products?
              </button>
            </h2>
            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#retailFAQ">
              <div class="accordion-body">
                Yes! Our AI forecasting considers seasonality, trends, and external factors to predict demand with 85-90% accuracy for seasonal items.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                Is my sales data secure with Elldy?
              </button>
            </h2>
            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#retailFAQ">
              <div class="accordion-body">
                Absolutely. We use bank-level encryption, SOC2 compliance, and never share your data with third parties. Your data remains your property.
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
    const retailTab = document.getElementById('retailTab');
    if(retailTab) {
      retailTab.addEventListener('click', function(e) {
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
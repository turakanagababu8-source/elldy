<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Elldy - Financial Analytics & Investment Insights Solution</title>
  <meta name="description" content="Transform financial data into actionable insights with Elldy's AI-powered analytics. Get portfolio analysis, risk assessment, market trends, and investment recommendations.">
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
      --finance-blue: #1e88e5;
      --investment-green: #4caf50;
      --risk-red: #f44336;
      --wealth-gold: #ff9800;
      --portfolio-purple: #9c27b0;
    }

    .finance-hero {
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
      background: linear-gradient(to right, var(--investment-green), var(--finance-blue));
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

    .insight-1 { background: rgba(30, 136, 229, 0.1); color: var(--finance-blue); }
    .insight-2 { background: rgba(76, 175, 80, 0.1); color: var(--investment-green); }
    .insight-3 { background: rgba(244, 67, 54, 0.1); color: var(--risk-red); }
    .insight-4 { background: rgba(255, 152, 0, 0.1); color: var(--wealth-gold); }

    .metric-badge {
      background: linear-gradient(45deg, var(--finance-blue), #42a5f5);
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
      border-left: 5px solid var(--finance-blue);
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .kpi-display {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border-radius: 15px;
      padding: 30px;
      margin: 20px 0;
    }

    .nav-pills-finance .nav-link {
      border-radius: 30px;
      padding: 10px 25px;
      margin: 0 5px;
      font-weight: 600;
    }

    .nav-pills-finance .nav-link.active {
      background: linear-gradient(45deg, var(--investment-green), var(--finance-blue));
      color: white !important;
    }

    .finance-gradient-text {
      background: linear-gradient(45deg, var(--investment-green), var(--finance-blue));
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
      background: linear-gradient(90deg, var(--investment-green), var(--finance-blue));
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
      content: '📈 Financial Dashboard Preview';
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      color: var(--finance-blue);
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
      background: linear-gradient(45deg, var(--investment-green), var(--finance-blue));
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
      border-left: 4px solid var(--finance-blue);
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
      color: var(--finance-blue);
      font-size: 1.5rem;
      flex-shrink: 0;
    }

    .risk-meter {
      height: 10px;
      background: linear-gradient(90deg, #4caf50, #ff9800, #f44336);
      border-radius: 5px;
      margin: 10px 0;
    }

    .performance-badge {
      font-size: 0.8rem;
      padding: 3px 10px;
      border-radius: 12px;
    }

    .performance-up {
      background-color: rgba(76, 175, 80, 0.1);
      color: #2e7d32;
    }

    .performance-down {
      background-color: rgba(244, 67, 54, 0.1);
      color: #c62828;
    }
  </style>
</head>

<body>

<!-- Include Header -->
<?php include 'header.php'; ?>

<!-- Hero Section -->
<section class="finance-hero">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6" data-aos="fade-right">
        <h1 class="fw-bold mb-4 display-5">
          <span class="finance-gradient-text">Financial Analytics & Investment Insights</span>
          <br>Powered by AI
        </h1>
        <p class="lead mb-4 text-muted">
          Transform complex financial data into clear, actionable insights. Optimize portfolios, manage risk, 
          identify opportunities, and make informed investment decisions with Elldy's intelligent analytics platform.
        </p>
        <div class="d-flex gap-3 mb-4">
          <div class="metric-badge">+22% Average Portfolio Returns</div>
          <div class="metric-badge" style="background: linear-gradient(45deg, #4caf50, #66bb6a);">-35% Risk Exposure</div>
        </div>
        <a href="signup.php" class="btn btn-lg btn-primary px-5 py-3 fw-bold">
          <i class="bi bi-graph-up-arrow me-2"></i> Start Free Financial Trial
        </a>
        <p class="mt-3 small text-muted">No credit card required • 21-day full access</p>
      </div>
      <div class="col-lg-6" data-aos="fade-left">
        <div class="dashboard-visual">
          <h5 class="fw-bold mb-4 finance-gradient-text">Portfolio Dashboard Preview</h5>
          
          <div class="d-flex justify-content-between mb-4">
            <div class="text-center">
              <div class="metric-value">+18.4%</div>
              <div class="small text-muted">YTD Return</div>
            </div>
            <div class="text-center">
              <div class="metric-value">0.84</div>
              <div class="small text-muted">Sharpe Ratio</div>
            </div>
            <div class="text-center">
              <div class="metric-value">12.2%</div>
              <div class="small text-muted">Volatility</div>
            </div>
          </div>
          
          <div class="chart-placeholder"></div>
          
          <div class="row mt-4">
            <div class="col-6">
              <div class="data-point">
                <div class="data-point-icon insight-1">
                  <i class="bi bi-pie-chart-fill"></i>
                </div>
                <div>
                  <div class="fw-bold">$245K</div>
                  <div class="small text-muted">Portfolio Value</div>
                </div>
              </div>
            </div>
            <div class="col-6">
              <div class="data-point">
                <div class="data-point-icon insight-2">
                  <i class="bi bi-shield-check"></i>
                </div>
                <div>
                  <div class="fw-bold">Medium</div>
                  <div class="small text-muted">Risk Level</div>
                </div>
              </div>
            </div>
          </div>
          
          <div class="risk-meter"></div>
          
          <p class="mt-3 small text-muted">
            <i class="bi bi-lightning-fill text-warning me-1"></i>
            Real-time market data updates
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Key Financial Insights -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold section-title">Key Financial & Investment Insights</h2>
      <p class="text-muted">Make smarter financial decisions with data-driven insights</p>
    </div>

    <div class="row g-4">
      <!-- Insight 1 -->
      <div class="col-md-6 col-lg-3" data-aos="zoom-in">
        <div class="insight-card text-center p-4 h-100">
          <div class="insight-icon insight-1">
            <i class="bi bi-pie-chart-fill"></i>
          </div>
          <h5 class="fw-bold">Portfolio Analysis</h5>
          <p class="text-muted small">Track asset allocation, performance metrics, and diversification across your investment portfolio.</p>
          <ul class="list-unstyled text-start mt-3">
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Asset Allocation</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Performance Attribution</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Sector Exposure</li>
          </ul>
        </div>
      </div>

      <!-- Insight 2 -->
      <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="100">
        <div class="insight-card text-center p-4 h-100">
          <div class="insight-icon insight-2">
            <i class="bi bi-shield-check"></i>
          </div>
          <h5 class="fw-bold">Risk Management</h5>
          <p class="text-muted small">Measure and monitor portfolio risk, volatility, drawdowns, and stress test your investments.</p>
          <ul class="list-unstyled text-start mt-3">
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Value at Risk (VaR)</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Beta Analysis</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Correlation Matrix</li>
          </ul>
        </div>
      </div>

      <!-- Insight 3 -->
      <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="200">
        <div class="insight-card text-center p-4 h-100">
          <div class="insight-icon insight-3">
            <i class="bi bi-cash-stack"></i>
          </div>
          <h5 class="fw-bold">Market Intelligence</h5>
          <p class="text-muted small">Monitor market trends, economic indicators, and sector performance for timely investment decisions.</p>
          <ul class="list-unstyled text-start mt-3">
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Market Sentiment</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Economic Calendar</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Sector Rotation</li>
          </ul>
        </div>
      </div>

      <!-- Insight 4 -->
      <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="300">
        <div class="insight-card text-center p-4 h-100">
          <div class="insight-icon insight-4">
            <i class="bi bi-graph-up-arrow"></i>
          </div>
          <h5 class="fw-bold">Performance Analytics</h5>
          <p class="text-muted small">Analyze returns, benchmark comparisons, and generate comprehensive performance reports.</p>
          <ul class="list-unstyled text-start mt-3">
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Alpha & Beta Metrics</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Sharpe & Sortino Ratios</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Benchmark Comparison</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- How Analytics Helps Finance -->
<section class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold section-title">How Data Analytics Transforms Financial Management</h2>
    </div>

    <ul class="nav nav-pills justify-content-center nav-pills-finance mb-5" id="financeTab" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="investing-tab" data-bs-toggle="tab" data-bs-target="#investing" type="button">
          <i class="bi bi-graph-up me-2"></i>Investment Management
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="wealth-tab" data-bs-toggle="tab" data-bs-target="#wealth" type="button">
          <i class="bi bi-bank me-2"></i>Wealth Management
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="corporate-tab" data-bs-toggle="tab" data-bs-target="#corporate" type="button">
          <i class="bi bi-building me-2"></i>Corporate Finance
        </button>
      </li>
    </ul>

    <div class="tab-content" id="financeTabContent">
      <!-- Investment Management Tab -->
      <div class="tab-pane fade show active" id="investing" role="tabpanel">
        <div class="row g-4">
          <div class="col-md-6" data-aos="fade-right">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-pie-chart-fill text-primary me-2"></i>Portfolio Optimization</h5>
              <p>Use Modern Portfolio Theory to optimize asset allocation for maximum returns at desired risk levels.</p>
              <div class="mt-3">
                <span class="badge bg-light text-dark me-2">Efficient Frontier</span>
                <span class="badge bg-light text-dark me-2">Risk-Adjusted Returns</span>
                <span class="badge bg-light text-dark">Rebalancing Alerts</span>
              </div>
            </div>
          </div>
          <div class="col-md-6" data-aos="fade-left">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-search-heart-fill text-primary me-2"></i>Stock Screening & Selection</h5>
              <p>Filter stocks based on fundamental metrics, technical indicators, and custom criteria.</p>
              <div class="mt-3">
                <span class="badge bg-light text-dark me-2">P/E Ratio Analysis</span>
                <span class="badge bg-light text-dark me-2">Dividend Yield</span>
                <span class="badge bg-light text-dark">Growth Metrics</span>
              </div>
            </div>
          </div>
          <div class="col-md-6" data-aos="fade-right">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-shield-exclamation text-primary me-2"></i>Risk Assessment</h5>
              <p>Calculate portfolio risk metrics and simulate different market scenarios.</p>
              <div class="mt-3">
                <span class="badge bg-light text-dark me-2">Stress Testing</span>
                <span class="badge bg-light text-dark me-2">Monte Carlo Simulation</span>
                <span class="badge bg-light text-dark">Correlation Analysis</span>
              </div>
            </div>
          </div>
          <div class="col-md-6" data-aos="fade-left">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-arrow-repeat text-primary me-2"></i>Tax Optimization</h5>
              <p>Identify tax-loss harvesting opportunities and optimize for tax efficiency.</p>
              <div class="mt-3">
                <span class="badge bg-light text-dark me-2">Tax-Loss Harvesting</span>
                <span class="badge bg-light text-dark me-2">Capital Gains Planning</span>
                <span class="badge bg-light text-dark">Tax Efficiency Score</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Wealth Management Tab -->
      <div class="tab-pane fade" id="wealth" role="tabpanel">
        <div class="row g-4">
          <div class="col-md-6">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-cash-stack text-primary me-2"></i>Net Worth Tracking</h5>
              <p>Aggregate all financial accounts for a comprehensive view of total wealth.</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-calendar-check text-primary me-2"></i>Retirement Planning</h5>
              <p>Project retirement needs and simulate different savings and withdrawal strategies.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Corporate Finance Tab -->
      <div class="tab-pane fade" id="corporate" role="tabpanel">
        <div class="row g-4">
          <div class="col-md-6">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-graph-up-arrow text-primary me-2"></i>Financial Forecasting</h5>
              <p>Create revenue, expense, and cash flow projections using historical data and market trends.</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="use-case-box">
              <h5 class="fw-bold"><i class="bi bi-speedometer2 text-primary me-2"></i>KPI Dashboard</h5>
              <p>Monitor key financial metrics like EBITDA, gross margin, and working capital.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Key Financial Metrics -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold section-title">Essential Financial KPIs You Can Track</h2>
      <p class="text-muted">Monitor these critical metrics with real-time dashboards</p>
    </div>

    <div class="row g-4">
      <div class="col-md-6 col-lg-3" data-aos="fade-up">
        <div class="kpi-display text-center">
          <div class="display-3 fw-bold">ROI</div>
          <h5>Return on Investment</h5>
          <p class="small">Measure investment performance relative to cost</p>
          <div class="mt-3">
            <span class="badge bg-light text-dark">Annualized</span>
            <span class="badge bg-light text-dark">Time-Weighted</span>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
        <div class="kpi-display text-center" style="background: linear-gradient(135deg, #4caf50 0%, #66bb6a 100%);">
          <div class="display-3 fw-bold">SR</div>
          <h5>Sharpe Ratio</h5>
          <p class="small">Risk-adjusted return measurement</p>
          <div class="mt-3">
            <span class="badge bg-light text-dark">Risk Premium</span>
            <span class="badge bg-light text-dark">Volatility</span>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
        <div class="kpi-display text-center" style="background: linear-gradient(135deg, #9c27b0 0%, #ba68c8 100%);">
          <div class="display-3 fw-bold">VaR</div>
          <h5>Value at Risk</h5>
          <p class="small">Maximum potential loss at confidence level</p>
          <div class="mt-3">
            <span class="badge bg-light text-dark">95% Confidence</span>
            <span class="badge bg-light text-dark">Daily/Weekly</span>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
        <div class="kpi-display text-center" style="background: linear-gradient(135deg, #ff9800 0%, #ffb74d 100%);">
          <div class="display-3 fw-bold">Alpha</div>
          <h5>Excess Return</h5>
          <p class="small">Performance relative to benchmark</p>
          <div class="mt-3">
            <span class="badge bg-light text-dark">Benchmark</span>
            <span class="badge bg-light text-dark">Market Risk</span>
          </div>
        </div>
      </div>
    </div>

    <div class="row mt-5">
      <div class="col-md-8 mx-auto">
        <div class="card border-0 shadow-sm">
          <div class="card-body p-4">
            <h5 class="card-title fw-bold"><i class="bi bi-robot text-primary me-2"></i>AI-Powered Financial Predictions</h5>
            <p class="card-text">Elldy's AI engine can predict:</p>
            <div class="row">
              <div class="col-md-6">
                <ul class="list-unstyled">
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Market trend direction</li>
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Optimal asset allocation</li>
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Stock price movements</li>
                </ul>
              </div>
              <div class="col-md-6">
                <ul class="list-unstyled">
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Portfolio risk levels</li>
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Economic indicators</li>
                  <li><i class="bi bi-check-circle-fill text-success me-2"></i> Interest rate changes</li>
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
      <p class="text-muted">Built for financial professionals with security in mind</p>
    </div>
    
    <div class="row g-4">
      <div class="col-md-6" data-aos="fade-up">
        <div class="feature-highlight">
          <div class="feature-icon">
            <i class="bi bi-shield-lock"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-2">Bank-Level Security</h5>
            <p class="text-muted mb-0">256-bit encryption, SOC 2 Type II compliance, and multi-factor authentication ensure your financial data remains secure.</p>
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
            <p class="text-muted mb-0">Machine learning algorithms analyze market patterns and provide personalized investment recommendations.</p>
          </div>
        </div>
      </div>
      
      <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="feature-highlight">
          <div class="feature-icon">
            <i class="bi bi-lightning-charge"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-2">Real-Time Market Data</h5>
            <p class="text-muted mb-0">Integrate with major exchanges and data providers for real-time prices, news, and economic indicators.</p>
          </div>
        </div>
      </div>
      
      <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
        <div class="feature-highlight">
          <div class="feature-icon">
            <i class="bi bi-file-earmark-pdf"></i>
          </div>
          <div>
            <h5 class="fw-bold mb-2">Comprehensive Reporting</h5>
            <p class="text-muted mb-0">Generate professional reports for clients, regulators, and internal stakeholders with customizable templates.</p>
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
      <h2 class="fw-bold section-title">Connect Your Financial Data Sources</h2>
      <p class="text-muted">Elldy integrates with all major financial platforms</p>
    </div>

    <div class="row g-4">
      <div class="col-md-4" data-aos="zoom-in">
        <div class="text-center p-4">
          <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
            <i class="bi bi-bank fs-1 text-primary"></i>
          </div>
          <h5>Brokerage Accounts</h5>
          <p class="text-muted small">Fidelity, Schwab, Vanguard, E*TRADE, TD Ameritrade</p>
        </div>
      </div>
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
        <div class="text-center p-4">
          <div class="bg-success bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
            <i class="bi bi-cash-coin fs-1 text-success"></i>
          </div>
          <h5>Banking & Credit</h5>
          <p class="text-muted small">Chase, Bank of America, Wells Fargo, Credit Cards</p>
        </div>
      </div>
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
        <div class="text-center p-4">
          <div class="bg-warning bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
            <i class="bi bi-graph-up fs-1 text-warning"></i>
          </div>
          <h5>Market Data</h5>
          <p class="text-muted small">Bloomberg, Reuters, Yahoo Finance, Alpha Vantage</p>
        </div>
      </div>
    </div>

    <div class="text-center mt-5">
      <div class="alert alert-info d-inline-block">
        <i class="bi bi-info-circle-fill me-2"></i>
        <strong>Secure API connections!</strong> Read-only access ensures your accounts remain protected
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="py-5" style="background: linear-gradient(135deg, #1e88e5 0%, #0d47a1 100%);">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-8 text-white">
        <h2 class="fw-bold mb-3">Ready to Make Smarter Financial Decisions?</h2>
        <p class="mb-4">Join 300+ financial professionals and individual investors using Elldy to optimize their financial strategy.</p>
        <div class="d-flex gap-3">
          <div class="text-center">
            <div class="display-6 fw-bold">+22%</div>
            <div class="small">Average Portfolio Returns</div>
          </div>
          <div class="text-center">
            <div class="display-6 fw-bold">-35%</div>
            <div class="small">Reduction in Risk Exposure</div>
          </div>
          <div class="text-center">
            <div class="display-6 fw-bold">85%</div>
            <div class="small">Time Saved on Analysis</div>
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
      <h2 class="fw-bold section-title">Financial Analytics FAQs</h2>
    </div>

    <div class="row">
      <div class="col-lg-8 mx-auto">
        <div class="accordion" id="financeFAQ">
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                How secure is my financial data with Elldy?
              </button>
            </h2>
            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#financeFAQ">
              <div class="accordion-body">
                We use bank-level 256-bit encryption, SOC 2 Type II compliance, and read-only API connections. Your data is never shared with third parties, and we never have trading authority on connected accounts.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                Can Elldy help with tax-loss harvesting?
              </button>
            </h2>
            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#financeFAQ">
              <div class="accordion-body">
                Yes! Our platform identifies tax-loss harvesting opportunities across your portfolio and provides actionable suggestions to optimize for tax efficiency while maintaining your investment strategy.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                Does Elldy provide investment advice?
              </button>
            </h2>
            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#financeFAQ">
              <div class="accordion-body">
                Elldy provides data analytics and insights to help you make informed decisions. We are not a registered investment advisor and do not provide personalized investment advice. Our platform gives you the tools and information to make your own investment decisions.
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
    const financeTab = document.getElementById('financeTab');
    if(financeTab) {
      financeTab.addEventListener('click', function(e) {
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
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


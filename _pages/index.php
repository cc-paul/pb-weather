<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
<meta http-equiv="X-UA-Compatible" content="ie=edge"/>
<title>Bagyo - Your Daily Weather Forecast</title>

<link href="./dist/css/tabler.min.css" rel="stylesheet"/>
<link href="./dist/css/tabler-flags.min.css" rel="stylesheet"/>
<link href="./dist/css/tabler-payments.min.css" rel="stylesheet"/>
<link href="./dist/css/tabler-vendors.min.css" rel="stylesheet"/>
<link href="./dist/css/demo.min.css" rel="stylesheet"/>
<link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
  .card { border-radius: 12px; transition: transform 0.2s; cursor: pointer; }
  .card:hover { transform: translateY(-5px); }
  .card-header { font-weight: 600; text-align: center; }
  .c_img { object-fit: cover; height: 120px !important; width: 100%; }
  .form-imagecheck-image { opacity: 1 !important; }

  .card-title, .card-text, .text-muted {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
</style>
</head>
<body>
<div class="page">

  <header class="navbar navbar-expand-md navbar-light d-print-none">
    <div class="container-xl">
      <h1 class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3">
        <svg class="me-2" xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-cloud-rain" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
          <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
          <path d="M7 18a4.6 4.4 0 0 1 0 -9a5 4.5 0 0 1 11 2h1a3.5 3.5 0 0 1 0 7"></path>
          <path d="M11 13v2m0 3v2m4 -5v2m0 3v2"></path>
        </svg>
        Provincial Weather System
      </h1>
    </div>
  </header>

  <div class="page-wrapper">
    <div class="page-body">
      <div class="container-xl">

        <div class="mb-3 text-end">
          <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#chartModal">
               <i class="bi bi-bar-chart me-2"></i>
               View Temperature Chart
            </button>
        </div>

        <div class="row g-3">
          <!-- Weather Cards -->
          <div class="col-lg-12">
            <div id="dvCardWeather" class="row g-3">
              <!-- Cards will be inserted here via JS -->
            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- Modal for Chart -->
    <div class="modal modal-blur fade" id="chartModal" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Temperature Report</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <select id="cmbCities" class="form-select">
                <?php include '../_php/cities.php'; ?>
              </select>
            </div>
            <div class="chart" style="min-height: 400px;">
              <canvas id="tempChart" style="width:100%;"></canvas>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

    <footer class="footer footer-transparent d-print-none">
      <div class="container-xl text-center">
        <ul class="list-inline list-inline-dots mb-0">
          <li class="list-inline-item">Copyright &copy; 2022 All rights reserved.</li>
          <li class="list-inline-item"><a href="./changelog.html" class="link-secondary" rel="noopener">v1.0.0-beta9</a></li>
        </ul>
      </div>
    </footer>

  </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.3/Chart.bundle.js"></script>
<script src="./dist/js/tabler.min.js"></script>
<script src="./dist/js/demo.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="../js/index.js?random=<?php echo rand(); ?>"></script>

</body>
</html>
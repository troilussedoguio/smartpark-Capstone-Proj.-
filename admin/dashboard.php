<?php include_once("admin_session.php"); ?>
<?php include_once("header.php"); ?>
<?php include_once("sidebar.php"); ?>

 <style type="text/css">
    body {
      font-family: Arial, sans-serif;
      background-color: #f8f9fa;
    }
    .card {
      margin-bottom: 20px;
    }
    .card-header {
      background-color: #f8f9fa;
      border-bottom: 1px solid #dee2e6;
    }
    .card-title {
      margin-bottom: 0;
    }
    .card-body {
      padding: 20px;
    }
  </style>
<div class="content" id="load">
   <?php include_once("top-nav.php"); ?>
   <div class="p-3 mb-5">
        <div class="mx-0 mt-5 row gap-4">
            <div class="card rounded-4 col-md-5 col-lg-4 col-xl-3 p-3 shadow">
              <div class="card-body d-flex align-items-center">
                <div class="text-bg-warning bg-opacity-50 rounded-4 p-3">
                    <i class="fa-solid fa-coins fs-1"></i>
                </div>
                <div class="ms-3">
                    <h5 class="card-title fw-bold m-0">
                        ₱<?php
                            include '../connect.php';
                            $sql = "SELECT SUM(amount) AS total FROM tbl_transaction";
                            $result = $conn->query($sql);
                            $row = $result->fetch_assoc();
                            $total_amount = number_format($row['total'], 2, '.', ''); // Format total to 2 decimal places
                            echo $total_amount;
                        ?>
                    </h5>
                    <small class="card-subtitle mb-2 text-body-secondary fw-bold">Total Revenue</small>
                </div>
              </div>
            </div>

            <div class="card rounded-4 col-md-5 col-lg-4 col-xl-3 p-3 shadow">
              <div class="card-body d-flex align-items-center">
                <div class="text-bg-warning bg-opacity-50 rounded-4 p-3">
                    <i class="fa-solid fa-coins fs-1"></i>
                </div>
                <div class="ms-3">
                    <h5 class="card-title fw-bold m-0">
                        ₱<?php
                            // Get the yesterday date
                            $yesterday_date = date('Y-m-d', strtotime('-1 day'));

                            $sql = "SELECT SUM(amount) AS total FROM tbl_transaction WHERE DATE(parking_date) = '$yesterday_date'";
                            $result = $conn->query($sql);
                            $row = $result->fetch_assoc();
                            $total_amount = number_format($row['total'], 2, '.', ''); // Format total to 2 decimal places
                            echo $total_amount;
                        ?>
                    </h5>
                    <small class="card-subtitle mb-2 text-body-secondary fw-bold">Yesterday Income</small>
                </div>
              </div>
            </div>

            <div class="card rounded-4 col-md-5 col-lg-4 col-xl-3 p-3 shadow">
              <div class="card-body d-flex align-items-center">
                <div class="text-bg-primary bg-opacity-50 rounded-4 p-3">
                    <i class="fa-solid fa-users fs-1"></i>
                </div>
                <div class="ms-3">
                    <h5 class="card-title fw-bold m-0">
                        <?php
                            $sql = "SELECT COUNT(clients_id) AS clients_total FROM tbl_clients";
                            $result = $conn->query($sql);
                            $row = $result->fetch_assoc();
                            $clients_total = number_format($row['clients_total']); 
                            echo $clients_total;
                        ?>
                    </h5>
                    <small class="card-subtitle mb-2 text-body-secondary fw-bold">Total Client</small>
                </div>
              </div>
            </div>

            <!-- <div class="card rounded-4 col-md-5 col-lg-4 col-xl-3 p-3 shadow">
              <div class="card-body d-flex align-items-center">
                <div class="text-bg-danger bg-opacity-50 rounded-4 p-3">
                    <i class="fa-solid fa-car fs-1"></i>
                </div>
                <div class="ms-3">
                    <h5 class="card-title fw-bold m-0">
                        <?php
                            $yesterday_date = date('Y-m-d', strtotime('-1 day'));
                            $sql = "SELECT COUNT(clients_id) AS clients_total FROM tbl_clients WHERE created_date = '$yesterday_date'";
                            $result = $conn->query($sql);
                            $row = $result->fetch_assoc();
                            $clients_total = number_format($row['clients_total']); 
                            echo $clients_total;
                        ?>
                    </h5>
                    <small class="card-subtitle mb-2 text-body-secondary fw-bold">Total Parked Yesterday</small>
                </div>
              </div>
            </div> -->

        </div>
        
        <div class="row gap-4 mx-0 mt-5" >

            <div class="col-md-12 col-xl-8 p-0 d-flex" >
                <div class="card mt-auto bg-white shadow col">
                   <div class="card-header d-flex align-items-center px-4 py-3">
                    <h5 class="card-title my-auto" style="color: #2B4162;">Analytics of Revenue</h5>
                  </div>
                  <div class="card-body p-4">
                    <canvas id="myLineChart" height="auto"></canvas>
                  </div>
                </div>
            </div>

            <div class="col p-0 d-flex">
                <div class="card mt-auto bg-white shadow col-12 col-md-auto">
                  <div class="card-header d-flex align-items-center px-4 py-3">
                    <h5 class="card-title my-auto" style="color: #2B4162;" >Chart of Parking Availability</h5>
                  </div>
                  <div class="card-body p-4">
                    <canvas id="myPieChart"></canvas>
                  </div>
                </div>
            </div>

        </div>


<?php
//line graph for revenue
$sql_start = "SELECT * FROM tbl_transaction ORDER BY parking_date ASC LIMIT 1";
$sql_end = "SELECT * FROM tbl_transaction ORDER BY parking_date DESC LIMIT 1";
$result_start = $conn->query($sql_start);
$result_end = $conn->query($sql_end);
$row_start = $result_start->fetch_assoc();
$row_end = $result_end->fetch_assoc();

$startDate = $row_start ? $row_start['parking_date'] : null;
$endDate = $row_end ? $row_end['parking_date'] : null;
$monthlyCounts = [];
$pd = [];
$currentDate = new DateTime($startDate);
$endDateObj = new DateTime($endDate);

while ($currentDate <= $endDateObj) {
    $firstDayOfMonth = $currentDate->format('Y-m-01');
    $lastDayOfMonth = $currentDate->format('Y-m-t');
    $sql = "SELECT SUM(amount) AS total, parking_date FROM tbl_transaction WHERE parking_date BETWEEN '$firstDayOfMonth' AND '$lastDayOfMonth'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $monthlyCounts[] = $row['total'] ? $row['total'] : 0;
    } else {
        $monthlyCounts[] = 0;
    }

    $currentDate->modify('+1 month');
}

$monthlyCountsJSON = json_encode($monthlyCounts);


//line graph for total vehicle each month
$sql_start2 = "SELECT * FROM tbl_clients ORDER BY created_date ASC LIMIT 1";
$sql_end2 = "SELECT * FROM tbl_clients ORDER BY created_date DESC LIMIT 1";
$result_start2 = $conn->query($sql_start2);
$result_end2 = $conn->query($sql_end2);
$row_start2 = $result_start2->fetch_assoc();
$row_end2 = $result_end2->fetch_assoc();

$startDate2 = $row_start2['created_date'];
$endDate2 = $row_end2['created_date'];

$total = [];
$currentDate2 = new DateTime($startDate2);
$endDateObj2 = new DateTime($endDate2);

while ($currentDate2 <= $endDateObj2) {
    $firstDayOfMonth2 = $currentDate2->format('Y-m-01');
    $lastDayOfMonth2 = $currentDate2->format('Y-m-t');
    $sql2 = "SELECT COUNT(*) AS total FROM tbl_clients WHERE created_date BETWEEN '$firstDayOfMonth2' AND '$lastDayOfMonth2'";
    $result = $conn->query($sql2);

    if ($result) {
        $total[$currentDate2->format('Y-m')] = $result->fetch_assoc()['total'];
    } else {
        echo "Error for {$currentDate2->format('Y-m')}: " . $conn->error;
    }
    $date = $currentDate2->format('F');
    $pd[] = $date;
    $currentDate2->modify('+1 month');
}

$totalJSON = json_encode(array_values($total));
$pdJSON = json_encode($pd);

//pie graph for total vehicle_type
$sql2 = "SELECT vehicle_type, count(vehicle_type) as total_vt FROM tbl_transaction GROUP BY vehicle_type";
$result2 = $conn->query($sql2);

$vt = array(0, 0); // Initialize array to hold counts for Car and Motor

if ($result2 && $result2->num_rows > 0) {
    while ($row2 = $result2->fetch_assoc()) {
        if ($row2['vehicle_type'] == 'Car') {
            $vt[0] = $row2['total_vt'];
        } elseif ($row2['vehicle_type'] == 'Motor') {
            $vt[1] = $row2['total_vt'];
        }
    }
}

$vtJSON = json_encode($vt);
?>
   </div>
</div>


<?php include_once("footer.php"); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
 document.addEventListener('DOMContentLoaded', function () {
      // Function to initialize the line chart
      function initializeLineChart() {
        const lineChartData = {
          labels: <?php echo $pdJSON;?>,
          datasets: [{
            label: 'Revenue',
            data: <?php echo $monthlyCountsJSON; ?>,
            borderColor: '#ff6384',
            backgroundColor: 'rgba(255, 99, 132, 0.2)',
            yAxisID: 'y',
            tension: 0.4,
            pointBackgroundColor: '#ff6384',
            pointBorderColor: '#fff',
            pointBorderWidth: 2
          }, {
            label: 'Total Client',
            data: <?php echo $totalJSON;?>,
            borderColor: '#36a2eb',
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            yAxisID: 'y1',
            tension: 0.4,
            pointBackgroundColor: '#36a2eb',
            pointBorderColor: '#fff',
            pointBorderWidth: 2
          }]
        };

        const lineChartConfig = {
          type: 'line',
          data: lineChartData,
          options: {
            responsive: true,
            plugins: {
              title: {
                display: true,
                text: 'Analytics of Revenue',
                font: {
                  size: 16
                }
              }
            },
            scales: {
              y: {
                type: 'linear',
                display: true,
                position: 'left',
                grid: {
                  color: '#ddd'
                },
                ticks: {
                  font: {
                    family: 'Arial',
                    size: 12
                  }
                }
              },
              y1: {
                type: 'linear',
                display: true,
                position: 'right',
                grid: {
                  drawOnChartArea: false,
                },
              },
            }
          },
        };

        var lineChartCtx = document.getElementById('myLineChart').getContext('2d');
        window.myLineChart = new Chart(lineChartCtx, lineChartConfig);
      }

      // Function to initialize the pie chart
      function initializePieChart() {
        var pieChartData = {
            labels: ['Car', 'Motor'],
            datasets: [{
                data: <?php echo $vtJSON; ?>,
                backgroundColor: [
                    'rgba(255, 99, 132, 0.7)',
                    'rgba(54, 162, 235, 0.7)'
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)'
                ],
                borderWidth: 1
            }]
        };

        var pieChartOptions = {};

        var pieChartCtx = document.getElementById('myPieChart').getContext('2d');
        window.myPieChart = new Chart(pieChartCtx, {
            type: 'pie',
            data: pieChartData,
            options: pieChartOptions
        });
    }


      // Call the chart initialization functions
      initializeLineChart();
      initializePieChart();

      // Function to update charts when window is resized
      function updateCharts() {
        if (window.myLineChart && window.myPieChart) {
          window.myLineChart.update();
          window.myPieChart.update();
        }
      }

      // Add event listener for window resize event
      window.addEventListener('resize', updateCharts);
    });
  </script>
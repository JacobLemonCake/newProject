<!-- first -->
<?php
session_start();

// ======== DATABASE CONNECTION ========
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "inventory_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ======== DASHBOARD STATS ========
$totalSales = $totalOrders = $totalProducts = $totalUsers = 0;

// Total sales
$salesQuery = $conn->query("SELECT SUM(total) AS total_sales FROM orders");
$totalSales = $salesQuery && $salesQuery->num_rows ? ($salesQuery->fetch_assoc()['total_sales'] ?? 0) : 0;

// Total orders
$orderQuery = $conn->query("SELECT COUNT(order_id) AS total_orders FROM orders");
$totalOrders = $orderQuery && $orderQuery->num_rows ? $orderQuery->fetch_assoc()['total_orders'] : 0;

// Total products
$productQuery = $conn->query("SELECT COUNT(id) AS total_products FROM products");
$totalProducts = $productQuery && $productQuery->num_rows ? $productQuery->fetch_assoc()['total_products'] : 0;

// Total users
$userQuery = $conn->query("SELECT COUNT(users_id) AS total_users FROM ooplogin.users");
$totalUsers = $userQuery && $userQuery->num_rows ? $userQuery->fetch_assoc()['total_users'] : 0;

// ======== SALES DATA FOR CHART ========
$startDate = $_GET['start_date'] ?? date('Y-m-01');
$endDate = $_GET['end_date'] ?? date('Y-m-t');

$salesDataQuery = $conn->prepare("
    SELECT DATE(order_date) AS date, SUM(total) AS daily_sales 
    FROM orders 
    WHERE order_date BETWEEN ? AND ?
    GROUP BY DATE(order_date)
    ORDER BY DATE(order_date)
");
$salesDataQuery->bind_param("ss", $startDate, $endDate);
$salesDataQuery->execute();
$salesDataResult = $salesDataQuery->get_result();

$salesDates = [];
$salesAmounts = [];
while ($row = $salesDataResult->fetch_assoc()) {
    $salesDates[] = $row['date'];
    $salesAmounts[] = $row['daily_sales'];
}

// ======== TOP 10 MOST PURCHASED PRODUCTS ========
$topProductsQuery = $conn->query("
    SELECT product_name, SUM(quantity) AS total_sold
    FROM order_items
    GROUP BY product_id
    ORDER BY total_sold DESC
    LIMIT 10
");

$topProductNames = [];
$topProductSales = [];
while ($row = $topProductsQuery->fetch_assoc()) {
    $topProductNames[] = $row['product_name'];
    $topProductSales[] = $row['total_sold'];
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link rel="stylesheet" media="screen and (min-width:300px)" href="../Websites/Mobile.css">
    <link rel="stylesheet" media="screen and (min-width:1024px)" href="../Websites/Laptop.css">
    <title>Admin Page</title>
    <style>
    .header-container {
        position: fixed;
        z-index: 10;
    }
    body {
        background-color: #F5F5F5;
    }
    </style>
</head>
<body>
<div class="main-container-admin">
    <?php include '../Websites/navbar.php'; ?>

        <div class="admin-container">
            <?php include '../Websites/sideNavbarAdmin.php'; ?>

           <!--  third -->
            <div class="admin-body-container">
                <div class="admin-body-dash">
                    <h1>Dashboard</h1>

                    <!-- SUMMARY BOXES -->
                    <div class="container-products-dash">
                        <div class="total-sales">
                            <h1>₱<?= number_format($totalSales) ?></h1>
                            <p>Sales</p>
                            <img class="pesos-icon" src="../Images/pesos-icon.png" alt="">
                        </div>
                        <div class="total-orders">
                            <h1><?= $totalOrders ?></h1>
                            <p>Orders</p>
                            <img src="../Images/order-icon.png" alt="">
                        </div>
                        <div class="total-products">
                            <h1><?= $totalProducts ?></h1>
                            <p>Products</p>
                            <img src="../Images/Shopping-cart-icon-admin.png" alt="">
                        </div>
                        <div class="total-users">
                            <h1><?= $totalUsers ?></h1>
                            <p>Users</p>
                            <img src="../Images/Users-icon.png" alt="">
                        </div>
                    </div>

                    <!-- SALES CHART -->
                    <div class="chart-container">
                        <form method="GET" style="margin-bottom: 15px;">
                            <label>From:</label>
                            <input type="date" name="start_date" value="<?= htmlspecialchars($startDate) ?>">
                            <label>To:</label>
                            <input type="date" name="end_date" value="<?= htmlspecialchars($endDate) ?>">
                            <button type="submit">Filter</button>
                        </form>
                        <canvas id="salesChart"></canvas>
                    </div>

                    <!-- TOP PRODUCTS CHART -->
                    <div class="top-products-container" style="margin-top: 40px;">
                        <h2>Top 10 Most Purchased Products</h2>
                        <?php if (!empty($topProductNames)): ?>
                            <canvas id="topProductsChart"></canvas>
                        <?php else: ?>
                            <p>No product sales data yet.</p>
                        <?php endif; ?>
                    </div>
                    <button class="dl-pdf" id="downloadPDF" style="margin-bottom: 15px;">📄 Download Charts as PDF</button>
                </div>
            </div>
        </div>
</div>

<!-- CHART.JS SCRIPT -->
<!-- CHART.JS -->
<!-- Chart.js already included -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- jsPDF + html2canvas for PDF export -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<script>
// SALES CHART
const salesCtx = document.getElementById('salesChart');
const salesChart = new Chart(salesCtx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($salesDates) ?>,
        datasets: [{
            label: 'Daily Sales (₱)',
            data: <?= json_encode($salesAmounts) ?>,
            backgroundColor: 'rgba(54, 162, 235, 0.6)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    },
    options: { scales: { y: { beginAtZero: true } } }
});

// TOP PRODUCTS CHART
<?php if (!empty($topProductNames)): ?>
const topCtx = document.getElementById('topProductsChart');
const topChart = new Chart(topCtx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($topProductNames) ?>,
        datasets: [{
            label: 'Total Units Sold',
            data: <?= json_encode($topProductSales) ?>,
            backgroundColor: 'rgba(255, 99, 132, 0.6)',
            borderColor: 'rgba(255, 99, 132, 1)',
            borderWidth: 1
        }]
    },
    options: {
        indexAxis: 'y',
        scales: { x: { beginAtZero: true } },
        plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: ctx => ` ${ctx.raw} sold` } }
        }
    }
});
<?php endif; ?>

// ✅ PDF EXPORT FUNCTION
document.getElementById('downloadPDF').addEventListener('click', async () => {
    const { jsPDF } = window.jspdf;
    const pdf = new jsPDF('p', 'mm', 'a4');
    const charts = [];

    const salesCanvas = document.getElementById('salesChart');
    const topCanvas = document.getElementById('topProductsChart');

    // Convert each chart to image
    const salesImg = await html2canvas(salesCanvas).then(c => c.toDataURL('image/png'));
    charts.push({ img: salesImg, title: 'Sales Chart' });

    if (topCanvas) {
        const topImg = await html2canvas(topCanvas).then(c => c.toDataURL('image/png'));
        charts.push({ img: topImg, title: 'Top Products Chart' });
    }

    // Add each chart to PDF
    let yPos = 10;
    charts.forEach((chart, index) => {
        pdf.setFontSize(16);
        pdf.text(chart.title, 10, yPos);
        pdf.addImage(chart.img, 'PNG', 10, yPos + 5, 190, 100);
        yPos += 115;
        if (index < charts.length - 1) pdf.addPage();
    });

    pdf.save('dashboard-charts.pdf');
});
</script>
<!-- // dsadsadasd -->

</body>
</html>
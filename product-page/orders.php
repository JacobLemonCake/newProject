<?php
session_start();
/* 111 */
/* 22 */
// ======== DATABASE CONNECTION ========
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "inventory_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ======== DATE FILTER ========
$dateFilter = isset($_GET['date']) ? $_GET['date'] : '';

// ======== FETCH ORDERS ========
if ($dateFilter) {
    $ordersQuery = $conn->prepare("SELECT * FROM orders WHERE DATE(order_date) = ?");
    $ordersQuery->bind_param("s", $dateFilter);
} else {
    $ordersQuery = $conn->prepare("SELECT * FROM orders ORDER BY order_date DESC");
}

$ordersQuery->execute();
$ordersResult = $ordersQuery->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>
    <link rel="stylesheet" media="screen and (min-width:300px)" href="../Websites/Mobile.css">
    <link rel="stylesheet" media="screen and (min-width:1024px)" href="../Websites/Laptop.css">
    <title>Admin Page</title>
    <style>
        body {
            background-color: #F5F5F5;
        }
        .header-container {
            position: fixed;
            z-index: 10;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
        }
        th, td {
            border: 0.1em solid #ddd;
            padding: 0.7em;
            text-align: center;
        }
        th { background: #f0f0f0; }
    </style>
    <title>Inventory System</title>
</head>
<body>
<div class="main-container-admin">
    <?php include '../Websites/navbar.php'; ?>

        <div class="admin-container">
            <?php include '../Websites/sideNavbarAdmin.php'; ?>

            <div class="admin-body-container">
                <div class="admin-body" style="width: 90%;">
                    <h1>Orders</h1>

                    <!-- first -->
                    <!-- second -->
                    <!-- third -->
                    <div class="container-products-1">
                        <div class="top-bar">
                            <form method="GET" class="search-form">
                                <label for="date">Filter by Date:</label>
                                <input type="date" id="date" name="date" value="<?= htmlspecialchars($dateFilter) ?>">
                                <button class="filter-btn" type="submit">Filter</button>
                                <a href="orders.php"><button class="clear-btn" type="button">Clear</button></a>
                            </form>
                        </div>

                        <table class="orders-table">
                            <tr>
                                <th>id order</th>
                                <th>Products</th>
                                <th>Name</th>
                                <th>Phone number</th>
                                <th>Adress</th>
                                <th>Date</th>
                                <th>Payment method</th>
                                <th>Notes</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>

                            <!-- first -->
                            <?php if ($ordersResult->num_rows > 0): ?>
                                <?php while ($order = $ordersResult->fetch_assoc()): ?>
                                    <?php
                                    // Fetch items for this order
                                    $itemsQuery = $conn->prepare("
                                        SELECT product_name, quantity 
                                        FROM inventory_db.order_items 
                                        WHERE order_id = ?
                                    ");
                                    $itemsQuery->bind_param("i", $order['order_id']);
                                    $itemsQuery->execute();
                                    $itemsResult = $itemsQuery->get_result();

                                    $productList = [];
                                    while ($item = $itemsResult->fetch_assoc()) {
                                        $productList[] = "{$item['quantity']}× {$item['product_name']}";
                                    }
                                    $itemsQuery->close();

                                    $notes = trim($order['notes']);
                                    $hasNotes = !empty($notes);
                                    ?>

                                    <tr class="<?= htmlspecialchars($order['status']) ?>">
                                        <td><?= $order['order_id'] ?></td>
                                        <td><?= implode(", ", $productList) ?></td>
                                        <td><?= htmlspecialchars($order['user_fname'] . " " . $order['user_lname']) ?></td>
                                        <td><?= htmlspecialchars($order['phone']) ?></td>
                                        <td><?= htmlspecialchars($order['address']) ?></td>
                                        <td><?= date("M d, Y h:i A", strtotime($order['order_date'])) ?></td>
                                        <td>
                                            <span class="<?= 
                                                $order['payment_method'] === 'Cash' 
                                                    ? 'cash-method' 
                                                    : ($order['payment_method'] === 'Pick Up' ? 'pickup-method' : '') 
                                            ?>">
                                                <?= $order['payment_method'] === 'Cash' 
                                                    ? 'Cash on Delivery' 
                                                    : htmlspecialchars($order['payment_method']) 
                                                ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($hasNotes): ?>
                                                <button type="button" onclick="toggleNotes(this)">Show Notes</button>
                                                <div class="notes-content" style="display:none; margin-top:5px;">
                                                    <?= nl2br(htmlspecialchars($notes)) ?>
                                                </div>
                                            <?php else: ?>
                                                <em>No notes</em>
                                            <?php endif; ?>
                                        </td>
                                        <td>₱<?= number_format($order['total'], 2) ?></td>
                                        <td>
                                            <form method="POST" action="update_status.php" class="status-form">
                                                <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                                                <select name="status" 
                                                    data-current="<?= htmlspecialchars($order['status']) ?>" 
                                                    onchange="confirmStatusChange(this)"
                                                    <?= ($order['status'] == 'Completed' || $order['status'] == 'Canceled') ? 'disabled' : '' ?>>
                                                    <option class="p-option" value="Pending" <?= ($order['status'] == 'Pending') ? 'selected' : '' ?>>Pending</option>
                                                    <option class="r-option" value="Ready" <?= ($order['status'] == 'Ready') ? 'selected' : '' ?>>Ready</option>
                                                    <?php if ($order['payment_method'] !== 'Pick Up'): ?>
                                                        <!-- Only show Delivering if NOT Pick Up -->
                                                        <option class="d-option" value="Delivering" <?= ($order['status'] == 'Delivering') ? 'selected' : '' ?>>Delivering</option>
                                                    <?php endif; ?>
                                                    <option class="co-option" value="Completed" <?= ($order['status'] == 'Completed') ? 'selected' : '' ?>>Completed</option>
                                                    <option class="ca-option" value="Canceled" <?= ($order['status'] == 'Canceled') ? 'selected' : '' ?>>Canceled</option>
                                                </select>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="10">No orders found.</td></tr>
                            <?php endif; ?>
                        </table>

                        <button class="dl-pdf" onclick="downloadPDF()">
                            <i class="bi bi-file-earmark-pdf"></i> Download PDF
                        </button>
                    </div>
                </div>
            </div>
        </div>
</div>

</body>
</html>

<script>
function toggleNotes(button) {
    const notesDiv = button.nextElementSibling;
    if (notesDiv.style.display === "none") {
        notesDiv.style.display = "block";
        button.textContent = "Hide Notes";
    } else {
        notesDiv.style.display = "none";
        button.textContent = "Show Notes";
    }
}


function confirmStatusChange(selectElement) {
    // Remove previous status classes
    selectElement.classList.remove('p-option', 'r-option', 'd-option', 'co-option', 'ca-option');

    // Add the class of the newly selected option
    const selectedOption = selectElement.options[selectElement.selectedIndex];
    const optionClass = selectedOption.className; // e.g. "p-option"
    if (optionClass) {
        selectElement.classList.add(optionClass);
    }
    applyStatusClass(selectElement);




    const newStatus = selectElement.value;
    const currentStatus = selectElement.getAttribute("data-current");

    // Ask confirmation for certain statuses
    if (newStatus === "Completed") {
        if (!confirm("Are you sure you want to mark this order as COMPLETED?")) {
            selectElement.value = currentStatus;
            return;
        }
    }

    if (newStatus === "Canceled") {
        if (!confirm("Are you sure you want to CANCEL this order? This cannot be undone.")) {
            selectElement.value = currentStatus;
            return;
        }
    }

    // Submit if confirmed
    selectElement.form.submit();
}



async function downloadPDF() {
    const { jsPDF } = window.jspdf;
    const pdf = new jsPDF("l", "pt", "a4");

    const table = document.querySelector("table");

    // Convert table to canvas
    const canvas = await html2canvas(table, {
        scale: 2,
        useCORS: true
    });

    const imgData = canvas.toDataURL("image/png");

    // Margins (in points)
    const marginLeft = 20;
    const marginTop = 20;
    const marginRight = 20;
    const marginBottom = 20;

    const pageWidth = pdf.internal.pageSize.getWidth();
    const pageHeight = pdf.internal.pageSize.getHeight();

    const usableWidth = pageWidth - marginLeft - marginRight;
    const usableHeight = pageHeight - marginTop - marginBottom;

    const imgWidth = usableWidth;
    const imgHeight = (canvas.height * imgWidth) / canvas.width;

    let heightLeft = imgHeight;
    let position = marginTop;

    // FIRST PAGE
    pdf.addImage(imgData, "PNG", marginLeft, position, imgWidth, imgHeight);
    heightLeft -= usableHeight;

    // MULTIPLE PAGES
    while (heightLeft > 0) {
        pdf.addPage();
        position = marginTop - (imgHeight - heightLeft);
        pdf.addImage(imgData, "PNG", marginLeft, position, imgWidth, imgHeight);
        heightLeft -= usableHeight;
    }

    pdf.save("orders.pdf");
}






function applyStatusClass(select) {
    const form = select.closest('.status-form');

    // List of all possible classes
    const classes = ['p-option', 'r-option', 'd-option', 'co-option', 'ca-option'];

    // Remove old classes
    select.classList.remove(...classes);
    form.classList.remove(...classes);

    // Add new class based on selected option
    const selectedClass = select.options[select.selectedIndex].className;
    if (selectedClass) {
        select.classList.add(selectedClass);
        form.classList.add(selectedClass);
    }
}

// Apply correct class on page load
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".status-form select[name='status']").forEach(select => {
        applyStatusClass(select);
    });
});

</script>

<?php
$conn->close();
?>
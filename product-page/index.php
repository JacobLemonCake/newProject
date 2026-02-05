<?php
include 'db.php';

// --- Pagination Setup ---
$limit = 10; // number of products per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// --- Search Setup ---
$search = isset($_GET['search']) ? trim($_GET['search']) : "";

// Count total products (for pagination)
if ($search) {
    $countQuery = $conn->prepare("SELECT COUNT(*) AS total FROM products WHERE name LIKE ?");
    $searchTerm = "%$search%";
    $countQuery->bind_param("s", $searchTerm);
} else {
    $countQuery = $conn->prepare("SELECT COUNT(*) AS total FROM products");
}
$countQuery->execute();
$totalResult = $countQuery->get_result()->fetch_assoc();
$totalProducts = $totalResult['total'];
$totalPages = ceil($totalProducts / $limit);

// --- Fetch products for current page ---
if ($search) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE name LIKE ? ORDER BY id DESC LIMIT ? OFFSET ?");
    $stmt->bind_param("sii", $searchTerm, $limit, $offset);
} else {
    $stmt = $conn->prepare("SELECT * FROM products ORDER BY id DESC LIMIT ? OFFSET ?");
    $stmt->bind_param("ii", $limit, $offset);
}
$stmt->execute();
$result = $stmt->get_result();
session_start();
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
        .actions a {
            padding: 0.4em 0.6em;
            text-decoration: none;
            color: #fff;
            border-radius: 0.3em;
            margin: 0 0.2em;
        }
        .edit { background: #FFA500; }
        .delete { background: #ff0000; }
        .pagination {
            text-align: center;
            margin-top: 1.2em;
        }
        .pagination a {
            padding: 0.6em 0.8em;
            border: 0.1em solid #ccc;
            margin: 0 0.2em;
            text-decoration: none;
            color: #333;
            border-radius: 0.3em;
        }
        .pagination a.active {
            background: #007bff;
            color: white;
        }
    </style>
    <title>Inventory System</title>
</head>
<body>
<div class="main-container-admin">
    <?php include '../Websites/navbar.php'; ?>

        <div class="admin-container">
            <?php include '../Websites/sideNavbarAdmin.php'; ?>

            <div class="admin-body-container-1">
                <div class="admin-body-1">
                    <h1>Inventory System</h1>

                    <div class="container-products">
                        <div class="top-bar">
                            <a href="add_product.php" class="add-button">+ Add Product</a>

                            <form class="search-form" method="GET" action="index.php">
                                <input type="text" name="search" placeholder="Search product..." value="<?= htmlspecialchars($search) ?>">
                                <button type="submit">Search</button>
                            </form>
                        </div>

                        <table class="products-table">
                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Price (₱)</th>
                                <th>Quantity</th>
                                <th>Actions</th>
                            </tr>

                            <?php if ($result->num_rows > 0): ?>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $row['id'] ?></td>
                                        <td><img class="uploaded-img" src="uploads/<?= htmlspecialchars($row['image']) ?>" alt=""></td>
                                        <td><?= htmlspecialchars($row['name']) ?></td>
                                        <td><?= number_format($row['price'], 2) ?></td>
                                        <td><?= $row['quantity'] ?></td>
                                        <td class="actions">
                                            <a href="update_stock.php?id=<?= $row['id'] ?>" class="edit">Edit</a>
                                            <a href="delete_product.php?id=<?= $row['id'] ?>" class="delete" onclick="return confirm('Delete this product?')">Delete</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="6">No products found.</td></tr>
                            <?php endif; ?>
                        </table>

                        <!-- page number -->
                        <div class="pagination">
                            <?php if ($page > 1): ?>
                                <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>">« Prev</a>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>" class="<?= ($page == $i) ? 'active' : '' ?>"><?= $i ?></a>
                            <?php endfor; ?>

                            <?php if ($page < $totalPages): ?>
                                <a href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>">Next »</a>
                            <?php endif; ?>
                        </div>

                        <button class="dl-pdf" onclick="downloadInventoryPDF()">
                            <i class="bi bi-file-earmark-pdf"></i> Download PDF
                        </button>
                    </div>
                </div>
            </div>
        </div>
</div>




<script>
async function downloadInventoryPDF() {
    const { jsPDF } = window.jspdf;

    const pdf = new jsPDF("l", "pt", "a4");

    const table = document.querySelector("table");

    const canvas = await html2canvas(table, {
        scale: 2,
        useCORS: true
    });

    const imgData = canvas.toDataURL("image/png");

    // Define margins (in points)
    const marginLeft = 20;
    const marginTop = 20;
    const marginRight = 20;
    const marginBottom = 20;

    const pageWidth = pdf.internal.pageSize.getWidth();
    const pageHeight = pdf.internal.pageSize.getHeight();

    // Calculate usable page size
    const usableWidth = pageWidth - marginLeft - marginRight;
    const usableHeight = pageHeight - marginTop - marginBottom;

    // Scale image to fit width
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

    pdf.save("inventory.pdf");
}
</script>

</body>
</html>
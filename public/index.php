<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';

$page_title = 'Laboratorium InLET';

$database = new Database();
$db = $database->getConnection();

// 1. Research (Products + Equipments)
$sql_research = "(SELECT 'Product' AS type, product_name AS name, description, image_name, product_link AS link FROM products ORDER BY release_date DESC LIMIT 6)
                UNION ALL
                (SELECT 'Equipment' AS type, equipment_name AS name, description, image_name, NULL AS link FROM equipments ORDER BY manufacture_year DESC LIMIT 6)";
$stmt = $db->prepare($sql_research);
$stmt->execute();
$research_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 2. Pillars
$stmt = $db->query("SELECT * FROM pilar ORDER BY id");
$pillars = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 3. Partners
$stmt = $db->query("SELECT * FROM partner ORDER BY id");
$partners = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 4. News
$stmt = $db->query("SELECT * FROM news WHERE is_publish = TRUE ORDER BY publish_date DESC LIMIT 3");
$news_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 5. Staff (PENTING: Kita butuh data ini untuk slider)
$stmt = $db->query("SELECT * FROM staff ORDER BY id ASC");
$staffs = $stmt->fetchAll(PDO::FETCH_ASSOC);
$total_staff = count($staffs); // Hitung jumlah untuk JS 

// 6. Projects (Work In Progress) - Tambahkan ini
$sql_wip = "SELECT id, project_title, category, start_date, short_description 
            FROM projects 
            WHERE is_present = TRUE 
            ORDER BY start_date DESC";
$stmt = $db->prepare($sql_wip);
$stmt->execute();
$projects_wip = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="<?php echo BASE_URL; ?>assets/logo/logo.svg">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    
    <?php include __DIR__ . '/content.php'; ?>
    
    <?php include __DIR__ . '/../includes/contactUs.php'; ?>
    
    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script>
        const totalStaff = <?php echo $total_staff; ?>;
    </script>

    <script src="<?php echo BASE_URL; ?>assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/js/main.js"></script>
</body>
</html>
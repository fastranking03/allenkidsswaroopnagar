<?php
$page = "dyanmic-page";
include_once "proxy/api.php";
include_once "proxy/apis.php";
require_once "layouts/layout-function.php"; 

$pageSlug = $_GET['page'] ?? 'home';
$pageSlug = preg_replace('/\.php$/i', '', $pageSlug); // remove .php
$pageSlug = trim($pageSlug, '/'); // remove trailing slashes

$pageApiUrl = "https://genericcms-ms.fastranking.cloud/api/pages/$pageSlug";
$pageResponse = @file_get_contents($pageApiUrl);
$pageData = json_decode($pageResponse, true);
// print_r($pageData);
// echo  $pageSlug;
 
?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageData['data']['title'] ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageData['data']['meta_description']) ?>">
    <meta name="keywords" content="<?= htmlspecialchars($pageData['data']['meta_keywords']) ?>">
    <?php include "includes/head.php" ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />

</head>

<body>
    <!-- Header -->
    <?php include "includes/header.php"; ?>
    <!-- End -->

    <!-- Main Content -->
    <main>
        
       <?php
        // Render all sections dynamically
         renderDynamicSections($pageData, $api_url);
        ?>
        <!--==== Footer ====-->
        <?php include "includes/footer.php" ?>
        <!-- End -->
    </main>
    <!-- End -->

    <!-- Scripts -->
    <?php include "includes/foot.php" ?>
    <script src="assets/js/kids.js" async></script>
 
</body>

</html>
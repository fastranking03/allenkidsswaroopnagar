<?php
require_once "proxy/apis.php"; 
require_once "layouts/layout-function.php"; 
$pageData = $curriculumData;
 
?>
<html lang="en">
<head>
    <title><?= $pageData['data']['title'] ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageData['data']['meta_description']) ?>">
    <meta name="keywords" content="<?= htmlspecialchars($pageData['data']['meta_keywords']) ?>">
    <?php include "includes/head.php" ?>
</head>
<body>
    <?php include "includes/header.php"; ?>

    <main>
        <section class="about-brudcrumb ...">...</section>

        <?php
        // Render all sections dynamically
         renderDynamicSections($pageData, $api_url);
        ?>
    </main>

    <?php include "includes/footer.php" ?>
        <!--==== Scripts ====-->
    <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
    <script src="assets/js/kids.js" async></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
    AOS.init();
    </script>
</body>
</html>

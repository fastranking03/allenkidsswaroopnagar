<?php
include_once "proxy/apis.php";
require_once "layouts/layout-function.php"; 

$pageSlug = $_GET['page'] ?? 'home';
$pageSlug = preg_replace('/\.php$/i', '', $pageSlug); // remove .php
$pageSlug = trim($pageSlug, '/'); // remove trailing slashes

$pageApiUrl = "https://allenkids.allenhouseschools.com/api/pages/$pageSlug";
$pageResponse = @file_get_contents($pageApiUrl);
$pageData2 = json_decode($pageResponse, true);
$heading = $pageData2['data']['sections'][0]['content_heading'] ?? '';
 
?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageData2['data']['title'] ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageData2['data']['meta_description']) ?>">
    <meta name="keywords" content="<?= htmlspecialchars($pageData2['data']['meta_keywords']) ?>">
    <?php include "includes/head.php" ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />

</head>

<body>
    <!-- Header -->
    <?php include "includes/header.php"; ?>
    <!-- End -->

    <!-- Main Content -->
    <main>
         <section class="about-brudcrumb md:h-[300px] bg-program-cover relative">
            <div class="text-center md:py-28 py-10 relative z-10">
                <h1 class="text-[42px] font-[400] text-white"><?= $pageData2['data']['title'] ?></h1>
             </div>
        </section>
       <?php
        // Render all sections dynamically
         renderDynamicSections($pageData2, $api_url);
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
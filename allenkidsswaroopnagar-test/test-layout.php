<?php
$page =  "beyond-curriculam.php";
require_once "proxy/api.php";
require_once "proxy/apis.php";
$section_count = count($curriculumData['data']['sections']);
require_once "layouts/json-api.php";
// echo "<pre/>";
//  print_r($pageData['data']);
// echo "<pre/>";

$section_type = [
    1 => "layout_one",
    2 => "layout_two",
    3 => "layout_three",
    4 => "layout_four",
    5 => "layout_five",
    6 => "layout_six",
    7 => "layout_seven",
    8 => "layout_eight",
    9 => "layout_nine",
    10 => "layout_ten",
];

?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $curriculumData['data']['title'] ?></title>
    <meta name="description" content="<?= htmlspecialchars($curriculumData['data']['meta_description']) ?>">
    <meta name="keywords" content="<?= htmlspecialchars($curriculumData['data']['meta_keywords']) ?>">
    <?php include "includes/head.php" ?>
</head>

<body>
    <!--==== Header ====-->
    <?php include "includes/header.php"; ?>

    <!--==== End ====-->

    <!--==== Main Content ====-->
    <main>
        <!--==== Bradcrumb ====-->
        <section class="about-brudcrumb md:h-[350px] bg-program-cover relative">
            <div class="text-center md:py-28 py-10 relative z-10">
                <h1 class="md:text-[42px] text-[28px] font-[400] text-white">Test Layout</h1>
                <ul class="flex items-center gap-3 justify-center">
                    <li><a href="/" class="text-white flex items-center gap-2 md:text-[16px] text-[13px] sm:text-[16px] text-[12px]">Home </a></li>
                    <li><svg xmlns="http://www.w3.org/2000/svg" width="12" height="24" viewBox="0 0 12 24">
                            <defs>
                                <path id="weuiArrowOutlined0" fill="#FAB319"
                                    d="m7.588 12.43l-1.061 1.06L.748 7.713a.996.996 0 0 1 0-1.413L6.527.52l1.06 1.06l-5.424 5.425z" />
                            </defs>
                            <use fill-rule="evenodd" href="#weuiArrowOutlined0" transform="rotate(-180 5.02 9.505)" />
                        </svg></li>
                    <li><a href="" class="text-[#FAB319] md:text-[16px] text-[13px] sm:text-[16px] text-[12px]">Test Layout</a></li>
                </ul>
            </div>
        </section>
        <!--==== End ====-->

        <!-- Layout New -->
        <?= include "layouts/layout_one.php" ?>

        
        <!-- Footer -->
        <?php include "includes/footer.php" ?>
        <!-- End -->
    </main>
    <!-- End -->

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
    <script src="assets/js/kids.js" async></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>

</body>

</html>
<?php
$page =  "beyond-curriculam.php";
require_once "proxy/api.php";
require_once "proxy/apis.php";
$section_count = count($curriculumData['data']['sections']);
require_once "layouts/json-api.php";
// echo "<pre/>";
//  print_r($curriculumData);
// echo "<pre/>";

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

        <?php
        foreach (array_slice($curriculumData['data']['sections'], 8) as $data) {
            $layoutId = $data['section_layout_id'] ?? null;
            $section_type = $data['section_type'] ?? null;
        ?>
            <?php if ($layoutId === "1") { ?>
                <!--==== Layout 1 Start ====-->
                <section class="md:mt-20 mt-10">
                    <div class="comman-container">

                        <?php
                        if ($layoutId === "1" &&  $section_type === "content") {
                        ?>
                            <div>
                                <div class="text-center mb-5">
                                    <?= $data['content_heading'] ?? "" ?>
                                    <?= $data['content'] ?? "" ?>
                                </div>
                                <!-- Content Start -->
                                <div class="md:grid grid-cols-2 gap-10   items-center justify-between gap-6">
                                    <?php if (!empty($data['columns'])): ?>
                                        <?php foreach ($data['columns'] as $column): ?>
                                            <div class="w-full">
                                                <?php if ($column['content_type'] === 'image' && !empty($column['image_path'])): ?>
                                                    <div data-aos="zoom-in-right" data-aos-duration="1000" class="aos-init aos-animate mb-6 mt-6">
                                                        <img
                                                            src="<?= htmlspecialchars($column['image_path']); ?>"
                                                            alt="<?= htmlspecialchars($column['image_alt'] ?? 'section-image'); ?>"
                                                            class="w-[100%] rounded-xl">
                                                    </div>
                                                <?php elseif ($column['content_type'] === 'text' && !empty($column['content'])): ?>
                                                    <div class="text-content" data-aos="fade-up" data-aos-duration="1000">
                                                        <?= $column['content']; ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>

                        <?php } elseif ($layoutId === "1" &&  $section_type === "carousel") { ?>
                            <!-- END -->
                            <!-- Carousel Start -->
                            <div>
                                <div class="text-center mb-5">
                                    <?= $data['content_heading'] ?? "" ?>
                                    <?= $data['content'] ?? "" ?>
                                </div>
                                <div class="swiper carousel2 mt-10">
                                    <div class="swiper-wrapper">
                                        <?php foreach ($data['resolved_content']['items'] as $items) { ?>
                                            <div class="swiper-slide">
                                                <div class="p-2 rounded-[30px] border-[1px] border-[#C7C7C7]">
                                                    <img src="<?= $api_url ?>/<?= $items['image_url'] ?? '' ?>" class="w-[100%] rounded-[20px]"
                                                        alt="Taekwondo" />
                                                    <div class="p-4 md:h-[185px] h-[190px]">
                                                        <h2 class="text-[22px] text-[#2C4073]"><?= $items['title'] ?? '' ?></h2>
                                                        <p class="text-[18px] text-[#70747F] mt-2"><?= $items['description'] ?? '' ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    </div>
                                 </div>
                            </div>
                            <!-- End -->
                        <?php } ?>
                    </div>
                </section>
                <!--==== End ====-->
            <!--==== Layout 2 Start ====-->
            <?php } elseif ($layoutId === "2") { ?>
                 <section class="core-value-bg  md:py-20 py-8 relative  bg-cover bg-center mt-10" style="background-size: cover;">
                    <div class="absolute left-0 top-40 animate-left-to-right">
                        <img src="assets/images/leaf.png" class="md:w-[100%] w-[80px]" alt="Leaf">
                    </div>
                    <div class="absolute right-0 translate-y-40 translate-x-[-30px] animate-scale-loop">
                        <img src="assets/images/start.png" class="md:w-[100%] w-[80px]" alt="Star">
                    </div>
                    <div class="absolute left-0 bottom-0 animate-scale-loop">
                        <img src="assets/images/white-rainbow.png" class="md:w-[100%] w-[80px]" alt="White Rainbow">
                    </div>
                    <div class="absolute right-5 z-100 bottom-0 animate-scale-loop">
                        <img src="assets/images/bullets-circle.png" class="md:w-[100%] w-[80px]" alt="Bullet Rainbow">
                    </div>
                    <div class="2xl:w-[1500px] xl:w-[1280px] lg:w-[1080px] sm:mx-auto mx-4">
                        <?php
                        if ($layoutId === "2" &&  $section_type === "content") {
                        ?>
                            <!-- Content Start -->
                            <div>
                                <div class="text-center mb-5">
                                    <?= $data['content_heading'] ?? "" ?>
                                    <?= $data['content'] ?? "" ?>
                                </div>
                                <div class="md:flex gap-12">
                                    <div class="md:w-[50%]">
                                        <div class="mt-5">
                                            <div data-aos="zoom-in-right" data-aos-duration="1000" class="aos-init aos-animate">
                                                <?php
                                                $imagePath = '';
                                                if (!empty($data['columns'][0]['image_path'])) {
                                                    $imagePath = $data['columns'][0]['image_path'];
                                                } elseif (!empty($data['columns'][1]['image_path'])) {
                                                    $imagePath = $data['columns'][1]['image_path'];
                                                }
                                                ?>
                                                <?php if (!empty($imagePath)): ?>
                                                    <div data-aos="zoom-in-right" data-aos-duration="1000" class="aos-init aos-animate">
                                                        <img src="<?= $imagePath; ?>" class="w-[100%]" alt="section-image">
                                                    </div>
                                                <?php endif; ?>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="md:w-[50%] md:mt-0 mt-10">
                                        <?php
                                        $content = '';
                                        if (!empty($data['columns'][0]['content'])) {
                                            $content = $data['columns'][0]['content'];
                                        } elseif (!empty($data['columns'][1]['content'])) {
                                            $content = $data['columns'][1]['content'];
                                        }
                                        ?>
                                        <?= $content ?? '' ?>
                                    </div>
                                </div>
                            </div>
                        <?php } elseif ($layoutId === "2" &&  $section_type === "carousel") { ?>
                            <!-- END -->
                            <!-- Carousel Start -->
                            <div>
                                <div class="text-center text-white md:pt-30">
                                    <h3 class="flex justify-center gap-3 text-[20px] font-[400]"><img src="assets/images/icon-arrow-02.png" alt=""> <?= $data['content_heading'] ?? "" ?> <img src="assets/images/icon-arrow-1.png" alt=""></h3>

                                </div>
                                <div class="swiper carousel2 mt-10">
                                    <div class="swiper-wrapper">
                                        <?php foreach ($data['resolved_content']['items'] as $items) { ?>
                                            <div class="swiper-slide">
                                                <div class="p-2 rounded-[30px] border-[1px] border-[#C7C7C7]">
                                                    <img src="<?= $api_url ?>/<?= $items['image_url'] ?? '' ?>" class="w-[100%] rounded-[20px]"
                                                        alt="Taekwondo" />
                                                    <div class="p-4 md:h-[185px] h-[190px]">
                                                        <h2 class="text-[22px] text-[#2C4073]"><?= $items['title'] ?? '' ?></h2>
                                                        <p class="text-[18px] text-[#70747F] mt-2"><?= $items['description'] ?? '' ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                            <!-- End -->
                        <?php } ?>

                    </div>
                </section>
            <!--==== End ====-->
            <!--==== Layout 3 Start ====-->
            <?php } elseif ($layoutId == "3") { ?>
                <section class="md:mt-20 md:mt-0 mt-8" style="background-image: url(assets/images/our-class/o-c-bg.png);">
                    <div class="comman-container-1050">
                        <?php
                        if ($layoutId == "3" &&  $section_type === "content") {
                        ?>
                            <!-- Content Start -->
                            <div class="md:flex gap-12">
                                <div class="md:w-[50%]">
                                    <div class="mt-5">
                                        <div data-aos="zoom-in-right" data-aos-duration="1000" class="aos-init aos-animate">
                                            <?php
                                            $imagePath = '';
                                            if (!empty($data['columns'][0]['image_path'])) {
                                                $imagePath = $data['columns'][0]['image_path'];
                                            } elseif (!empty($data['columns'][1]['image_path'])) {
                                                $imagePath = $data['columns'][1]['image_path'];
                                            }
                                            ?>
                                            <?php if (!empty($imagePath)): ?>
                                                <div data-aos="zoom-in-right" data-aos-duration="1000" class="aos-init aos-animate">
                                                    <img src="<?= $imagePath; ?>" class="w-[100%]" alt="section-image">
                                                </div>
                                            <?php endif; ?>

                                        </div>
                                    </div>
                                </div>
                                <div class="md:w-[50%] md:mt-0 mt-10">
                                    <?php
                                    $content = '';
                                    if (!empty($data['columns'][0]['content'])) {
                                        $content = $data['columns'][0]['content'];
                                    } elseif (!empty($data['columns'][1]['content'])) {
                                        $content = $data['columns'][1]['content'];
                                    }
                                    ?>
                                    <?= $content ?? '' ?>
                                </div>
                            </div>
                        <?php } elseif ($layoutId === "3" &&  $section_type === "carousel") { ?>
                            <!-- END -->
                            <!-- Carousel Start -->
                            <div>
                                <div class="swiper carousel2 mt-10">
                                    <div class="swiper-wrapper">
                                        <?php foreach ($data['resolved_content']['items'] as $items) { ?>
                                            <div class="swiper-slide">
                                                <div class="p-2 rounded-[30px] border-[1px] border-[#C7C7C7]">
                                                    <img src="<?= $api_url ?>/<?= $items['image_url'] ?? '' ?>" class="w-[100%] rounded-[20px]"
                                                        alt="Taekwondo" />
                                                    <div class="p-4 md:h-[185px] h-[190px]">
                                                        <h2 class="text-[22px] text-[#2C4073]"><?= $items['title'] ?? '' ?></h2>
                                                        <p class="text-[18px] text-[#70747F] mt-2"><?= $items['description'] ?? '' ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                            <!-- End -->
                        <?php } elseif ($layoutId === "3" &&  $section_type === "gallery") { ?>
                            <!-- Gallery Start -->
                            <div>
                                <div class="text-center mb-5">
                                    <?= $data['content_heading'] ?? "" ?>
                                    <?= $data['content'] ?? "" ?>
                                </div>
                                <div class="grid 2xl:grid-cols-3 xl:grid-cols-3 lg:grid-cols-2 md:grid-cols-2 grid-cols-1 gap-5 md:mt-10 mt-5">
                                    <?php foreach ($data['resolved_content']['media'] as $items) { ?>
                                        <div class="relative">
                                            <a data-fancybox="gallery78" data-src="<?= $data['media_url'] ?? "" ?>">
                                                <img src="<?= $items['media_url'] ?? "" ?>" class="w-[100%] md:h-[275px] h-[250px] object-cover rounded-[10px]">
                                            </a>
                                            <div class="absolute bottom-[30px] left-0 right-0 p-4 text-white rounded-b-[10px] relative z-10" style="background: #F69D48;">
                                                <div class="absolute top-[-51px] md:right-[20px] right-[5px]">
                                                    <div class="relative">
                                                        <img src="assets/images/gallery/g-red.webp" alt="Ribbon" class="md:w-[100px] w-[75px]">
                                                        <p class="absolute md:top-[28px] top-[22px] left-5 md:text-[19px] text-[15px] md:leading-[24px] leading-[18px] font-semibold text-center">
                                                            16 Sep <br> 2025 </p>
                                                    </div>
                                                </div>
                                                <div class="flex items-center gap-3 border-b-[1px] border-[#e7b78a] pb-[14px]">
                                                    <div class="md:text-[16px] text-[14px] font-[400]">
                                                        Category : <span class="font-[500]">Gallery</span>
                                                    </div>
                                                    <div class="md:text-[16px] text-[14px] font-[400]">
                                                        Total Photo(s) : <span class="font-[500]">1</span>
                                                    </div>
                                                </div>
                                                <div class="mt-3">
                                                    <h2 class="md:text-[24px] text-[22px] md:leading-7 leading-7">
                                                        <?= strip_tags($items['heading']) ?? "No Title" ?></h2>
                                                    <a href="gallery-detail.php?id=<?= urlencode($id) ?>" class="rounded-[20px] bg-[#F22F35] text-white w-[100%] block text-center h-[47px]  text-[17px] mt-[20px] transition-all hover:bg-[#c4171d] p-[10px]">
                                                        View More
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                            <!-- End -->
                        <?php } ?>
                    </div>
                </section>
            <!--==== End ====-->
            <!--==== Layout 4 Start ====-->
            <?php } elseif ($layoutId === "4") { ?>
                <div>
                    4
                </div>
            <!--==== End ====-->
            <?php } else { ?>
                <div>

                </div>
        <?php }
        } ?>

        <!-- Layout New -->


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
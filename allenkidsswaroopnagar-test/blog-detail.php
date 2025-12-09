<?php
$page = "blog-detail";
require_once "proxy/api.php";
require_once "proxy/apis.php";

$slug = $_GET['slug'] ?? null;
$blogData = fetchApiData("api/blogs/branch/4");
$selectedBlog = null;
$blogDate = null;

if (!empty($slug) && !empty($blogData['data'])) {
    foreach ($blogData['data'] as $blog) {
        if ($blog['slug'] === $slug) {
            $selectedBlog = $blog;
            $blogDate = $blog['date'] ?? null;
            break;
        }
    }
}
?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $selectedBlog ? htmlspecialchars($selectedBlog['meta_title']) : 'Blog Detail' ?> | Allen Kids SwaroopNagar</title>
    <meta name="description" content="<?= $selectedBlog ? htmlspecialchars($selectedBlog['meta_description']) : 'Blog Detail' ?>">
    <meta name="keywords" content="">
    <?php include "includes/head.php" ?>
</head>

<body>
    <!-- Header -->
    <?php include "includes/header.php"; ?>
    <!-- End -->

    <main>
        <!--==== Breadcrumb ====-->
        <section class="about-brudcrumb md:h-[350px] event-news-cover relative">
            <div class="text-center md:py-28 py-10 relative z-10">
                <h1 class="text-[42px] font-[400] text-[#2C4073]"><?= $selectedBlog ? htmlspecialchars($selectedBlog['blogdetails'][0]['title']) : 'Blog Detail' ?> </h1>
                <ul class="flex items-center gap-3 justify-center">
                    <li><a href="/" class="text-[#2C4073]">Home</a></li>
                    <li>›</li>
                    <li><a href="blogs.php" class="text-[#2C4073]">Blogs</a></li>
                    <li>›</li>
                    <li><span class="text-[#FF454A]"><?= $selectedBlog ? htmlspecialchars($selectedBlog['blogdetails'][0]['title']) : 'Blog Detail' ?></span></li>
                </ul>
            </div>
        </section>
        <!--==== End ====-->

        <section class="mt-10 mb-10">
            <div class="xl:w-[1280px] lg:w-[1080px] sm:mx-auto mx-4 px-2">
                <div class="md:flex gap-10 mt-5">
                    <div class="md:w-[100%]">
                        <div class="text-[#172B4D] text-[15px] tracking-[2px] mb-2">
                            CATEGORY: <?php
                                        $total = count($selectedBlog['categories']);
                                        foreach ($selectedBlog['categories'] as $index => $category):
                                        ?>
                                <strong class="capatilize"><?php echo htmlspecialchars($category['name']); ?><?php if ($index < $total - 1) echo ' ,'; ?></strong>
                            <?php endforeach; ?>
                        </div>
                        <div class="text-[#172B4D] text-[15px] mb-1">Published on <strong> <?= date("d F Y", strtotime($selectedBlog['date'])) ?></strong></div>
                        <div class="text-[#172B4D] text-[15px] mb-1">Tags:
                            <?php
                            $total = count($selectedBlog['tag']);
                            foreach ($selectedBlog['tag'] as $index => $tag): ?>
                                <strong><?php echo htmlspecialchars($tag['name']); ?><?php if ($index < $total - 1) echo ' ,'; ?></strong>
                            <?php endforeach; ?>
                        </div>
                        <?php if ($selectedBlog && !empty($selectedBlog['blogdetails'])) { ?>
                            <div>
                                <?php foreach ($selectedBlog['blogdetails'] as $detail) { ?>
                                    <div class="mb-10">
                                        <img src="https://genericcms-ms.fastranking.cloud/<?= htmlspecialchars($detail['image_url'] ?? $selectedBlog['image_url']) ?>"
                                            class="w-[100%] mb-4"
                                            alt="<?= htmlspecialchars($detail['image_alt_text'] ?? $selectedBlog['image_alt'] ?? 'Blog Image') ?>">

                                        <div class="mt-3">
                                            <div class="flex gap-5 items-center">
                                                <span class="text-[#A32CFF] flex items-center gap-1">
                                                    <?= $selectedBlog['date'] ? date("M d, Y", strtotime($selectedBlog['date'])) : '' ?>
                                                </span>
                                            </div>

                                            <h2 class="text-[#2B3C6B] text-[32px] md:leading-10 mt-3">
                                                <?= htmlspecialchars($detail['title'] ?? 'Untitled Blog') ?>
                                            </h2>

                                            <p class="w-[90%] text-[#70747F] text-[20px] mt-2">
                                                <?= $detail['description'] ?? 'No description available.' ?>
                                            </p>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        <?php } else { ?>
                            <p class="text-red-600 text-lg">No blog details found for this slug.</p>
                        <?php } ?>


                    </div>
                </div>
            </div>
        </section>

        <?php include "includes/legacy.php" ?>
        <?php include "includes/footer.php" ?>
    </main>
</body>

</html>
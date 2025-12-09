<?php 
$page = "event-detail";
require_once "proxy/api.php";
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $eventData = fetchApiData("api/galleries/events/branch/4");
    $gallery = null;

    foreach ($eventData['data'] as $data) {
        if ($data['id'] == $id) {
            $gallery = $data; // store whole event details, not just id
            break;
        }
    }
  }
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Allen Kids SwaroopNagar | <?php echo $gallery['heading'] ?? "" ?></title>
    <?php include "includes/head.php" ?>
</head>
<body>
    <!-- Header -->
    <?php include "includes/header.php"; ?>
    <!-- End -->

    <!-- Main Content -->
    <main>
        <!-- Bradcrumb -->
        <section class="about-brudcrumb md:h-[350px] bg-program-cover relative">
            <div class="text-center md:py-28 py-10 relative z-10">
                <h1 class="text-[42px] font-[400] text-white"><?php echo $gallery['heading'] ?? "" ?></h1>
                <ul class="flex items-center gap-3 justify-center">
                    <li><a href="/" class="text-white flex items-center gap-2 sm:text-[16px] text-[12px]">Home </a></li>
                    <li><svg xmlns="http://www.w3.org/2000/svg" width="12" height="24" viewBox="0 0 12 24">
                            <defs>
                                <path id="weuiArrowOutlined0" fill="#FAB319" d="m7.588 12.43l-1.061 1.06L.748 7.713a.996.996 0 0 1 0-1.413L6.527.52l1.06 1.06l-5.424 5.425z" />
                            </defs>
                            <use fill-rule="evenodd" href="#weuiArrowOutlined0" transform="rotate(-180 5.02 9.505)" />
                        </svg></li>
                    <li><a href="" class="text-[#fff]">Events</a></li>
                    <li><svg xmlns="http://www.w3.org/2000/svg" width="12" height="24" viewBox="0 0 12 24">
                            <defs>
                                <path id="weuiArrowOutlined0" fill="#FAB319" d="m7.588 12.43l-1.061 1.06L.748 7.713a.996.996 0 0 1 0-1.413L6.527.52l1.06 1.06l-5.424 5.425z" />
                            </defs>
                            <use fill-rule="evenodd" href="#weuiArrowOutlined0" transform="rotate(-180 5.02 9.505)" />
                        </svg></li>
                    <li><a href="" class="text-[#FAB319] sm:text-[16px] text-[12px]"><?php echo $gallery['heading'] ?? "" ?></a></li>
                </ul>
            </div>
        </section>
        <!-- End -->

        <!--==== START ====-->
        <section class="mt-10 mb-10">
            <div class="xl:w-[1280px] lg:w-[1080px] sm:mx-auto mx-4 px-2">
                 <div class="md:flex gap-10 mt-5">
                    <div class="md:w-[100%]">
                        <div>
                            <div>
                                <div class="mt-3 text-center">
                                    <h2 class="text-[#000] text-[32px]">Description</h2>
                                    <p class="w-[90%] text-[#70747F] text-[20px]"><?php echo $gallery['content'] ?? "" ?></p>
                                 </div>
                                <div class="mt-5 grid grid-cols-3 gap-3">
                                 <?php foreach($gallery['media'] as $gallery){ ?>   
                                    <div class="w-[100%]">
                                        <img src="<?php echo $gallery['media_url'] ?? "" ?>" class="w-[100%] h-[300px] object-cover" alt="Event Venifites">
                                    </div>
                                <?php } ?>    
                                 </div>
                             </div>
                        </div>
                    </div>
                    <div class="md:w-[30%] md:mt-0 mt-10 hidden">
                        
                        <!-- SEARCH -->
                         <div class="border-[2px] border-[#DBDBDB] p-3">
                            <div class="flex gap-4  items-center">
                                <h2 class="text-[22px] text-[#2B3C6B]">Search <span class="h-[5px] w-[50px] bg-[#FF454A] inline-block"></span> <span class="h-[5px] w-[30px] bg-[#FF454A] inline-block"></span></h2>
                            </div>
                          
                            <div class="relative mt-3">
                                <input type="text" class="h-[55px] bg-[#EFF1F4] text-gray-600 w-[100%] pl-4 text-[18px] rounded-[5px]" placeholder="Search Here">
                                <span class="absolute right-4 top-[15px]"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="none" stroke="#a32cff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0-14 0m18 11l-6-6"/></svg></span>
                            </div>
                         
                         </div>

                        <!-- RECENT EVENTS -->
                        <div class="border-[2px] border-[#DBDBDB] mt-8">
                             <div class="">
                                <ul class="mt-2">
                                    <li class="border-b-[1px] border-[#E8EBF0] p-5">
                                        <div class="flex gap-4 items-center">
                                            <img src="assets/images/program/img1.png" alt="Image One">
                                            <div>
                                                <h3 class="text-[20px] text-[#2C4073] leading-6">Interdum et malesuada fames ac ante ipsum..</h3>
                                                <h4 class="text-[#F66] flex gap-2 mt-1 items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 1024 1024"><path fill="#70747F" d="m960 95.888l-256.224.001V32.113c0-17.68-14.32-32-32-32s-32 14.32-32 32v63.76h-256v-63.76c0-17.68-14.32-32-32-32s-32 14.32-32 32v63.76H64c-35.344 0-64 28.656-64 64v800c0 35.343 28.656 64 64 64h896c35.344 0 64-28.657 64-64v-800c0-35.329-28.656-63.985-64-63.985m0 863.985H64v-800h255.776v32.24c0 17.679 14.32 32 32 32s32-14.321 32-32v-32.224h256v32.24c0 17.68 14.32 32 32 32s32-14.32 32-32v-32.24H960zM736 511.888h64c17.664 0 32-14.336 32-32v-64c0-17.664-14.336-32-32-32h-64c-17.664 0-32 14.336-32 32v64c0 17.664 14.336 32 32 32m0 255.984h64c17.664 0 32-14.32 32-32v-64c0-17.664-14.336-32-32-32h-64c-17.664 0-32 14.336-32 32v64c0 17.696 14.336 32 32 32m-192-128h-64c-17.664 0-32 14.336-32 32v64c0 17.68 14.336 32 32 32h64c17.664 0 32-14.32 32-32v-64c0-17.648-14.336-32-32-32m0-255.984h-64c-17.664 0-32 14.336-32 32v64c0 17.664 14.336 32 32 32h64c17.664 0 32-14.336 32-32v-64c0-17.68-14.336-32-32-32m-256 0h-64c-17.664 0-32 14.336-32 32v64c0 17.664 14.336 32 32 32h64c17.664 0 32-14.336 32-32v-64c0-17.68-14.336-32-32-32m0 255.984h-64c-17.664 0-32 14.336-32 32v64c0 17.68 14.336 32 32 32h64c17.664 0 32-14.32 32-32v-64c0-17.648-14.336-32-32-32"/></svg> 
                                                     <span class="text-[#70747F]"> Jun 16, 2024</span>
                                                </h4>
                                            </div>
                                        </div>
                                    </li>
                                     <li class="border-b-[1px] border-[#E8EBF0] p-5">
                                        <div class="flex gap-4 items-center">
                                            <img src="assets/images/program/img1.png" alt="Image One">
                                            <div>
                                                <h3 class="text-[20px] text-[#2C4073] leading-6">Interdum et malesuada fames ac ante ipsum..</h3>
                                                <h4 class="text-[#F66] flex gap-2 mt-1 items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 1024 1024"><path fill="#70747F" d="m960 95.888l-256.224.001V32.113c0-17.68-14.32-32-32-32s-32 14.32-32 32v63.76h-256v-63.76c0-17.68-14.32-32-32-32s-32 14.32-32 32v63.76H64c-35.344 0-64 28.656-64 64v800c0 35.343 28.656 64 64 64h896c35.344 0 64-28.657 64-64v-800c0-35.329-28.656-63.985-64-63.985m0 863.985H64v-800h255.776v32.24c0 17.679 14.32 32 32 32s32-14.321 32-32v-32.224h256v32.24c0 17.68 14.32 32 32 32s32-14.32 32-32v-32.24H960zM736 511.888h64c17.664 0 32-14.336 32-32v-64c0-17.664-14.336-32-32-32h-64c-17.664 0-32 14.336-32 32v64c0 17.664 14.336 32 32 32m0 255.984h64c17.664 0 32-14.32 32-32v-64c0-17.664-14.336-32-32-32h-64c-17.664 0-32 14.336-32 32v64c0 17.696 14.336 32 32 32m-192-128h-64c-17.664 0-32 14.336-32 32v64c0 17.68 14.336 32 32 32h64c17.664 0 32-14.32 32-32v-64c0-17.648-14.336-32-32-32m0-255.984h-64c-17.664 0-32 14.336-32 32v64c0 17.664 14.336 32 32 32h64c17.664 0 32-14.336 32-32v-64c0-17.68-14.336-32-32-32m-256 0h-64c-17.664 0-32 14.336-32 32v64c0 17.664 14.336 32 32 32h64c17.664 0 32-14.336 32-32v-64c0-17.68-14.336-32-32-32m0 255.984h-64c-17.664 0-32 14.336-32 32v64c0 17.68 14.336 32 32 32h64c17.664 0 32-14.32 32-32v-64c0-17.648-14.336-32-32-32"/></svg> 
                                                     <span class="text-[#70747F]"> Jun 16, 2024</span>
                                                </h4>
                                            </div>
                                        </div>
                                    </li>
                                 </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--==== END ====-->

 
        <!--====Legacy START ====-->
        <?php include "includes/legacy.php" ?>
        <!--==== END ====-->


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
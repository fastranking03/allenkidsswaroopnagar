<?php
$page = "events";
include_once "proxy/api.php";
include_once "proxy/apis.php";
?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $eventData['data']['meta_title'] ?? "Allen Kids SwaroopNagar | Events" ?></title>
    <meta name="description" content="<?php echo $eventData['data']['meta_description'] ?? "" ?>">
    <?php include "includes/head.php"; ?>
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
                <h1 class="text-[42px] font-[400] text-white">Events</h1>
                <ul class="flex items-center gap-3 justify-center">
                    <li><a href="/" class="text-white flex items-center gap-2 sm:text-[16px] text-[12px]">Home </a></li>
                    <li><svg xmlns="http://www.w3.org/2000/svg" width="12" height="24" viewBox="0 0 12 24">
                            <defs>
                                <path id="weuiArrowOutlined0" fill="#FAB319" d="m7.588 12.43l-1.061 1.06L.748 7.713a.996.996 0 0 1 0-1.413L6.527.52l1.06 1.06l-5.424 5.425z" />
                            </defs>
                            <use fill-rule="evenodd" href="#weuiArrowOutlined0" transform="rotate(-180 5.02 9.505)" />
                        </svg></li>
                    <li><a href="" class="text-[#FAB319] sm:text-[16px] text-[12px]">Events</a></li>
                </ul>
            </div>
        </section>
        <!-- End -->

        <!--==== EVENT START =====-->
        <section class="mb-10">
            <div class="comman-container-1280">
                <div class="swiper mt-10">
                    <div class="grid md:grid-cols-2 lg:grid-cols-3 grid-cols-1 md:gap-10 md:mx-4 mx-1">
                    <?php foreach($eventData['data'] as $data){ ?>
                        <a href="event-detail.php?id=<?php echo $data['id']; ?>" class="event-hover transition-all">
                            <div data-aos="fade-up" data-aos-duration="1000">
                                <div class="relative">
                                    <img src="<?php echo $api_url; ?>/<?php echo $data['media'][0]['media_file'] ?>" class="w-[100%] mx-auto relative z-90 rounded-[20px]" alt="blog one" />
                                    <div class="absolute z-90 bottom-[-1px]">
                                        <img src="assets/images/events/pink-bg.webp" class="w-[100%]" alt="Pink">
                                    </div>
                                </div>
                                <div class="px-4 pb-3 bg-[#DD5AC4] rounded-b-[20px] relative">
                                    <div class="flex justify-between">
                                        <span class="text-[#fff] flex items-center gap-1">
                                            <svg width="14" height="16" viewBox="0 0 14 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M4.625 9H3.375C3.15625 9 3 8.84375 3 8.625V7.375C3 7.1875 3.15625 7 3.375 7H4.625C4.8125 7 5 7.1875 5 7.375V8.625C5 8.84375 4.8125 9 4.625 9ZM8 8.625C8 8.84375 7.8125 9 7.625 9H6.375C6.15625 9 6 8.84375 6 8.625V7.375C6 7.1875 6.15625 7 6.375 7H7.625C7.8125 7 8 7.1875 8 7.375V8.625ZM11 8.625C11 8.84375 10.8125 9 10.625 9H9.375C9.15625 9 9 8.84375 9 8.625V7.375C9 7.1875 9.15625 7 9.375 7H10.625C10.8125 7 11 7.1875 11 7.375V8.625ZM8 11.625C8 11.8438 7.8125 12 7.625 12H6.375C6.15625 12 6 11.8438 6 11.625V10.375C6 10.1875 6.15625 10 6.375 10H7.625C7.8125 10 8 10.1875 8 10.375V11.625ZM5 11.625C5 11.8438 4.8125 12 4.625 12H3.375C3.15625 12 3 11.8438 3 11.625V10.375C3 10.1875 3.15625 10 3.375 10H4.625C4.8125 10 5 10.1875 5 10.375V11.625ZM11 11.625C11 11.8438 10.8125 12 10.625 12H9.375C9.15625 12 9 11.8438 9 11.625V10.375C9 10.1875 9.15625 10 9.375 10H10.625C10.8125 10 11 10.1875 11 10.375V11.625ZM14 3.5V14.5C14 15.3438 13.3125 16 12.5 16H1.5C0.65625 16 0 15.3438 0 14.5V3.5C0 2.6875 0.65625 2 1.5 2H3V0.375C3 0.1875 3.15625 0 3.375 0H4.625C4.8125 0 5 0.1875 5 0.375V2H9V0.375C9 0.1875 9.15625 0 9.375 0H10.625C10.8125 0 11 0.1875 11 0.375V2H12.5C13.3125 2 14 2.6875 14 3.5ZM12.5 14.3125V5H1.5V14.3125C1.5 14.4375 1.5625 14.5 1.6875 14.5H12.3125C12.4062 14.5 12.5 14.4375 12.5 14.3125Z" fill="#fff" />
                                            </svg>
                                           <?php
                                            $rawDate = $data['created_at'];
                                            $formattedDate = date("M d, Y", strtotime($rawDate));
                                            echo $formattedDate;
                                            ?>
                                        </span>
                                        <span class="text-[#fff] flex items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="16" viewBox="0 0 17 14" fill="none">
                                                <path d="M2.56836 5.93848L2.57324 5.92871C2.78173 5.53505 3.06293 5.21579 3.42383 4.99414C3.73959 4.80025 4.09596 4.69339 4.48047 4.66211L4.64648 4.65332H13.7373V3.7832C13.7223 3.52174 13.6344 3.31617 13.4785 3.14258C13.3049 2.98665 13.0994 2.89883 12.8379 2.88379H8.0293L7.88281 2.7373L6.18359 1.03711H1.7998C1.53377 1.05041 1.32418 1.13732 1.14844 1.29492C0.992154 1.4686 0.90476 1.67485 0.889648 1.93652V9.27832L2.56836 5.93848ZM13.2646 12.9619C13.4493 12.9509 13.5768 12.8779 13.6855 12.6973L16.4404 7.1875C16.5078 7.04312 16.5122 6.94419 16.4824 6.86035L16.4424 6.7793C16.3696 6.66618 16.2595 6.58834 16.0283 6.57617H4.68457C4.52142 6.58433 4.41519 6.63075 4.33594 6.72266L4.26465 6.83008L1.19824 12.9619H13.2646Z" stroke="#fff" />
                                            </svg>
                                            Event
                                        </span>
                                    </div>
                                    <h2 class="text-[22px] text-[#fff] leading-6 mt-4"><?php echo $data['heading'] ?? "" ?></h2>
                                    <p class="text-[17px] text-[#fff] mb-3"><?php echo substr($data['content'], 0, 140) ?? " " ?></p>
                                </div>
                            </div>
                            <div class="relative top-[-20px]">
                                <div class="event-svg w-[40px] h-[40px] transition-all hover:bg-[#DD5AC4] bg-white flex items-center rounded-[50%] justify-center mx-auto b-shadow">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 16 16">
                                        <path fill="#2C4073" fill-rule="evenodd" d="M10.159 10.72a.75.75 0 1 0 1.06 1.06l3.25-3.25L15 8l-.53-.53l-3.25-3.25a.75.75 0 0 0-1.061 1.06l1.97 1.97H1.75a.75.75 0 1 0 0 1.5h10.379z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                        </a>
                    <?php } ?>    
                         <!-- <a href="event-detail.php" class="event-hover transition-all">
                            <div data-aos="fade-up" data-aos-duration="1000">
                                <div class="relative">
                                    <img src="assets/images/events/img2.webp" class="w-[100%] mx-auto relative z-90 rounded-[20px]" alt="blog one" />
                                    <div class="absolute z-90 bottom-[-1px]">
                                       <img src="assets/images/events/blue-bg.webp" class="w-[100%]" alt="Pink">
                                    </div>
                                </div>
                                <div class="px-4 pb-3 bg-[#2C4073] rounded-b-[20px] relative">
                                    <div class="flex justify-between">
                                        <span class="text-[#fff] flex items-center gap-1">
                                            <svg width="14" height="16" viewBox="0 0 14 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M4.625 9H3.375C3.15625 9 3 8.84375 3 8.625V7.375C3 7.1875 3.15625 7 3.375 7H4.625C4.8125 7 5 7.1875 5 7.375V8.625C5 8.84375 4.8125 9 4.625 9ZM8 8.625C8 8.84375 7.8125 9 7.625 9H6.375C6.15625 9 6 8.84375 6 8.625V7.375C6 7.1875 6.15625 7 6.375 7H7.625C7.8125 7 8 7.1875 8 7.375V8.625ZM11 8.625C11 8.84375 10.8125 9 10.625 9H9.375C9.15625 9 9 8.84375 9 8.625V7.375C9 7.1875 9.15625 7 9.375 7H10.625C10.8125 7 11 7.1875 11 7.375V8.625ZM8 11.625C8 11.8438 7.8125 12 7.625 12H6.375C6.15625 12 6 11.8438 6 11.625V10.375C6 10.1875 6.15625 10 6.375 10H7.625C7.8125 10 8 10.1875 8 10.375V11.625ZM5 11.625C5 11.8438 4.8125 12 4.625 12H3.375C3.15625 12 3 11.8438 3 11.625V10.375C3 10.1875 3.15625 10 3.375 10H4.625C4.8125 10 5 10.1875 5 10.375V11.625ZM11 11.625C11 11.8438 10.8125 12 10.625 12H9.375C9.15625 12 9 11.8438 9 11.625V10.375C9 10.1875 9.15625 10 9.375 10H10.625C10.8125 10 11 10.1875 11 10.375V11.625ZM14 3.5V14.5C14 15.3438 13.3125 16 12.5 16H1.5C0.65625 16 0 15.3438 0 14.5V3.5C0 2.6875 0.65625 2 1.5 2H3V0.375C3 0.1875 3.15625 0 3.375 0H4.625C4.8125 0 5 0.1875 5 0.375V2H9V0.375C9 0.1875 9.15625 0 9.375 0H10.625C10.8125 0 11 0.1875 11 0.375V2H12.5C13.3125 2 14 2.6875 14 3.5ZM12.5 14.3125V5H1.5V14.3125C1.5 14.4375 1.5625 14.5 1.6875 14.5H12.3125C12.4062 14.5 12.5 14.4375 12.5 14.3125Z" fill="#fff" />
                                            </svg>
                                            Jun 16, 2024
                                        </span>
                                        <span class="text-[#fff] flex items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="16" viewBox="0 0 17 14" fill="none">
                                                <path d="M2.56836 5.93848L2.57324 5.92871C2.78173 5.53505 3.06293 5.21579 3.42383 4.99414C3.73959 4.80025 4.09596 4.69339 4.48047 4.66211L4.64648 4.65332H13.7373V3.7832C13.7223 3.52174 13.6344 3.31617 13.4785 3.14258C13.3049 2.98665 13.0994 2.89883 12.8379 2.88379H8.0293L7.88281 2.7373L6.18359 1.03711H1.7998C1.53377 1.05041 1.32418 1.13732 1.14844 1.29492C0.992154 1.4686 0.90476 1.67485 0.889648 1.93652V9.27832L2.56836 5.93848ZM13.2646 12.9619C13.4493 12.9509 13.5768 12.8779 13.6855 12.6973L16.4404 7.1875C16.5078 7.04312 16.5122 6.94419 16.4824 6.86035L16.4424 6.7793C16.3696 6.66618 16.2595 6.58834 16.0283 6.57617H4.68457C4.52142 6.58433 4.41519 6.63075 4.33594 6.72266L4.26465 6.83008L1.19824 12.9619H13.2646Z" stroke="#fff" />
                                            </svg>
                                            Event
                                        </span>
                                    </div>
                                    <h2 class="text-[22px] text-[#fff] leading-6 mt-4">Gandhi Jayanti: Honoring the Father of the Nation</h2>
                                    <p class="text-[17px] text-[#fff] mt-2 mb-3">Our school celebrated Gandhi Jayanti with reverence, reflecting on the timeless principles and values of ..</p>
                                </div>
                            </div>
                            <div class="relative top-[-20px]">
                                <div class="event-svg w-[40px] h-[40px] transition-all hover:bg-[#2C4073] bg-white flex items-center rounded-[50%] justify-center mx-auto b-shadow">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 16 16">
                                        <path fill="#2C4073" fill-rule="evenodd" d="M10.159 10.72a.75.75 0 1 0 1.06 1.06l3.25-3.25L15 8l-.53-.53l-3.25-3.25a.75.75 0 0 0-1.061 1.06l1.97 1.97H1.75a.75.75 0 1 0 0 1.5h10.379z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                        </a>
                         <a href="event-detail.php" class="event-hover transition-all">
                            <div data-aos="fade-up" data-aos-duration="1000">
                                <div class="relative">
                                    <img src="assets/images/events/img3.webp" class="w-[100%] mx-auto relative z-90 rounded-[20px]" alt="blog one" />
                                    <div class="absolute z-90 bottom-[-1px]">
                                       <img src="assets/images/events/red-bg.webp" class="w-[100%]" alt="Red">
                                    </div>
                                </div>
                                <div class="px-4 pb-3 bg-[#FF454A] rounded-b-[20px] relative">
                                    <div class="flex justify-between">
                                        <span class="text-[#fff] flex items-center gap-1">
                                            <svg width="14" height="16" viewBox="0 0 14 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M4.625 9H3.375C3.15625 9 3 8.84375 3 8.625V7.375C3 7.1875 3.15625 7 3.375 7H4.625C4.8125 7 5 7.1875 5 7.375V8.625C5 8.84375 4.8125 9 4.625 9ZM8 8.625C8 8.84375 7.8125 9 7.625 9H6.375C6.15625 9 6 8.84375 6 8.625V7.375C6 7.1875 6.15625 7 6.375 7H7.625C7.8125 7 8 7.1875 8 7.375V8.625ZM11 8.625C11 8.84375 10.8125 9 10.625 9H9.375C9.15625 9 9 8.84375 9 8.625V7.375C9 7.1875 9.15625 7 9.375 7H10.625C10.8125 7 11 7.1875 11 7.375V8.625ZM8 11.625C8 11.8438 7.8125 12 7.625 12H6.375C6.15625 12 6 11.8438 6 11.625V10.375C6 10.1875 6.15625 10 6.375 10H7.625C7.8125 10 8 10.1875 8 10.375V11.625ZM5 11.625C5 11.8438 4.8125 12 4.625 12H3.375C3.15625 12 3 11.8438 3 11.625V10.375C3 10.1875 3.15625 10 3.375 10H4.625C4.8125 10 5 10.1875 5 10.375V11.625ZM11 11.625C11 11.8438 10.8125 12 10.625 12H9.375C9.15625 12 9 11.8438 9 11.625V10.375C9 10.1875 9.15625 10 9.375 10H10.625C10.8125 10 11 10.1875 11 10.375V11.625ZM14 3.5V14.5C14 15.3438 13.3125 16 12.5 16H1.5C0.65625 16 0 15.3438 0 14.5V3.5C0 2.6875 0.65625 2 1.5 2H3V0.375C3 0.1875 3.15625 0 3.375 0H4.625C4.8125 0 5 0.1875 5 0.375V2H9V0.375C9 0.1875 9.15625 0 9.375 0H10.625C10.8125 0 11 0.1875 11 0.375V2H12.5C13.3125 2 14 2.6875 14 3.5ZM12.5 14.3125V5H1.5V14.3125C1.5 14.4375 1.5625 14.5 1.6875 14.5H12.3125C12.4062 14.5 12.5 14.4375 12.5 14.3125Z" fill="#fff" />
                                            </svg>
                                            Jun 16, 2024
                                        </span>
                                        <span class="text-[#fff] flex items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="16" viewBox="0 0 17 14" fill="none">
                                                <path d="M2.56836 5.93848L2.57324 5.92871C2.78173 5.53505 3.06293 5.21579 3.42383 4.99414C3.73959 4.80025 4.09596 4.69339 4.48047 4.66211L4.64648 4.65332H13.7373V3.7832C13.7223 3.52174 13.6344 3.31617 13.4785 3.14258C13.3049 2.98665 13.0994 2.89883 12.8379 2.88379H8.0293L7.88281 2.7373L6.18359 1.03711H1.7998C1.53377 1.05041 1.32418 1.13732 1.14844 1.29492C0.992154 1.4686 0.90476 1.67485 0.889648 1.93652V9.27832L2.56836 5.93848ZM13.2646 12.9619C13.4493 12.9509 13.5768 12.8779 13.6855 12.6973L16.4404 7.1875C16.5078 7.04312 16.5122 6.94419 16.4824 6.86035L16.4424 6.7793C16.3696 6.66618 16.2595 6.58834 16.0283 6.57617H4.68457C4.52142 6.58433 4.41519 6.63075 4.33594 6.72266L4.26465 6.83008L1.19824 12.9619H13.2646Z" stroke="#fff" />
                                            </svg>
                                            Event
                                        </span>
                                    </div>
                                    <h2 class="text-[22px] text-[#fff] leading-6 mt-4">Annual Sports Day: Funathon</h2>
                                    <p class="text-[17px] text-[#fff] mt-2 mb-3">Our school celebrated Gandhi Jayanti with reverence, reflecting on the timeless principles and values of ..</p>
                                </div>
                            </div>
                            <div class="relative top-[-20px]">
                                <div class="event-svg w-[40px] h-[40px] transition-all hover:bg-[#FF454A] bg-white flex items-center rounded-[50%] justify-center mx-auto b-shadow">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 16 16">
                                        <path fill="#2C4073" fill-rule="evenodd" d="M10.159 10.72a.75.75 0 1 0 1.06 1.06l3.25-3.25L15 8l-.53-.53l-3.25-3.25a.75.75 0 0 0-1.061 1.06l1.97 1.97H1.75a.75.75 0 1 0 0 1.5h10.379z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                        </a> -->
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
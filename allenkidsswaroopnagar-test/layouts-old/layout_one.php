<?php
// echo "<pre/>";
//  print_r($pageData['data']['sections'][0]['layout']);
// echo "<pre/>";
if($pageData['data']['sections'][0]['layout'] === "layout_one"){
?> 
 <section class="core-value-bg  md:py-20 py-8 relative  bg-cover bg-center" style="background-size: cover;">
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
       if($pageData['data']['sections'][0]['layout'] === "layout_one" && $pageData['data']['sections'][0]['section_type'] === "carousel"){
      ?>
         <!-- Carousel Start -->
          <div class="swiper carousel2 mt-10">
             <div class="swiper-wrapper">
                 <div class="swiper-slide">
                     <div data-aos="fade-down" data-aos-easing="linear" data-aos-duration="300">
                         <img src="assets/images/toddler.jpg" class="w-[100%]" alt="PG - 1" />
                         <div class="p-5 bg-white text-center w-[300px] mx-auto relative top-[-40px]">
                             <h2 class="text-[28px] text-[#2C4073]">Toddler</h2>
                             <h3 class="text-[22px]">1.5 to 2 Years</h3>
                             <p class="sm:text-[18px] text-[16px] text-[#70747F] mt-2">The Toddler Program is a unique concept
                                 in education to make strong establishments in the early life of a toddler.</p>
                         </div>
                     </div>
                 </div>
                 <div class="swiper-slide">
                     <div data-aos="fade-down" data-aos-easing="linear" data-aos-duration="300">
                         <img src="assets/images/pg-1.jpg" class="w-[100%]" alt="PG - 1" />
                         <div class="p-5 bg-white text-center w-[300px] mx-auto relative top-[-40px]">
                             <h2 class="text-[28px] text-[#2C4073]">Playgroup 1</h2>
                             <h3 class="text-[22px]">2 to 3 Years</h3>
                             <p class="sm:text-[18px] text-[16px] text-[#70747F] mt-2">We practice an integrated thematic study
                                 which aims at enhancing the development and education of children through play.
                             </p>
                         </div>
                     </div>
                 </div>
                 <div class="swiper-slide">
                     <div data-aos="fade-down" data-aos-easing="linear" data-aos-duration="400">
                         <img src="assets/images/pg-2.jpg" class="w-[100%]" alt="PG - 2" />
                         <div class="p-5 bg-white text-center w-[300px] mx-auto relative top-[-40px]">
                             <h2 class="text-[28px] text-[#2C4073]">Playgroup 2</h2>
                             <h3 class="text-[22px]">3 to 4 Years</h3>
                             <p class="sm:text-[18px] text-[16px] text-[#70747F] mt-2">Our specially designed curriculum
                                 encourages children to develop self- confidence and self - esteem to feel valued
                                 as individuals.</p>
                         </div>
                     </div>
                 </div>
                 <div class="swiper-slide">
                     <div data-aos="fade-down" data-aos-easing="linear" data-aos-duration="500">
                         <img src="assets/images/nursery.jpg" class="w-[100%]" alt="Nursery" />
                         <div class="p-5 bg-white text-center w-[300px] mx-auto relative top-[-40px]">
                             <h2 class="text-[28px] text-[#2C4073]">Nursery</h2>
                             <h3 class="text-[22px]">4 to 5 Years</h3>
                             <p class="sm:text-[18px] text-[16px] text-[#70747F] mt-2">Children learn different skills like
                                 communication and language including listening, speaking and understanding.</p>
                         </div>
                     </div>
                 </div>
                 <div class="swiper-slide">
                     <div data-aos="fade-down" data-aos-easing="linear" data-aos-duration="600">
                         <img src="assets/images/prep.jpg" class="w-[100%]" alt="Prep" />
                         <div class="p-5 bg-white text-center w-[300px] mx-auto relative top-[-40px]">
                             <h2 class="text-[28px] text-[#2C4073]">Prep</h2>
                             <h3 class="text-[22px]">5 to 6 Years</h3>
                             <p class="sm:text-[18px] text-[16px] text-[#70747F] mt-2">A preparatory year is a programme
                                 designed to prepare the students for the primary classes.</p>
                         </div>
                     </div>
                 </div>
             </div>
             <div class="swiper-button-next"></div>
             <div class="swiper-button-prev"></div>
         </div>
          <!-- End -->
        <?php }else if($pageData['data']['sections'][0]['layout'] === "layout_one" && $pageData['data']['sections'][0]['section_type'] === "content"){ ?>   
         <!-- Content Start -->
         <div>
             <div class="text-center text-white pt-20">
                 <h3 class="flex justify-center gap-3 text-[20px] font-[400]"><img src="assets/images/icon-arrow-02.png" alt="">Our Mission &amp; Vision <img src="assets/images/icon-arrow-1.png" alt=""></h3>
                 <h2 class="text-[45px] leading-11 mt-4">At Allen Kids</h2>
             </div>
             <div class="md:flex gap-10 mt-10">
                 <div>
                     <h2 class="text-white text-[24px]">🌟 Mission</h2>
                     <p class="text-[18px] text-white mt-3">Our mission is to revolutionize education by providing an immersive, personalized, and holistic learning experience to every child, cultivating intellectual agility, emotional intelligence, and the mindset needed to thrive in a rapidly evolving global landscape.</p>
                 </div>
                 <div class="md:mt-0 mt-7">
                     <h2 class="text-white text-[24px]">🎯 Vision</h2>
                     <p class="text-[18px] text-white mt-3">Our group envisions a dynamic and transformative learning ecosystem that empowers children to become visionary thinkers, compassionate global citizens, and ingenious problem solvers.</p>
                 </div>
             </div>
         </div>
         <!-- End -->
         <?php }else if($pageData['data']['sections'][0]['layout'] === "layout_one" && $pageData['data']['sections'][0]['section_type'] === "card"){ ?>   
           <!-- Start -->
         <div class="md:flex gap-12">
             <div class="md:w-[50%]">
                 <div class="mt-5">
                     <div data-aos="zoom-in-right" data-aos-duration="1000" class="aos-init aos-animate"><img src="assets/images/about/legacy.webp" class="w-[100%]" alt="ab3"></div>
                 </div>
             </div>
             <div class="md:w-[50%] md:mt-0 mt-10">
                 <div>
                     <h3 class="text-[#F66] text-[19px] flex items-center gap-2">Legacy
                         <svg width="78" height="30" viewBox="0 0 78 30" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                             <rect width="77" height="30" transform="translate(0.146484)" fill="url(#pattern0_293_200)"></rect>
                             <defs>
                                 <pattern id="pattern0_293_200" patternContentUnits="objectBoundingBox" width="1" height="1">
                                     <use xlink:href="#image0_293_200" transform="scale(0.012987 0.0333333)"></use>
                                 </pattern>
                                 <image id="image0_293_200" width="77" height="30" preserveAspectRatio="none" xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAE0AAAAeCAYAAABpE5PpAAAEMUlEQVRoge2Ze4hVVRTGf46WMyWmZvkaNSWfST7I1EINyVQ0kSxsQiyS3JFo/lGhUQSCJokk5aONhijhHyGRkKTlI3JMFKQaBx2o1HS0klSs66ucGVl3vhOnw73XwblPnQ8OZ+acfc/e+zvr8a11mtXNmsUtDe8T79659sAVvP87eqvo1mYsJR4C9ica0ERaclQBfXFuSHREE2nJ4P0x4BzwdXREE2mp8S3QDucGhUc1kZYa23V3SXhUizxb5I3AXnxPYCDQG+gAtAk9x7Lfb8AvwA/AT0BtA+cJSBuDcyV4f4kCJu1OYAowERgLtA/dqwFiIus2oDVQErp/FtgGbNZxOeks3lfhXDVQCowDPqcASesDvA5MA1rJYvYA5TpbxjsO/Bv5nRHXD3gwbjX1RJcB53HuY+B9vK9OMucO4HlgUkBaocS07sBG4DAwU8TMBjoBo4A3gS1ywShhhr+AfcAakdURmCCLexU4gnPLcK5tgt9+o/PjwYV8J605MF9k2Wa/12YHAKuA0zf4XHPhrbLYXsB6YF58HuemRsaW69wd57qS56R1AXYC7wIWgF+QSrfN1qVtFu+P4v1LwOC4xcEmnFsbD/z1938GTmn0aPKYtMEqYcz1vgQekDWkj6wovK8ARgJv6QXtwrl7NWqfzo+Sp6Q9IlHZGVgKPAn8npWZva/B+0XA+HgJBd/hXGmoBjVLzzvSBsmyLDMuAN5Q/MkuvN8uq7tLieC45h+Acy0C0koiWicX6Kp41VrZcElOV+P9QckTE8rv6Gox0L9IWu0i8EEOl3iHNJCp+dUK/rlHPXFPAT1Ca+lnhF0FLENMllvEcrBYI2qIsuXcnJHl3N3xAr2+4ghQLUtbrP/7BhXBCmA5MB34KMtLfRmYAZwEntVLzDT6K2YNxLleCg3dIuVWMvQJ2t1Wo/0DnADu19/ZwMPAbiWkx1QKZQLN9fyp8qgujZhjTWBpVnrMAT6UMn4vC4TdExeScDvwWoYIs2e/Ld1VGrpeo2ripM4mXs8oNMVUdl1WrA9QF++SeP9r+MNKkSzMCBwKVGZgEwGK1XYxsfgZ8HSGhGsrJZVTittHJR/+/K89lOzDSgqEuxy1KhPKVfyOCJUP6YS5ygYRdlAdhEwp/Zg8KK2Iits9aoV0UwegY4YIe0auMTlH2bpRSFQRTNSGrJOwVz2sdMBE4hfAc3KPJ4BjhUHT/5GItCuq/2xD9wEHgFcaWXKZRVWopjuiQvxQOjaQCyQjwoLlcIlNE3orgR/lVi0buM4idUh3q61sWugrYJj6YwWLVO3uP7RpS68L5a6fKh1vEaGVGndVJHVQ0T1CPfVOetZptak3FDJZAa73jaBWFcInykIvSvyW6bgeqqT91qmReFOgoR9WYtI7dph7mbo2NW8xz6zLXPaCLMpczz6VWYvHSLu5AFwD7u/9V73LPFIAAAAASUVORK5CYII="></image>
                             </defs>
                         </svg>
                     </h3>
                     <h2 class="text-[#2C4073] md:text-[42px] text-[32px] md:leading-11 leading-9 mt-5">Legacy - Success comes to those who work hard and stays with those who don’t rest on the laurels of the past</h2>
                     <p class="text-[#70747F] text-[20px] mt-6 overflow-description">
                         Superhouse Group entered into the field of education in the year 1996 with a mission to develop the best social and humanitarian values in a child and to impart good quality basic education. Today Superhouse Group has 10 DPS and another 7 schools under its home banner of Allenhouse Public School. Besides this 4 in a chain of kindergartens called Allen Kids and 3 Allenhouse Colleges. It is North India’s fastest growing chain of institutions.
                         The institutions are located in Lucknow, Kanpur, Ghaziabad, Saharanpur, Bareilly, Jhansi, Agra and Unnao.
                         The focus of the schools under the Superhouse Education Foundation umbrella is on the overall development of the students. We believe in holistic education for your child, encompassing academics, character building, co-curricular activities, sports education and life skills learning. Our endeavor is to strike a balance between the state of art infrastructure and an internationally acceptable education.
                     </p>
                 </div>

             </div>
         </div>
         <!-- END -->
          <?php } ?>
     </div>
 </section>
<?php } else { ?>
    <div class="mt-5 p-10">
        <p class="text-[25px] font-[600]">No Section Found.</p>
    </div>
<?php } ?>
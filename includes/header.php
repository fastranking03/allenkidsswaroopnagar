   <?php
    require_once 'proxy/api.php';
    $api_url = "https://allenkids.allenhouseschools.com";
    $header_data = $layoutParts[0]['meta_data'] ?? [];
    $footer_data = $layoutParts[1]['meta_data'] ?? [];

    // foreach ($linkParts['data']['menu_items'] as $item) {
    //     $name = $item['name'];
    //     $cleanName = preg_replace("/\s*Swaroop Nagar\s*\(English\)\s*$/i", "", $name);
    //     $cleanName = trim($cleanName);
    //     if ($cleanName !== "") {
    //         echo $cleanName . "<br>";
    //     }
    // }

    function cleanMenuName($name)
    {
        // remove Swaroop Nagar (English) if exists
        $name = preg_replace("/Swaroop Nagar\s*\(English\)/i", "", $name);
        return trim($name);
    }
    function renderMenuItems($items, $page)
    {
        foreach ($items as $item) {
            $cleanName = cleanMenuName($item['name']);
            if ($cleanName === "") continue;

            // Active check (simple)
            $isActive = ($page === basename($item['url'])) ? "active" : "";

            $hasChildren = !empty($item['children']);
    ?>
           <li class="desk-nav-ul relative group">
               <a href=".<?= htmlspecialchars($item['url']) ?>"
                   class="<?= $isActive ?> text-white p-2 px-3 hover:bg-[#e9c4c496] 
                      2xl:text-[18px] xl:text-[16px] lg:text-[15px] hover:text-white 
                      rounded-[20px] transition-all flex items-center gap-1">
                   <?= htmlspecialchars($cleanName) ?>

                   <?php if ($hasChildren): ?>
                       <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                           viewBox="0 0 20 20">
                           <path fill="#fff"
                               d="m17.704 6.58l-6.972 8.086a.967.967 0 0 1-1.463 0L2.296 6.58C1.76 5.96 1.967 5 2.791 5h14.42c.821 0 1.029.96.493 1.58" />
                       </svg>
                   <?php endif; ?>
               </a>

               <?php if ($hasChildren): ?>
                   <ul class="absolute mt-2 bg-gray-100 w-[250px] 
                           rounded-[10px] transition-all duration-300 opacity-0 
                           invisible group-hover:visible group-hover:opacity-100 z-50">
                       <div class="absolute top-[-16px] left-10">
                           <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                               viewBox="0 0 2048 2048">
                               <path fill="#fff" d="m1024 384l1024 1024H0z" />
                           </svg>
                       </div>
                       <?php foreach ($item['children'] as $child): ?>
                           <?php $childName = cleanMenuName($child['name']); ?>
                           <?php if ($childName !== ""): ?>
                               <li class="group sub-menu-li">
                                   <a href=".<?= htmlspecialchars($child['url']) ?>"
                                       class="transition-all cursor-pointer text-[#2B3C6B] 
                                          text-[17px] border-b-[1px] border-gray-500 
                                          p-3 flex items-center gap-1 hover:bg-[#2B3C6B] hover:text-[#fff]">
                                       <?= htmlspecialchars($childName) ?>
                                   </a>
                               </li>
                           <?php endif; ?>
                       <?php endforeach; ?>
                   </ul>
               <?php endif; ?>
           </li>
   <?php
        }
    }

    ?>
   <!-- Top Header -->
   <div class="topHeaderNav justify-between items-center p-2 px-10 relative z-[999]">
       <!-- Logo -->
       <div class="w-[40%]">
           <a href="/"><img src="<?php echo $header_data['logo_url'] ?? "assets/images/logo_kids.png" ?>" class="w-[120px]" alt="Logo Kids"></a>
       </div>
       <!-- Info -->
       <div class="w-[50%] hidden lg:flex justify-between gap-4">
           <div class="flex items-center gap-2 md:w-[50%]">
               <img src="assets/images/map-pin.png" alt="School Location">
               <div>
                   <span class="text-[13px] font-semibold text-[#70747F]">School Location</span>
                   <p><a href="" class="text-[#2C4073] text-[15px] font-semibold"><?php echo $header_data['address_line1'] . " " . $header_data['address_line2'] ?? "" ?></a></p>
               </div>
           </div>
           <div class="flex items-center gap-2  md:w-[30%] justify-center">
               <img src="assets/images/helpline.png" alt="Call us">
               <div>
                   <span class="text-[13px] font-semibold text-[#70747F]">Call us</span>
                   <p><a href="tel:<?php echo $header_data['phones'] ?? "" ?>" class="text-[#2C4073] text-[15px] font-semibold"><?php echo $header_data['phones'] ?? "" ?></a></p>
               </div>
           </div>
           <div class="flex items-center gap-2 md:w-[20%]">
               <img src="assets/images/erp-login.png" alt="EPR Login">
               <div>
                   <span class="text-[13px] font-semibold text-[#70747F]">ERP Login</span>
                   <p><a href="<?php echo $header_data['primary_cta_url'] ?? "" ?>"  class="text-[#2C4073] text-[15px] font-semibold">Click here</a></p>
               </div>
           </div>
           <div class="flex items-center gap-2 md:w-[20%]">
             <img src="assets/images/career.png" alt="Career">
             <div>
                 <span class="text-[13px] font-semibold text-[#70747F]">Career</span>
                 <p><a href="career" target="_blank" class="text-[#2C4073] text-[15px] font-semibold">Click here</a></p>
             </div>
         </div>
       </div>

       <!-- Social -->
       <div class="hidden lg:block">
           <ul class="flex gap-4">
               <li><a href="<?php echo $header_data['youtube_url'] ?? "" ?>" target="_blank"><img src="assets/images/youtube.png" alt="Youtube"></a></li>
               <li><a href="<?php echo $header_data['facebook_url'] ?? "" ?>" target="_blank"><img src="assets/images/facebook.png" alt="Facebook"></a></li>
               <li><a href="<?php echo $header_data['instagram_url'] ?? "" ?>" target="_blank"><img src="assets/images/instagram.png" alt="Instagram"></a></li>
           </ul>
       </div>
   </div>

   <!-- Navigation -->
   <div id="navbar" class="sticky top-0 z-[90] bg-[#FF454A] p-2 fixed-navbar top-0 z-50 w-full transition-all duration-500 desktopNav">
       <ul class="flex 2xl:gap-10 xl:gap-5 lg:gap-3 justify-center items-center nvul">
           <?php if (!empty($menuData['data']['menu_items'])) : ?>
               <?php renderMenuItems($menuData['data']['menu_items'], $page); ?>
           <?php endif; ?>
       </ul>
   </div>

   <!--==== MOBILE MENU ====-->
   <div class="p-2 px-3 MobileMenuToggle bg-white sticky top-0 z-90">
       <div class="flex justify-between items-center">
           <div class="w-[50%]">
               <a href="/"><img src="assets/images/logo_kids.png" class="w-[100px]"
                       alt="Logo Kids"></a>
           </div>
           <div class="w-[50%]">
               <div style="text-align: right;">
                   <button id="menuToggle" class="cursor-pointer">
                       <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" viewBox="0 0 16 16">
                           <path fill="#223668"
                               d="M3.75 2A1.75 1.75 0 0 0 2 3.75v1c0 .49.201.932.525 1.25C2.201 6.318 2 6.76 2 7.25v1.5c0 .49.201.932.525 1.25c-.324.318-.525.76-.525 1.25v1c0 .966.784 1.75 1.75 1.75h8.5A1.75 1.75 0 0 0 14 12.25v-1c0-.49-.201-.932-.525-1.25c.324-.318.525-.76.525-1.25v-1.5c0-.49-.201-.932-.525-1.25c.324-.318.525-.76.525-1.25v-1A1.75 1.75 0 0 0 12.25 2zM3 11.25a.75.75 0 0 1 .75-.75H5V13H3.75a.75.75 0 0 1-.75-.75zM6 13v-2.5h6.25a.75.75 0 0 1 .75.75v1a.75.75 0 0 1-.75.75zm0-3.5v-3h6.25a.75.75 0 0 1 .75.75v1.5a.75.75 0 0 1-.75.75zm0-4V3h6.25a.75.75 0 0 1 .75.75v1a.75.75 0 0 1-.75.75zM5 3v2.5H3.75A.75.75 0 0 1 3 4.75v-1A.75.75 0 0 1 3.75 3zm0 3.5v3H3.75A.75.75 0 0 1 3 8.75v-1.5a.75.75 0 0 1 .75-.75z" />
                       </svg>
                   </button>
                   <button id="closeToggle" class="cursor-pointer hidden">
                       <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 512 512">
                           <path fill="#ff473e" d="m330.443 256l136.765-136.765c14.058-14.058 14.058-36.85 0-50.908l-23.535-23.535c-14.058-14.058-36.85-14.058-50.908 0L256 181.557L119.235 44.792c-14.058-14.058-36.85-14.058-50.908 0L44.792 68.327c-14.058 14.058-14.058 36.85 0 50.908L181.557 256L44.792 392.765c-14.058 14.058-14.058 36.85 0 50.908l23.535 23.535c14.058 14.058 36.85 14.058 50.908 0L256 330.443l136.765 136.765c14.058 14.058 36.85 14.058 50.908 0l23.535-23.535c14.058-14.058 14.058-36.85 0-50.908z" />
                       </svg>
                   </button>
               </div>
           </div>
       </div>
   </div>
   <!--==== END ====-->

   <div class="h-[100%] w-[330px] fixed top-[78px] right-0 bg-[#FF454A] mobileCanvas" id="mobileCanvas">
       <div>
           <?php
            function renderMobileMenuItems($items, $isChild = false)
            {
                foreach ($items as $item) {
                    $hasChildren = !empty($item['children']);
                    $itemName = htmlspecialchars($item['name']);
                    $itemUrl = htmlspecialchars($item['url'] ?? '#');

                    // Clean name
                    $itemName = preg_replace("/Swaroop Nagar\s*\(English\)/i", "", $itemName);
                    $itemName = trim($itemName);

                    // li classes
                    $liClass = $isChild ? 'mb-4' : 'mt-7 menu-item';

                    // Determine if URL is external or internal
                    $href = (preg_match('/^https?:\/\//i', $itemUrl)) ? $itemUrl : '/' . ltrim($itemUrl, '/');

                    echo '<li class="' . $liClass . '">';
                    echo '<a href="' . $href . '" class="flex text-white gap-2 text-[15px] items-end hover:text-[#2C4073] transition-all cursor-pointer">';
                    echo '<span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                   <path fill="currentColor"
                       d="M3.161 4.469a6.5 6.5 0 0 1 8.84-.328a6.5 6.5 0 0 1 9.178 9.154l-7.765 7.79a2 2 0 0 1-2.719.102l-.11-.101l-7.764-7.791a6.5 6.5 0 0 1 .34-8.826m1.414 1.414a4.5 4.5 0 0 0-.146 6.21l.146.154L12 19.672l5.303-5.305l-3.535-3.534l-1.06 1.06a3 3 0 0 1-4.244-4.242l2.102-2.103a4.5 4.5 0 0 0-5.837.189zm8.486 2.828a1 1 0 0 1 1.414 0l4.242 4.242l.708-.706a4.5 4.5 0 0 0-6.211-6.51l-.153.146l-3.182 3.182a1 1 0 0 0-.078 1.327l.078.087a1 1 0 0 0 1.327.078l.087-.078z">
                   </path>
               </svg></span>';
                    echo $itemName;

                    if ($hasChildren) {
                        echo '<span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                      stroke-width="1.5" d="m6 9l6 6l6-6"></path>
              </svg></span>';
                    }

                    echo '</a>';

                    // Render children recursively
                    if ($hasChildren) {
                        echo '<div class="submenu">';
                        echo '<ul class="relative top-[10px]">';
                        renderMobileMenuItems($item['children'], true);
                        echo '</ul>';
                        echo '</div>';
                    }

                    echo '</li>';
                }
            }
            ?>
           <!-- Mobile Menu -->
           <ul class="p-7">
               <?php renderMobileMenuItems($menuData['data']['menu_items']); ?>
           </ul>

       </div>
   </div>
   <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M5FQK929"
           height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
   <script>
       document.addEventListener('DOMContentLoaded', () => {
           const menuToggle = document.getElementById("menuToggle");
           const clossToggle = document.getElementById("closeToggle");
           const mobileCanvas = document.getElementById("mobileCanvas");

           menuToggle.addEventListener('click', function() {
               mobileCanvas.classList.add('mobile-canvas-translate');
               menuToggle.classList.add('hidden');
               clossToggle.classList.remove('hidden');
           });

           clossToggle.addEventListener('click', function() {
               mobileCanvas.classList.remove('mobile-canvas-translate');
               clossToggle.classList.add('hidden');
               menuToggle.classList.remove('hidden');
           });
       });
   </script>
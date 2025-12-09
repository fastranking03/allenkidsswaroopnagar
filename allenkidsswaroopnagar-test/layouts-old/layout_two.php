<section class="md:mt-20 mt-10">
    <div class="comman-container">

        <?php 
        // Example: if section has columns
        if (!empty($section['columns'])) {
            echo '<div class="md:flex gap-12">';

            foreach ($section['columns'] as $col) {
                echo '<div class="md:w-[50%] mt-5">';

                // Check type
                switch ($col['content_type']) {
                    case 'text': // ✅ Normal text
                        echo $col['content'] ?? '';
                        break;

                    case 'image': // ✅ Single image
                        $image = $col['image_url'] ?? 'assets/images/default.webp';
                        echo "<img src='{$image}' alt='{$col['title']}' class='w-[100%]'>";
                        break;

                    case 'carousel': // ✅ Swiper Carousel
                        if (!empty($col['items'])) {
                            echo '<div class="swiper custom-carousel"><div class="swiper-wrapper">';
                            foreach ($col['items'] as $item) {
                                echo '<div class="swiper-slide">';
                                echo "<div class='p-6 bg-white rounded-xl shadow'>";
                                if (!empty($item['image_url'])) {
                                    echo "<img src='{$item['image_url']}' alt='' class='w-full mb-4'>";
                                }
                                if (!empty($item['title'])) {
                                    echo "<h3 class='text-xl font-bold mb-2'>{$item['title']}</h3>";
                                }
                                if (!empty($item['description'])) {
                                    echo "<p class='text-gray-600'>{$item['description']}</p>";
                                }
                                echo '</div>';
                                echo '</div>';
                            }
                            echo '</div></div>';
                        }
                        break;

                    case 'cards': // ✅ Multiple cards
                        if (!empty($col['items'])) {
                            echo '<div class="grid md:grid-cols-3 gap-6">';
                            foreach ($col['items'] as $item) {
                                echo "<div class='p-6 bg-white rounded-xl shadow'>";
                                if (!empty($item['image_url'])) {
                                    echo "<img src='{$item['image_url']}' class='mb-3' alt=''>";
                                }
                                echo "<h3 class='text-lg font-bold'>{$item['title']}</h3>";
                                echo "<p class='text-gray-600'>{$item['description']}</p>";
                                echo "</div>";
                            }
                            echo "</div>";
                        }
                        break;

                    case 'table': // ✅ Table
                        if (!empty($col['items'])) {
                            echo "<table class='w-full border border-gray-300'>";
                            foreach ($col['items'] as $row) {
                                echo "<tr>";
                                foreach ($row as $cell) {
                                    echo "<td class='border p-2'>{$cell}</td>";
                                }
                                echo "</tr>";
                            }
                            echo "</table>";
                        }
                        break;

                    default:
                        echo "<p>No valid content type found.</p>";
                        break;
                }

                echo "</div>"; // column end
            }

            echo "</div>"; // flex end
        }
        ?>
    </div>
</section>

<?php
function renderDynamicSections($pagesData, $api_url)
{
    if (empty($pagesData['data']['sections'])) return;

    // Get start index dynamically from API
    $startIndex = isset($pagesData['data']['default_sections'])
        ? (int)$pagesData['data']['default_sections']
        : 0;

    foreach (array_slice($pagesData['data']['sections'], $startIndex) as $data) {
        $layoutId = $data['section_layout_id'] ?? null;
        $section_type = $data['section_type'] ?? null;

        $layoutFile = __DIR__ . "/layout_{$layoutId}.php";

        if (file_exists($layoutFile)) {
            include $layoutFile;
        } else {
            echo "<div>Layout not found: {$layoutId}</div>";
        }
    }
}
?>

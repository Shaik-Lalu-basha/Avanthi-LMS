<?php
if (!function_exists('renderBadgeMedal')) {
    function renderBadgeMedal(string $title, string $studentName): string {
        $titleLower = strtolower($title);
        $tier = 'bronze';
        if (strpos($titleLower, 'legend') !== false) {
            $tier = 'legend';
        } elseif (strpos($titleLower, 'diamond') !== false) {
            $tier = 'diamond';
        } elseif (strpos($titleLower, 'gold') !== false || strpos($titleLower, 'champion') !== false) {
            $tier = 'gold';
        } elseif (strpos($titleLower, 'silver') !== false || strpos($titleLower, 'master') !== false) {
            $tier = 'silver';
        }

        $rankLabels = ['bronze' => 'RANK 01', 'silver' => 'RANK 02', 'gold' => 'RANK 03', 'diamond' => 'RANK 04', 'legend' => 'RANK 05'];

        return '<div class="badge-medal badge-medal-' . e($tier) . '" aria-label="' . e($title) . ' awarded to ' . e($studentName) . '">
            <div class="badge-ribbon-label">' . e(strtoupper($tier)) . '</div>
            <div class="badge-ribbon badge-ribbon-left"></div>
            <div class="badge-ribbon badge-ribbon-right"></div>
            <div class="badge-medal-disc">
                <span class="badge-medal-ring badge-medal-ring-top">AVANTHI GROUPS</span>
                <span class="badge-medal-ring badge-medal-ring-bottom">AVANTHI GROUPS</span>
                <span class="badge-medal-laurel badge-medal-laurel-left"><i class="fa-solid fa-leaf"></i><i class="fa-solid fa-leaf"></i><i class="fa-solid fa-leaf"></i></span>
                <span class="badge-medal-laurel badge-medal-laurel-right"><i class="fa-solid fa-leaf"></i><i class="fa-solid fa-leaf"></i><i class="fa-solid fa-leaf"></i></span>
                <span class="badge-medal-platform">TOP LMS PLATFORM</span>
                <span class="badge-medal-star"><i class="fa-solid fa-star"></i></span>
                <span class="badge-medal-rank">' . e($rankLabels[$tier]) . '</span>
                <strong class="badge-medal-title">' . e($title) . '</strong>
                <span class="badge-medal-name">' . e($studentName) . '</span>
            </div>
        </div>';
    }
}

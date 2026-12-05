<?php

return [
    // Bu kadar farklı kişiden açık şikâyet alan gönderi veya yorum, moderatör kararına kadar gizlenir.
    'auto_hide_threshold' => (int) env('MODERATION_AUTO_HIDE_THRESHOLD', 3),
];

<?php

return [
    'shift_start_time' => env('ATTENDANCE_SHIFT_START_TIME', '08:00'),
    'annual_leave_days' => (int) env('ATTENDANCE_ANNUAL_LEAVE_DAYS', 12),
];

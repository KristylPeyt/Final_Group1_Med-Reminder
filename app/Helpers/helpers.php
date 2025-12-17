<?php
function getTimeClass($time){
    $hour = (int)explode(':', $time)[0];
    if ($hour >=6 && $hour <12) return 'morning';
    if ($hour >=12 && $hour <17) return 'afternoon';
    if ($hour >=17 && $hour <21) return 'evening';
    return 'night';
}

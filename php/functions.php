<?php

//calender days
$dates = [];

function getDates()
{
    for ($i = 1; $i <= 31; $i++) {
        $dates[] = sprintf(2027 - 01 - 01, $i);
        return $dates;
    };
};


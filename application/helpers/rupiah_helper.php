<?php
function rupiahstr($nilai)
{
    return str_replace(",", ".", preg_replace("/[^0-9,]/", "", $nilai));
}

function format_rupiah_kkp_table($nilai)
{
    if (!is_numeric($nilai)) {
        $nilai = 0;
    }
    return number_format((float) $nilai, 2, ',', '.');
}
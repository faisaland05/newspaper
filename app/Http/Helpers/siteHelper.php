<?php

if (! function_exists('userType')) {
    function userType($key = null)
    {
        $array = ['1' => 'User', '2' => 'admin'];
        if (is_numeric($key)) {
            if ($key == 0) {
                return '<span class="red">No Match!</span>';
            } else if ($key > 0) {
                return $array[$key];
            }
        } elseif ($key == '') {
            return $array;
        } else {
            return 'N/A';
        }
    }
}

if (! function_exists('adminRole')) {
    function adminRole($key = null)
    {
        $array = ['1' => 'User', '2' => 'Writer', '3' => 'Editor', '4' => 'Admin', '5' => 'Super Admin'];

        if (is_numeric($key)) {
            if ($key == 0) {
                return '<span class="red">No Match!</span>';
            } else if ($key > 0) {
                return $array[$key];
            }
        } elseif ($key == '') {
            return $array;
        } else {
            return 'N/A';
        }
    }
}

if (! function_exists('newsCategory')) {
    function newsCategory($key = null)
    {
        $array = [ 1 => 'সর্বশেষ', 2 => 'বাংলাদেশ', 3 => 'বিশ্ব', 4 => 'বাণিজ্য', 5 => 'রাজনীতি', 6 => 'খেলাধুলা', 7 => 'বিনোদন', 8 => 'মতামত', 9 => 'চাকরি', 10 => 'জীবনযাপন', 11 => 'ভিডিও'];
        
        
        if (is_numeric($key)) {
            if ($key == 0) {
                return '<span class="red">No Match!</span>';
            } else if ($key > 0) {
                return $array[$key];
            }
        } elseif ($key == '') {
            return $array;
        } else {
            return 'N/A';
        }
    }
}

    function routename($value = null){
        $routs = [
            'সর্বশেষ' => 'latest',
            'বাংলাদেশ' => 'bangladesh',
            'বিশ্ব' => 'world',
            'বাণিজ্য' => 'business',
            'রাজনীতি' => 'politics',
            'খেলাধুলা' => 'sports',
            'বিনোদন' => 'intertainment',
            'মতামত' => 'openion',
            'চাকরি' => 'job',
            'জীবনযাপন' => 'lifestyle',
            'ভিডিও' => 'video',
        ];

        if($value != null || $value != ''){
            return $routs[$value];
        }else{
            return '#';
        }
    }


if (! function_exists('newsType')) {
    function newsType($key = null)
    {
        // $array = ['1' => 'Top News',  '2' => 'Featured News', '3' => 'General News', '4' => 'Breaking News', '5' => 'Latest News'];
        $array = [1 => 'Breaking News', 2 => 'Top News', 3 =>  'Latest News',  4 => 'Featured News', 5 => 'General News'];
        if (is_numeric($key)) {
            if ($key == 0) {
                return '<span class="red">No Match!</span>';
            } else if ($key > 0) {
                return $array[$key];
            }
        } elseif ($key == '') {
            return $array;
        } else {
            return 'N/A';
        }
    }
}

if (! function_exists('newsDivision')) {
    function newsDivision($key = null)
    {
        $array = ['1' => 'Dhaka', '2' => 'Chittagong', '3' => 'Sylhet', '4' => 'Rajshahi', '5' => 'Khulna', '6' => 'Barisal', '7' => 'Rangpur', '8' => 'Mymensingh'];
        if (is_numeric($key)) {
            if ($key == 0) {
                return '<span class="red">No Match!</span>';
            } else if ($key > 0) {
                return $array[$key];
            }
        } elseif ($key == '') {
            return $array;
        } else {
            return 'N/A';
        }
    }
}

if (! function_exists('adSection')) {
    function adSection($key = null)
    {
        $array = ['1' => 'Top Full With',  '2' => 'Body Wider', '3' => 'Body Narrower', '4' => 'Footer Full Width'];
        if (is_numeric($key)) {
            if ($key == 0) {
                return '<span class="red">No Match!</span>';
            } else if ($key > 0) {
                return $array[$key];
            }
        } elseif ($key == '') {
            return $array;
        } else {
            return 'N/A';
        }
    }
}
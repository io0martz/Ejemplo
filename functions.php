<?php
    # Funciones para corroborar tipos de requests
    function is_post_request(){
        return $_SERVER['REQUEST_METHOD'] == 'POST';
    }

    function is_get_request(){
        return $_SERVER['REQUEST_METHOD'] == 'GET';
    }

    define("BIMESTRES",4);
    function average($total_grades){
        return $total_grades / BIMESTRES;
    }

    function status_grade($avg){
        if ($avg >= 0 && $avg <=49)
            return 'D';
        elseif ($avg >= 50 && $avg <=69)
            return 'C';
        elseif ($avg >= 70 && $avg <=89)
            return "B";
        elseif ($avg >= 90 && $avg <=100)
            return "A";
        else
            return "No válido";
    }
?>
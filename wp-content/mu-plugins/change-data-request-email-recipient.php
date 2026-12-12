<?php
add_filter('cmplz_datarequest_email', 'my_custom_datarequest_email');
function my_custom_datarequest_email($email){
    $email = 'jedediah.zilberberg@engie.com';
    return $email;
}
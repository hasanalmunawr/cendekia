<?php

use App\Models\User;

if (!function_exists('flashMessage')) {

    function flashMessage($message, $type = 'success'): void
    {
        session()->flush('message', $message);
        session()->flush('type', $type);
    }
}

if (!function_exists('usernameGenerator')) {

    function usernameGenerator(string $name)
    {
        $username = strtolower(preg_replace('/\s+/', '-', trim($name)));

        $original_username = $username;
        $count = 1;

        while(User::where('username', $username)->exists()) {
            $username = $original_username . $count;

            $count++;
        }

        return $username;

    }
}

if (!function_exists('signatureMidtrans')) {

    function signatureMidtrans($order_id, $status_code, $gross_amount, $server_key)
    {
        return hash('sha512', $order_id . $status_code . $gross_amount . $server_key);
    }
}

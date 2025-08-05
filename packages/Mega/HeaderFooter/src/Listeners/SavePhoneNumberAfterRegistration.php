<?php

namespace Mega\HeaderFooter\Listeners;

class SavePhoneNumberAfterRegistration
{
    public function execute($event) {}

    public function handle($customer)
    {
        $phone = request()->input('phone');
//        print_r($customer);
//        die();
        if ($phone) {
            $customer->phone = $phone;
            $customer->save();
        }
    }
}

<?php

namespace Mega\HeaderFooter\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    public function boot()
    {
        parent::boot();

        \Event::listen('bagisto.shop.customers.signup_form.email.after', function ($viewRenderEventManager) {
            $viewRenderEventManager->addTemplate('headerfooter::customer.register');
        });

        \Event::listen('customer.registration.after', '\Mega\HeaderFooter\Listeners\SavePhoneNumberAfterRegistration@handle');

    }

    public function register()
    {
        //
    }
}

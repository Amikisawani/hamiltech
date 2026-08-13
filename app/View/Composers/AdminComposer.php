<?php

namespace App\View\Composers;

use App\Enums\InquiryStatus;
use App\Models\Commande;
use App\Models\MessageContact;
use Illuminate\View\View;

class AdminComposer
{
    public function compose(View $view): void
    {
        $unreadMessages = 0;
        $unreadQuotes = 0;

        try {
            $unreadMessages = MessageContact::query()->where('status', InquiryStatus::New)->count();
            $unreadQuotes = Commande::query()->where('status', InquiryStatus::New)->count();
        } catch (\Throwable) {
            //
        }

        $view->with([
            'unreadMessages' => $unreadMessages,
            'unreadQuotes' => $unreadQuotes,
        ]);
    }
}

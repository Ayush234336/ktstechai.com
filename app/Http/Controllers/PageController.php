<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home');
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function trainings(): View
    {
        return view('pages.trainings');
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function privacy(): View
    {
        return view('pages.legal', [
            'title' => 'Privacy Policy',
            'subtitle' => 'How KtsTechAi collects, secures, and uses your information.',
            'section' => 'privacy',
        ]);
    }

    public function terms(): View
    {
        return view('pages.legal', [
            'title' => 'Terms & Conditions',
            'subtitle' => 'Terms governing access to KtsTechAi training programs and IT services.',
            'section' => 'terms',
        ]);
    }

    public function disclaimer(): View
    {
        return view('pages.legal', [
            'title' => 'Disclaimer',
            'subtitle' => 'Important informational and program disclaimer for KtsTechAi visitors.',
            'section' => 'disclaimer',
        ]);
    }
}

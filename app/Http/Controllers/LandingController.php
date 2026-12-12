<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingController extends Controller
{
    //
    public function HomePage() {

        return view('home');
    }

    public function AboutPage() {

        return view('about');
    }
    
    public function AccomplishmentPage() {

        return view('accomplishment');
    }    


    public function ContactPage() {
        
        return view('contact');
    }

    public function SystemPage() {

        return function 
    }


}

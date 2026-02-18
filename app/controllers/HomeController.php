<?php

class HomeController extends Controller
{
    public function index()
    {
        // If user is already logged in, redirect to dashboard? 
        // Or let them see the landing page. Let's let them see the landing page.
        $this->view('home/index');
    }
    public function about()
{
    $this->view('home/about');
}
   public function gymequipment()
{
    $this->view('home/gymequipment');
}
   public function personalizednutrition()
{
    $this->view('home/personalizednutrition');
}


}

<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Experience;
use App\Models\Skill;
use App\Models\Education;
use App\Models\Certification;

class PortfolioController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        $experiences = Experience::orderBy('sort_order')->get();
        $skills = Skill::orderBy('sort_order')->get();
        $educations = Education::orderBy('sort_order')->get();
        $certifications = Certification::orderBy('sort_order')->get();

        return view('welcome', compact(
            'profile',
            'experiences',
            'skills',
            'educations',
            'certifications',
        ));
    }
}

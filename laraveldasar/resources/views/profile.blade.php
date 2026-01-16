@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')

<div class="hero-card">

    <!-- Text --> 
    <div class="hero-text">
        <h1>Alzahra Cahya Suarga Dwi Pramana</h1>

        <p class="text-muted">
            📧alzahrapramana@gmail.com | 📞085782506386 
        </p>

        <p>
           Halo!! saya Alza, mahasiswi semester 1 yang menyukai bidang IT dalam pengembangan web
           dan juga desain web, project kali ini ialah membuat website portofolio dengan menggunakan Laravel.
        </p>

        <div class="hero-info">
            <div><strong>Kampus:</strong> Universitas Djuanda</div>
            <div><strong>Program Studi:</strong> Ilmu Komputer</div>
            <div><strong>Semester:</strong> 1</div>
        </div>

        <a href="{{ route('skills.index') }}"
   class="btn mt-3"
   style="background:#e9d5ff;color:#5b21b6;border-radius:12px;">
   Check my skill!!!
</a>

    </div>

    <!-- Image -->
    <div class="hero-image">
        <img src="{{ asset('images/profile.jpg') }}" class="profile-img" alt="Profile">
    </div>

    <!-- Decorative Circle -->
    <div class="hero-bg"></div>

</div>

@endsection

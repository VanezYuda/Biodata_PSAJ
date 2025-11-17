@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/biodata.css') }}">

<div class="biodata-container">
  <div class="top-row">
    <div class="photo-card">
      <img src="img/gundul.jpg" alt="Foto Profil" class="profile-pic" />
    </div>
    <div class="basic-info">
      <div class="name">Ivanez Yuda Pratama Putra</div>
      <div class="title">Web Developer &amp; Designer</div>
    </div>
  </div>

  <div class="section">
    <h3>Personal Info</h3>
    <ul class="info-list">
      <li><strong>Tempat/Tanggal Lahir:</strong> Probolinggo, 20 Februari 2008</li>
      <li><strong>Alamat:</strong> Jl. Patemon Utara</li>
      <li><strong>Email:</strong> vanez@gmail.com</li>
      <li><strong>Telepon:</strong> +62 82722327</li>
    </ul>
  </div>

  <div class="section">
    <h3>Education</h3>
    <ul class="info-list">
      <li>S1 Teknik Informatika - Universitas Indonesia (2008 - 2012)</li>
      <li>SMA Negeri 1 Jakarta (2005 - 2008)</li>
    </ul>
  </div>

  <div class="section">
    <h3>Skills</h3>
    <div class="skills">
      <span class="skill-pill">HTML</span>
      <span class="skill-pill">CSS</span>
      <span class="skill-pill">JavaScript</span>
      <span class="skill-pill">React</span>
      <span class="skill-pill">Node.js</span>
      <span class="skill-pill">Git</span>
      <span class="skill-pill">UI/UX Design</span>
    </div>
  </div>

  <div class="section">
    <h3>Hobbies</h3>
    <ul class="info-list">
      <li>Membaca buku teknologi</li>
      <li>Ngoding &amp; proyek side hustle</li>
      <li>Traveling dan fotografi</li>
      <li>Sepeda dan jogging</li>
    </ul>
  </div>
</div>
@endsection


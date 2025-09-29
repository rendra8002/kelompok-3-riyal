@extends('layouts.frontend.app')
@section('content')
    <!-- HOME -->
    <section id="top" class="slider" data-stellar-background-ratio="0.5">
        <div class="container">
            <div class="row">
                <div class="owl-carousel owl-theme">
                    @forelse ($heroes as $hero)
                        <div class="item"
                            style="background-image: url('{{ asset('storage/' . $hero->photo) }}'); min-height:400px;">
                            <div class="caption">
                                <div class="col-md-offset-1 col-md-10">
                                    <h3>{{ $hero->subtitle }}</h3>
                                    <h1>{{ $hero->title }}</h1>
                                    <a href="{{ $hero->button_link }}" class="section-btn btn btn-default smoothScroll">
                                        {{ $hero->button_text }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="item"
                            style="background-image: url('{{ asset('assets/images/slider1.jpg') }}'); min-height:400px;">
                            <div class="caption">
                                <div class="col-md-offset-1 col-md-10 text-center">
                                    <h3>Let's make your life happier</h3>
                                    <h1>Healthy Living</h1>
                                    <a href="#about" class="section-btn btn btn-default smoothScroll">
                                        Learn More
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT -->
    <section id="about"
        style="background: url('{{ $about && $about->photo ? asset('storage/' . $about->photo) : asset('assets/images/about-bg.jpg') }}') no-repeat top center;
        background-size: cover; padding-top:150px; padding-bottom:150px;">
        <br>
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-sm-6">
                    <h2 class="wow fadeInUp" data-wow-delay="0.6s">
                        Welcome to Your <i class="fa fa-h-square"></i>ealth Center
                    </h2>
                    @if ($about)
                        <div class="about-info">
                            <div class="wow fadeInUp" data-wow-delay="0.8s">
                                <p>{{ $about->description }}</p>
                            </div>
                        </div>
                </div>
            @else
                <div class="col-md-6 col-sm-6">
                    <p class="text-white">Belum ada data about.</p>
                </div>
                @endif
            </div>
        </div>
        <br>
    </section>

    <!-- TEAM -->
    <section id="team" data-stellar-background-ratio="1">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="about-info">
                        <h2 class="wow fadeInUp" data-wow-delay="0.1s">Our Doctors</h2>
                    </div>
                </div>

                <div class="clearfix"></div>

                @forelse ($teams as $team)
                    <div class="col-md-4 col-sm-6">
                        <div class="team-thumb wow fadeInUp" style="border-radius: 10px"
                            data-wow-delay="0.{{ $loop->iteration * 2 }}s">
                            <img src="{{ $team->photo ? asset('storage/' . $team->photo) : asset('assets/images/default-bg.jpg') }}"
                                class="img-responsive img-fill" alt="{{ $team->name }}">

                            <div class="team-info">
                                <h3>{{ $team->name }}</h3>
                                <p>{{ $team->speciality }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    {{-- <div class="col-lg-12 text-center">
                        <p>Belum ada data dokter.</p>
                    </div> --}}
                    <div class="col-md-4 col-sm-6">
                        <div class="team-thumb wow fadeInUp" style="border-radius: 10px" data-wow-delay="0.4s">
                            <img src="{{ asset('assets/images/team-image1.jpg') }}" class="img-responsive img-fill"
                                alt="" />

                            <div class="team-info">
                                <h3>Nate Baston</h3>
                                <p>General Principal</p>
                                <div class="team-contact-info">
                                    <p><i class="fa fa-phone"></i> 010-020-0120</p>
                                    <p>
                                        <i class="fa fa-envelope-o"></i>
                                        <a href="#">general@company.com</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 col-sm-6">
                        <div class="team-thumb wow fadeInUp" style="border-radius: 10px" data-wow-delay="0.4s">
                            <img src="{{ asset('assets/images/team-image2.jpg') }}" class="img-responsive img-fill"
                                alt="" />

                            <div class="team-info">
                                <h3>Jason Stewart</h3>
                                <p>Pregnancy</p>
                                <div class="team-contact-info">
                                    <p><i class="fa fa-phone"></i> 010-070-0170</p>
                                    <p>
                                        <i class="fa fa-envelope-o"></i>
                                        <a href="#">pregnancy@company.com</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 col-sm-6">
                        <div class="team-thumb wow fadeInUp" style="border-radius: 10px" data-wow-delay="0.6s">
                            <img src="{{ asset('assets/images/team-image3.jpg') }}" class="img-responsive img-fill"
                                alt="" />

                            <div class="team-info">
                                <h3>Miasha Nakahara</h3>
                                <p>Cardiology</p>
                                <div class="team-contact-info">
                                    <p><i class="fa fa-phone"></i> 010-040-0140</p>
                                    <p>
                                        <i class="fa fa-envelope-o"></i>
                                        <a href="#">cardio@company.com</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforelse

            </div>
        </div>
        <br>
    </section>

    <!-- GALLERY -->
    <section id="gallery">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-sm-12 text-center">
                    <div class="section-title wow fadeInUp">
                        <h2>Gallery</h2>
                    </div>
                </div>

                @forelse ($galleries as $gal)
                    <div class="col-md-4 col-sm-6 ">
                        <div class="news-thumb wow fadeInUp">
                            <img src="{{ asset('storage/' . $gal->photo) }}" class="img-responsive" alt="">
                            <div class="news-info">
                                <h3>{{ $gal->title }}</h3>
                                <p>{{ $gal->description }}</p>
                            </div>
                        </div>
                    </div>

                @empty
                    <div class="col-lg-4">
                        <div class="news-thumb wow fadeInUp">
                            <img src="{{ asset('assets/images/dokter-vaksin.jpg') }}" class="img-responsive"
                                alt="">
                            <div class="news-info">
                                <h3>Dokumentasi Dokter Umum</h3>
                                <p>dokter sedang menyuntikan vaksin kepada pasien</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="news-thumb wow fadeInUp">
                            <img src="{{ asset('assets/images/dokter-persalinan.jpg') }}" class="img-responsive"
                                alt="">
                            <div class="news-info">
                                <h3>Dokumentasi Dokter Bidan</h3>
                                <p>dokter sedang mengecek kondisi pasien setelah persalinan</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="news-thumb wow fadeInUp">
                            <img src="{{ asset('assets/images/dokter-bedah.jpg') }}" class="img-responsive"
                                alt="">
                            <div class="news-info">
                                <h3>Dokumentasi Dokter Bedah</h3>
                                <p>dokter sedang melakukan operasi bedah pasien</p>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section id="testimonials" class="py-5 bg-light">
        <div class="container">
            <div class="row mb-4">
                <div class="col text-center wow fadeInUp">
                    <h2>Testimonials</h2>
                    <p class="text-muted">Apa kata pasien kami</p>
                </div>
            </div>
            <div class="scroll-row">
                @forelse ($testimonials as $testi)
                    <div class="card h-100 text-center p-3 mx-2 wow fadeInUp"
                        style="min-width: 250px; max-width: 250px; flex: 0 0 auto;">
                        <img src="{{ $testi->photo ? asset('storage/' . $testi->photo) : asset('assets/images/default-user.png') }}"
                            class="rounded-circle mx-auto mb-3 img-fill" width="100" height="100"
                            alt="{{ $testi->name }}">
                        <h5>{{ $testi->name }}</h5>
                        <p class="text-muted">"{{ $testi->detail }}"</p>
                        <div class="text-warning">
                            @for ($i = 1; $i <= 5; $i++)
                                {!! $i <= $testi->rating ? '★' : '☆' !!}
                            @endfor
                        </div>
                    </div>
                @empty
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 text-center p-3 wow fadeInUp">
                            <img src="{{ asset('assets/images/santoso-dia-chan.jpeg') }}"
                                class="rounded-circle mx-auto mb-3 img-fill" width="100" height="100"
                                alt="">
                            <h5>Santoso Berlian</h5>
                            <p class="text-muted">"tempatnya lumayan bagus,nyaman,aman"</p>
                            <div class="text-warning">
                                ★★★★
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="card h-100 text-center p-3 wow fadeInUp">
                            <img src="{{ asset('assets/images/hacimi.jpeg') }}"
                                class="rounded-circle mx-auto mb-3 img-fill" width="100" height="100"
                                alt="">
                            <h5>Hacimi BPJS</h5>
                            <p class="text-muted">"ngeri lah takut suntikan"</p>
                            <div class="text-warning">
                                ★
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="card h-100 text-center p-3">
                            <img src="{{ asset('assets/images/kaichou.jpeg') }}"
                                class="rounded-circle mx-auto mb-3 img-fill" width="100" height="100"
                                alt="">
                            <h5>Kaichou</h5>
                            <p class="text-muted">"udah langganan, soalnya gratis"</p>
                            <div class="text-warning">
                                ★★★★★
                            </div>
                        </div>
                    </div>
                @endforelse

            </div>
        </div>
        <br><br><br><br><br><br>
    </section>

    <!-- SERVICES -->
    <section id="services" data-stellar-background-ratio="1">
        <div class="container">
            <div class="row">

                <div class="col-md-12 col-sm-12">
                    <!-- SECTION TITLE -->
                    <div class="section-title wow fadeInUp" data-wow-delay="0.1s">
                        <h2 class="col text-center">Our Services</h2>
                        <p style="text-align: center;">We provide professional healthcare services for your needs</p>
                    </div>
                </div>

                <div class="row align-items-stretch">
                    @forelse ($services as $index => $service)
                        <div class="col-md-4 col-sm-6 d-flex">
                            <div class="news-thumb wow fadeInUp w-100" data-wow-delay="{{ 0.2 + $index * 0.2 }}s">
                                <img src="{{ $service->photo ? asset('storage/' . $service->photo) : asset('assets/images/default-service.jpg') }}"
                                    class="img-responsive" alt="{{ $service->title }}">
                                <div class="service-info">
                                    <h3>{{ $service->title }}</h3>
                                    <p>{{ $service->description }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <!-- contoh default -->
                        <div class="col-md-4 col-sm-6 d-flex">
                            <div class="news-thumb wow fadeInUp w-100">
                                <img src="{{ asset('assets/images/pelayanan-umum.jpg') }}" class="img-responsive"
                                    alt="">
                                <div class="news-info service-info">
                                    <h3>Pelayanan Umum</h3>
                                    <p>Rawat jalan, penyakit dalam, bedah, dll.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6 d-flex">
                            <div class="news-thumb wow fadeInUp w-100">
                                <img src="{{ asset('assets/images/pelayanan-bidan.jpg') }}" class="img-responsive"
                                    alt="">
                                <div class="news-info service-info">
                                    <h3>Pelayanan Bidan</h3>
                                    <p>Spesialis Anak & Kandungan</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6 d-flex">
                            <div class="news-thumb wow fadeInUp w-100">
                                <img src="{{ asset('assets/images/pelayanan-khusus.jpg') }}" class="img-responsive"
                                    alt="">
                                <div class="news-info service-info">
                                    <h3>Pelayanan Khusus</h3>
                                    <p>Psikiatri/psikologi klinis, cek kesehatan, dll.</p>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>

            </div>
        </div>
        <br><br><br>
    </section>

    <!-- SEJARAH -->
    <section id="sejarah" data-stellar-background-ratio="0.5">
        <div class="container">
            <div class="row">

                <div class="col-md-8 col-sm-7">
                    <div class="news-detail-thumb">
                        <div class="news-image">
                            <img src="{{ $sejarah && $sejarah->photo ? asset('storage/' . $sejarah->photo) : asset('assets/images/bg-rs.jpg') }}"
                                class="img-responsive" alt="">
                        </div>
                        <br>
                    </div>
                </div>

                <div class="col-md-4 col-sm-5">
                    <div class="news-sidebar">
                        <div class="news-author">
                            <h4>{{ $sejarah->title ?? 'Sejarah Klinik' }}</h4>
                            <p>{{ $sejarah->description ?? 'Belum ada deskripsi sejarah.' }}</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- PARTNERS -->
    <section id="partners" data-stellar-background-ratio="1">
        <br>
        <div class="container">
            <div class="row">

                <div class="col-md-12 col-sm-12">
                    <!-- SECTION TITLE -->
                    <div class="section-title text-center wow fadeInUp" data-wow-delay="0.1s">
                        <h2>Our Partners</h2>
                        <p>We collaborate with trusted institutions to deliver the best healthcare services.</p>
                    </div>
                </div>

                @forelse ($partners as $partner)
                    <div class="col-md-4 col-sm-6">
                        <div class="partner-thumb wow fadeInUp" data-wow-delay="0.2s">
                            <img src="{{ $partner->photo ? asset('storage/' . $partner->photo) : asset('assets/images/default-partner.jpg') }}"
                                class="img-responsive" alt="{{ $partner->name }}">
                            <div class="partner-info">
                                <h3>{{ $partner->name }}</h3>
                                <p>{{ $partner->description }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-md-4 col-sm-6">
                        <div class="partner-thumb wow fadeInUp" data-wow-delay="0.2s">
                            <img src="{{ asset('assets/images/partner-hp.jpg') }}" class="img-responsive img-fill"
                                alt="">
                            <div class="partner-info">
                                <h3>Partner 1</h3>
                                <p>Belum ada deskripsi</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <div class="partner-thumb wow fadeInUp" data-wow-delay="0.2s">
                            <img src="{{ asset('assets/images/partner-p.jpg') }}" class="img-responsive img-fill"
                                alt="">
                            <div class="partner-info">
                                <h3>Partner 2</h3>
                                <p>Belum ada deskripsi</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <div class="partner-thumb wow fadeInUp" data-wow-delay="0.2s">
                            <img src="{{ asset('assets/images/partner-sip.jpg') }}" class="img-responsive img-fill"
                                alt="">
                            <div class="partner-info">
                                <h3>Partner 3</h3>
                                <p>Belum ada deskripsi</p>
                            </div>
                        </div>
                    </div>
                @endforelse

            </div>
        </div>
        <br><br><br>
    </section>

    <!-- MAKE AN APPOINTMENT -->
    <section id="appointment" data-stellar-background-ratio="3">
        <div class="container">
            <div class="row">

                <div class="col-md-6 col-sm-6 wow fadeInUp">
                    <img src="{{ asset('assets/images/appointment-image.jpg') }}" class="img-responsive" alt="">
                </div>

                <div class="col-md-6 col-sm-6">
                    <!-- ALERT SUCCESS -->
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- ALERT ERROR -->
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- CONTACT FORM -->
                    <form id="appointment-form" role="form" method="post" action="{{ route('fronthero.store') }}">
                        @csrf
                        <div class="section-title wow fadeInUp" data-wow-delay="0.4s">
                            <h2>Make an appointment</h2>
                        </div>

                        <div class="wow fadeInUp" data-wow-delay="0.8s">
                            <div class="col-md-6 col-sm-6">
                                <label for="first_name">First Name</label>
                                <input type="text" class="form-control" id="first_name" name="first_name"
                                    placeholder="first Name">
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <label for="last_name">Last Name</label>
                                <input type="text" class="form-control" id="last_name" name="last_name"
                                    placeholder="Last Name">
                            </div>
                            <div class="col-md-12 col-sm-6">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    placeholder="Your Email">
                            </div>
                            <div class="col-md-12 col-sm-6">
                                <label for="subject">Subject</label>
                                <input type="text" class="form-control" id="subject" name="subject"
                                    placeholder="Subject">
                            </div>
                            <div class="col-md-12 col-sm-12">
                                <label for="description">Description</label>
                                <textarea class="form-control" rows="5" id="description" name="description" placeholder="Description"></textarea>
                                <button type="submit" class="form-control" id="cf-submit" name="submit">Submit
                                    Button</button>
                            </div>
                        </div>
                    </form>
                    @if (session('success'))
                        <script>
                            alert("{{ session('success') }}");
                        </script>
                    @endif

                </div>

            </div>
        </div>
    </section>

    <!-- GOOGLE MAP -->
    <section id="contact">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3647.3030413476204!2d100.5641230193719!3d13.757206847615207!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xf51ce6427b7918fc!2sG+Tower!5e0!3m2!1sen!2sth!4v1510722015945"
            width="100%" height="350" frameborder="0" style="border:0" allowfullscreen></iframe>
    </section>
@endsection

<!-- FOOTER -->
<footer data-stellar-background-ratio="5">
    <div class="container">
        <div class="row">

            <div class="col-md-4 col-sm-4">
                <div class="footer-thumb">
                    <h4 class="wow fadeInUp" data-wow-delay="0.4s">Contact Info</h4>
                    <p>Fusce at libero iaculis, venenatis augue quis, pharetra lorem. Curabitur ut dolor eu elit
                        consequat ultricies.</p>

                    <div class="contact-info">
                        <p><i class="fa fa-phone"></i> 010-070-0170</p>
                        <p><i class="fa fa-envelope-o"></i> <a href="#">info@company.com</a></p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-sm-4">
                <div class="footer-thumb">
                    <div class="opening-hours">
                        <h4 class="wow fadeInUp" data-wow-delay="0.4s">Opening Hours</h4>
                        <p>Monday - Friday <span>06:00 AM - 10:00 PM</span></p>
                        <p>Saturday <span>09:00 AM - 08:00 PM</span></p>
                        <p>Sunday <span>Closed</span></p>
                    </div>
                </div>
            </div>

            <!-- SOCIAL MEDIA LIST -->
            <!-- SOCIAL MEDIA LIST -->
            <div class="col-md-4 col-sm-4">
                <div class="footer-thumb">
                    <h4 class="wow fadeInUp" data-wow-delay="0.4s">Follow Us</h4>
                    <ul class="list-unstyled">
                        @forelse ($mediasocials as $media)
                            <li class="media mb-3">
                                <img src="{{ $media->photo ? asset('storage/' . $media->photo) : asset('assets/images/default-icon.png') }}"
                                    class="mr-3 rounded-circle img-circle" width="40" height="40"
                                    alt="{{ $media->name_mediasocial ?? 'Social Media' }}">
                                <div class="media-body">
                                    <a href="{{ $media->link ?? '#' }}" target="_blank">
                                        <strong>{{ $media->name_account ?? 'Unknown Account' }}</strong>
                                    </a><br>
                                    <small class="text-muted">{{ $media->name_mediasocial ?? 'Unknown Media' }}</small>
                                </div>
                            </li>
                        @empty
                            @php
                                $dummyMedias = [
                                    ['name_account' => 'Sample FB', 'name_mediasocial' => 'Facebook', 'link' => '#'],
                                    ['name_account' => 'Sample IG', 'name_mediasocial' => 'Instagram', 'link' => '#'],
                                    ['name_account' => 'Sample YT', 'name_mediasocial' => 'YouTube', 'link' => '#'],
                                ];
                            @endphp

                            @foreach ($dummyMedias as $dummy)
                                <li class="media mb-3">
                                    <img src="{{ asset('assets/images/kaichou.jpeg') }}"
                                        class="mr-3 rounded-circle img-circle" width="40" height="40"
                                        alt="{{ $dummy['name_mediasocial'] }}">
                                    <div class="media-body">
                                        <a href="{{ $dummy['link'] }}" target="_blank">
                                            <strong>{{ $dummy['name_account'] }}</strong>
                                        </a><br>
                                        <small class="text-muted">{{ $dummy['name_mediasocial'] }}</small>
                                    </div>
                                </li>
                            @endforeach
                        @endforelse
                    </ul>
                </div>
            </div>



            <div class="col-md-12 col-sm-12 border-top">
                <div class="col-lg-5 col-sm-6">
                    <div class="copyright-text">
                        <p>Copyright Healthcenter</p>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6">
                    <div class="footer-link">
                        <a href="#gallery">Gallery</a>
                        <a href="#testimonials">Testimonials</a>
                    </div>
                </div>
                <div class="col-md-1 col-sm-2 text-align-center">
                    <div class="angle-up-btn">
                        <a href="#top" class="smoothScroll wow fadeInUp" data-wow-delay="1.2s"><i
                                class="fa fa-angle-up"></i></a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</footer>

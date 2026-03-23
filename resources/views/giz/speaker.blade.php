@extends('giz.layouts.app')

@section('css')
<style>
    /* Consistent Green Color Theme */
    :root {
        --primary-green: #27ae60;
        --dark-green: #2e7d32;
        --light-green: #4caf50;
        --success-green: #2ecc71;
        --accent-green: #219653;
        --dark-blue: #1a535c;
        --light-bg: #f8f9fa;
        --gradient-primary: linear-gradient(135deg, #1a535c, #27ae60, #4caf50);
        --gradient-secondary: linear-gradient(135deg, #2e7d32, #27ae60);
    }

    /* Enhanced Breadcrumb Section */
    .breadcumb-wrapper {
        position: relative;
        background: var(--gradient-primary);
    }

    .breadcumb-wrapper::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="%23ffffff" opacity="0.03"><polygon points="0,0 1000,50 1000,100 0,100"/></svg>');
        background-size: cover;
    }

    .breadcumb-title {
        color: white;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        font-weight: 700;
    }

    .breadcumb-menu a {
        color: rgba(255, 255, 255, 0.9);
        transition: color 0.3s;
    }

    .breadcumb-menu a:hover {
        color: white;
    }

    /* Enhanced Title Area */
    .subtitle-container {
        position: relative;
        margin-top: 30px;
        margin-bottom: 2rem;
        display: flex;
        justify-content: center;
        width: 100%;
    }

    .sec-subtitle2 {
        color: var(--primary-green);
        font-weight: 600;
        letter-spacing: 1px;
        text-transform: uppercase;
        font-size: 1.1rem;
        display: inline-block;
        padding: 0.75rem 2rem;
        background: linear-gradient(135deg, #e8f5e8, #f1f8e9);
        border-radius: 50px;
        border: 2px solid #c8e6c9;
        position: relative;
        text-align: center;
        box-shadow: 0 4px 15px rgba(39, 174, 96, 0.15);
    }

    .sec-subtitle2::before {
        content: '';
        position: absolute;
        top: 50%;
        left: -15px;
        width: 8px;
        height: 8px;
        background: var(--primary-green);
        border-radius: 50%;
        transform: translateY(-50%);
    }

    .sec-subtitle2::after {
        content: '';
        position: absolute;
        top: 50%;
        right: -15px;
        width: 8px;
        height: 8px;
        background: var(--primary-green);
        border-radius: 50%;
        transform: translateY(-50%);
    }

    /* Enhanced Speaker Profile */
    .speaker-profile {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.1);
        padding: 3rem;
        border: 1px solid rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
    }

    .speaker-photo-wrap {
        width: 100%;
        max-width: 300px;
        height: 350px;
        border-radius: 1rem;
        overflow: hidden;
        margin-inline: auto;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        border: 3px solid white;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .speaker-photo {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.3s ease;
    }

    .speaker-photo:hover {
        transform: scale(1.05);
    }

    /* Fix for image display */
    .speaker-photo-wrap img,
    .team-img img {
        opacity: 1 !important;
        visibility: visible !important;
        display: block !important;
    }

    /* Speaker Details Enhancement */
    .speaker-details h2 {
        color: var(--dark-blue);
        font-weight: 700;
        font-size: 2.2rem;
        margin-bottom: 0.5rem;
    }

    .speaker-designation {
        color: var(--primary-green);
        font-weight: 600;
        font-size: 1.2rem;
        margin-bottom: 1.5rem;
    }

    .speaker-organization {
        color: var(--dark-blue);
        font-size: 1.1rem;
        line-height: 1.6;
        margin-bottom: 2rem;
        padding: 1.5rem;
        background: linear-gradient(135deg, #f1f8e9, #e8f5e8);
        border-radius: 12px;
        border-left: 4px solid var(--primary-green);
    }

    /* Enhanced Team/Speakers Section */
    .team-style2 {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        margin-bottom: 30px;
        margin-top: 30px;
    }

    .team-style2:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .team-style2 .team-img {
        width: 100%;
        height: 250px;
        overflow: hidden;
        border-radius: 16px 16px 0 0;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .team-style2 .team-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
        transition: transform 0.3s ease;
    }

    .team-style2:hover .team-img img {
        transform: scale(1.1);
    }

    .team-style2 .team-content {
        /* height: 130px; */
        padding: 1.5rem;
        background: var(--gradient-secondary);
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .team-style2 .team-name {
        color: white;
        font-weight: 600;
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
        line-height: 1.3;
    }

    .team-style2 .team-degi {
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.9rem;
        line-height: 1.4;
    }

    /* Enhanced Buttons */
    .vs-btn {
        padding: 0.8rem 1.5rem;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: none;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--primary-green);
        color: white;
        box-shadow: 0 4px 15px rgba(39, 174, 96, 0.3);
    }

    .vs-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(39, 174, 96, 0.4);
        color: white;
        background: var(--dark-green);
    }

    .sec-btns {
        display: flex;
        gap: 1rem;
    }

    /* Section Title Enhancement */
    .title-area .sec-subtitle {
        color: var(--primary-green);
        font-weight: 600;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-bottom: 1rem;
        display: inline-block;
    }

    .title-area .sec-title {
        color: var(--dark-blue);
        font-weight: 700;
        font-size: 2.5rem;
        line-height: 1.2;
    }

    /* World-Class Modal Styling */
    .modal {
        display: none;
        position: fixed;
        z-index: 10000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.7);
        backdrop-filter: blur(5px);
        animation: fadeIn 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .modal-content {
        background: linear-gradient(135deg, #fff 0%, #f8f9fa 100%);
        margin: 2% auto;
        padding: 0;
        border-radius: 24px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
        width: 85%;
        max-width: 800px;
        animation: modalSlideIn 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    @keyframes modalSlideIn {
        from { 
            transform: scale(0.8) translateY(-50px);
            opacity: 0;
        }
        to { 
            transform: scale(1) translateY(0);
            opacity: 1;
        }
    }

    .modal-header {
        padding: 2rem 2.5rem;
        background: var(--gradient-secondary);
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        min-height: 80px;
    }

    .modal-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #1a535c, #27ae60, #4caf50);
    }

    .modal-header h2 {
        margin: 0;
        font-size: 1.8rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .close, .close2 {
        color: white;
        font-size: 1.8rem;
        font-weight: 300;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        line-height: 1;
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.15);
        border: 2px solid rgba(255, 255, 255, 0.3);
        position: relative;
        overflow: hidden;
    }

    .close:hover, .close2:hover {
        background: rgba(255, 255, 255, 0.25);
        border-color: rgba(255, 255, 255, 0.5);
        transform: rotate(90deg) scale(1.1);
    }

    .modal-body {
        padding: 2.5rem;
        max-height: 70vh;
        overflow-y: auto;
        line-height: 1.7;
    }

    .modal-body::-webkit-scrollbar {
        width: 6px;
    }

    .modal-body::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 3px;
    }

    .modal-body::-webkit-scrollbar-thumb {
        background: var(--primary-green);
        border-radius: 3px;
    }

    .modal-section {
        margin-bottom: 2rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid #e8f5e9;
    }

    .modal-section:last-child {
        border-bottom: none;
        margin-bottom: 0;
    }

    .modal-section h3 {
        color: var(--dark-blue);
        margin-bottom: 1rem;
        font-size: 1.3rem;
        font-weight: 600;
        display: flex;
        align-items: center;
    }

    .modal-section h3::before {
        content: '';
        display: inline-block;
        width: 8px;
        height: 8px;
        background: var(--primary-green);
        border-radius: 50%;
        margin-right: 12px;
    }

    .highlight-box {
        background: linear-gradient(135deg, #e8f5e8, #f1f8e9);
        border-left: 4px solid var(--primary-green);
        padding: 1.5rem;
        border-radius: 0 12px 12px 0;
        margin: 1.5rem 0;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .speaker-profile {
            padding: 2rem;
        }
        
        .speaker-details h2 {
            font-size: 1.8rem;
        }
        
        .modal-content {
            width: 95%;
            margin: 5% auto;
        }
        
        .modal-header {
            padding: 1.5rem;
            min-height: 70px;
        }
        
        .modal-body {
            padding: 1.5rem;
        }
        
        .modal-header h2 {
            font-size: 1.4rem;
        }

        .sec-subtitle2 {
            font-size: 0.9rem;
            padding: 0.6rem 1.5rem;
        }

        .sec-subtitle2::before,
        .sec-subtitle2::after {
            display: none;
        }

        .close, .close2 {
            width: 40px;
            height: 40px;
            font-size: 1.5rem;
        }

        .title-area .sec-title {
            font-size: 2rem;
        }

        .speaker-photo-wrap {
            height: 300px;
            max-width: 250px;
        }
    }

    /* Animation Enhancements */
    .wow {
        visibility: visible;
    }

    /* Carousel Enhancements */
    .vs-carousel {
        position: relative;
    }

    .team-style2 a {
        text-decoration: none;
        color: inherit;
        display: block;
    }

    /* Ensure image visibility */
    img {
        max-width: 100%;
        height: auto;
        display: block;
    }
</style>
@endsection

@section('content')
    

    <section class="space-top space-extra-bottom">
        @include('components.policy')
        <div class="container">
            <div class="row">
                <div class="col-xxl-6 col-xl-7 col-lg-8 col-md-10 mx-auto">
                    <div class="title-area text-center">
                        <div class="subtitle-container">
                            <span class="sec-subtitle2 wow animate__animated animate__fadeInUp" data-wow-delay="0.3s">
                                Speaker Bio
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-12 mx-auto">
                    <div class="speaker-profile border-0 mb-5 p-3 p-lg-4 aos-init aos-animate" data-aos="fade-up">
                        <div class="row g-4 align-items-start">
                            <!-- Speaker Image -->
                            <div class="col-md-4 text-center">
                                <div class="speaker-photo-wrap">
                                    <img src="{{ asset($speaker->image) }}" alt="{{ $speaker->name }}" class="speaker-photo">
                                </div>
                            </div>

                            <!-- Speaker Details -->
                            <div class="col-md-8 speaker-details">
                                <h2 class="mb-1">{{ $speaker->name }}</h2>
                                <p class="speaker-designation">{{ $speaker->designation }}</p>

                                <!-- Bio Section -->
                                <div class="bio-content mb-4">
                                    <p class="speaker-organization">
                                        {{ $speaker->organization }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="space-extra-bottom" id="Speakers">
        <div class="container">
            <div class="row justify-content-between align-items-end">
                <div class="col-lg-5">
                    <div class="title-area">
                        <span class="sec-subtitle wow animate__animated animate__fadeInUp" data-wow-delay="0.2s">
                            Invited Speakers
                        </span>
                        <h2 class="sec-title wow animate__animated animate__fadeInUp" data-wow-delay="0.2s">
                            More Distinguished Speakers
                        </h2>
                    </div>
                </div>

                <div class="col-auto wow animate__animated animate__fadeInUp" data-wow-delay="0.3s">
                    <div class="sec-btns">
                        <button class="vs-btn" data-slick-prev="#team-slider1">
                            <i class="far fa-arrow-left"></i> Prev
                        </button>
                        <button class="vs-btn" data-slick-next="#team-slider1">
                            Next <i class="far fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="row vs-carousel wow animate__animated animate__fadeInUp" data-wow-delay="0.3s" 
                 data-slide-show="4" data-lg-slide-show="2" data-md-slide-show="2" id="team-slider1">
                @foreach ($speakerz as $speaker)
                    <div class="col-lg-3">
                        <div class="team-style2">
                            <a href="{{ route('giz_speaker', $speaker->id) }}">
                                <div class="team-img">
                                    <img src="{{ asset($speaker->image) }}" alt="{{ $speaker->name }}"
                                         onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjI1MCIgdmlld0JveD0iMCAwIDMwMCAyNTAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIzMDAiIGhlaWdodD0iMjUwIiBmaWxsPSIjRjhGOUZBIi8+CjxwYXRoIGQ9Ik0xNTAgMTI1QzE2Ni41NDMgMTI1IDE4MCAxMTEuNTQzIDE4MCA5NUMxODAgNzguNDU3IDE2Ni41NDMgNjUgMTUwIDY1QzEzMy40NTcgNjUgMTIwIDc4LjQ1NyAxMjAgOTVDMTIwIDExMS41NDMgMTMzLjQ1NyAxMjUgMTUwIDEyNVoiIGZpbGw9IiNDN0Q3RTEiLz4KPHBhdGggZD0iTTEyMCAxNjVIMTgwVjE4NUgxMjBWMTY1WiIgZmlsbD0iI0M3RDdFMSIvPgo8L3N2Zz4='">
                                </div>
                                <div class="team-content">
                                    <h4 class="team-name text-white">{{ $speaker->name }}</h4>
                                    <span class="team-degi">{{ $speaker->designation }}</span>
                                </div>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Privacy Policy Modal -->
    <div id="privacyModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>🔒 Privacy Policy</h2>
                <span class="close">&times;</span>
            </div>
            <div class="modal-body">
                <div class="modal-section">
                    <h3>Your Privacy Matters</h3>
                    <p>We are committed to protecting your personal information and your right to privacy. This policy explains how we collect, use, and safeguard your information.</p>
                </div>
                <div class="modal-section">
                    <h3>Information We Collect</h3>
                    <p>We collect information that you provide directly to us when you:</p>
                    <ul>
                        <li>Register for events and create accounts</li>
                        <li>Complete your profile information</li>
                        <li>Contact our support team</li>
                        <li>Participate in event activities</li>
                    </ul>
                </div>
                <div class="highlight-box">
                    <strong>Note:</strong> Your information is protected with enterprise-grade security measures and is never shared without your consent.
                </div>
            </div>
        </div>
    </div>

    <!-- Terms & Conditions Modal -->
    <div id="termsModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>📋 Terms & Conditions</h2>
                <span class="close2">&times;</span>
            </div>
            <div class="modal-body">
                <div class="modal-section">
                    <h3>Event Participation</h3>
                    <p>By registering for our events, you agree to abide by these terms and conditions.</p>
                </div>
                <div class="modal-section">
                    <h3>Code of Conduct</h3>
                    <p>All participants are expected to maintain professional behavior and respect towards other attendees, speakers, and staff.</p>
                </div>
                <div class="highlight-box">
                    <strong>Important:</strong> Please review the complete terms and conditions before participating in any event activities.
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
<script>
    $(document).ready(function() {
        console.log('Speaker Bio Page Loaded');

        // Modal functionality
        const privacyModal = document.getElementById('privacyModal');
        const termsModal = document.getElementById('termsModal');
        const closeButtons = document.querySelectorAll('.close, .close2');

        // Function to open modal
        function openModal(modal) {
            if (modal) {
                modal.style.display = 'block';
                document.body.style.overflow = 'hidden';
            }
        }

        // Function to close modal
        function closeModal(modal) {
            if (modal) {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        }

        // Close modals when clicking on close buttons
        closeButtons.forEach(button => {
            button.addEventListener('click', function() {
                const modal = this.closest('.modal');
                closeModal(modal);
            });
        });

        // Close modals when clicking outside
        window.addEventListener('click', function(event) {
            if (event.target.classList.contains('modal')) {
                closeModal(event.target);
            }
        });

        // Close modals with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModal(privacyModal);
                closeModal(termsModal);
            }
        });

        // Initialize policy links from included component
        function initializePolicyLinks() {
            // Wait a bit for the included component to load
            setTimeout(() => {
                const policyLinks = document.querySelectorAll('a[href*="privacy"], a[href*="policy"]');
                console.log('Found policy links:', policyLinks.length);
                
                policyLinks.forEach(link => {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        console.log('Privacy policy link clicked');
                        openModal(privacyModal);
                    });
                });

                const termsLinks = document.querySelectorAll('a[href*="terms"], a[href*="conditions"]');
                console.log('Found terms links:', termsLinks.length);
                
                termsLinks.forEach(link => {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        console.log('Terms link clicked');
                        openModal(termsModal);
                    });
                });
            }, 500);
        }

        // Initialize the policy links
        initializePolicyLinks();

        // Also try initializing when the page is fully loaded
        window.addEventListener('load', initializePolicyLinks);

        // Enhanced image loading with fallback
        const images = document.querySelectorAll('img');
        images.forEach(img => {
            // Remove any opacity styling that might hide images
            img.style.opacity = '1';
            img.style.visibility = 'visible';
            
            // Add error handling for broken images
            img.addEventListener('error', function() {
                console.log('Image failed to load:', this.src);
                // The fallback is already handled by the onerror attribute in HTML
            });
            
            img.addEventListener('load', function() {
                console.log('Image loaded successfully:', this.src);
                this.style.opacity = '1';
            });
        });

        // Enhanced hover effects for team cards
        const teamCards = document.querySelectorAll('.team-style2');
        teamCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });

        // Check if images are visible
        function checkImageVisibility() {
            const mainImage = document.querySelector('.speaker-photo');
            if (mainImage) {
                console.log('Main speaker image src:', mainImage.src);
                console.log('Main speaker image complete:', mainImage.complete);
                console.log('Main speaker image naturalWidth:', mainImage.naturalWidth);
            }
        }

        // Check image visibility after page load
        setTimeout(checkImageVisibility, 1000);
    });
</script>
@endsection
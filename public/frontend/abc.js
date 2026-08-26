/* ==========================================================================
   PREMIUM GLOBAL JAVASCRIPT
   Clean, Modular & Error-Safe
========================================================================== */

document.addEventListener('DOMContentLoaded', function () {

    /* ============================================================
       1. PREMIUM VIDEO PLAYLIST LOGIC
    ============================================================ */

    const playlistItems = document.querySelectorAll('.playlist-item');
    const mainPlayer = document.getElementById('mainVideoPlayer');
    const mainTitle = document.getElementById('mainVideoTitle');

    if (playlistItems.length > 0 && mainPlayer) {

        // Set first playlist item as active
        playlistItems[0].classList.add('active-video');

        playlistItems.forEach(function (item) {

            item.addEventListener('click', function () {

                // Remove active class from all items
                playlistItems.forEach(function (el) {
                    el.classList.remove('active-video');
                });

                // Add active class to clicked item
                this.classList.add('active-video');

                // Get video URL and title
                const newUrl = this.getAttribute('data-video-url');
                const newTitle = this.getAttribute('data-video-title');

                if (!newUrl) {
                    console.warn('Video URL not found for playlist item.');
                    return;
                }

                // Build final URL
                let finalUrl = newUrl;

                // Enable autoplay for YouTube videos
                if (
                    newUrl.includes('youtube.com') ||
                    newUrl.includes('youtu.be')
                ) {
                    finalUrl +=
                        (finalUrl.includes('?') ? '&' : '?') +
                        'autoplay=1';
                }

                // Update video player
                mainPlayer.src = finalUrl;

                // Update video title
                if (mainTitle && newTitle) {
                    mainTitle.textContent = newTitle;
                }

                // Smooth scroll on mobile/tablet
                if (window.innerWidth < 992) {

                    const playerCard =
                        document.querySelector('.premium-player-card');

                    if (playerCard) {
                        playerCard.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }
            });
        });
    }


    /* ============================================================
       2. PREMIUM HERO CAROUSEL
    ============================================================ */

    const heroCarousel = document.getElementById('heroCarousel');

    if (heroCarousel) {

        // Make sure Bootstrap is available
        if (typeof bootstrap !== 'undefined' && bootstrap.Carousel) {

            new bootstrap.Carousel(heroCarousel, {
                interval: 6000,
                pause: 'hover',
                wrap: true,
                touch: true
            });

            // Re-trigger animations when slide changes
            heroCarousel.addEventListener(
                'slide.bs.carousel',
                function (event) {

                    const nextSlide = event.relatedTarget;

                    if (!nextSlide) {
                        return;
                    }

                    const animatedElements =
                        nextSlide.querySelectorAll('.animate-fade-up');

                    animatedElements.forEach(function (element) {

                        element.classList.remove('animate-fade-up');

                        // Force browser reflow
                        void element.offsetWidth;

                        element.classList.add('animate-fade-up');
                    });
                }
            );

        } else {
            console.warn(
                'Bootstrap Carousel is not available.'
            );
        }
    }


    /* ============================================================
       3. PREMIUM LIGHTBOX / IMAGE GALLERY
    ============================================================ */

    const galleryItems =
        document.querySelectorAll('.gallery-item');

    if (galleryItems.length > 0) {

        const lightbox =
            document.getElementById('customLightbox');

        const lightboxImg =
            document.getElementById('lightboxImage');

        const lightboxCaption =
            document.getElementById('lightboxCaption');

        const btnClose =
            document.getElementById('lightboxClose');

        const btnPrev =
            document.getElementById('lightboxPrev');

        const btnNext =
            document.getElementById('lightboxNext');


        // Make sure required lightbox elements exist
        if (
            lightbox &&
            lightboxImg &&
            lightboxCaption
        ) {

            let currentIndex = 0;
            const totalItems = galleryItems.length;


            /* --------------------------------------------------------
               Close Lightbox
            -------------------------------------------------------- */

            const closeLightbox = function () {

                lightbox.classList.remove('active');

                // Restore page scrolling
                document.body.style.overflow = '';
            };


            /* --------------------------------------------------------
               Update Lightbox
            -------------------------------------------------------- */

            const updateLightbox = function (index) {

                // Keep index inside valid range
                if (index < 0) {
                    index = totalItems - 1;
                }

                if (index >= totalItems) {
                    index = 0;
                }

                currentIndex = index;

                const targetItem =
                    galleryItems[index];

                if (!targetItem) {
                    return;
                }

                const src =
                    targetItem.getAttribute('data-src');

                const caption =
                    targetItem.getAttribute('data-caption') || '';

                if (!src) {
                    console.warn(
                        'Lightbox image source not found.'
                    );
                    return;
                }

                // Fade out
                lightboxImg.style.opacity = '0';

                setTimeout(function () {

                    lightboxImg.src = src;
                    lightboxCaption.textContent = caption;

                    // Fade in
                    lightboxImg.style.opacity = '1';

                }, 200);
            };


            /* --------------------------------------------------------
               Next Image
            -------------------------------------------------------- */

            const showNext = function () {

                currentIndex =
                    (currentIndex + 1) % totalItems;

                updateLightbox(currentIndex);
            };


            /* --------------------------------------------------------
               Previous Image
            -------------------------------------------------------- */

            const showPrev = function () {

                currentIndex =
                    (currentIndex - 1 + totalItems) %
                    totalItems;

                updateLightbox(currentIndex);
            };


            /* --------------------------------------------------------
               Open Lightbox
            -------------------------------------------------------- */

            galleryItems.forEach(function (item, index) {

                item.addEventListener('click', function () {

                    const dataIndex =
                        this.getAttribute('data-index');

                    currentIndex =
                        dataIndex !== null
                            ? parseInt(dataIndex, 10)
                            : index;

                    // Safety check
                    if (
                        Number.isNaN(currentIndex) ||
                        currentIndex < 0 ||
                        currentIndex >= totalItems
                    ) {
                        currentIndex = index;
                    }

                    updateLightbox(currentIndex);

                    lightbox.classList.add('active');

                    // Disable page scrolling
                    document.body.style.overflow = 'hidden';
                });
            });


            /* --------------------------------------------------------
               Button Events
            -------------------------------------------------------- */

            if (btnClose) {
                btnClose.addEventListener(
                    'click',
                    closeLightbox
                );
            }

            if (btnNext) {
                btnNext.addEventListener(
                    'click',
                    showNext
                );
            }

            if (btnPrev) {
                btnPrev.addEventListener(
                    'click',
                    showPrev
                );
            }


            /* --------------------------------------------------------
               Close When Clicking Outside Image
            -------------------------------------------------------- */

            lightbox.addEventListener(
                'click',
                function (event) {

                    if (
                        event.target === lightbox ||
                        event.target.classList.contains(
                            'lightbox-content-wrapper'
                        )
                    ) {
                        closeLightbox();
                    }
                }
            );


            /* --------------------------------------------------------
               Keyboard Navigation
            -------------------------------------------------------- */

            document.addEventListener(
                'keydown',
                function (event) {

                    if (
                        !lightbox.classList.contains('active')
                    ) {
                        return;
                    }

                    switch (event.key) {

                        case 'Escape':
                            closeLightbox();
                            break;

                        case 'ArrowRight':
                            showNext();
                            break;

                        case 'ArrowLeft':
                            showPrev();
                            break;
                    }
                }
            );
        }
    }


    /* ============================================================
       4. DONATION FORM & CONFIRMATION MODAL
    ============================================================ */

    const donationBtn =
        document.getElementById('completeDonationBtn');

    const confirmationModalEl =
        document.getElementById('confirmationModal');

    if (
        donationBtn &&
        confirmationModalEl
    ) {

        let confirmationModal = null;

        // Make sure Bootstrap Modal exists
        if (
            typeof bootstrap !== 'undefined' &&
            bootstrap.Modal
        ) {
            confirmationModal =
                new bootstrap.Modal(
                    confirmationModalEl
                );
        }


        donationBtn.addEventListener(
            'click',
            function (event) {

                event.preventDefault();

                // Get form inputs
                const firstNameInput =
                    document.getElementById('firstName');

                const lastNameInput =
                    document.getElementById('lastName');

                const emailInput =
                    document.getElementById('email');

                const messageInput =
                    document.getElementById('message');


                // Safe value extraction
                const firstName =
                    firstNameInput
                        ? firstNameInput.value.trim()
                        : '';

                const lastName =
                    lastNameInput
                        ? lastNameInput.value.trim()
                        : '';

                const email =
                    emailInput
                        ? emailInput.value.trim()
                        : '';

                const message =
                    messageInput
                        ? messageInput.value.trim()
                        : '';


                /* ----------------------------------------------------
                   Validation
                ---------------------------------------------------- */

                if (!firstName || !lastName || !email) {

                    alert(
                        'Please fill in all required fields ' +
                        '(First Name, Last Name, and Email).'
                    );

                    return;
                }


                // Basic email validation
                const emailPattern =
                    /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                if (!emailPattern.test(email)) {

                    alert(
                        'Please enter a valid email address.'
                    );

                    return;
                }


                /* ----------------------------------------------------
                   Populate Confirmation Modal
                ---------------------------------------------------- */

                const confirmName =
                    document.getElementById('confirmName');

                const confirmEmail =
                    document.getElementById('confirmEmail');

                const confirmMessage =
                    document.getElementById('confirmMessage');


                if (confirmName) {
                    confirmName.textContent =
                        `${firstName} ${lastName}`;
                }

                if (confirmEmail) {
                    confirmEmail.textContent = email;
                }

                if (confirmMessage) {
                    confirmMessage.textContent =
                        message || 'N/A';
                }


                /* ----------------------------------------------------
                   Show Modal
                ---------------------------------------------------- */

                if (confirmationModal) {

                    confirmationModal.show();

                } else {

                    console.warn(
                        'Bootstrap Modal is not available.'
                    );
                }
            }
        );
    }















    /* ============================================================
       5. DONATION PRESET AMOUNT SELECTION
    ============================================================ */

    const donationOptions =
        document.querySelectorAll('.donation-option');

    const customAmountInput =
        document.getElementById('customAmount');


    if (donationOptions.length > 0) {

        donationOptions.forEach(
            function (option) {

                /* ----------------------------------------------------
                   Click
                ---------------------------------------------------- */

                option.addEventListener(
                    'click',
                    function () {

                        // Remove active from all
                        donationOptions.forEach(
                            function (opt) {
                                opt.classList.remove('active');
                            }
                        );

                        // Add active to selected option
                        this.classList.add('active');

                        // Clear custom amount
                        if (customAmountInput) {
                            customAmountInput.value = '';
                        }
                    }
                );


                /* ----------------------------------------------------
                   Keyboard Accessibility
                ---------------------------------------------------- */

                option.addEventListener(
                    'keydown',
                    function (event) {

                        if (
                            event.key === 'Enter' ||
                            event.key === ' '
                        ) {

                            event.preventDefault();

                            this.click();
                        }
                    }
                );
            }
        );


        /* ------------------------------------------------------------
           Custom Amount Input
        ------------------------------------------------------------ */

        if (customAmountInput) {

            customAmountInput.addEventListener(
                'input',
                function () {

                    // Remove preset selection
                    donationOptions.forEach(
                        function (option) {
                            option.classList.remove('active');
                        }
                    );
                }
            );
        }
    }


    /* ============================================================
       6. SCROLL TO ASL VIDEO
    ============================================================ */

    const accessibilityBtns =
        document.querySelectorAll('.accessibility-btn');


    // Make sure third button exists
    if (accessibilityBtns.length > 2) {

        accessibilityBtns[2].addEventListener(
            'click',
            function () {

                const aslSection =
                    document.querySelector(
                        '.asl-video-section'
                    );

                if (aslSection) {

                    aslSection.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        );
    }


    /* ============================================================
       7. DOCX DOCUMENT PREVIEW USING MAMMOTH.JS
    ============================================================ */

    const docLoader =
        document.getElementById('docLoader');

    const docPreview =
        document.getElementById('docPreview');

    const docError =
        document.getElementById('docError');


    // Only run if document preview elements exist
    if (
        docLoader &&
        docPreview &&
        docError
    ) {

        // Make sure Mammoth.js is loaded
        if (
            typeof mammoth === 'undefined'
        ) {

            console.error(
                'Mammoth.js is not loaded.'
            );

            docLoader.classList.add('d-none');
            docError.classList.remove('d-none');

            return;
        }


        // Laravel asset path
     // Relative path to the public folder
const documentUrl = "/daok-profile.docx";


        /* ------------------------------------------------------------
           Fetch DOCX
        ------------------------------------------------------------ */

        fetch(documentUrl)

            .then(function (response) {

                if (!response.ok) {

                    throw new Error(
                        `Failed to load document. HTTP status: ${response.status}`
                    );
                }

                return response.arrayBuffer();
            })


            /* --------------------------------------------------------
               Convert DOCX → HTML
            -------------------------------------------------------- */

            .then(function (arrayBuffer) {

                return mammoth.convertToHtml({
                    arrayBuffer: arrayBuffer
                });
            })


            /* --------------------------------------------------------
               Display Document
            -------------------------------------------------------- */

            .then(function (result) {

                // Hide loader
                docLoader.classList.add('d-none');

                // Insert converted HTML
                docPreview.innerHTML =
                    result.value;

                // Show preview
                docPreview.classList.remove('d-none');


                // Optional: Log conversion warnings
                if (
                    result.messages &&
                    result.messages.length > 0
                ) {

                    console.warn(
                        'Mammoth conversion messages:',
                        result.messages
                    );
                }
            })


            /* --------------------------------------------------------
               Error Handling
            -------------------------------------------------------- */

            .catch(function (error) {

                console.error(
                    'Error loading DOCX document:',
                    error
                );

                // Hide loader
                docLoader.classList.add('d-none');

                // Show error state
                docError.classList.remove('d-none');
            });
    }

});

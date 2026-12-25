import { initScrollReveal } from "./scroll-reveal";

$(function ()
{

    initScrollReveal();

    if ($('.counter-number').length > 0) {

        $('.counter-number').counterUp({
            delay: 100,
            time: 3000,
            triggerOnce: true

        });
    }

    // Banner water effect initialization
    const $waterBanner = $('.show-water');
    if ($waterBanner.length > 0 && typeof $.fn.ripples === 'function') {
        try {
            $waterBanner.ripples({
                resolution: 512,
                dropRadius: 20,
                perturbance: 0.04,
                interactive: true
            });

            // Gentle ambient water drops so animation is immediately visible
            setInterval(function () {
                const x = Math.random() * $waterBanner.outerWidth();
                const y = Math.random() * $waterBanner.outerHeight();
                $waterBanner.ripples('drop', x, y, 20, 0.035);
            }, 2600);
        } catch (err) {
            // WebGL unsupported fallback: static background remains visible
        }
    }

    // Banner particles effect initialization
    if ($('#particles-js').length > 0 && typeof window.particlesJS === 'function') {
        window.particlesJS.load('particles-js', '/build/assets/vendor/particles/config.json');
    }

    // Banner parallax scroll effect
    const $parallaxBanner = $('.show-parallax');
    if ($parallaxBanner.length > 0) {
        const updateParallax = () => {
            const scrolled = window.pageYOffset || document.documentElement.scrollTop || 0;
            $parallaxBanner.css('background-position', `center ${Math.round(scrolled * 0.35)}px`);
        };
        updateParallax();
        $(window).on('scroll', updateParallax);
    }

    // Iframe popup video
    if ($('.video-popup').length > 0) {
        $('.video-popup').magnificPopup({
            type: 'iframe'
        });
    }

    if (typeof lazyLoadInstance !== 'undefined' && lazyLoadInstance) {
        $('#homeBannerSlider, #roomSlider, #feedbackSliderOne, #feedbackSliderTwo, #brandsSlideActive')
            .on('init reInit afterChange', function () {
                lazyLoadInstance.update();
            });
    }

    // Banner slick slider initialization
    if ($('#homeBannerSlider').length > 0) {
        let slider = $('#homeBannerSlider');

        slider.slick({
            autoplay: true,
            autoplaySpeed: 5000,
            dots: true,
            fade: true,
            arrows: true,
            infinite: true,
            speed: 900,
            rtl: false,
            pauseOnHover: false,
            prevArrow:
                '<span class="prev" aria-label="Previous slide"><i class="fas fa-chevron-left"></i></span>',
            nextArrow:
                '<span class="next" aria-label="Next slide"><i class="fas fa-chevron-right"></i></span>',
            responsive: [
                {
                    breakpoint: 768,
                    settings: {
                        arrows: false
                    }
                }
            ]
        });
    }

    // Featured room slider initialization
    const roomArrow = $('.room-arrows');
    var $status = $('.page-Info');
    var roomSlider = $('#roomSlider');

    roomSlider.on('init reInit afterChange', function (event, slick, currentSlide, nextSlide)
    {
        if (!slick.$dots) {
            return;
        }

        var i = (currentSlide ? currentSlide : 0) + 1;
        var statusText = i >= 10 ? i : '0' + i;

        $status.find('span.big-num').html(statusText);

    });

    roomSlider.slick({
        dots: true,
        infinite: true,
        autoplay: false,
        autoplaySpeed: 3000,
        arrows: true,
        slidesToShow: 3,
        slidesToScroll: 1,
        appendArrows: roomArrow,
        prevArrow:
            '<span class="prev"><i class="fas fa-angle-left"></i></span>',
        nextArrow:
            '<span class="next"><i class="fas fa-angle-right"></i></span>',
        responsive: [
            {
                breakpoint: 1600,
                settings: {
                    slidesToShow: 2
                }
            },
            {
                breakpoint: 700,
                settings: {
                    slidesToShow: 1
                }
            }
        ]
    });

    // Feedback Slider One
    $('#feedbackSliderOne').slick({
        dots: true,
        infinite: true,
        autoplay: false,
        autoplaySpeed: 3000,
        arrows: true,
        speed: 1500,
        slidesToShow: 2,
        slidesToScroll: 2,
        prevArrow:
            '<span class="prev"><i class="fas fa-angle-double-left"></i></span>',
        nextArrow:
            '<span class="next"><i class="fas fa-angle-double-right"></i></span>',
        responsive: [
            {
                breakpoint: 1599,
                settings: {
                    arrows: false
                }
            },
            {
                breakpoint: 991,
                settings: {
                    slidesToShow: 1,
                    arrows: false
                }
            },
            {
                breakpoint: 767,
                settings: {
                    slidesToShow: 1,
                    arrows: false
                }
            }
        ]
    });

    // Feedback Slider Two
    $('#feedbackSliderTwo').slick({
        dots: true,
        infinite: true,
        autoplay: false,
        autoplaySpeed: 3000,
        arrows: true,
        speed: 1500,
        slidesToShow: 1,
        slidesToScroll: 1,
        prevArrow:
            '<span class="prev"><i class="fas fa-angle-double-left"></i></span>',
        nextArrow:
            '<span class="next"><i class="fas fa-angle-double-right"></i></span>',
        responsive: [
            {
                breakpoint: 1200,
                settings: {
                    arrows: false
                }
            }
        ]
    });

    // Brand Slider Active
    $('#brandsSlideActive').slick({
        dots: false,
        infinite: true,
        autoplay: true,
        autoplaySpeed: 3000,
        arrows: false,
        speed: 1500,
        slidesToShow: 6,
        slidesToScroll: 1,
        responsive: [
            {
                breakpoint: 1201,
                settings: {
                    slidesToShow: 6
                }
            },
            {
                breakpoint: 992,
                settings: {
                    slidesToShow: 4
                }
            },
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: 3
                }
            },
            {
                breakpoint: 576,
                settings: {
                    slidesToShow: 2
                }
            }
        ]
    });

});

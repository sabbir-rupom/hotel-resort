import { initScrollReveal } from "./scroll-reveal";

const objOfData = { minimumFractionDigits: 2, maximumFractionDigits: 2 };

$(function ()
{
    initScrollReveal();

    // Room Details Slider
    $('.post-thumb-slider > .main-slider').slick({
        dots: false,
        infinite: false,
        autoplay: false,
        autoplaySpeed: 3000,
        arrows: true,
        slidesToShow: 1,
        slidesToScroll: 1,
        asNavFor: '.dots-slider',
        prevArrow:
            '<span class="prev"><i class="fas fa-angle-double-left"></i></span>',
        nextArrow:
            '<span class="next"><i class="fas fa-angle-double-right"></i></span>'
    });

    $('.post-thumb-slider > .dots-slider').slick({
        infinite: false,
        autoplay: false,
        autoplaySpeed: 3000,
        arrows: false,
        slidesToShow: 6,
        slidesToScroll: 1,
        asNavFor: '.main-slider',
        dots: false,
        focusOnSelect: true,
        responsive: [
            {
                breakpoint: 576,
                settings: {
                    slidesToShow: 3
                }
            }
        ]
    });

    // Room Details Slider Image Popup
    $('.post-thumb-slider > .main-slider').each(function ()
    {
        // the containers for all your galleries
        var additionalImages = $('.single-img a.main-img').not(
            '.slick-slide.slick-cloned a.main-img'
        );
        additionalImages.magnificPopup({
            type: 'image',
            gallery: {
                enabled: true
            },
            mainClass: 'mfp-fade'
        });
    });

    /**
     * --------------------------------------
     * Booking form input validation scripts
     * --------------------------------------
    */
    let timer;
    const waitTime = 500;   // Wait time in milliseconds
    const bookingForm = $('#form--bookingRequest');
    const roomRentPerNight = $('#roomPerNight').val();

    if (bookingForm.length > 0) {
        const dateRangeCheckInOut = $('#date-range');
        // Allowed guest input validations
        let inputGuest = bookingForm.find('input[name="guests"]'),
            inputNight = bookingForm.find('input[name="nights"]'),
            inputRoom = bookingForm.find('input[name="rooms"]');

        const updateRentCalculation = () => {
            const dates = (dateRangeCheckInOut.val() || '').trim();
            const parts = dates.split(/\s*-\s*/);

            if (parts.length < 2 || !parts[0] || !parts[1]) {
                $('#input--night').val('');
                $('#subtotal-amount').text('0.00');
                $('#total-amount').text('0.00');
                return;
            }

            const arrivalDate = new Date(parts[0]);
            const departureDate = new Date(parts[1]);
            const differenceInNight = Math.round((departureDate.getTime() - arrivalDate.getTime()) / (1000 * 60 * 60 * 24));

            if (!Number.isFinite(differenceInNight) || differenceInNight <= 0) {
                $('#input--night').val('');
                $('#subtotal-amount').text('0.00');
                $('#total-amount').text('0.00');
                return;
            }

            $('#input--night').val(differenceInNight);

            let numRooms = parseInt(inputRoom.val(), 10);
            let totalRent = differenceInNight * parseFloat(roomRentPerNight || 0);
            totalRent = numRooms > 0 ? totalRent * numRooms : totalRent;

            $('#subtotal-amount').text(totalRent.toLocaleString(undefined, objOfData));
            $('#total-amount').text(totalRent.toLocaleString(undefined, objOfData));

            if (bookingForm.data('validator')) {
                bookingForm.validate().element(dateRangeCheckInOut);
            }
        };

        dateRangeCheckInOut.on('change', updateRentCalculation);

        inputGuest.on('keyup change', function ()
        {
            clearTimeout(timer);
            timer = setTimeout(() =>
            {
                allowedMaxGuest(inputGuest, inputRoom);
            }, waitTime);
        });

        inputRoom.on('keyup change input', function ()
        {
            allowedMaxGuest(inputGuest, inputRoom);
            updateRentCalculation();
        });

        inputNight.on('change', function ()
        {
            bookingForm.validate().element('input#date-range');

        });

    }

});

function allowedMaxGuest(inputGuest, inputRoom)
{
    let rooms = parseInt(inputRoom.val()),
        maxGuestPerRoom = parseInt(inputGuest.data('maxguest')),
        maxAllowedGuest = maxGuestPerRoom;

    if (rooms > 0) {
        maxAllowedGuest = maxGuestPerRoom * rooms;
    }

    inputGuest.attr('max', maxAllowedGuest);

    inputGuest.closest('form').validate().element(inputGuest);

    return;
}

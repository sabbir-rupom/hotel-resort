/**
 * -----------------------------------
 * LOAD Default Assets & Vendor Files
 * -----------------------------------
 */

import.meta.glob([
    '../../images/**',
    '../../font/**',
], { eager: true, query: '?url', import: 'default' });

import 'bootstrap'

import * as Popper from '@popperjs/core'
window.Popper = Popper;

import LazyLoad from "vanilla-lazyload";
import flatpickr from "flatpickr";
import { initScrollReveal } from "./scroll-reveal";

const lazyLoadInstance = new LazyLoad();
window.lazyLoadInstance = lazyLoadInstance;

(function ($)
{
    /**
     * ----------------------------------
     * Custom Scripts
     * ----------------------------------
     */
    lazyLoadInstance.update();
    initScrollReveal();

    if ($('.nice-select').length > 0) {
        $('.nice-select').niceSelect();
    }

    if ($('nav.main-menu').length > 0) {
        // Mobile nav menu handle process
        $('.header-menu-area .navbar-toggler').on('click', function ()
        {
            $('.mobile-menu').slideToggle();
            let icon = $(this).find('i.fas');

            if (icon.hasClass('fa-bars')) {
                icon.removeClass('fa-bars').addClass('fa-times');
            } else {
                icon.removeClass('fa-times').addClass('fa-bars');
            }

        });

        $('.mobile-nav li.have-submenu').on('click', function (e)
        {

            e.stopPropagation();

            $(this).children('ul.submenu').slideToggle();
            let icon = $(this).children('a').find('i.fas');
            if (icon.hasClass('fa-plus')) {
                icon.removeClass('fa-plus').addClass('fa-minus');
            } else {
                icon.removeClass('fa-minus').addClass('fa-plus');
            }
        });

    }

    if ($('.user-sidebar-toggler').length > 0) {
        $('.user-sidebar-toggler').on('click', function ()
        {
            $('.user-sidebar').addClass('active');
        });
        $('.user-sidebar .sidebar-close').on('click', function ()
        {
            $('.user-sidebar').removeClass('active');
        });
    }

    if ($('a.gallery-item').length > 0) {
        // Gallery image magnific popup
        $('a.gallery-item').magnificPopup({
            type: 'image',
            gallery: {
                enabled: true
            }
        });

        // Show hide filtered gallery images
        $('.gallery-filter li[data-filter]').on('click', function ()
        {
            $(this).addClass('active').siblings().removeClass('active');
            let filter = $(this).data('filter');

            if (filter && filter !== '*') {
                $('.gallery-item-box').not(filter).fadeOut(200);
                $('.gallery-item-box' + filter + ':hidden').fadeIn();
            } else {
                $('.gallery-item-box:hidden').fadeIn(200);
            }
        });
    }

    if ($('input.pick-daterange').length > 0) {
        const formatYmd = (d) => {
            const y = d.getFullYear();
            const m = String(d.getMonth() + 1).padStart(2, '0');
            const day = String(d.getDate()).padStart(2, '0');
            return `${y}/${m}/${day}`;
        };

        document.querySelectorAll('input.pick-daterange').forEach((input) => {
            flatpickr(input, {
                mode: 'range',
                minDate: 'today',
                dateFormat: 'Y/m/d',
                onChange: function (selectedDates) {
                    if (selectedDates.length === 2) {
                        input.value = `${formatYmd(selectedDates[0])} - ${formatYmd(selectedDates[1])}`;
                        $(input).trigger('change');
                    } else if (selectedDates.length === 0) {
                        input.value = '';
                        $(input).trigger('change');
                    }
                },
            });
        });
    }

    if ($('.toggle-view').length > 0) {
        $('.toggle-view').on('click', function ()
        {
            let target = $(this).data('target');

            if ($(this).find('i.fa-plus').length > 0) {
                $(this).find('i.fa-plus').removeClass('fa-plus').addClass('fa-minus');
            } else if ($(this).find('i.fa-minus').length > 0) {
                $(this).find('i.fa-minus').removeClass('fa-minus').addClass('fa-plus');
            }

            $(target).slideToggle();
        });
    }

    /**
     * Form Validation script
     */
    if ($('form.need-validation').length > 0) {
        $('form.need-validation').validate();
    }
    ///////////////////////////////
})(jQuery);

function popupAnnouncement($this)
{
    let closedPopups = [];
    if (sessionStorage.getItem('closedPopups')) {
        closedPopups = JSON.parse(sessionStorage.getItem('closedPopups'));
    }

    // if the popup is not in closedPopups Array
    if (closedPopups.indexOf($this.data('popup_id')) == -1) {
        let popupDelay = $this.data('popup_delay');

        setTimeout(function ()
        {
            $('#' + $this.attr('id')).show();

            jQuery.magnificPopup.open({
                items: { src: '#' + $this.attr('id') },
                type: 'inline',
                callbacks: {
                    afterClose: function ()
                    {
                        // after the popup is closed, store it in the sessionStorage & show next popup
                        closedPopups.push($this.data('popup_id'));
                        sessionStorage.setItem('closedPopups', JSON.stringify(closedPopups));


                        if ($this.next('.popup-wrapper').length > 0) {
                            popupAnnouncement($this.next('.popup-wrapper'));
                        }
                    }
                }
            }, 0);
        }, popupDelay);
    } else {
        if ($this.next('.popup-wrapper').length > 0) {
            popupAnnouncement($this.next('.popup-wrapper'));
        }
    }
}

$(window).on('load', function (event)
{
    if ($(".popup-wrapper").length > 0) {
        let $firstPopup = $(".popup-wrapper").eq(0);
        popupAnnouncement($firstPopup);
    }

    $('#preLoader').fadeOut(500);
});


/**
 * -------------------------------------
 * 'Back To Top' Handle Animated Process
 * -------------------------------------
 */
$(function ()
{
    const syncScrollUi = () => {
        let scroll = $(window).scrollTop();
        if (scroll > 250) {
            $('.back-top').fadeIn(200);
            $('.header-menu-area').addClass('sticky');
            $('header .container-fluid').addClass('sticky');
        } else {
            $('.back-top').fadeOut(200);
            $('.header-menu-area').removeClass('sticky');
            $('header .container-fluid').removeClass('sticky');
        }
    };

    syncScrollUi();
    $(window).on('scroll', syncScrollUi);

    $('.back-to-top').on('click', function (event)
    {
        event.preventDefault();

        $('html, body').animate({
            scrollTop: 0
        }, 250);
    });

    /** Cookie Manipulation START **/
    $('.cookies-btn.policy').on('click', function ()
    {
        let url = $(this).data('url');
        if (url) {

            $.get(url, function (response)
            {
                $('.cookies-card').fadeOut('fast');
                localStorage.setItem('cookieAccept', '1');
            });
        }
    });

    const cookieAccept = localStorage.getItem('cookieAccept')
    if (!cookieAccept) {
        setTimeout(function ()
        {
            $('.cookies-card').fadeIn('slow');
        }, 2000);
    }
    /** Cookie Manipulation END **/

    // Authentication form action handle script JS
    $('span.input-eye').on('click', function ()
    {
        let parent = $(this).parents('.input-wrap');
        $(this).hide();
        parent.find('span.input-lock').show();
        parent.find('input[type=password]').attr('type', 'text');
    });
    $('span.input-lock').on('click', function ()
    {
        let parent = $(this).parents('.input-wrap');
        $(this).hide();
        parent.find('span.input-eye').show();
        parent.find('input[type=text]').attr('type', 'password');
    });
});
////////////////////////////////////////

"use strict";

(function ($)
{
    const initialMobileCode = typeof window.mobileCode !== 'undefined' ? window.mobileCode : false;

    if (initialMobileCode) {
        $(`option[data-code="${initialMobileCode}"]`).prop('selected', true);
    }

    $('select[name=country]').on('change', function ()
    {
        $('input[name=mobile_code]').val($('select[name=country] :selected').data('mobile_code'));
        $('input[name=country_code]').val($('select[name=country] :selected').data('code'));
        $('.mobile-code').text('+' + ($('select[name=country] :selected').data('mobile_code') || ''));
    });

    if ($('select[name=country]').length > 0) {
        $('input[name=mobile_code]').val($('select[name=country] :selected').data('mobile_code'));
        $('input[name=country_code]').val($('select[name=country] :selected').data('code'));
        $('.mobile-code').text('+' + ($('select[name=country] :selected').data('mobile_code') || ''));
    }

    if (typeof window.securePasswordNeeded !== 'undefined' && window.securePasswordNeeded) {
        $('input[name=password]').on('input', function ()
        {
            securePassword($(this));
        });

        $('input[name=password]').on('focus', function ()
        {
            $(this).parents('.secure-password-popup').addClass('hover-input-popup');
        });
        $('input[name=password]').on('blur', function ()
        {
            $(this).parents('.secure-password-popup').removeClass('hover-input-popup');
        });
    }

    $('.checkUser').on('focusout', function ()
    {
        const url = $(this).data('url');
        if (!url) {
            return;
        }
        const value = $(this).val();
        const token = $('meta[name="csrf-token"]').attr('content');
        let data = null;

        if ($(this).attr('name') == 'mobile') {
            const mobile = `${$('.mobile-code').text().substr(1)}${value}`;
            data = { mobile: mobile, _token: token };
        } else if ($(this).attr('name') == 'email') {
            data = { email: value, _token: token };
        } else if ($(this).attr('name') == 'username') {
            data = { username: value, _token: token };
        }

        if (!data) {
            return;
        }

        $.post(url, data, function (response)
        {
            if (response.data != false) {
                $(`.${response.type}Exist`).text(`${response.type} already exist`);
            } else {
                $(`.${response.type}Exist`).text('');
            }
        });
    });
})(jQuery);

function securePassword(input)
{
    const password = input.val() || '';
    const checks = [
        ['.capital', /[A-Z]/.test(password)],
        ['.lower', /[a-z]/.test(password)],
        ['.number', /[0-9]/.test(password)],
        ['.special', /[`!@#$%^&*()_+\-=[\]{};':"\\|,.<>/?~]/.test(password)],
        ['.minimum', password.length >= 6],
    ];

    checks.forEach(([selector, passed]) => {
        $(selector).toggleClass('success', passed).toggleClass('error', !passed);
    });
}

window.securePassword = securePassword;
window.secure_password = securePassword;

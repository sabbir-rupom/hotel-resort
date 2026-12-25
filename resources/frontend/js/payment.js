$(function ()
{
    if ($('#select--paymentGateway').length > 0) {
        $('#select--paymentGateway').on('change', function ()
        {
            // get the selected offline payment gateway id
            let gatewayCode = $(this).val(), gatewayData = $(this).find('option:selected').data(), keyword = null;

            if (gatewayData.keyword) {
                keyword = gatewayData.keyword;
            }

            // show or hide the attachment input field for offline payment gateway

            if (keyword === 'stripe') {
                $("#tab-stripe").removeClass('d-none');
                $("#tab-stripe").addClass('d-block');

                $('#gateway-description').removeClass('d-block').addClass('d-none');
                $('#gateway-form').removeClass('d-block').addClass('d-none');
            } else {
                $("#tab-stripe").removeClass('d-block').addClass('d-none');

                // change string type to integer type
                gatewayCode = parseInt(gatewayCode);
                gatewayData = gatewayData.info;

                // loop to check which element's id match with selected offline payment's id
                if (gatewayData) {

                    if (gatewayCode == gatewayData.code) {
                        if (gatewayData.description.length > 0) {
                            $('#gateway-description').removeClass('d-none');
                            $('#gateway-description').html(gatewayData.description);
                        } else {
                            $('#gateway-description').addClass('d-none');
                        }

                        if (gatewayData.form && gatewayData.form.id) {
                            $('#gateway-form').removeClass('d-none').html(generateForm(gatewayData.form.form_data));
                        } else {
                            $('#gateway-form').addClass('d-none').html('');
                        }

                    } else {
                        $('#gateway-description').addClass('d-none');
                        $('#gateway-form').addClass('d-none');
                    }
                } else {
                    $('#gateway-form').addClass('d-none').html('');
                    $('#gateway-description').addClass('d-none').html('');

                }
            }
        });
    }

    if ($('#form--userPayment').length > 0) {
        $('select[name=gateway]').on('change', function ()
        {
            if (!$('select[name=gateway]').val()) {
                return false;
            }
            var resource = $('select[name=gateway] option:selected').data('gateway');
            var fixed_charge = parseFloat(resource.fixed_charge);
            var percent_charge = parseFloat(resource.percent_charge);
            var rate = parseFloat(resource.rate)
            var toFixedDigit = 2;
            $('.min').text(parseFloat(resource.min_amount).toFixed(2));
            $('.max').text(parseFloat(resource.max_amount).toFixed(2));
            var amount = parseFloat($('input[name=amount]').val());
            if (!amount) {
                amount = 0;
            }
            var charge = parseFloat(fixed_charge + (amount * percent_charge / 100)).toFixed(2);
            $('.charge').text(charge);
            var payable = parseFloat((parseFloat(amount) + parseFloat(charge))).toFixed(2);
            $('.payable').text(payable);
            var final_amo = (parseFloat((parseFloat(amount) + parseFloat(charge))) * rate).toFixed(
                toFixedDigit);
            $('.final_amo').text(final_amo);
            if (typeof rateElement !== 'undefined' && rateElement && typeof rateCurrency !== 'undefined' && rateCurrency && resource.currency != rateCurrency) {
                let renderedRate = rateElement
                    .replace('__rate__', resource.rate)
                    .replace('__resource_currency__', resource.currency);
                $('.rate-element').html(renderedRate);
                $('.rate-element').removeClass('d-none');
                $('.in-site-cur').removeClass('d-none');
                $('.rate-element').addClass('d-flex');
                $('.in-site-cur').addClass('d-flex');
            } else {
                $('.rate-element').html('');
                $('.rate-element').addClass('d-none');
                $('.in-site-cur').addClass('d-none');
                $('.rate-element').removeClass('d-flex');
                $('.in-site-cur').removeClass('d-flex');
            }
            $('.base-currency').text(resource.currency);
            $('.method_currency').text(resource.currency);
            $('input[name=currency]').val(resource.currency);
            $('input[name=method_code]').val(resource.method_code);
        });

        $('input[name=amount]').on('input', function ()
        {
            $('select[name=gateway]').trigger('change');
            $('.amount').text(parseFloat($(this).val()).toFixed(2));
        });
    }
});


function generateForm(form)
{
    let templates = {
        text: '<div class="input-wrap"><input type="text" placeholder="__label__" name="__name__" __required__><i class="far fa-edit"></i></div>',
        file: '<div class="input-wrap"><input type="file" class="form-control" placeholder="__label__" name="__name__" __required__>__allowed__</div>',
        textarea: '<div class="input-wrap"><textarea placeholder="__label__" name="__name__" __required__></textarea></div>',
    };


    let html = '';

    for (const input in form) {
        html += templates[form[input].type];
        html = html.replace('__label__', form[input].name);
        html = html.replace('__name__', form[input].label);
        if (form[input].is_required) {
            html = html.replace('__required__', 'required');
        } else {
            html = html.replace('__required__', '');
        }

        if (form[input].type === 'file' && form[input].extensions) {
            html = html.replace('__allowed__', `<div class="allowed">${form[input].name}, Allowed ext: ${form[input].extensions}</div>`);
        } else {
            html = html.replace('__allowed__', '');
        }
    }

    return html;
}

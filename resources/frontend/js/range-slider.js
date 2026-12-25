$(function ()
{
    /**
     * Input range slider handle
     */

    $('.basic-range > input[type=range]').on('input', function ()
    {
        $(this).parents('.basic-range').find('.input-counter').html($(this).val())

    });

    $(".double-range-slider").each(function (i)
    {
        let minSlider = $(this).find(".input-range:first"),
            maxSlider = $(this).find(".input-range:last"),
            minGap = parseInt($(this).find(".input-range:first").attr("step")),
            maxSliderValue = maxSlider.attr("max");

        minGap = isNaN(minGap) ? 0 : minGap;

        processRangeSlider($(this), minSlider, maxSlider);

        let elem = $(this).find(".input-range");
        elem.on("input", function ()
        {
            if (
                parseInt(maxSlider.val()) - parseInt(minSlider.val()) <=
                minGap
            ) {
                maxSlider.val(parseInt(minSlider.val()) + minGap);
                minSlider.val(parseInt(maxSlider.val()) - minGap);
            }

            processRangeSlider(
                $(this).parents(".double-range-slider"),
                minSlider,
                maxSlider
            );
        });

        let sliderTrack = $(this).find(".range-slider-track")[0];

        sliderTrack.addEventListener("click", function (e)
        {
            var bcr = this.getBoundingClientRect();

            let clickPercentage = parseInt(
                ((e.clientX - bcr.left) / bcr.width) * 100
            );
            let total = parseInt(maxSlider.attr("max") - maxSlider.attr("min"));
            let clicked = (total * clickPercentage) / 100;

            if (clicked >= maxSlider.val()) {
                maxSlider.val(clicked);
            } else {
                minSlider.val(clicked);
            }

            processRangeSlider(
                minSlider.parents(".double-range-slider"),
                minSlider,
                maxSlider
            );
        });
    });

});

function processRangeSlider(elem, minSlider, maxSlider)
{
    let data = elem.data();

    if (elem.find(".range-view").length > 0) {
        elem.find(".range-view > .min").text(minSlider.val());
        elem.find(".range-view > .max").text(maxSlider.val());
    } else if (data.target && $(data.target).length > 0) {
        $(data.target).find(".min").text(minSlider.val());
        $(data.target).find(".max").text(maxSlider.val());
    }

    let startAmount = parseInt(maxSlider.attr("min")), endAmount = parseInt(maxSlider.attr("max")), range = endAmount - startAmount;
    let min = minSlider.val() - startAmount, max = maxSlider.val() - startAmount;


    let percent1 = (min / range) * 100,
        percent2 = (max / range) * 100,
        sliderTrack = elem.find(".range-slider-track")[0],
        colorBackground = data.background ? data.background : '#dadae5', colorForeground = data.foreground ? data.foreground : '#6FCC7C';

    // percent1 = percent1 < 1 ? 1 : percent1;
    // percent2 = percent2 > 99 ? 99 : percent2;

    // console.log(`linear-gradient(to right, ${colorBackground} ${percent1}% , ${colorForeground} ${percent1}% , ${colorForeground} ${percent2}%, ${colorBackground} ${percent2}%)`)
    // console.log('');

    sliderTrack.style.background = `linear-gradient(to right, ${colorBackground} ${percent1}% , ${colorForeground} ${percent1}% , ${colorForeground} ${percent2}%, ${colorBackground} ${percent2}%)`;
}

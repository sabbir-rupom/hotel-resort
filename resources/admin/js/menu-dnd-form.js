/**
 * Menu Drag & Drop
 * Setings Form
 */
(function ($)
{
    'use strict'

    $.fn.swapWith = function (that)
    {
        let $this = this;
        let $that = $(that);

        // create temporary placeholder
        let $temp = $("<div>");

        // 3-step swap
        $this.before($temp);
        $that.before($this);
        $temp.before($that).remove();

        return $this;
    }

    if ($('.nxt-sortable').length > 0) {
        let xy = [0, 0], itemIndex = 0;

        $('.nxt-sortable').each(function (i, obj)
        {
            new Sortable(obj, {
                animation: 150,
                onEnd: function (/**Event*/evt)
                {
                    let dragEvent = evt.originalEvent, itemEl = evt.item;  // dragged HTMLElement
                    if (evt.oldIndex === evt.newIndex) {

                        let xDistance = dragEvent.pageX - xy[0];
                        if (xDistance >= 40 && $(itemEl).prev().length > 0 && !$(itemEl).hasClass('item-depth-2')) {

                            if (
                                $(itemEl).hasClass('item-depth-1')
                                && $(itemEl).prev().hasClass('item-depth-1')
                            ) {
                                $(itemEl).removeClass('item-depth-0 item-depth-1').addClass('item-depth-2');
                            }
                            else if (
                                $(itemEl).prev().hasClass('item-depth-2')
                                && !$(itemEl).hasClass('item-depth-0')
                            ) {
                                $(itemEl).removeClass('item-depth-0 item-depth-1').addClass('item-depth-2');
                            }
                            else if (xDistance > 120 && $(itemEl).prev().hasClass('item-depth-1') && $(itemEl).hasClass('item-depth-0')) {
                                $(itemEl).removeClass('item-depth-0 item-depth-1').addClass('item-depth-2');

                            } else {
                                $(itemEl).removeClass('item-depth-0 item-depth-2').addClass('item-depth-1');
                            }

                        }
                        else if ($(itemEl).hasClass('item-depth-2') && xDistance < -40) {

                            if (xDistance < -120) {
                                $(itemEl).removeClass('item-depth-2 item-depth-1').addClass('item-depth-0')
                            } else if ($(itemEl).prev().hasClass('item-depth-2') && xDistance > -120) {
                                $(itemEl).removeClass('item-depth-2 item-depth-0').addClass('item-depth-1')
                            } else if ($(itemEl).prev().hasClass('item-depth-1') && xDistance > -120) {
                                $(itemEl).removeClass('item-depth-2 item-depth-0').addClass('item-depth-1')
                            }
                        }
                        else if ($(itemEl).hasClass('item-depth-1') && xDistance <= -40) {
                            $(itemEl).removeClass('item-depth-1 item-depth-2').addClass('item-depth-0')
                        } else if ($(itemEl).prev().length <= 0) {
                            $(itemEl).removeClass('item-depth-1 item-depth-2').addClass('item-depth-0')
                        } else {
                            /////////////////////


                            ////////////////////
                        }

                    } else if (evt.newIndex <= 0) {
                        $(itemEl).removeClass('item-depth-1 item-depth-2').addClass('item-depth-0')
                    } else if ($(itemEl).hasClass('item-depth-2')) {
                        if ($(itemEl).prev().hasClass('item-depth-0')) {
                            $(itemEl).removeClass('item-depth-0 item-depth-2').addClass('item-depth-1')
                        } else {
                            $(itemEl).removeClass('item-depth-1 item-depth-2').addClass('item-depth-0')
                        }

                    }

                    if (
                        $(itemEl).hasClass('item-depth-0')
                        && $(itemEl).next().length > 0
                        && $(itemEl).next().hasClass('item-depth-2')
                    ) {
                        $(itemEl).next().removeClass('item-depth-2').addClass('item-depth-1')

                    }

                    xy = [0, 0];

                    refreshActionButtons();
                },
                onStart: function (/**Event*/evt)
                {
                    if (xy[0] === 0) {
                        xy = [evt.originalEvent.pageX, evt.originalEvent.pageY]
                    }
                },
            });
        });

        setTimeout(() => {
            refreshActionButtons();
        }, 500);


        $('#form--newMenu button').on('click', function ()
        {
            const menuForm = $('.template-menuCustom > .item').clone();

            let url = $('input[name="menu_url"]').val(),
                text = $('input[name="menu_text"]').val(),
                target = $('select[name="menu_target"]').val();

            url = url.trim();
            text = text.trim();

            if (url !== '' && text !== '') {
                menuForm.find('.menu-text').val(text);
                menuForm.find('.menu-url').val(url);
                menuForm.find('.menu-target').val(target).trigger('change');
                menuForm.find('.menu-label').text(text);

                $('#sortable--menu').append(menuForm);

                $(this).parents('form').trigger('reset');
            }
        });

        $('input#select--allPage').on('change', function ()
        {
            if ($(this).is(':checked')) {
                $('#form--menuSelectbox input[type="checkbox"]').prop('checked', true);
            } else {
                $('#form--menuSelectbox input[type="checkbox"]').prop('checked', false);
            }
        });

        $('#form--menuSelectbox button').on('click', function ()
        {

            let pageList = $(this).parents('form').find('.page-list input:checkbox');

            pageList.each(function ()
            {

                let url = $(this).data('link'),
                    text = $(this).data('page_title');

                if ($(this).is(':checked') && text) {
                    const menuForm = $('.template-menuPage > .item').clone();

                    menuForm.find('.menu-text').val(text);
                    menuForm.find('.menu-url').val(url);
                    menuForm.find('.menu-label').text(text);

                    $('#sortable--menu').append(menuForm);
                }

                $(this).prop('checked', false);
            });

            refreshActionButtons();

            $('input#select--allPage').prop('checked', false);
        });

        $(document).on('click', '.nxt-sortable .item-toggle', function ()
        {
            $(this).parents('.item').find('.toggle').toggleClass('d-none');
        });

        $(document).on('click', '.menu-action a', function (e)
        {
            e.preventDefault();
            let action = $(this).data('action');
            if (action === 'delete') {
                $(this).parents('.item').remove();
            } else {
                $(this).parents('.item').find('.toggle').toggleClass('d-none');
            }
        });

        $(document).on('click', 'button.item-action', function ()
        {
            // e.preventDefault();
            let parent = $(this).closest('.item');

            if ($(this).hasClass('btnUp')) {

                parent.swapWith(parent.prev());


            } else if ($(this).hasClass('btnDown')) {

                parent.swapWith(parent.next());

            } else if ($(this).hasClass('btnLeft')) {

                if (parent.hasClass('item-depth-2')) {
                    parent.removeClass('item-depth-2').addClass('item-depth-1')
                } else {
                    parent.removeClass('item-depth-2 item-depth-1').addClass('item-depth-0')
                }

            } else if ($(this).hasClass('btnRight')) {

                if (parent.hasClass('item-depth-1')) {
                    parent.removeClass('item-depth-1').addClass('item-depth-2')
                } else {
                    parent.removeClass('item-depth-0 item-depth-2').addClass('item-depth-1')
                }

            }

            refreshActionButtons();
        });

        $(document).on('click', '#btn--saveMenu', function ()
        {
            let error = [], inputs = [], parentIndex = false, childIndex = false, sortItems = $('.nxt-sortable .item');
            sortItems.removeClass('border-danger');

            $('.nxt-sortable .item').each(function (i, obj)
            {
                let elm = $(obj);

                let menuText = elm.find('.menu-text').val(),
                    menuUrl = elm.find('.menu-url').val(),
                    menuTarget = elm.find('.menu-target').val();

                menuUrl = menuUrl.trim();
                menuText = menuText.trim();

                if (menuText == '' || menuUrl == '') {
                    error.push(elm);
                } else {

                    if (elm.hasClass('item-depth-0')) {
                        inputs.push({
                            url: menuUrl,
                            text: menuText,
                            target: menuTarget,
                            submenu: false
                        });

                        parentIndex = inputs.length - 1;
                        childIndex = false;
                    } else if (elm.hasClass('item-depth-1')) {
                        if (parentIndex === false || !inputs[parentIndex]) {
                            inputs.push({
                                url: menuUrl,
                                text: menuText,
                                target: menuTarget,
                                submenu: false
                            });
                            parentIndex = inputs.length - 1;
                            childIndex = false;
                            return;
                        }

                        if (inputs[parentIndex].submenu === false) {
                            inputs[parentIndex].submenu = [];
                        }
                        inputs[parentIndex].submenu.push({
                            url: menuUrl,
                            text: menuText,
                            target: menuTarget,
                            submenu: false
                        });
                        childIndex = inputs[parentIndex].submenu.length - 1;
                    } else if (elm.hasClass('item-depth-2')) {
                        if (parentIndex === false || childIndex === false || !inputs[parentIndex] || !inputs[parentIndex].submenu[childIndex]) {
                            return;
                        }

                        if (inputs[parentIndex].submenu[childIndex].submenu === false) {
                            inputs[parentIndex].submenu[childIndex].submenu = [];
                        }
                        inputs[parentIndex].submenu[childIndex].submenu.push({
                            url: menuUrl,
                            target: menuTarget,
                            text: menuText
                        })
                    } else {
                        //continue;
                    }

                }
            });

            if (error.length > 0) {
                if (typeof iziToast !== 'undefined') {
                    iziToast.error({
                        title: 'Invalid!',
                        message: 'Please fill all the required fields',
                        position: 'topRight',
                    });
                }

                for (const i in error) {
                    if (Object.hasOwnProperty.call(error, i)) {
                        error[i].addClass('border-danger');
                        error[i].find('.item-toggle').trigger('click');
                    }
                }
            } else {
                let finalInput = $('form input[name="items"]');
                finalInput.val(JSON.stringify(inputs))
                finalInput.parents('form').trigger('submit');
            }
        });

        $(document).on('keyup', 'input.menu-text', function ()
        {
            $(this).parents('.item').find('.menu-label').text($(this).val());
        });
    }

    const refreshActionButtons = () =>
    {
        $('.nxt-sortable > div.item').each((i, element) =>
        {
            $(element).find('.item-action').removeClass('d-none');

            if ($(element).prev().length <= 0) {
                $(element).find('.item-action.btnUp').addClass('d-none');
            }
            if ($(element).next().length <= 0) {
                $(element).find('.item-action.btnDown').addClass('d-none');
            }
            if ($(element).hasClass('item-depth-0')) {
                $(element).find('.item-action.btnLeft').addClass('d-none');
            }
            if (
                $(element).hasClass('item-depth-2') ||
                ($(element).hasClass('item-depth-1') && $(element).prev().hasClass('item-depth-0'))
            ) {
                $(element).find('.item-action.btnRight').addClass('d-none');
            }
        })
    };

})(jQuery);

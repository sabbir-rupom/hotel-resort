import Quill from 'quill';

import.meta.glob([
    '../../images/**',
    '../../font/**',
]);

'use strict';

$(function ()
{
    $('#sidebar__menuWrapper').slimScroll({
        height: 'calc(100vh - 86.75px)',
        railVisible: true,
        alwaysVisible: true
    });

    $('.dropdown-menu__body').slimScroll({
        height: '270px'
    });

    // modal-dialog-scrollable
    $('.modal-dialog-scrollable .modal-body').slimScroll({
        height: '100%'
    });

    // activity-list
    $('.activity-list').slimScroll({
        height: '385px'
    });

    // recent ticket list
    $('.recent-ticket-list__body').slimScroll({
        height: '295px'
    });

    $('.navbar-search-field').on('input', function ()
    {
        var search = $(this).val().toLowerCase();
        var search_result_pane = $('.search-list');
        $(search_result_pane).html('');
        if (search.length == 0) {
            $('.search-list').addClass('d-none');
            return;
        }
        $('.search-list').removeClass('d-none');

        // search
        var match = $('.sidebar__menu-wrapper .nav-link').filter(function (idx, elem)
        {
            return $(elem).text().trim().toLowerCase().indexOf(search) >= 0 ? elem : null;
        }).sort();

        // search not found
        if (match.length == 0) {
            $(search_result_pane).append('<li class="text-muted pl-5">No search result found.</li>');
            return;
        }

        // search found
        match.each(function (idx, elem)
        {
            var item_url = $(elem).attr('href') || $(elem).data('default-url');
            var item_text = $(elem).text().replace(/(\d+)/g, '').trim();
            $(search_result_pane).append(`<li><a href="${item_url}">${item_text}</a></li>`);
        });
    });

    let img = $('.bg_img');
    img.css('background-image', function ()
    {
        let bg = ('url(' + $(this).data('background') + ')');
        return bg;
    });
    $(function ()
    {
        $('[data-bs-toggle="tooltip"]').tooltip()
    })

    // responsive sidebar expand js
    $('.res-sidebar-open-btn').on('click', function ()
    {
        $('.sidebar').addClass('open');
    });

    $('.res-sidebar-close-btn').on('click', function ()
    {
        $('.sidebar').removeClass('open');
    });

    /* Get the documentElement (<html>) to display the page in fullscreen */
    let elem = document.documentElement;

    $('.sidebar-dropdown > a').on('click', function ()
    {
        if ($(this).parent().find('.sidebar-submenu').length) {
            if ($(this).parent().find('.sidebar-submenu').first().is(':visible')) {
                $(this).find('.side-menu__sub-icon').removeClass('transform rotate-180');
                $(this).removeClass('side-menu--open');
                $(this).parent().find('.sidebar-submenu').first().slideUp({
                    done: function done()
                    {
                        $(this).removeClass('sidebar-submenu__open');
                    }
                });
            } else {
                $(this).find('.side-menu__sub-icon').addClass('transform rotate-180');
                $(this).addClass('side-menu--open');
                $(this).parent().find('.sidebar-submenu').first().slideDown({
                    done: function done()
                    {
                        $(this).addClass('sidebar-submenu__open');
                    }
                });
            }
        }
    });

    // select-2 init
    $('.select2-basic').select2();
    $('.select2-multi-select').select2();
    $(".select2-auto-tokenize").select2({
        tags: true,
        tokenSeparators: [',']
    });


    $(".profilePicUpload, .itemPicUpload").on('change', function ()
    {
        proPicURL(this);
    });

    $(".remove-image").on('click', function ()
    {
        $(this).parents(".profilePicPreview").css('background-image', 'none');
        $(this).parents(".profilePicPreview").removeClass('has-image');
        $(this).parents(".thumb").find('input[type=file]').val('');
    });

    $("form").on("change", ".file-upload-field", function ()
    {
        $(this).parent(".file-upload-wrapper").attr("data-text", $(this).val().replace(/.*(\/|\\)/, ''));
    });



    var inputElements = $('input,select,textarea');

    $.each(inputElements, function (index, element)
    {
        element = $(element);
        if (!element.hasClass('profilePicUpload') && (!element.attr('id'))) {
            element.closest('.form-group').find('label').attr('for', element.attr('name'));
            element.attr('id', element.attr('name'))
        }
    });



    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    tooltipTriggerList.map(function (tooltipTriggerEl)
    {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });

    $.each($('input, select, textarea'), function (i, element)
    {

        if (element.hasAttribute('required')) {
            $(element).closest('.form-group').find('label').first().addClass('required');
        }

    });


    //Custom Data Table
    $('.custom-data-table').closest('.card').find('.card-body').attr('style', 'padding-top:0px');
    var tr_elements = $('.custom-data-table tbody tr');
    $(document).on('input', 'input[name=search_table]', function ()
    {
        var search = $(this).val().toUpperCase();
        var match = tr_elements.filter(function (idx, elem)
        {
            return $(elem).text().trim().toUpperCase().indexOf(search) >= 0 ? elem : null;
        }).sort();
        var table_content = $('.custom-data-table tbody');
        if (match.length == 0) {
            table_content.html('<tr><td colspan="100%" class="text-center">Data Not Found</td></tr>');
        } else {
            table_content.html(match);
        }
    });

    $('.pagination').closest('nav').addClass('float-end');

    $('.showFilterBtn').on('click', function ()
    {
        $('.responsive-filter-card').slideToggle();
    });

    $('.short-codes').on('click', function ()
    {
        const text = $(this).text();

        var vInput = document.createElement("input");
        vInput.value = text;
        document.body.appendChild(vInput);
        vInput.select();

        copyToClipboard(text.trim())

        document.body.removeChild(vInput);
        $(this).addClass('copied');
        setTimeout(() =>
        {
            $(this).removeClass('copied');
        }, 1000);

    });

    // Setup modal values
    let cuModal = $("#cuModal");
    let form = cuModal.find("form");
    const action = form[0] ? form[0].action : null;

    $(document).on("click", ".cuModalBtn", function ()
    {
        let data = $(this).data();
        let resource = data.resource ?? null;
        let formUrl = data.url ?? null,
            formMethod = data.method ?? null;

        $(form).trigger("reset");
        // $(form).find('textarea').val('');
        form[0].action = `${action}`;
        cuModal.find(".status").empty();


        cuModal.find('form input[name="_method"]').remove();
        if (formMethod) {
            cuModal.find('form').append(`<input type="hidden" name="_method" value="${formMethod}" />`)
        }

        cuModal.find('.show-preview').each((i, obj) =>
        {
            $(obj).parents('.form-image').find('.preview-image').addClass('d-none');
            $(obj).parents('.form-image').find('img').attr('src', '');
        });


        cuModal.find(".modal-title").text(`${data.modal_title}`);
        if (resource) {
            form[0].action = `${action}/${resource.id}`;
            // If form has image
            if (resource.image_with_path) {
                cuModal
                    .find(".profilePicPreview")
                    .css("background-image", `url(${resource.image_with_path})`);
            }

            if (data.has_status) {

                cuModal.find(".status").html(`
				<div class="form-group">
                <label class="font-weight-bold">Status</label>
                <input type="checkbox" data-width="100%" data-height="50" data-size="large" data-onstyle="-success" data-offstyle="-danger" data-toggle="toggle" data-on="Enable" data-off="Disable" name="status">
				</div>
                `);

                cuModal.find("[name=status]").bootstrapToggle();
            }

            cuModal.find('.show-preview').each((i, obj) =>
            {
                let input = $(obj).attr('name');
                if (resource[input]) {

                    $(obj).parents('.form-image').find('.preview-image').removeClass('d-none');

                    if (data.image) {
                        $(obj).parents('.form-image').find('img').attr('src', data.image);
                    } else {
                        $(obj).parents('.form-image').find('img').attr('src', BASE_URL + resource[input]);
                    }

                }
            });

            if (formUrl) {
                cuModal.find("form").attr('action', formUrl);
            }

            let fields = cuModal.find("input, select, textarea");
            let fieldName;

            fields.each(function (index, element)
            {
                fieldName = element.name;

                if ($(element).hasClass('profilePicUpload')) {
                    $(element).removeAttr('required');
                }

                // If input name is an array
                if (fieldName.substring(fieldName.length - 2) == "[]") {
                    fieldName = fieldName.substring(0, fieldName.length - 2);
                }

                if (fieldName != "_token" && resource[fieldName]) {

                    if (element.tagName == "TEXTAREA") {
                        if ($(element).hasClass("nicEdit") && element._quill) {
                            element._quill.clipboard.dangerouslyPasteHTML(resource[fieldName] || '');
                            $(element).val(resource[fieldName] || '');
                        } else {
                            $(`[name='${fieldName}']`).val(resource[fieldName]);
                        }
                    } else if ($(element).data("toggle") == "toggle" || $(element).data("bs-toggle") == "toggle") {

                        if (resource[fieldName] != 0) {
                            $(element).bootstrapToggle("on");
                        } else {
                            $(element).bootstrapToggle("off");
                        }
                    } else if (element.type == "file") {

                    } else {
                        $(`[name='${element.name}']`).val(
                            $.isNumeric(resource[fieldName])
                                ? resource[fieldName] * 1
                                : resource[fieldName]
                        );
                    }
                }
            });
        }

        cuModal.modal("show");
    });

    cuModal.on('shown.bs.modal', function (e)
    {
        $(document).off('focusin.modal');
    });

    $('.datepicker-here, .datepickerHere').on('keydown', function ()
    {
        return false;
    });

    /**
     * Show preview image on file selection
     */
    $(document).on('change', 'input[type="file"].show-preview', function (e)
    {
        if (e.target.files.length > 0) {
            let file = e.target.files[0];
            let preview = $(this).parents('.form-image').find('.preview-image img');
            $(this).parents('.form-image').find('.preview-image').removeClass('d-none');

            const isImage = (file) => file && file['type'] && file['type'].includes('image');
            if (isImage(file)) {
                let src = URL.createObjectURL(file);

                preview.attr('src', src);
            } else {
                preview.attr('src', $('input#fileImage').val());
            }
        }

    });
});

function proPicURL(input)
{
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e)
        {
            var preview = $(input).parents('.thumb').find('.profilePicPreview');
            $(preview).css('background-image', 'url(' + e.target.result + ')');
            $(preview).addClass('has-image');
            $(preview).hide();
            $(preview).fadeIn(650);
        }
        reader.readAsDataURL(input.files[0]);
    }
}

/**
 * Initialize Quill v2 rich-text editors on all `.nicEdit` textareas (replacing abandoned nicEdit.js).
 */
jQuery(document).ready(function ($)
{
    $.each($("input, select, textarea"), function (i, element)
    {
        if (element.hasAttribute("required")) {
            $(element)
                .closest(".form-group")
                .find("label")
                .first()
                .addClass("required");
        }
    });

    const toolbarOptions = [
        [{ header: [1, 2, 3, 4, false] }],
        ['bold', 'italic', 'underline', 'strike'],
        [{ color: [] }, { background: [] }],
        [{ list: 'ordered' }, { list: 'bullet' }],
        [{ align: [] }],
        ['blockquote', 'code-block', 'link'],
        ['clean'],
    ];

    document.querySelectorAll('textarea.nicEdit').forEach(function (textarea)
    {
        if (textarea._quill) {
            return;
        }

        const wrapper = document.createElement('div');
        wrapper.className = 'quill-editor-wrapper';
        const editorEl = document.createElement('div');
        wrapper.appendChild(editorEl);
        textarea.parentNode.insertBefore(wrapper, textarea.nextSibling);
        textarea.classList.add('d-none');

        const quill = new Quill(editorEl, {
            theme: 'snow',
            modules: { toolbar: toolbarOptions },
        });

        if (textarea.value) {
            quill.clipboard.dangerouslyPasteHTML(textarea.value);
        }

        const syncToTextarea = () => {
            const html = quill.root.innerHTML;
            textarea.value = html === '<p><br></p>' ? '' : html;
        };

        quill.on('text-change', syncToTextarea);
        if (textarea.form) {
            textarea.form.addEventListener('submit', syncToTextarea);
        }

        textarea._quill = quill;
    });
});

/**
 * Process & handle fetch call request asynchronously
 */
const fetchCall = async (url, data = [], method = 'POST', options = {}) =>
{
    const baseUrl = (typeof BASE_URL !== 'undefined') ? BASE_URL : ($('#baseUrl').val() || '/');
    let ajaxUrl = (url.indexOf("http://") == 0 || url.indexOf("https://") == 0) ? url : baseUrl + url;

    let fetchResult = null;
    const isFormData = (data instanceof FormData);
    const requestHeaders = {
        'Accept': 'application/json',
        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content') || '',
    };

    if (!isFormData) {
        requestHeaders['Content-Type'] = 'application/json';
    }

    if (options.headers) {
        for (const key in options.headers) {
            if (key === 'token') {
                requestHeaders['X-CSRF-Token'] = options.headers[key];
            } else {
                requestHeaders[key] = options.headers[key];
            }
        }
    }

    const callback = options.callback || null;

    if (!method || typeof method === 'undefined') {
        method = 'POST';
    }

    const sendObj = {
        method: method,
        headers: requestHeaders,
        credentials: "same-origin",
    };

    if (method.toUpperCase() !== 'GET') {
        sendObj.body = isFormData ? data : JSON.stringify(data);
    }

    try {
        fetchResult = await fetch(ajaxUrl, sendObj);

        const result = await fetchResult.json();

        if (fetchResult.ok) {
            if (result['refresh-csrf']) {
                $('meta[name="csrf-token"]').attr('content', result['refresh-csrf']);
            }

            if (typeof callback === 'function') {
                return callback(result);
            }

            return result;
        } else {
            let message = (result.message || 'Something went wrong').replace(/\n/g, ' ');
            return new Error(message);
        }
    } catch (err) {
        return new Error(err.message || 'Something went wrong');
    }
};

window.fetchCall = fetchCall;


const unsecuredCopyToClipboard = (text) => { const textArea = document.createElement("textarea"); textArea.value = text; document.body.appendChild(textArea); textArea.select(); try { document.execCommand('copy') } catch (err) { console.error('Unable to copy to clipboard', err) } document.body.removeChild(textArea) };

/**
 * Copies the text passed as param to the system clipboard
 * Check if using HTTPS and navigator.clipboard is available
 * Then uses standard clipboard API, otherwise uses fallback
*/
const copyToClipboard = (content) =>
{
    if (window.isSecureContext && navigator.clipboard) {
        navigator.clipboard.writeText(content);
    } else {
        unsecuredCopyToClipboard(content);
    }
};

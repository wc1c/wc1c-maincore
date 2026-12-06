/**
 * Admin scripts for WC1C Maincore.
 *
 * Sets up the table of contents, Bootstrap popovers, the ZIP upload dropzone
 * and the promo code copy button. User-facing copy feedback is translated in
 * PHP and passed to this script through wc1cAdminL10n.
 */
function wc1cAdminInit()
{
    // Sticky table of contents for the plugin help and About screens.
    if(document.querySelector(".wc1c-toc"))
    {
        tocbot.init({
            tocSelector: '.wc1c-toc',
            contentSelector: '.wc1c-toc-container',
            headingSelector: 'h1, h2, h3, h4, h5',
            hasInnerContainers: true,
            listClass: 'list-group m-0',
            linkClass: 'stretched-link',
            listItemClass: 'list-group-item',
            activeListItemClass: 'active',
            headingsOffset: 55,
            scrollSmoothOffset: -55,
            positionFixedSelector: '.wc1c-sidebar-toc',
            positionFixedClass: 'is-position-fixed position-sticky',
        });
    }

    // Bootstrap popovers declared with data-bs-toggle in the plugin views.
    const wc1cPopoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]')
    const wc1cPopoverList = [...wc1cPopoverTriggerList].map(wc1cPopoverTriggerEl => new bootstrap.Popover(wc1cPopoverTriggerEl))

    // Show the chosen ZIP file name and allow dropping a file onto the form.
    document.querySelectorAll('[data-wc1c-upload]').forEach(function(form)
    {
        const input = form.querySelector('input[type="file"]');
        const fileLabel = form.querySelector('.wc1c-dropzone-file');

        if(!input)
        {
            return;
        }

        const showFile = function()
        {
            const hasFile = Boolean(input.files && input.files.length);

            if(fileLabel)
            {
                fileLabel.textContent = hasFile ? input.files[0].name : '';
            }

            form.classList.toggle('wc1c-upload-form--has-file', hasFile);
        };

        input.addEventListener('change', showFile);

        if(typeof window.DataTransfer === 'undefined')
        {
            return;
        }

        ['dragenter', 'dragover'].forEach(function(eventName)
        {
            form.addEventListener(eventName, function(event)
            {
                event.preventDefault();
                event.stopPropagation();
                form.classList.add('wc1c-upload-form--dragover');
            });
        });

        ['dragleave', 'drop'].forEach(function(eventName)
        {
            form.addEventListener(eventName, function(event)
            {
                event.preventDefault();
                event.stopPropagation();
                form.classList.remove('wc1c-upload-form--dragover');
            });
        });

        form.addEventListener('drop', function(event)
        {
            const files = event.dataTransfer ? event.dataTransfer.files : null;

            if(!files || !files.length)
            {
                return;
            }

            const transfer = new DataTransfer();
            transfer.items.add(files[0]);
            input.files = transfer.files;
            input.dispatchEvent(new Event('change', { bubbles: true }));
        });
    });

    // Copy a promo code. execCommand covers older admin browsers; the
    // asynchronous Clipboard API is used when execCommand is unavailable.
    document.querySelectorAll('.wc1c-hosting-coupon-copy').forEach(function(button)
    {
        button.addEventListener('click', function()
        {
            const target = document.querySelector(button.dataset.wc1cCopyTarget);

            if(!target)
            {
                return;
            }

            const text = target.textContent.trim();
            let done = false;

            try
            {
                const input = document.createElement('textarea');
                input.value = text;
                input.style.position = 'fixed';
                input.style.opacity = '0';
                document.body.appendChild(input);
                input.select();
                done = document.execCommand('copy');
                input.remove();
            }
            catch(error)
            {
                done = false;
            }

            if(!done && navigator.clipboard && window.isSecureContext)
            {
                navigator.clipboard.writeText(text).then(function()
                {
                    wc1cCopyFeedback(button, true);
                }).catch(function()
                {
                    wc1cCopyFeedback(button, false);
                });
            }
            else
            {
                wc1cCopyFeedback(button, Boolean(done));
            }
        });
    });
}

/**
 * Show copy result and restore the original button state afterwards.
 *
 * @param {Element} button Copy button.
 * @param {boolean} success Whether the promo code was copied.
 */
function wc1cCopyFeedback(button, success)
{
    const icon = button.querySelector('.dashicons');
    const text = button.querySelector('.wc1c-hosting-coupon-copy-text');

    if(!button.dataset.wc1cCopyLabel)
    {
        button.dataset.wc1cCopyLabel = button.getAttribute('aria-label');
    }
    if(!button.dataset.wc1cCopyText)
    {
        button.dataset.wc1cCopyText = text ? text.textContent : '';
    }

    const label = button.dataset.wc1cCopyLabel;
    const copyText = button.dataset.wc1cCopyText;
    const previousClass = icon && !icon.classList.contains('dashicons-yes-alt') && !icon.classList.contains('dashicons-warning') ? icon.className : 'dashicons dashicons-clipboard';

    button.classList.add(success ? 'wc1c-hosting-coupon-copy--done' : 'wc1c-hosting-coupon-copy--error');

    if(icon)
    {
        icon.className = success ? 'dashicons dashicons-yes-alt' : 'dashicons dashicons-warning';
    }

    const message = success ? wc1cAdminL10n.copied : wc1cAdminL10n.copyFailed;

    if(text)
    {
        text.textContent = message;
    }
    button.setAttribute('aria-label', message);
    button.setAttribute('title', message);

    // Keep the result visible briefly, then restore labels and icon.
    window.setTimeout(function()
    {
        button.classList.remove('wc1c-hosting-coupon-copy--done', 'wc1c-hosting-coupon-copy--error');

        if(icon)
        {
            icon.className = previousClass;
        }

        if(text)
        {
            text.textContent = copyText;
        }
        button.setAttribute('aria-label', label);
        button.setAttribute('title', label);
    }, 1500);
}

if(document.readyState === 'loading')
{
    document.addEventListener('DOMContentLoaded', wc1cAdminInit);
}
else
{
    wc1cAdminInit();
}
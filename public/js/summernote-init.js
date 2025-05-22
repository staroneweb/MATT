$(document).ready(function () {
    // Debug dependencies
    console.log('jQuery loaded:', typeof $ !== 'undefined' ? 'Yes' : 'No');
    console.log('Summernote loaded:', $.fn.summernote ? 'Yes' : 'No');

    try {
        $('#summernote').summernote({
            height: 200,
            minHeight: null,
            maxHeight: null,
            focus: true,
            callbacks: {
                onInit: function() {
                    console.log('Summernote initialized');

                    // Table formatting
                    $(document).on('click', '.note-btn-table', function() {
                        setTimeout(function() {
                            $('.note-editable table').addClass('table table-bordered');
                            $('.note-editable table td').html(' ');
                        }, 0);
                    });

                    // MutationObserver for link dialog
                    var observer = new MutationObserver(function(mutations) {
                        mutations.forEach(function(mutation) {
                            var $dialog = $('.note-link-dialog');
                            if ($dialog.length && $dialog.is(':visible')) {
                                var $urlInput = $dialog.find('.note-link-url');
                                var $btn = $dialog.find('.note-link-btn');
                                var $closeBtn = $dialog.find('.close, [data-bs-dismiss="modal"]');

                                // Clear default http://
                                $urlInput.val('');
                                console.log('Link dialog detected');

                                // Enable OK button
                                $btn.removeAttr('disabled');

                                // Monitor URL input
                                $urlInput.off('input change keyup').on('input change keyup', function() {
                                    var url = $(this).val().trim();
                                    if (url && !/^https?:\/\//i.test(url)) {
                                        url = 'http://' + url;
                                        $(this).val(url);
                                    }
                                    $btn.removeAttr('disabled');
                                    console.log('URL input changed, OK button enabled');
                                });

                                // Fix close button
                                $closeBtn.off('click').on('click', function(e) {
                                    e.preventDefault();
                                    $('.note-editable').focus();
                                    $dialog.modal('hide');
                                    $dialog.removeAttr('aria-hidden');
                                    console.log('Close button clicked');
                                });
                            }
                        });
                    });

                    observer.observe(document.body, {
                        childList: true,
                        subtree: true
                    });

                    // Video dialog
                    $(document).on('shown.bs.modal', '.note-video-dialog', function() {
                        var $videoBtn = $('.note-video-btn');
                        var $videoUrl = $('.note-video-url');
                        $videoBtn.removeAttr('disabled');
                        $videoUrl.on('input change keyup', function() {
                            var url = $(this).val().trim();
                            if (url.length > 0) {
                                $videoBtn.removeAttr('disabled');
                            } else {
                                $videoBtn.attr('disabled', 'disabled');
                            }
                        });
                    });
                },
                onImageUpload: function(files) {
                    let formData = new FormData();
                    formData.append('file', files[0]);
                    $.ajax({
                        url: '{{ route("upload.image") }}',
                        method: 'POST',
                        data: formData,
                        contentType: false,
                        processData: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            $('#summernote').summernote('insertImage', response.url);
                        },
                        error: function(xhr) {
                            console.error('Image upload failed:', xhr.responseText);
                        }
                    });
                }
            }
        });
    } catch (e) {
        console.error('Summernote initialization failed:', e);
    }
});
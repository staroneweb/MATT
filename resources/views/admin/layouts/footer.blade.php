<footer class="footer px-4 fs-14 position-sticky bottom-0">
    <div>
        <div href="#" class="text-white">Manual Application Testing Tool © 2025.</div> 
    </div>
    <div class="ms-auto text-white">Powered by&nbsp;<a href="https://staroneweb.co.in" target="_blank" class="teal-green text-decoration-none"><i class="fa fa-star mx-1 text-warning rotate-icon"></i> Star One Web</a></div>
</footer>
</div>
<!-- CoreUI and necessary plugins-->
<script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>

<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/jquery-ui.min.js') }}"></script>

<script src="{{ asset('js/config.js') }}"></script>
<!--script src="{{ asset('js/color-modes.js') }} "></script-->
<script src="{{ asset('js/@coreui/coreui/dist/js/coreui.bundle.min.js') }}"></script>
<script src="{{ asset('js/simplebar/dist/simplebar.min.js') }}"></script>
<script src="{{ asset('js/select2.min.js') }}"></script>
<script src="{{ asset('js/tooltip.js') }}"></script>
<script src="{{ asset('js/dropzone-min.js') }}"></script>
<!--script src="{{ asset('js/summernote.min.js') }}"></script-->
<script src="{{ asset('js/summernote-bs5.min.js') }}"></script>
<script src="{{ asset('js/summernote-init.js') }}"></script>

<!-- Plugins and scripts required by this view-->
 

<!--script src="{{ asset('js/chart.js/dist/chart.umd.js') }}"></script>
<script src="{{ asset('js/@coreui/chartjs/dist/js/coreui-chartjs.js') }}"></script>
<script src="{{ asset('js/main.js') }}"></script>
<script src="{{ asset('js/@coreui/utils/dist/umd/index.js') }}"></script-->


<script>
Dropzone.autoDiscover = false; // Disable Dropzone auto-discovery
let dropzone;
$(document).ready(function () {
    /*$('#summernote').summernote({
        'height':150,
    });*/
    
    $(document).on('click', '.edit-menu-label', function(event) {
        $('.savebtn').removeAttr('disabled');  
        event.preventDefault(); 
        $('#modalLoader').removeClass('display-none');
        var menuLabelId = $(this).data('id');
        $('#menuLabel').val('');
        var url = '{{ route("menulabel.editMenuLabel", ":menu_label_id") }}'.replace(':menu_label_id', menuLabelId);
        $('#editMenuLabelModal').modal('show');        
        $.ajax({
            url: url,
            method: 'GET',
            success: function(data) {
                $('#menuLabel').val(data.menu_label);
//                $('#editMenuLabelModal').modal('show');
$('#modalLoader').addClass('display-none');
                $('#editMenuLabelForm').attr('action', '{{ route("menulabel.editMenuLabel", ":menu_label_id") }}'.replace(':menu_label_id', menuLabelId));
            }
        });
    });

    $('.select2').select2({
        escapeMarkup: function(markup) { return markup; } // Allow HTML in the dropdown
    });
    
    // Apply FontAwesome font family after Select2 initialization
    $('.select2').on('select2:open', function() {
        $('.select2-results__options').css({
            'font-family': 'FontAwesome, Arial, sans-serif',
            'text-transform': 'capitalize',
            'font-size': '12px'
        });
    });

    $('.select2').on('select2:select', function() {
        $('.select2-selection__rendered').css({
            'font-family': 'FontAwesome, Arial, sans-serif',
            'text-transform': 'capitalize',
            'font-size': '12px'
        });
    });

    // Apply styles to the initial selection
    $('.select2-selection__rendered').css({
        'font-family': 'FontAwesome, Arial, sans-serif',
        'text-transform': 'capitalize',
        'font-size': '12px'
    }); 
    setTimeout(function() {
        $('.select2-selection__rendered, .select2-results__option').css({
            'text-transform': 'capitalize',
            'font-size': '12px'
        });
    }, 1000);   
    //getLocalStorage();

    $('#project_developers').select2({
        dropdownParent: $('#assignProjDevelopersModal')
    });
    $('#project_testers').select2({
        dropdownParent: $('#assignProjTestersModal')
    });
    $('#edit_project_developers').select2({
    //$("#project_developers").select2({
        dropdownParent: $('#changeProjDevelopersModal')
    });
    $('#edit_project_testers').select2({
        dropdownParent: $('#changeProjTestersModal')
    });
//    $(".notify_dot").hide();
    $(".seen_dev_test").hide();
    $(".user_icon").removeClass('box-border');
    $(".module_icon").addClass('box-border');
//    callNotificationFunction();
    $('.toggle-notifications').on('click', function(e) {
        e.preventDefault();
        const $hiddenNotifications = $('.hidden-notification');
        const $icon = $(this).find('.fa');
        const isExpanded = $hiddenNotifications.is(':visible');

        if (isExpanded) {
            // Collapse: Hide notifications after the 4th one
            $hiddenNotifications.slideUp();
            $(this).html('View all notifications <i class="fa fa-chevron-down animated-arrow"></i>');
        } else {
            // Expand: Show all notifications
            $hiddenNotifications.slideDown();
            $(this).html('Hide notifications <i class="fa fa-chevron-up animated-arrow"></i>');
        }
    });
    /*const dropzone = new Dropzone("div.my-dropzone", 
        { 
            clickable: true,
            url: "/file/post",
            uploadMultiple: false,
            createImageThumbnails: true,
            //maxThumbnailFilesize: 10,
            thumbnailWidth: 120,
            thumbnailHeight: 120,
            addRemoveLinks: true,
        }
    );*/

//    Dropzone.autoDiscover = false;  // Disable Dropzone auto-discovery
    // Initialize Dropzone
//    Dropzone.autoDiscover = false; // Disable Dropzone auto-discovery
//    let dropzone;
    dropzone = new Dropzone("#my-dropzone,#my-dropzone-execution-evidence", {
//        url: "/file/upload", 
        url: "#",
        autoProcessQueue: false, 
        uploadMultiple: true, 
        parallelUploads: 5,
        maxFiles: 5, 
        //maxFilesize: 10 // in MB //        
        addRemoveLinks: true, 
        dictDefaultMessage: 'Drop files here or click to upload<i class="fa fa-upload ms-1 fs-16"></i> ',
        clickable: true,
        createImageThumbnails: true,
        acceptedFiles: ".jpg,.jpeg,.png",
        dictMaxFilesExceeded: "You can only upload up to 5 files.",
        paramName: "file",
        init: function () {
//            const myDropzone = this;
            // Bind to form submission
            /*document.querySelector("#addTestCaseForm").addEventListener("submit", function (e) {
                e.preventDefault();
                if (myDropzone.getQueuedFiles().length > 0) {
                    myDropzone.processQueue(); // Process files on submit
                } else {
                    alert("Please upload a file.");
                }
            });

            // On successful upload
            this.on("success", function (file, response) {
                console.log("File uploaded successfully:", response);
            });

            // On error
            this.on("error", function (file, errorMessage) {
                console.log("Upload error:", errorMessage);
            });*/
        },
    });
});
/*function getLocalStorage(){
    var menu_id = localStorage.getItem('menu_id');
    var sub_menu_id = localStorage.getItem('sub_menu_id');
    if (menu_id) {
        $('#loader').show();
        $.ajax({
            url: "{{ route('admin.localStorageUpdate') }}",
            method: 'POST',
            data: { 
                _token: '{{ csrf_token() }}',
                menu_id: menu_id,
                sub_menu_id : sub_menu_id
            },
            success: function(data) { 
                $('#loader').hide();
                console.log('Menu IDs stored successfully:', data);

            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
            }
        });
    }    
}*/
var i = 1;
var j = 2;
var countersInitialized = false;

function initializeCounters(mode) {
    if (mode === 'edit') {
        i = {{ $menuEditCount }};
        j = {{ $menuEditCount }} + 1;
    }
    countersInitialized = true;
}
function addNewRow(mode){  
    if (!countersInitialized) {
        initializeCounters(mode);
    }

    //alert("Mode: " + mode);
    //alert("i = " + i + " j = " + j);
    /* var xyz=`<div class="col-3">
        <input type="text" class="form-control fs-14" id="menu_title_${i}" name="menu_title[${i}]" placeholder="Menu Title" />
    </div>`;*/
    /*if(mode=='add'){
        var j=2;
        var i=1; //var i=2;
    }else{
        // edit mode //
        var j = {{ $menuEditCount }};
        alert(j);
        var i = 1;
    }*/
    /*var j=2;
    var i=1; //var i=2;
    if(mode=='edit'){
        var j = {{ $menuEditCount }};
        var i = 1;
    }*/

    $('#addr'+i).html('<li class="row ui-state-default move-cursor m-0 mb-2 flex_nowrap radius-5"><div class="col-1"><input class="form-check-input no-radius select-item" type="checkbox" name="delMenu"><label class="form-check-label"></label><span class="position fs-14 p-0">'+j+'</span><input type="hidden" name="menu_old_order[]" id="menu_old_order_'+i+'" value="'+j+'"/><input type="hidden" name="menu_order[]" id="menu_order_'+i+'" value="'+j+'"/><input type="hidden" name="menu_sequence['+i+']" class="menu_sequence" value="'+j+'" /></div><div class="col-3"><input type="text" class="form-control fs-14" id="menu_title_'+i+'" name="menu_title['+i+']" placeholder="Menu Title" /></div><div class="col-2"><select class="form-select select2" name="menu_icon['+i+']" id="menu_icon_'+i+'"><option value="" style="text-transform: capitalize!important;">Select Icon</option><option value="fa fa-glass">&#xf000; &nbsp;&nbsp;&nbsp; fa-glass</option><option value="fa fa-music">&#xf001; &nbsp;&nbsp;&nbsp; fa-music</option><option value="fa fa-search">&#xf002; &nbsp;&nbsp;&nbsp; fa-search</option><option value="fa fa-envelope">&#xf003; &nbsp;&nbsp;&nbsp; fa-envelope</option><option value="fa fa-heart">&#xf004; &nbsp;&nbsp;&nbsp; fa-heart</option><option value="fa fa-star">&#xf005; &nbsp;&nbsp;&nbsp; fa-star</option><option value="fa fa-user">&#xf007; &nbsp;&nbsp;&nbsp; fa-user</option><option value="fa fa-film">&#xf008; &nbsp;&nbsp;&nbsp; fa-film</option><option value="fa fa-th-large">&#xf009; &nbsp;&nbsp;&nbsp; fa-th-large</option><option value="fa fa-th">&#xf00a; &nbsp;&nbsp;&nbsp; fa-th</option><option value="fa fa-th-list">&#xf00b; &nbsp;&nbsp;&nbsp; fa-th-list</option><option value="fa fa-check">&#xf00c; &nbsp;&nbsp;&nbsp; fa-check</option><option value="fa fa-times">&#xf00d; &nbsp;&nbsp;&nbsp; fa-times</option><option value="fa fa-search-plus">&#xf00e; &nbsp;&nbsp;&nbsp; fa-search-plus</option><option value="fa fa-search-minus">&#xf010; &nbsp;&nbsp;&nbsp; fa-search-minus</option><option value="fa fa-power-off">&#xf011; &nbsp;&nbsp;&nbsp; fa-power-off</option><option value="fa fa-signal">&#xf012; &nbsp;&nbsp;&nbsp; fa-signal</option><option value="fa fa-cog">&#xf013; &nbsp;&nbsp;&nbsp; fa-cog</option><option value="fa fa-home">&#xf015; &nbsp;&nbsp;&nbsp; fa-home</option><option value="fa fa-file">&#xf016; &nbsp;&nbsp;&nbsp; fa-file</option><option value="fa fa-clock">&#xf017; &nbsp;&nbsp;&nbsp; fa-clock</option><option value="fa fa-road">&#xf018; &nbsp;&nbsp;&nbsp; fa-road</option><option value="fa fa-download">&#xf019; &nbsp;&nbsp;&nbsp; fa-download</option><option value="fa fa-arrow-circle-o-down">&#xf01a; &nbsp;&nbsp;&nbsp; fa-arrow-circle-o-down</option><option value="fa fa-arrow-circle-o-up">&#xf01b; &nbsp;&nbsp;&nbsp; fa-arrow-circle-o-up</option><option value="fa fa-inbox">&#xf01c; &nbsp;&nbsp;&nbsp; fa-inbox</option><option value="fa fa-play-circle">&#xf01d; &nbsp;&nbsp;&nbsp; fa-play-circle</option><option value="fa fa-repeat">&#xf01e; &nbsp;&nbsp;&nbsp; fa-repeat</option><option value="fa fa-refresh">&#xf021; &nbsp;&nbsp;&nbsp; fa-refresh</option><option value="fa fa-list-alt">&#xf022; &nbsp;&nbsp;&nbsp; fa-list-alt</option><option value="fa fa-lock">&#xf023; &nbsp;&nbsp;&nbsp; fa-lock</option><option value="fa fa-flag">&#xf024; &nbsp;&nbsp;&nbsp; fa-flag</option><option value="fa fa-headphones">&#xf025; &nbsp;&nbsp;&nbsp; fa-headphones</option><option value="fa fa-volume-off">&#xf026; &nbsp;&nbsp;&nbsp; fa-volume-off</option><option value="fa fa-volume-down">&#xf027; &nbsp;&nbsp;&nbsp; fa-volume-down</option><option value="fa fa-volume-up">&#xf028; &nbsp;&nbsp;&nbsp; fa-volume-up</option><option value="fa fa-qrcode">&#xf029; &nbsp;&nbsp;&nbsp; fa-qrcode</option><option value="fa fa-barcode">&#xf02a; &nbsp;&nbsp;&nbsp; fa-barcode</option><option value="fa fa-tag">&#xf02b; &nbsp;&nbsp;&nbsp; fa-tag</option><option value="fa fa-tags">&#xf02c; &nbsp;&nbsp;&nbsp; fa-tags</option><option value="fa fa-book">&#xf02d; &nbsp;&nbsp;&nbsp; fa-book</option><option value="fa fa-bookmark">&#xf02e; &nbsp;&nbsp;&nbsp; fa-bookmark</option><option value="fa fa-print">&#xf02f; &nbsp;&nbsp;&nbsp; fa-print</option><option value="fa fa-camera">&#xf030; &nbsp;&nbsp;&nbsp; fa-camera</option><option value="fa fa-font">&#xf031; &nbsp;&nbsp;&nbsp; fa-font</option><option value="fa fa-bold">&#xf032; &nbsp;&nbsp;&nbsp; fa-bold</option><option value="fa fa-italic">&#xf033; &nbsp;&nbsp;&nbsp; fa-italic</option><option value="fa fa-text-height">&#xf034; &nbsp;&nbsp;&nbsp; fa-text-height</option><option value="fa fa-text-width">&#xf035; &nbsp;&nbsp;&nbsp; fa-text-width</option><option value="fa fa-align-left">&#xf036; &nbsp;&nbsp;&nbsp; fa-align-left</option><option value="fa fa-align-center">&#xf037; &nbsp;&nbsp;&nbsp; fa-align-center</option><option value="fa fa-align-right">&#xf038; &nbsp;&nbsp;&nbsp; fa-align-right</option><option value="fa fa-align-justify">&#xf039; &nbsp;&nbsp;&nbsp; fa-align-justify</option><option value="fa fa-list">&#xf03a; &nbsp;&nbsp;&nbsp; fa-list</option><option value="fa fa-outdent">&#xf03b; &nbsp;&nbsp;&nbsp; fa-outdent</option><option value="fa fa-indent">&#xf03c; &nbsp;&nbsp;&nbsp; fa-indent</option><option value="fa fa-video-camera">&#xf03d; &nbsp;&nbsp;&nbsp; fa-video-camera</option><option value="fa fa-picture">&#xf03e; &nbsp;&nbsp;&nbsp; fa-picture</option><option value="fa fa-pencil">&#xf040; &nbsp;&nbsp;&nbsp; fa-pencil</option><option value="fa fa-map-marker">&#xf041; &nbsp;&nbsp;&nbsp; fa-map-marker</option><option value="fa fa-adjust">&#xf042; &nbsp;&nbsp;&nbsp; fa-adjust</option><option value="fa fa-tint">&#xf043; &nbsp;&nbsp;&nbsp; fa-tint</option><option value="fa fa-pencil-square">&#xf044; &nbsp;&nbsp;&nbsp; fa-pencil-square</option><option value="fa fa-share-square">&#xf045; &nbsp;&nbsp;&nbsp; fa-share-square</option><option value="fa fa-check-square">&#xf046; &nbsp;&nbsp;&nbsp; fa-check-square</option><option value="fa fa-arrows">&#xf047; &nbsp;&nbsp;&nbsp; fa-arrows</option><option value="fa fa-step-backward">&#xf048; &nbsp;&nbsp;&nbsp; fa-step-backward</option><option value="fa fa-fast-backward">&#xf049; &nbsp;&nbsp;&nbsp; fa-fast-backward</option><option value="fa fa-backward">&#xf04a; &nbsp;&nbsp;&nbsp; fa-backward</option><option value="fa fa-play">&#xf04b; &nbsp;&nbsp;&nbsp; fa-play</option><option value="fa fa-pause">&#xf04c; &nbsp;&nbsp;&nbsp; fa-pause</option><option value="fa fa-stop">&#xf04d; &nbsp;&nbsp;&nbsp; fa-stop</option><option value="fa fa-forward">&#xf04e; &nbsp;&nbsp;&nbsp; fa-forward</option><option value="fa fa-fast-forward">&#xf050; &nbsp;&nbsp;&nbsp; fa-fast-forward</option><option value="fa fa-step-forward">&#xf051; &nbsp;&nbsp;&nbsp; fa-step-forward</option><option value="fa fa-eject">&#xf052; &nbsp;&nbsp;&nbsp; fa-eject</option><option value="fa fa-chevron-left">&#xf053; &nbsp;&nbsp;&nbsp; fa-chevron-left</option><option value="fa fa-chevron-right">&#xf054; &nbsp;&nbsp;&nbsp; fa-chevron-right</option><option value="fa fa-plus-circle">&#xf055; &nbsp;&nbsp;&nbsp; fa-plus-circle</option><option value="fa fa-minus-circle">&#xf056; &nbsp;&nbsp;&nbsp; fa-minus-circle</option><option value="fa fa-times-circle">&#xf057; &nbsp;&nbsp;&nbsp; fa-times-circle</option><option value="fa fa-check-circle">&#xf058; &nbsp;&nbsp;&nbsp; fa-check-circle</option><option value="fa fa-question-circle">&#xf059; &nbsp;&nbsp;&nbsp; fa-question-circle</option><option value="fa fa-info-circle">&#xf05a; &nbsp;&nbsp;&nbsp; fa-info-circle</option><option value="fa fa-crosshairs">&#xf05b; &nbsp;&nbsp;&nbsp; fa-crosshairs</option><option value="fa fa-times-circle">&#xf05c; &nbsp;&nbsp;&nbsp; fa-times-circle</option><option value="fa fa-check-circle">&#xf05d; &nbsp;&nbsp;&nbsp; fa-check-circle</option><option value="fa fa-ban">&#xf05e; &nbsp;&nbsp;&nbsp; fa-ban</option><option value="fa fa-arrow-left">&#xf060; &nbsp;&nbsp;&nbsp; fa-arrow-left</option><option value="fa fa-arrow-right">&#xf061; &nbsp;&nbsp;&nbsp; fa-arrow-right</option><option value="fa fa-arrow-up">&#xf062; &nbsp;&nbsp;&nbsp; fa-arrow-up</option><option value="fa fa-arrow-down">&#xf063; &nbsp;&nbsp;&nbsp; fa-arrow-down</option><option value="fa fa-share">&#xf064; &nbsp;&nbsp;&nbsp; fa-share</option><option value="fa fa-expand">&#xf065; &nbsp;&nbsp;&nbsp; fa-expand</option><option value="fa fa-compress">&#xf066; &nbsp;&nbsp;&nbsp; fa-compress</option><option value="fa fa-plus">&#xf067; &nbsp;&nbsp;&nbsp; fa-plus</option><option value="fa fa-minus">&#xf068; &nbsp;&nbsp;&nbsp; fa-minus</option><option value="fa fa-asterisk">&#xf069; &nbsp;&nbsp;&nbsp; fa-asterisk</option><option value="fa fa-exclamation-circle">&#xf06a; &nbsp;&nbsp;&nbsp; fa-exclamation-circle</option><option value="fa fa-gift">&#xf06b; &nbsp;&nbsp;&nbsp; fa-gift</option><option value="fa fa-leaf">&#xf06c; &nbsp;&nbsp;&nbsp; fa-leaf</option><option value="fa fa-fire">&#xf06d; &nbsp;&nbsp;&nbsp; fa-fire</option><option value="fa fa-eye">&#xf06e; &nbsp;&nbsp;&nbsp; fa-eye</option><option value="fa fa-eye-slash">&#xf070; &nbsp;&nbsp;&nbsp; fa-eye-slash</option><option value="fa fa-exclamation-triangle">&#xf071; &nbsp;&nbsp;&nbsp; fa-exclamation-triangle</option><option value="fa fa-plane">&#xf072; &nbsp;&nbsp;&nbsp; fa-plane</option><option value="fa fa-calendar">&#xf073; &nbsp;&nbsp;&nbsp; fa-calendar</option><option value="fa fa-random">&#xf074; &nbsp;&nbsp;&nbsp; fa-random</option><option value="fa fa-comment">&#xf075; &nbsp;&nbsp;&nbsp; fa-comment</option><option value="fa fa-magnet">&#xf076; &nbsp;&nbsp;&nbsp; fa-magnet</option><option value="fa fa-chevron-up">&#xf077; &nbsp;&nbsp;&nbsp; fa-chevron-up</option><option value="fa fa-chevron-down">&#xf078; &nbsp;&nbsp;&nbsp; fa-chevron-down</option><option value="fa fa-retweet">&#xf079; &nbsp;&nbsp;&nbsp; fa-retweet</option><option value="fa fa-shopping-cart">&#xf07a; &nbsp;&nbsp;&nbsp; fa-shopping-cart</option><option value="fa fa-folder">&#xf07b; &nbsp;&nbsp;&nbsp; fa-folder</option><option value="fa fa-folder-open">&#xf07c; &nbsp;&nbsp;&nbsp; fa-folder-open</option><option value="fa fa-arrows-v">&#xf07d; &nbsp;&nbsp;&nbsp; fa-arrows-v</option><option value="fa fa-arrows-h">&#xf07e; &nbsp;&nbsp;&nbsp; fa-arrows-h</option><option value="fa fa-bar-chart">&#xf080; &nbsp;&nbsp;&nbsp; fa-bar-chart</option><option value="fa fa-twitter-square">&#xf081; &nbsp;&nbsp;&nbsp; fa-twitter-square</option><option value="fa fa-facebook-square">&#xf082; &nbsp;&nbsp;&nbsp; fa-facebook-square</option><option value="fa fa-camera-retro">&#xf083; &nbsp;&nbsp;&nbsp; fa-camera-retro</option><option value="fa fa-key">&#xf084; &nbsp;&nbsp;&nbsp; fa-key</option><option value="fa fa-cogs">&#xf085; &nbsp;&nbsp;&nbsp; fa-cogs</option><option value="fa fa-comments">&#xf086; &nbsp;&nbsp;&nbsp;fa-comments </option><option value="fa fa-thumbs-o-up">&#xf087; &nbsp;&nbsp;&nbsp; fa-thumbs-o-up</option><option value="fa fa-thumbs-o-down">&#xf088; &nbsp;&nbsp;&nbsp; fa-thumbs-o-down</option><option value="fa fa-star-half">&#xf089; &nbsp;&nbsp;&nbsp; fa-star-half</option><option value="fa fa-heart">&#xf08a; &nbsp;&nbsp;&nbsp; fa-heart</option><option value="fa fa-sign-out">&#xf08b; &nbsp;&nbsp;&nbsp; fa-sign-out</option><option value="fa fa-linkedin-square">&#xf08c; &nbsp;&nbsp;&nbsp; fa-linkedin-square</option><option value="fa fa-thumb-tack">&#xf08d; &nbsp;&nbsp;&nbsp; fa-thumb-tack</option><option value="fa fa-external-link">&#xf08e; &nbsp;&nbsp;&nbsp; fa-external-link</option><option value="fa fa-sign-in">&#xf090; &nbsp;&nbsp;&nbsp; fa-sign-in</option><option value="fa fa-trophy">&#xf091; &nbsp;&nbsp;&nbsp; fa-trophy</option><option value="fa fa-github-square">&#xf092; &nbsp;&nbsp;&nbsp; fa-github-square</option><option value="fa fa-upload">&#xf093; &nbsp;&nbsp;&nbsp; fa-upload</option><option value="fa fa-lemon">&#xf094; &nbsp;&nbsp;&nbsp; fa-lemon</option><option value="fa fa-phone">&#xf095; &nbsp;&nbsp;&nbsp; fa-phone</option><option value="fa fa-square">&#xf096; &nbsp;&nbsp;&nbsp; fa-square</option><option value="fa fa-bookmark">&#xf097; &nbsp;&nbsp;&nbsp; fa-bookmark</option><option value="fa fa-phone-square">&#xf098; &nbsp;&nbsp;&nbsp; fa-phone-square</option><option value="fa fa-twitter">&#xf099; &nbsp;&nbsp;&nbsp; fa-twitter</option><option value="fa fa-facebook">&#xf09a; &nbsp;&nbsp;&nbsp; fa-facebook</option><option value="fa fa-github">&#xf09b; &nbsp;&nbsp;&nbsp; fa-github</option><option value="fa fa-unlock">&#xf09c; &nbsp;&nbsp;&nbsp; fa-unlock</option><option value="fa fa-credit-card">&#xf09d; &nbsp;&nbsp;&nbsp; fa-credit-card</option><option value="fa fa-rss">&#xf09e; &nbsp;&nbsp;&nbsp; fa-rss</option><option value="fa fa-hdd">&#xf0a0; &nbsp;&nbsp;&nbsp; fa-hdd</option><option value="fa fa-bullhorn">&#xf0a1; &nbsp;&nbsp;&nbsp; fa-bullhorn</option><option value="fa fa-bell">&#xf0f3; &nbsp;&nbsp;&nbsp; fa-bell</option><option value="fa fa-certificate">&#xf0a3; &nbsp;&nbsp;&nbsp; fa-certificate</option><option value="fa fa-hand-o-right">&#xf0a4; &nbsp;&nbsp;&nbsp; fa-hand-o-right</option><option value="fa fa-hand-o-left">&#xf0a5; &nbsp;&nbsp;&nbsp; fa-hand-o-left</option><option value="fa fa-hand-o-up">&#xf0a6; &nbsp;&nbsp;&nbsp; fa-hand-o-up</option><option value="fa fa-hand-o-down">&#xf0a7; &nbsp;&nbsp;&nbsp; fa-hand-o-down</option><option value="fa fa-arrow-circle-left">&#xf0a8; &nbsp;&nbsp;&nbsp; fa-arrow-circle-left</option><option value="fa fa-arrow-circle-right">&#xf0a9; &nbsp;&nbsp;&nbsp; fa-arrow-circle-right</option><option value="fa fa-arrow-circle-up">&#xf0aa; &nbsp;&nbsp;&nbsp; fa-arrow-circle-up</option><option value="fa fa-arrow-circle-down">&#xf0ab; &nbsp;&nbsp;&nbsp; fa-arrow-circle-down</option><option value="fa fa-globe">&#xf0ac; &nbsp;&nbsp;&nbsp; fa-globe</option><option value="fa fa-wrench">&#xf0ad; &nbsp;&nbsp;&nbsp; fa-wrench</option><option value="fa fa-tasks">&#xf0ae; &nbsp;&nbsp;&nbsp; fa-tasks</option><option value="fa fa-filter">&#xf0b0; &nbsp;&nbsp;&nbsp; fa-filter</option><option value="fa fa-briefcase">&#xf0b1; &nbsp;&nbsp;&nbsp;fa-briefcase </option><option value="fa fa-arrows-alt">&#xf0b2; &nbsp;&nbsp;&nbsp; fa-arrows-alt</option><option value="fa fa-users">&#xf0c0; &nbsp;&nbsp;&nbsp; fa-users</option><option value="fa fa-link">&#xf0c1; &nbsp;&nbsp;&nbsp; fa-link</option><option value="fa fa-cloud">&#xf0c2; &nbsp;&nbsp;&nbsp; fa-cloud</option><option value="fa fa-flask">&#xf0c3; &nbsp;&nbsp;&nbsp; fa-flask</option><option value="fa fa-scissors">&#xf0c4; &nbsp;&nbsp;&nbsp; fa-scissors</option><option value="fa fa-files">&#xf0c5; &nbsp;&nbsp;&nbsp; fa-files</option><option value="fa fa-paperclip">&#xf0c6; &nbsp;&nbsp;&nbsp; fa-paperclip</option><option value="fa fa-floppy">&#xf0c7; &nbsp;&nbsp;&nbsp; fa-floppy</option><option value="fa fa-square">&#xf0c8; &nbsp;&nbsp;&nbsp; fa-square</option><option value="fa fa-bars">&#xf0c9; &nbsp;&nbsp;&nbsp; fa-bars</option><option value="fa fa-list-ul">&#xf0ca; &nbsp;&nbsp;&nbsp; fa-list-ul</option><option value="fa fa-list-ol">&#xf0cb; &nbsp;&nbsp;&nbsp; fa-list-ol</option><option value="fa fa-strikethrough">&#xf0cc; &nbsp;&nbsp;&nbsp; fa-strikethrough</option><option value="fa fa-underline">&#xf0cd; &nbsp;&nbsp;&nbsp; fa-underline</option><option value="fa fa-table">&#xf0ce; &nbsp;&nbsp;&nbsp; fa-table</option><option value="fa fa-magic">&#xf0d0; &nbsp;&nbsp;&nbsp; fa-magic</option><option value="fa fa-truck">&#xf0d1; &nbsp;&nbsp;&nbsp; fa-truck</option><option value="fa fa-pinterest">&#xf0d2; &nbsp;&nbsp;&nbsp;fa-pinterest </option><option value="fa fa-pinterest-square">&#xf0d3; &nbsp;&nbsp;&nbsp; fa-pinterest-square</option><option value="fa fa-google-plus-square">&#xf0d4; &nbsp;&nbsp;&nbsp; fa-google-plus-square</option><option value="fa fa-google-plus">&#xf0d5; &nbsp;&nbsp;&nbsp; fa-google-plus</option><option value="fa fa-money">&#xf0d6; &nbsp;&nbsp;&nbsp; fa-money</option><option value="fa fa-caret-down">&#xf0d7; &nbsp;&nbsp;&nbsp; fa-caret-down</option><option value="fa fa-caret-up">&#xf0d8; &nbsp;&nbsp;&nbsp; fa-caret-up</option><option value="fa fa-caret-left">&#xf0d9; &nbsp;&nbsp;&nbsp; fa-caret-left</option><option value="fa fa-caret-right">&#xf0da; &nbsp;&nbsp;&nbsp; fa-caret-right</option><option value="fa fa-columns">&#xf0db; &nbsp;&nbsp;&nbsp; fa-columns</option><option value="fa fa-sort">&#xf0dc; &nbsp;&nbsp;&nbsp; fa-sort</option><option value="fa fa-sort-desc">&#xf0dd; &nbsp;&nbsp;&nbsp; fa-sort-desc</option><option value="fa fa-sort-asc">&#xf0de; &nbsp;&nbsp;&nbsp; fa-sort-asc</option><option value="fa fa-envelope">&#xf0e0; &nbsp;&nbsp;&nbsp; fa-envelope</option><option value="fa fa-linkedin">&#xf0e1; &nbsp;&nbsp;&nbsp; fa-linkedin</option><option value="fa fa-undo">&#xf0e2; &nbsp;&nbsp;&nbsp; fa-undo</option><option value="fa fa-gavel">&#xf0e3; &nbsp;&nbsp;&nbsp; fa-gavel</option><option value="fa fa-tachometer">&#xf0e4; &nbsp;&nbsp;&nbsp; fa-tachometer</option><option value="fa fa-comment">&#xf0e5; &nbsp;&nbsp;&nbsp;fa-comment-o </option><option value="fa fa-comments">&#xf0e6; &nbsp;&nbsp;&nbsp; fa-comments</option><option value="fa fa-bolt">&#xf0e7; &nbsp;&nbsp;&nbsp; fa-bolt</option><option value="fa fa-sitemap">&#xf0e8; &nbsp;&nbsp;&nbsp; fa-sitemap</option><option value="fa fa-umbrella">&#xf0e9; &nbsp;&nbsp;&nbsp; fa-umbrella</option><option value="fa fa-clipboard">&#xf0ea; &nbsp;&nbsp;&nbsp; fa-clipboard</option><option value="fa fa-lightbulb">&#xf0eb; &nbsp;&nbsp;&nbsp; fa-lightbulb</option><option value="fa fa-exchange">&#xf0ec; &nbsp;&nbsp;&nbsp; fa-exchange</option><option value="fa fa-cloud-download">&#xf0ed; &nbsp;&nbsp;&nbsp; fa-cloud-download</option><option value="fa fa-cloud-upload">&#xf0ee; &nbsp;&nbsp;&nbsp; fa-cloud-upload</option><option value="fa fa-user-md">&#xf0f0; &nbsp;&nbsp;&nbsp; fa-user-md</option><option value="fa fa-stethoscope">&#xf0f1; &nbsp;&nbsp;&nbsp; fa-stethoscope</option><option value="fa fa-suitcase">&#xf0f2; &nbsp;&nbsp;&nbsp; fa-suitcase</option><option value="fa fa-bell">&#xf0a2; &nbsp;&nbsp;&nbsp; fa-bell</option><option value="fa fa-coffee">&#xf0f4; &nbsp;&nbsp;&nbsp; fa-coffee</option><option value="fa fa-cutlery">&#xf0f5; &nbsp;&nbsp;&nbsp; fa-cutlery</option><option value="fa fa-file-text">&#xf0f6; &nbsp;&nbsp;&nbsp; fa-file-text</option><option value="fa fa-building">&#xf0f7; &nbsp;&nbsp;&nbsp; fa-building</option><option value="fa fa-hospital">&#xf0f8; &nbsp;&nbsp;&nbsp; fa-hospital</option><option value="fa fa-ambulance">&#xf0f9; &nbsp;&nbsp;&nbsp; fa-ambulance</option><option value="fa fa-medkit">&#xf0fa; &nbsp;&nbsp;&nbsp; fa-medkit</option><option value="fa fa-fighter-jet">&#xf0fb; &nbsp;&nbsp;&nbsp; fa-fighter-jet</option><option value="fa fa-beer">&#xf0fc; &nbsp;&nbsp;&nbsp; fa-beer</option><option value="fa fa-h-square">&#xf0fd; &nbsp;&nbsp;&nbsp; fa-h-square</option><option value="fa fa-plus-square">&#xf0fe; &nbsp;&nbsp;&nbsp; fa-plus-square</option><option value="fa fa-angle-double-left">&#xf100; &nbsp;&nbsp;&nbsp; fa-angle-double-left</option><option value="fa fa-angle-double-right">&#xf101; &nbsp;&nbsp;&nbsp; fa-angle-double-right</option><option value="fa fa-angle-double-up">&#xf102; &nbsp;&nbsp;&nbsp; fa-angle-double-up</option><option value="fa fa-angle-double-down">&#xf103; &nbsp;&nbsp;&nbsp; fa-angle-double-down</option><option value="fa fa-angle-left">&#xf104; &nbsp;&nbsp;&nbsp; fa-angle-left</option><option value="fa fa-angle-right">&#xf105; &nbsp;&nbsp;&nbsp; fa-angle-right</option><option value="fa fa-angle-up">&#xf106; &nbsp;&nbsp;&nbsp; fa-angle-up</option><option value="fa fa-angle-down">&#xf107; &nbsp;&nbsp;&nbsp; fa-angle-down</option><option value="fa fa-desktop">&#xf108; &nbsp;&nbsp;&nbsp; fa-desktop</option><option value="fa fa-laptop">&#xf109; &nbsp;&nbsp;&nbsp; fa-laptop</option><option value="fa fa-tablet">&#xf10a; &nbsp;&nbsp;&nbsp; fa-tablet</option><option value="fa fa-mobile">&#xf10b; &nbsp;&nbsp;&nbsp; fa-mobile</option><option value="fa fa-circle">&#xf10c; &nbsp;&nbsp;&nbsp;fa-circle-o </option><option value="fa fa-quote-left">&#xf10d; &nbsp;&nbsp;&nbsp; fa-quote-left</option><option value="fa fa-quote-right">&#xf10e; &nbsp;&nbsp;&nbsp; fa-quote-right</option><option value="fa fa-spinner">&#xf110; &nbsp;&nbsp;&nbsp; fa-spinner</option><option value="fa fa-circle">&#xf111; &nbsp;&nbsp;&nbsp; fa-circle</option><option value="fa fa-reply">&#xf112; &nbsp;&nbsp;&nbsp; fa-reply</option><option value="fa fa-github-alt">&#xf113; &nbsp;&nbsp;&nbsp; fa-github-alt</option><option value="fa fa-folder">&#xf114; &nbsp;&nbsp;&nbsp; fa-folder</option><option value="fa fa-folder-open">&#xf115; &nbsp;&nbsp;&nbsp; fa-folder-open</option><option value="fa fa-smile">&#xf118; &nbsp;&nbsp;&nbsp; fa-smile</option><option value="fa fa-frown">&#xf119; &nbsp;&nbsp;&nbsp; fa-frown</option><option value="fa fa-meh">&#xf11a; &nbsp;&nbsp;&nbsp; fa-meh</option><option value="fa fa-gamepad">&#xf11b; &nbsp;&nbsp;&nbsp; fa-gamepad</option><option value="fa fa-keyboard">&#xf11c; &nbsp;&nbsp;&nbsp; fa-keyboard</option><option value="fa fa-flag">&#xf11d; &nbsp;&nbsp;&nbsp; fa-flag</option><option value="fa fa-flag-checkered">&#xf11e; &nbsp;&nbsp;&nbsp; fa-flag-checkered</option><option value="fa fa-terminal">&#xf120; &nbsp;&nbsp;&nbsp; fa-terminal</option><option value="fa fa-code">&#xf121; &nbsp;&nbsp;&nbsp; fa-code</option><option value="fa fa-reply-all">&#xf122; &nbsp;&nbsp;&nbsp; fa-reply-all</option><option value="fa fa-location-arrow">&#xf124; &nbsp;&nbsp;&nbsp; fa-location-arrow</option><option value="fa fa-crop">&#xf125; &nbsp;&nbsp;&nbsp; fa-crop</option><option value="fa fa-code-fork">&#xf126; &nbsp;&nbsp;&nbsp; fa-code-fork</option><option value="fa fa-chain-broken">&#xf127; &nbsp;&nbsp;&nbsp; fa-chain-broken</option><option value="fa fa-question">&#xf128; &nbsp;&nbsp;&nbsp; fa-question</option><option value="fa fa-info">&#xf129; &nbsp;&nbsp;&nbsp; fa-info</option><option value="fa fa-exclamation">&#xf12a; &nbsp;&nbsp;&nbsp; fa-exclamation</option><option value="fa fa-superscript">&#xf12b; &nbsp;&nbsp;&nbsp; fa-superscript</option><option value="fa fa-subscript">&#xf12c; &nbsp;&nbsp;&nbsp; fa-subscript</option><option value="fa fa-eraser">&#xf12d; &nbsp;&nbsp;&nbsp; fa-eraser</option><option value="fa fa-puzzle-piece">&#xf12e; &nbsp;&nbsp;&nbsp; fa-puzzle-piece</option><option value="fa fa-microphone">&#xf130; &nbsp;&nbsp;&nbsp; fa-microphone</option><option value="fa fa-microphone-slash">&#xf131; &nbsp;&nbsp;&nbsp; fa-microphone-slash</option><option value="fa fa-shield">&#xf132; &nbsp;&nbsp;&nbsp; fa-shield</option><option value="fa fa-calendar">&#xf133; &nbsp;&nbsp;&nbsp; fa-calendar</option><option value="fa fa-fire-extinguisher">&#xf134; &nbsp;&nbsp;&nbsp; fa-fire-extinguisher</option><option value="fa fa-rocket">&#xf135; &nbsp;&nbsp;&nbsp; fa-rocket</option><option value="fa fa-maxcdn">&#xf136; &nbsp;&nbsp;&nbsp; fa-maxcdn</option><option value="fa fa-chevron-circle-left">&#xf137; &nbsp;&nbsp;&nbsp; fa-chevron-circle-left</option><option value="fa fa-chevron-circle-right">&#xf138; &nbsp;&nbsp;&nbsp; fa-chevron-circle-right</option><option value="fa fa-chevron-circle-up">&#xf139; &nbsp;&nbsp;&nbsp; fa-chevron-circle-up</option><option value="fa fa-chevron-circle-down">&#xf13a; &nbsp;&nbsp;&nbsp; fa-chevron-circle-down</option><option value="fa fa-html5">&#xf13b; &nbsp;&nbsp;&nbsp; fa-html5</option><option value="fa fa-css3">&#xf13c; &nbsp;&nbsp;&nbsp; fa-css3</option><option value="fa fa-anchor">&#xf13d; &nbsp;&nbsp;&nbsp; fa-anchor</option><option value="fa fa-unlock-alt">&#xf13e; &nbsp;&nbsp;&nbsp; fa-unlock-alt</option><option value="fa fa-bullseye">&#xf140; &nbsp;&nbsp;&nbsp; fa-bullseye</option><option value="fa fa-ellipsis-h">&#xf141; &nbsp;&nbsp;&nbsp; fa-ellipsis-h</option><option value="fa fa-ellipsis-v">&#xf142; &nbsp;&nbsp;&nbsp; fa-ellipsis-v</option><option value="fa fa-rss-square">&#xf143; &nbsp;&nbsp;&nbsp; fa-rss-square</option><option value="fa fa-play-circle">&#xf144; &nbsp;&nbsp;&nbsp; fa-play-circle</option><option value="fa fa-ticket">&#xf145; &nbsp;&nbsp;&nbsp; fa-ticket</option><option value="fa fa-minus-square">&#xf146; &nbsp;&nbsp;&nbsp; fa-minus-square</option><option value="fa fa-level-up">&#xf148; &nbsp;&nbsp;&nbsp; fa-level-up</option><option value="fa fa-level-down">&#xf149; &nbsp;&nbsp;&nbsp; fa-level-down</option><option value="fa fa-check-square">&#xf14a; &nbsp;&nbsp;&nbsp; fa-check-square</option><option value="fa fa-pencil-square">&#xf14b; &nbsp;&nbsp;&nbsp; fa-pencil-square</option><option value="fa fa-external-link-square">&#xf14c; &nbsp;&nbsp;&nbsp; fa-external-link-square</option><option value="fa fa-share-square">&#xf14d; &nbsp;&nbsp;&nbsp; fa-share-square</option><option value="fa fa-compass">&#xf14e; &nbsp;&nbsp;&nbsp; fa-compass</option><option value="fa fa-caret-square-o-down">&#xf150; &nbsp;&nbsp;&nbsp; fa-caret-square-o-down</option><option value="fa fa-caret-square-o-up">&#xf151; &nbsp;&nbsp;&nbsp; fa-caret-square-o-up</option><option value="fa fa-caret-square-o-right">&#xf152; &nbsp;&nbsp;&nbsp; fa-caret-square-o-right</option><option value="fa fa-eur">&#xf153; &nbsp;&nbsp;&nbsp; fa-eur</option><option value="fa fa-gbp">&#xf154; &nbsp;&nbsp;&nbsp; fa-gbp</option><option value="fa fa-usd">&#xf155; &nbsp;&nbsp;&nbsp; fa-usd</option><option value="fa fa-inr">&#xf156; &nbsp;&nbsp;&nbsp; fa-inr</option><option value="fa fa-jpy">&#xf157; &nbsp;&nbsp;&nbsp; fa-jpy</option><option value="fa fa-rub">&#xf158; &nbsp;&nbsp;&nbsp; fa-rub</option><option value="fa fa-krw">&#xf159; &nbsp;&nbsp;&nbsp; fa-krw</option><option value="fa fa-btc">&#xf15a; &nbsp;&nbsp;&nbsp; fa-btc</option><option value="fa fa-file">&#xf15b; &nbsp;&nbsp;&nbsp; fa-file</option><option value="fa fa-file-text">&#xf15c; &nbsp;&nbsp;&nbsp; fa-file-text</option><option value="fa fa-sort-alpha-asc">&#xf15d; &nbsp;&nbsp;&nbsp; fa-sort-alpha-asc</option><option value="fa fa-sort-alpha-desc">&#xf15e; &nbsp;&nbsp;&nbsp; fa-sort-alpha-desc</option><option value="fa fa-sort-amount-asc">&#xf160; &nbsp;&nbsp;&nbsp; fa-sort-amount-asc</option><option value="fa fa-sort-amount-desc">&#xf161; &nbsp;&nbsp;&nbsp; fa-sort-amount-desc</option><option value="fa fa-sort-numeric-asc">&#xf162; &nbsp;&nbsp;&nbsp; fa-sort-numeric-asc</option><option value="fa fa-sort-numeric-desc">&#xf163; &nbsp;&nbsp;&nbsp; fa-sort-numeric-desc</option><option value="fa fa-thumbs-up">&#xf164; &nbsp;&nbsp;&nbsp; fa-thumbs-up</option><option value="fa fa-thumbs-down">&#xf165; &nbsp;&nbsp;&nbsp; fa-thumbs-down</option><option value="fa fa-youtube-square">&#xf166; &nbsp;&nbsp;&nbsp; fa-youtube-square</option><option value="fa fa-youtube">&#xf167; &nbsp;&nbsp;&nbsp; fa-youtube</option><option value="fa fa-xing">&#xf168; &nbsp;&nbsp;&nbsp; fa-xing</option><option value="fa fa-xing-square">&#xf169; &nbsp;&nbsp;&nbsp; fa-xing-square</option><option value="fa fa-youtube-play">&#xf16a; &nbsp;&nbsp;&nbsp; fa-youtube-play</option><option value="fa fa-dropbox">&#xf16b; &nbsp;&nbsp;&nbsp; fa-dropbox</option><option value="fa fa-stack-overflow">&#xf16c; &nbsp;&nbsp;&nbsp; fa-stack-overflow</option><option value="fa fa-instagram">&#xf16d; &nbsp;&nbsp;&nbsp; fa-instagram</option><option value="fa fa-flickr">&#xf16e; &nbsp;&nbsp;&nbsp; fa-flickr</option><option value="fa fa-adn">&#xf170; &nbsp;&nbsp;&nbsp; fa-adn</option><option value="fa fa-bitbucket">&#xf171; &nbsp;&nbsp;&nbsp; fa-bitbucket</option><option value="fa fa-bitbucket-square">&#xf172; &nbsp;&nbsp;&nbsp; fa-bitbucket-square</option><option value="fa fa-tumblr">&#xf173; &nbsp;&nbsp;&nbsp; fa-tumblr</option><option value="fa fa-tumblr-square">&#xf174; &nbsp;&nbsp;&nbsp; fa-tumblr-square</option><option value="fa fa-long-arrow-down">&#xf175; &nbsp;&nbsp;&nbsp; fa-long-arrow-down</option><option value="fa fa-long-arrow-up">&#xf176; &nbsp;&nbsp;&nbsp; fa-long-arrow-up</option><option value="fa fa-long-arrow-left">&#xf177; &nbsp;&nbsp;&nbsp; fa-long-arrow-left</option><option value="fa fa-long-arrow-right">&#xf178; &nbsp;&nbsp;&nbsp; fa-long-arrow-right</option><option value="fa fa-apple">&#xf179; &nbsp;&nbsp;&nbsp; fa-apple</option><option value="fa fa-windows">&#xf17a; &nbsp;&nbsp;&nbsp; fa-windows</option><option value="fa fa-android">&#xf17b; &nbsp;&nbsp;&nbsp; fa-android</option><option value="fa fa-linux">&#xf17c; &nbsp;&nbsp;&nbsp; fa-linux</option><option value="fa fa-dribbble">&#xf17d; &nbsp;&nbsp;&nbsp; fa-dribbble</option><option value="fa fa-skype">&#xf17e; &nbsp;&nbsp;&nbsp; fa-skype</option><option value="fa fa-foursquare">&#xf180; &nbsp;&nbsp;&nbsp; fa-foursquare</option><option value="fa fa-trello">&#xf181; &nbsp;&nbsp;&nbsp; fa-trello</option><option value="fa fa-female">&#xf182; &nbsp;&nbsp;&nbsp; fa-female</option><option value="fa fa-male">&#xf183; &nbsp;&nbsp;&nbsp; fa-male</option><option value="fa fa-gratipay">&#xf184; &nbsp;&nbsp;&nbsp; fa-gratipay</option><option value="fa fa-sun">&#xf185; &nbsp;&nbsp;&nbsp; fa-sun</option><option value="fa fa-moo">&#xf186; &nbsp;&nbsp;&nbsp; fa-moon</option><option value="fa fa-archive">&#xf187; &nbsp;&nbsp;&nbsp; fa-archive</option><option value="fa fa-bug">&#xf188; &nbsp;&nbsp;&nbsp; fa-bug</option><option value="fa fa-vk">&#xf189; &nbsp;&nbsp;&nbsp; fa-vk</option><option value="fa fa-weibo">&#xf18a; &nbsp;&nbsp;&nbsp; fa-weibo</option><option value="fa fa-renren">&#xf18b; &nbsp;&nbsp;&nbsp; fa-renren</option><option value="fa fa-pagelines">&#xf18c; &nbsp;&nbsp;&nbsp; fa-pagelines</option><option value="fa fa-stack-exchange">&#xf18d; &nbsp;&nbsp;&nbsp; fa-stack-exchange</option><option value="fa fa-arrow-circle-o-right">&#xf18e; &nbsp;&nbsp;&nbsp; fa-arrow-circle-o-right</option><option value="fa fa-arrow-circle-o-left">&#xf190; &nbsp;&nbsp;&nbsp; fa-arrow-circle-o-left</option><option value="fa fa-caret-square-o-left">&#xf191; &nbsp;&nbsp;&nbsp; fa-caret-square-o-left</option><option value="fa fa-dot-circle">&#xf192; &nbsp;&nbsp;&nbsp; fa-dot-circle</option><option value="fa fa-wheelchair">&#xf193; &nbsp;&nbsp;&nbsp; fa-wheelchair</option><option value="fa fa-vimeo-square">&#xf194; &nbsp;&nbsp;&nbsp; fa-vimeo-square</option><option value="fa fa-try">&#xf195; &nbsp;&nbsp;&nbsp; fa-try</option><option value="fa fa-space-shuttle">&#xf197; &nbsp;&nbsp;&nbsp; fa-space-shuttle</option><option value="fa fa-slack">&#xf198; &nbsp;&nbsp;&nbsp; fa-slack</option><option value="fa fa-envelope-square">&#xf199; &nbsp;&nbsp;&nbsp; fa-envelope-square</option><option value="fa fa-wordpress">&#xf19a; &nbsp;&nbsp;&nbsp; fa-wordpress</option><option value="fa fa-openid">&#xf19b; &nbsp;&nbsp;&nbsp; fa-openid</option><option value="fa fa-university">&#xf19c; &nbsp;&nbsp;&nbsp; fa-university</option><option value="fa fa-graduation-cap">&#xf19d; &nbsp;&nbsp;&nbsp; fa-graduation-cap</option><option value="fa fa-yahoo">&#xf19e; &nbsp;&nbsp;&nbsp; fa-yahoo</option><option value="fa fa-google">&#xf1a0; &nbsp;&nbsp;&nbsp; fa-google</option><option value="fa fa-reddit">&#xf1a1; &nbsp;&nbsp;&nbsp; fa-reddit</option><option value="fa fa-reddit-square">&#xf1a2; &nbsp;&nbsp;&nbsp; fa-reddit-square</option><option value="fa fa-stumbleupon-circle">&#xf1a3; &nbsp;&nbsp;&nbsp; fa-stumbleupon-circle</option><option value="fa fa-stumbleupon">&#xf1a4; &nbsp;&nbsp;&nbsp; fa-stumbleupon</option><option value="fa fa-delicious">&#xf1a5; &nbsp;&nbsp;&nbsp; fa-delicious</option><option value="fa fa-digg">&#xf1a6; &nbsp;&nbsp;&nbsp; fa-digg</option><option value="fa fa-pied-piper-pp">&#xf1a7; &nbsp;&nbsp;&nbsp; fa-pied-piper-pp</option><option value="fa fa-pied-piper-alt">&#xf1a8; &nbsp;&nbsp;&nbsp; fa-pied-piper-alt</option><option value="fa fa-drupal">&#xf1a9; &nbsp;&nbsp;&nbsp; fa-drupal</option><option value="fa fa-joomla">&#xf1aa; &nbsp;&nbsp;&nbsp; fa-joomla</option><option value="fa fa-language">&#xf1ab; &nbsp;&nbsp;&nbsp; fa-language</option><option value="fa fa-fax">&#xf1ac; &nbsp;&nbsp;&nbsp; fa-fax</option><option value="fa fa-building">&#xf1ad; &nbsp;&nbsp;&nbsp; fa-building</option><option value="fa fa-child">&#xf1ae; &nbsp;&nbsp;&nbsp; fa-child</option><option value="fa fa-paw">&#xf1b0; &nbsp;&nbsp;&nbsp; fa-paw</option><option value="fa fa-spoon">&#xf1b1; &nbsp;&nbsp;&nbsp; fa-spoon</option><option value="fa fa-cube">&#xf1b2; &nbsp;&nbsp;&nbsp; fa-cube</option><option value="fa fa-cubes">&#xf1b3; &nbsp;&nbsp;&nbsp; fa-cubes</option><option value="fa fa-behance">&#xf1b4; &nbsp;&nbsp;&nbsp; fa-behance</option><option value="fa fa-behance-square">&#xf1b5; &nbsp;&nbsp;&nbsp; fa-behance-square</option><option value="fa fa-steam">&#xf1b6; &nbsp;&nbsp;&nbsp; fa-steam</option><option value="fa fa-steam-square">&#xf1b7; &nbsp;&nbsp;&nbsp; fa-steam-square</option><option value="fa fa-recycle">&#xf1b8; &nbsp;&nbsp;&nbsp; fa-recycle</option><option value="fa fa-car">&#xf1b9; &nbsp;&nbsp;&nbsp; fa-car</option><option value="fa fa-taxi">&#xf1ba; &nbsp;&nbsp;&nbsp; fa-taxi</option><option value="fa fa-tree">&#xf1bb; &nbsp;&nbsp;&nbsp; fa-tree</option><option value="fa fa-spotify">&#xf1bc; &nbsp;&nbsp;&nbsp; fa-spotify</option><option value="fa fa-deviantart">&#xf1bd; &nbsp;&nbsp;&nbsp; fa-deviantart</option><option value="fa fa-soundcloud">&#xf1be; &nbsp;&nbsp;&nbsp; fa-soundcloud</option><option value="fa fa-database">&#xf1c0; &nbsp;&nbsp;&nbsp; fa-database</option><option value="fa fa-file-pdf">&#xf1c1; &nbsp;&nbsp;&nbsp; fa-file-pdf</option><option value="fa fa-file-word">&#xf1c2; &nbsp;&nbsp;&nbsp; fa-file-word</option><option value="fa fa-file-excel">&#xf1c3; &nbsp;&nbsp;&nbsp; fa-file-excel</option><option value="fa fa-file-powerpoint">&#xf1c4; &nbsp;&nbsp;&nbsp; fa-file-powerpoint</option><option value="fa fa-file-image">&#xf1c5; &nbsp;&nbsp;&nbsp; fa-file-image</option><option value="fa fa-file-archive">&#xf1c6; &nbsp;&nbsp;&nbsp; fa-file-archive</option><option value="fa fa-file-audio">&#xf1c7; &nbsp;&nbsp;&nbsp; fa-file-audio</option><option value="fa fa-file-video">&#xf1c8; &nbsp;&nbsp;&nbsp; fa-file-video</option><option value="fa fa-file-code">&#xf1c9; &nbsp;&nbsp;&nbsp; fa-file-code</option><option value="fa fa-vine">&#xf1ca; &nbsp;&nbsp;&nbsp; fa-vine</option><option value="fa fa-codepen">&#xf1cb; &nbsp;&nbsp;&nbsp; fa-codepen</option><option value="fa fa-jsfiddle">&#xf1cc; &nbsp;&nbsp;&nbsp; fa-jsfiddle</option><option value="fa fa-life-ring">&#xf1cd; &nbsp;&nbsp;&nbsp; fa-life-ring</option><option value="fa fa-circle-o-notch">&#xf1ce; &nbsp;&nbsp;&nbsp; fa-circle-o-notch</option><option value="fa fa-rebel">&#xf1d0; &nbsp;&nbsp;&nbsp; fa-rebel</option><option value="fa fa-empire">&#xf1d1; &nbsp;&nbsp;&nbsp; fa-empire</option><option value="fa fa-git-square">&#xf1d2; &nbsp;&nbsp;&nbsp; fa-git-square</option><option value="fa fa-git">&#xf1d3; &nbsp;&nbsp;&nbsp; fa-git</option><option value="fa fa-hacker-news">&#xf1d4; &nbsp;&nbsp;&nbsp; fa-hacker-news</option><option value="fa fa-tencent-weibo">&#xf1d5; &nbsp;&nbsp;&nbsp; fa-tencent-weibo</option><option value="fa fa-qq">&#xf1d6; &nbsp;&nbsp;&nbsp; fa-qq</option><option value="fa fa-weixin">&#xf1d7; &nbsp;&nbsp;&nbsp; fa-weixin</option><option value="fa fa-paper-plane">&#xf1d8; &nbsp;&nbsp;&nbsp; fa-paper-plane</option><option value="fa fa-history">&#xf1da; &nbsp;&nbsp;&nbsp; fa-history</option><option value="fa fa-circle-thin">&#xf1db; &nbsp;&nbsp;&nbsp; fa-circle-thin</option><option value="fa fa-header">&#xf1dc; &nbsp;&nbsp;&nbsp; fa-header</option><option value="fa fa-paragraph">&#xf1dd; &nbsp;&nbsp;&nbsp; fa-paragraph</option><option value="fa fa-sliders">&#xf1de; &nbsp;&nbsp;&nbsp; fa-sliders</option><option value="fa fa-share-alt">&#xf1e0; &nbsp;&nbsp;&nbsp; fa-share-alt</option><option value="fa fa-share-alt-square">&#xf1e1; &nbsp;&nbsp;&nbsp; fa-share-alt-square</option><option value="fa fa-bomb">&#xf1e2; &nbsp;&nbsp;&nbsp; fa-bomb</option><option value="fa fa-futbol">&#xf1e3; &nbsp;&nbsp;&nbsp; fa-futbol</option><option value="fa fa-tty">&#xf1e4; &nbsp;&nbsp;&nbsp; fa-tty</option><option value="fa fa-binoculars">&#xf1e5; &nbsp;&nbsp;&nbsp; fa-binoculars</option><option value="fa fa-plug">&#xf1e6; &nbsp;&nbsp;&nbsp; fa-plug</option><option value="fa fa-slideshare">&#xf1e7; &nbsp;&nbsp;&nbsp; fa-slideshare</option><option value="fa fa-twitch">&#xf1e8; &nbsp;&nbsp;&nbsp; fa-twitch</option><option value="fa fa-yelp">&#xf1e9; &nbsp;&nbsp;&nbsp; fa-yelp</option><option value="fa fa-newspaper">&#xf1ea; &nbsp;&nbsp;&nbsp; fa-newspaper</option><option value="fa fa-wifi">&#xf1eb; &nbsp;&nbsp;&nbsp; fa-wifi</option><option value="fa fa-calculator">&#xf1ec; &nbsp;&nbsp;&nbsp; fa-calculator</option><option value="fa fa-paypal">&#xf1ed; &nbsp;&nbsp;&nbsp; fa-paypal</option><option value="fa fa-google-wallet">&#xf1ee; &nbsp;&nbsp;&nbsp; fa-google-wallet</option><option value="fa fa-cc-visa">&#xf1f0; &nbsp;&nbsp;&nbsp; fa-cc-visa</option><option value="fa fa-cc-mastercard">&#xf1f1; &nbsp;&nbsp;&nbsp; fa-cc-mastercard</option><option value="fa fa-cc-discover">&#xf1f2; &nbsp;&nbsp;&nbsp; fa-cc-discover</option><option value="fa fa-cc-amex">&#xf1f3; &nbsp;&nbsp;&nbsp; fa-cc-amex</option><option value="fa fa-cc-paypal">&#xf1f4; &nbsp;&nbsp;&nbsp; fa-cc-paypal</option><option value="fa fa-cc-stripe">&#xf1f5; &nbsp;&nbsp;&nbsp; fa-cc-stripe</option><option value="fa fa-bell-slash">&#xf1f6; &nbsp;&nbsp;&nbsp; fa-bell-slash</option><option value="fa fa-trash">&#xf1f8; &nbsp;&nbsp;&nbsp; fa-trash</option><option value="fa fa-copyright">&#xf1f9; &nbsp;&nbsp;&nbsp; fa-copyright</option><option value="fa fa-at">&#xf1fa; &nbsp;&nbsp;&nbsp; fa-at</option><option value="fa fa-eyedropper">&#xf1fb; &nbsp;&nbsp;&nbsp; fa-eyedropper</option><option value="fa fa-paint-brush">&#xf1fc; &nbsp;&nbsp;&nbsp; fa-paint-brush</option><option value="fa fa-birthday-cake">&#xf1fd; &nbsp;&nbsp;&nbsp; fa-birthday-cake</option><option value="fa fa-area-chart">&#xf1fe; &nbsp;&nbsp;&nbsp; fa-area-chart</option><option value="fa fa-pie-chart">&#xf200; &nbsp;&nbsp;&nbsp; fa-pie-chart</option><option value="fa fa-line-chart">&#xf201; &nbsp;&nbsp;&nbsp; fa-line-chart</option><option value="fa fa-lastfm">&#xf202; &nbsp;&nbsp;&nbsp; fa-lastfm</option><option value="fa fa-lastfm-square">&#xf203; &nbsp;&nbsp;&nbsp; fa-lastfm-square</option><option value="fa fa-toggle-off">&#xf204; &nbsp;&nbsp;&nbsp; fa-toggle-off</option><option value="fa fa-toggle-on">&#xf205; &nbsp;&nbsp;&nbsp; fa-toggle-on</option><option value="fa fa-bicycle">&#xf206; &nbsp;&nbsp;&nbsp; fa-bicycle</option><option value="fa fa-bus">&#xf207; &nbsp;&nbsp;&nbsp; fa-bus</option><option value="fa fa-ioxhost">&#xf208; &nbsp;&nbsp;&nbsp; fa-ioxhost</option><option value="fa fa-angellist">&#xf209; &nbsp;&nbsp;&nbsp; fa-angellist</option><option value="fa fa-cc">&#xf20a; &nbsp;&nbsp;&nbsp; fa-cc</option><option value="fa fa-ils">&#xf20b; &nbsp;&nbsp;&nbsp; fa-ils</option><option value="fa fa-meanpath">&#xf20c; &nbsp;&nbsp;&nbsp; fa-meanpath</option><option value="fa fa-buysellads">&#xf20d; &nbsp;&nbsp;&nbsp; fa-buysellads</option><option value="fa fa-connectdevelop">&#xf20e; &nbsp;&nbsp;&nbsp; fa-connectdevelop</option><option value="fa fa-dashcube">&#xf210; &nbsp;&nbsp;&nbsp; fa-dashcube</option><option value="fa fa-forumbee">&#xf211; &nbsp;&nbsp;&nbsp; fa-forumbee</option><option value="fa fa-leanpub">&#xf212; &nbsp;&nbsp;&nbsp; fa-leanpub</option><option value="fa fa-sellsy">&#xf213; &nbsp;&nbsp;&nbsp; fa-sellsy</option><option value="fa fa-shirtsinbulk">&#xf214; &nbsp;&nbsp;&nbsp; fa-shirtsinbulk</option><option value="fa fa-simplybuilt">&#xf215; &nbsp;&nbsp;&nbsp; fa-simplybuilt</option><option value="fa fa-skyatlas">&#xf216; &nbsp;&nbsp;&nbsp; fa-skyatlas</option><option value="fa fa-cart-plus">&#xf217; &nbsp;&nbsp;&nbsp; fa-cart-plus</option><option value="fa fa-cart-arrow-down">&#xf218; &nbsp;&nbsp;&nbsp; fa-cart-arrow-down</option><option value="fa fa-diamond">&#xf219; &nbsp;&nbsp;&nbsp; fa-diamond</option><option value="fa fa-ship">&#xf21a; &nbsp;&nbsp;&nbsp; fa-ship</option><option value="fa fa-user-secret">&#xf21b; &nbsp;&nbsp;&nbsp; fa-user-secret</option><option value="fa fa-motorcycle">&#xf21c; &nbsp;&nbsp;&nbsp; fa-motorcycle</option><option value="fa fa-street-view">&#xf21d; &nbsp;&nbsp;&nbsp; fa-street-view</option><option value="fa fa-heartbeat">&#xf21e; &nbsp;&nbsp;&nbsp; fa-heartbeat</option><option value="fa fa-venus">&#xf221; &nbsp;&nbsp;&nbsp; fa-venus</option><option value="fa fa-mars">&#xf222; &nbsp;&nbsp;&nbsp; fa-mars</option><option value="fa fa-mercury">&#xf223; &nbsp;&nbsp;&nbsp; fa-mercury</option><option value="fa fa-transgender">&#xf224; &nbsp;&nbsp;&nbsp; fa-transgender</option><option value="fa fa-transgender-alt">&#xf225; &nbsp;&nbsp;&nbsp; fa-transgender-alt</option><option value="fa fa-venus-double">&#xf226; &nbsp;&nbsp;&nbsp; fa-venus-double</option><option value="fa fa-mars-double">&#xf227; &nbsp;&nbsp;&nbsp; fa-mars-double</option><option value="fa fa-venus-mars">&#xf228; &nbsp;&nbsp;&nbsp; fa-venus-mars</option><option value="fa fa-mars-stroke">&#xf229; &nbsp;&nbsp;&nbsp; fa-mars-stroke</option><option value="fa fa-mars-stroke-v">&#xf22a; &nbsp;&nbsp;&nbsp; fa-mars-stroke-v</option><option value="fa fa-mars-stroke-h">&#xf22b; &nbsp;&nbsp;&nbsp; fa-mars-stroke-h</option><option value="fa fa-neuter">&#xf22c; &nbsp;&nbsp;&nbsp; fa-neuter</option><option value="fa fa-genderless">&#xf22d; &nbsp;&nbsp;&nbsp; fa-genderless</option><option value="fa fa-facebook-official">&#xf230; &nbsp;&nbsp;&nbsp; fa-facebook-official</option><option value="fa fa-pinterest-p">&#xf231; &nbsp;&nbsp;&nbsp; fa-pinterest-p</option><option value="fa fa-whatsapp">&#xf232; &nbsp;&nbsp;&nbsp; fa-whatsapp</option><option value="fa fa-server">&#xf233; &nbsp;&nbsp;&nbsp; fa-server</option><option value="fa fa-user-plus">&#xf234; &nbsp;&nbsp;&nbsp; fa-user-plus</option><option value="fa fa-user-times">&#xf235; &nbsp;&nbsp;&nbsp; fa-user-times</option><option value="fa fa-bed">&#xf236; &nbsp;&nbsp;&nbsp; fa-bed</option><option value="fa fa-viacoin">&#xf237; &nbsp;&nbsp;&nbsp; fa-viacoin</option><option value="fa fa-train">&#xf238; &nbsp;&nbsp;&nbsp; fa-train</option><option value="fa fa-subway">&#xf239; &nbsp;&nbsp;&nbsp; fa-subway</option><option value="fa fa-medium">&#xf23a; &nbsp;&nbsp;&nbsp; fa-medium</option><option value="fa fa-y-combinator">&#xf23b; &nbsp;&nbsp;&nbsp; fa-y-combinator</option><option value="fa fa-optin-monster">&#xf23c; &nbsp;&nbsp;&nbsp; fa-optin-monster</option><option value="fa fa-opencart">&#xf23d; &nbsp;&nbsp;&nbsp; fa-opencart</option><option value="fa fa-expeditedssl">&#xf23e; &nbsp;&nbsp;&nbsp; fa-expeditedssl</option><option value="fa fa-battery-full">&#xf240; &nbsp;&nbsp;&nbsp; fa-battery-full</option><option value="fa fa-battery-three-quarters">&#xf241; &nbsp;&nbsp;&nbsp; fa-battery-three-quarters</option><option value="fa fa-battery-half">&#xf242; &nbsp;&nbsp;&nbsp; fa-battery-half</option><option value="fa fa-battery-quarter">&#xf243; &nbsp;&nbsp;&nbsp; fa-battery-quarter</option><option value="fa fa-battery-empty">&#xf244; &nbsp;&nbsp;&nbsp; fa-battery-empty</option><option value="fa fa-mouse-pointer">&#xf245; &nbsp;&nbsp;&nbsp; fa-mouse-pointer</option><option value="fa fa-i-cursor">&#xf246; &nbsp;&nbsp;&nbsp; fa-i-cursor</option><option value="fa fa-object-group">&#xf247; &nbsp;&nbsp;&nbsp; fa-object-group</option><option value="fa fa-object-ungroup">&#xf248; &nbsp;&nbsp;&nbsp; fa-object-ungroup</option><option value="fa fa-sticky-note">&#xf249; &nbsp;&nbsp;&nbsp; fa-sticky-note</option><option value="fa fa-cc-jcb">&#xf24b; &nbsp;&nbsp;&nbsp; fa-cc-jcb</option><option value="fa fa-cc-diners-club">&#xf24c; &nbsp;&nbsp;&nbsp; fa-cc-diners-club</option><option value="fa fa-clone">&#xf24d; &nbsp;&nbsp;&nbsp; fa-clone</option><option value="fa fa-balance-scale">&#xf24e; &nbsp;&nbsp;&nbsp; fa-balance-scale</option><option value="fa fa-hourglass">&#xf250; &nbsp;&nbsp;&nbsp; fa-hourglass</option><option value="fa fa-hourglass-start">&#xf251; &nbsp;&nbsp;&nbsp; fa-hourglass-start</option><option value="fa fa-hourglass-half">&#xf252; &nbsp;&nbsp;&nbsp; fa-hourglass-half</option><option value="fa fa-hourglass-end">&#xf253; &nbsp;&nbsp;&nbsp; fa-hourglass-end</option><option value="fa fa-hourglass">&#xf254; &nbsp;&nbsp;&nbsp; fa-hourglass</option><option value="fa fa-hand-rock">&#xf255; &nbsp;&nbsp;&nbsp; fa-hand-rock</option><option value="fa fa-hand-paper">&#xf256; &nbsp;&nbsp;&nbsp; fa-hand-paper</option><option value="fa fa-hand-scissors">&#xf257; &nbsp;&nbsp;&nbsp; fa-hand-scissors</option><option value="fa fa-hand-lizard">&#xf258; &nbsp;&nbsp;&nbsp; fa-hand-lizard</option><option value="fa fa-hand-spock">&#xf259; &nbsp;&nbsp;&nbsp; fa-hand-spock</option><option value="fa fa-hand-pointer">&#xf25a; &nbsp;&nbsp;&nbsp; fa-hand-pointer</option><option value="fa fa-hand-peace">&#xf25b; &nbsp;&nbsp;&nbsp; fa-hand-peace</option><option value="fa fa-trademark">&#xf25c; &nbsp;&nbsp;&nbsp; fa-trademark</option><option value="fa fa-registered">&#xf25d; &nbsp;&nbsp;&nbsp; fa-registered</option><option value="fa fa-creative-commons">&#xf25e; &nbsp;&nbsp;&nbsp; fa-creative-commons</option><option value="fa fa-gg">&#xf260; &nbsp;&nbsp;&nbsp; fa-gg</option><option value="fa fa-gg-circle">&#xf261; &nbsp;&nbsp;&nbsp; fa-gg-circle</option><option value="fa fa-tripadvisor">&#xf262; &nbsp;&nbsp;&nbsp; fa-tripadvisor</option><option value="fa fa-odnoklassniki">&#xf263; &nbsp;&nbsp;&nbsp; fa-odnoklassniki</option><option value="fa fa-odnoklassniki-square">&#xf264; &nbsp;&nbsp;&nbsp; fa-odnoklassniki-square</option><option value="fa fa-get-pocket">&#xf265; &nbsp;&nbsp;&nbsp; fa-get-pocket</option><option value="fa fa-wikipedia-w">&#xf266; &nbsp;&nbsp;&nbsp; fa-wikipedia-w</option><option value="fa fa-safari">&#xf267; &nbsp;&nbsp;&nbsp; fa-safari</option><option value="fa fa-chrome">&#xf268; &nbsp;&nbsp;&nbsp; fa-chrome</option><option value="fa fa-firefox">&#xf269; &nbsp;&nbsp;&nbsp; fa-firefox</option><option value="fa fa-opera">&#xf26a; &nbsp;&nbsp;&nbsp; fa-opera</option><option value="fa fa-internet-explorer">&#xf26b; &nbsp;&nbsp;&nbsp; fa-internet-explorer</option><option value="fa fa-television">&#xf26c; &nbsp;&nbsp;&nbsp; fa-television</option><option value="fa fa-contao">&#xf26d; &nbsp;&nbsp;&nbsp; fa-contao</option><option value="fa fa-500px">&#xf26e; &nbsp;&nbsp;&nbsp; fa-500px</option><option value="fa fa-amazon">&#xf270; &nbsp;&nbsp;&nbsp; fa-amazon</option><option value="fa fa-calendar-plus">&#xf271; &nbsp;&nbsp;&nbsp; fa-calendar-plus</option><option value="fa fa-calendar-minus">&#xf272; &nbsp;&nbsp;&nbsp; fa-calendar-minus</option><option value="fa fa-calendar-times">&#xf273; &nbsp;&nbsp;&nbsp; fa-calendar-times</option><option value="fa fa-calendar-check">&#xf274; &nbsp;&nbsp;&nbsp; fa-calendar-check</option><option value="fa fa-industry">&#xf275; &nbsp;&nbsp;&nbsp; fa-industry</option><option value="fa fa-map-pin">&#xf276; &nbsp;&nbsp;&nbsp; fa-map-pin</option><option value="fa fa-map-signs">&#xf277; &nbsp;&nbsp;&nbsp; fa-map-signs</option><option value="fa fa-map">&#xf279; &nbsp;&nbsp;&nbsp; fa-map</option><option value="fa fa-commenting">&#xf27a; &nbsp;&nbsp;&nbsp; fa-commenting</option><option value="fa fa-houzz">&#xf27c; &nbsp;&nbsp;&nbsp; fa-houzz</option><option value="fa fa-vimeo">&#xf27d; &nbsp;&nbsp;&nbsp; fa-vimeo</option><option value="fa fa-black-tie">&#xf27e; &nbsp;&nbsp;&nbsp; fa-black-tie</option><option value="fa fa-fonticons">&#xf280; &nbsp;&nbsp;&nbsp; fa-fonticons</option><option value="fa fa-reddit-alien">&#xf281; &nbsp;&nbsp;&nbsp; fa-reddit-alien</option><option value="fa fa-edge">&#xf282; &nbsp;&nbsp;&nbsp; fa-edge</option><option value="fa fa-credit-card-alt">&#xf283; &nbsp;&nbsp;&nbsp; fa-credit-card-alt</option><option value="fa fa-codiepie">&#xf284; &nbsp;&nbsp;&nbsp; fa-codiepie</option><option value="fa fa-modx">&#xf285; &nbsp;&nbsp;&nbsp; fa-modx</option><option value="fa fa-fort-awesome">&#xf286; &nbsp;&nbsp;&nbsp; fa-fort-awesome</option><option value="fa fa-usb">&#xf287; &nbsp;&nbsp;&nbsp; fa-usb</option><option value="fa fa-product-hunt">&#xf288; &nbsp;&nbsp;&nbsp; fa-product-hunt</option><option value="fa fa-mixcloud">&#xf289; &nbsp;&nbsp;&nbsp; fa-mixcloud</option><option value="fa fa-scribd">&#xf28a; &nbsp;&nbsp;&nbsp; fa-scribd</option><option value="fa fa-pause-circle">&#xf28b; &nbsp;&nbsp;&nbsp; fa-pause-circle</option><option value="fa fa-stop-circle">&#xf28d; &nbsp;&nbsp;&nbsp; fa-stop-circle</option><option value="fa fa-shopping-bag">&#xf290; &nbsp;&nbsp;&nbsp; fa-shopping-bag</option><option value="fa fa-shopping-basket">&#xf291; &nbsp;&nbsp;&nbsp; fa-shopping-basket</option><option value="fa fa-hashtag">&#xf292; &nbsp;&nbsp;&nbsp; fa-hashtag</option><option value="fa fa-bluetooth">&#xf293; &nbsp;&nbsp;&nbsp; fa-bluetooth</option><option value="fa fa-bluetooth-b">&#xf294; &nbsp;&nbsp;&nbsp; fa-bluetooth-b</option><option value="fa fa-percent">&#xf295; &nbsp;&nbsp;&nbsp; fa-percent</option><option value="fa fa-gitlab">&#xf296; &nbsp;&nbsp;&nbsp; fa-gitlab</option><option value="fa fa-wpbeginner">&#xf297; &nbsp;&nbsp;&nbsp; fa-wpbeginner</option><option value="fa fa-wpforms">&#xf298; &nbsp;&nbsp;&nbsp; fa-wpforms</option><option value="fa fa-envira">&#xf299; &nbsp;&nbsp;&nbsp; fa-envira</option><option value="fa fa-universal-access">&#xf29a; &nbsp;&nbsp;&nbsp; fa-universal-access</option><option value="fa fa-wheelchair-alt">&#xf29b; &nbsp;&nbsp;&nbsp; fa-wheelchair-alt</option><option value="fa fa-question-circle">&#xf29c; &nbsp;&nbsp;&nbsp; fa-question-circle</option><option value="fa fa-blind">&#xf29d; &nbsp;&nbsp;&nbsp; fa-blind</option><option value="fa fa-audio-description">&#xf29e; &nbsp;&nbsp;&nbsp; fa-audio-description</option><option value="fa fa-volume-control-phone">&#xf2a0; &nbsp;&nbsp;&nbsp; fa-volume-control-phone</option><option value="fa fa-braille">&#xf2a1; &nbsp;&nbsp;&nbsp; fa-braille</option><option value="fa fa-assistive-listening-systems">&#xf2a2; &nbsp;&nbsp;&nbsp; fa-assistive-listening-systems</option><option value="fa fa-american-sign-language-interpreting">&#xf2a3; &nbsp;&nbsp;&nbsp; fa-american-sign-language-interpreting</option><option value="fa fa-deaf">&#xf2a4; &nbsp;&nbsp;&nbsp; fa-deaf</option><option value="fa fa-glide">&#xf2a5; &nbsp;&nbsp;&nbsp; fa-glide</option><option value="fa fa-glide-g">&#xf2a6; &nbsp;&nbsp;&nbsp; fa-glide-g</option><option value="fa fa-sign-language">&#xf2a7; &nbsp;&nbsp;&nbsp; fa-sign-language</option><option value="fa fa-low-vision">&#xf2a8; &nbsp;&nbsp;&nbsp; fa-low-vision</option><option value="fa fa-viadeo">&#xf2a9; &nbsp;&nbsp;&nbsp; fa-viadeo</option><option value="fa fa-viadeo-square">&#xf2aa; &nbsp;&nbsp;&nbsp; fa-viadeo-square</option><option value="fa fa-snapchat">&#xf2ab; &nbsp;&nbsp;&nbsp; fa-snapchat</option><option value="fa fa-snapchat-ghost">&#xf2ac; &nbsp;&nbsp;&nbsp; fa-snapchat-ghost</option><option value="fa fa-snapchat-square">&#xf2ad; &nbsp;&nbsp;&nbsp; fa-snapchat-square</option><option value="fa fa-pied-piper">&#xf2ae; &nbsp;&nbsp;&nbsp; fa-pied-piper</option><option value="fa fa-first-order">&#xf2b0; &nbsp;&nbsp;&nbsp; fa-first-order</option><option value="fa fa-yoast">&#xf2b1; &nbsp;&nbsp;&nbsp; fa-yoast</option><option value="fa fa-themeisle">&#xf2b2; &nbsp;&nbsp;&nbsp; fa-themeisle</option><option value="fa fa-google-plus-official">&#xf2b3; &nbsp;&nbsp;&nbsp; fa-google-plus-official</option><option value="fa fa-font-awesome">&#xf2b4; &nbsp;&nbsp;&nbsp; fa-font-awesome</option><option value="fa fa-handshake">&#xf2b5; &nbsp;&nbsp;&nbsp; fa-handshake</option><option value="fa fa-envelope-open">&#xf2b6; &nbsp;&nbsp;&nbsp; fa-envelope-open</option><option value="fa fa-linode">&#xf2b8; &nbsp;&nbsp;&nbsp; fa-linode</option><option value="fa fa-address-book">&#xf2b9; &nbsp;&nbsp;&nbsp; fa-address-book</option><option value="fa fa-address-card">&#xf2bb; &nbsp;&nbsp;&nbsp; fa-address-card</option><option value="fa fa-user-circle">&#xf2bd; &nbsp;&nbsp;&nbsp; fa-user-circle</option><option value="fa fa-id-badge">&#xf2c1; &nbsp;&nbsp;&nbsp; fa-id-badge</option><option value="fa fa-id-card">&#xf2c2; &nbsp;&nbsp;&nbsp; fa-id-card</option><option value="fa fa-quora">&#xf2c4; &nbsp;&nbsp;&nbsp; fa-quora</option><option value="fa fa-free-code-camp">&#xf2c5; &nbsp;&nbsp;&nbsp; fa-free-code-camp</option><option value="fa fa-telegram">&#xf2c6; &nbsp;&nbsp;&nbsp; fa-telegram</option><option value="fa fa-thermometer-full">&#xf2c7; &nbsp;&nbsp;&nbsp; fa-thermometer-full</option><option value="fa fa-thermometer-three-quarters">&#xf2c8; &nbsp;&nbsp;&nbsp; fa-thermometer-three-quarters</option><option value="fa fa-thermometer-half">&#xf2c9; &nbsp;&nbsp;&nbsp; fa-thermometer-half</option><option value="fa fa-thermometer-quarter">&#xf2ca; &nbsp;&nbsp;&nbsp; fa-thermometer-quarter</option><option value="fa fa-thermometer-empty">&#xf2cb; &nbsp;&nbsp;&nbsp; fa-thermometer-empty</option><option value="fa fa-shower">&#xf2cc; &nbsp;&nbsp;&nbsp; fa-shower</option><option value="fa fa-bath">&#xf2cd; &nbsp;&nbsp;&nbsp; fa-bath</option><option value="fa fa-podcast">&#xf2ce; &nbsp;&nbsp;&nbsp; fa-podcast</option><option value="fa fa-window-maximize">&#xf2d0; &nbsp;&nbsp;&nbsp; fa-window-maximize</option><option value="fa fa-window-minimize">&#xf2d1; &nbsp;&nbsp;&nbsp; fa-window-minimize</option><option value="fa fa-window-restore">&#xf2d2; &nbsp;&nbsp;&nbsp; fa-window-restore</option><option value="fa fa-window-close">&#xf2d3; &nbsp;&nbsp;&nbsp; fa-window-close</option><option value="fa fa-bandcamp">&#xf2d5; &nbsp;&nbsp;&nbsp; fa-bandcamp</option><option value="fa fa-grav">&#xf2d6; &nbsp;&nbsp;&nbsp; fa-grav</option><option value="fa fa-etsy">&#xf2d7; &nbsp;&nbsp;&nbsp; fa-etsy</option><option value="fa fa-imdb">&#xf2d8; &nbsp;&nbsp;&nbsp; fa-imdb</option><option value="fa fa-ravelry">&#xf2d9; &nbsp;&nbsp;&nbsp; fa-ravelry</option><option value="fa fa-eercast">&#xf2da; &nbsp;&nbsp;&nbsp; fa-eercast</option><option value="fa fa-microchip">&#xf2db; &nbsp;&nbsp;&nbsp; fa-microchip</option><option value="fa fa-snowflake">&#xf2dc; &nbsp;&nbsp;&nbsp; fa-snowflake</option><option value="fa fa-superpowers">&#xf2dd; &nbsp;&nbsp;&nbsp; fa-superpowers</option><option value="fa fa-wpexplorer">&#xf2de; &nbsp;&nbsp;&nbsp; fa-wpexplorer</option><option value="fa fa-meetup">&#xf2e0; &nbsp;&nbsp;&nbsp; fa-meetup</option></select></div><div class="col-2 ms-3"><input type="text" class="form-control fs-14" id="menu_route_'+i+'" name="menu_route['+i+']" placeholder="Menu Route" /></div><div class="col-2 ms-1 mt-1 px-0"><div class="form-check-label fs-12 float-start w-75">Publish Menu</div><div class="mb-0 mh-0"><div class="form-check form-check-inline fs-12 rdo-align"><input class="form-check-input" id="inlineRadio_'+i+'" type="radio" name="menu_publish['+i+']" value="1" checked><label class="form-check-label" for="inlineRadio_'+i+'">Yes</label></div><div class="form-check form-check-inline fs-12 rdo-align"><input class="form-check-input" id="inlineRadio_'+i+'" type="radio" name="menu_publish['+i+']" value="0"><label class="form-check-label" for="inlineRadio_'+i+'">No</label></div></div></div><div class="col-2 ms-0 mt-1 px-0"><div class="form-check-label fs-12 float-start w-60">Only Admin Access</div><div class="mb-0"><div class="form-check form-check-inline fs-12 rdo-align"><input class="form-check-input" id="inlineRadio_'+i+'" type="radio" name="admin_menu['+i+']" value="1"><label class="form-check-label" for="inlineRadio_'+i+'">Yes</label></div><div class="form-check form-check-inline fs-12 rdo-align"><input class="form-check-input" id="inlineRadio_'+i+'" type="radio" name="admin_menu['+i+']" value="0" checked><label class="form-check-label" for="inlineRadio_'+i+'">No</label></div></div></div></li>');
    /*if(mode=='add'){
        $('.tab_logic').append('<div class="ui-sortable-handle" id="addr'+(j)+'"></div>');
    }else{
        $('.tab_logic').append('<div class="ui-sortable-handle" id="addr'+(j-1)+'"></div>');
    }*/
    $('.tab_logic').append('<div class="ui-sortable-handle" id="addr'+(j)+'"></div>');
    $("#menu_order_"+j).val(j);   
    i++; 
    j++;

    // Reindex the input names to ensure they are sequential
    $('#sortable li').each(function(index) {
        $(this).find('input, select, textarea').each(function() {
            var name = $(this).attr('name');
            if (name) {
                var newName = name.replace(/\[\d+\]/, '[' + index + ']');
                $(this).attr('name', newName);
            }
        });
    });

    $('.select2').select2({
        escapeMarkup: function(markup) { return markup; } // Allow HTML in the dropdown
    });
    
    // Apply FontAwesome font family after Select2 initialization
    $('.select2').on('select2:open', function() {
        $('.select2-results__options').css({
            'font-family': 'FontAwesome, Arial, sans-serif',
            'text-transform': 'capitalize',
            'font-size': '12px'
        });
    });

    $('.select2').on('select2:select', function() {
        $('.select2-selection__rendered').css({
            'font-family': 'FontAwesome, Arial, sans-serif',
            'text-transform': 'capitalize',
            'font-size': '12px'
        });
    });

    // Apply styles to the initial selection
    $('.select2-selection__rendered').css({
        'font-family': 'FontAwesome, Arial, sans-serif',
        'text-transform': 'capitalize',
        'font-size': '12px'
    }); 
    setTimeout(function() {
        $('.select2-selection__rendered, .select2-results__option').css({
            'text-transform': 'capitalize',
            'font-size': '12px'
        });
    }, 1000);
}
/*function delMenuRow() {
    // Check if any checkboxes are checked
    if ($("#sortable").find('input[name="delMenu"]:checked').length === 0) {
        alert("Please select at least one row to delete.");
        return;
    }
    $("#sortable").find('input[name="delMenu"]').each(function() {
        if ($(this).is(":checked")) {
            $(this).closest("li").remove();
            $('#sortable li').each(function(index) {  
                $(this).find('.position').text(index + 1);
                $(this).find('input[name="menu_order[]"]').val(index + 1);

                Array.from(document.getElementsByClassName("menu_sequence")).forEach((v, i) => {
                    console.log(i, v);
                    v.value=i+1;
                });
            });
        }
    });

    // Reindex the input names to ensure they are sequential
    $('#sortable li').each(function(index) {
        $(this).find('input, select, textarea').each(function() {
            var name = $(this).attr('name');
            if (name) {
                var newName = name.replace(/\[\d+\]/, '[' + index + ']');
                $(this).attr('name', newName);
            }
        });
    });
}*/

function delMenuRow() {
    // Check if any checkboxes are checked
    if ($("#sortable").find('input[name="delMenu"]:checked').length === 0) {
        alert("Please select at least one row to delete.");
        return;
    }

    // Collect the IDs of the checked items
    var idsToDelete = [];
    $("#sortable").find('input[name="delMenu"]:checked').each(function() {
        var menuId = $(this).data('menu-id'); // Assuming you have a data attribute for menu_id
        if (menuId) {
            idsToDelete.push(menuId);
        }
    });

    // Make an AJAX call to delete the items from the database if there are IDs to delete
    if (idsToDelete.length > 0) {
        $.ajax({
            url: '{{ route("menu.deleteSelectedMenuRow") }}', // Your route for deleting menus
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}', // CSRF token for security
                menu_ids: idsToDelete
            },
            success: function(response) {
                // Remove the checked items from the DOM
                $("#sortable").find('input[name="delMenu"]:checked').each(function() {
                    $(this).closest("li").remove();
                });

                // Reindex the remaining items
                $('#sortable li').each(function(index) {  
                    $(this).find('.position').text(index + 1);
                    $(this).find('input[name="menu_order[]"]').val(index + 1);

                    Array.from(document.getElementsByClassName("menu_sequence")).forEach((v, i) => {
                        v.value = i + 1;
                    });
                });

                // Reindex the input names to ensure they are sequential
                $('#sortable li').each(function(index) {
                    $(this).find('input, select, textarea').each(function() {
                        var name = $(this).attr('name');
                        if (name) {
                            var newName = name.replace(/\[\d+\]/, '[' + index + ']');
                            $(this).attr('name', newName);
                        }
                    });
                });

                alert(response.message); // Show success message
            },
            error: function(xhr) {
                alert('Failed to delete the selected menu items.');
            }
        });
    } else {
        // Remove the checked items from the DOM if no IDs to delete
        $("#sortable").find('input[name="delMenu"]:checked').each(function() {
            $(this).closest("li").remove();
        });

        // Reindex the remaining items
        $('#sortable li').each(function(index) {  
            $(this).find('.position').text(index + 1);
            $(this).find('input[name="menu_order[]"]').val(index + 1);

            Array.from(document.getElementsByClassName("menu_sequence")).forEach((v, i) => {
                v.value = i + 1;
            });
        });

        // Reindex the input names to ensure they are sequential
        $('#sortable li').each(function(index) {
            $(this).find('input, select, textarea').each(function() {
                var name = $(this).attr('name');
                if (name) {
                    var newName = name.replace(/\[\d+\]/, '[' + index + ']');
                    $(this).attr('name', newName);
                }
            });
        });
    }
}
$(function() {
    $("#sortable").sortable({
        update: function(event, ui) {
            $('#sortable li').each(function(index) {  
                $(this).find('.position').text(index + 1);
                //alert("#menu_order_"+index +"----"+(index + 1));
                //$("#menu_order_"+index).val(index + 1);
                //$(this).find("#menu_order_"+index).val(index + 1);
                $(this).find('input[name="menu_order[]"]').val(index + 1);

                Array.from(document.getElementsByClassName("menu_sequence")).forEach((v, i) => {
                    console.log(i, v);
                    v.value=i+1;
                });
            });
        }        
    });
    $("#sortable").disableSelection();
});
/*const header = document.querySelector('header.header');
document.addEventListener('scroll', () => {
    if (header) {
        header.classList.toggle('shadow-sm', document.documentElement.scrollTop > 0);
    }
});*/
function formatDate(date) {
    let day = ('0' + date.getDate()).slice(-2);
    let month = ('0' + (date.getMonth() + 1)).slice(-2);
    let year = date.getFullYear();
    let hours = ('0' + date.getHours()).slice(-2);
    let minutes = ('0' + date.getMinutes()).slice(-2);
    let seconds = ('0' + date.getSeconds()).slice(-2);
    return `${day}-${month}-${year} ${hours}:${minutes}:${seconds}`;
} 
// Role Master //
$('#addRoleForm,#editRoleForm').on('submit', function(event) {
    event.preventDefault(); 
    let form = $(this);
    let actionUrl = form.attr('action');
    let method = form.attr('method');
    let formData = form.serialize();

    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');

    $.ajax({
        url: actionUrl,
        method: method,
        data: formData,
        success: function(response) {
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            window.location.href = '/role/roles';
        },
        error: function(response) {
            let errors = response.responseJSON.errors;
            if(errors.role_name){
                $('#RoleNameError').text(errors.role_name[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#RoleNameError').html('');
            }
        }
    });
});
$('#deleteSelectedRoles').on('click', function(event) {
    let selected = $('input[name="role_ids[]"]:checked').length;
    if (selected === 0) {
        alert('Please select at least one checkbox to delete the data.');
        event.preventDefault();
    } else {
        if (confirm('Are you sure you want to delete the selected role(s)?')) {
            $('#deleteRoleForm').submit();
        }else{
            event.preventDefault();
        }
    }
});
// role search //
$('#role_search_data').on('keyup', function() { 
    let role_search_data = $('#role_search_data').val();
    if (role_search_data === '') {
        fetchRoles(); // Fetch all categories if search box is empty
    } else {
        fetchRoles(1); // Fetch filtered categories
    }
});
$(document).on('click', '.pagination.roles a', function(e) {
    $('#loader-overlay').show();
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1];
    fetchRoles(page);
});
function fetchRoles(page = 1) { 
    let role_search_data = $('#role_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');
    $.ajax({
        url: "{{ route('role.roles') }}",
        //type: 'GET',
        type: "POST",
        //data: { role_search_data: role_search_data, page: page },
        //data: { role_search_data: role_search_data, page: page,clicked_menu: clicked_menu,clicked_submenu: clicked_submenu },
        //data: { _token: csrf_token(),role_search_data: role_search_data, page: page,clicked_menu: clicked_menu,clicked_submenu: clicked_submenu },
        data: { _token: $('meta[name="csrf-token"]').attr('content'),role_search_data: role_search_data, page: page,clicked_menu: clicked_menu,clicked_submenu: clicked_submenu },
        success: function(data) {
            let rows = '';
            $('#role-data').html('');
            $('.totalRoles').html('');
            $('#role-data').html(data);
            if (data.roles.data.length === 0) {
                rows = '<tr class="text-center fs-12"><td colspan="7" class="text-danger">No Data Available.</td></tr>';
            } else {          
                $.each(data.roles.data, function(index, role) {
                    console.log("role_name : "+role.role_name);
                    let createdAt = role.created_on ? formatDate(new Date(role.created_on)) : '-';
                    let updatedAt = role.updated_on ? formatDate(new Date(role.updated_on)) : '-';
                    let checkbox = '<input class="form-check-input no-radius select-item" type="checkbox" name="role_ids[]" value="' + role.encrypted_id + '"><label class="form-check-label" for="flexCheckDefault"></label>';

                    let isActiveIcon = role.role_status 
                                    ? '<span class="nav-icon fs-20"><i class="icon-md cil-toggle-on text-success"></i></span>' 
                                    : '<span class="nav-icon fs-20"><i class="icon-md cil-toggle-off text-secondary"></i></span>';      

                    let createdBy = role.creator && role.creator.name ? role.creator.name : '-';    
                    let updatedBy = role.updated_by && role.updater.name ? role.updater.name : '-';


                    // Encrypt the category_id using Blade templating
                    let editLink = '<span class="editAccess display-none"><a href="/role/editRole/' + role.role_id + '" class="btn btn-info btn-sm text-white fs-12"><span class="nav-icon"><i class="icon-md cil-pencil"></i></span></a></span>';                   

                    let role_description = role.role_description
                                ? role.role_description
                                : '-';

                    rows +='<tr class="align-middle"><td class="text-center">' + checkbox + '</td><td class=" fs-12">' + role.role_name + '</td><td class="text-nowrap fs-12">' + role_description + '</td><td class="text-center">' + isActiveIcon + '</td><td><div class="small text-body-secondary fs-13">' + createdAt + '</div><div class="fs-12 text-nowrap"> Created By : ' + createdBy + '</div></td><td><div class="small text-body-secondary fs-13">' + updatedAt + '</div><div class="fs-12 text-nowrap"> Updated By : ' + updatedBy + '</div></td><td >' +editLink+ '</td></tr>';
                });
                
            }
            $('#role-data').html(rows);
            $('#loader-overlay').hide();
            var can_add = data.can_add;
            var can_edit = data.can_edit;
            var can_delete = data.can_delete;
            var can_view = data.can_view;
            //alert("can_add "+can_add+"---edit "+can_edit+"----delete "+can_delete+"----view "+can_view);
            PermissionButtons(can_add,can_edit,can_delete,can_view);
            //applyPermissions();
            $('#pagination-links').html(data.pagination);
            if(role_search_data!=''){
                $('.totalRoles').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalRoles + '</span>');
            }else{
                $('.totalRoles').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalRoles + '</span>');
            }
        }
    });
}
// Role Master Ends //

// User Master Starts //
$('#addUserForm,#editUserForm').on('submit', function(event) {
    event.preventDefault(); 
    let form = $(this)[0]; // Get the form element
    let formData = new FormData(form);
    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');

    $.ajax({
        url: form.action,
        method: form.method,
        data: formData,
        processData: false, // Prevent jQuery from automatically transforming the data into a query string
        contentType: false, // Set content type to false to let jQuery set it correctly
        success: function(response) {
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            window.location.href = '/user/users';
        },
        error: function(response) {
            let errors = response.responseJSON.errors;
            if(errors.role_id){
                $('#RoleNameError').text(errors.role_id[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#RoleNameError').html('');
            }
            if(errors.name){
                $('#NameError').text(errors.name[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#NameError').html('');
            }
            if(errors.email){
                $('#EmailError').text(errors.email[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#EmailError').html('');
            }
            if(errors.gender){
                $('#GenderError').text(errors.gender[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#GenderError').html('');
            }
        }
    });
});
$('#deleteSelectedUsers').on('click', function(event) {
    let selected = $('input[name="user_ids[]"]:checked').length;
    if (selected === 0) {
        alert('Please select at least one checkbox to delete the data.');
        event.preventDefault();
    } else {
        if (confirm('Are you sure you want to delete the selected user(s)?')) {
            $('#deleteUserForm').submit();
        }else{
            event.preventDefault();
        }
    }
});
// user search //
$('#user_search_data').on('keyup', function() { 
    let user_search_data = $('#user_search_data').val();
    if (user_search_data === '') {
        fetchUsers(); // Fetch all categories if search box is empty
    } else {
        fetchUsers(1); // Fetch filtered categories
    }
});
$(document).on('click', '.pagination.users a', function(e) {
    $('#loader-overlay').show();
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1];
    fetchUsers(page);
});
function fetchUsers(page = 1) { 
    let user_search_data = $('#user_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');
    $.ajax({
        url: "{{ route('user.users') }}",
        //type: 'GET',
        //data: { user_search_data: user_search_data, page: page },
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),user_search_data: user_search_data, page: page,clicked_menu: clicked_menu,clicked_submenu: clicked_submenu },
        success: function(data) {
            let rows = '';
            $('#user-data').html('');
            $('.totalUsers').html('');
            $('#user-data').html(data);
            if (data.users.data.length === 0) {
                rows = '<tr class="text-center fs-12"><td colspan="11" class="text-danger">No Data Available.</td></tr>';
            } else {
                $.each(data.users.data, function(index, user) {
                    //console.log(user);
                    let createdAt = user.created_on ? formatDate(new Date(user.created_on)) : '-';
                    let updatedAt = user.updated_on ? formatDate(new Date(user.updated_on)) : '-';
                    //var lastlogin = user.last_login ? formatDate(new Date(user.last_login)) : '-';
                    var lastlogin_date = user.last_login ? formatDate_only(new Date(user.last_login)) : '-';
                    var lastlogin_time = user.last_login ? formatTime(new Date(user.last_login)) : '-';
                    var lastlogin = lastlogin_date+"<br/>"+lastlogin_time;
                    let contact_no = (user.contact_no === null || user.contact_no === undefined || user.contact_no === '') ? '-' : user.contact_no;
                    let checkbox = '<input class="form-check-input no-radius select-item" type="checkbox" name="user_ids[]" value="' + user.encrypted_id + '"><label class="form-check-label" for="flexCheckDefault"></label>';

                    let isActiveIcon = user.user_status 
                                    ? '<span class="nav-icon fs-20"><i class="icon-md cil-toggle-on text-success"></i></span>' 
                                    : '<span class="nav-icon fs-20"><i class="icon-md cil-toggle-off text-secondary"></i></span>';                    
                        
                    let updatedBy = user.updated_by ? user.updater.name : '-';

                    let userPhotoPath = `{{ asset('images/') }}/${user.user_photo}`;
                    let imgElement = document.createElement('img');
                    imgElement.className = 'avatar-img';
                    imgElement.src = userPhotoPath;
                    imgElement.alt = 'User Photo';

                    // Encrypt the category_id using Blade templating
                    let actionLinks = '<button class="btn btn-outline-info btn-sm text-white fs-12 dropdown-toggle dropdownbtn" type="button" data-coreui-toggle="dropdown" aria-expanded="false"></button><ul class="dropdown-menu dropdown-menu-end drp-dwn border-none"><div class="spinner-border text-skyblue access-spinner me-5 text-center" role="status"></div><span class="editAccess display-none"><li class="btn btn-info btn-sm fs-12 dropdown_li"><a class="dropdown-item fs-12 text-white drp" href="/user/editUser/'+ user.user_id+'"><span class="nav-icon me-lg-1"><i class="icon-md cil-pencil"></i></span>Edit User</a></li></span><li><hr class="dropdown-divider"></li><div class="spinner-border text-secondary access-spinner me-5 text-center" role="status"></div><span class="viewAccess display-none"><li class="btn btn-secondary btn-sm fs-12 dropdown_li"><a class="dropdown-item fs-12 text-white drp" href="/user/viewUser/'+ user.user_id+'"><span class="nav-icon me-lg-1"><i class="icon-md cil-magnifying-glass"></i></span>View User</a></li></span></ul>';          

                    rows +='<tr class="align-middle"><td class="text-center">' + checkbox + '</td><td class=" text-center"><div class="avatar avatar-md" id="imageContainer_'+user.user_id+'"></div></td><td class="fs-12"><div class="">' + user.name + '</div><div class="text-info">'+"( "+user.role.role_name+" )"+'</div></td><td class="text-nowrap fs-12"><div class="">' + user.email + '</div><div class="text-secondary"><span class="nav-icon me-lg-1"><i class="fa fa-phone"></i></span>: '+ contact_no +'</div></td><td class="fs-12"><div class="">' + lastlogin + '</div></td><td class="text-center">'+isActiveIcon+'</td><td><div class="small text-body-secondary fs-13"> ' + createdAt + '</div><div class="fs-12 text-nowrap">Created By : '+user.creator.name+'</div></td><td><div class="small text-body-secondary fs-13">' + updatedAt + '</div><div class="fs-12 text-nowrap"> Updated By : ' + updatedBy + '</div></td><td>' +actionLinks+ '</td></tr>';                   
                    
                });
            }
            $('#user-data').html(rows);
            
            var can_add = data.can_add;
            var can_edit = data.can_edit;
            var can_delete = data.can_delete;
            var can_view = data.can_view;
            PermissionButtons(can_add,can_edit,can_delete,can_view);
            // Append the img elements after the rows have been added to the DOM
            $.each(data.users.data, function(index, user) {
                let imageContainerId = 'imageContainer_'+user.user_id;
                let userPhotoPath = `{{ asset('images/') }}/${user.user_photo}`;
                let imgElement = document.createElement('img');
                imgElement.className = 'avatar-img';
                imgElement.src = userPhotoPath;
                imgElement.alt = 'User Photo';
                $('#imageContainer_'+user.user_id).html(imgElement)
            });
            $('#loader-overlay').hide();
            $('#pagination-links').html(data.pagination);
            if(user_search_data!=''){
                $('.totalUsers').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalUsers + '</span>');
            }else{
                $('.totalUsers').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalUsers + '</span>');
            }
        }
    });
}
// User Master Ends //

// Client Master //
$('#addClientForm,#editClientForm').on('submit', function(event) {
    event.preventDefault(); 
    let form = $(this);
    let actionUrl = form.attr('action');
    let method = form.attr('method');
    let formData = form.serialize();
    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');
    $.ajax({
        url: actionUrl,
        method: method,
        data: formData,
        success: function(response) {
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            window.location.href = '/client/clients';
        },
        error: function(response) {
            let errors = response.responseJSON.errors;
            if(errors.company_name){
                $('#CompanyNameError').text(errors.company_name[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#CompanyNameError').html('');
            }
            if(errors.client_name){
                $('#ClientNameError').text(errors.client_name[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#ClientNameError').html('');
            }
            if(errors.email){
                $('#ClientEmailError').text(errors.email[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#ClientEmailError').html('');
            }
            if(errors.contact_no){
                $('#ClientContactError').text(errors.contact_no[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#ClientContactError').html('');
            }
        }
    });
});
$('#deleteSelectedClients').on('click', function(event) {
    let selected = $('input[name="client_ids[]"]:checked').length;
    if (selected === 0) {
        alert('Please select at least one checkbox to delete the data.');
        event.preventDefault();
    } else {
        if (confirm('Are you sure you want to delete the selected client(s)?')) {
            $('#deleteCLientForm').submit();
        }else{
            event.preventDefault();
        }
    }
});
// client search //
$('#client_search_data').on('keyup', function() { 
    let client_search_data = $('#client_search_data').val();
    if (client_search_data === '') {
        fetchClients(); // Fetch all categories if search box is empty
    } else {
        fetchClients(1); // Fetch filtered categories
    }
});
$(document).on('click', '.pagination.clients a', function(e) {
    $('#loader-overlay').show();
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1];
    fetchClients(page);
});
function fetchClients(page = 1) { 
    let client_search_data = $('#client_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');
    $.ajax({
        url: "{{ route('client.clients') }}",
        //type: 'GET',
        //data: { client_search_data: client_search_data, page: page },
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),client_search_data: client_search_data, page: page,clicked_menu: clicked_menu,clicked_submenu: clicked_submenu },
        success: function(data) {
            let rows = '';
            $('#client-data').html('');
            $('.totalClients').html('');
            $('#client-data').html(data);
            if (data.clients.data.length === 0) {
                rows = '<tr class="text-center fs-12"><td colspan="8" class="text-danger">No Data Available.</td></tr>';
            } else {
                $.each(data.clients.data, function(index, client) {
                    console.log("client_name : "+client.client_name);
                    let createdAt = client.created_on ? formatDate(new Date(client.created_on)) : '-';
                    let updatedAt = client.updated_on ? formatDate(new Date(client.updated_on)) : '-';
                    let checkbox = '<input class="form-check-input no-radius select-item" type="checkbox" name="client_ids[]" value="' + client.encrypted_id + '"><label class="form-check-label" for="flexCheckDefault"></label>';

                    let isActiveIcon = client.client_status 
                                    ? '<span class="nav-icon fs-20"><i class="icon-md cil-toggle-on text-success"></i></span>' 
                                    : '<span class="nav-icon fs-20"><i class="icon-md cil-toggle-off text-secondary"></i></span>';                    
                        
                    //let updatedBy = client.updated_by ? client.updated_by : '-';
                    let updatedBy = client.updated_by ? client.updater.name : '-';

                    // Encrypt the category_id using Blade templating
                    let editLink = '<button class="btn btn-outline-info btn-sm text-white fs-12 dropdown-toggle dropdownbtn" type="button" data-coreui-toggle="dropdown" aria-expanded="false"></button><ul class="dropdown-menu dropdown-menu-end drp-dwn border-none"><div class="spinner-border text-skyblue access-spinner me-5 text-center" role="status"></div><span class="editAccess display-none"><li class="btn btn-info btn-sm fs-12 dropdown_li"> <a class="dropdown-item fs-12 text-white drp" href="/client/editClient/'+ client.client_id +'"><span class="nav-icon me-lg-1"><i class="icon-md cil-pencil"></i></span>Edit Client</a></li></span><li><hr class="dropdown-divider"></li><div class="spinner-border text-secondary access-spinner me-5 text-center" role="status"></div><span class="viewAccess display-none"><li class="btn btn-secondary btn-sm fs-12 dropdown_li"> <a class="dropdown-item fs-12 text-white drp" href="/client/viewClient/'+client.client_id +'"><span class="nav-icon me-lg-1"><i class="icon-md cil-magnifying-glass"></i></span>View Client</a></li></span></ul>';                   

                    rows +='<tr class="align-middle"><td class="text-center">' + checkbox + '</td><td class=" fs-12">' + client.company_name + '</td><td class="text-nowrap fs-12">' + client.client_name + '</td><td class="text-nowrap fs-12">' + client.contact_no + '</td><td class="text-center">' + isActiveIcon + '</td><td><div class="small text-body-secondary fs-13">' + createdAt + '</div><div class="fs-12 text-nowrap"> Created By : ' + client.creator.name + '</div></td><td><div class="small text-body-secondary fs-13">' + updatedAt + '</div><div class="fs-12 text-nowrap"> Updated By : ' + updatedBy + '</div></td><td >' +editLink+ '</td></tr>';
                });
            }
            $('#client-data').html(rows);
            $('#loader-overlay').hide();
            var can_add = data.can_add;
            var can_edit = data.can_edit;
            var can_delete = data.can_delete;
            var can_view = data.can_view;
            PermissionButtons(can_add,can_edit,can_delete,can_view);
            $('#pagination-links').html(data.pagination);
            if(client_search_data!=''){
                $('.totalClients').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalClients + '</span>');
            }else{
                $('.totalClients').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalClients + '</span>');
            }
        }
    });
}
// Client Master Ends //

// Menu Master //
$('#addMenuForm,#editMenuForm').on('submit', function(event) { 
    event.preventDefault(); 
    let form = $(this);
    let actionUrl = form.attr('action');
    let method = form.attr('method');
    let formData = form.serialize();

    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');

    $.ajax({
        url: actionUrl,
        method: method,
        data: formData,
        success: function(response) {
            //window.location.href = '/menulabel/menulabels';   
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            window.location.href = '/menu/menus';
        },
        error: function(response) { 
            console.log(response); 
            let errors = response.responseJSON.errors; 
            if(errors.menu_title){
                $('#MenuTitleError').html('<i class="fa fa-exclamation-circle me-2"></i>'+errors.menu_title[0]);
                for (let i = 0; i <= $('.tab_logic li').length; i++) {
                    //if (errors['menu_title.' + (i - 1)]) {
                        $('#menu_title_' + i).removeClass("border-success");
                        $('#menu_title_' + i).addClass("border-danger");
                    //} 
                }
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#MenuTitleError').html(''); 
                for (let i = 0; i <= $('.tab_logic li').length; i++) {    
                    //alert('#menu_title_' + i);                
                    $('#menu_title_' + i).removeClass("border-danger");
                    $('#menu_title_' + i).addClass("border-success");                    
                }
            }   
            if(errors.menu_icon){
                $('#MenuIconError').html('<i class="fa fa-exclamation-circle me-2"></i>'+errors.menu_icon[0]);
                for (let i = 0; i <= $('.tab_logic li').length; i++) {
                    //if (errors['menu_title.' + (i - 1)]) {
                        $('#menu_icon_' + i).removeClass("border-success");
                        $('#menu_icon_' + i).addClass("border-danger");
                    //} 
                }
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#MenuIconError').html('');
                for (let i = 0; i <= $('.tab_logic li').length; i++) {    
                    //alert('#menu_title_' + i);      
                    $('#menu_icon_' + i).removeClass("select2-container--default");
                    $('#menu_icon_' + i).removeClass("select2-selection--single");
                   
                    $('#menu_icon_' + i).removeClass("border-danger");
                    $('#menu_icon_' + i).addClass("border-success");                    
                }
            } 
            /*if(errors.menu_route){
                $('#MenuRouteError').html('<i class="fa fa-exclamation-circle me-2"></i>'+errors.menu_route[0]);
                for (let i = 0; i <= $('.tab_logic li').length; i++) {
                    //if (errors['menu_route.' + (i - 1)]) {
                        $('#menu_route_' + i).removeClass("border-success");
                        $('#menu_route_' + i).addClass("border-danger");
                    //} 
                }
            }else{
                $('#MenuRouteError').html(''); 
                for (let i = 0; i <= $('.tab_logic li').length; i++) {    
                    //alert('#menu_route_' + i);                
                    $('#menu_route_' + i).removeClass("border-danger");
                    $('#menu_route_' + i).addClass("border-success");                    
                }
            } */
        }
    });
});
// Menu Master Ends //

// Menu Label //
$("#addMenuLabelForm").on('submit', function(event) {
    event.preventDefault(); 
    let form = $(this);
    let actionUrl = form.attr('action');
    let method = form.attr('method');
    let formData = form.serialize();

    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');

    console.log(formData);
    $.ajax({
        url: actionUrl,
        method: method,
        data: formData,
        success: function(response) {
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            window.location.href = '/menulabel/menulabels';
        },
        error: function(response) {
            let errors = response.responseJSON.errors;
            if(errors.menu_label){
                $('#MenuLabelNameError').text(errors.menu_label[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#MenuLabelNameError').html('');
            }
        }
    });
});
$("#editMenuLabelForm").on('submit', function(event) {
    event.preventDefault(); 
    let form = $(this);
    let actionUrl = form.attr('action');
    let formData = form.serialize();

    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');

    console.log(formData);
    $.ajax({
        url: actionUrl,
        method: 'POST',
        data: formData,
        success: function(response) {
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
//            window.location.href = '/menulabel/menulabels';
            fetchMenuLabels();

            // Extract ID from form action URL
            let actionUrl = $('#editMenuLabelForm').attr('action');
            let menuLabelId = actionUrl.split('/').pop(); // Get last part of URL as ID
            let row = $("a[data-id='" + menuLabelId + "']").closest('tr');        
            $('#editMenuLabelModal').modal('hide'); // Close modal
        },
        error: function(response) {
            let errors = response.responseJSON.errors;
            if(errors.MenuLabel){
                $('#MenuLabelNameEditError').text(errors.MenuLabel[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#MenuLabelNameEditError').html('');
            }
        }
    });
});
// menu label search //
$('#menulabel_search_data').on('keyup', function() { 
    let menulabel_search_data = $('#menulabel_search_data').val();
    if (menulabel_search_data === '') {
        fetchMenuLabels(); // Fetch all categories if search box is empty
    } else {
        fetchMenuLabels(1); // Fetch filtered categories
    }
});
$(document).on('click', '.pagination.menuslabels a', function(e) {
    $('#loader-overlay').show();
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1];
    fetchMenuLabels(page);
});
function fetchMenuLabels(page = 1) { 
    let menulabel_search_data = $('#menulabel_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');
    $.ajax({
        url: "{{ route('menulabel.menulabels') }}",
        //type: 'GET',
        type: "POST",
        //data: { menulabel_search_data: menulabel_search_data, page: page },
        data: { _token: $('meta[name="csrf-token"]').attr('content'),menulabel_search_data: menulabel_search_data, page: page,clicked_menu: clicked_menu,clicked_submenu: clicked_submenu },
        success: function(data) {
            let rows_lbl = '';
            $('#menulbl-data').html('');
            $('.totalMenulabels').html('');
            $('#menulbl-data').html(data);
            if (data.menuslabels.data.length === 0) {
                rows_lbl = '<tr class="text-center fs-12"><td colspan="6" class="text-danger">No Data Available.</td></tr>';
            } else {
                $.each(data.menuslabels.data, function(index, menuslabel) {
                    let createdAt = menuslabel.created_on ? formatDate(new Date(menuslabel.created_on)) : '-';
                    let updatedAt = menuslabel.updated_on ? formatDate(new Date(menuslabel.updated_on)) : '-';
                    let checkbox = '<input class="form-check-input no-radius select-item" type="checkbox" name="menu_label_ids[]" value="' + menuslabel.encrypted_id + '"><label class="form-check-label" for="flexCheckDefault"></label>';                                    
                        
                    let updatedBy = menuslabel.updated_by ? menuslabel.updater.name : '-';

                    let editLink = '<span class="editAccess display-none"><a href="#" class="btn btn-info btn-sm text-white fs-12 edit-menu-label" data-id="' + menuslabel.menu_label_id + '" edit-testcase-status-label><span class="nav-icon"><i class="icon-md cil-pencil"></i></span></a></span>';

                    let add_edit_menubtn = '';

                    /*if (menuslabel.menus.length === 0) {
                        add_edit_menubtn = '<a href="/menu/addMenu/'+menuslabel.menu_label_id+'" class="btn btn-warning ms-1 btn-sm text-white fs-12"><span class="nav-icon"><i class="icon-md cil-plus"></i></span>Add Menu (s)</a>';
                    }else{
                        add_edit_menubtn = '<a href="/menu/editMenu/'+menuslabel.menu_label_id+'" class="btn btn-secondary ms-1 btn-sm text-white fs-12"><span class="nav-icon me-1"><i class="fa fa-pencil-square fs-16"></i></span>Edit Menu (s)</a>';
                    }  */    
                    /*rows_lbl +='<tr class="align-middle"><td class="text-center">' + checkbox + '</td><td class=" fs-12 text-uppercase">' + menuslabel.menu_label + '</td><td class="fs-12 text-center"><div class="">' + menuslabel.menus_count + '</div></td><td><div class="small text-body-secondary fs-13">' + createdAt + '</div><div class="fs-12 text-nowrap"> Created By : ' + menuslabel.created_by + '</div></td><td><div class="small text-body-secondary fs-13">' + updatedAt + '</div><div class="fs-12 text-nowrap"> Updated By : ' + updatedBy + '</div></td><td >' +editLink+ add_edit_menubtn + '</td></tr>';*/
                    rows_lbl +='<tr class="align-middle"><td class="text-center">' + checkbox + '</td><td class=" fs-12 text-uppercase">' + menuslabel.menu_label + '</td><td class="fs-12 text-center"><div class="">' + menuslabel.menus_count + '</div></td><td><div class="small text-body-secondary fs-13">' + createdAt + '</div><div class="fs-12 text-nowrap"> Created By : ' + menuslabel.creator.name + '</div></td><td><div class="small text-body-secondary fs-13">' + updatedAt + '</div><div class="fs-12 text-nowrap"> Updated By : ' + updatedBy + '</div></td><td >' +editLink+ '</td></tr>';
                });
            }
            $('#menulbl-data').html(rows_lbl);
            $('#loader-overlay').hide();
            // Reinitialize tooltips
            /*for (const element of document.querySelectorAll('[data-coreui-toggle="tooltip"]')) {
                new coreui.Tooltip(element,{
                    html:true
                });
            }*/
            document.addEventListener('DOMContentLoaded', function () {
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-coreui-toggle="tooltip"]'));
                tooltipTriggerList.forEach(function (tooltipTriggerEl) {
                    new coreui.Tooltip(tooltipTriggerEl, {
                        html: true // Enable HTML rendering in the tooltip
                    });
                });

                
            });
            var can_add = data.can_add;
            var can_edit = data.can_edit;
            var can_delete = data.can_delete;
            var can_view = data.can_view;
            PermissionButtons(can_add,can_edit,can_delete,can_view);
            $('#pagination-links').html(data.pagination);
            if(menulabel_search_data!=''){
                $('.totalMenulabels').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalMenulabels + '</span>');
            }else{
                $('.totalMenulabels').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalMenulabels + '</span>');
            }
        }
    });
}
$('#deleteSelectedMenusLabels').on('click', function(event) {
    let selected = $('input[name="menu_label_ids[]"]:checked').length;
    if (selected === 0) {
        alert('Please select at least one checkbox to delete the data.');
        event.preventDefault();
    } else {
        if (confirm('Deletion of menu label(s) will delete relavant menu(s) and submenu(s). Are you sure you want to delete the selected menu label(s)?.')) {
            $('#deleteMenuLabelForm').submit();
        }else{
            event.preventDefault();
        }
    }
});

// menu search //
$('#menu_search_data').on('keyup', function() { 
    let menu_search_data = $('#menu_search_data').val();
    if (menu_search_data === '') {
        fetchMenu(); // Fetch all categories if search box is empty
    } else {
        fetchMenu(1); // Fetch filtered categories
    }
});
$(document).on('click', '.pagination.menus a', function(e) {
    $('#loader-overlay').show();
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1];
    fetchMenu(page);
});
function fetchMenu_xx(page = 1) { 
    let menu_search_data = $('#menu_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');
    $.ajax({
        url: "{{ route('menu.menus') }}",
        //type: 'GET',
        type: "POST",
        //data: { menu_search_data: menu_search_data, page: page },
        data: { _token: $('meta[name="csrf-token"]').attr('content'),menu_search_data: menu_search_data, page: page,clicked_menu: clicked_menu,clicked_submenu: clicked_submenu },
        success: function(data) {
            let rows_lbl = '';
            $('#menu-data').html('');
            $('.totalMenus').html('');
            $('#menu-data').html(data);
            
            //if (data.menus.data.length === 0) {
            //if (data.menulabels.length === 0) {
            //if (!data.menulabels || data.menulabels.length === 0) {
            //if (!data.groupedMenus || Object.keys(data.groupedMenus).length === 0) {
            //if (data.menus.length === 0) {
            if (data.menuLabels.data.length === 0) {
                rows_lbl = '<tr class="text-center fs-12"><td colspan="8" class="text-danger">No Data Available.</td></tr>';
            } else {
//                let currentLabel = null;
                //$.each(data.menus.data, function(index, menu) {
                //let label_row = '';
                //data.menulabels.forEach(menulabel => {
                //data.groupedMenus.forEach((menus, menu_label_id) => {
                
                //data.menus.data.forEach(menu => {
//              data.menuLabels.forEach(menuLabel => {
                $.each(data.menuLabels.data, function(index, menuLabel) {
                    const menucounts = menuLabel.menus.length;
//                   if (currentLabel !== menu.menulabel.menu_label) {
//                        currentLabel = menu.menulabel.menu_label;
                    //let menulabel = menus[0].menulabel;
                    //if (menulabel.menus.length > 0) {
                    //if (data.groupedMenus[menulabel.menu_label_id]) {
                        let add_edit_menubtn = '';
                        if (menucounts === 0) {
                            add_edit_menubtn = '<div class="spinner-border text-blue access-spinner me-5 float-end" role="status"></div><span class="addAccess display-none"><a href="/menu/addMenu/'+menuLabel.menu_label_id+'" class="btn btn-warning ms-1 btn-sm text-white fs-10 float-end"><span class="nav-icon me-1"><i class="fa fa-plus fs-14"></i></span>Add Menu (s)</a></span>';
                        }else{
                            add_edit_menubtn = '<div class="spinner-border text-skyblue access-spinner me-5 text-center float-end" role="status"></div><span class="editAccess display-none"><a href="/menu/editMenu/'+menuLabel.menu_label_id+'" class="btn btn-secondary ms-1 btn-sm text-white fs-10 float-end"><span class="nav-icon me-1"><i class="fa fa-pencil-square fs-14"></i></span>Edit Menu (s)</a></span>';
                        }
                        rows_lbl+='<tr class="align-middle"><td colspan="8" class="fs-14 text-uppercase p-1 green_td"><div class="mx-2 teal-green"><span class="align-middle">'+menuLabel.menu_label+'</span><span class="badge tg-badge text-white fs-10 text-capitalize mt-5p float-end ms-2">'+menucounts+'</span><span class="float-end text-capitalize fs-12 text-dark my-1">Menu<span class="text-lowercase "> (s) : </span></span><div class="line_seperator h-100 mx-2 text-body float-end text-opacity-100"></div>'+add_edit_menubtn+' </div></td></tr>';

                        //menulabel.menus.forEach(menu => {
                        //data.groupedMenus[menulabel.menu_label_id].forEach(menu => {
                        //menus.forEach(menu => {
                        menuLabel.menus.forEach(menu => {
                            let createdAt = menu.created_on ? formatDate(new Date(menu.created_on)) : '-';
                            let updatedAt = menu.updated_on ? formatDate(new Date(menu.updated_on)) : '-';
                            let checkbox = '<input class="form-check-input no-radius select-item" type="checkbox" name="menu_ids[]" value="' + menu.encrypted_id + '"><label class="form-check-label" for="flexCheckDefault"></label>';                     
                            let updatedBy = menu.updated_by ? menu.updater.name : '-';
                            let publishIcon = menu.publish_menu 
                                            ? '<span class="nav-icon fs-20"><i class="fa fa-check text-success"></i></span>' 
                                            : '<span class="nav-icon fs-20"><i class="fa fa-times text-danger"></i></span>';  
                                            
                            let adminmenuIcon = menu.only_admin_menu 
                                            ? '<span class="nav-icon fs-20"><i class="fa fa-check text-success"></i></span>' 
                                            : '<span class="nav-icon fs-20"><i class="fa fa-times text-danger"></i></span>';

                            rows_lbl +='<tr class="align-middle"><td class="text-center">' + checkbox + '</td><td class="fs-12">' + menu.menu_title + '</td><td class="text-nowrap fs-16 text-center text-secondary"><i class="'+ menu.menu_icon +'"</i></td><td class="fs-12 text-center">'+ menu.menu_order +'</td><td class="text-center">'+publishIcon+'</td><td class="text-center">'+adminmenuIcon+'</td><td><div class="small text-body-secondary fs-13">' + createdAt + '</div><div class="fs-12 text-nowrap"> Created By : ' + menu.creator.name + '</div></td><td><div class="small text-body-secondary fs-13">' + updatedAt + '</div><div class="fs-12 text-nowrap"> Updated By : ' + updatedBy + '</div></td></tr>';
                        });                
                    });
                }
            
            $('#menu-data').html(rows_lbl);
            
            // Reinitialize tooltips
            for (const element of document.querySelectorAll('[data-coreui-toggle="tooltip"]')) {
                // eslint-disable-next-line no-new
                new coreui.Tooltip(element);
            }
            var can_add = data.can_add;
            var can_edit = data.can_edit;
            var can_delete = data.can_delete;
            var can_view = data.can_view;
            PermissionButtons(can_add,can_edit,can_delete,can_view);
            $('#pagination-links').html(data.pagination);
            if(menu_search_data!=''){
                $('.totalMenus').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalMenus + '</span>');
            }else{
                $('.totalMenus').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalMenus + '</span>');
            }
        }
    });
}
function fetchMenu_today1(page = 1) { 
    let menu_search_data = $('#menu_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');
    $.ajax({
        url: "{{ route('menu.menus') }}",
        //type: 'GET',
        type: "POST",
        //data: { menu_search_data: menu_search_data, page: page },
        data: { _token: $('meta[name="csrf-token"]').attr('content'),menu_search_data: menu_search_data, page: page,clicked_menu: clicked_menu,clicked_submenu: clicked_submenu },
        success: function(data) {
            let rows_lbl = '';
            $('#menu-data').html('');
            $('.totalMenus').html('');
            $('#menu-data').html(data);

            var menulabels = data.menulabels;
            console.log("@@@@@ "+menulabels);
            var menus = data.menus.data;
            //if (data.menus.data.length === 0) {
            //if (data.menulabels.length === 0) {
            //if (!data.menulabels || data.menulabels.length === 0) {
            //if (!data.groupedMenus || Object.keys(data.groupedMenus).length === 0) {
            //if (data.menus.length === 0) {
            if (menulabels.length === 0) {
                rows_lbl = '<tr class="text-center fs-12"><td colspan="8" class="text-danger">No Data Available.</td></tr>';
            } else {
                //let currentLabel = null;
                //$.each(data.menus.data, function(index, menu) {
                //let label_row = '';                
                menulabels.forEach(label => {
                    const menusForLabel = menus.filter(menu => menu.menu_label_id === label.menu_label_id);
                    const menucounts = menusForLabel.length;
                    //data.groupedMenus.forEach((menus, menu_label_id) => {                
                    //data.menus.data.forEach(menu => {                    
                    //let menulabel = menus[0].menulabel;
                    //if (menulabel.menus.length > 0) {
                    //if (data.groupedMenus[menulabel.menu_label_id]) {
                    var add_edit_menubtn = '';
                    if (menucounts === 0) {
                        add_edit_menubtn = '<div class="spinner-border text-blue access-spinner my-1 float-end" role="status"></div><span class="addAccess display-none"><a href="/menu/addMenu/'+label.menu_label_id+'" class="btn btn-warning ms-1 btn-sm text-white fs-10 float-end"><span class="nav-icon me-1"><i class="fa fa-plus fs-14"></i></span>Add Menu (s)</a></span>';
                    }else{
                        add_edit_menubtn = '<div class="spinner-border text-skyblue access-spinner text-center my-1 float-end" role="status"></div><span class="editAccess display-none"><a href="/menu/editMenu/'+label.menu_label_id+'" class="btn btn-secondary ms-1 btn-sm text-white fs-10 float-end"><span class="nav-icon me-1"><i class="fa fa-pencil-square fs-14"></i></span>Edit Menu (s)</a></span>';
                    }
                    
                    rows_lbl+='<tr class="align-middle"><td colspan="8" class="fs-14 text-uppercase p-1 green_td"><div class="mx-2 teal-green"><span class="align-middle">'+label.menu_label+'</span><span class="badge tg-badge text-white fs-10 text-capitalize mt-5p float-end ms-2">'+menucounts+'</span><span class="float-end text-capitalize text-dark fs-12 my-1">Menu<span class="text-lowercase "> (s) : </span></span><div class="line_seperator h-100 mx-2 text-body float-end text-opacity-100"></div>'+add_edit_menubtn+'</div></td></tr>';
                    
                        //menulabel.menus.forEach(menu => {
                        //data.groupedMenus[menulabel.menu_label_id].forEach(menu => {
                        //menus.forEach(menu => {
                    menusForLabel.forEach(menu => {
                            let createdAt = menu.created_on ? formatDate(new Date(menu.created_on)) : '-';
                            let updatedAt = menu.updated_on ? formatDate(new Date(menu.updated_on)) : '-';
                            let checkbox = '<input class="form-check-input no-radius select-item" type="checkbox" name="menu_ids[]" value="' + menu.encrypted_id + '"><label class="form-check-label" for="flexCheckDefault"></label>';                     
                            let updatedBy = menu.updated_by ? menu.updater.name : '-';
                            let publishIcon = menu.publish_menu 
                                            ? '<span class="nav-icon fs-20"><i class="fa fa-check text-success"></i></span>' 
                                            : '<span class="nav-icon fs-20"><i class="fa fa-times text-danger"></i></span>';  
                                            
                            let adminmenuIcon = menu.only_admin_menu 
                                            ? '<span class="nav-icon fs-20"><i class="fa fa-check text-success"></i></span>' 
                                            : '<span class="nav-icon fs-20"><i class="fa fa-times text-danger"></i></span>';                           

                            /*rows_lbl +='<tr class="align-middle"><td class="text-center">' + checkbox + '</td><td class="fs-12 text-uppercase">' + menu.menulabel.menu_label + '</td><td class="fs-12"><div class="">'+ menu.menu_title +'</div></td><td class="text-nowrap fs-16 text-center text-secondary"><i class="'+ menu.menu_icon +'"></i></td><td class="fs-12 text-center">'+ menu.menu_order +'</td><td class="text-center">'+publishIcon+'</td><td class="text-center">'+adminmenuIcon+'</td><td><div class="small text-body-secondary fs-13">' + createdAt + '</div><div class="fs-12 text-nowrap"> Created By : ' + menu.created_by + '</div></td><td><div class="small text-body-secondary fs-13">' + updatedAt + '</div><div class="fs-12 text-nowrap"> Updated By : ' + updatedBy + '</div></td><td>'+add_edit_menubtn+'</td></tr>';*/
                            rows_lbl +='<tr class="align-middle"><td class="text-center">' + checkbox + '</td><td class="fs-12">' + menu.menu_title + '</td><td class="text-nowrap fs-16 text-center text-secondary"><i class="'+ menu.menu_icon +'"</i></td><td class="fs-12 text-center">'+ menu.menu_order +'</td><td class="text-center">'+publishIcon+'</td><td class="text-center">'+adminmenuIcon+'</td><td><div class="small text-body-secondary fs-13">' + createdAt + '</div><div class="fs-12 text-nowrap"> Created By : ' + menu.creator.name + '</div></td><td><div class="small text-body-secondary fs-13">' + updatedAt + '</div><div class="fs-12 text-nowrap"> Updated By : ' + updatedBy + '</div></td></tr>';
                        //});
                    //}
                });
                //});
            });
            $('#menu-data').html(rows_lbl);
            $('#loader-overlay').hide();
            var can_add = data.can_add;
            var can_edit = data.can_edit;
            var can_delete = data.can_delete;
            var can_view = data.can_view;
            PermissionButtons(can_add,can_edit,can_delete,can_view);
            $('#pagination-links').html(data.pagination);
            if(menu_search_data!=''){
                $('.totalMenus').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalMenus + '</span>');
            }else{
                $('.totalMenus').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalMenus + '</span>');
            }
        }
    }
    });
}
function fetchMenu_today2(page = 1) { 
    let menu_search_data = $('#menu_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');
    $.ajax({
        url: "{{ route('menu.menus') }}",
        //type: 'GET',
        type: "POST",
        //data: { menu_search_data: menu_search_data, page: page },
        data: { _token: $('meta[name="csrf-token"]').attr('content'),menu_search_data: menu_search_data, page: page,clicked_menu: clicked_menu,clicked_submenu: clicked_submenu },
        success: function(data) {
            let rows_lbl = '';
            $('#menu-data').html('');
            $('.totalMenus').html('');
            $('#menu-data').html(data);

            var menulabels = data.menulabels;
            console.log("@@@@@ "+menulabels);
//            var menus = data.menus.data;
var menus = data.menus.data;
//            var menus = Array.isArray(data.menus.data) ? data.menus.data : [];
            console.log('Menus:', menus); // Debug
            //if (data.menus.data.length === 0) {
            //if (data.menulabels.length === 0) {
            //if (!data.menulabels || data.menulabels.length === 0) {
            //if (!data.groupedMenus || Object.keys(data.groupedMenus).length === 0) {
            //if (data.menus.length === 0) {
                if (menus.length === 0) {
                    rows_lbl+=`<tr class="text-center fs-12"><td colspan="8" class="text-danger">No Data Available.</td></tr>`;
                } else {
                    let currentLabelId = null;

//                    menus.forEach(item => {
                    menus.forEach(item => {
                        const labelId = item.menu_label_id;
                        const labelName = item.menu_label;
                        const menu = item.menu;

                    if (currentLabelId !== labelId) {
                        currentLabelId = labelId;
                        const menusForLabel = groupedMenus[labelId] || [];
                        const menucounts = menusForLabel.length;

                        rows_lbl+=`
                <tr class="align-middle">
                    <td colspan="8" class="fs-14 text-uppercase p-1 green_td">
                        <div class="mx-2 teal-green">
                            <span class="align-middle">${labelName}</span>
                            <span class="badge tg-badge text-white fs-10 text-capitalize mt-5p float-end ms-2">
                                ${menucounts}
                            </span>
                            <span class="float-end text-capitalize fs-12 text-dark my-1">
                                Menu<span class="text-lowercase"> (s) : </span>
                            </span>
                            <div class="line_seperator h-100 mx-2 text-body float-end text-opacity-100"></div>
                            ${menucounts === 0 ? `
                                <div class="spinner-border text-blue access-spinner my-1 float-end" role="status"></div>
                                <span class="addAccess display-none">
                                    <a href="${route('menu.addMenu', { menu_label_id: labelId })}" class="btn btn-warning ms-1 btn-sm text-white fs-10 float-end">
                                        <span class="nav-icon me-1">
                                            <i class="fa fa-plus fs-14"></i>
                                        </span>Add Menu (s)
                                    </a>
                                </span>
                            ` : `
                                <div class="spinner-border text-skyblue access-spinner text-center my-1 float-end" role="status"></div>
                                <span class="editAccess display-none">
                                    <a href="${route('menu.editMenu', { menu_label_id: labelId })}" class="btn btn-secondary ms-1 btn-sm text-white fs-10 float-end">
                                        <span class="nav-icon me-1">
                                            <i class="fa fa-pencil-square fs-14"></i>
                                        </span>Edit Menu (s)
                                    </a>
                                </span>
                            `}
                        </div>
                    </td>
                </tr>
            `;

            if (menucounts === 0) {
                rows_lbl+=`<tr class="text-center fs-12"><td colspan="8" class="text-muted">No menus found.</td></tr> `;
            }
        }

        if (menu) {
            rows_lbl+=`
                <tr class="align-middle">
                    <td class="text-center">
                        <input class="form-check-input no-radius select-item" type="checkbox" name="menu_ids[]" value="${Crypt.encrypt(menu.menu_id)}">
                        <label class="form-check-label" for="flexCheckDefault"></label>
                    </td>
                    <td class="fs-12">
                        <div class="">${menu.menu_title}</div>
                    </td>
                    <td class="text-nowrap fs-16 text-center text-secondary">
                        <i class="${menu.menu_icon}"></i>
                    </td>
                    <td class="fs-12 text-center">
                        ${menu.menu_order}
                    </td>
                    <td class="text-center">
                        ${menu.publish_menu === 1 ? `
                            <span class="nav-icon fs-20">
                                <i class="fa fa-check text-success"></i>
                            </span>
                        ` : `
                            <span class="nav-icon fs-20">
                                <i class="fa fa-times text-danger"></i>
                            </span>
                        `}
                    </td>
                    <td class="text-center">
                        ${menu.only_admin_menu === 1 ? `
                            <span class="nav-icon fs-20">
                                <i class="fa fa-check text-success"></i>
                            </span>
                        ` : `
                            <span class="nav-icon fs-20">
                                <i class="fa fa-times text-danger"></i>
                            </span>
                        `}
                    </td>
                    <td>
                        <div class="small text-body-secondary fs-13">
                            ${menu.created_on ? new Date(menu.created_on).toLocaleString('en-GB') : '-'}
                        </div>
                        <div class="fs-12 text-nowrap">
                            Created By : ${menu.creator.name}
                        </div>
                    </td>
                    <td>
                        <div class="small text-body-secondary fs-13">
                            ${menu.updated_on ? new Date(menu.updated_on).toLocaleString('en-GB') : '-'}
                        </div>
                        <div class="fs-12 text-nowrap">
                            ${menu.updated_by ? `Updated By : ${menu.updater.name}` : '-'}
                        </div>
                    </td>
                </tr>
            `;
        }
    });
}
            $('#menu-data').html(rows_lbl);
            $('#loader-overlay').hide();
            var can_add = data.can_add;
            var can_edit = data.can_edit;
            var can_delete = data.can_delete;
            var can_view = data.can_view;
            PermissionButtons(can_add,can_edit,can_delete,can_view);
            $('#pagination-links').html(data.pagination);
            if(menu_search_data!=''){
                $('.totalMenus').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalMenus + '</span>');
            }else{
                $('.totalMenus').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalMenus + '</span>');
            }
        }
    
    });
}
function fetchMenu_today3(page = 1) { 
    let menu_search_data = $('#menu_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');
    $.ajax({
        url: "{{ route('menu.menus') }}",
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),menu_search_data: menu_search_data, page: page,clicked_menu: clicked_menu,clicked_submenu: clicked_submenu },
        success: function(data) {
            let rows_lbl = '';
            $('#menu-data').html('');
            $('.totalMenus').html('');
            $('#menu-data').html(data);
            var menulabels = data.menulabels;
            var menusPaginator = data.menusPaginator;
            console.log('menusPaginator:', menusPaginator); // Debug
			if (menusPaginator.length === 0) {
				rows_lbl+=`<tr class="text-center fs-12"><td colspan="8" class="text-danger">No Data Available.</td></tr>`;
			} else {
                let currentLabelId = null;
				menusPaginator.forEach(item => {
                        const labelId = item.menu_label_id;
                        const labelName = item.menu_label;
                        const menu = item.menu;
                    if (currentLabelId !== labelId) {
                        currentLabelId = labelId;
                        const menusForLabel = groupedMenus[labelId] || [];
                        const menucounts = menusForLabel.length;
                        rows_lbl+=`
							<tr class="align-middle">
								<td colspan="8" class="fs-14 text-uppercase p-1 green_td">
									<div class="mx-2 teal-green">
										<span class="align-middle">${labelName}</span>
										<span class="badge tg-badge text-white fs-10 text-capitalize mt-5p float-end ms-2">${menucounts}</span>
											<span class="float-end text-capitalize fs-12 text-dark my-1">Menu<span class="text-lowercase"> (s) : </span></span>
										<div class="line_seperator h-100 mx-2 text-body float-end text-opacity-100"></div>
										${menucounts === 0 ? `
											<div class="spinner-border text-blue access-spinner my-1 float-end" role="status"></div>
											<span class="addAccess display-none">
												<a href="${route('menu.addMenu', { menu_label_id: labelId })}" class="btn btn-warning ms-1 btn-sm text-white fs-10 float-end">
													<span class="nav-icon me-1">
														<i class="fa fa-plus fs-14"></i>
													</span>Add Menu (s)
												</a>
											</span>
											` : `
											<div class="spinner-border text-skyblue access-spinner text-center my-1 float-end" role="status"></div>
											<span class="editAccess display-none">
												<a href="${route('menu.editMenu', { menu_label_id: labelId })}" class="btn btn-secondary ms-1 btn-sm text-white fs-10 float-end">
													<span class="nav-icon me-1">
														<i class="fa fa-pencil-square fs-14"></i>
													</span>Edit Menu (s)
												</a>
											</span>
										`}
									</div>
								</td>
							</tr>`;
							if (menucounts === 0) {
								rows_lbl+=`<tr class="text-center fs-12"><td colspan="8" class="text-muted">No menus found.</td></tr> `;
							}
					}

					if (menu) {
						rows_lbl+=`
							<tr class="align-middle">
								<td class="text-center">
									<input class="form-check-input no-radius select-item" type="checkbox" name="menu_ids[]" value="${Crypt.encrypt(menu.menu_id)}">
									<label class="form-check-label" for="flexCheckDefault"></label>
								</td>
								<td class="fs-12">
									<div class="">${menu.menu_title}</div>
								</td>
								<td class="text-nowrap fs-16 text-center text-secondary">
									<i class="${menu.menu_icon}"></i>
								</td>
								<td class="fs-12 text-center">
									${menu.menu_order}
								</td>
								<td class="text-center">
									${menu.publish_menu === 1 ? `
										<span class="nav-icon fs-20">
											<i class="fa fa-check text-success"></i>
										</span>
									` : `
										<span class="nav-icon fs-20">
											<i class="fa fa-times text-danger"></i>
										</span>
									`}
								</td>
								<td class="text-center">
									${menu.only_admin_menu === 1 ? `
										<span class="nav-icon fs-20">
											<i class="fa fa-check text-success"></i>
										</span>
									` : `
										<span class="nav-icon fs-20">
											<i class="fa fa-times text-danger"></i>
										</span>
									`}
								</td>
								<td>
									<div class="small text-body-secondary fs-13">
										${menu.created_on ? new Date(menu.created_on).toLocaleString('en-GB') : '-'}
									</div>
									<div class="fs-12 text-nowrap">
										Created By : ${menu.creator.name}
									</div>
								</td>
								<td>
									<div class="small text-body-secondary fs-13">
										${menu.updated_on ? new Date(menu.updated_on).toLocaleString('en-GB') : '-'}
									</div>
									<div class="fs-12 text-nowrap">
										${menu.updated_by ? `Updated By : ${menu.updater.name}` : '-'}
									</div>
								</td>
							</tr>
						`;
					}
				});
			}
		}
	});
}
function fetchMenu_hellotoday1(page = 1) {
    let menu_search_data = $('#menu_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');

    $.ajax({
        url: "{{ route('menu.menus') }}", // Ensure this route is correct
        type: "POST",
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            menu_search_data: menu_search_data,
            page: page,
            clicked_menu: clicked_menu,
            clicked_submenu: clicked_submenu
        },
        success: function(data) {
            let rows_lbl = '';
            $('#menu-data').html(''); // Clear existing content
            $('.totalMenus').html(data.totalMenus); // Update total menus count if you have this element

            /*var menusPaginator = data.menusPaginator; // Paginator object
            var groupedMenus = data.groupedMenus; // Grouped menus from response
            console.log('menusPaginator:', menusPaginator); // Debug
*/
//            var menus = data.menus; // Use the plain array of items
            var menus = data.menu; 
            var groupedMenus = data.groupedMenus; // Grouped menus from response
            console.log('menus:', menus);
            //if (!menusPaginator.data || menusPaginator.data.length === 0) {
            if (!menus || menus.length === 0) {
                rows_lbl += `<tr class="text-center fs-12"><td colspan="8" class="text-danger">No Data Available.</td></tr>`;
            } else {
                let currentLabelId = null;
                //menusPaginator.data.forEach(item => { // Use menusPaginator.data
                menus.forEach(item => {
                    const labelId = item.menu_label_id;
                    const labelName = item.menu_label;
                    const menu = item.menu;

                    if (currentLabelId !== labelId) {
                        currentLabelId = labelId;
                        const menusForLabel = groupedMenus[labelId] || [];
                        const menucounts = menusForLabel.length;

                        rows_lbl += `
                            <tr class="align-middle">
                                <td colspan="8" class="fs-14 text-uppercase p-1 green_td">
                                    <div class="mx-2 teal-green">
                                        <span class="align-middle">${labelName}</span>
                                        <span class="badge tg-badge text-white fs-10 text-capitalize mt-5p float-end ms-2">${menucounts}</span>
                                        <span class="float-end text-capitalize fs-12 text-dark my-1">Menu<span class="text-lowercase"> (s) : </span></span>
                                        <div class="line_seperator h-100 mx-2 text-body float-end text-opacity-100"></div>
                                        ${menucounts === 0 ? `
                                            <div class="spinner-border text-blue access-spinner my-1 float-end" role="status"></div>
                                            <span class="addAccess display-none">
                                                <a href="/admin/menus/add/${labelId}" class="btn btn-warning ms-1 btn-sm text-white fs-10 float-end">
                                                    <span class="nav-icon me-1">
                                                        <i class="fa fa-plus fs-14"></i>
                                                    </span>Add Menu (s)
                                                </a>
                                            </span>
                                        ` : `
                                            <div class="spinner-border text-skyblue access-spinner text-center my-1 float-end" role="status"></div>
                                            <span class="editAccess display-none">
                                                <a href="/admin/menus/edit/${labelId}" class="btn btn-secondary ms-1 btn-sm text-white fs-10 float-end">
                                                    <span class="nav-icon me-1">
                                                        <i class="fa fa-pencil-square fs-14"></i>
                                                    </span>Edit Menu (s)
                                                </a>
                                            </span>
                                        `}
                                    </div>
                                </td>
                            </tr>`;

                        if (menucounts === 0) {
                            rows_lbl += `<tr class="text-center fs-12"><td colspan="8" class="text-muted">No menus found.</td></tr>`;
                        }
                    }

                    if (menu) {
                        rows_lbl += `
                            <tr class="align-middle">
                                <td class="text-center">
                                    <input class="form-check-input no-radius select-item" type="checkbox" name="menu_ids[]" value="${menu.encrypted_id}">
                                    <label class="form-check-label" for="flexCheckDefault"></label>
                                </td>
                                <td class="fs-12">
                                    <div class="">${menu.menu_title}</div>
                                </td>
                                <td class="text-nowrap fs-16 text-center text-secondary">
                                    <i class="${menu.menu_icon}"></i>
                                </td>
                                <td class="fs-12 text-center">
                                    ${menu.menu_order}
                                </td>
                                <td class="text-center">
                                    ${menu.publish_menu === 1 ? `
                                        <span class="nav-icon fs-20">
                                            <i class="fa fa-check text-success"></i>
                                        </span>
                                    ` : `
                                        <span class="nav-icon fs-20">
                                            <i class="fa fa-times text-danger"></i>
                                        </span>
                                    `}
                                </td>
                                <td class="text-center">
                                    ${menu.only_admin_menu === 1 ? `
                                        <span class="nav-icon fs-20">
                                            <i class="fa fa-check text-success"></i>
                                        </span>
                                    ` : `
                                        <span class="nav-icon fs-20">
                                            <i class="fa fa-times text-danger"></i>
                                        </span>
                                    `}
                                </td>
                                <td>
                                    <div class="small text-body-secondary fs-13">
                                        ${menu.created_on ? new Date(menu.created_on).toLocaleString('en-GB') : '-'}
                                    </div>
                                    <div class="fs-12 text-nowrap">
                                        Created By : ${menu.creator.name}
                                    </div>
                                </td>
                                <td>
                                    <div class="small text-body-secondary fs-13">
                                        ${menu.updated_on ? new Date(menu.updated_on).toLocaleString('en-GB') : '-'}
                                    </div>
                                    <div class="fs-12 text-nowrap">
                                        ${menu.updated_by ? `Updated By : ${menu.updater.name}` : '-'}
                                    </div>
                                </td>
                            </tr>
                        `;
                    }
                });
            }

            // Append the generated HTML and pagination links
            $('#menu-data').html(rows_lbl);
            $('#pagination-links').html(data.pagination); 
            $('#loader-overlay').hide();
            var can_add = data.can_add;
            var can_edit = data.can_edit;
            var can_delete = data.can_delete;
            var can_view = data.can_view;
            PermissionButtons(can_add,can_edit,can_delete,can_view);
            $('#pagination-links').html(data.pagination);
            if(menu_search_data!=''){
                $('.totalMenus').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalMenus + '</span>');
            }else{
                $('.totalMenus').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalMenus + '</span>');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error fetching menu data:', error);
        }
    });
}
function fetchMenu_hellotoday2(page = 1) {
    let menu_search_data = $('#menu_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');

    $.ajax({
        url: "{{ route('menu.menus') }}", // Ensure this route is correct
        type: "POST",
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            menu_search_data: menu_search_data,
            page: page,
            clicked_menu: clicked_menu,
            clicked_submenu: clicked_submenu
        },
        success: function(data) {
            alert("hello");
            let rows_lbl = '';
            $('#menu-data').html(''); // Clear existing content
            $('.totalMenus').html(data.totalMenus); // Update total menus count if you have this element

            /*var menusPaginator = data.menusPaginator; // Paginator object
            var groupedMenus = data.groupedMenus; // Grouped menus from response
            console.log('menusPaginator:', menusPaginator); // Debug
*/
//            var menus = data.menus; // Use the plain array of items
            var menus = data.menu; 
            var groupedMenus = data.groupedMenus; // Grouped menus from response

            //var menusPaginator = data.menus.data;
//            var menusPaginator = data.menus; //get data in console
var menusPaginator = data.menus.menu.data; 
            console.log('menus:', menus);
            console.log('menusPaginator:', menusPaginator);
            alert("world");
            let currentLabelId = null;
            //if (!menusPaginator.data || menusPaginator.data.length === 0) {
//            if (!menus || menus.length === 0) {
            if (menusPaginator.length === 0) {
                rows_lbl += `<tr class="text-center fs-12"><td colspan="8" class="text-danger">No Data Available.</td></tr>`;
            } else {
 //               let currentLabelId = null;
                //menusPaginator.data.forEach(item => { // Use menusPaginator.data
//                menus.forEach(item => {
    menusPaginator.forEach(item => {
                    const labelId = item.menu_label_id;
                    const labelName = item.menu_label;
                    const menu = item.menu;

                    if (currentLabelId !== labelId) {
                        currentLabelId = labelId;
                        const menusForLabel = groupedMenus[labelId] || [];
                        const menucounts = menusForLabel.length;

                        rows_lbl += `
                            <tr class="align-middle">
                                <td colspan="8" class="fs-14 text-uppercase p-1 green_td">
                                    <div class="mx-2 teal-green">
                                        <span class="align-middle">${labelName}</span>
                                        <span class="badge tg-badge text-white fs-10 text-capitalize mt-5p float-end ms-2">${menucounts}</span>
                                        <span class="float-end text-capitalize fs-12 text-dark my-1">Menu<span class="text-lowercase"> (s) : </span></span>
                                        <div class="line_seperator h-100 mx-2 text-body float-end text-opacity-100"></div>
                                        ${menucounts === 0 ? `
                                            <div class="spinner-border text-blue access-spinner my-1 float-end" role="status"></div>
                                            <span class="addAccess display-none">
                                                <a href="/admin/menus/add/${labelId}" class="btn btn-warning ms-1 btn-sm text-white fs-10 float-end">
                                                    <span class="nav-icon me-1">
                                                        <i class="fa fa-plus fs-14"></i>
                                                    </span>Add Menu (s)
                                                </a>
                                            </span>
                                        ` : `
                                            <div class="spinner-border text-skyblue access-spinner text-center my-1 float-end" role="status"></div>
                                            <span class="editAccess display-none">
                                                <a href="/admin/menus/edit/${labelId}" class="btn btn-secondary ms-1 btn-sm text-white fs-10 float-end">
                                                    <span class="nav-icon me-1">
                                                        <i class="fa fa-pencil-square fs-14"></i>
                                                    </span>Edit Menu (s)
                                                </a>
                                            </span>
                                        `}
                                    </div>
                                </td>
                            </tr>`;

                        if (menucounts === 0) {
                            rows_lbl += `<tr class="text-center fs-12"><td colspan="8" class="text-muted">No menus found.</td></tr>`;
                        }
                    }

                    if (menu) {
                        rows_lbl += `
                            <tr class="align-middle">
                                <td class="text-center">
                                    <input class="form-check-input no-radius select-item" type="checkbox" name="menu_ids[]" value="${menu.encrypted_id}">
                                    <label class="form-check-label" for="flexCheckDefault"></label>
                                </td>
                                <td class="fs-12">
                                    <div class="">${menu.menu_title}</div>
                                </td>
                                <td class="text-nowrap fs-16 text-center text-secondary">
                                    <i class="${menu.menu_icon}"></i>
                                </td>
                                <td class="fs-12 text-center">
                                    ${menu.menu_order}
                                </td>
                                <td class="text-center">
                                    ${menu.publish_menu === 1 ? `
                                        <span class="nav-icon fs-20">
                                            <i class="fa fa-check text-success"></i>
                                        </span>
                                    ` : `
                                        <span class="nav-icon fs-20">
                                            <i class="fa fa-times text-danger"></i>
                                        </span>
                                    `}
                                </td>
                                <td class="text-center">
                                    ${menu.only_admin_menu === 1 ? `
                                        <span class="nav-icon fs-20">
                                            <i class="fa fa-check text-success"></i>
                                        </span>
                                    ` : `
                                        <span class="nav-icon fs-20">
                                            <i class="fa fa-times text-danger"></i>
                                        </span>
                                    `}
                                </td>
                                <td>
                                    <div class="small text-body-secondary fs-13">
                                        ${menu.created_on ? new Date(menu.created_on).toLocaleString('en-GB') : '-'}
                                    </div>
                                    <div class="fs-12 text-nowrap">
                                        Created By : ${menu.creator.name}
                                    </div>
                                </td>
                                <td>
                                    <div class="small text-body-secondary fs-13">
                                        ${menu.updated_on ? new Date(menu.updated_on).toLocaleString('en-GB') : '-'}
                                    </div>
                                    <div class="fs-12 text-nowrap">
                                        ${menu.updated_by ? `Updated By : ${menu.updater.name}` : '-'}
                                    </div>
                                </td>
                            </tr>
                        `;
                    }
                });
            }

            // Append the generated HTML and pagination links
            $('#menu-data').html(rows_lbl);
            $('#pagination-links').html(data.pagination); 
            $('#loader-overlay').hide();
            var can_add = data.can_add;
            var can_edit = data.can_edit;
            var can_delete = data.can_delete;
            var can_view = data.can_view;
            PermissionButtons(can_add,can_edit,can_delete,can_view);
            $('#pagination-links').html(data.pagination);
            if(menu_search_data!=''){
                $('.totalMenus').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalMenus + '</span>');
            }else{
                $('.totalMenus').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalMenus + '</span>');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error fetching menu data:', error);
        }
    });
}
function fetchMenu_hellotoday3(page = 1) {
    let menu_search_data = $('#menu_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');

    $.ajax({
        url: "{{ route('menu.menus') }}", // Ensure this route is correct
        type: "POST",
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            menu_search_data: menu_search_data,
            page: page,
            clicked_menu: clicked_menu,
            clicked_submenu: clicked_submenu
        },
        success: function(data) {
            let rows_lbl = '';
            $('#menu-data').html(''); 
            $('.totalMenus').html(data.totalMenus); 
            var menus = data.menu; 
            var groupedMenus = data.groupedMenus;           
            var menusPaginator = data.menusPaginator; 
            console.log('menus:', menus);
            console.log('menusPaginator:', menusPaginator);
            let currentLabelId = null;           
            if (Object.keys(menusPaginator).length === 0) {
                rows_lbl += `<tr class="text-center fs-12"><td colspan="8" class="text-danger">No Data Available.</td></tr>`;
            } else {
                for (const key in menusPaginator) {
                    if (menusPaginator.hasOwnProperty(key)) {
                        const item = menusPaginator[key];
                        const labelId = item.menu_label_id;
                        const labelName = item.menu_label;
                        const menu = item.menu;

                        if (currentLabelId !== labelId) {
                            currentLabelId = labelId;
                            const menusForLabel = groupedMenus[labelId] || [];
                            const menucounts = menusForLabel.length;
                            rows_lbl += `
                                <tr class="align-middle">
                                    <td colspan="8" class="fs-14 text-uppercase p-1 green_td">
                                        <div class="mx-2 teal-green">
                                            <span class="align-middle">${labelName}</span>
                                            <span class="badge tg-badge text-white fs-10 text-capitalize mt-5p float-end ms-2">${menucounts}</span>
                                            <span class="float-end text-capitalize fs-12 text-dark my-1">Menu<span class="text-lowercase"> (s) : </span></span>
                                            <div class="line_seperator h-100 mx-2 text-body float-end text-opacity-100"></div>
                                            ${menucounts === 0 ? `
                                                <div class="spinner-border text-blue access-spinner my-1 float-end" role="status"></div>
                                                <span class="addAccess display-none">
                                                    <a href="/admin/menus/add/${labelId}" class="btn btn-warning ms-1 btn-sm text-white fs-10 float-end">
                                                        <span class="nav-icon me-1">
                                                            <i class="fa fa-plus fs-14"></i>
                                                        </span>Add Menu (s)
                                                    </a>
                                                </span>
                                            ` : `
                                                <div class="spinner-border text-skyblue access-spinner text-center my-1 float-end" role="status"></div>
                                                <span class="editAccess display-none">
                                                    <a href="/admin/menus/edit/${labelId}" class="btn btn-secondary ms-1 btn-sm text-white fs-10 float-end">
                                                        <span class="nav-icon me-1">
                                                            <i class="fa fa-pencil-square fs-14"></i>
                                                        </span>Edit Menu (s)
                                                    </a>
                                                </span>
                                            `}
                                        </div>
                                    </td>
                                </tr>`;
                            if (menucounts === 0) {
                                rows_lbl += `<tr class="text-center fs-12"><td colspan="8" class="text-danger">No menu(s) found.</td></tr>`;
                            }
                        }
                        if (menu) {
                            rows_lbl += `
                                <tr class="align-middle">
                                    <td class="text-center">
                                        <input class="form-check-input no-radius select-item" type="checkbox" name="menu_ids[]" value="${menu.encrypted_id}">
                                        <label class="form-check-label" for="flexCheckDefault"></label>
                                    </td>
                                    <td class="fs-12">
                                        <div class="">${menu.menu_title}</div>
                                    </td>
                                    <td class="text-nowrap fs-16 text-center text-secondary">
                                        <i class="${menu.menu_icon}"></i>
                                    </td>
                                    <td class="fs-12 text-center">
                                        ${menu.menu_order}
                                    </td>
                                    <td class="text-center">
                                        ${menu.publish_menu === 1 ? `
                                            <span class="nav-icon fs-20">
                                                <i class="fa fa-check text-success"></i>
                                            </span>
                                        ` : `
                                            <span class="nav-icon fs-20">
                                                <i class="fa fa-times text-danger"></i>
                                            </span>
                                        `}
                                    </td>
                                    <td class="text-center">
                                        ${menu.only_admin_menu === 1 ? `
                                            <span class="nav-icon fs-20">
                                                <i class="fa fa-check text-success"></i>
                                            </span>
                                        ` : `
                                            <span class="nav-icon fs-20">
                                                <i class="fa fa-times text-danger"></i>
                                            </span>
                                        `}
                                    </td>
                                    <td>
                                        <div class="small text-body-secondary fs-13">
                                            ${menu.created_on ? new Date(menu.created_on).toLocaleString('en-GB') : '-'}
                                        </div>
                                        <div class="fs-12 text-nowrap">
                                            Created By : ${menu.creator.name}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small text-body-secondary fs-13">
                                            ${menu.updated_on ? new Date(menu.updated_on).toLocaleString('en-GB') : '-'}
                                        </div>
                                        <div class="fs-12 text-nowrap">
                                            ${menu.updated_by ? `Updated By : ${menu.updater.name}` : '-'}
                                        </div>
                                    </td>
                                </tr>
                            `;
                        }
                    }
                }
            }
            $('#menu-data').html(rows_lbl);
            $('#pagination-links').html(data.pagination); 
            $('#loader-overlay').hide();
            var can_add = data.can_add;
            var can_edit = data.can_edit;
            var can_delete = data.can_delete;
            var can_view = data.can_view;
            PermissionButtons(can_add, can_edit, can_delete, can_view);
            $('#pagination-links').html(data.pagination);
            if (menu_search_data != '') {
                $('.totalMenus').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalMenus + '</span>');
            } else {
                $('.totalMenus').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalMenus + '</span>');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error fetching menu data:', error);
        }
    });
}
function fetchMenu_hellotoday4(page = 1) {
    let menu_search_data = $('#menu_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');

    $.ajax({
        url: "{{ route('menu.menus') }}", 
        type: "POST",
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            menu_search_data: menu_search_data,
            page: page,
            clicked_menu: clicked_menu,
            clicked_submenu: clicked_submenu
        },
        success: function(data) {
            let rows_lbl = '';
            $('#menu-data').html(''); 
            $('.totalMenus').html(data.totalMenus); 
            var menus = data.menu; 
            var groupedMenus = data.groupedMenus;           
            var menusPaginator = data.menusPaginator; 
            console.log('menus:', menus);
            console.log('menusPaginator:', menusPaginator);
            
            if (Object.keys(menusPaginator).length === 0) {
                rows_lbl += `<tr class="text-center fs-12"><td colspan="8" class="text-danger">No Data Available.</td></tr>`;
            } else {
                let processedLabels = new Set(); // Track processed labels to avoid duplicates
                
                for (const key in menusPaginator) {
                    if (menusPaginator.hasOwnProperty(key)) {
                        const item = menusPaginator[key];
                        const labelId = item.menu_label_id;
                        const labelName = item.menu_label;
                        const menu = item.menu;

                        // Only add label row if we haven't processed this label yet
                        if (!processedLabels.has(labelId)) {
                            processedLabels.add(labelId);
                            const menusForLabel = groupedMenus[labelId] || [];
                            const menucounts = menusForLabel.length;
                            rows_lbl += `
                                <tr class="align-middle">
                                    <td colspan="8" class="fs-14 text-uppercase p-1 green_td">
                                        <div class="mx-2 teal-green">
                                            <span class="align-middle">${labelName}</span>
                                            <span class="badge tg-badge text-white fs-10 text-capitalize mt-5p float-end ms-2">${menucounts}</span>
                                            <span class="float-end text-capitalize fs-12 text-dark my-1">Menu<span class="text-lowercase"> (s) : </span></span>
                                            <div class="line_seperator h-100 mx-2 text-body float-end text-opacity-100"></div>
                                            ${menucounts === 0 ? `
                                                <div class="spinner-border text-blue access-spinner my-1 float-end" role="status"></div>
                                                <span class="addAccess display-none">
                                                    <a href="/admin/menus/add/${labelId}" class="btn btn-warning ms-1 btn-sm text-white fs-10 float-end">
                                                        <span class="nav-icon me-1">
                                                            <i class="fa fa-plus fs-14"></i>
                                                        </span>Add Menu (s)
                                                    </a>
                                                </span>
                                            ` : `
                                                <div class="spinner-border text-skyblue access-spinner text-center my-1 float-end" role="status"></div>
                                                <span class="editAccess display-none">
                                                    <a href="/admin/menus/edit/${labelId}" class="btn btn-secondary ms-1 btn-sm text-white fs-10 float-end">
                                                        <span class="nav-icon me-1">
                                                            <i class="fa fa-pencil-square fs-14"></i>
                                                        </span>Edit Menu (s)
                                                    </a>
                                                </span>
                                            `}
                                        </div>
                                    </td>
                                </tr>`;
                            if (menucounts === 0) {
                                rows_lbl += `<tr class="text-center fs-12"><td colspan="8" class="text-danger">No menu(s) found.</td></tr>`;
                            }
                        }

                        // Add menu row if it exists
                        if (menu) {
                            rows_lbl += `
                                <tr class="align-middle">
                                    <td class="text-center">
                                        <input class="form-check-input no-radius select-item" type="checkbox" name="menu_ids[]" value="${menu.encrypted_id}">
                                        <label class="form-check-label" for="flexCheckDefault"></label>
                                    </td>
                                    <td class="fs-12">
                                        <div class="">${menu.menu_title}</div>
                                    </td>
                                    <td class="text-nowrap fs-16 text-center text-secondary">
                                        <i class="${menu.menu_icon}"></i>
                                    </td>
                                    <td class="fs-12 text-center">
                                        ${menu.menu_order}
                                    </td>
                                    <td class="text-center">
                                        ${menu.publish_menu === 1 ? `
                                            <span class="nav-icon fs-20">
                                                <i class="fa fa-check text-success"></i>
                                            </span>
                                        ` : `
                                            <span class="nav-icon fs-20">
                                                <i class="fa fa-times text-danger"></i>
                                            </span>
                                        `}
                                    </td>
                                    <td class="text-center">
                                        ${menu.only_admin_menu === 1 ? `
                                            <span class="nav-icon fs-20">
                                                <i class="fa fa-check text-success"></i>
                                            </span>
                                        ` : `
                                            <span class="nav-icon fs-20">
                                                <i class="fa fa-times text-danger"></i>
                                            </span>
                                        `}
                                    </td>
                                    <td>
                                        <div class="small text-body-secondary fs-13">
                                            ${menu.created_on ? new Date(menu.created_on).toLocaleString('en-GB') : '-'}
                                        </div>
                                        <div class="fs-12 text-nowrap">
                                            Created By : ${menu.creator.name}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small text-body-secondary fs-13">
                                            ${menu.updated_on ? new Date(menu.updated_on).toLocaleString('en-GB') : '-'}
                                        </div>
                                        <div class="fs-12 text-nowrap">
                                            ${menu.updated_by ? `Updated By : ${menu.updater.name}` : '-'}
                                        </div>
                                    </td>
                                </tr>
                            `;
                        }
                    }
                }
            }
            
            $('#menu-data').html(rows_lbl);
            $('#pagination-links').html(data.pagination); 
            $('#loader-overlay').hide();
            var can_add = data.can_add;
            var can_edit = data.can_edit;
            var can_delete = data.can_delete;
            var can_view = data.can_view;
            PermissionButtons(can_add, can_edit, can_delete, can_view);
            
            if (menu_search_data != '') {
                $('.totalMenus').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalMenus + '</span>');
            } else {
                $('.totalMenus').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalMenus + '</span>');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error fetching menu data:', error);
        }
    });
}
function fetchMenu_hellotoday5(page = 1) {
    let menu_search_data = $('#menu_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId'); 
    
    $.ajax({
        url: "{{ route('menu.menus') }}",
        type: "POST",
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            menu_search_data: menu_search_data,
            page: page,
            clicked_menu: clicked_menu,
            clicked_submenu: clicked_submenu
        },
        success: function(data) {
            let rows_lbl = '';
            $('#menu-data').html('');
            $('.totalMenus').html(data.totalMenus);
            var groupedMenus = data.groupedMenus;
            var menusPaginator = data.menusPaginator;
            
            console.log('menusPaginator:', menusPaginator);
            
            if (menusPaginator.length === 0) {
                rows_lbl += `No Data Available.`;
            } else {
                // Group results by menu label
                let processedLabels = new Set();
                
                menusPaginator.forEach(item => {
                    const labelId = item.menu_label_id;
                    const labelName = item.menu_label;
                    const menu = item.menu;

                    // Only add label header if we haven't processed it yet
                    if (!processedLabels.has(labelId)) {
                        processedLabels.add(labelId);
                        const menusForLabel = groupedMenus[labelId] || [];
                        const menucounts = menusForLabel.length;
                        
                        rows_lbl += `
                            <div class="menu-label-header">
                                <h3>${labelName}</h3>
                                <span>${menucounts} Menu(s) : 
                                    ${menucounts === 0 ? 
                                        `<i class="fa fa-plus fs-14"></i> Add Menu(s)` : 
                                        `<i class="fa fa-pencil-square fs-14"></i> Edit Menu(s)`}
                                </span>
                            </div>
                        `;
                        
                        if (menucounts === 0) {
                            rows_lbl += `<div class="no-menus">No menus found.</div>`;
                        }
                    }

                    // Add menu details if exists
                    if (menu) {
                        rows_lbl += `
                            <div class="menu-item">
                                <span>${menu.menu_title}</span>
                                <i class="${menu.menu_icon}"></i>
                                <span>Order: ${menu.menu_order}</span>
                                <span>Published: ${menu.publish_menu === 1 ? 
                                    `<i class="fa fa-check text-success"></i>` : 
                                    `<i class="fa fa-times text-danger"></i>`}</span>
                                <span>Admin Only: ${menu.only_admin_menu === 1 ? 
                                    `<i class="fa fa-check text-success"></i>` : 
                                    `<i class="fa fa-times text-danger"></i>`}</span>
                                <span>Created: ${menu.created_on ? 
                                    new Date(menu.created_on).toLocaleString('en-GB') : '-'}</span>
                                <span>Created By: ${menu.creator.name}</span>
                                <span>Updated: ${menu.updated_on ? 
                                    new Date(menu.updated_on).toLocaleString('en-GB') : '-'}</span>
                                ${menu.updated_by ? `<span>Updated By: ${menu.updater.name}</span>` : ''}
                            </div>
                        `;
                    }
                });
            }
            
            $('#menu-data').html(rows_lbl);
            $('#pagination-links').html(data.pagination);
            $('#loader-overlay').hide();
            
            var can_add = data.can_add;
            var can_edit = data.can_edit;
            var can_delete = data.can_delete;
            var can_view = data.can_view;
            PermissionButtons(can_add, can_edit, can_delete, can_view);
        },
        error: function(xhr, status, error) {
            console.error('Error fetching menu data:', error);
        }
    });
}
function fetchMenu_hellotoday6(page = 1) {
    let menu_search_data = $('#menu_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');

    $.ajax({
        url: "{{ route('menu.menus') }}", // Ensure this route is correct
        type: "POST",
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            menu_search_data: menu_search_data,
            page: page,
            clicked_menu: clicked_menu,
            clicked_submenu: clicked_submenu
        },
        success: function(data) {
            let rows_lbl = '';
            $('#menu-data').html(''); 
            $('.totalMenus').html(data.totalMenus); 
            var menus = data.menu; 
            var groupedMenus = data.groupedMenus;           
            var menusPaginator = data.menusPaginator; 
            console.log('menus:', menus);
            console.log('menusPaginator:', menusPaginator);
            console.log('groupedMenus:', groupedMenus);
            
            if (Object.keys(menusPaginator).length === 0) {
                rows_lbl += `<tr class="text-center fs-12"><td colspan="8" class="text-danger">No Data Available.</td></tr>`;
            } else {
                let processedLabels = new Set(); // Track processed labels to avoid duplicates
                
                for (const key in menusPaginator) {
                    if (menusPaginator.hasOwnProperty(key)) {
                        const item = menusPaginator[key];
                        const labelId = item.menu_label_id;
                        const labelName = item.menu_label;
                        const menu = item.menu;

                        // Determine if this label should be displayed based on search
                        const menusForLabel = groupedMenus[labelId] || [];
                        const menucounts = menusForLabel.length;

                        // Skip this label if it has no menus and we're searching
                        if (menu_search_data && menucounts === 0) {
                            continue;
                        }

                        // Only add label row if we haven't processed this label yet
                        if (!processedLabels.has(labelId)) {
                            processedLabels.add(labelId);
                            rows_lbl += `
                                <tr class="align-middle">
                                    <td colspan="8" class="fs-14 text-uppercase p-1 green_td">
                                        <div class="mx-2 teal-green">
                                            <span class="align-middle">${labelName}</span>
                                            <span class="badge tg-badge text-white fs-10 text-capitalize mt-5p float-end ms-2">${menucounts}</span>
                                            <span class="float-end text-capitalize fs-12 text-dark my-1">Menu<span class="text-lowercase"> (s) : </span></span>
                                            <div class="line_seperator h-100 mx-2 text-body float-end text-opacity-100"></div>
                                            ${menucounts === 0 ? `
                                                <div class="spinner-border text-blue access-spinner my-1 float-end" role="status"></div>
                                                <span class="addAccess display-none">
                                                    <a href="/admin/menus/add/${labelId}" class="btn btn-warning ms-1 btn-sm text-white fs-10 float-end">
                                                        <span class="nav-icon me-1">
                                                            <i class="fa fa-plus fs-14"></i>
                                                        </span>Add Menu (s)
                                                    </a>
                                                </span>
                                            ` : `
                                                <div class="spinner-border text-skyblue access-spinner text-center my-1 float-end" role="status"></div>
                                                <span class="editAccess display-none">
                                                    <a href="/admin/menus/edit/${labelId}" class="btn btn-secondary ms-1 btn-sm text-white fs-10 float-end">
                                                        <span class="nav-icon me-1">
                                                            <i class="fa fa-pencil-square fs-14"></i>
                                                        </span>Edit Menu (s)
                                                    </a>
                                                </span>
                                            `}
                                        </div>
                                    </td>
                                </tr>`;
                            if (menucounts === 0) {
                                rows_lbl += `<tr class="text-center fs-12"><td colspan="8" class="text-danger">No menu(s) found.</td></tr>`;
                            }
                        }

                        // Add menu row if it exists
                        if (menu) {
                            rows_lbl += `
                                <tr class="align-middle">
                                    <td class="text-center">
                                        <input class="form-check-input no-radius select-item" type="checkbox" name="menu_ids[]" value="${menu.encrypted_id}">
                                        <label class="form-check-label" for="flexCheckDefault"></label>
                                    </td>
                                    <td class="fs-12">
                                        <div class="">${menu.menu_title}</div>
                                    </td>
                                    <td class="text-nowrap fs-16 text-center text-secondary">
                                        <i class="${menu.menu_icon}"></i>
                                    </td>
                                    <td class="fs-12 text-center">
                                        ${menu.menu_order}
                                    </td>
                                    <td class="text-center">
                                        ${menu.publish_menu === 1 ? `
                                            <span class="nav-icon fs-20">
                                                <i class="fa fa-check text-success"></i>
                                            </span>
                                        ` : `
                                            <span class="nav-icon fs-20">
                                                <i class="fa fa-times text-danger"></i>
                                            </span>
                                        `}
                                    </td>
                                    <td class="text-center">
                                        ${menu.only_admin_menu === 1 ? `
                                            <span class="nav-icon fs-20">
                                                <i class="fa fa-check text-success"></i>
                                            </span>
                                        ` : `
                                            <span class="nav-icon fs-20">
                                                <i class="fa fa-times text-danger"></i>
                                            </span>
                                        `}
                                    </td>
                                    <td>
                                        <div class="small text-body-secondary fs-13">
                                            ${menu.created_on ? new Date(menu.created_on).toLocaleString('en-GB') : '-'}
                                        </div>
                                        <div class="fs-12 text-nowrap">
                                            Created By : ${menu.creator.name}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small text-body-secondary fs-13">
                                            ${menu.updated_on ? new Date(menu.updated_on).toLocaleString('en-GB') : '-'}
                                        </div>
                                        <div class="fs-12 text-nowrap">
                                            ${menu.updated_by ? `Updated By : ${menu.updater.name}` : '-'}
                                        </div>
                                    </td>
                                </tr>
                            `;
                        }
                    }
                }
            }
            
            $('#menu-data').html(rows_lbl);
            $('#pagination-links').html(data.pagination); 
            $('#loader-overlay').hide();
            var can_add = data.can_add;
            var can_edit = data.can_edit;
            var can_delete = data.can_delete;
            var can_view = data.can_view;
            PermissionButtons(can_add, can_edit, can_delete, can_view);
            
            if (menu_search_data != '') {
                $('.totalMenus').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalMenus + '</span>');
            } else {
                $('.totalMenus').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalMenus + '</span>');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error fetching menu data:', error);
        }
    });
}
function fetchMenu_hellotoday7(page = 1) {
    let menu_search_data = $('#menu_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');

    $.ajax({
        url: "{{ route('menu.menus') }}", // Ensure this route is correct
        type: "POST",
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            menu_search_data: menu_search_data,
            page: page,
            clicked_menu: clicked_menu,
            clicked_submenu: clicked_submenu
        },
        success: function(data) {
            let rows_lbl = '';
            $('#menu-data').html(''); 
            $('.totalMenus').html(data.totalMenus); 
            var menus = data.menu; 
            var groupedMenus = data.groupedMenus;           
            var menusPaginator = data.menusPaginator; 
            console.log('Page:', page);
            console.log('Total Menus:', data.totalMenus);
            console.log('menusPaginator:', menusPaginator);
            console.log('groupedMenus:', groupedMenus);
            console.log('Pagination Data:', data.pagination);
            
            if (Object.keys(menusPaginator).length === 0) {
                rows_lbl += `<tr class="text-center fs-12"><td colspan="8" class="text-danger">No Data Available.</td></tr>`;
            } else {
                let processedLabels = new Set(); // Track processed labels to avoid duplicates
                
                for (const key in menusPaginator) {
                    if (menusPaginator.hasOwnProperty(key)) {
                        const item = menusPaginator[key];
                        const labelId = item.menu_label_id;
                        const labelName = item.menu_label;
                        const menu = item.menu;

                        // Determine if this label should be displayed based on search
                        const menusForLabel = groupedMenus[labelId] || [];
                        const menucounts = menusForLabel.length;

                        // Skip this label if it has no menus and we're searching
                        if (menu_search_data && menucounts === 0) {
                            continue;
                        }

                        // Only add label row if we haven't processed this label yet
                        if (!processedLabels.has(labelId)) {
                            processedLabels.add(labelId);
                            rows_lbl += `
                                <tr class="align-middle">
                                    <td colspan="8" class="fs-14 text-uppercase p-1 green_td">
                                        <div class="mx-2 teal-green">
                                            <span class="align-middle">${labelName}</span>
                                            <span class="badge tg-badge text-white fs-10 text-capitalize mt-5p float-end ms-2">${menucounts}</span>
                                            <span class="float-end text-capitalize fs-12 text-dark my-1">Menu<span class="text-lowercase"> (s) : </span></span>
                                            <div class="line_seperator h-100 mx-2 text-body float-end text-opacity-100"></div>
                                            ${menucounts === 0 ? `
                                                <div class="spinner-border text-blue access-spinner my-1 float-end" role="status"></div>
                                                <span class="addAccess display-none">
                                                    <a href="/admin/menus/add/${labelId}" class="btn btn-warning ms-1 btn-sm text-white fs-10 float-end">
                                                        <span class="nav-icon me-1">
                                                            <i class="fa fa-plus fs-14"></i>
                                                        </span>Add Menu (s)
                                                    </a>
                                                </span>
                                            ` : `
                                                <div class="spinner-border text-skyblue access-spinner text-center my-1 float-end" role="status"></div>
                                                <span class="editAccess display-none">
                                                    <a href="/admin/menus/edit/${labelId}" class="btn btn-secondary ms-1 btn-sm text-white fs-10 float-end">
                                                        <span class="nav-icon me-1">
                                                            <i class="fa fa-pencil-square fs-14"></i>
                                                        </span>Edit Menu (s)
                                                    </a>
                                                </span>
                                            `}
                                        </div>
                                    </td>
                                </tr>`;
                            if (menucounts === 0) {
                                rows_lbl += `<tr class="text-center fs-12"><td colspan="8" class="text-danger">No menu(s) found.</td></tr>`;
                            }
                        }

                        // Add menu row if it exists
                        if (menu) {
                            rows_lbl += `
                                <tr class="align-middle">
                                    <td class="text-center">
                                        <input class="form-check-input no-radius select-item" type="checkbox" name="menu_ids[]" value="${menu.encrypted_id}">
                                        <label class="form-check-label" for="flexCheckDefault"></label>
                                    </td>
                                    <td class="fs-12">
                                        <div class="">${menu.menu_title}</div>
                                    </td>
                                    <td class="text-nowrap fs-16 text-center text-secondary">
                                        <i class="${menu.menu_icon}"></i>
                                    </td>
                                    <td class="fs-12 text-center">
                                        ${menu.menu_order}
                                    </td>
                                    <td class="text-center">
                                        ${menu.publish_menu === 1 ? `
                                            <span class="nav-icon fs-20">
                                                <i class="fa fa-check text-success"></i>
                                            </span>
                                        ` : `
                                            <span class="nav-icon fs-20">
                                                <i class="fa fa-times text-danger"></i>
                                            </span>
                                        `}
                                    </td>
                                    <td class="text-center">
                                        ${menu.only_admin_menu === 1 ? `
                                            <span class="nav-icon fs-20">
                                                <i class="fa fa-check text-success"></i>
                                            </span>
                                        ` : `
                                            <span class="nav-icon fs-20">
                                                <i class="fa fa-times text-danger"></i>
                                            </span>
                                        `}
                                    </td>
                                    <td>
                                        <div class="small text-body-secondary fs-13">
                                            ${menu.created_on ? new Date(menu.created_on).toLocaleString('en-GB') : '-'}
                                        </div>
                                        <div class="fs-12 text-nowrap">
                                            Created By : ${menu.creator.name}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small text-body-secondary fs-13">
                                            ${menu.updated_on ? new Date(menu.updated_on).toLocaleString('en-GB') : '-'}
                                        </div>
                                        <div class="fs-12 text-nowrap">
                                            ${menu.updated_by ? `Updated By : ${menu.updater.name}` : '-'}
                                        </div>
                                    </td>
                                </tr>
                            `;
                        }
                    }
                }
            }
            
            $('#menu-data').html(rows_lbl);
            $('#pagination-links').html(data.pagination); 
            $('#loader-overlay').hide();
            var can_add = data.can_add;
            var can_edit = data.can_edit;
            var can_delete = data.can_delete;
            var can_view = data.can_view;
            PermissionButtons(can_add, can_edit, can_delete, can_view);
            
            if (menu_search_data != '') {
                $('.totalMenus').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalMenus + '</span>');
            } else {
                $('.totalMenus').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalMenus + '</span>');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error fetching menu data:', error);
        }
    });
}
function fetchMenu(page = 1) {
    /*let menu_search_data = $('#menu_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');

    $.ajax({
        url: "{{ route('menu.menus') }}",
        type: "POST",
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            menu_search_data: menu_search_data,
            page: page,
            clicked_menu: clicked_menu,
            clicked_submenu: clicked_submenu
        },
        success: function(data) {
            let rows_lbl = '';
            $('#menu-data').html('');
            $('.totalMenus').html(data.totalMenus);

            var groupedMenus = data.groupedMenus;
            var menusPaginator = data.menusPaginator;

            if (Object.keys(menusPaginator).length === 0) {
                rows_lbl += `<tr class="text-center fs-12"><td colspan="8" class="text-danger">No Data Available.</td></tr>`;
            } else {
                let processedLabels = new Set();

                for (const key in menusPaginator) {
                    if (menusPaginator.hasOwnProperty(key)) {
                        const item = menusPaginator[key];
                        const labelId = item.menu_label_id;
                        const labelName = item.menu_label;
                        const menu = item.menu;

                        if (!processedLabels.has(labelId)) {
                            processedLabels.add(labelId);
                            const menusForLabel = groupedMenus[labelId] || [];
                            const menucounts = menusForLabel.length;

                            if (menu_search_data && menucounts === 0) continue;

                            rows_lbl += `
                                <tr class="align-middle">
                                    <td colspan="8" class="fs-14 text-uppercase p-1 green_td">
                                        <div class="mx-2 teal-green">
                                            <span class="align-middle">${labelName}</span>
                                            <span class="badge tg-badge text-white fs-10 text-capitalize mt-5p float-end ms-2">${menucounts}</span>
                                            <span class="float-end text-capitalize fs-12 text-dark my-1">Menu<span class="text-lowercase"> (s) : </span></span>
                                            <div class="line_seperator h-100 mx-2 text-body float-end text-opacity-100"></div>
                                            ${menucounts === 0 ? `
                                                <div class="spinner-border text-blue access-spinner my-1 float-end" role="status"></div>
                                                <span class="addAccess display-none">
                                                    <a href="/admin/menus/add/${labelId}" class="btn btn-warning ms-1 btn-sm text-white fs-10 float-end">
                                                        <span class="nav-icon me-1"><i class="fa fa-plus fs-14"></i></span>Add Menu (s)
                                                    </a>
                                                </span>
                                            ` : `
                                                <div class="spinner-border text-skyblue access-spinner text-center my-1 float-end" role="status"></div>
                                                <span class="editAccess display-none">
                                                    <a href="/admin/menus/edit/${labelId}" class="btn btn-secondary ms-1 btn-sm text-white fs-10 float-end">
                                                        <span class="nav-icon me-1"><i class="fa fa-pencil-square fs-14"></i></span>Edit Menu (s)
                                                    </a>
                                                </span>
                                            `}
                                        </div>
                                    </td>
                                </tr>`;
                            if (menucounts === 0) {
                                rows_lbl += `<tr class="text-center fs-12"><td colspan="8" class="text-danger">No Menus Found</td></tr>`;
                            }
                        }

                        if (menu) {
                            rows_lbl += `
                                <tr class="align-middle">
                                    <td class="text-center">
                                        <input class="form-check-input no-radius select-item" type="checkbox" name="menu_ids[]" value="${menu.encrypted_id}">
                                        <label class="form-check-label" for="flexCheckDefault"></label>
                                    </td>
                                    <td class="fs-12"><div class="">${menu.menu_title}</div></td>
                                    <td class="text-nowrap fs-16 text-center text-secondary"><i class="${menu.menu_icon}"></i></td>
                                    <td class="fs-12 text-center">${menu.menu_order}</td>
                                    <td class="text-center">
                                        ${menu.publish_menu === 1 ? `<span class="nav-icon fs-20"><i class="fa fa-check text-success"></i></span>` : `<span class="nav-icon fs-20"><i class="fa fa-times text-danger"></i></span>`}
                                    </td>
                                    <td class="text-center">
                                        ${menu.only_admin_menu === 1 ? `<span class="nav-icon fs-20"><i class="fa fa-check text-success"></i></span>` : `<span class="nav-icon fs-20"><i class="fa fa-times text-danger"></i></span>`}
                                    </td>
                                    <td>
                                        <div class="small text-body-secondary fs-13">${menu.created_on ? new Date(menu.created_on).toLocaleString('en-GB') : '-'}</div>
                                        <div class="fs-12 text-nowrap">Created By : ${menu.created_by}</div>
                                    </td>
                                    <td>
                                        <div class="small text-body-secondary fs-13">${menu.updated_on ? new Date(menu.updated_on).toLocaleString('en-GB') : '-'}</div>
                                        <div class="fs-12 text-nowrap">${menu.updated_by ? `Updated By : ${menu.updated_by}` : '-'}</div>
                                    </td>
                                </tr>`;
                        }
                    }
                }
            }

            $('#menu-data').html(rows_lbl);
            $('#pagination-links').html(data.pagination);
            $('#loader-overlay').hide();

            var can_add = data.can_add;
            var can_edit = data.can_edit;
            var can_delete = data.can_delete;
            var can_view = data.can_view;
            PermissionButtons(can_add, can_edit, can_delete, can_view);

            if (menu_search_data !== '') {
                $('.totalMenus').html(`Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">${data.totalMenus}</span>`);
            } else {
                $('.totalMenus').html(`Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">${data.totalMenus}</span>`);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error fetching menu data:', error);
        }
    });*/
    
    let menu_search_data = $('#menu_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');

    $.ajax({
        url: "{{ route('menu.menus') }}",
        type: "POST",
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            menu_search_data: menu_search_data,
            page: page,
            clicked_menu: clicked_menu,
            clicked_submenu: clicked_submenu
        },
        success: function(data) {
            let rows_lbl = '';
            $('#menu-data').html('');
            $('.totalMenus').html(data.totalMenus);

            var groupedMenus = data.groupedMenus;
            var menusPaginator = data.menusPaginator || [];
            var allMenulabels = data.allMenulabels;

            console.log('Page:', page);
            console.log('Total Menus:', data.totalMenus);
            console.log('menusPaginator:', menusPaginator);
            console.log('groupedMenus:', groupedMenus);
            console.log('allMenulabels:', allMenulabels);

            if (menusPaginator.length === 0) {
                rows_lbl += `<tr class="text-center fs-12"><td colspan="8" class="text-danger">${menu_search_data ? 'No Matching Data Found' : 'No Data Available'}</td></tr>`;
            } else {
                let processedLabels = new Set();

                menusPaginator.forEach(item => {
                    const labelId = item.menu_label_id;
                    const labelName = item.menu_label || allMenulabels[labelId] || `Label ${labelId}`;
                    const menu = item.menu;

                    if (!processedLabels.has(labelId)) {
                        processedLabels.add(labelId);
                        const menusForLabel = groupedMenus[labelId] || [];
                        const menucounts = menusForLabel.length;

                        rows_lbl += `
                            <tr class="align-middle">
                                <td colspan="8" class="fs-14 text-uppercase p-1 green_td">
                                    <div class="mx-2 teal-green">
                                        <span class="align-middle">${labelName}</span>
                                        <span class="badge tg-badge text-white fs-10 text-capitalize mt-5p float-end ms-2">${menucounts}</span>
                                        <span class="float-end text-capitalize fs-12 text-dark my-1">Menu<span class="text-lowercase"> (s) : </span></span>
                                        <div class="line_seperator h-100 mx-2 text-body float-end text-opacity-100"></div>
                                        ${menucounts === 0 ? `
                                            <div class="spinner-border text-blue access-spinner my-1 float-end" role="status"></div>
                                            <span class="addAccess display-none">
                                                <a href="/admin/menus/add/${labelId}" class="btn btn-warning ms-1 btn-sm text-white fs-10 float-end">
                                                    <span class="nav-icon me-1"><i class="fa fa-plus fs-14"></i></span>Add Menu (s)
                                                </a>
                                            </span>
                                        ` : `
                                            <div class="spinner-border text-skyblue access-spinner text-center my-1 float-end" role="status"></div>
                                            <span class="editAccess display-none">
                                                <a href="/admin/menus/edit/${labelId}" class="btn btn-secondary ms-1 btn-sm text-white fs-10 float-end">
                                                    <span class="nav-icon me-1"><i class="fa fa-pencil-square fs-14"></i></span>Edit Menu (s)
                                                </a>
                                            </span>
                                        `}
                                    </div>
                                </td>
                            </tr>`;
                        if (menucounts === 0) {
                            rows_lbl += `<tr class="text-center fs-12"><td colspan="8" class="text-danger">No Menus Found</td></tr>`;
                        }
                    }

                    if (menu) {
                        rows_lbl += `
                            <tr class="align-middle">
                                <td class="text-center">
                                    <input class="form-check-input no-radius select-item" type="checkbox" name="menu_ids[]" value="${menu.encrypted_id}">
                                    <label class="form-check-label" for="flexCheckDefault"></label>
                                </td>
                                <td class="fs-12"><div class="">${menu.menu_title}</div></td>
                                <td class="text-nowrap fs-16 text-center text-secondary"><i class="${menu.menu_icon}"></i></td>
                                <td class="fs-12 text-center">${menu.menu_order}</td>
                                <td class="text-center">
                                    ${menu.publish_menu === 1 ? `<span class="nav-icon fs-20"><i class="fa fa-check text-success"></i></span>` : `<span class="nav-icon fs-20"><i class="fa fa-times text-danger"></i></span>`}
                                </td>
                                <td class="text-center">
                                    ${menu.only_admin_menu === 1 ? `<span class="nav-icon fs-20"><i class="fa fa-check text-success"></i></span>` : `<span class="nav-icon fs-20"><i class="fa fa-times text-danger"></i></span>`}
                                </td>
                                <td>
                                    <div class="small text-body-secondary fs-13">${menu.created_on ? new Date(menu.created_on).toLocaleString('en-GB') : '-'}</div>
                                    <div class="fs-12 text-nowrap">Created By : ${menu.creator.name}</div>
                                </td>
                                <td>
                                    <div class="small text-body-secondary fs-13">${menu.updated_on ? new Date(menu.updated_on).toLocaleString('en-GB') : '-'}</div>
                                    <div class="fs-12 text-nowrap">${menu.updated_by ? `Updated By : ${menu.updater.name}` : '-'}</div>
                                </td>
                            </tr>`;
                    }
                });
            }

            $('#menu-data').html(rows_lbl);
            $('#pagination-links').html(data.pagination);
            $('#loader-overlay').hide();

            var can_add = data.can_add;
            var can_edit = data.can_edit;
            var can_delete = data.can_delete;
            var can_view = data.can_view;
            PermissionButtons(can_add, can_edit, can_delete, can_view);

            if (menu_search_data !== '') {
                $('.totalMenus').html(`Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">${data.totalMenus}</span>`);
            } else {
                $('.totalMenus').html(`Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">${data.totalMenus}</span>`);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error fetching menu data:', error);
        }
    });
}
$('#deleteSelectedMenus').on('click', function(event) {
    let selected = $('input[name="menu_ids[]"]:checked').length;
    if (selected === 0) {
        alert('Please select at least one checkbox to delete the data.');
        event.preventDefault();
    } else {
        if (confirm('Are you sure you want to delete the selected menu(s)?')) {
            $('#deleteMenuForm').submit();
        }else{
            event.preventDefault();
        }
    }
});
/* ------------------------------  S U B M E N U (S) ------------------------------ */
var i1 = 1;
var j1 = 2;
var submenu_countersInitialized = false;

function submenu_initializeCounters(mode) {
    if (mode === 'edit') {
        i1 = {{ $submenuEditCount }};
        j1 = {{ $submenuEditCount }} + 1;
    }
    submenu_countersInitialized = true;
}
function addNewRow_Submenu(mode){
    if (!submenu_countersInitialized) {
        submenu_initializeCounters(mode);
    }

    $('#addr'+i1).html('<li class="row ui-state-default move-cursor m-0 mb-2 flex_nowrap radius-5" ><div class="col-1"><input class="form-check-input no-radius select-item" type="checkbox" name="delSubMenu"><label class="form-check-label"></label><span class="position fs-14 p-0">'+j1+'</span><input type="hidden" name="sub_menu_old_order[]" id="sub_menu_old_order_'+i1+'" value="'+j+'"/><input type="hidden" name="sub_menu_order[]" id="sub_menu_order_'+i1+'" value="'+j+'"/><input type="hidden" name="sub_menu_sequence['+i1+']" class="sub_menu_sequence" value="'+j+'" /></div><div class="col-3"><input type="text" class="form-control fs-14" id="sub_menu_title_'+i1+'" name="sub_menu_title['+i1+']" placeholder="Submenu Title" /></div><div class="col-2"><select class="form-select select2" name="sub_menu_icon['+i1+']" id="sub_menu_icon_'+i1+'"><option value="" style="text-transform: capitalize!important;">Select Icon</option><option value="fa fa-glass">&#xf000; &nbsp;&nbsp;&nbsp; fa-glass</option><option value="fa fa-music">&#xf001; &nbsp;&nbsp;&nbsp; fa-music</option><option value="fa fa-search">&#xf002; &nbsp;&nbsp;&nbsp; fa-search</option><option value="fa fa-envelope">&#xf003; &nbsp;&nbsp;&nbsp; fa-envelope</option><option value="fa fa-heart">&#xf004; &nbsp;&nbsp;&nbsp; fa-heart</option><option value="fa fa-star">&#xf005; &nbsp;&nbsp;&nbsp; fa-star</option><option value="fa fa-user">&#xf007; &nbsp;&nbsp;&nbsp; fa-user</option><option value="fa fa-film">&#xf008; &nbsp;&nbsp;&nbsp; fa-film</option><option value="fa fa-th-large">&#xf009; &nbsp;&nbsp;&nbsp; fa-th-large</option><option value="fa fa-th">&#xf00a; &nbsp;&nbsp;&nbsp; fa-th</option><option value="fa fa-th-list">&#xf00b; &nbsp;&nbsp;&nbsp; fa-th-list</option><option value="fa fa-check">&#xf00c; &nbsp;&nbsp;&nbsp; fa-check</option><option value="fa fa-times">&#xf00d; &nbsp;&nbsp;&nbsp; fa-times</option><option value="fa fa-search-plus">&#xf00e; &nbsp;&nbsp;&nbsp; fa-search-plus</option><option value="fa fa-search-minus">&#xf010; &nbsp;&nbsp;&nbsp; fa-search-minus</option><option value="fa fa-power-off">&#xf011; &nbsp;&nbsp;&nbsp; fa-power-off</option><option value="fa fa-signal">&#xf012; &nbsp;&nbsp;&nbsp; fa-signal</option><option value="fa fa-cog">&#xf013; &nbsp;&nbsp;&nbsp; fa-cog</option><option value="fa fa-home">&#xf015; &nbsp;&nbsp;&nbsp; fa-home</option><option value="fa fa-file">&#xf016; &nbsp;&nbsp;&nbsp; fa-file</option><option value="fa fa-clock">&#xf017; &nbsp;&nbsp;&nbsp; fa-clock</option><option value="fa fa-road">&#xf018; &nbsp;&nbsp;&nbsp; fa-road</option><option value="fa fa-download">&#xf019; &nbsp;&nbsp;&nbsp; fa-download</option><option value="fa fa-arrow-circle-o-down">&#xf01a; &nbsp;&nbsp;&nbsp; fa-arrow-circle-o-down</option><option value="fa fa-arrow-circle-o-up">&#xf01b; &nbsp;&nbsp;&nbsp; fa-arrow-circle-o-up</option><option value="fa fa-inbox">&#xf01c; &nbsp;&nbsp;&nbsp; fa-inbox</option><option value="fa fa-play-circle">&#xf01d; &nbsp;&nbsp;&nbsp; fa-play-circle</option><option value="fa fa-repeat">&#xf01e; &nbsp;&nbsp;&nbsp; fa-repeat</option><option value="fa fa-refresh">&#xf021; &nbsp;&nbsp;&nbsp; fa-refresh</option><option value="fa fa-list-alt">&#xf022; &nbsp;&nbsp;&nbsp; fa-list-alt</option><option value="fa fa-lock">&#xf023; &nbsp;&nbsp;&nbsp; fa-lock</option><option value="fa fa-flag">&#xf024; &nbsp;&nbsp;&nbsp; fa-flag</option><option value="fa fa-headphones">&#xf025; &nbsp;&nbsp;&nbsp; fa-headphones</option><option value="fa fa-volume-off">&#xf026; &nbsp;&nbsp;&nbsp; fa-volume-off</option><option value="fa fa-volume-down">&#xf027; &nbsp;&nbsp;&nbsp; fa-volume-down</option><option value="fa fa-volume-up">&#xf028; &nbsp;&nbsp;&nbsp; fa-volume-up</option><option value="fa fa-qrcode">&#xf029; &nbsp;&nbsp;&nbsp; fa-qrcode</option><option value="fa fa-barcode">&#xf02a; &nbsp;&nbsp;&nbsp; fa-barcode</option><option value="fa fa-tag">&#xf02b; &nbsp;&nbsp;&nbsp; fa-tag</option><option value="fa fa-tags">&#xf02c; &nbsp;&nbsp;&nbsp; fa-tags</option><option value="fa fa-book">&#xf02d; &nbsp;&nbsp;&nbsp; fa-book</option><option value="fa fa-bookmark">&#xf02e; &nbsp;&nbsp;&nbsp; fa-bookmark</option><option value="fa fa-print">&#xf02f; &nbsp;&nbsp;&nbsp; fa-print</option><option value="fa fa-camera">&#xf030; &nbsp;&nbsp;&nbsp; fa-camera</option><option value="fa fa-font">&#xf031; &nbsp;&nbsp;&nbsp; fa-font</option><option value="fa fa-bold">&#xf032; &nbsp;&nbsp;&nbsp; fa-bold</option><option value="fa fa-italic">&#xf033; &nbsp;&nbsp;&nbsp; fa-italic</option><option value="fa fa-text-height">&#xf034; &nbsp;&nbsp;&nbsp; fa-text-height</option><option value="fa fa-text-width">&#xf035; &nbsp;&nbsp;&nbsp; fa-text-width</option><option value="fa fa-align-left">&#xf036; &nbsp;&nbsp;&nbsp; fa-align-left</option><option value="fa fa-align-center">&#xf037; &nbsp;&nbsp;&nbsp; fa-align-center</option><option value="fa fa-align-right">&#xf038; &nbsp;&nbsp;&nbsp; fa-align-right</option><option value="fa fa-align-justify">&#xf039; &nbsp;&nbsp;&nbsp; fa-align-justify</option><option value="fa fa-list">&#xf03a; &nbsp;&nbsp;&nbsp; fa-list</option><option value="fa fa-outdent">&#xf03b; &nbsp;&nbsp;&nbsp; fa-outdent</option><option value="fa fa-indent">&#xf03c; &nbsp;&nbsp;&nbsp; fa-indent</option><option value="fa fa-video-camera">&#xf03d; &nbsp;&nbsp;&nbsp; fa-video-camera</option><option value="fa fa-picture">&#xf03e; &nbsp;&nbsp;&nbsp; fa-picture</option><option value="fa fa-pencil">&#xf040; &nbsp;&nbsp;&nbsp; fa-pencil</option><option value="fa fa-map-marker">&#xf041; &nbsp;&nbsp;&nbsp; fa-map-marker</option><option value="fa fa-adjust">&#xf042; &nbsp;&nbsp;&nbsp; fa-adjust</option><option value="fa fa-tint">&#xf043; &nbsp;&nbsp;&nbsp; fa-tint</option><option value="fa fa-pencil-square">&#xf044; &nbsp;&nbsp;&nbsp; fa-pencil-square</option><option value="fa fa-share-square">&#xf045; &nbsp;&nbsp;&nbsp; fa-share-square</option><option value="fa fa-check-square">&#xf046; &nbsp;&nbsp;&nbsp; fa-check-square</option><option value="fa fa-arrows">&#xf047; &nbsp;&nbsp;&nbsp; fa-arrows</option><option value="fa fa-step-backward">&#xf048; &nbsp;&nbsp;&nbsp; fa-step-backward</option><option value="fa fa-fast-backward">&#xf049; &nbsp;&nbsp;&nbsp; fa-fast-backward</option><option value="fa fa-backward">&#xf04a; &nbsp;&nbsp;&nbsp; fa-backward</option><option value="fa fa-play">&#xf04b; &nbsp;&nbsp;&nbsp; fa-play</option><option value="fa fa-pause">&#xf04c; &nbsp;&nbsp;&nbsp; fa-pause</option><option value="fa fa-stop">&#xf04d; &nbsp;&nbsp;&nbsp; fa-stop</option><option value="fa fa-forward">&#xf04e; &nbsp;&nbsp;&nbsp; fa-forward</option><option value="fa fa-fast-forward">&#xf050; &nbsp;&nbsp;&nbsp; fa-fast-forward</option><option value="fa fa-step-forward">&#xf051; &nbsp;&nbsp;&nbsp; fa-step-forward</option><option value="fa fa-eject">&#xf052; &nbsp;&nbsp;&nbsp; fa-eject</option><option value="fa fa-chevron-left">&#xf053; &nbsp;&nbsp;&nbsp; fa-chevron-left</option><option value="fa fa-chevron-right">&#xf054; &nbsp;&nbsp;&nbsp; fa-chevron-right</option><option value="fa fa-plus-circle">&#xf055; &nbsp;&nbsp;&nbsp; fa-plus-circle</option><option value="fa fa-minus-circle">&#xf056; &nbsp;&nbsp;&nbsp; fa-minus-circle</option><option value="fa fa-times-circle">&#xf057; &nbsp;&nbsp;&nbsp; fa-times-circle</option><option value="fa fa-check-circle">&#xf058; &nbsp;&nbsp;&nbsp; fa-check-circle</option><option value="fa fa-question-circle">&#xf059; &nbsp;&nbsp;&nbsp; fa-question-circle</option><option value="fa fa-info-circle">&#xf05a; &nbsp;&nbsp;&nbsp; fa-info-circle</option><option value="fa fa-crosshairs">&#xf05b; &nbsp;&nbsp;&nbsp; fa-crosshairs</option><option value="fa fa-times-circle">&#xf05c; &nbsp;&nbsp;&nbsp; fa-times-circle</option><option value="fa fa-check-circle">&#xf05d; &nbsp;&nbsp;&nbsp; fa-check-circle</option><option value="fa fa-ban">&#xf05e; &nbsp;&nbsp;&nbsp; fa-ban</option><option value="fa fa-arrow-left">&#xf060; &nbsp;&nbsp;&nbsp; fa-arrow-left</option><option value="fa fa-arrow-right">&#xf061; &nbsp;&nbsp;&nbsp; fa-arrow-right</option><option value="fa fa-arrow-up">&#xf062; &nbsp;&nbsp;&nbsp; fa-arrow-up</option><option value="fa fa-arrow-down">&#xf063; &nbsp;&nbsp;&nbsp; fa-arrow-down</option><option value="fa fa-share">&#xf064; &nbsp;&nbsp;&nbsp; fa-share</option><option value="fa fa-expand">&#xf065; &nbsp;&nbsp;&nbsp; fa-expand</option><option value="fa fa-compress">&#xf066; &nbsp;&nbsp;&nbsp; fa-compress</option><option value="fa fa-plus">&#xf067; &nbsp;&nbsp;&nbsp; fa-plus</option><option value="fa fa-minus">&#xf068; &nbsp;&nbsp;&nbsp; fa-minus</option><option value="fa fa-asterisk">&#xf069; &nbsp;&nbsp;&nbsp; fa-asterisk</option><option value="fa fa-exclamation-circle">&#xf06a; &nbsp;&nbsp;&nbsp; fa-exclamation-circle</option><option value="fa fa-gift">&#xf06b; &nbsp;&nbsp;&nbsp; fa-gift</option><option value="fa fa-leaf">&#xf06c; &nbsp;&nbsp;&nbsp; fa-leaf</option><option value="fa fa-fire">&#xf06d; &nbsp;&nbsp;&nbsp; fa-fire</option><option value="fa fa-eye">&#xf06e; &nbsp;&nbsp;&nbsp; fa-eye</option><option value="fa fa-eye-slash">&#xf070; &nbsp;&nbsp;&nbsp; fa-eye-slash</option><option value="fa fa-exclamation-triangle">&#xf071; &nbsp;&nbsp;&nbsp; fa-exclamation-triangle</option><option value="fa fa-plane">&#xf072; &nbsp;&nbsp;&nbsp; fa-plane</option><option value="fa fa-calendar">&#xf073; &nbsp;&nbsp;&nbsp; fa-calendar</option><option value="fa fa-random">&#xf074; &nbsp;&nbsp;&nbsp; fa-random</option><option value="fa fa-comment">&#xf075; &nbsp;&nbsp;&nbsp; fa-comment</option><option value="fa fa-magnet">&#xf076; &nbsp;&nbsp;&nbsp; fa-magnet</option><option value="fa fa-chevron-up">&#xf077; &nbsp;&nbsp;&nbsp; fa-chevron-up</option><option value="fa fa-chevron-down">&#xf078; &nbsp;&nbsp;&nbsp; fa-chevron-down</option><option value="fa fa-retweet">&#xf079; &nbsp;&nbsp;&nbsp; fa-retweet</option><option value="fa fa-shopping-cart">&#xf07a; &nbsp;&nbsp;&nbsp; fa-shopping-cart</option><option value="fa fa-folder">&#xf07b; &nbsp;&nbsp;&nbsp; fa-folder</option><option value="fa fa-folder-open">&#xf07c; &nbsp;&nbsp;&nbsp; fa-folder-open</option><option value="fa fa-arrows-v">&#xf07d; &nbsp;&nbsp;&nbsp; fa-arrows-v</option><option value="fa fa-arrows-h">&#xf07e; &nbsp;&nbsp;&nbsp; fa-arrows-h</option><option value="fa fa-bar-chart">&#xf080; &nbsp;&nbsp;&nbsp; fa-bar-chart</option><option value="fa fa-twitter-square">&#xf081; &nbsp;&nbsp;&nbsp; fa-twitter-square</option><option value="fa fa-facebook-square">&#xf082; &nbsp;&nbsp;&nbsp; fa-facebook-square</option><option value="fa fa-camera-retro">&#xf083; &nbsp;&nbsp;&nbsp; fa-camera-retro</option><option value="fa fa-key">&#xf084; &nbsp;&nbsp;&nbsp; fa-key</option><option value="fa fa-cogs">&#xf085; &nbsp;&nbsp;&nbsp; fa-cogs</option><option value="fa fa-comments">&#xf086; &nbsp;&nbsp;&nbsp;fa-comments </option><option value="fa fa-thumbs-o-up">&#xf087; &nbsp;&nbsp;&nbsp; fa-thumbs-o-up</option><option value="fa fa-thumbs-o-down">&#xf088; &nbsp;&nbsp;&nbsp; fa-thumbs-o-down</option><option value="fa fa-star-half">&#xf089; &nbsp;&nbsp;&nbsp; fa-star-half</option><option value="fa fa-heart">&#xf08a; &nbsp;&nbsp;&nbsp; fa-heart</option><option value="fa fa-sign-out">&#xf08b; &nbsp;&nbsp;&nbsp; fa-sign-out</option><option value="fa fa-linkedin-square">&#xf08c; &nbsp;&nbsp;&nbsp; fa-linkedin-square</option><option value="fa fa-thumb-tack">&#xf08d; &nbsp;&nbsp;&nbsp; fa-thumb-tack</option><option value="fa fa-external-link">&#xf08e; &nbsp;&nbsp;&nbsp; fa-external-link</option><option value="fa fa-sign-in">&#xf090; &nbsp;&nbsp;&nbsp; fa-sign-in</option><option value="fa fa-trophy">&#xf091; &nbsp;&nbsp;&nbsp; fa-trophy</option><option value="fa fa-github-square">&#xf092; &nbsp;&nbsp;&nbsp; fa-github-square</option><option value="fa fa-upload">&#xf093; &nbsp;&nbsp;&nbsp; fa-upload</option><option value="fa fa-lemon">&#xf094; &nbsp;&nbsp;&nbsp; fa-lemon</option><option value="fa fa-phone">&#xf095; &nbsp;&nbsp;&nbsp; fa-phone</option><option value="fa fa-square">&#xf096; &nbsp;&nbsp;&nbsp; fa-square</option><option value="fa fa-bookmark">&#xf097; &nbsp;&nbsp;&nbsp; fa-bookmark</option><option value="fa fa-phone-square">&#xf098; &nbsp;&nbsp;&nbsp; fa-phone-square</option><option value="fa fa-twitter">&#xf099; &nbsp;&nbsp;&nbsp; fa-twitter</option><option value="fa fa-facebook">&#xf09a; &nbsp;&nbsp;&nbsp; fa-facebook</option><option value="fa fa-github">&#xf09b; &nbsp;&nbsp;&nbsp; fa-github</option><option value="fa fa-unlock">&#xf09c; &nbsp;&nbsp;&nbsp; fa-unlock</option><option value="fa fa-credit-card">&#xf09d; &nbsp;&nbsp;&nbsp; fa-credit-card</option><option value="fa fa-rss">&#xf09e; &nbsp;&nbsp;&nbsp; fa-rss</option><option value="fa fa-hdd">&#xf0a0; &nbsp;&nbsp;&nbsp; fa-hdd</option><option value="fa fa-bullhorn">&#xf0a1; &nbsp;&nbsp;&nbsp; fa-bullhorn</option><option value="fa fa-bell">&#xf0f3; &nbsp;&nbsp;&nbsp; fa-bell</option><option value="fa fa-certificate">&#xf0a3; &nbsp;&nbsp;&nbsp; fa-certificate</option><option value="fa fa-hand-o-right">&#xf0a4; &nbsp;&nbsp;&nbsp; fa-hand-o-right</option><option value="fa fa-hand-o-left">&#xf0a5; &nbsp;&nbsp;&nbsp; fa-hand-o-left</option><option value="fa fa-hand-o-up">&#xf0a6; &nbsp;&nbsp;&nbsp; fa-hand-o-up</option><option value="fa fa-hand-o-down">&#xf0a7; &nbsp;&nbsp;&nbsp; fa-hand-o-down</option><option value="fa fa-arrow-circle-left">&#xf0a8; &nbsp;&nbsp;&nbsp; fa-arrow-circle-left</option><option value="fa fa-arrow-circle-right">&#xf0a9; &nbsp;&nbsp;&nbsp; fa-arrow-circle-right</option><option value="fa fa-arrow-circle-up">&#xf0aa; &nbsp;&nbsp;&nbsp; fa-arrow-circle-up</option><option value="fa fa-arrow-circle-down">&#xf0ab; &nbsp;&nbsp;&nbsp; fa-arrow-circle-down</option><option value="fa fa-globe">&#xf0ac; &nbsp;&nbsp;&nbsp; fa-globe</option><option value="fa fa-wrench">&#xf0ad; &nbsp;&nbsp;&nbsp; fa-wrench</option><option value="fa fa-tasks">&#xf0ae; &nbsp;&nbsp;&nbsp; fa-tasks</option><option value="fa fa-filter">&#xf0b0; &nbsp;&nbsp;&nbsp; fa-filter</option><option value="fa fa-briefcase">&#xf0b1; &nbsp;&nbsp;&nbsp;fa-briefcase </option><option value="fa fa-arrows-alt">&#xf0b2; &nbsp;&nbsp;&nbsp; fa-arrows-alt</option><option value="fa fa-users">&#xf0c0; &nbsp;&nbsp;&nbsp; fa-users</option><option value="fa fa-link">&#xf0c1; &nbsp;&nbsp;&nbsp; fa-link</option><option value="fa fa-cloud">&#xf0c2; &nbsp;&nbsp;&nbsp; fa-cloud</option><option value="fa fa-flask">&#xf0c3; &nbsp;&nbsp;&nbsp; fa-flask</option><option value="fa fa-scissors">&#xf0c4; &nbsp;&nbsp;&nbsp; fa-scissors</option><option value="fa fa-files">&#xf0c5; &nbsp;&nbsp;&nbsp; fa-files</option><option value="fa fa-paperclip">&#xf0c6; &nbsp;&nbsp;&nbsp; fa-paperclip</option><option value="fa fa-floppy">&#xf0c7; &nbsp;&nbsp;&nbsp; fa-floppy</option><option value="fa fa-square">&#xf0c8; &nbsp;&nbsp;&nbsp; fa-square</option><option value="fa fa-bars">&#xf0c9; &nbsp;&nbsp;&nbsp; fa-bars</option><option value="fa fa-list-ul">&#xf0ca; &nbsp;&nbsp;&nbsp; fa-list-ul</option><option value="fa fa-list-ol">&#xf0cb; &nbsp;&nbsp;&nbsp; fa-list-ol</option><option value="fa fa-strikethrough">&#xf0cc; &nbsp;&nbsp;&nbsp; fa-strikethrough</option><option value="fa fa-underline">&#xf0cd; &nbsp;&nbsp;&nbsp; fa-underline</option><option value="fa fa-table">&#xf0ce; &nbsp;&nbsp;&nbsp; fa-table</option><option value="fa fa-magic">&#xf0d0; &nbsp;&nbsp;&nbsp; fa-magic</option><option value="fa fa-truck">&#xf0d1; &nbsp;&nbsp;&nbsp; fa-truck</option><option value="fa fa-pinterest">&#xf0d2; &nbsp;&nbsp;&nbsp;fa-pinterest </option><option value="fa fa-pinterest-square">&#xf0d3; &nbsp;&nbsp;&nbsp; fa-pinterest-square</option><option value="fa fa-google-plus-square">&#xf0d4; &nbsp;&nbsp;&nbsp; fa-google-plus-square</option><option value="fa fa-google-plus">&#xf0d5; &nbsp;&nbsp;&nbsp; fa-google-plus</option><option value="fa fa-money">&#xf0d6; &nbsp;&nbsp;&nbsp; fa-money</option><option value="fa fa-caret-down">&#xf0d7; &nbsp;&nbsp;&nbsp; fa-caret-down</option><option value="fa fa-caret-up">&#xf0d8; &nbsp;&nbsp;&nbsp; fa-caret-up</option><option value="fa fa-caret-left">&#xf0d9; &nbsp;&nbsp;&nbsp; fa-caret-left</option><option value="fa fa-caret-right">&#xf0da; &nbsp;&nbsp;&nbsp; fa-caret-right</option><option value="fa fa-columns">&#xf0db; &nbsp;&nbsp;&nbsp; fa-columns</option><option value="fa fa-sort">&#xf0dc; &nbsp;&nbsp;&nbsp; fa-sort</option><option value="fa fa-sort-desc">&#xf0dd; &nbsp;&nbsp;&nbsp; fa-sort-desc</option><option value="fa fa-sort-asc">&#xf0de; &nbsp;&nbsp;&nbsp; fa-sort-asc</option><option value="fa fa-envelope">&#xf0e0; &nbsp;&nbsp;&nbsp; fa-envelope</option><option value="fa fa-linkedin">&#xf0e1; &nbsp;&nbsp;&nbsp; fa-linkedin</option><option value="fa fa-undo">&#xf0e2; &nbsp;&nbsp;&nbsp; fa-undo</option><option value="fa fa-gavel">&#xf0e3; &nbsp;&nbsp;&nbsp; fa-gavel</option><option value="fa fa-tachometer">&#xf0e4; &nbsp;&nbsp;&nbsp; fa-tachometer</option><option value="fa fa-comment">&#xf0e5; &nbsp;&nbsp;&nbsp;fa-comment-o </option><option value="fa fa-comments">&#xf0e6; &nbsp;&nbsp;&nbsp; fa-comments</option><option value="fa fa-bolt">&#xf0e7; &nbsp;&nbsp;&nbsp; fa-bolt</option><option value="fa fa-sitemap">&#xf0e8; &nbsp;&nbsp;&nbsp; fa-sitemap</option><option value="fa fa-umbrella">&#xf0e9; &nbsp;&nbsp;&nbsp; fa-umbrella</option><option value="fa fa-clipboard">&#xf0ea; &nbsp;&nbsp;&nbsp; fa-clipboard</option><option value="fa fa-lightbulb">&#xf0eb; &nbsp;&nbsp;&nbsp; fa-lightbulb</option><option value="fa fa-exchange">&#xf0ec; &nbsp;&nbsp;&nbsp; fa-exchange</option><option value="fa fa-cloud-download">&#xf0ed; &nbsp;&nbsp;&nbsp; fa-cloud-download</option><option value="fa fa-cloud-upload">&#xf0ee; &nbsp;&nbsp;&nbsp; fa-cloud-upload</option><option value="fa fa-user-md">&#xf0f0; &nbsp;&nbsp;&nbsp; fa-user-md</option><option value="fa fa-stethoscope">&#xf0f1; &nbsp;&nbsp;&nbsp; fa-stethoscope</option><option value="fa fa-suitcase">&#xf0f2; &nbsp;&nbsp;&nbsp; fa-suitcase</option><option value="fa fa-bell">&#xf0a2; &nbsp;&nbsp;&nbsp; fa-bell</option><option value="fa fa-coffee">&#xf0f4; &nbsp;&nbsp;&nbsp; fa-coffee</option><option value="fa fa-cutlery">&#xf0f5; &nbsp;&nbsp;&nbsp; fa-cutlery</option><option value="fa fa-file-text">&#xf0f6; &nbsp;&nbsp;&nbsp; fa-file-text</option><option value="fa fa-building">&#xf0f7; &nbsp;&nbsp;&nbsp; fa-building</option><option value="fa fa-hospital">&#xf0f8; &nbsp;&nbsp;&nbsp; fa-hospital</option><option value="fa fa-ambulance">&#xf0f9; &nbsp;&nbsp;&nbsp; fa-ambulance</option><option value="fa fa-medkit">&#xf0fa; &nbsp;&nbsp;&nbsp; fa-medkit</option><option value="fa fa-fighter-jet">&#xf0fb; &nbsp;&nbsp;&nbsp; fa-fighter-jet</option><option value="fa fa-beer">&#xf0fc; &nbsp;&nbsp;&nbsp; fa-beer</option><option value="fa fa-h-square">&#xf0fd; &nbsp;&nbsp;&nbsp; fa-h-square</option><option value="fa fa-plus-square">&#xf0fe; &nbsp;&nbsp;&nbsp; fa-plus-square</option><option value="fa fa-angle-double-left">&#xf100; &nbsp;&nbsp;&nbsp; fa-angle-double-left</option><option value="fa fa-angle-double-right">&#xf101; &nbsp;&nbsp;&nbsp; fa-angle-double-right</option><option value="fa fa-angle-double-up">&#xf102; &nbsp;&nbsp;&nbsp; fa-angle-double-up</option><option value="fa fa-angle-double-down">&#xf103; &nbsp;&nbsp;&nbsp; fa-angle-double-down</option><option value="fa fa-angle-left">&#xf104; &nbsp;&nbsp;&nbsp; fa-angle-left</option><option value="fa fa-angle-right">&#xf105; &nbsp;&nbsp;&nbsp; fa-angle-right</option><option value="fa fa-angle-up">&#xf106; &nbsp;&nbsp;&nbsp; fa-angle-up</option><option value="fa fa-angle-down">&#xf107; &nbsp;&nbsp;&nbsp; fa-angle-down</option><option value="fa fa-desktop">&#xf108; &nbsp;&nbsp;&nbsp; fa-desktop</option><option value="fa fa-laptop">&#xf109; &nbsp;&nbsp;&nbsp; fa-laptop</option><option value="fa fa-tablet">&#xf10a; &nbsp;&nbsp;&nbsp; fa-tablet</option><option value="fa fa-mobile">&#xf10b; &nbsp;&nbsp;&nbsp; fa-mobile</option><option value="fa fa-circle">&#xf10c; &nbsp;&nbsp;&nbsp;fa-circle-o </option><option value="fa fa-quote-left">&#xf10d; &nbsp;&nbsp;&nbsp; fa-quote-left</option><option value="fa fa-quote-right">&#xf10e; &nbsp;&nbsp;&nbsp; fa-quote-right</option><option value="fa fa-spinner">&#xf110; &nbsp;&nbsp;&nbsp; fa-spinner</option><option value="fa fa-circle">&#xf111; &nbsp;&nbsp;&nbsp; fa-circle</option><option value="fa fa-reply">&#xf112; &nbsp;&nbsp;&nbsp; fa-reply</option><option value="fa fa-github-alt">&#xf113; &nbsp;&nbsp;&nbsp; fa-github-alt</option><option value="fa fa-folder">&#xf114; &nbsp;&nbsp;&nbsp; fa-folder</option><option value="fa fa-folder-open">&#xf115; &nbsp;&nbsp;&nbsp; fa-folder-open</option><option value="fa fa-smile">&#xf118; &nbsp;&nbsp;&nbsp; fa-smile</option><option value="fa fa-frown">&#xf119; &nbsp;&nbsp;&nbsp; fa-frown</option><option value="fa fa-meh">&#xf11a; &nbsp;&nbsp;&nbsp; fa-meh</option><option value="fa fa-gamepad">&#xf11b; &nbsp;&nbsp;&nbsp; fa-gamepad</option><option value="fa fa-keyboard">&#xf11c; &nbsp;&nbsp;&nbsp; fa-keyboard</option><option value="fa fa-flag">&#xf11d; &nbsp;&nbsp;&nbsp; fa-flag</option><option value="fa fa-flag-checkered">&#xf11e; &nbsp;&nbsp;&nbsp; fa-flag-checkered</option><option value="fa fa-terminal">&#xf120; &nbsp;&nbsp;&nbsp; fa-terminal</option><option value="fa fa-code">&#xf121; &nbsp;&nbsp;&nbsp; fa-code</option><option value="fa fa-reply-all">&#xf122; &nbsp;&nbsp;&nbsp; fa-reply-all</option><option value="fa fa-location-arrow">&#xf124; &nbsp;&nbsp;&nbsp; fa-location-arrow</option><option value="fa fa-crop">&#xf125; &nbsp;&nbsp;&nbsp; fa-crop</option><option value="fa fa-code-fork">&#xf126; &nbsp;&nbsp;&nbsp; fa-code-fork</option><option value="fa fa-chain-broken">&#xf127; &nbsp;&nbsp;&nbsp; fa-chain-broken</option><option value="fa fa-question">&#xf128; &nbsp;&nbsp;&nbsp; fa-question</option><option value="fa fa-info">&#xf129; &nbsp;&nbsp;&nbsp; fa-info</option><option value="fa fa-exclamation">&#xf12a; &nbsp;&nbsp;&nbsp; fa-exclamation</option><option value="fa fa-superscript">&#xf12b; &nbsp;&nbsp;&nbsp; fa-superscript</option><option value="fa fa-subscript">&#xf12c; &nbsp;&nbsp;&nbsp; fa-subscript</option><option value="fa fa-eraser">&#xf12d; &nbsp;&nbsp;&nbsp; fa-eraser</option><option value="fa fa-puzzle-piece">&#xf12e; &nbsp;&nbsp;&nbsp; fa-puzzle-piece</option><option value="fa fa-microphone">&#xf130; &nbsp;&nbsp;&nbsp; fa-microphone</option><option value="fa fa-microphone-slash">&#xf131; &nbsp;&nbsp;&nbsp; fa-microphone-slash</option><option value="fa fa-shield">&#xf132; &nbsp;&nbsp;&nbsp; fa-shield</option><option value="fa fa-calendar">&#xf133; &nbsp;&nbsp;&nbsp; fa-calendar</option><option value="fa fa-fire-extinguisher">&#xf134; &nbsp;&nbsp;&nbsp; fa-fire-extinguisher</option><option value="fa fa-rocket">&#xf135; &nbsp;&nbsp;&nbsp; fa-rocket</option><option value="fa fa-maxcdn">&#xf136; &nbsp;&nbsp;&nbsp; fa-maxcdn</option><option value="fa fa-chevron-circle-left">&#xf137; &nbsp;&nbsp;&nbsp; fa-chevron-circle-left</option><option value="fa fa-chevron-circle-right">&#xf138; &nbsp;&nbsp;&nbsp; fa-chevron-circle-right</option><option value="fa fa-chevron-circle-up">&#xf139; &nbsp;&nbsp;&nbsp; fa-chevron-circle-up</option><option value="fa fa-chevron-circle-down">&#xf13a; &nbsp;&nbsp;&nbsp; fa-chevron-circle-down</option><option value="fa fa-html5">&#xf13b; &nbsp;&nbsp;&nbsp; fa-html5</option><option value="fa fa-css3">&#xf13c; &nbsp;&nbsp;&nbsp; fa-css3</option><option value="fa fa-anchor">&#xf13d; &nbsp;&nbsp;&nbsp; fa-anchor</option><option value="fa fa-unlock-alt">&#xf13e; &nbsp;&nbsp;&nbsp; fa-unlock-alt</option><option value="fa fa-bullseye">&#xf140; &nbsp;&nbsp;&nbsp; fa-bullseye</option><option value="fa fa-ellipsis-h">&#xf141; &nbsp;&nbsp;&nbsp; fa-ellipsis-h</option><option value="fa fa-ellipsis-v">&#xf142; &nbsp;&nbsp;&nbsp; fa-ellipsis-v</option><option value="fa fa-rss-square">&#xf143; &nbsp;&nbsp;&nbsp; fa-rss-square</option><option value="fa fa-play-circle">&#xf144; &nbsp;&nbsp;&nbsp; fa-play-circle</option><option value="fa fa-ticket">&#xf145; &nbsp;&nbsp;&nbsp; fa-ticket</option><option value="fa fa-minus-square">&#xf146; &nbsp;&nbsp;&nbsp; fa-minus-square</option><option value="fa fa-level-up">&#xf148; &nbsp;&nbsp;&nbsp; fa-level-up</option><option value="fa fa-level-down">&#xf149; &nbsp;&nbsp;&nbsp; fa-level-down</option><option value="fa fa-check-square">&#xf14a; &nbsp;&nbsp;&nbsp; fa-check-square</option><option value="fa fa-pencil-square">&#xf14b; &nbsp;&nbsp;&nbsp; fa-pencil-square</option><option value="fa fa-external-link-square">&#xf14c; &nbsp;&nbsp;&nbsp; fa-external-link-square</option><option value="fa fa-share-square">&#xf14d; &nbsp;&nbsp;&nbsp; fa-share-square</option><option value="fa fa-compass">&#xf14e; &nbsp;&nbsp;&nbsp; fa-compass</option><option value="fa fa-caret-square-o-down">&#xf150; &nbsp;&nbsp;&nbsp; fa-caret-square-o-down</option><option value="fa fa-caret-square-o-up">&#xf151; &nbsp;&nbsp;&nbsp; fa-caret-square-o-up</option><option value="fa fa-caret-square-o-right">&#xf152; &nbsp;&nbsp;&nbsp; fa-caret-square-o-right</option><option value="fa fa-eur">&#xf153; &nbsp;&nbsp;&nbsp; fa-eur</option><option value="fa fa-gbp">&#xf154; &nbsp;&nbsp;&nbsp; fa-gbp</option><option value="fa fa-usd">&#xf155; &nbsp;&nbsp;&nbsp; fa-usd</option><option value="fa fa-inr">&#xf156; &nbsp;&nbsp;&nbsp; fa-inr</option><option value="fa fa-jpy">&#xf157; &nbsp;&nbsp;&nbsp; fa-jpy</option><option value="fa fa-rub">&#xf158; &nbsp;&nbsp;&nbsp; fa-rub</option><option value="fa fa-krw">&#xf159; &nbsp;&nbsp;&nbsp; fa-krw</option><option value="fa fa-btc">&#xf15a; &nbsp;&nbsp;&nbsp; fa-btc</option><option value="fa fa-file">&#xf15b; &nbsp;&nbsp;&nbsp; fa-file</option><option value="fa fa-file-text">&#xf15c; &nbsp;&nbsp;&nbsp; fa-file-text</option><option value="fa fa-sort-alpha-asc">&#xf15d; &nbsp;&nbsp;&nbsp; fa-sort-alpha-asc</option><option value="fa fa-sort-alpha-desc">&#xf15e; &nbsp;&nbsp;&nbsp; fa-sort-alpha-desc</option><option value="fa fa-sort-amount-asc">&#xf160; &nbsp;&nbsp;&nbsp; fa-sort-amount-asc</option><option value="fa fa-sort-amount-desc">&#xf161; &nbsp;&nbsp;&nbsp; fa-sort-amount-desc</option><option value="fa fa-sort-numeric-asc">&#xf162; &nbsp;&nbsp;&nbsp; fa-sort-numeric-asc</option><option value="fa fa-sort-numeric-desc">&#xf163; &nbsp;&nbsp;&nbsp; fa-sort-numeric-desc</option><option value="fa fa-thumbs-up">&#xf164; &nbsp;&nbsp;&nbsp; fa-thumbs-up</option><option value="fa fa-thumbs-down">&#xf165; &nbsp;&nbsp;&nbsp; fa-thumbs-down</option><option value="fa fa-youtube-square">&#xf166; &nbsp;&nbsp;&nbsp; fa-youtube-square</option><option value="fa fa-youtube">&#xf167; &nbsp;&nbsp;&nbsp; fa-youtube</option><option value="fa fa-xing">&#xf168; &nbsp;&nbsp;&nbsp; fa-xing</option><option value="fa fa-xing-square">&#xf169; &nbsp;&nbsp;&nbsp; fa-xing-square</option><option value="fa fa-youtube-play">&#xf16a; &nbsp;&nbsp;&nbsp; fa-youtube-play</option><option value="fa fa-dropbox">&#xf16b; &nbsp;&nbsp;&nbsp; fa-dropbox</option><option value="fa fa-stack-overflow">&#xf16c; &nbsp;&nbsp;&nbsp; fa-stack-overflow</option><option value="fa fa-instagram">&#xf16d; &nbsp;&nbsp;&nbsp; fa-instagram</option><option value="fa fa-flickr">&#xf16e; &nbsp;&nbsp;&nbsp; fa-flickr</option><option value="fa fa-adn">&#xf170; &nbsp;&nbsp;&nbsp; fa-adn</option><option value="fa fa-bitbucket">&#xf171; &nbsp;&nbsp;&nbsp; fa-bitbucket</option><option value="fa fa-bitbucket-square">&#xf172; &nbsp;&nbsp;&nbsp; fa-bitbucket-square</option><option value="fa fa-tumblr">&#xf173; &nbsp;&nbsp;&nbsp; fa-tumblr</option><option value="fa fa-tumblr-square">&#xf174; &nbsp;&nbsp;&nbsp; fa-tumblr-square</option><option value="fa fa-long-arrow-down">&#xf175; &nbsp;&nbsp;&nbsp; fa-long-arrow-down</option><option value="fa fa-long-arrow-up">&#xf176; &nbsp;&nbsp;&nbsp; fa-long-arrow-up</option><option value="fa fa-long-arrow-left">&#xf177; &nbsp;&nbsp;&nbsp; fa-long-arrow-left</option><option value="fa fa-long-arrow-right">&#xf178; &nbsp;&nbsp;&nbsp; fa-long-arrow-right</option><option value="fa fa-apple">&#xf179; &nbsp;&nbsp;&nbsp; fa-apple</option><option value="fa fa-windows">&#xf17a; &nbsp;&nbsp;&nbsp; fa-windows</option><option value="fa fa-android">&#xf17b; &nbsp;&nbsp;&nbsp; fa-android</option><option value="fa fa-linux">&#xf17c; &nbsp;&nbsp;&nbsp; fa-linux</option><option value="fa fa-dribbble">&#xf17d; &nbsp;&nbsp;&nbsp; fa-dribbble</option><option value="fa fa-skype">&#xf17e; &nbsp;&nbsp;&nbsp; fa-skype</option><option value="fa fa-foursquare">&#xf180; &nbsp;&nbsp;&nbsp; fa-foursquare</option><option value="fa fa-trello">&#xf181; &nbsp;&nbsp;&nbsp; fa-trello</option><option value="fa fa-female">&#xf182; &nbsp;&nbsp;&nbsp; fa-female</option><option value="fa fa-male">&#xf183; &nbsp;&nbsp;&nbsp; fa-male</option><option value="fa fa-gratipay">&#xf184; &nbsp;&nbsp;&nbsp; fa-gratipay</option><option value="fa fa-sun">&#xf185; &nbsp;&nbsp;&nbsp; fa-sun</option><option value="fa fa-moo">&#xf186; &nbsp;&nbsp;&nbsp; fa-moon</option><option value="fa fa-archive">&#xf187; &nbsp;&nbsp;&nbsp; fa-archive</option><option value="fa fa-bug">&#xf188; &nbsp;&nbsp;&nbsp; fa-bug</option><option value="fa fa-vk">&#xf189; &nbsp;&nbsp;&nbsp; fa-vk</option><option value="fa fa-weibo">&#xf18a; &nbsp;&nbsp;&nbsp; fa-weibo</option><option value="fa fa-renren">&#xf18b; &nbsp;&nbsp;&nbsp; fa-renren</option><option value="fa fa-pagelines">&#xf18c; &nbsp;&nbsp;&nbsp; fa-pagelines</option><option value="fa fa-stack-exchange">&#xf18d; &nbsp;&nbsp;&nbsp; fa-stack-exchange</option><option value="fa fa-arrow-circle-o-right">&#xf18e; &nbsp;&nbsp;&nbsp; fa-arrow-circle-o-right</option><option value="fa fa-arrow-circle-o-left">&#xf190; &nbsp;&nbsp;&nbsp; fa-arrow-circle-o-left</option><option value="fa fa-caret-square-o-left">&#xf191; &nbsp;&nbsp;&nbsp; fa-caret-square-o-left</option><option value="fa fa-dot-circle">&#xf192; &nbsp;&nbsp;&nbsp; fa-dot-circle</option><option value="fa fa-wheelchair">&#xf193; &nbsp;&nbsp;&nbsp; fa-wheelchair</option><option value="fa fa-vimeo-square">&#xf194; &nbsp;&nbsp;&nbsp; fa-vimeo-square</option><option value="fa fa-try">&#xf195; &nbsp;&nbsp;&nbsp; fa-try</option><option value="fa fa-space-shuttle">&#xf197; &nbsp;&nbsp;&nbsp; fa-space-shuttle</option><option value="fa fa-slack">&#xf198; &nbsp;&nbsp;&nbsp; fa-slack</option><option value="fa fa-envelope-square">&#xf199; &nbsp;&nbsp;&nbsp; fa-envelope-square</option><option value="fa fa-wordpress">&#xf19a; &nbsp;&nbsp;&nbsp; fa-wordpress</option><option value="fa fa-openid">&#xf19b; &nbsp;&nbsp;&nbsp; fa-openid</option><option value="fa fa-university">&#xf19c; &nbsp;&nbsp;&nbsp; fa-university</option><option value="fa fa-graduation-cap">&#xf19d; &nbsp;&nbsp;&nbsp; fa-graduation-cap</option><option value="fa fa-yahoo">&#xf19e; &nbsp;&nbsp;&nbsp; fa-yahoo</option><option value="fa fa-google">&#xf1a0; &nbsp;&nbsp;&nbsp; fa-google</option><option value="fa fa-reddit">&#xf1a1; &nbsp;&nbsp;&nbsp; fa-reddit</option><option value="fa fa-reddit-square">&#xf1a2; &nbsp;&nbsp;&nbsp; fa-reddit-square</option><option value="fa fa-stumbleupon-circle">&#xf1a3; &nbsp;&nbsp;&nbsp; fa-stumbleupon-circle</option><option value="fa fa-stumbleupon">&#xf1a4; &nbsp;&nbsp;&nbsp; fa-stumbleupon</option><option value="fa fa-delicious">&#xf1a5; &nbsp;&nbsp;&nbsp; fa-delicious</option><option value="fa fa-digg">&#xf1a6; &nbsp;&nbsp;&nbsp; fa-digg</option><option value="fa fa-pied-piper-pp">&#xf1a7; &nbsp;&nbsp;&nbsp; fa-pied-piper-pp</option><option value="fa fa-pied-piper-alt">&#xf1a8; &nbsp;&nbsp;&nbsp; fa-pied-piper-alt</option><option value="fa fa-drupal">&#xf1a9; &nbsp;&nbsp;&nbsp; fa-drupal</option><option value="fa fa-joomla">&#xf1aa; &nbsp;&nbsp;&nbsp; fa-joomla</option><option value="fa fa-language">&#xf1ab; &nbsp;&nbsp;&nbsp; fa-language</option><option value="fa fa-fax">&#xf1ac; &nbsp;&nbsp;&nbsp; fa-fax</option><option value="fa fa-building">&#xf1ad; &nbsp;&nbsp;&nbsp; fa-building</option><option value="fa fa-child">&#xf1ae; &nbsp;&nbsp;&nbsp; fa-child</option><option value="fa fa-paw">&#xf1b0; &nbsp;&nbsp;&nbsp; fa-paw</option><option value="fa fa-spoon">&#xf1b1; &nbsp;&nbsp;&nbsp; fa-spoon</option><option value="fa fa-cube">&#xf1b2; &nbsp;&nbsp;&nbsp; fa-cube</option><option value="fa fa-cubes">&#xf1b3; &nbsp;&nbsp;&nbsp; fa-cubes</option><option value="fa fa-behance">&#xf1b4; &nbsp;&nbsp;&nbsp; fa-behance</option><option value="fa fa-behance-square">&#xf1b5; &nbsp;&nbsp;&nbsp; fa-behance-square</option><option value="fa fa-steam">&#xf1b6; &nbsp;&nbsp;&nbsp; fa-steam</option><option value="fa fa-steam-square">&#xf1b7; &nbsp;&nbsp;&nbsp; fa-steam-square</option><option value="fa fa-recycle">&#xf1b8; &nbsp;&nbsp;&nbsp; fa-recycle</option><option value="fa fa-car">&#xf1b9; &nbsp;&nbsp;&nbsp; fa-car</option><option value="fa fa-taxi">&#xf1ba; &nbsp;&nbsp;&nbsp; fa-taxi</option><option value="fa fa-tree">&#xf1bb; &nbsp;&nbsp;&nbsp; fa-tree</option><option value="fa fa-spotify">&#xf1bc; &nbsp;&nbsp;&nbsp; fa-spotify</option><option value="fa fa-deviantart">&#xf1bd; &nbsp;&nbsp;&nbsp; fa-deviantart</option><option value="fa fa-soundcloud">&#xf1be; &nbsp;&nbsp;&nbsp; fa-soundcloud</option><option value="fa fa-database">&#xf1c0; &nbsp;&nbsp;&nbsp; fa-database</option><option value="fa fa-file-pdf">&#xf1c1; &nbsp;&nbsp;&nbsp; fa-file-pdf</option><option value="fa fa-file-word">&#xf1c2; &nbsp;&nbsp;&nbsp; fa-file-word</option><option value="fa fa-file-excel">&#xf1c3; &nbsp;&nbsp;&nbsp; fa-file-excel</option><option value="fa fa-file-powerpoint">&#xf1c4; &nbsp;&nbsp;&nbsp; fa-file-powerpoint</option><option value="fa fa-file-image">&#xf1c5; &nbsp;&nbsp;&nbsp; fa-file-image</option><option value="fa fa-file-archive">&#xf1c6; &nbsp;&nbsp;&nbsp; fa-file-archive</option><option value="fa fa-file-audio">&#xf1c7; &nbsp;&nbsp;&nbsp; fa-file-audio</option><option value="fa fa-file-video">&#xf1c8; &nbsp;&nbsp;&nbsp; fa-file-video</option><option value="fa fa-file-code">&#xf1c9; &nbsp;&nbsp;&nbsp; fa-file-code</option><option value="fa fa-vine">&#xf1ca; &nbsp;&nbsp;&nbsp; fa-vine</option><option value="fa fa-codepen">&#xf1cb; &nbsp;&nbsp;&nbsp; fa-codepen</option><option value="fa fa-jsfiddle">&#xf1cc; &nbsp;&nbsp;&nbsp; fa-jsfiddle</option><option value="fa fa-life-ring">&#xf1cd; &nbsp;&nbsp;&nbsp; fa-life-ring</option><option value="fa fa-circle-o-notch">&#xf1ce; &nbsp;&nbsp;&nbsp; fa-circle-o-notch</option><option value="fa fa-rebel">&#xf1d0; &nbsp;&nbsp;&nbsp; fa-rebel</option><option value="fa fa-empire">&#xf1d1; &nbsp;&nbsp;&nbsp; fa-empire</option><option value="fa fa-git-square">&#xf1d2; &nbsp;&nbsp;&nbsp; fa-git-square</option><option value="fa fa-git">&#xf1d3; &nbsp;&nbsp;&nbsp; fa-git</option><option value="fa fa-hacker-news">&#xf1d4; &nbsp;&nbsp;&nbsp; fa-hacker-news</option><option value="fa fa-tencent-weibo">&#xf1d5; &nbsp;&nbsp;&nbsp; fa-tencent-weibo</option><option value="fa fa-qq">&#xf1d6; &nbsp;&nbsp;&nbsp; fa-qq</option><option value="fa fa-weixin">&#xf1d7; &nbsp;&nbsp;&nbsp; fa-weixin</option><option value="fa fa-paper-plane">&#xf1d8; &nbsp;&nbsp;&nbsp; fa-paper-plane</option><option value="fa fa-history">&#xf1da; &nbsp;&nbsp;&nbsp; fa-history</option><option value="fa fa-circle-thin">&#xf1db; &nbsp;&nbsp;&nbsp; fa-circle-thin</option><option value="fa fa-header">&#xf1dc; &nbsp;&nbsp;&nbsp; fa-header</option><option value="fa fa-paragraph">&#xf1dd; &nbsp;&nbsp;&nbsp; fa-paragraph</option><option value="fa fa-sliders">&#xf1de; &nbsp;&nbsp;&nbsp; fa-sliders</option><option value="fa fa-share-alt">&#xf1e0; &nbsp;&nbsp;&nbsp; fa-share-alt</option><option value="fa fa-share-alt-square">&#xf1e1; &nbsp;&nbsp;&nbsp; fa-share-alt-square</option><option value="fa fa-bomb">&#xf1e2; &nbsp;&nbsp;&nbsp; fa-bomb</option><option value="fa fa-futbol">&#xf1e3; &nbsp;&nbsp;&nbsp; fa-futbol</option><option value="fa fa-tty">&#xf1e4; &nbsp;&nbsp;&nbsp; fa-tty</option><option value="fa fa-binoculars">&#xf1e5; &nbsp;&nbsp;&nbsp; fa-binoculars</option><option value="fa fa-plug">&#xf1e6; &nbsp;&nbsp;&nbsp; fa-plug</option><option value="fa fa-slideshare">&#xf1e7; &nbsp;&nbsp;&nbsp; fa-slideshare</option><option value="fa fa-twitch">&#xf1e8; &nbsp;&nbsp;&nbsp; fa-twitch</option><option value="fa fa-yelp">&#xf1e9; &nbsp;&nbsp;&nbsp; fa-yelp</option><option value="fa fa-newspaper">&#xf1ea; &nbsp;&nbsp;&nbsp; fa-newspaper</option><option value="fa fa-wifi">&#xf1eb; &nbsp;&nbsp;&nbsp; fa-wifi</option><option value="fa fa-calculator">&#xf1ec; &nbsp;&nbsp;&nbsp; fa-calculator</option><option value="fa fa-paypal">&#xf1ed; &nbsp;&nbsp;&nbsp; fa-paypal</option><option value="fa fa-google-wallet">&#xf1ee; &nbsp;&nbsp;&nbsp; fa-google-wallet</option><option value="fa fa-cc-visa">&#xf1f0; &nbsp;&nbsp;&nbsp; fa-cc-visa</option><option value="fa fa-cc-mastercard">&#xf1f1; &nbsp;&nbsp;&nbsp; fa-cc-mastercard</option><option value="fa fa-cc-discover">&#xf1f2; &nbsp;&nbsp;&nbsp; fa-cc-discover</option><option value="fa fa-cc-amex">&#xf1f3; &nbsp;&nbsp;&nbsp; fa-cc-amex</option><option value="fa fa-cc-paypal">&#xf1f4; &nbsp;&nbsp;&nbsp; fa-cc-paypal</option><option value="fa fa-cc-stripe">&#xf1f5; &nbsp;&nbsp;&nbsp; fa-cc-stripe</option><option value="fa fa-bell-slash">&#xf1f6; &nbsp;&nbsp;&nbsp; fa-bell-slash</option><option value="fa fa-trash">&#xf1f8; &nbsp;&nbsp;&nbsp; fa-trash</option><option value="fa fa-copyright">&#xf1f9; &nbsp;&nbsp;&nbsp; fa-copyright</option><option value="fa fa-at">&#xf1fa; &nbsp;&nbsp;&nbsp; fa-at</option><option value="fa fa-eyedropper">&#xf1fb; &nbsp;&nbsp;&nbsp; fa-eyedropper</option><option value="fa fa-paint-brush">&#xf1fc; &nbsp;&nbsp;&nbsp; fa-paint-brush</option><option value="fa fa-birthday-cake">&#xf1fd; &nbsp;&nbsp;&nbsp; fa-birthday-cake</option><option value="fa fa-area-chart">&#xf1fe; &nbsp;&nbsp;&nbsp; fa-area-chart</option><option value="fa fa-pie-chart">&#xf200; &nbsp;&nbsp;&nbsp; fa-pie-chart</option><option value="fa fa-line-chart">&#xf201; &nbsp;&nbsp;&nbsp; fa-line-chart</option><option value="fa fa-lastfm">&#xf202; &nbsp;&nbsp;&nbsp; fa-lastfm</option><option value="fa fa-lastfm-square">&#xf203; &nbsp;&nbsp;&nbsp; fa-lastfm-square</option><option value="fa fa-toggle-off">&#xf204; &nbsp;&nbsp;&nbsp; fa-toggle-off</option><option value="fa fa-toggle-on">&#xf205; &nbsp;&nbsp;&nbsp; fa-toggle-on</option><option value="fa fa-bicycle">&#xf206; &nbsp;&nbsp;&nbsp; fa-bicycle</option><option value="fa fa-bus">&#xf207; &nbsp;&nbsp;&nbsp; fa-bus</option><option value="fa fa-ioxhost">&#xf208; &nbsp;&nbsp;&nbsp; fa-ioxhost</option><option value="fa fa-angellist">&#xf209; &nbsp;&nbsp;&nbsp; fa-angellist</option><option value="fa fa-cc">&#xf20a; &nbsp;&nbsp;&nbsp; fa-cc</option><option value="fa fa-ils">&#xf20b; &nbsp;&nbsp;&nbsp; fa-ils</option><option value="fa fa-meanpath">&#xf20c; &nbsp;&nbsp;&nbsp; fa-meanpath</option><option value="fa fa-buysellads">&#xf20d; &nbsp;&nbsp;&nbsp; fa-buysellads</option><option value="fa fa-connectdevelop">&#xf20e; &nbsp;&nbsp;&nbsp; fa-connectdevelop</option><option value="fa fa-dashcube">&#xf210; &nbsp;&nbsp;&nbsp; fa-dashcube</option><option value="fa fa-forumbee">&#xf211; &nbsp;&nbsp;&nbsp; fa-forumbee</option><option value="fa fa-leanpub">&#xf212; &nbsp;&nbsp;&nbsp; fa-leanpub</option><option value="fa fa-sellsy">&#xf213; &nbsp;&nbsp;&nbsp; fa-sellsy</option><option value="fa fa-shirtsinbulk">&#xf214; &nbsp;&nbsp;&nbsp; fa-shirtsinbulk</option><option value="fa fa-simplybuilt">&#xf215; &nbsp;&nbsp;&nbsp; fa-simplybuilt</option><option value="fa fa-skyatlas">&#xf216; &nbsp;&nbsp;&nbsp; fa-skyatlas</option><option value="fa fa-cart-plus">&#xf217; &nbsp;&nbsp;&nbsp; fa-cart-plus</option><option value="fa fa-cart-arrow-down">&#xf218; &nbsp;&nbsp;&nbsp; fa-cart-arrow-down</option><option value="fa fa-diamond">&#xf219; &nbsp;&nbsp;&nbsp; fa-diamond</option><option value="fa fa-ship">&#xf21a; &nbsp;&nbsp;&nbsp; fa-ship</option><option value="fa fa-user-secret">&#xf21b; &nbsp;&nbsp;&nbsp; fa-user-secret</option><option value="fa fa-motorcycle">&#xf21c; &nbsp;&nbsp;&nbsp; fa-motorcycle</option><option value="fa fa-street-view">&#xf21d; &nbsp;&nbsp;&nbsp; fa-street-view</option><option value="fa fa-heartbeat">&#xf21e; &nbsp;&nbsp;&nbsp; fa-heartbeat</option><option value="fa fa-venus">&#xf221; &nbsp;&nbsp;&nbsp; fa-venus</option><option value="fa fa-mars">&#xf222; &nbsp;&nbsp;&nbsp; fa-mars</option><option value="fa fa-mercury">&#xf223; &nbsp;&nbsp;&nbsp; fa-mercury</option><option value="fa fa-transgender">&#xf224; &nbsp;&nbsp;&nbsp; fa-transgender</option><option value="fa fa-transgender-alt">&#xf225; &nbsp;&nbsp;&nbsp; fa-transgender-alt</option><option value="fa fa-venus-double">&#xf226; &nbsp;&nbsp;&nbsp; fa-venus-double</option><option value="fa fa-mars-double">&#xf227; &nbsp;&nbsp;&nbsp; fa-mars-double</option><option value="fa fa-venus-mars">&#xf228; &nbsp;&nbsp;&nbsp; fa-venus-mars</option><option value="fa fa-mars-stroke">&#xf229; &nbsp;&nbsp;&nbsp; fa-mars-stroke</option><option value="fa fa-mars-stroke-v">&#xf22a; &nbsp;&nbsp;&nbsp; fa-mars-stroke-v</option><option value="fa fa-mars-stroke-h">&#xf22b; &nbsp;&nbsp;&nbsp; fa-mars-stroke-h</option><option value="fa fa-neuter">&#xf22c; &nbsp;&nbsp;&nbsp; fa-neuter</option><option value="fa fa-genderless">&#xf22d; &nbsp;&nbsp;&nbsp; fa-genderless</option><option value="fa fa-facebook-official">&#xf230; &nbsp;&nbsp;&nbsp; fa-facebook-official</option><option value="fa fa-pinterest-p">&#xf231; &nbsp;&nbsp;&nbsp; fa-pinterest-p</option><option value="fa fa-whatsapp">&#xf232; &nbsp;&nbsp;&nbsp; fa-whatsapp</option><option value="fa fa-server">&#xf233; &nbsp;&nbsp;&nbsp; fa-server</option><option value="fa fa-user-plus">&#xf234; &nbsp;&nbsp;&nbsp; fa-user-plus</option><option value="fa fa-user-times">&#xf235; &nbsp;&nbsp;&nbsp; fa-user-times</option><option value="fa fa-bed">&#xf236; &nbsp;&nbsp;&nbsp; fa-bed</option><option value="fa fa-viacoin">&#xf237; &nbsp;&nbsp;&nbsp; fa-viacoin</option><option value="fa fa-train">&#xf238; &nbsp;&nbsp;&nbsp; fa-train</option><option value="fa fa-subway">&#xf239; &nbsp;&nbsp;&nbsp; fa-subway</option><option value="fa fa-medium">&#xf23a; &nbsp;&nbsp;&nbsp; fa-medium</option><option value="fa fa-y-combinator">&#xf23b; &nbsp;&nbsp;&nbsp; fa-y-combinator</option><option value="fa fa-optin-monster">&#xf23c; &nbsp;&nbsp;&nbsp; fa-optin-monster</option><option value="fa fa-opencart">&#xf23d; &nbsp;&nbsp;&nbsp; fa-opencart</option><option value="fa fa-expeditedssl">&#xf23e; &nbsp;&nbsp;&nbsp; fa-expeditedssl</option><option value="fa fa-battery-full">&#xf240; &nbsp;&nbsp;&nbsp; fa-battery-full</option><option value="fa fa-battery-three-quarters">&#xf241; &nbsp;&nbsp;&nbsp; fa-battery-three-quarters</option><option value="fa fa-battery-half">&#xf242; &nbsp;&nbsp;&nbsp; fa-battery-half</option><option value="fa fa-battery-quarter">&#xf243; &nbsp;&nbsp;&nbsp; fa-battery-quarter</option><option value="fa fa-battery-empty">&#xf244; &nbsp;&nbsp;&nbsp; fa-battery-empty</option><option value="fa fa-mouse-pointer">&#xf245; &nbsp;&nbsp;&nbsp; fa-mouse-pointer</option><option value="fa fa-i-cursor">&#xf246; &nbsp;&nbsp;&nbsp; fa-i-cursor</option><option value="fa fa-object-group">&#xf247; &nbsp;&nbsp;&nbsp; fa-object-group</option><option value="fa fa-object-ungroup">&#xf248; &nbsp;&nbsp;&nbsp; fa-object-ungroup</option><option value="fa fa-sticky-note">&#xf249; &nbsp;&nbsp;&nbsp; fa-sticky-note</option><option value="fa fa-cc-jcb">&#xf24b; &nbsp;&nbsp;&nbsp; fa-cc-jcb</option><option value="fa fa-cc-diners-club">&#xf24c; &nbsp;&nbsp;&nbsp; fa-cc-diners-club</option><option value="fa fa-clone">&#xf24d; &nbsp;&nbsp;&nbsp; fa-clone</option><option value="fa fa-balance-scale">&#xf24e; &nbsp;&nbsp;&nbsp; fa-balance-scale</option><option value="fa fa-hourglass">&#xf250; &nbsp;&nbsp;&nbsp; fa-hourglass</option><option value="fa fa-hourglass-start">&#xf251; &nbsp;&nbsp;&nbsp; fa-hourglass-start</option><option value="fa fa-hourglass-half">&#xf252; &nbsp;&nbsp;&nbsp; fa-hourglass-half</option><option value="fa fa-hourglass-end">&#xf253; &nbsp;&nbsp;&nbsp; fa-hourglass-end</option><option value="fa fa-hourglass">&#xf254; &nbsp;&nbsp;&nbsp; fa-hourglass</option><option value="fa fa-hand-rock">&#xf255; &nbsp;&nbsp;&nbsp; fa-hand-rock</option><option value="fa fa-hand-paper">&#xf256; &nbsp;&nbsp;&nbsp; fa-hand-paper</option><option value="fa fa-hand-scissors">&#xf257; &nbsp;&nbsp;&nbsp; fa-hand-scissors</option><option value="fa fa-hand-lizard">&#xf258; &nbsp;&nbsp;&nbsp; fa-hand-lizard</option><option value="fa fa-hand-spock">&#xf259; &nbsp;&nbsp;&nbsp; fa-hand-spock</option><option value="fa fa-hand-pointer">&#xf25a; &nbsp;&nbsp;&nbsp; fa-hand-pointer</option><option value="fa fa-hand-peace">&#xf25b; &nbsp;&nbsp;&nbsp; fa-hand-peace</option><option value="fa fa-trademark">&#xf25c; &nbsp;&nbsp;&nbsp; fa-trademark</option><option value="fa fa-registered">&#xf25d; &nbsp;&nbsp;&nbsp; fa-registered</option><option value="fa fa-creative-commons">&#xf25e; &nbsp;&nbsp;&nbsp; fa-creative-commons</option><option value="fa fa-gg">&#xf260; &nbsp;&nbsp;&nbsp; fa-gg</option><option value="fa fa-gg-circle">&#xf261; &nbsp;&nbsp;&nbsp; fa-gg-circle</option><option value="fa fa-tripadvisor">&#xf262; &nbsp;&nbsp;&nbsp; fa-tripadvisor</option><option value="fa fa-odnoklassniki">&#xf263; &nbsp;&nbsp;&nbsp; fa-odnoklassniki</option><option value="fa fa-odnoklassniki-square">&#xf264; &nbsp;&nbsp;&nbsp; fa-odnoklassniki-square</option><option value="fa fa-get-pocket">&#xf265; &nbsp;&nbsp;&nbsp; fa-get-pocket</option><option value="fa fa-wikipedia-w">&#xf266; &nbsp;&nbsp;&nbsp; fa-wikipedia-w</option><option value="fa fa-safari">&#xf267; &nbsp;&nbsp;&nbsp; fa-safari</option><option value="fa fa-chrome">&#xf268; &nbsp;&nbsp;&nbsp; fa-chrome</option><option value="fa fa-firefox">&#xf269; &nbsp;&nbsp;&nbsp; fa-firefox</option><option value="fa fa-opera">&#xf26a; &nbsp;&nbsp;&nbsp; fa-opera</option><option value="fa fa-internet-explorer">&#xf26b; &nbsp;&nbsp;&nbsp; fa-internet-explorer</option><option value="fa fa-television">&#xf26c; &nbsp;&nbsp;&nbsp; fa-television</option><option value="fa fa-contao">&#xf26d; &nbsp;&nbsp;&nbsp; fa-contao</option><option value="fa fa-500px">&#xf26e; &nbsp;&nbsp;&nbsp; fa-500px</option><option value="fa fa-amazon">&#xf270; &nbsp;&nbsp;&nbsp; fa-amazon</option><option value="fa fa-calendar-plus">&#xf271; &nbsp;&nbsp;&nbsp; fa-calendar-plus</option><option value="fa fa-calendar-minus">&#xf272; &nbsp;&nbsp;&nbsp; fa-calendar-minus</option><option value="fa fa-calendar-times">&#xf273; &nbsp;&nbsp;&nbsp; fa-calendar-times</option><option value="fa fa-calendar-check">&#xf274; &nbsp;&nbsp;&nbsp; fa-calendar-check</option><option value="fa fa-industry">&#xf275; &nbsp;&nbsp;&nbsp; fa-industry</option><option value="fa fa-map-pin">&#xf276; &nbsp;&nbsp;&nbsp; fa-map-pin</option><option value="fa fa-map-signs">&#xf277; &nbsp;&nbsp;&nbsp; fa-map-signs</option><option value="fa fa-map">&#xf279; &nbsp;&nbsp;&nbsp; fa-map</option><option value="fa fa-commenting">&#xf27a; &nbsp;&nbsp;&nbsp; fa-commenting</option><option value="fa fa-houzz">&#xf27c; &nbsp;&nbsp;&nbsp; fa-houzz</option><option value="fa fa-vimeo">&#xf27d; &nbsp;&nbsp;&nbsp; fa-vimeo</option><option value="fa fa-black-tie">&#xf27e; &nbsp;&nbsp;&nbsp; fa-black-tie</option><option value="fa fa-fonticons">&#xf280; &nbsp;&nbsp;&nbsp; fa-fonticons</option><option value="fa fa-reddit-alien">&#xf281; &nbsp;&nbsp;&nbsp; fa-reddit-alien</option><option value="fa fa-edge">&#xf282; &nbsp;&nbsp;&nbsp; fa-edge</option><option value="fa fa-credit-card-alt">&#xf283; &nbsp;&nbsp;&nbsp; fa-credit-card-alt</option><option value="fa fa-codiepie">&#xf284; &nbsp;&nbsp;&nbsp; fa-codiepie</option><option value="fa fa-modx">&#xf285; &nbsp;&nbsp;&nbsp; fa-modx</option><option value="fa fa-fort-awesome">&#xf286; &nbsp;&nbsp;&nbsp; fa-fort-awesome</option><option value="fa fa-usb">&#xf287; &nbsp;&nbsp;&nbsp; fa-usb</option><option value="fa fa-product-hunt">&#xf288; &nbsp;&nbsp;&nbsp; fa-product-hunt</option><option value="fa fa-mixcloud">&#xf289; &nbsp;&nbsp;&nbsp; fa-mixcloud</option><option value="fa fa-scribd">&#xf28a; &nbsp;&nbsp;&nbsp; fa-scribd</option><option value="fa fa-pause-circle">&#xf28b; &nbsp;&nbsp;&nbsp; fa-pause-circle</option><option value="fa fa-stop-circle">&#xf28d; &nbsp;&nbsp;&nbsp; fa-stop-circle</option><option value="fa fa-shopping-bag">&#xf290; &nbsp;&nbsp;&nbsp; fa-shopping-bag</option><option value="fa fa-shopping-basket">&#xf291; &nbsp;&nbsp;&nbsp; fa-shopping-basket</option><option value="fa fa-hashtag">&#xf292; &nbsp;&nbsp;&nbsp; fa-hashtag</option><option value="fa fa-bluetooth">&#xf293; &nbsp;&nbsp;&nbsp; fa-bluetooth</option><option value="fa fa-bluetooth-b">&#xf294; &nbsp;&nbsp;&nbsp; fa-bluetooth-b</option><option value="fa fa-percent">&#xf295; &nbsp;&nbsp;&nbsp; fa-percent</option><option value="fa fa-gitlab">&#xf296; &nbsp;&nbsp;&nbsp; fa-gitlab</option><option value="fa fa-wpbeginner">&#xf297; &nbsp;&nbsp;&nbsp; fa-wpbeginner</option><option value="fa fa-wpforms">&#xf298; &nbsp;&nbsp;&nbsp; fa-wpforms</option><option value="fa fa-envira">&#xf299; &nbsp;&nbsp;&nbsp; fa-envira</option><option value="fa fa-universal-access">&#xf29a; &nbsp;&nbsp;&nbsp; fa-universal-access</option><option value="fa fa-wheelchair-alt">&#xf29b; &nbsp;&nbsp;&nbsp; fa-wheelchair-alt</option><option value="fa fa-question-circle">&#xf29c; &nbsp;&nbsp;&nbsp; fa-question-circle</option><option value="fa fa-blind">&#xf29d; &nbsp;&nbsp;&nbsp; fa-blind</option><option value="fa fa-audio-description">&#xf29e; &nbsp;&nbsp;&nbsp; fa-audio-description</option><option value="fa fa-volume-control-phone">&#xf2a0; &nbsp;&nbsp;&nbsp; fa-volume-control-phone</option><option value="fa fa-braille">&#xf2a1; &nbsp;&nbsp;&nbsp; fa-braille</option><option value="fa fa-assistive-listening-systems">&#xf2a2; &nbsp;&nbsp;&nbsp; fa-assistive-listening-systems</option><option value="fa fa-american-sign-language-interpreting">&#xf2a3; &nbsp;&nbsp;&nbsp; fa-american-sign-language-interpreting</option><option value="fa fa-deaf">&#xf2a4; &nbsp;&nbsp;&nbsp; fa-deaf</option><option value="fa fa-glide">&#xf2a5; &nbsp;&nbsp;&nbsp; fa-glide</option><option value="fa fa-glide-g">&#xf2a6; &nbsp;&nbsp;&nbsp; fa-glide-g</option><option value="fa fa-sign-language">&#xf2a7; &nbsp;&nbsp;&nbsp; fa-sign-language</option><option value="fa fa-low-vision">&#xf2a8; &nbsp;&nbsp;&nbsp; fa-low-vision</option><option value="fa fa-viadeo">&#xf2a9; &nbsp;&nbsp;&nbsp; fa-viadeo</option><option value="fa fa-viadeo-square">&#xf2aa; &nbsp;&nbsp;&nbsp; fa-viadeo-square</option><option value="fa fa-snapchat">&#xf2ab; &nbsp;&nbsp;&nbsp; fa-snapchat</option><option value="fa fa-snapchat-ghost">&#xf2ac; &nbsp;&nbsp;&nbsp; fa-snapchat-ghost</option><option value="fa fa-snapchat-square">&#xf2ad; &nbsp;&nbsp;&nbsp; fa-snapchat-square</option><option value="fa fa-pied-piper">&#xf2ae; &nbsp;&nbsp;&nbsp; fa-pied-piper</option><option value="fa fa-first-order">&#xf2b0; &nbsp;&nbsp;&nbsp; fa-first-order</option><option value="fa fa-yoast">&#xf2b1; &nbsp;&nbsp;&nbsp; fa-yoast</option><option value="fa fa-themeisle">&#xf2b2; &nbsp;&nbsp;&nbsp; fa-themeisle</option><option value="fa fa-google-plus-official">&#xf2b3; &nbsp;&nbsp;&nbsp; fa-google-plus-official</option><option value="fa fa-font-awesome">&#xf2b4; &nbsp;&nbsp;&nbsp; fa-font-awesome</option><option value="fa fa-handshake">&#xf2b5; &nbsp;&nbsp;&nbsp; fa-handshake</option><option value="fa fa-envelope-open">&#xf2b6; &nbsp;&nbsp;&nbsp; fa-envelope-open</option><option value="fa fa-linode">&#xf2b8; &nbsp;&nbsp;&nbsp; fa-linode</option><option value="fa fa-address-book">&#xf2b9; &nbsp;&nbsp;&nbsp; fa-address-book</option><option value="fa fa-address-card">&#xf2bb; &nbsp;&nbsp;&nbsp; fa-address-card</option><option value="fa fa-user-circle">&#xf2bd; &nbsp;&nbsp;&nbsp; fa-user-circle</option><option value="fa fa-id-badge">&#xf2c1; &nbsp;&nbsp;&nbsp; fa-id-badge</option><option value="fa fa-id-card">&#xf2c2; &nbsp;&nbsp;&nbsp; fa-id-card</option><option value="fa fa-quora">&#xf2c4; &nbsp;&nbsp;&nbsp; fa-quora</option><option value="fa fa-free-code-camp">&#xf2c5; &nbsp;&nbsp;&nbsp; fa-free-code-camp</option><option value="fa fa-telegram">&#xf2c6; &nbsp;&nbsp;&nbsp; fa-telegram</option><option value="fa fa-thermometer-full">&#xf2c7; &nbsp;&nbsp;&nbsp; fa-thermometer-full</option><option value="fa fa-thermometer-three-quarters">&#xf2c8; &nbsp;&nbsp;&nbsp; fa-thermometer-three-quarters</option><option value="fa fa-thermometer-half">&#xf2c9; &nbsp;&nbsp;&nbsp; fa-thermometer-half</option><option value="fa fa-thermometer-quarter">&#xf2ca; &nbsp;&nbsp;&nbsp; fa-thermometer-quarter</option><option value="fa fa-thermometer-empty">&#xf2cb; &nbsp;&nbsp;&nbsp; fa-thermometer-empty</option><option value="fa fa-shower">&#xf2cc; &nbsp;&nbsp;&nbsp; fa-shower</option><option value="fa fa-bath">&#xf2cd; &nbsp;&nbsp;&nbsp; fa-bath</option><option value="fa fa-podcast">&#xf2ce; &nbsp;&nbsp;&nbsp; fa-podcast</option><option value="fa fa-window-maximize">&#xf2d0; &nbsp;&nbsp;&nbsp; fa-window-maximize</option><option value="fa fa-window-minimize">&#xf2d1; &nbsp;&nbsp;&nbsp; fa-window-minimize</option><option value="fa fa-window-restore">&#xf2d2; &nbsp;&nbsp;&nbsp; fa-window-restore</option><option value="fa fa-window-close">&#xf2d3; &nbsp;&nbsp;&nbsp; fa-window-close</option><option value="fa fa-bandcamp">&#xf2d5; &nbsp;&nbsp;&nbsp; fa-bandcamp</option><option value="fa fa-grav">&#xf2d6; &nbsp;&nbsp;&nbsp; fa-grav</option><option value="fa fa-etsy">&#xf2d7; &nbsp;&nbsp;&nbsp; fa-etsy</option><option value="fa fa-imdb">&#xf2d8; &nbsp;&nbsp;&nbsp; fa-imdb</option><option value="fa fa-ravelry">&#xf2d9; &nbsp;&nbsp;&nbsp; fa-ravelry</option><option value="fa fa-eercast">&#xf2da; &nbsp;&nbsp;&nbsp; fa-eercast</option><option value="fa fa-microchip">&#xf2db; &nbsp;&nbsp;&nbsp; fa-microchip</option><option value="fa fa-snowflake">&#xf2dc; &nbsp;&nbsp;&nbsp; fa-snowflake</option><option value="fa fa-superpowers">&#xf2dd; &nbsp;&nbsp;&nbsp; fa-superpowers</option><option value="fa fa-wpexplorer">&#xf2de; &nbsp;&nbsp;&nbsp; fa-wpexplorer</option><option value="fa fa-meetup">&#xf2e0; &nbsp;&nbsp;&nbsp; fa-meetup</option></select></div><div class="col-2 ms-3"><input type="text" class="form-control fs-14" id="sub_menu_route_'+i1+'" name="sub_menu_route['+i1+']" placeholder="Submenu Route" /></div><div class="col-2 ms-1 mt-1 px-2"><div class="form-check-label fs-12 float-start w-85">Publish Submenu</div><div class="mb-0 mh-0"><div class="form-check form-check-inline fs-12 rdo-align"><input class="form-check-input" id="inlineRadio_'+i1+'" type="radio" name="submenu_publish['+i1+']" value="1" checked><label class="form-check-label" for="inlineRadio_'+i1+'">Yes</label></div><div class="form-check form-check-inline fs-12 rdo-align"><input class="form-check-input" id="inlineRadio_'+i1+'" type="radio" name="submenu_publish['+i1+']" value="0"><label class="form-check-label" for="inlineRadio_'+i1+'">No</label></div></div></div><div class="col-2 ms-0 mt-1 px-2"><div class="form-check-label fs-12 float-start w-75">Only Admin <br/>Access</div><div class="mb-0"><div class="form-check form-check-inline fs-12 rdo-align"><input class="form-check-input" id="inlineRadio_'+i1+'" type="radio" name="admin_submenu['+i1+']" value="1"><label class="form-check-label" for="inlineRadio_'+i1+'">Yes</label></div><div class="form-check form-check-inline fs-12 rdo-align"><input class="form-check-input" id="inlineRadio_'+i1+'" type="radio" name="admin_submenu['+i1+']" value="0" checked><label class="form-check-label" for="inlineRadio_'+i1+'">No</label></div></div></div></li>');
    $('.tab_logic').append('<div class="ui-sortable-handle" id="addr'+(j1)+'"></div>');
    $("#sub_menu_order_"+j1).val(j1);   
    i1++; 
    j1++;

    // Reindex the input names to ensure they are sequential
    $('#sortable_submenu li').each(function(index) {
        $(this).find('input, select, textarea').each(function() {
            var name = $(this).attr('name');
            if (name) {
                var newName = name.replace(/\[\d+\]/, '[' + index + ']');
                $(this).attr('name', newName);
            }
        });
    });

    $('.select2').select2({
        escapeMarkup: function(markup) { return markup; } // Allow HTML in the dropdown
    });
    
    // Apply FontAwesome font family after Select2 initialization
    $('.select2').on('select2:open', function() {
        $('.select2-results__options').css({
            'font-family': 'FontAwesome, Arial, sans-serif',
            'text-transform': 'capitalize',
            'font-size': '12px'
        });
    });

    $('.select2').on('select2:select', function() {
        $('.select2-selection__rendered').css({
            'font-family': 'FontAwesome, Arial, sans-serif',
            'text-transform': 'capitalize',
            'font-size': '12px'
        });
    });

    // Apply styles to the initial selection
    $('.select2-selection__rendered').css({
        'font-family': 'FontAwesome, Arial, sans-serif',
        'text-transform': 'capitalize',
        'font-size': '12px'
    }); 
    setTimeout(function() {
        $('.select2-selection__rendered, .select2-results__option').css({
            'text-transform': 'capitalize',
            'font-size': '12px'
        });
    }, 1000);
}
$(function() {
    $("#sortable_submenu").sortable({
        update: function(event, ui) {
            $('#sortable_submenu li').each(function(index) {  
                $(this).find('.position').text(index + 1);
                $(this).find('input[name="sub_menu_order[]"]').val(index + 1);
                Array.from(document.getElementsByClassName("sub_menu_sequence")).forEach((v, i) => {
                    console.log(i, v);
                    v.value=i+1;
                });
            });
        }        
    });
    $("#sortable_submenu").disableSelection();
});
/*function delSubMenuRow(){
    // Check if any checkboxes are checked
    if ($("#sortable_submenu").find('input[name="delSubMenu"]:checked').length === 0) {
        alert("Please select at least one row to delete.");
        return;
    }

    $("#sortable_submenu").find('input[name="delSubMenu"]').each(function() {
        if ($(this).is(":checked")) {
            $(this).closest("li").remove();
            $('#sortable_submenu li').each(function(index) {  
                $(this).find('.position').text(index + 1);
                $(this).find('input[name="sub_menu_order[]"]').val(index + 1);

                Array.from(document.getElementsByClassName("sub_menu_sequence")).forEach((v, i) => {
                    console.log(i, v);
                    v.value=i+1;
                });
            });
        }
    });

    // Reindex the input names to ensure they are sequential
    $('#sortable_submenu li').each(function(index) {
        $(this).find('input, select, textarea').each(function() {
            var name = $(this).attr('name');
            if (name) {
                var newName = name.replace(/\[\d+\]/, '[' + index + ']');
                $(this).attr('name', newName);
            }
        });
    });
}
*/
function delSubMenuRow(){
    // Check if any checkboxes are checked
    if ($("#sortable_submenu").find('input[name="delSubMenu"]:checked').length === 0) {
        alert("Please select at least one row to delete.");
        return;
    }

    // Collect the IDs of the checked items
    var idsToDelete = [];
    $("#sortable_submenu").find('input[name="delSubMenu"]:checked').each(function() {
        var submenuId = $(this).data('sub-menu-id'); // Assuming you have a data attribute for menu_id
        if (submenuId) {
            idsToDelete.push(submenuId);
        }
    });

    // Make an AJAX call to delete the items from the database if there are IDs to delete
    if (idsToDelete.length > 0) {
        $.ajax({
            url: '{{ route("submenu.deleteSelectedSubMenuRow") }}', // Your route for deleting menus
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}', // CSRF token for security
                menu_ids: idsToDelete
            },
            success: function(response) {
                // Remove the checked items from the DOM
                $("#sortable_submenu").find('input[name="delSubMenu"]:checked').each(function() {
                    $(this).closest("li").remove();
                });

                // Reindex the remaining items
                $('#sortable_submenu li').each(function(index) {  
                    $(this).find('.position').text(index + 1);
                    $(this).find('input[name="sub_menu_order[]"]').val(index + 1);

                    Array.from(document.getElementsByClassName("sub_menu_sequence")).forEach((v, i) => {
                        v.value = i + 1;
                    });
                });

                // Reindex the input names to ensure they are sequential
                $('#sortable_submenu li').each(function(index) {
                    $(this).find('input, select, textarea').each(function() {
                        var name = $(this).attr('name');
                        if (name) {
                            var newName = name.replace(/\[\d+\]/, '[' + index + ']');
                            $(this).attr('name', newName);
                        }
                    });
                });

                alert(response.message); // Show success message
            },
            error: function(xhr) {
                alert('Failed to delete the selected menu items.');
            }
        });
    }else{
        // Remove the checked items from the DOM if no IDs to delete
        $("#sortable_submenu").find('input[name="delSubMenu"]:checked').each(function() {
            $(this).closest("li").remove();
        });

        // Reindex the remaining items
        $('#sortable_submenu li').each(function(index) {  
            $(this).find('.position').text(index + 1);
            $(this).find('input[name="sub_menu_order[]"]').val(index + 1);

            Array.from(document.getElementsByClassName("sub_menu_sequence")).forEach((v, i) => {
                v.value = i + 1;
            });
        });

        // Reindex the input names to ensure they are sequential
        $('#sortable_submenu li').each(function(index) {
            $(this).find('input, select, textarea').each(function() {
                var name = $(this).attr('name');
                if (name) {
                    var newName = name.replace(/\[\d+\]/, '[' + index + ']');
                    $(this).attr('name', newName);
                }
            });
        });
    }
}
$('#addSubMenuForm,#editSubMenuForm').on('submit', function(event) { 
    event.preventDefault(); 
    let form = $(this);
    let actionUrl = form.attr('action');
    let method = form.attr('method');
    let formData = form.serialize();
    $.ajax({
        url: actionUrl,
        method: method,
        data: formData,
        success: function(response) {
            window.location.href = '/menu/menus';  
        },
        error: function(response) { 
            console.log(response); 
            let errors = response.responseJSON.errors; 
            if(errors.sub_menu_title){
                $('#SubMenuTitleError').html('<i class="fa fa-exclamation-circle me-2"></i>'+errors.sub_menu_title[0]);
                for (let i = 0; i <= $('.tab_logic li').length; i++) {
                    //if (errors['menu_title.' + (i - 1)]) {
                        $('#sub_menu_title_' + i).removeClass("border-success");
                        $('#sub_menu_title_' + i).addClass("border-danger");
                    //} 
                }
            }else{
                $('#SubMenuTitleError').html(''); 
                for (let i = 0; i <= $('.tab_logic li').length; i++) {                   
                    $('#sub_menu_title_' + i).removeClass("border-danger");
                    $('#sub_menu_title_' + i).addClass("border-success");                    
                }
            }   
            if(errors.sub_menu_icon){
                $('#SubMenuIconError').html('<i class="fa fa-exclamation-circle me-2"></i>'+errors.sub_menu_icon[0]);
                for (let i = 0; i <= $('.tab_logic li').length; i++) {
                    //if (errors['menu_title.' + (i - 1)]) {
                        $('#sub_menu_icon_' + i).removeClass("border-success");
                        $('#sub_menu_icon_' + i).addClass("border-danger");
                    //} 
                }
            }else{
                $('#SubMenuIconError').html('');
                for (let i = 0; i <= $('.tab_logic li').length; i++) {                   
                    $('#sub_menu_icon_' + i).removeClass("border-danger");
                    $('#sub_menu_icon_' + i).addClass("border-success");                    
                }
            }
        }
    });
});

// submenu search //
$('#sub_menu_search_data').on('keyup', function() { 
    let sub_menu_search_data = $('#sub_menu_search_data').val();
    if (sub_menu_search_data === '') {
        fetchSubMenu(); // Fetch all categories if search box is empty
    } else {
        fetchSubMenu(1); // Fetch filtered categories
    }
});
$(document).on('click', '.pagination.submenus a', function(e) {
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1];
    fetchSubMenu(page);
});
function fetchSubMenu(page = 1) { 
    let sub_menu_search_data = $('#sub_menu_search_data').val();
    $.ajax({
        url: "{{ route('submenu.submenus') }}",
        type: 'GET',
        data: { sub_menu_search_data: sub_menu_search_data, page: page },
        success: function(data) {
            let rows_lbl = '';
            $('#sub-menu-data').html('');
            $('.totalSubMenus').html('');
            $('#sub-menu-data').html(data);
            if (data.submenus.data.length === 0) {
                rows_lbl = '<tr class="text-center fs-12"><td colspan="10" class="text-danger">No Data Available.</td></tr>';
            } else {
                let currentLabel = null;
                let currentMenu = null;
                $.each(data.submenus.data, function(index, submenu) {
                    /*if (currentLabel !== submenu.menu.menulabel.menu_label) {
                        currentLabel = submenu.menu.menulabel.menu_label;
                        rows_lbl += `<tr class="align-middle"><td colspan="10" class="fs-14 text-uppercase p-1 green_td"><div class="mx-2 teal-green"><span class="text-blue font-500 ">${currentLabel} : </span>${currentMenu !== submenu.menu.menu_title ? submenu.menu.menu_title : ""}</div></td></tr>`;
                    }*/
                    /*if (currentLabel !== submenu.menu.menulabel.menu_label) {
                        currentLabel = submenu.menu.menulabel.menu_label;
                        rows_lbl += `
                            <tr class="align-middle">
                                <td colspan="10" class="fs-14 text-uppercase p-1 green_td">
                                    <div class="mx-2 teal-green">
                                        <span class="text-blue font-500 ">${currentLabel} : </span>
                                        ${currentMenu !== submenu.menu.menu_title ? submenu.menu.menu_title}
                                    </div>
                                </td>
                            </tr>
                        `;
                        currentMenu = submenu.menu.menu_title;
                    } else if (currentMenu !== submenu.menu.menu_title) {
                        currentMenu = submenu.menu.menu_title;
                        rows_lbl += `
                            <tr class="align-middle">
                                <td colspan="10" class="fs-14 text-uppercase p-1 green_td">
                                    <div class="mx-2 teal-green">
                                        ${currentMenu}
                                    </div>
                                </td>
                            </tr>
                        `;
                    }*/
                    if (currentLabel !== submenu.menu.menulabel.menu_label) {
                currentLabel = submenu.menu.menulabel.menu_label;
                currentMenu = null; // Reset currentMenu when the label changes
                rows_lbl += `
                    <tr class="align-middle">
                        <td colspan="10" class="fs-14 text-uppercase p-1 green_td">
                            <div class="mx-2 teal-green">
                                <span class="text-blue font-500 ">${currentLabel} : </span>
                            </div>
                        </td>
                    </tr>
                `;
            }
            if (currentMenu !== submenu.menu.menu_title) {
                currentMenu = submenu.menu.menu_title;
                rows_lbl += `
                    <tr class="align-middle">
                        <td colspan="10" class="fs-14 text-uppercase p-1 green_td">
                            <div class="mx-2 teal-green">
                                ${currentMenu}
                            </div>
                        </td>
                    </tr>
                `;
            }
                    let createdAt = submenu.created_on ? formatDate(new Date(submenu.created_on)) : '-';
                    let updatedAt = submenu.updated_on ? formatDate(new Date(submenu.updated_on)) : '-';
                    let checkbox = '<input class="form-check-input no-radius select-item" type="checkbox" name="sub_menu_ids[]" value="' + submenu.encrypted_id + '"><label class="form-check-label" for="flexCheckDefault"></label>';                                    
                        
                    let updatedBy = submenu.updated_by ? submenu.updater.name : '-';

                    let publishIcon = submenu.publish_submenu 
                                    ? '<span class="nav-icon fs-20"><i class="fa fa-check text-success"></i></span>' 
                                    : '<span class="nav-icon fs-20"><i class="fa fa-times text-danger"></i></span>';  
                                    
                    let adminsubmenuIcon = submenu.only_admin_submenu 
                                    ? '<span class="nav-icon fs-20"><i class="fa fa-check text-success"></i></span>' 
                                    : '<span class="nav-icon fs-20"><i class="fa fa-times text-danger"></i></span>';

                    // Encrypt the category_id using Blade templating                  

                    rows_lbl +='<tr class="align-middle"><td class="text-center">' + checkbox + '</td><td class="fs-12 text-capitalize"><div class="">'+ submenu.sub_menu_title +'</div></td><td class="text-nowrap fs-16 text-center text-secondary"><i class="'+ submenu.sub_menu_icon +'"></i></td><td class="fs-12 text-center">'+ submenu.sub_menu_order +'</td><td class="text-center">'+publishIcon+'</td><td class="text-center">'+adminsubmenuIcon+'</td><td><div class="small text-body-secondary fs-13">' + createdAt + '</div><div class="fs-12 text-nowrap"> Created By : ' + submenu.creator.name + '</div></td><td><div class="small text-body-secondary fs-13">' + updatedAt + '</div><div class="fs-12 text-nowrap"> Updated By : ' + updatedBy + '</div></td></tr>';
                });
            }
            $('#sub-menu-data').html(rows_lbl);
            $('#pagination-links').html(data.pagination);
            if(sub_menu_search_data!=''){
                $('.totalSubMenus').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalSubMenus + '</span>');
            }else{
                $('.totalSubMenus').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalSubMenus + '</span>');
            }
        }
    });
}
$('#deleteSelectedSubMenus').on('click', function(event) {
    let selected = $('input[name="sub_menu_ids[]"]:checked').length;
    if (selected === 0) {
        alert('Please select at least one checkbox to delete the data.');
        event.preventDefault();
    } else {
        if (confirm('Are you sure you want to delete the selected submenu(s)?')) {
            $('#deleteSubMenuForm').submit();
        }else{
            event.preventDefault();
        }
    }
});
/* ------------------------------  S U B M E N U (S)  E N D S ------------------------------ */
/* ------------------------------  P R O J E C T ------------------------------ */
// Project Master //
$('#addProjectForm,#editProjectForm').on('submit', function(event) {
    event.preventDefault(); 
    let form = $(this);
    let actionUrl = form.attr('action');
    let method = form.attr('method');
    let formData = form.serialize();
    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');
    $.ajax({
        url: actionUrl,
        method: method,
        data: formData,
        success: function(response) {
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            window.location.href = '/project/projects';
        },
        error: function(response) {
            let errors = response.responseJSON.errors;
            if(errors.client_id){
                $('#ClientNameError').text(errors.client_id[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#ClientNameError').html('');
            }
            if(errors.project_name){
                $('#ProjectNameError').text(errors.project_name[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#ProjectNameError').html('');
            }
        }
    });
});

$('#deleteSelectedProjects').on('click', function(event) {
    let selected = $('input[name="project_ids[]"]:checked').length;
    if (selected === 0) {
        alert('Please select at least one checkbox to delete the data.');
        event.preventDefault();
    } else {
        if (confirm('Are you sure you want to delete the selected project(s)?')) {
            $('#deleteProjectForm').submit();
        }else{
            event.preventDefault();
        }
    }
});
// project search //
$('#project_search_data').on('keyup', function() { 
    let project_search_data = $('#project_search_data').val();
    if (project_search_data === '') {
        fetchProjects(); // Fetch all categories if search box is empty
    } else {
        fetchProjects(1); // Fetch filtered categories
    }
});
$(document).on('click', '.pagination.projects a', function(e) {
    $('#loader-overlay').show();
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1];
    fetchProjects(page);
});
function fetchProjects(page = 1) { 
    let project_search_data = $('#project_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');
    $.ajax({
        url: "{{ route('project.projects') }}",
        //type: 'GET',
        //data: { project_search_data: project_search_data, page: page },
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),project_search_data: project_search_data, page: page,clicked_menu: clicked_menu,clicked_submenu: clicked_submenu },
        success: function(data) {
            let rows = '';
            $('#project-data').html('');
            $('.totalProjects').html('');
            $('#project-data').html(data);
            if (data.projects.data.length === 0) {
                rows = '<tr class="text-center fs-12"><td colspan="7" class="text-danger">No Data Available.</td></tr>';
            } else {
                $.each(data.projects.data, function(index, project) {
                    let createdAt = project.created_on ? formatDate(new Date(project.created_on)) : '-';
                    let updatedAt = project.updated_on ? formatDate(new Date(project.updated_on)) : '-';
                    let checkbox = '<input class="form-check-input no-radius select-item" type="checkbox" name="project_ids[]" value="' + project.encrypted_id + '"><label class="form-check-label" for="flexCheckDprojectefault"></label>';

                    let isActiveIcon = project.project_status 
                                    ? '<span class="nav-icon fs-20"><i class="icon-md cil-toggle-on text-success"></i></span>' 
                                    : '<span class="nav-icon fs-20"><i class="icon-md cil-toggle-off text-secondary"></i></span>';                    
                        
                    let updatedBy = project.updated_by ? project.updater.name : '-';

                    // Encrypt the category_id using Blade templating
                    let editLink = '<button class="btn btn-outline-info btn-sm text-white fs-12 dropdown-toggle dropdownbtn" type="button" data-coreui-toggle="dropdown" aria-expanded="false"></button><ul class="dropdown-menu dropdown-menu-end drp-dwn border-none"><div class="spinner-border text-skyblue access-spinner me-5 text-center" role="status"></div><span class="editAccess display-none"><li class="btn btn-info btn-sm fs-12 dropdown_li"> <a class="dropdown-item fs-12 text-white drp" href="/project/editProject/'+ project.project_id +'"><span class="nav-icon me-lg-1"><i class="icon-md cil-pencil"></i></span>Edit Project</a></li></span><li><hr class="dropdown-divider"></li><div class="spinner-border text-secondary access-spinner me-5 text-center" role="status"></div><span class="viewAccess display-none"><li class="btn btn-secondary btn-sm fs-12 dropdown_li"> <a class="dropdown-item fs-12 text-white drp" href="/project/viewProject/'+project.project_id +'"><span class="nav-icon me-lg-1"><i class="icon-md cil-magnifying-glass"></i></span>View Project</a></li></span></ul>';                   

                    rows +='<tr class="align-middle"><td class="text-center">' + checkbox + '</td><td class=" fs-12">' + project.project_name + '</td><td class="text-nowrap fs-12">' + project.client.client_name + '<div class="text-info">'+"( "+project.client.company_name+" )"+'</div></td><td class="text-center">' + isActiveIcon + '</td><td><div class="small text-body-secondary fs-13">' + createdAt + '</div><div class="fs-12 text-nowrap"> Created By : ' + project.creator.name + '</div></td><td><div class="small text-body-secondary fs-13">' + updatedAt + '</div><div class="fs-12 text-nowrap"> Updated By : ' + updatedBy + '</div></td><td >' +editLink+ '</td></tr>';
                });
            }
            $('#project-data').html(rows);
            $('#loader-overlay').hide();
            var can_add = data.can_add;
            var can_edit = data.can_edit;
            var can_delete = data.can_delete;
            var can_view = data.can_view;
            PermissionButtons(can_add,can_edit,can_delete,can_view);
            $('#pagination-links').html(data.pagination);
            if(project_search_data!=''){
                $('.totalProjects').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalProjects + '</span>');
            }else{
                $('.totalProjects').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalProjects + '</span>');
            }
        }
    });
}
/* ------------------------------  P R O J E C T  M O D U L E S ------------------------------ */
// Project Master //
$('#addProjectModuleForm,#editProjectModuleForm').on('submit', function(event) {
    event.preventDefault(); 
    let form = $(this);
    let actionUrl = form.attr('action');
    let method = form.attr('method');
    let formData = form.serialize();
    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');
    $.ajax({
        url: actionUrl,
        method: method,
        data: formData,
        success: function(response) {
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            window.location.href = '/project_module/project_modules';
        },
        error: function(response) {
            let errors = response.responseJSON.errors;
            if(errors.project_id){
                $('#ProjectNameError').text(errors.project_id[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#ProjectNameError').html('');
            }
            if(errors.module_name){
                $('#ProjectModuleNameError').text(errors.module_name[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#ProjectModuleNameError').html('');
            }
        }
    });
});

$('#deleteSelectedProjectModules').on('click', function(event) {
    let selected = $('input[name="project_module_ids[]"]:checked').length;
    if (selected === 0) {
        alert('Please select at least one checkbox to delete the data.');
        event.preventDefault();
    } else {
        if (confirm('Are you sure you want to delete the selected project module(s)?')) {
            $('#deleteProjectModuleForm').submit();
        }else{
            event.preventDefault();
        }
    }
});
// project module search //
$('#project_module_search_data').on('keyup', function() { 
    let project_module_search_data = $('#project_module_search_data').val();
    if (project_module_search_data === '') {
        fetchProjectModules(); // Fetch all categories if search box is empty
    } else {
        fetchProjectModules(1); // Fetch filtered categories
    }
});
$(document).on('click', '.pagination.projectmodules a', function(e) {
    $('#loader-overlay').show();
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1];
    fetchProjectModules(page);
});
function fetchProjectModules(page = 1) { 
    let project_module_search_data = $('#project_module_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');
    $.ajax({
        url: "{{ route('project_module.project_modules') }}",
        //type: 'GET',
        //data: { project_module_search_data: project_module_search_data, page: page },
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),project_module_search_data: project_module_search_data, page: page,clicked_menu: clicked_menu,clicked_submenu: clicked_submenu },
        success: function(data) {
            let rows = '';
            $('#project-module-data').html('');
            $('.totalProjectModules').html('');
            $('#project-module-data').html(data);
            if (data.project_modules.data.length === 0) {
                rows = '<tr class="text-center fs-12"><td colspan="7" class="text-danger">No Data Available.</td></tr>';
            } else {
                /*$.each(data.project_modules.data, function(index, project_module) {
                    let createdAt = project_module.created_on ? formatDate(new Date(project_module.created_on)) : '-';
                    let updatedAt = project_module.updated_on ? formatDate(new Date(project_module.updated_on)) : '-';
                    let checkbox = '<input class="form-check-input no-radius select-item" type="checkbox" name="project_module_ids[]" value="' + project_module.encrypted_id + '"><label class="form-check-label" for="flexCheckDprojectefault"></label>';

                    let isActiveIcon = project_module.module_status 
                                    ? '<span class="nav-icon fs-20"><i class="icon-md cil-toggle-on text-success"></i></span>' 
                                    : '<span class="nav-icon fs-20"><i class="icon-md cil-toggle-off text-secondary"></i></span>';                    
                        
                    let updatedBy = project_module.updated_by 
                                ? project_module.updated_by 
                                : '-';

                    let module_desc = project_module.module_desc 
                                ? project_module.module_desc 
                                : '-';

                    // Encrypt the category_id using Blade templating
                    let editLink = '<a class="btn btn-info btn-sm text-white fs-12" href="/project_module/editProjectModule/'+ project_module.project_module_id +'"><span class="nav-icon"><i class="icon-md cil-pencil"></i></span></a>';                      

                    rows +='<tr class="align-middle"><td class="text-center">' + checkbox + '</td><td class=" fs-12">' + project_module.project.project_name + '</td><td class="fs-12">' + project_module.module_name + '</td><td class="fs-12">' + module_desc + '</td><td class="text-center">' + isActiveIcon + '</td><td><div class="small text-body-secondary fs-13">' + createdAt + '</div><div class="fs-12 text-nowrap"> Created By : ' + project_module.created_by + '</div></td><td><div class="small text-body-secondary fs-13">' + updatedAt + '</div><div class="fs-12 text-nowrap"> Updated By : ' + updatedBy + '</div></td><td >' +editLink+ '</td></tr>';
                });*/


                $.each(data.project_modules.data, function(index, project_module) {
                    rows += `<tr class="align-middle">
                            <td class="fs-14 text-capitalize p-1 green_td" colspan="7">
                                <div class="mx-3 teal-green"><span class="text-blue font-500">Project : </span> ${project_module.project_name}</div>
                            </td>
                        </tr>`;
                    if (project_module.modules.length === 0) {
                        rows += `
                            <td class="text-center text-danger" colspan="7">
                                <div class="mx-3 fs-12 text-capitalize">No module<span class="text-lowercase">(s) </span>found.</div>
                            </td>
                        `;
                    }else{
                        project_module.modules.forEach(module => {
                            console.log("module.creator ::"+module.creator);
                            let createdAt = module.created_on ? formatDate(new Date(module.created_on)) : '-';
                            let updatedAt = module.updated_on ? formatDate(new Date(module.updated_on)) : '-';

                            let checkbox = '<input class="form-check-input no-radius select-item" type="checkbox" name="project_module_ids[]" value="' + project_module.encrypted_id + '"><label class="form-check-label" for="flexCheckDprojectefault"></label>';

                            let module_desc = module.module_desc 
                                ? module.module_desc 
                                : '-';

                            //let updatedBy = module.updated_by ? module.updater.name : '-';
                            let createdBy = module.creator && module.creator.name ? module.creator.name : '-';


                            let updatedBy = module.updated_by && module.updater ? module.updater.name : '-';

                            let isActiveIcon = module.module_status 
                                    ? '<span class="nav-icon fs-20"><i class="icon-md cil-toggle-on text-success"></i></span>' 
                                    : '<span class="nav-icon fs-20"><i class="icon-md cil-toggle-off text-secondary"></i></span>';  

                            let editLink = '<a class="btn btn-info btn-sm text-white fs-12" href="/project_module/editProjectModule/'+ module.project_module_id +'"><span class="nav-icon"><i class="icon-md cil-pencil"></i></span></a>'; 

                            rows +='<tr class="align-middle"><td class="text-center">'+checkbox+'</td><td class="fs-12"><div class="">'+module.module_name+'</div></td><td class="fs-12">'+module_desc+'</td><td class="text-center">'+isActiveIcon+'</td><td><div class="small text-body-secondary fs-13">'+createdAt+'</div><div class="fs-12 text-nowrap">Created By : '+createdBy+'</div></td><td><div class="small text-body-secondary fs-13">'+updatedAt+'</div><div class="fs-12 text-nowrap">'+updatedBy+'</div></td><td>'+editLink+'</td></tr>';
                        });
                    }
                });
            }
            $('#project-module-data').html(rows);
            $('#loader-overlay').hide();
            var can_add = data.can_add;
            var can_edit = data.can_edit;
            var can_delete = data.can_delete;
            var can_view = data.can_view;
            PermissionButtons(can_add,can_edit,can_delete,can_view);
            $('#pagination-links').html(data.pagination);
            if(project_module_search_data!=''){
                $('.totalProjectModules').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalProjectModules + '</span>');
            }else{
                $('.totalProjectModules').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalProjectModules + '</span>');
            }
        }
    });
}
// Testcase Category //
$('#addTcaseCategoryForm').on('submit', function(event) {
    event.preventDefault(); 
    let form = $(this);
    let actionUrl = form.attr('action');
    let method = form.attr('method');
    let formData = form.serialize();
    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');
    console.log(formData);
    $.ajax({
        url: actionUrl,
        method: method,
        data: formData,
        success: function(response) {
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            window.location.href = '/testcase/testcase_category';
        },
        error: function(response) {
            let errors = response.responseJSON.errors;
            if(errors.tc_category){
                $('#TestCaseCtegoryError').text(errors.tc_category[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#TestCaseCtegoryError').html('');
            }
        }
    });
});
$(document).on('click', '.edit-tcase_category-label', function(event) {  
    $('#tc_category_name').val('');
    $('.savebtn').removeAttr('disabled');    
    event.preventDefault(); 
    $('#modalLoader').removeClass('display-none');
    var tcCategoryID = $(this).data('id');
    var url = '{{ route("testcase.editTcaseCategory", ":tc_category_id") }}'.replace(':tc_category_id', tcCategoryID);        
    $("#editTcaseCategoryModal").modal('show');
    $.ajax({
        url: url,
        method: 'GET',
        success: function(data) {
            $('#tc_category_name').val(data.tc_category);
//            $('#editTcaseCategoryModal').modal('show');
            $('#modalLoader').addClass('display-none');
            $('#editTcaseCategoryForm').attr('action', '{{ route("testcase.editTcaseCategory", ":tc_category_id") }}'.replace(':tc_category_id', tcCategoryID));
        }
    });
});
$('#editTcaseCategoryForm').on('submit', function(event) {
    event.preventDefault(); 
    let form = $(this);
    let actionUrl = form.attr('action');
    let method = form.attr('method');
    let formData = form.serialize();
    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');
    console.log(formData);
    $.ajax({
        url: actionUrl,
        method: method,
        data: formData,
        success: function(response) {
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
//            window.location.href = '/testcase/testcase_category';
            fetchTestcaseCategory();
            // Extract ID from form action URL
            let actionUrl = $('#editTcaseCategoryForm').attr('action');
            let tcCategoryID = actionUrl.split('/').pop(); // Get last part of URL as ID
            let row = $("a[data-id='" + tcCategoryID + "']").closest('tr');           
            $('#editTcaseCategoryModal').modal('hide'); // Close modal
        },
        error: function(response) {
            let errors = response.responseJSON.errors;
            if(errors.tc_category_name){
                $('#TestCaseEditCtegoryError').text(errors.tc_category_name[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#TestCaseEditCtegoryError').html('');
            }
        }
    });
});
$('#deleteSelectedTcaseCategory').on('click', function(event) {
    let selected = $('input[name="tc_category_ids[]"]:checked').length;
    if (selected === 0) {
        alert('Please select at least one checkbox to delete the data.');
        event.preventDefault();
    } else {
        if (confirm('Are you sure you want to delete the selected testcase category(s)?')) {
            $('#deleteTcaseCategoryForm').submit();
        }else{
            event.preventDefault();
        }
    }
});
// testcase category search //
$('#tcase_category_search_data').on('keyup', function() { 
    let tcase_category_search_data = $('#tcase_category_search_data').val();
    if (tcase_category_search_data === '') {
        fetchTestcaseCategory(); // Fetch all categories if search box is empty
    } else {
        fetchTestcaseCategory(1); // Fetch filtered categories
    }
});
$(document).on('click', '.pagination.tc_categories a', function(e) {
    $('#loader-overlay').show();
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1];
    fetchTestcaseCategory(page);
});
function fetchTestcaseCategory(page = 1) { 
    let tcase_category_search_data = $('#tcase_category_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');
    $.ajax({
        url: "{{ route('testcase.testcase_category') }}",
        //type: 'GET',
        //data: { tcase_category_search_data: tcase_category_search_data, page: page },
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),tcase_category_search_data: tcase_category_search_data, page: page,clicked_menu: clicked_menu,clicked_submenu: clicked_submenu },
        success: function(data) {
            let rows = '';
            $('#tc-categories-data').html('');
            $('.totalTcaseCategory').html('');
            $('#tc-categories-data').html(data);
            if (data.testcase_categories.data.length === 0) {
                rows = '<tr class="text-center fs-12"><td colspan="5" class="text-danger">No Data Available.</td></tr>';
            } else {
                $.each(data.testcase_categories.data, function(index, testcase_category) {
                    let createdAt = testcase_category.created_on ? formatDate(new Date(testcase_category.created_on)) : '-';
                    let updatedAt = testcase_category.updated_on ? formatDate(new Date(testcase_category.updated_on)) : '-';
                    let checkbox = '<input class="form-check-input no-radius select-item" type="checkbox" name="tc_category_ids[]" value="' + testcase_category.encrypted_id + '"><label class="form-check-label" for="flexCheckDefault"></label>';                   
                        
                    let updatedBy = testcase_category.updated_by ? testcase_category.updater.name : '-';       
                    
                    let editLink = '<a href="#" class="btn btn-info btn-sm text-white fs-12 edit-tcase_category-label" data-id="' + testcase_category.tc_category_id + '"><span class="nav-icon"><i class="icon-md cil-pencil"></i></span></a>';

                    rows +='<tr class="align-middle"><td class="text-center">' + checkbox + '</td><td class=" fs-12 text-uppercase">' + testcase_category.tc_category + '</td><td><div class="small text-body-secondary fs-13">' + createdAt + '</div><div class="fs-12 text-nowrap"> Created By : ' + testcase_category.creator.name + '</div></td><td><div class="small text-body-secondary fs-13">' + updatedAt + '</div><div class="fs-12 text-nowrap"> Updated By : ' + updatedBy + '</div></td><td >' +editLink+ '</td></tr>';
                });
            }
            $('#tc-categories-data').html(rows);
            $('#loader-overlay').hide();
            var can_add = data.can_add;
            var can_edit = data.can_edit;
            var can_delete = data.can_delete;
            var can_view = data.can_view;
            PermissionButtons(can_add,can_edit,can_delete,can_view);
            $('#pagination-links').html(data.pagination);
            if(tcase_category_search_data!=''){
                $('.totalTcaseCategory').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalTcaseCategory + '</span>');
            }else{
                $('.totalTcaseCategory').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalTcaseCategory + '</span>');
            }
        }
    });
}

// Testcase Priority //
$('#addTcasePriorityForm').on('submit', function(event) {
    event.preventDefault(); 
    let form = $(this);
    let actionUrl = form.attr('action');
    let method = form.attr('method');
    let formData = form.serialize();
    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');
    console.log(formData);
    $.ajax({
        url: actionUrl,
        method: method,
        data: formData,
        success: function(response) {
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            window.location.href = '/testcase/testcase_priority';
        },
        error: function(response) {
            let errors = response.responseJSON.errors;
            if(errors.tcase_priority){
                $('#TestCasePriorityError').text(errors.tcase_priority[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#TestCasePriorityError').html('');
            }
        }
    });
});
$(document).on('click', '.edit-tcase_priority-label', function(event) {  
    $('#tcase_priority_edit').val('');
    $('.savebtn').removeAttr('disabled');
    event.preventDefault(); 
    $('#modalLoader').removeClass('display-none');
    var tcPriorityID = $(this).data('id');
    var url = '{{ route("testcase.editTcasePriority", ":tcase_pri_id") }}'.replace(':tcase_pri_id', tcPriorityID);        
    $('#editTcasePriorityModal').modal('show');
    $.ajax({
        url: url,
        method: 'GET',
        success: function(data) {
            $('#tcase_priority_edit').val(data.tcase_priority);
//            $('#editTcasePriorityModal').modal('show');
$('#modalLoader').addClass('display-none');
            $('#editTcasePriorityForm').attr('action', '{{ route("testcase.editTcasePriority", ":tcase_pri_id") }}'.replace(':tcase_pri_id', tcPriorityID));
        }
    });
});
$('#editTcasePriorityForm').on('submit', function(event) {
    event.preventDefault(); 
    let form = $(this);
    let actionUrl = form.attr('action');
    let method = form.attr('method');
    let formData = form.serialize();
    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');
    console.log(formData);
    $.ajax({
        url: actionUrl,
        method: method,
        data: formData,
        success: function(response) {
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
//            window.location.href = '/testcase/testcase_priority';
            fetchTestcasePriority();
            // Extract ID from form action URL
            let actionUrl = $('#editTcasePriorityForm').attr('action');
            let tcPriorityID = actionUrl.split('/').pop(); // Get last part of URL as ID
            let row = $("a[data-id='" + tcPriorityID + "']").closest('tr');          
            $('#editTcasePriorityModal').modal('hide'); // Close modal
        },
        error: function(response) {
            let errors = response.responseJSON.errors;
            if(errors.tcase_priority_edit){
                $('#TestCaseEditPriorityError').text(errors.tcase_priority_edit[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#TestCaseEditPriorityError').html('');
            }
        }
    });
});
$('#deleteSelectedTcasePriority').on('click', function(event) {
    let selected = $('input[name="tcase_pri_ids[]"]:checked').length;
    if (selected === 0) {
        alert('Please select at least one checkbox to delete the data.');
        event.preventDefault();
    } else {
        if (confirm('Are you sure you want to delete the selected testcase Priority(s)?')) {
            $('#deleteTcasePriorityForm').submit();
        }else{
            event.preventDefault();
        }
    }
});
// testcase priority search //
$('#tcase_priority_search_data').on('keyup', function() { 
    let tcase_priority_search_data = $('#tcase_priority_search_data').val();
    if (tcase_priority_search_data === '') {
        fetchTestcasePriority(); // Fetch all categories if search box is empty
    } else {
        fetchTestcasePriority(1); // Fetch filtered categories
    }
});
$(document).on('click', '.pagination.tc_priorities a', function(e) {
    $('#loader-overlay').show();
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1];
    fetchTestcasePriority(page);
});
function fetchTestcasePriority(page = 1) { 
    let tcase_priority_search_data = $('#tcase_priority_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');
    $.ajax({
        url: "{{ route('testcase.testcase_priority') }}",
        //type: 'GET',
        //data: { tcase_priority_search_data: tcase_priority_search_data, page: page },
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),tcase_priority_search_data: tcase_priority_search_data, page: page,clicked_menu: clicked_menu,clicked_submenu: clicked_submenu },
        success: function(data) {
            let rows = '';
            $('#tc-priorities-data').html('');
            $('.totalTcasePriority').html('');
            $('#tc-priorities-data').html(data);
            if (data.testcase_priorities.data.length === 0) {
                rows = '<tr class="text-center fs-12"><td colspan="5" class="text-danger">No Data Available.</td></tr>';
            } else {
                $.each(data.testcase_priorities.data, function(index, testcase_priority) {
                    let createdAt = testcase_priority.created_on ? formatDate(new Date(testcase_priority.created_on)) : '-';
                    let updatedAt = testcase_priority.updated_on ? formatDate(new Date(testcase_priority.updated_on)) : '-';
                    let checkbox = '<input class="form-check-input no-radius select-item" type="checkbox" name="tcase_pri_ids[]" value="' + testcase_priority.encrypted_id + '"><label class="form-check-label" for="flexCheckDefault"></label>';                   
                        
                    let updatedBy = testcase_priority.updated_by ? testcase_priority.updater.name : '-';       
                    
                    let editLink = '<div class="spinner-border text-skyblue access-spinner me-5 text-center" role="status"></div><span class="editAccess display-none"><a href="#" class="btn btn-info btn-sm text-white fs-12 edit-tcase_priority-label" data-id="' + testcase_priority.tcase_pri_id + '"><span class="nav-icon"><i class="icon-md cil-pencil"></i></span></a></span>';

                    rows +='<tr class="align-middle"><td class="text-center">' + checkbox + '</td><td class=" fs-12 text-uppercase">' + testcase_priority.tcase_priority + '</td><td><div class="small text-body-secondary fs-13">' + createdAt + '</div><div class="fs-12 text-nowrap"> Created By : ' + testcase_priority.creator.name + '</div></td><td><div class="small text-body-secondary fs-13">' + updatedAt + '</div><div class="fs-12 text-nowrap"> Updated By : ' + updatedBy + '</div></td><td >' +editLink+ '</td></tr>';
                });
            }
            $('#tc-priorities-data').html(rows);
            $('#loader-overlay').hide();
            var can_add = data.can_add;
            var can_edit = data.can_edit;
            var can_delete = data.can_delete;
            var can_view = data.can_view;
            PermissionButtons(can_add,can_edit,can_delete,can_view);
            $('#pagination-links').html(data.pagination);
            if(tcase_priority_search_data!=''){
                $('.totalTcasePriority').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalTcasePriority + '</span>');
            }else{
                $('.totalTcasePriority').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalTcasePriority + '</span>');
            }
        }
    });
}

// Execution Status //
$('#addTestcaseStatusForm').on('submit', function(event) {
    event.preventDefault(); 
    let form = $(this);
    let actionUrl = form.attr('action');
    let method = form.attr('method');
    let formData = form.serialize();
    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');
    $.ajax({
        url: actionUrl,
        method: method,
        data: formData,
        success: function(response) {
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            window.location.href = '/testcase/testcase_status';
        },
        error: function(response) {
            let errors = response.responseJSON.errors;
            if(errors.testcase_status){
                $('#TcaseStatusError').text(errors.testcase_status[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#TcaseStatusError').html('');
            }
        }
    });
});
$(document).on('click', '.edit-testcase-status-label', function(event) {  
    $('#testcase_status_edit').val('');
    $('.savebtn').removeAttr('disabled');
    event.preventDefault(); 
    $('#modalLoader').removeClass('display-none');
    var ExStatusID = $(this).data('id');
    $('#testcase_status_edit').val('');
    var url = '{{ route("testcase.editTestcaseStatus", ":testcase_status_id") }}'.replace(':testcase_status_id', ExStatusID);  
    $('#editTestcaseStatusModal').modal('show');      
    $.ajax({
        url: url,
        method: 'GET',
        success: function(data) {
            $('#testcase_status_edit').val(data.testcase_status);
//            $('#editTestcaseStatusModal').modal('show');
$('#modalLoader').addClass('display-none');
            $('#editTestcaseStatusForm').attr('action', '{{ route("testcase.editTestcaseStatus", ":testcase_status_id") }}'.replace(':testcase_status_id', ExStatusID));
        }
    });
});
$('#editTestcaseStatusForm').on('submit', function(event) {
    event.preventDefault(); 
    let form = $(this);
    let actionUrl = form.attr('action');
    let method = form.attr('method');
    let formData = form.serialize();
    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');
    $.ajax({
        url: actionUrl,
        method: method,
        data: formData,
        success: function(response) {
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
//            window.location.href = '/execution/execution_status';
            fetchTestcaseStatus();
            // Extract ID from form action URL
            let actionUrl = $('#editTestcaseStatusForm').attr('action');
            let TcStatusID = actionUrl.split('/').pop(); // Get last part of URL as ID
            let row = $("a[data-id='" + TcStatusID + "']").closest('tr'); 
            $('#editTestcaseStatusModal').modal('hide'); // Close modal
        },
        error: function(response) {
            let errors = response.responseJSON.errors;
            if(errors.testcase_status_edit){
                $('#TestcaseEditStatusError').text(errors.testcase_status_edit[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#TestcaseEditStatusError').html('');
            }
        }
    });
});
$('#deleteSelectedTestcaseStatus').on('click', function(event) {
    let selected = $('input[name="testcase_status_ids[]"]:checked').length;
    if (selected === 0) {
        alert('Please select at least one checkbox to delete the data.');
        event.preventDefault();
    } else {
        if (confirm('Are you sure you want to delete the selected testcase status(es)?')) {
            $('#deleteTestcaseStatusForm').submit();
        }else{
            event.preventDefault();
        }
    }
});
// testcase priority search //
$('#testcase_status_search_data').on('keyup', function() { 
    let testcase_status_search_data = $('#testcase_status_search_data').val();
    if (testcase_status_search_data === '') {
        fetchTestcaseStatus(); // Fetch all categories if search box is empty
    } else {
        fetchTestcaseStatus(1); // Fetch filtered categories
    }
});
$(document).on('click', '.pagination.exe_status a', function(e) {
    $('#loader-overlay').show();
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1];
    fetchTestcaseStatus(page);
});
function fetchTestcaseStatus(page = 1) { 
    let testcase_status_search_data = $('#testcase_status_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');
    $.ajax({
        url: "{{ route('testcase.testcase_status') }}",
        //type: 'GET',
        //data: { testcase_status_search_data: testcase_status_search_data, page: page },
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),testcase_status_search_data: testcase_status_search_data, page: page,clicked_menu: clicked_menu,clicked_submenu: clicked_submenu },
        success: function(data) {
            let rows = '';
            $('#tcase-status-data').html('');
            $('.totalTestcaseStatus').html('');
            $('#tcase-status-data').html(data);
            if (data.testcase_status.data.length === 0) {
                rows = '<tr class="text-center fs-12"><td colspan="5" class="text-danger">No Data Available.</td></tr>';
            } else {
                $.each(data.testcase_status.data, function(index, tcase_sta) {
                    let createdAt = tcase_sta.created_on ? formatDate(new Date(tcase_sta.created_on)) : '-';
                    let updatedAt = tcase_sta.updated_on ? formatDate(new Date(tcase_sta.updated_on)) : '-';
                    let checkbox = '<input class="form-check-input no-radius select-item" type="checkbox" name="testcase_status_ids[]" value="' + tcase_sta.encrypted_id + '"><label class="form-check-label" for="flexCheckDefault"></label>';                   
                        
                    let updatedBy = tcase_sta.updated_by ? tcase_sta.updater.name : '-';       
                    
                    let editLink = '<div class="spinner-border text-skyblue access-spinner me-5 text-center" role="status"></div><span class="editAccess display-none"><a href="#" class="btn btn-info btn-sm text-white fs-12 edit-testcase-status-label" data-id="' + tcase_sta.testcase_status_id + '"><span class="nav-icon"><i class="icon-md cil-pencil"></i></span></a></span>';

                    rows +='<tr class="align-middle"><td class="text-center">' + checkbox + '</td><td class=" fs-12 text-uppercase">' + tcase_sta.testcase_status + '</td><td><div class="small text-body-secondary fs-13">' + createdAt + '</div><div class="fs-12 text-nowrap"> Created By : ' + tcase_sta.creator.name + '</div></td><td><div class="small text-body-secondary fs-13">' + updatedAt + '</div><div class="fs-12 text-nowrap"> Updated By : ' + updatedBy + '</div></td><td >' +editLink+ '</td></tr>';
                });
            }
            $('#tcase-status-data').html(rows);
            $('#loader-overlay').hide();
            var can_add = data.can_add;
            var can_edit = data.can_edit;
            var can_delete = data.can_delete;
            var can_view = data.can_view;
            PermissionButtons(can_add,can_edit,can_delete,can_view);
            $('#pagination-links').html(data.pagination);
            if(testcase_status_search_data!=''){
                $('.totalTestcaseStatus').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalTestcaseStatus + '</span>');
            }else{
                $('.totalTestcaseStatus').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalTestcaseStatus + '</span>');
            }
        }
    });
}

// Defect Priority //
$('#addDefectPriorityForm').on('submit', function(event) {
    event.preventDefault(); 
    let form = $(this);
    let actionUrl = form.attr('action');
    let method = form.attr('method');
    let formData = form.serialize();
    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');
    $.ajax({
        url: actionUrl,
        method: method,
        data: formData,
        success: function(response) {
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            window.location.href = '/defect/defect_priority';
        },
        error: function(response) {
            let errors = response.responseJSON.errors;
            if(errors.defect_priority){
                $('#DefPriorityError').text(errors.defect_priority[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#DefPriorityError').html('');
            }
        }
    });
});
$(document).on('click', '.edit-defect-priority-label', function(event) {  
    $('.savebtn').removeAttr('disabled');
    event.preventDefault(); 
    $('#modalLoader').removeClass('display-none');
    var defPrioID = $(this).data('id'); 
    $('#defect_priority_edit').val('');
    var url = '{{ route("defect.editDefectPriority", ":defect_pri_id") }}'.replace(':defect_pri_id', defPrioID);        
    $('#editDefectPriorityModal').modal('show');
    $.ajax({
        url: url,
        method: 'GET',
        success: function(data) { 
            $('#defect_priority_edit').val(data.defect_priority);
//            $('#editDefectPriorityModal').modal('show');
$('#modalLoader').addClass('display-none');
            $('#editDefectPriorityForm').attr('action', '{{ route("defect.editDefectPriority", ":defect_pri_id") }}'.replace(':defect_pri_id', defPrioID));
        }
    });
});
$('#editDefectPriorityForm').on('submit', function(event) {
    event.preventDefault(); 
    let form = $(this);
    let actionUrl = form.attr('action');
    let method = form.attr('method');
    let formData = form.serialize();
    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');
    $.ajax({
        url: actionUrl,
        method: method,
        data: formData,
        success: function(response) {
            
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
//            window.location.href = '/defect/defect_priority';
fetchDefectPriority();
            // Extract ID from form action URL
            let actionUrl = $('#editDefectPriorityForm').attr('action');
            let defPrioID = actionUrl.split('/').pop(); // Get last part of URL as ID
            let row = $("a[data-id='" + defPrioID + "']").closest('tr');           
            $('#editDefectPriorityModal').modal('hide'); // Close modal
        },
        error: function(response) {
            let errors = response.responseJSON.errors;
            if(errors.defect_priority_edit){
                $('#DefectEditPriorityError').text(errors.defect_priority_edit[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#DefectEditPriorityError').html('');
            }
        }
    });
});
$('#deleteSelectedDefectPriority').on('click', function(event) {
    let selected = $('input[name="defect_pri_ids[]"]:checked').length;
    if (selected === 0) {
        alert('Please select at least one checkbox to delete the data.');
        event.preventDefault();
    } else {
        if (confirm('Are you sure you want to delete the selected defect priority(ies)?')) {
            $('#deleteDefectPriorityForm').submit();
        }else{
            event.preventDefault();
        }
    }
});
// testcase priority search //
$('#defect_priority_search_data').on('keyup', function() { 
    let defect_priority_search_data = $('#defect_priority_search_data').val();
    if (defect_priority_search_data === '') {
        fetchDefectPriority(); // Fetch all categories if search box is empty
    } else {
        fetchDefectPriority(1); // Fetch filtered categories
    }
});
$(document).on('click', '.pagination.defect_priority a', function(e) {
    $('#loader-overlay').show();
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1];
    fetchDefectPriority(page);
});
function fetchDefectPriority(page = 1) { 
    let defect_priority_search_data = $('#defect_priority_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');
    $.ajax({
        url: "{{ route('defect.defect_priority') }}",
        //type: 'GET',
        //data: { defect_priority_search_data: defect_priority_search_data, page: page },
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),defect_priority_search_data: defect_priority_search_data, page: page,clicked_menu: clicked_menu,clicked_submenu: clicked_submenu },
        success: function(data) {
            let rows = '';
            $('#def-priority-data').html('');
            $('.totalDefectPriorities').html('');
            $('#def-priority-data').html(data);
            if (data.defect_priorities.data.length === 0) {
                rows = '<tr class="text-center fs-12"><td colspan="5" class="text-danger">No Data Available.</td></tr>';
            } else {
                $.each(data.defect_priorities.data, function(index, defect_priority) {
                    let createdAt = defect_priority.created_on ? formatDate(new Date(defect_priority.created_on)) : '-';
                    let updatedAt = defect_priority.updated_on ? formatDate(new Date(defect_priority.updated_on)) : '-';
                    let checkbox = '<input class="form-check-input no-radius select-item" type="checkbox" name="defect_pri_ids[]" value="' + defect_priority.encrypted_id + '"><label class="form-check-label" for="flexCheckDefault"></label>';                   
                        
                    //let updatedBy = defect_priority.updated_by ? defect_priority.updated_by : '-';  
                    let updatedBy = defect_priority.updated_by ? defect_priority.updater.name : '-';     
                    
                    let editLink = '<div class="spinner-border text-skyblue access-spinner me-5 text-center" role="status"></div><span class="editAccess display-none"><a href="#" class="btn btn-info btn-sm text-white fs-12 edit-defect-priority-label" data-id="' + defect_priority.defect_pri_id + '"><span class="nav-icon"><i class="icon-md cil-pencil"></i></span></a></span>';

                    rows +='<tr class="align-middle"><td class="text-center">' + checkbox + '</td><td class=" fs-12 text-uppercase">' + defect_priority.defect_priority + '</td><td><div class="small text-body-secondary fs-13">' + createdAt + '</div><div class="fs-12 text-nowrap"> Created By : ' + defect_priority.creator.name + '</div></td><td><div class="small text-body-secondary fs-13">' + updatedAt + '</div><div class="fs-12 text-nowrap"> Updated By : ' + updatedBy + '</div></td><td >' +editLink+ '</td></tr>';
                });
            }
            $('#def-priority-data').html(rows);
            $('#loader-overlay').hide();
            var can_add = data.can_add;
            var can_edit = data.can_edit;
            var can_delete = data.can_delete;
            var can_view = data.can_view;
            PermissionButtons(can_add,can_edit,can_delete,can_view);
            $('#pagination-links').html(data.pagination);
            if(defect_priority_search_data!=''){
                $('.totalDefectPriorities').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalDefectPriorities + '</span>');
            }else{
                $('.totalDefectPriorities').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalDefectPriorities + '</span>');
            }
        }
    });
}
// Defect Severity //
$('#addDefectSeverityForm').on('submit', function(event) {
    event.preventDefault(); 
    let form = $(this);
    let actionUrl = form.attr('action');
    let method = form.attr('method');
    let formData = form.serialize();
    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');
    $.ajax({
        url: actionUrl,
        method: method,
        data: formData,
        success: function(response) {
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            window.location.href = '/defect/defect_severity';
        },
        error: function(response) {
            let errors = response.responseJSON.errors;
            if(errors.defect_severity){
                $('#DefSeverityError').text(errors.defect_severity[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#DefSeverityError').html('');
            }
        }
    });
});
$(document).on('click', '.edit-defect-severity-label', function(event) {  
    $('.savebtn').removeAttr('disabled');
    event.preventDefault(); 
    $('#modalLoader').removeClass('display-none');
    var defSeverID = $(this).data('id'); 
    $('#defect_severity_edit').val('');
    var url = '{{ route("defect.editDefectSeverity", ":defect_sev_id") }}'.replace(':defect_sev_id', defSeverID);  
    $('#editDefectSeverityModal').modal('show');      
    $.ajax({
        url: url,
        method: 'GET',
        success: function(data) { 
            $('#defect_severity_edit').val(data.defect_severity);
//            $('#editDefectSeverityModal').modal('show');
$('#modalLoader').addClass('display-none');
            $('#editDefectSeverityForm').attr('action', '{{ route("defect.editDefectSeverity", ":defect_sev_id") }}'.replace(':defect_sev_id', defSeverID));
        }
    });
});
$('#editDefectSeverityForm').on('submit', function(event) {
    event.preventDefault(); 
    let form = $(this);
    let actionUrl = form.attr('action');
    let method = form.attr('method');
    let formData = form.serialize();
    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');
    $.ajax({
        url: actionUrl,
        method: method,
        data: formData,
        success: function(response) {
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
//            window.location.href = '/defect/defect_severity';
            fetchDefectSeverity();
            // Extract ID from form action URL
            let actionUrl = $('#editDefectSeverityForm').attr('action');
            let defSeverID = actionUrl.split('/').pop(); // Get last part of URL as ID
            let row = $("a[data-id='" + defSeverID + "']").closest('tr');      
            $('#editDefectSeverityModal').modal('hide'); // Close modal
        },
        error: function(response) {
            let errors = response.responseJSON.errors;
            if(errors.defect_severity_edit){
                $('#DefectEditSeverityError').text(errors.defect_severity_edit[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#DefectEditSeverityError').html('');
            }
        }
    });
});
$('#deleteSelectedDefectSeverity').on('click', function(event) {
    let selected = $('input[name="defect_sev_ids[]"]:checked').length;
    if (selected === 0) {
        alert('Please select at least one checkbox to delete the data.');
        event.preventDefault();
    } else {
        if (confirm('Are you sure you want to delete the selected defect severity(ies)?')) {
            $('#deleteDefectSeverityForm').submit();
        }else{
            event.preventDefault();
        }
    }
});
// testcase priority search //
$('#defect_severity_search_data').on('keyup', function() { 
    let defect_severity_search_data = $('#defect_severity_search_data').val();
    if (defect_severity_search_data === '') {
        fetchDefectSeverity(); // Fetch all categories if search box is empty
    } else {
        fetchDefectSeverity(1); // Fetch filtered categories
    }
});
$(document).on('click', '.pagination.defect_severity a', function(e) {
    $('#loader-overlay').show();
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1];
    fetchDefectSeverity(page);
});
function fetchDefectSeverity(page = 1) { 
    let defect_severity_search_data = $('#defect_severity_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');
    $.ajax({
        url: "{{ route('defect.defect_severity') }}",
        //type: 'GET',
        //data: { defect_severity_search_data: defect_severity_search_data, page: page },
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),defect_severity_search_data: defect_severity_search_data, page: page,clicked_menu: clicked_menu,clicked_submenu: clicked_submenu },
        success: function(data) {
            let rows = '';
            $('#def-severity-data').html('');
            $('.totalDefectSeverities').html('');
            $('#def-severity-data').html(data);
            if (data.defect_severities.data.length === 0) {
                rows = '<tr class="text-center fs-12"><td colspan="5" class="text-danger">No Data Available.</td></tr>';
            } else {
                $.each(data.defect_severities.data, function(index, defect_severity) {
                    let createdAt = defect_severity.created_on ? formatDate(new Date(defect_severity.created_on)) : '-';
                    let updatedAt = defect_severity.updated_on ? formatDate(new Date(defect_severity.updated_on)) : '-';
                    let checkbox = '<input class="form-check-input no-radius select-item" type="checkbox" name="defect_sev_ids[]" value="' + defect_severity.encrypted_id + '"><label class="form-check-label" for="flexCheckDefault"></label>';                   
                        
                    let updatedBy = defect_severity.updated_by 
                                ? defect_severity.updater.name 
                                : '-';       
                    
                    let editLink = '<a href="#" class="btn btn-info btn-sm text-white fs-12 edit-defect-severity-label" data-id="' + defect_severity.defect_sev_id + '"><span class="nav-icon"><i class="icon-md cil-pencil"></i></span></a>';

                    rows +='<tr class="align-middle"><td class="text-center">' + checkbox + '</td><td class=" fs-12 text-uppercase">' + defect_severity.defect_severity + '</td><td><div class="small text-body-secondary fs-13">' + createdAt + '</div><div class="fs-12 text-nowrap"> Created By : ' + defect_severity.creator.name + '</div></td><td><div class="small text-body-secondary fs-13">' + updatedAt + '</div><div class="fs-12 text-nowrap"> Updated By : ' + updatedBy + '</div></td><td >' +editLink+ '</td></tr>';
                });
            }
            $('#def-severity-data').html(rows);
            $('#loader-overlay').hide();
            var can_add = data.can_add;
            var can_edit = data.can_edit;
            var can_delete = data.can_delete;
            var can_view = data.can_view;
            PermissionButtons(can_add,can_edit,can_delete,can_view);
            $('#pagination-links').html(data.pagination);
            if(defect_severity_search_data!=''){
                $('.totalDefectSeverities').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalDefectSeverities + '</span>');
            }else{
                $('.totalDefectSeverities').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalDefectSeverities + '</span>');
            }
        }
    });
}
// Defect Status //
$('#addDefectStatusForm').on('submit', function(event) {
    event.preventDefault(); 
    let form = $(this);
    let actionUrl = form.attr('action');
    let method = form.attr('method');
    let formData = form.serialize();
    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');
    $.ajax({
        url: actionUrl,
        method: method,
        data: formData,
        success: function(response) {
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            window.location.href = '/defect/defect_status';
        },
        error: function(response) {
            let errors = response.responseJSON.errors;
            if(errors.defect_status){
                $('#DefStatusError').text(errors.defect_status[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#DefStatusError').html('');
            }
        }
    });
});
$(document).on('click', '.edit-defect-status-label', function(event) {  
    $('.savebtn').removeAttr('disabled');
    event.preventDefault(); 
    $('#modalLoader').removeClass('display-none');
    var defStatusID = $(this).data('id'); 
    $('#defect_status_edit').val('');
    var url = '{{ route("defect.editDefectStatus", ":defect_status_id") }}'.replace(':defect_status_id', defStatusID);        
    $('#editDefectStatusModal').modal('show');
    $.ajax({
        url: url,
        method: 'GET',
        success: function(data) { 
            $('#defect_status_edit').val(data.defect_status);
//            $('#editDefectStatusModal').modal('show');
$('#modalLoader').addClass('display-none');
            $('#editDefectStatusForm').attr('action', '{{ route("defect.editDefectStatus", ":defect_status_id") }}'.replace(':defect_status_id', defStatusID));
        }
    });
});
$('#editDefectStatusForm').on('submit', function(event) {
    event.preventDefault(); 
    let form = $(this);
    let actionUrl = form.attr('action');
    let method = form.attr('method');
    let formData = form.serialize();
    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');
    $.ajax({
        url: actionUrl,
        method: method,
        data: formData,
        success: function(response) {
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
//            window.location.href = '/defect/defect_status';
            fetchDefectStatus();
            // Extract ID from form action URL
            let actionUrl = $('#editDefectStatusForm').attr('action');
            let defStatusID = actionUrl.split('/').pop(); // Get last part of URL as ID
            let row = $("a[data-id='" + defStatusID + "']").closest('tr');          
            $('#editDefectStatusModal').modal('hide'); // Close modal
        },
        error: function(response) {
            let errors = response.responseJSON.errors;
            if(errors.defect_status_edit){
                $('#DefectEditStatusError').text(errors.defect_status_edit[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#DefectEditStatusError').html('');
            }
        }
    });
});
$('#deleteSelectedDefectStatus').on('click', function(event) {
    let selected = $('input[name="defect_status_ids[]"]:checked').length;
    if (selected === 0) {
        alert('Please select at least one checkbox to delete the data.');
        event.preventDefault();
    } else {
        if (confirm('Are you sure you want to delete the selected defect status(es)?')) {
            $('#deleteDefectStatusForm').submit();
        }else{
            event.preventDefault();
        }
    }
});
// Defect type //
$("#addDefectTypeForm").on('submit', function(event) {
    event.preventDefault(); 
    let form = $(this);
    let actionUrl = form.attr('action');
    let method = form.attr('method');
    let formData = form.serialize();
    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');
    $.ajax({
        url: actionUrl,
        method: method,
        data: formData,
        success: function(response) {
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            window.location.href = '/defect/defect_type';
        },
        error: function(response) {
            let errors = response.responseJSON.errors;
            if(errors.defect_type){
                $('#DefTypeError').text(errors.defect_type[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#DefTypeError').html('');
            }
        }
    });
});
$(document).on('click', '.edit-defect-type-label', function(event) { 
    $('.savebtn').removeAttr('disabled'); 
    event.preventDefault(); 
    $('#modalLoader').removeClass('display-none');
    var defTypeID = $(this).data('id'); 
    $('#defect_type_edit').val('');
    var url = '{{ route("defect.editDefectType", ":defect_type_id") }}'.replace(':defect_type_id', defTypeID);      
    $('#editDefectTypeModal').modal('show');  
    $.ajax({
        url: url,
        method: 'GET',
        success: function(data) { 
            $('#defect_type_edit').val(data.defect_type);
//            $('#editDefectTypeModal').modal('show');
$('#modalLoader').addClass('display-none');
            $('#editDefectTypeForm').attr('action', '{{ route("defect.editDefectType", ":defect_type_id") }}'.replace(':defect_type_id', defTypeID));
        }
    });
});
$('#editDefectTypeForm').on('submit', function(event) {
    event.preventDefault(); 
    let form = $(this);
    let actionUrl = form.attr('action');
    let method = form.attr('method');
    let formData = form.serialize();
    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');
    $.ajax({
        url: actionUrl,
        method: method,
        data: formData,
        success: function(response) {
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
//            window.location.href = '/defect/defect_type';
            fetchDefectType();
            // Extract ID from form action URL
            let actionUrl = $('#editDefectTypeForm').attr('action');
            let defTypeID = actionUrl.split('/').pop(); // Get last part of URL as ID
            let row = $("a[data-id='" + defTypeID + "']").closest('tr');         
            $('#editDefectTypeModal').modal('hide'); // Close modal
        },
        error: function(response) {
            let errors = response.responseJSON.errors;
            if(errors.defect_type_edit){
                $('#DefectEditTypeError').text(errors.defect_type_edit[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#DefectEditTypeError').html('');
            }
        }
    });
});

$('#defect_type_search_data').on('keyup', function() { 
    let defect_type_search_data = $('#defect_type_search_data').val();
    if (defect_type_search_data === '') {
        fetchDefectType(); // Fetch all categories if search box is empty
    } else {
        fetchDefectType(1); // Fetch filtered categories
    }
});
$(document).on('click', '.pagination.defect_type a', function(e) {
    $('#loader-overlay').show();
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1];
    fetchDefectType(page);
});
function fetchDefectType(page = 1) { 
    let defect_type_search_data = $('#defect_type_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');
    $.ajax({
        url: "{{ route('defect.defect_type') }}",
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),defect_type_search_data: defect_type_search_data, page: page,clicked_menu: clicked_menu,clicked_submenu: clicked_submenu },
        success: function(data) {
            let rows = '';
            $('#def-type-data').html('');
            $('.totalDefectTypes').html('');
            $('#def-type-data').html(data);
            if (data.defect_type.data.length === 0) {
                rows = '<tr class="text-center fs-12"><td colspan="5" class="text-danger">No Data Available.</td></tr>';
            } else {
                $.each(data.defect_type.data, function(index, defect_tp) {
                    let createdAt = defect_tp.created_on ? formatDate(new Date(defect_tp.created_on)) : '-';
                    let updatedAt = defect_tp.updated_on ? formatDate(new Date(defect_tp.updated_on)) : '-';
                    let checkbox = '<input class="form-check-input no-radius select-item" type="checkbox" name="defect_type_ids[]" value="' + defect_tp.encrypted_id + '"><label class="form-check-label" for="flexCheckDefault"></label>';

                    //let updatedBy = defect_priority.updated_by ? defect_priority.updated_by : '-';  
                    let updatedBy = defect_tp.updated_by ? defect_tp.updater.name : '-'; 
                    
                    let editLink = '<div class="spinner-border text-skyblue access-spinner me-5 text-center" role="status"></div><span class="editAccess display-none"><a href="#" class="btn btn-info btn-sm text-white fs-12 edit-defect-type-label" data-id="' + defect_tp.defect_type_id + '"><span class="nav-icon"><i class="icon-md cil-pencil"></i></span></a></span>';

                    rows +='<tr class="align-middle"><td class="text-center">' + checkbox + '</td><td class=" fs-12 text-uppercase">' + defect_tp.defect_type + '</td><td><div class="small text-body-secondary fs-13">' + createdAt + '</div><div class="fs-12 text-nowrap"> Created By : ' + defect_tp.creator.name + '</div></td><td><div class="small text-body-secondary fs-13">' + updatedAt + '</div><div class="fs-12 text-nowrap"> Updated By : ' + updatedBy + '</div></td><td >' +editLink+ '</td></tr>';

                });
            }
            $('#def-type-data').html(rows);
            $('#loader-overlay').hide();
            var can_add = data.can_add;
            var can_edit = data.can_edit;
            var can_delete = data.can_delete;
            var can_view = data.can_view;
            PermissionButtons(can_add,can_edit,can_delete,can_view);
            $('#pagination-links').html(data.pagination);
            if(defect_type_search_data!=''){
                $('.totalDefectTypes').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalDefectTypes + '</span>');
            }else{
                $('.totalDefectTypes').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalDefectTypes + '</span>');
            }
        }
    });
}

$('#deleteSelectedDefectTypes').on('click', function(event) {
    let selected = $('input[name="defect_type_ids[]"]:checked').length;
    if (selected === 0) {
        alert('Please select at least one checkbox to delete the data.');
        event.preventDefault();
    } else {
        if (confirm('Are you sure you want to delete the selected defect status(es)?')) {
            $('#deleteDefectTypeForm').submit();
        }else{
            event.preventDefault();
        }
    }
});

// testcase priority search //
$('#defect_status_search_data').on('keyup', function() { 
    let defect_status_search_data = $('#defect_status_search_data').val();
    if (defect_status_search_data === '') {
        fetchDefectStatus(); // Fetch all categories if search box is empty
    } else {
        fetchDefectStatus(1); // Fetch filtered categories
    }
});
$(document).on('click', '.pagination.defect_status a', function(e) {
    $('#loader-overlay').show();
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1];
    fetchDefectStatus(page);
});
function fetchDefectStatus(page = 1) { 
    let defect_status_search_data = $('#defect_status_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');
    $.ajax({
        url: "{{ route('defect.defect_status') }}",
        //type: 'GET',
        //data: { defect_status_search_data: defect_status_search_data, page: page },
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),defect_status_search_data: defect_status_search_data, page: page,clicked_menu: clicked_menu,clicked_submenu: clicked_submenu },
        success: function(data) {
            let rows = '';
            $('#def-status-data').html('');
            $('.totalDefectStatus').html('');
            $('#def-status-data').html(data);
            if (data.defect_status.data.length === 0) {
                rows = '<tr class="text-center fs-12"><td colspan="5" class="text-danger">No Data Available.</td></tr>';
            } else {
                $.each(data.defect_status.data, function(index, defect_sta) {
                    let createdAt = defect_sta.created_on ? formatDate(new Date(defect_sta.created_on)) : '-';
                    let updatedAt = defect_sta.updated_on ? formatDate(new Date(defect_sta.updated_on)) : '-';
                    let checkbox = '<input class="form-check-input no-radius select-item" type="checkbox" name="defect_status_ids[]" value="' + defect_sta.encrypted_id + '"><label class="form-check-label" for="flexCheckDefault"></label>';                   
                        
                    let updatedBy = defect_sta.updated_by 
                                ? defect_sta.updater.name 
                                : '-';       
                    
                    let editLink = '<div class="spinner-border text-skyblue access-spinner me-5 text-center" role="status"></div><span class="editAccess display-none"><a href="#" class="btn btn-info btn-sm text-white fs-12 edit-defect-status-label" data-id="' + defect_sta.defect_status_id + '"><span class="nav-icon"><i class="icon-md cil-pencil"></i></span></a></span>';

                    rows +='<tr class="align-middle"><td class="text-center">' + checkbox + '</td><td class=" fs-12 text-uppercase">' + defect_sta.defect_status + '</td><td><div class="small text-body-secondary fs-13">' + createdAt + '</div><div class="fs-12 text-nowrap"> Created By : ' + defect_sta.creator.name + '</div></td><td><div class="small text-body-secondary fs-13">' + updatedAt + '</div><div class="fs-12 text-nowrap"> Updated By : ' + updatedBy + '</div></td><td >' +editLink+ '</td></tr>';
                });
            }
            $('#def-status-data').html(rows);
            $('#loader-overlay').hide();
            var can_add = data.can_add;
            var can_edit = data.can_edit;
            var can_delete = data.can_delete;
            var can_view = data.can_view;
            PermissionButtons(can_add,can_edit,can_delete,can_view);
            $('#pagination-links').html(data.pagination);
            if(defect_status_search_data!=''){
                $('.totalDefectStatus').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalDefectStatus + '</span>');
            }else{
                $('.totalDefectStatus').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalDefectStatus + '</span>');
            }
        }
    });
}

// role & permission search //
$('#role_permission_search_data').on('keyup', function() { 
    let role_permission_search_data = $('#role_permission_search_data').val();
    if (role_permission_search_data === '') {
        fetchRolePermissions(); // Fetch all categories if search box is empty
    } else {
        fetchRolePermissions(1); // Fetch filtered categories
    }
});
$(document).on('click', '.pagination.permissions a', function(e) {
    $('#loader-overlay').show();
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1];
    fetchRolePermissions(page);
});
function fetchRolePermissions(page = 1) { 
    let role_permission_search_data = $('#role_permission_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');
    $.ajax({
        url: "{{ route('permission.permissions') }}",
        //type: 'GET',
        //data: { role_permission_search_data: role_permission_search_data, page: page },
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),role_permission_search_data: role_permission_search_data, page: page,clicked_menu: clicked_menu,clicked_submenu: clicked_submenu },
        success: function(data) {
            let rows = '';
            $('#role-permission-data').html('');
            $('.totalRoles').html('');
            $('#role-permission-data').html(data);
            if (data.roles.data.length === 0) {
                rows = '<tr class="text-center fs-12"><td colspan="3" class="text-danger">No Data Available.</td></tr>';
            } else {
                $.each(data.roles.data, function(index, role) {
                    let isActiveIcon = role.role_status 
                                    ? '<span class="nav-icon fs-20"><i class="icon-md cil-toggle-on text-success"></i></span>' 
                                    : '<span class="nav-icon fs-20"><i class="icon-md cil-toggle-off text-secondary"></i></span>';                    

                    const roleId = role.role_id;
                    //alert(roleId);
                    const rolePermissions = data.rolePermissions;
                    let add_edit_menubtn = '';

                    if (rolePermissions[roleId] && rolePermissions[roleId].length > 0) {
                    //if(rolePermissions.role.role_id.length > 0){
                        add_edit_menubtn = `
                            <div class="spinner-border text-warning access-spinner me-5 text-center" role="status"></div>
                            <span class="editAccess display-none">
                                <a href="/permission/change_permission/${role.role_id}" class="btn btn-warning ms-1 btn-sm text-white fs-12" title="Change Permission(s)">
                                    <span class="nav-icon">
                                        <i class="fa fa-shield"></i>
                                    </span>Change Permission(s)
                                </a>
                            </span>
                        `;
                    } else {
                        add_edit_menubtn = `
                            <div class="spinner-border text-primary access-spinner me-5" role="status"></div>
                            <span class="addAccess display-none">
                                <a href="/permission/role_permission/${role.role_id}" class="btn btn-primary ms-1 btn-sm text-white fs-12" title="Grant Permission(s)">
                                    <span class="nav-icon">
                                        <i class="fa fa-shield"></i>
                                    </span>Grant Permission(s)
                                </a>
                            </span>
                        `;
                    }

                    rows +='<tr class="align-middle"><td class=" fs-12"><div class="">' + role.role_name + '</div></td><td class="text-center">' + isActiveIcon + '</td><td>' +add_edit_menubtn+ '</td></tr>';
                });
            }
            $('#role-permission-data').html(rows);
            $('#loader-overlay').hide();
            var can_add = data.can_add;
            var can_edit = data.can_edit;
            var can_delete = data.can_delete;
            var can_view = data.can_view;
            PermissionButtons(can_add,can_edit,can_delete,can_view);
            $('#pagination-links').html(data.pagination);
            if(role_permission_search_data!=''){
                $('.totalRoles').text('Search Result(s) : ' + data.totalRoles);
            }else{
                $('.totalRoles').text('Total Record(s) : ' + data.totalRoles);
            }
        }
    });
}

// PROJECT IN SESSION //
function ProjectInSession(projectID){
    var selectedProject = $('#selectedProject option:selected').text();
    if(projectID!=''){
        $('#loader').show();
        $.ajax({
            url: "{{ route('admin.update.session') }}",
            type: 'POST',
            data: { 
                _token: '{{ csrf_token() }}',
                projectID: projectID,
                selectedProject : selectedProject
            },
            success: function(data) {
                $(".toast-msg").text(data.selectedProject);
                // Initialize the toast
                var toastEl = document.getElementById('liveToast');
                var toast = new coreui.Toast(toastEl);
                $('#loader').hide();
                toast.show();
            } // success //
        });
    }    
}
$(document).on('click', '.assign_proj-module-dev-label', function(event) {  
    event.preventDefault(); 
    $(".dev_dropdown").hide();
    $('#assignProjDevelopersModal').modal('show');
    $('#modal_loader').show();
    var project_id = $(this).data('id');
    var proj_name = $(this).data('project');
    var module_id = $(this).data('moduleid');
    var module_name = $(this).data('module');
    $(".projname").html(proj_name);
    $(".modulename").html(module_name);
    $("#hidd_dev_proj_id").val(project_id);
    $("#hidd_dev_module_id").val(module_id);    
    $.ajax({
        url: "{{ route('roles.getDevelopers') }}",
        method: 'POST',
        data: { _token: '{{ csrf_token() }}' },
        success: function(data) {
            var $devs = $('#project_developers');
            
            $devs.empty(); // Clear existing options
            $devs.append('<option value="">Select Developer(s)</option>'); 
            if (data.length > 0) {
                $(".dev_dropdown").show();
                $.each(data, function(index, developers) {
                    $devs.append('<option value="' + developers.user_id + '">' + developers.name + '</option>');
                });
            }else {
                $devs.append('<option value="">No Developer(s) Found</option>'); // No modules found message
            }
            $('#modal_loader').hide();
        }
    });
});
$(document).on('click', '.view-proj-module-dev-label', function(event) {     
    var project_id = $(this).data('id');
    var proj_name = $(this).data('project');
    var module_id = $(this).data('moduleid');
    var module_name = $(this).data('module');
    var roleid = $(this).data('roleid');
    $(".succ-alert").hide();
    $('#success-message').text('');
    viewDevsInModal(project_id,proj_name,module_id,module_name,roleid);    
});
function viewDevsInModal(project_id,proj_name,module_id,module_name,roleid){
    $(".dev_view").hide();
    event.preventDefault(); 
    $('#viewProjDevelopersModal').modal('show');
    $('#modal_loader_dev').show();
    $(".view_dev_projname").html(proj_name);
    $(".view_dev_modulename").html(module_name);
    $.ajax({
        url: "{{ route('roles.getassignedUsers') }}",
        method: 'POST',
        data: { _token: '{{ csrf_token() }}', 'project_id' : project_id, 'module_id' : module_id, 'roleid' : roleid },
        success: function(response) {
            let rows = '';
            var devs = response.data;
            var count = response.count;
           
            if (count === 0) {
                $('#modal_loader_dev').hide();
                $(".dev_view").show();
                rows = '<tr class="text-center fs-12"><td colspan="4" class="text-danger">No Data Available.</td></tr>';                
                $('#dev-data').html(rows);   
            }else{
                $.each(devs, function(index, dev) {
                    let createdAt = dev.created_on ? formatDate(new Date(dev.created_on)) : '-';
                    let updatedAt = dev.updated_on ? formatDate(new Date(dev.updated_on)) : '-';

                    let checkbox = '<input class="form-check-input no-radius select-item" type="checkbox" name="userids[]" value="' + dev.user_id + '" ><label class="form-check-label" for="flexCheckDefault"></label>'; 

                    let updatedBy = dev.updated_by 
                                ? dev.updater.name 
                                : '-';    
                    let userName = dev.user ? dev.user.name : '-';

                    rows +='<input type="hidden" name="hidd_projID" id="hidd_projID" value="'+project_id+'" /><input type="hidden" name="hidd_projmoduleID" id="hidd_projmoduleID" value="'+module_id+'" /><input type="hidden" name="hidd_roleID" id="hidd_roleID" value="'+roleid+'" /><input type="hidden" name="hidd_projname" id="hidd_projname" value="'+proj_name+'" /><input type="hidden" name="hidd_modulename" id="hidd_modulename" value="'+module_name+'" /><input type="hidden" name="hidd_assign_type" id="hidd_assign_type" value="Developer" /><tr class="align-middle"><td>'+checkbox+'</td><td><div class="small text-body-dark fs-13">'+userName+'</div></td><td><div class="small text-body-secondary fs-13">' + createdAt + '</div><div class="fs-12 text-nowrap"> Assigned By : ' + dev.creator.name + '</div></td><td><div class="small text-body-secondary fs-13">' + updatedAt + '</div><div class="fs-12 text-nowrap"> Updated By : ' + updatedBy + '</div></td></tr>';
                });
                $('#modal_loader_dev').hide();
                $(".dev_view").show();
                $('#dev-data').html(rows);                
            }
        }
    });
}
$('#deleteSelectedAssignedDevs').click(function(event) {
    let selected = $('input[name="userids[]"]:checked').length;
    if (selected === 0) {
        alert('Please select at least one checkbox to delete the data.');
        event.preventDefault();
    } else {
        if (confirm('Are you sure you want to delete the selected developer(s)?')) {
            var selectedIds = [];
            var projIds = $("#hidd_projID").val();
            var moduleIds = $("#hidd_projmoduleID").val();
            var roleId = $("#hidd_roleID").val();
            var projName = $("#hidd_projname").val();
            var moduleName = $("#hidd_modulename").val();
            var hidd_assign_type = $("#hidd_assign_type").val();
            $('input[name="userids[]"]:checked').each(function() {
                selectedIds.push($(this).val());
            });
            $.ajax({
                url: '{{ route("project.deleteAssignedUser") }}',
                type: 'POST',
                data: {
                    ids: selectedIds,
                    projIds : projIds,
                    moduleIds : moduleIds,
                    roleId : roleId,
                    hidd_assign_type : hidd_assign_type,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    $(".succ-alert").show();
                    $('#success-message').text(response.success).show();
                    $('input[name="userids[]"]:checked').closest('tr').remove();
                    viewDevsInModal(projIds,projName,moduleIds,moduleName,roleId);
                    fetchProjectAssigned();
                },
                error: function(xhr) {
                    alert('An error occurred while deleting the developers.');
                }
            });
        }else{
            event.preventDefault();
        }
    }
});
// assign project search //
$('#assign_proj_search_data').on('keyup', function() { 
    let assign_proj_search_data = $('#assign_proj_search_data').val();
    if (assign_proj_search_data === '') {
        fetchProjectAssigned(); // Fetch all categories if search box is empty
    } else {
        fetchProjectAssigned(1); // Fetch filtered categories
    }
});
$(document).on('click', '.pagination.projects_assigned a', function(e) {
    $('#loader-overlay').show();
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1];
    fetchProjectAssigned(page);
});
$(document).on('click', '.pagination.projects_user a', function(e) {
    $('#loader-overlay').show();
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1];
    fetchProjectAssigned(page);
});
function fetchProjectAssigned(page = 1) { 
    let assign_proj_search_data = $('#assign_proj_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');
    //console.log("#### clicked_menu : "+clicked_menu+ " clicked_submenu : "+clicked_submenu);
    var a_mode = $("#hidden_mode").val();
    if(a_mode==''){
        a_mode='module';
    }else{
        a_mode=a_mode;
    }
    $.ajax({
        url: "{{ route('projects.assignProject') }}",
        //type: 'GET',
        //data: { assign_proj_search_data: assign_proj_search_data, page: page },
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),assign_proj_search_data: assign_proj_search_data, page: page,clicked_menu: clicked_menu,clicked_submenu: clicked_submenu,assignment_mode: a_mode },
        success: function(data) {
            let rows = '';
            $('#project-assign-data').html('');
            $('.totalassignedProj').html('');
            $('#project-assign-data').html(data);
            var assignment_mode = data.assignment_mode;
            if (assignment_mode == 'module') {
                $(".user_icon").removeClass('box-border');
                $(".module_icon").addClass('box-border');
                $(".moduleassigntbl").removeClass('display-none').addClass('display-block');
                $(".userresp_tbl").removeClass('display-block').addClass('display-none');
                let rows = '';
                if (data.projects.data.length === 0) {
                    rows = '<tr class="text-center fs-12"><td colspan="4" class="text-danger">No Data Available.</td></tr>';
                }else{
                    $.each(data.projects.data, function(index, proj) {
                        rows +='<tr class="align-middle"><td class="fs-14 text-capitalize p-1 green_td" colspan="4"><div class="mx-3 teal-green"><span class="text-blue font-500 ">Project : </span>'+proj.project_name+'</div></td></tr>';
                        if (proj.modules.length === 0) {
                            rows += `
                                <td class="text-center text-danger" colspan="6">
                                    <div class="mx-3 fs-12 text-capitalize">No module<span class="text-lowercase">(s) </span>found.</div>
                                </td>
                            `;
                        }else{
                            proj.modules.forEach(module => {
                                rows += `
                                    <tr>
                                        <td></td>
                                        <td class="">
                                            <div class="fs-13 text-capitalize">
                                                ${module.module_name}
                                            </div>
                                        </td>
                                        <td class="">
                                            <div class="spinner-border text-secondary access-spinner me-5 text-center" role="status"></div>
                                            <span class="viewAccess display-none">
                                                <a class="btn badge-button btn-sm fs-11 font-500 view-proj-module-dev-label" data-id="${proj.project_id}" data-moduleid="${module.project_module_id}" data-roleid="${data.role_id_developer}" data-project="${proj.project_name}" data-module="${module.module_name}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="View & Delete Developers">
                                                    <span class="badge add_btn text-white me-1">${module.assignments.filter(a => a.role_id === data.role_id_developer).length} </span>Developer(s)
                                                </a>
                                            </span>
                                            ${module.assignments.filter(a => a.role_id === data.role_id_developer).length <= 0 ? `
                                                <div class="spinner-border text-blue access-spinner me-5" role="status"></div>
                                                <span class="addAccess display-none">
                                                    <a class="btn btn-sm text-white fs-11 mx-2 add_btn assign_proj-module-dev-label" data-id="${proj.project_id}" data-moduleid="${module.proj}" data-project="${proj.project_name}" data-module="${module.module_name}">
                                                        <span class="nav-icon">
                                                            <i class="fa fa-users me-sm-1"></i>
                                                        </span>Add Developer(s)
                                                    </a>
                                                </span>
                                            ` : `
                                                <div class="spinner-border text-warning access-spinner me-5 text-center" role="status"></div>
                                                <span class="editAccess display-none">
                                                    <a class="btn btn-warning btn-sm text-white fs-11 mx-2 assign_proj-module-dev-label" data-id="${proj.project_id}" data-moduleid="${module.project_module_id}" data-project="${proj.project_name}" data-module="${module.module_name}">
                                                        <span class="nav-icon">
                                                            <i class="fa fa-users me-sm-1"></i>
                                                        </span>Change Developer(s)
                                                    </a>
                                                </span>
                                            `}
                                        </td>
                                        <td class="">
                                            <div class="spinner-border text-secondary access-spinner me-5 text-center" role="status"></div>
                                            <span class="viewAccess display-none">
                                                <a class="btn badge-button btn-sm fs-11 font-500 view-proj-module-tester-label" data-id="${proj.project_id}" data-moduleid="${module.project_module_id}" data-roleid="${data.role_id_tester}" data-project="${proj.project_name}" data-module="${module.module_name}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="View & Delete Testers">
                                                    <span class="badge add_btn text-white me-1">${module.assignments.filter(a => a.role_id === data.role_id_tester).length} </span>Tester(s)
                                                </a>
                                            </span>

                                            ${module.assignments.filter(a => a.role_id === data.role_id_tester).length <= 0 ? `
                                                <div class="spinner-border text-blue access-spinner me-5" role="status"></div>
                                                <span class="addAccess display-none">
                                                    <a class="btn btn-sm text-white fs-11 mx-2 tg-btn assign_proj-module-tester-label" data-id="${proj.project_id}" data-moduleid="${module.project_module_id}" data-project="${proj.project_name}" data-module="${module.module_name}">
                                                        <span class="nav-icon">
                                                            <i class="fa fa-user-plus me-sm-1"></i>
                                                        </span>Add Tester(s)
                                                    </a>
                                                </span>` : `
                                                <div class="spinner-border text-secondary access-spinner me-5 text-center" role="status"></div>
                                                <span class="editAccess display-none">
                                                    <a class="btn btn-secondary btn-sm text-white fs-11 mx-2 assign_proj-module-tester-label" data-id="${proj.project_id}" data-moduleid="${module.project_module_id}" data-project="${proj.project_name}" data-module="${module.module_name}">
                                                        <span class="nav-icon">
                                                            <i class="fa fa-user-plus me-sm-1"></i>
                                                        </span>Change Tester(s)
                                                    </a>
                                                </span>
                                            `}
                                        </td>
                                    </tr>
                                `;
                            });
                        }
                    });
                }
                $('#project-assign-data').html(rows);
                $('#loader-overlay').hide();
                var can_add = data.can_add;
                var can_edit = data.can_edit;
                var can_delete = data.can_delete;
                var can_view = data.can_view;
                PermissionButtons(can_add,can_edit,can_delete,can_view);
//                $('#pagination-links').html(data.pagination);
$('#module-pagination-links').html(data.pagination);
                if(assign_proj_search_data!=''){
                    $('.totalassignedProj').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalassignedProj + '</span>');
                }else{
                    $('.totalassignedProj').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalassignedProj + '</span>');
                }
            }else{
                $(".module_icon").removeClass('box-border');
                $(".user_icon").addClass('box-border');
                $(".moduleassigntbl").removeClass('display-block').addClass('display-none');
                //$(".userresp_tbl").removeClass('display-none').addClass('display-block').find('tbody').html(data.users);
                $(".userresp_tbl").removeClass('display-none').addClass('display-block');
                let rows = '';
                $('#project-assign-user-data').html('');
                $('.totalUsers').html('');
                $('#project-assign-user-data').html(data);
                if (data.users.data.length === 0) {
                    rows = '<tr class="text-center fs-12"><td colspan="5" class="text-danger">No Data Available.</td></tr>';
                } else {
                    $.each(data.users.data, function(index, user) {                        
                        let contact_no = (user.contact_no === null || user.contact_no === undefined || user.contact_no === '') ? '-' : user.contact_no;

                        let isActiveIcon = user.user_status 
                                        ? '<span class="nav-icon fs-20"><i class="icon-md cil-toggle-on text-success"></i></span>' 
                                        : '<span class="nav-icon fs-20"><i class="icon-md cil-toggle-off text-secondary"></i></span>'; 

                        let userPhotoPath = `{{ asset('images/') }}/${user.user_photo}`;
                        let imgElement = document.createElement('img');
                        imgElement.className = 'avatar-img';
                        imgElement.src = userPhotoPath;
                        imgElement.alt = 'User Photo';       

                        rows +='<tr class="align-middle"><td class=" text-center"><div class="avatar avatar-md" id="imageContainer_'+user.user_id+'"></div></td><td class="fs-12"><div class="">' + user.name + '</div><div class="text-info">'+"( "+user.role.role_name+" )"+'</div></td><td class="text-nowrap fs-12"><div class="">' + user.email + '</div><div class="text-secondary"><span class="nav-icon me-lg-1"><i class="fa fa-phone"></i></span>: '+ contact_no +'</div></td><td class="text-center">'+isActiveIcon+'</td><td></td></tr>';                   
                    });
                }
                $('#project-assign-user-data').html(rows);
                
                var can_add = data.can_add;
                var can_edit = data.can_edit;
                var can_delete = data.can_delete;
                var can_view = data.can_view;
                PermissionButtons(can_add,can_edit,can_delete,can_view);
                // Append the img elements after the rows have been added to the DOM
                $.each(data.users.data, function(index, user) {
                    let imageContainerId = 'imageContainer_'+user.user_id;
                    let userPhotoPath = `{{ asset('images/') }}/${user.user_photo}`;
                    let imgElement = document.createElement('img');
                    imgElement.className = 'avatar-img';
                    imgElement.src = userPhotoPath;
                    imgElement.alt = 'User Photo';
                    $('#imageContainer_'+user.user_id).html(imgElement)
                });
                $('#loader-overlay').hide();
//                $('#pagination-links').html(data.pagination);
$('#user-pagination-links').html(data.pagination);
                if(assign_proj_search_data!=''){
                    $('.totalUsers').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalUsers + '</span>');
                }else{
                    $('.totalUsers').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalUsers + '</span>');
                }
            }
            $('#loader-wrapper').hide();            
        }
    });
}
$(document).on('click', '.change_proj-module-dev-label', function(event) {  
    event.preventDefault(); 
    $(".dev_dropdown_change").hide();
    $('#changeProjDevelopersModal').modal('show');
    $('#modal_loader_edit_dev').show();
    var project_id = $(this).data('id');
    var proj_name = $(this).data('project');
    var module_id = $(this).data('moduleid');
    var module_name = $(this).data('module');    
    $(".projname").html(proj_name);
    $(".modulename").html(module_name);
    $("#hidd_dev_change_proj_id").val(project_id);
    $("#hidd_dev_change_module_id").val(module_id); 
    var hidd_dev_role_id = $("#hidd_dev_role_id").val();
    $(".ass_names").html('');
    $.ajax({
        url: "{{ route('roles.getProjUsers') }}",
        method: 'POST',
        data: { _token: '{{ csrf_token() }}','project_id':project_id, 'role_id' : hidd_dev_role_id,'module_id':module_id},
        success: function(data) {
            var developer_names = data.developer_names;
            var remaining_developers = data.remaining_developers;            
            var developerLabels = $('.ass_names');
            $("#dev_name_lbl_div").show();
            data.developer_names.forEach(function(developerGroup) {
                developerGroup.forEach(function(developer) {
                    developerLabels.append('<label class="mx-1 teal-green green_td p-1 rounded-1 px-sm-2 my-md-2">' + developer.name + '</label>');
                });
            });
            var $devs = $('#edit_project_developers');          
            $devs.empty(); 
            $devs.append('<option value="">Select Developer(s)</option>'); 
            if (data.remaining_developers.length > 0) {
                $(".dev_dropdown_change").show();
                $.each(data.remaining_developers, function(index, developers) {
                    $devs.append('<option value="' + developers.user_id + '">' + developers.name + '</option>');
                });
                $(".hidebtn").removeAttr('disabled');
            }else {
                $devs.append('<option value="">No Developer(s) Found</option>');
                $(".hidebtn").attr('disabled','disabled');
            }
            $('#modal_loader_edit_dev').hide();
        }
    });
});
// TESTERS //
$(document).on('click', '.assign_proj-module-tester-label', function(event) {  
    $(".tester_dropdown").hide();
    event.preventDefault(); 
    $('#assignProjTestersModal').modal('show');
    $('#modal_loader_tester').show();
    var project_id = $(this).data('id');
    var proj_name = $(this).data('project');
    var module_id = $(this).data('moduleid');
    var module_name = $(this).data('module');
    $(".projname_tester").html(proj_name);
    $(".modulename_tester").html(module_name);
    $("#hidd_tester_proj_id").val(project_id);
    $("#hidd_tester_module_id").val(module_id);
    $.ajax({
        url: "{{ route('roles.getTesters') }}",
        method: 'POST',
        data: { _token: '{{ csrf_token() }}' },
        success: function(data) {
            var $testers = $('#project_testers');            
            $testers.empty(); 
            $testers.append('<option value="">Select Tester(s)</option>'); 
            if (data.length > 0) {
                $(".tester_dropdown").show();
                $.each(data, function(index, tester) {
                    $testers.append('<option value="' + tester.user_id + '">' + tester.name + '</option>');
                });
            }else {
                $testers.append('<option value="">No Tester(s) Found</option>'); // No modules found message
            }
            $('#modal_loader_tester').hide();
        }
    });
});
$(document).on('click', '.view-proj-module-tester-label', function(event) {     
    var project_id = $(this).data('id');
    var proj_name = $(this).data('project');
    var module_id = $(this).data('moduleid');
    var module_name = $(this).data('module');
    var roleid = $(this).data('roleid');
    $(".succ-tester-alert").hide();
    $('#success-tester-message').text(''); 
    viewTestersInModal(project_id,proj_name,module_id,module_name,roleid);    
});
function viewTestersInModal(project_id,proj_name,module_id,module_name,roleid){
    $(".tester_view").hide();
    event.preventDefault(); 
    $('#viewProjTestersModal').modal('show');
    $('#modal_loader_tester_view').show();
    $(".view_tester_projname").html(proj_name);
    $(".view_tester_modulename").html(module_name);
    $.ajax({
        url: "{{ route('roles.getassignedUsers') }}",
        method: 'POST',
        data: { _token: '{{ csrf_token() }}', 'project_id' : project_id, 'module_id' : module_id, 'roleid' : roleid },
        success: function(response) {
            let rows = '';
            var devs = response.data;
            var count = response.count;
            if (count === 0) { 
                $('#modal_loader_tester_view').hide();
                $(".tester_view").show();                
                rows = '<tr class="text-center fs-12"><td colspan="4" class="text-danger">No Data Available.</td></tr>';
                $('#tester-data').html(rows);
            }else{ 
                $.each(devs, function(index, dev) {
                    let createdAt = dev.created_on ? formatDate(new Date(dev.created_on)) : '-';
                    let updatedAt = dev.updated_on ? formatDate(new Date(dev.updated_on)) : '-';

                    let updatedBy = dev.updated_by 
                                ? dev.updater.name 
                                : '-';    
                    let userName = dev.user ? dev.user.name : '-';

                    let checkbox = '<input class="form-check-input no-radius select-item" type="checkbox" name="userids_testers[]" value="' + dev.user_id + '" ><label class="form-check-label" for="flexCheckDefault"></label>';

                    rows +='<input type="hidden" name="hidd_projID_tester" id="hidd_projID_tester" value="'+project_id+'" /><input type="hidden" name="hidd_projmoduleID_tester" id="hidd_projmoduleID_tester" value="'+module_id+'" /><input type="hidden" name="hidd_roleID_tester" id="hidd_roleID_tester" value="'+roleid+'" /><input type="hidden" name="hidd_projname_tester" id="hidd_projname_tester" value="'+proj_name+'" /><input type="hidden" name="hidd_modulename_tester" id="hidd_modulename_tester" value="'+module_name+'" /><input type="hidden" name="hidd_assign_type" id="hidd_assign_type" value="Tester" /><tr class="align-middle"><td>'+checkbox+'</td><td><div class="small text-body-dark fs-13">'+userName+'</div></td><td><div class="small text-body-secondary fs-13">' + createdAt + '</div><div class="fs-12 text-nowrap"> Assigned By : ' + dev.creator.name + '</div></td><td><div class="small text-body-secondary fs-13">' + updatedAt + '</div><div class="fs-12 text-nowrap"> Updated By : ' + updatedBy + '</div></td></tr>';
                });
                $('#modal_loader_tester_view').hide();
                $(".tester_view").show();
                $('#tester-data').html(rows);                
            }
        }
    });
}
$('#deleteSelectedAssignedTesters').click(function(event) {
    let selected = $('input[name="userids_testers[]"]:checked').length;
    if (selected === 0) {
        alert('Please select at least one checkbox to delete the data.');
        event.preventDefault();
    } else {
        if (confirm('Are you sure you want to delete the selected tester(s)?')) {
            var selectedIds = [];
            var projIds = $("#hidd_projID_tester").val();
            var moduleIds = $("#hidd_projmoduleID_tester").val();
            var roleId = $("#hidd_roleID_tester").val();
            var projName = $("#hidd_projname_tester").val();
            var moduleName = $("#hidd_modulename_tester").val();
            var hidd_assign_type = $("#hidd_assign_type").val();
            $('input[name="userids_testers[]"]:checked').each(function() {
                selectedIds.push($(this).val());
            });
            $.ajax({
                url: '{{ route("project.deleteAssignedUser") }}',
                type: 'POST',
                data: {
                    ids: selectedIds,
                    projIds : projIds,
                    moduleIds : moduleIds,
                    roleId : roleId,
                    hidd_assign_type : hidd_assign_type,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    $(".succ-tester-alert").show();
                    $('#success-tester-message').text(response.success).show();
                    $('input[name="userids_testers[]"]:checked').closest('tr').remove();
                    viewTestersInModal(projIds,projName,moduleIds,moduleName,roleId);
                    fetchProjectAssigned();
                },
                error: function(xhr) {
                    alert('An error occurred while deleting the developers.');
                }
            });
        }else{
            event.preventDefault();
        }
    }
});
$(document).on('click', '.change_proj-module-tester-label', function(event) { 
    event.preventDefault(); 
    $(".tester_dropdown_change").hide();
    $('#changeProjTestersModal').modal('show');
    $('#modal_loader_edit_tester').show();
    var project_id = $(this).data('id');
    var proj_name = $(this).data('project');
    var module_id = $(this).data('moduleid');
    var module_name = $(this).data('module');    
    $(".projname").html(proj_name);
    $(".modulename").html(module_name);
    $("#hidd_tester_change_proj_id").val(project_id);
    $("#hidd_tester_change_module_id").val(module_id); 
    var hidd_tester_role_id = $("#hidd_tester_role_id").val();
    $(".ass_names_testers").html('');
    $.ajax({
        url: "{{ route('roles.getProjUsers') }}",
        method: 'POST',
        data: { _token: '{{ csrf_token() }}','project_id':project_id, 'role_id' : hidd_tester_role_id,'module_id':module_id},
        success: function(data) {
            var developer_names = data.developer_names;
            var remaining_developers = data.remaining_developers; 
            var developerLabels = $('.ass_names_testers');
            $("#tester_name_lbl_div").show();
            data.developer_names.forEach(function(developerGroup) {
                developerGroup.forEach(function(developer) {
                    developerLabels.append('<label class="mx-1 teal-green green_td p-1 rounded-1 px-sm-2 my-md-2">' + developer.name + '</label>');
                });
            });
            var $devs = $('#edit_project_testers');          
            $devs.empty(); 
            $devs.append('<option value="">Select Tester(s)</option>'); 
            if (data.remaining_developers.length > 0) {
                $(".tester_dropdown_change").show();
                $.each(data.remaining_developers, function(index, developers) {
                    $devs.append('<option value="' + developers.user_id + '">' + developers.name + '</option>');
                });
                $(".hidebtn_tester").removeAttr('disabled');
            }else {
                $devs.append('<option value="">No Tester(s) Found</option>');
                $(".hidebtn_tester").attr('disabled','disabled');
            }
            $('#modal_loader_edit_tester').hide();
        }
    });
});






function storeMenuIds(event,element){ 
    event.preventDefault();
    var menuId = $(element).data('menu-id');
    var subMenuId = $(element).data('sub-menu-id') || 'NULL';
    var targetUrl = $(element).attr('href');
    var targetType = $(element).attr('target');
    //$('#loader-wrapper').show();
    //alert("menuId "+menuId+" subMenuId "+subMenuId);
    if (element.getAttribute('target') === '_blank') {
        //alert(`BLANK :: The link with href "${element.getAttribute('href')}" opens in a new tab.`);
        const newTab = window.open(targetUrl, '_blank');
        newTab.onload = function() {
            newTab.postMessage({ menuId: menuId,subMenuId: subMenuId,targetUrl:targetUrl,targetType:targetType}, '*');      
        };
    }else{
        //alert(`The link with href "${element.getAttribute('href')}" does not open in a new tab.`);
        sessionStorage.setItem('menuId', menuId);
        sessionStorage.setItem('subMenuId', subMenuId);
        let clicked_menu = sessionStorage.getItem('menuId');
        let clicked_submenu = sessionStorage.getItem('subMenuId');
        callAjaxFunction(clicked_menu,clicked_submenu,targetUrl,targetType,false);
    }    
}
window.addEventListener('message', handleMessage, false);
function handleMessage(event) {
    //alert("handleMessage");
    const data = event.data;
    console.log('Received data:', data);
    sessionStorage.setItem('menuId', data.menuId);
    sessionStorage.setItem('subMenuId', data.subMenuId);
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');
    callAjaxFunction(clicked_menu,clicked_submenu,data.targetUrl,data.targetType,false);
}
function callAjaxFunction(clicked_menu,clicked_submenu,targetUrl,targetType,isPageLoad){
    //console.log("targetType "+targetType);
    //alert("IN AJAX clicked_menu "+clicked_menu+"----- clicked_submenu : "+clicked_submenu);
    $.ajax({
        url: '{{ route("menu.storesessionStorageData") }}',        
        type: 'POST',
        data: { _token: $('meta[name="csrf-token"]').attr('content'), clicked_menu : clicked_menu, clicked_submenu : clicked_submenu },
        success: function(response) {
            console.log('AJAX Success clicked_menu:', response.clicked_menu);
            console.log('AJAX Success clicked_submenu:', response.clicked_submenu);
            console.log('can_add :',response.can_add);
            console.log('can_edit :',response.can_edit);
            console.log('can_delete :',response.can_delete);
            console.log('can_view :',response.can_view);
            /*if(targetType!='_blank'){
                window.location.href = targetUrl;
            } */
            if (!isPageLoad && targetType !== '_blank') {
                window.location.href = targetUrl;
            }      
            // ADD //     
            if(response.can_add == 1){
                $(".access-spinner").addClass('display-none');
                $('.addAccess').removeClass('display-none').addClass('display-inline');
            }else{
                $('.addAccess').removeClass('display-inline').addClass('display-none');
            }
            // EDIT //
            if(response.can_edit == 1){
                $(".access-spinner").addClass('display-none');
                $('.editAccess').removeClass('display-none').addClass('display-inline');
            }else{
                $('.editAccess').removeClass('display-inline').addClass('display-none');
            }
            // DELETE //
            if(response.can_delete == 1){
                $(".access-spinner").addClass('display-none');
                $('.deleteAccess').removeClass('display-none').addClass('display-inline');
            }else{
                $('.deleteAccess').removeClass('display-inline').addClass('display-none');
            }
            // VIEW//
            if(response.can_view == 1){
                $(".access-spinner").addClass('display-none');
                $('.viewAccess').removeClass('display-none').addClass('display-inline');
            }else{
                $('.viewAccess').removeClass('display-inline').addClass('display-none');
            }
        },
        error: function(xhr, status, error) {
            //alert('AJAX Error');
            console.error('AJAX Error:', status, error);
            console.error('Response:', xhr.responseText);
        }        
    });
    //$('#loader-wrapper').hide();
}
window.addEventListener('load', function() {
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');
    console.log("beforeunload menu "+clicked_menu+ " beforeunload submenu "+clicked_submenu);
    var targetUrl = window.location.href;
    callAjaxFunction(clicked_menu,clicked_submenu,targetUrl,'',true);
});
function PermissionButtons(can_add,can_edit,can_delete,can_view){
    if(can_add == 1){
        $(".access-spinner").addClass('display-none');
        $('.addAccess').removeClass('display-none').addClass('display-inline');
    }else{
        $('.addAccess').removeClass('display-inline').addClass('display-none');
    }
    // EDIT //
    if(can_edit == 1){
        $(".access-spinner").addClass('display-none');
        $('.editAccess').removeClass('display-none').addClass('display-inline');
    }else{
        $('.editAccess').removeClass('display-inline').addClass('display-none');
    }
    // DELETE //
    if(can_delete == 1){
        $(".access-spinner").addClass('display-none');
        $('.deleteAccess').removeClass('display-none').addClass('display-inline');
    }else{
        $('.deleteAccess').removeClass('display-inline').addClass('display-none');
    }
    // VIEW//
    if(can_view == 1){
        $(".access-spinner").addClass('display-none');
        $('.viewAccess').removeClass('display-none').addClass('display-inline');
    }else{
        $('.viewAccess').removeClass('display-inline').addClass('display-none');
    }
}
$('#addRolePermissionsForm,#changeRolePermissionsForm').on('submit', function(event) {
    //event.preventDefault(); 
    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');
});
// call at every 30 seconds //
setInterval(function() {
    console.log("called settimeout");
    //callNotificationFunction();    
}, 120000); //30000
/*function callNotificationFunction(){ alert("called callNotificationFunction");
   // $(".div_loader").show();
   $("#loader-wrapper").show();
    $.ajax({
        url: '{{ route("user.notificationSign") }}',        
        type: 'POST',
        data: { _token: $('meta[name="csrf-token"]').attr('content')},
        success: function(response) {
            console.log("in AJAX success");
            console.log(response.notification_count);
            var notification_count = response.notification_count;
            if(notification_count!=0){
                $(".notify_dot").show();
//                showNotificationDetails();
            }else{
                $(".notify_dot").hide();
            }
            showNotificationDetails();
        }
    });
}*/
function showNotificationDetails_xx(){ 
    $(".loader-container").show();
    $.ajax({
        url: '{{ route("user.notificationSign") }}',        
        type: 'POST',
        data: { _token: $('meta[name="csrf-token"]').attr('content')},
        success: function(response) {
            console.log("in AJAX success");
            console.log(response.notification_count);
            var notification_count = response.notification_count;
            var proj_ass_notification = response.proj_ass_notification;
            var role = response.role;
            console.log("proj_ass_notification:: "+proj_ass_notification);

//            $(".notify-data").html('');
            $(".totalNotification").html('');
//            var row_html = '';
            /*if(role !== 'Administrator' || role !== 'administrator' || role !== 'Admin' || role !== 'admin'){
                var load_Cls_no_data = 'loaderDiv_user_no_data';
                var load_Cls = 'loaderDiv_user';
            }else{
                var load_Cls_no_data = 'loaderDiv_no_data';
                var load_Cls = 'loaderDiv';
            }*/

            let loadpic = `{{ asset('assets/img/div-gif.gif') }}`;

            if (notification_count == 0) { 
                var row_html = `<div class="loader-container" style="display: none;">
                <div class="${
                            ['Administrator', 'administrator', 'Admin', 'admin'].includes(role) ? 
                            `loaderDiv_no_data` : 
                            'loaderDiv_user_no_data'
                        }">
                <img src="${loadpic}" >
                </div>
                </div>
                <div class="card-body p-0">
                <ul class="list-group fs-12">
                <li class="list-group-item justify-content-between align-items-center text-secondary text-center border-none">No Notifications.</li>
                </ul>
                </div>`;
                $(".proj_notify_badge").html('');
                $(".notify_dot").hide();
                
            } else { 
                $(".notify_dot").show();
                $(".proj_notify_badge").html(notification_count);
                $(".notify-data").html('');
                var row_html = '';
                // Group notifications by project name
                const groupedNotifications = proj_ass_notification.reduce((acc, notification) => {
                    const projectName = notification.project_name;
                    if (!acc[projectName]) {
                        acc[projectName] = [];
                    }
                    acc[projectName].push(notification);
                    return acc;
                }, {});
                row_html += `<div class="loader-container" style="display: none;">
                <div class="${
                            ['Administrator', 'administrator', 'Admin', 'admin'].includes(role) ? 
                            `loaderDiv` : 
                            'loaderDiv_user'
                        }">
                <img src="${loadpic}" >
                </div>
                </div>
                <div class="card-body p-0">`;
                let notificationIndex = 0; 
                let visibleHtml = '<ul class="list-group fs-12 notification-list no-radius">'; 
                let hiddenHtml = '<ul class="list-group fs-12 notification-list hidden-notification">'; 
                let isHidden = false; 
                let lastVisibleProject = null; 

                for (const [projectName, notifications] of Object.entries(groupedNotifications)) {
                    const projectHeader = `
                        <div class="p-2 light-blue-bg">
                            <span class="mx-2 fs-13 text-blue">${projectName}</span>
                            <span class="badge add_btn fs-10 float-end">${notifications.length}</span>
                        </div>`;

                    // Process each notification in the project
                    notifications.forEach((notification, index) => {
                        notificationIndex++;
                        if (notificationIndex > 4 && !isHidden) {
                            visibleHtml += '</ul>';
                            isHidden = true;
                            lastVisibleProject = projectName; 
                        }

                        const formattedDate = formatDate_only(notification.created_on);
                        const formattedTime = formatTime(notification.created_on);

                        const formattedSeenDate = formatDate_only(notification.notification_seen_on);
                        const formattedSeenTime = formatTime(notification.notification_seen_on);

                        const roleClass = notification.role_name === 'Tester' ? 'text-blue font-600' : 'teal-green font-600';

                        if(notification.notification_seen_on!=null || notification.notification_seen_on!=undefined){
                            var seen_at=`<div class="teal-green p-1 text-white bg-dark top-radius cursor-default w-55"><span class="p-1">Seen at : ${formattedSeenDate+' '+formattedSeenTime}</span>
                                    <span class="float-end">
                                        <span class="double-tick">
                                            <i class="fas fa-check"></i>
                                            <i class="fas fa-check"></i> 
                                        </span>
                                    </span>
                            </div>`;
                        }else{
                            var seen_at=``;
                        }
                        if(notification.notification_seen==1){
                            var green_seen = `<div class="float-end teal-green p-1 text-white bg-dark top-radius cursor-default marked_seen_${notification.project_assignment_id} seen_dev_test">
                                        <span class="p-1">Marked seen
                                            <div class="double-tick float-end">
                                                <i class="fas fa-check green-tick"></i>
                                                <i class="fas fa-check green-tick"></i> 
                                            </div>
                                        </span>
                                    </div>`;
                        }else{
                            var green_seen=``;
                        }
                        const notificationHtml = `
                            <li class="list-group-item justify-content-between align-items-center dash-card-radius text-secondary ${
                                        ['Administrator', 'administrator', 'Admin', 'admin'].includes(role) ? 
                                        `` : 
                                        'pb-0'
                                    }">
                                <div>
                                    ${
                                        ['Administrator', 'administrator', 'Admin', 'admin'].includes(role) ? 
                                        `<div>Assigned to : ${notification.name} 
                                            <span class="${roleClass}">(${notification.role_name})</span>
                                        </div>` : 
                                        ''
                                    }
                                    <span class="">Assigned by : ${notification.creator.name}</span>
                                </div>
                                <div class="badge skyblue-badge rounded-pill float-end font-500 fs-10">
                                    ${notification.module_name}
                                </div>
                                <span class="float-end me-2">Module: </span>
                                <div>
                                    <i class="fa fa-calendar text-warning me-1"> : </i> ${formattedDate}
                                </div>
                                <div>
                                    <i class="fa fa-clock text-secondary me-1"> : </i> ${formattedTime}
                                </div>
                                ${
                                    ['Developer', 'developer', 'Tester', 'tester'].includes(role) ? 
                                    `<div class="float-end teal-green p-1 text-white bg-dark top-radius cursor-pointer mark_as_seen_${notification.project_assignment_id}"><a onclick="markAsReadNotification(${notification.project_assignment_id})"><span class="p-1">Mark as seen<i class="fa fa-eye ms-2 fs-12"></i></span></a></div>
                                    
                                    ${green_seen}` : 
                                    `${seen_at}`
                                }
                            </li>`;

                        // Add the project header and notification to the appropriate section
                        if (!isHidden) {
                            // Add the project header only once in the visible section
                            if (index === 0) {
                                visibleHtml += projectHeader;
                            }
                            visibleHtml += notificationHtml;
                        } else {
                            // In the hidden section, only add the project header if the project changes
                            if (index === 0 && projectName !== lastVisibleProject) {
                                hiddenHtml += projectHeader;
                            }
                            hiddenHtml += notificationHtml;
                        }
                    });
                }
                visibleHtml += '</ul>';
                hiddenHtml += '</ul>';
                
                row_html += visibleHtml;
                if (notificationIndex > 4) {
                    row_html += hiddenHtml;
                    row_html += `
                        <div class="view-all-notifications text-center p-2">
                            <a href="#" class="text-dark fs-12 toggle-notifications">
                                View all notifications 
                                <i class="fa fa-chevron-down animated-arrow"></i>
                            </a>
                        </div>`;
                }
                row_html += '</div>';
            }
            $(".notify-data").html(row_html);
            $(".totalNotification").html("Total : " + notification_count);
            $(".loader-container").hide();

            // Add event listener for the toggle link
            $('.toggle-notifications').on('click', function(e) {
                e.preventDefault();
                const $hiddenNotifications = $('.hidden-notification');
                const $icon = $(this).find('.fa');
                const isExpanded = $hiddenNotifications.is(':visible');

                if (isExpanded) {
                    // Collapse: Hide notifications after the 4th one
                    $hiddenNotifications.slideUp();
                    $(this).html('View all notifications <i class="fa fa-chevron-down animated-arrow"></i>');
                } else {
                    // Expand: Show all notifications
                    $hiddenNotifications.slideDown();
                    $(this).html('Hide notifications <i class="fa fa-chevron-up animated-arrow"></i>');
                }
            });
        }
    });
    //$(".div_loader").hide();
    //$("#loader-wrapper").hide();
}
function showNotificationDetails(){
    $(".loader-container").show();
    $.ajax({
        url: '{{ route("user.notificationSign") }}',        
        type: 'POST',
        data: { _token: $('meta[name="csrf-token"]').attr('content')},
        success: function(response) {
            var notification_count = response.notification_count;
            var proj_ass_notification = response.proj_ass_notification;
            var role = response.role;
            $(".totalNotification").html('');
            let loadpic = `{{ asset('assets/img/div-gif.gif') }}`;
            if (notification_count === 0) {
                var row_html = `
                    <div class="loader-container" style="display: none;">
                        <div class="${
                            ['Administrator', 'administrator', 'Admin', 'admin'].includes(role)
                                ? 'loaderDiv_no_data'
                                : 'loaderDiv_user_no_data'
                        }">
                            <img src="${loadpic}">
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group fs-12">
                            <li class="list-group-item justify-content-between align-items-center text-secondary text-center border-none">No Notifications.</li>
                        </ul>
                    </div>`;
                $(".proj_notify_badge").html('');
                $(".notify_dot").hide();
            } else {
                $(".notify_dot").show();
                $(".proj_notify_badge").html(notification_count);
                $(".notify-data").html('');
                var row_html = '';

                // Group notifications by project name
                const groupedNotifications = proj_ass_notification.reduce((acc, notification) => {
                    const projectName = notification.project_name;
                    if (!acc[projectName]) {
                        acc[projectName] = [];
                    }
                    acc[projectName].push(notification);
                    return acc;
                }, {});

                row_html += `
                    <div class="loader-container" style="display: none;">
                        <div class="${
                            ['Administrator', 'administrator', 'Admin', 'admin'].includes(role)
                                ? 'loaderDiv'
                                : 'loaderDiv_user'
                        }">
                            <img src="${loadpic}">
                        </div>
                    </div>
                    <div class="card-body p-0">`;

                let notificationIndex = 0;
                let isHidden = false;
                let htmlOutput = '<ul class="list-group fs-12 notification-list no-radius">';

                for (const [projectName, notifications] of Object.entries(groupedNotifications)) {
                    notifications.forEach((notification, index) => {
                        notificationIndex++;

                        // Switch to hidden section after 4 notifications
                        if (notificationIndex > 4 && !isHidden) {
                            htmlOutput += '</ul>';
                            isHidden = true;
                            htmlOutput += '<ul class="list-group fs-12 notification-list hidden-notification">';
                        }

                        // Format dates and times
                        const formattedDate = formatDate_only(notification.created_on);
                        const formattedTime = formatTime(notification.created_on);
                        const formattedSeenDate = notification.notification_seen_on ? formatDate_only(notification.notification_seen_on) : '';
                        const formattedSeenTime = notification.notification_seen_on ? formatTime(notification.notification_seen_on) : '';

                        const roleClass = notification.role_name === 'Tester' ? 'text-blue font-600' : 'teal-green font-600';

                        // Determine seen_at content
                        let seen_at = '';
                        if (notification.notification_seen_on != null && notification.notification_seen_on != undefined) {
                            seen_at = `
                                <div class="teal-green p-1 text-white bg-dark top-radius cursor-default w-55">
                                    <span class="p-1">Seen at: ${formattedSeenDate} ${formattedSeenTime}</span>
                                    <span class="float-end">
                                        <span class="double-tick">
                                            <i class="fas fa-check"></i>
                                            <i class="fas fa-check"></i>
                                        </span>
                                    </span>
                                </div>`;
                        }

                        // Determine green_seen content
                        let green_seen = '';
                        if (notification.notification_seen === 1) {
                            green_seen = `
                                <div class="float-end teal-green p-1 text-white bg-dark top-radius cursor-default marked_seen_${notification.project_assignment_id} seen_dev_test">
                                    <span class="p-1">Marked seen
                                        <div class="double-tick float-end">
                                            <i class="fas fa-check green-tick"></i>
                                            <i class="fas fa-check green-tick"></i>
                                        </div>
                                    </span>
                                </div>`;
                        }

                        // Project header
                        let projectHeader = '';
                        if (index === 0) {
                            projectHeader = `
                                <div class="p-2 light-blue-bg">
                                    <span class="mx-2 fs-13 text-blue">${projectName}</span>
                                    <span class="badge add_btn fs-10 float-end">${notifications.length}</span>
                                </div>`;
                        }

                        // Notification HTML
                        const notificationHtml = `
                            ${projectHeader}
                            <li class="list-group-item justify-content-between align-items-center dash-card-radius text-secondary ${
                                ['Administrator', 'administrator', 'Admin', 'admin'].includes(role) ? '' : 'pb-0'
                            }">
                                <div>
                                    ${
                                        ['Administrator', 'administrator', 'Admin', 'admin'].includes(role)
                                            ? `<div>Assigned to: ${notification.name}
                                                <span class="${roleClass}">(${notification.role_name})</span>
                                            </div>`
                                            : ''
                                    }
                                    <span class="">Assigned by: ${notification.creator_name}</span>
                                </div>
                                <div class="badge skyblue-badge rounded-pill float-end font-500 fs-10">
                                    ${notification.module_name}
                                </div>
                                <span class="float-end me-2">Module: </span>
                                <div>
                                    <i class="fa fa-calendar text-warning me-1"> : </i> ${formattedDate}
                                </div>
                                <div>
                                    <i class="fa fa-clock text-secondary me-1"> : </i> ${formattedTime}
                                </div>
                                ${
                                    ['Developer', 'developer', 'Tester', 'tester'].includes(role)
                                        ? `
                                            <div class="float-end teal-green p-1 text-white bg-dark top-radius cursor-pointer mark_as_seen_${notification.project_assignment_id}">
                                                <a onclick="markAsReadNotification(${notification.project_assignment_id})">
                                                    <span class="p-1">Mark as seen<i class="fa fa-eye ms-2 fs-12"></i></span>
                                                </a>
                                            </div>
                                            ${green_seen}`
                                        : seen_at
                                }
                            </li>`;

                        htmlOutput += notificationHtml;
                    });
                }

                htmlOutput += '</ul>';

                // Add "View all notifications" link if there are more than 4 notifications
                if (notificationIndex > 4) {
                    htmlOutput += `
                        <div class="view-all-notifications text-center p-2">
                            <a href="#" class="text-dark fs-12 toggle-notifications">
                                View all notifications
                                <i class="fa fa-chevron-down animated-arrow"></i>
                            </a>
                        </div>`;
                }

                row_html += htmlOutput + '</div>';
            }

            $(".notify-data").html(row_html);
            $(".totalNotification").html("Total : " + notification_count);
            $(".loader-container").hide();

            // Add event listener for the toggle link
            $('.toggle-notifications').on('click', function(e) {
                e.preventDefault();
                const $hiddenNotifications = $('.hidden-notification');
                const $icon = $(this).find('.fa');
                const isExpanded = $hiddenNotifications.is(':visible');

                if (isExpanded) {
                    $hiddenNotifications.slideUp();
                    $(this).html('View all notifications <i class="fa fa-chevron-down animated-arrow"></i>');
                } else {
                    $hiddenNotifications.slideDown();
                    $(this).html('Hide notifications <i class="fa fa-chevron-up animated-arrow"></i>');
                }
            });
        },error: function(xhr, status, error) {
            console.log("AJAX error: " + error);
            $(".loader-container").hide();
        }
    });
}
function markAsReadNotification(project_assignment_id){
    $(".loader-container").show();
    $.ajax({
        url: '{{ route("user.seenNotification") }}',        
        type: 'POST',
        data: { _token: $('meta[name="csrf-token"]').attr('content'),'project_assignment_id':project_assignment_id },
        success: function(response) {
            var result = response.response;
            if(result==1){
                $(".seen_dev_test").hide();
                $(".marked_seen_"+project_assignment_id).show();
                $(".mark_as_seen_"+project_assignment_id).hide();
                showNotificationDetails();
            }else{
                $(".seen_dev_test").show();
                $(".marked_seen_"+project_assignment_id).hide();
                $(".mark_as_seen_"+project_assignment_id).show();
            }
            $(".loader-container").hide();
        }
    });
}
function formatDate_only(date) {
    const d = new Date(date);
    const day = String(d.getDate()).padStart(2, '0');
    const month = String(d.getMonth() + 1).padStart(2, '0'); // Months are zero-based
    const year = d.getFullYear();
    return `${day}-${month}-${year}`;
}
function formatTime(date) {
    const d = new Date(date);
    let hours = d.getHours();
    const minutes = String(d.getMinutes()).padStart(2, '0');
    const ampm = hours >= 12 ? 'PM' : 'AM';
    hours = hours % 12;
    hours = hours ? hours : 12; // The hour '0' should be '12'
    return `${String(hours).padStart(2, '0')}:${minutes} ${ampm}`;
}
function getModules(projectID){
    $("#form_loader").show();
    $.ajax({
        url: '{{ route("projects.getModules") }}',        
        type: 'POST',
        data: { _token: $('meta[name="csrf-token"]').attr('content'),'projectID':projectID },
        success: function(response) {
            var result = response.response;
            var $modules = $("#project_module_id");
            $modules.empty(); 
            //$modules.append('<option value="">Select Project Module</option>');
            if(result.length > 0){
                $modules.append('<option value="all">Select Project Module</option>');
                $.each(result, function(index, module) {                    
                    $modules.append('<option value="' + module.project_module_id + '">' + module.module_name + '</option>');
                });
                $("#form_loader").hide();
            }else{
                //$modules.append('<option value="" disabled>No Module(s) Found</option>');
                $modules.append('<span class="text-danger fs-12">No Module(s) Found</span>');
                $("#form_loader").hide();
            }
        }
    });
}

function getModules_with_Assigned(projectID,user_id,role_id){
    $("#form_loader").show();
    $.ajax({
        url: '{{ route("projects.getModulesassigned") }}',        
        type: 'POST',
        data: { _token: $('meta[name="csrf-token"]').attr('content'),'projectID':projectID,'user_id':user_id,'role_id':role_id },
        success: function(response) {
            //var result = response.response;
            var assigned = response.assigned;     // Already assigned modules
            var unassigned = response.unassigned;
            var total_modules = response.total_modules;
            var $modules = $("#project_module_id");
            $modules.empty(); 

            if (assigned.length > 0) {
                $modules.append('<p class="fw-bold fs-12 mt-2">Assigned Module(s):</p>');
                $.each(assigned, function(index, module) {
                    $modules.append('<span class="float-start badge tg-btn me-2 radius-4">' + module.module_name + '</span>');
                });
                $("#form_loader").hide();
            }

            //$modules.append('<option value="">Select Project Module</option>');
            if (unassigned.length > 0) {
                $('.savebtn').removeAttr('disabled');
                $modules.append('<br/><p class="fw-bold mt-2 fs-12">Available Module(s):</p>');
                // Add "All" checkbox for unassigned modules
                $modules.append('<p><input type="checkbox" name="project_module_id[]" value="All" class="form-check-input no-radius select-item mx-2" id="masterCheckbox" onchange="getMasterchekbox(this)">All Modules</p>');
                
                $.each(unassigned, function(index, module) {
                    $modules.append('<p class="float-start"><input type="checkbox" name="project_module_id[]" value="' + module.project_module_id + '" class="form-check-input no-radius select-item mx-2 other-checkbox">' + module.module_name + '</p>');
                });
                $("#form_loader").hide();
            }else{
                $('.savebtn').attr('disabled', 'disabled');
            } /*else if (assigned.length === 0) {
                $modules.append('<span class="text-danger fs-12">No Module(s) Found</span>');
                $("#form_loader").hide();
            }*/
            if (total_modules == 0){
                $('.savebtn').attr('disabled', 'disabled');
                $modules.append('<span class="text-danger fs-12">No Module(s) Found</span>');
                $("#form_loader").hide();
            }
            if(assigned.length == total_modules){
                $("#ProjectNameError").html('');
                $("#ProjectModuleError").html('');
            }
        },
        error: function() {
            $("#form_loader").hide();
            $("#project_module_id").append('<span class="text-danger fs-12">Error loading modules</span>');
        }
    });
}

function getMasterchekbox(elem){ 
    const isChecked = $(elem).is(':checked');   // Toggle all other checkboxes
    $('.other-checkbox').prop('checked', isChecked).prop('disabled', isChecked); 
}
function setAssignmentMode_xx(a_mode){
    if(a_mode=='module'){
        $(".user_icon").removeClass('box-border');
        $(".module_icon").addClass('box-border');
        $(".moduleassigntbl").removeClass('display-none').addClass('display-block');
        $(".userresp_tbl").removeClass('display-block').addClass('display-none');
    }else{
        $(".module_icon").removeClass('box-border');
        $(".user_icon").addClass('box-border');
        $(".moduleassigntbl").removeClass('display-block').addClass('display-none');
        $(".userresp_tbl").removeClass('display-none').addClass('display-block');
    }
}
function setAssignmentMode(a_mode){
    $('#loader-wrapper').show();
    let assign_proj_search_data = $('#assign_proj_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');
    $("#hidden_mode").val(a_mode);
    $.ajax({
        url: "{{ route('projects.assignProject') }}",
        type: "POST",
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),assign_proj_search_data: assign_proj_search_data, clicked_menu: clicked_menu,clicked_submenu: clicked_submenu,assignment_mode: a_mode
        },
        success: function(data) {
            var assignment_mode = data.assignment_mode;
            if (assignment_mode == 'module') {                
                $(".user_icon").removeClass('box-border');
                $(".module_icon").addClass('box-border');
                //$(".moduleassigntbl").removeClass('display-none').addClass('display-block').html(data.projects);
                $(".moduleassigntbl").removeClass('display-none').addClass('display-block');
                $(".userresp_tbl").removeClass('display-block').addClass('display-none');
                let rows = '';
                //$('#project-assign-data').html('');
                //$('.totalassignedProj').html('');
                //$('#project-assign-data').html(data);
                if (data.projects.data.length === 0) {
                    rows = '<tr class="text-center fs-12"><td colspan="4" class="text-danger">No Data Available.</td></tr>';
                }else{ 
                    $.each(data.projects.data, function(index, proj) {
                        rows +='<tr class="align-middle"><td class="fs-14 text-capitalize p-1 green_td" colspan="4"><div class="mx-3 teal-green"><span class="text-blue font-500 ">Project : </span>'+proj.project_name+'</div></td></tr>';
                        if (proj.modules.length === 0) {
                            rows += `
                                <td class="text-center text-danger" colspan="6">
                                    <div class="mx-3 fs-12 text-capitalize">No module<span class="text-lowercase">(s) </span>found.</div>
                                </td>
                            `;
                        }else{
                            proj.modules.forEach(module => {
                                rows += `
                                    <tr>
                                        <td></td>
                                        <td class="">
                                            <div class="fs-13 text-capitalize">
                                                ${module.module_name}
                                            </div>
                                        </td>
                                        <td class="">
                                            <div class="spinner-border text-secondary access-spinner me-5 text-center" role="status"></div>
                                            <span class="viewAccess display-none">
                                                <a class="btn badge-button btn-sm fs-11 font-500 view-proj-module-dev-label" data-id="${proj.project_id}" data-moduleid="${module.project_module_id}" data-roleid="${data.role_id_developer}" data-project="${proj.project_name}" data-module="${module.module_name}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="View & Delete Developers">
                                                    <span class="badge add_btn text-white me-1">${module.assignments.filter(a => a.role_id === data.role_id_developer).length} </span>Developer(s)
                                                </a>
                                            </span>
                                            ${module.assignments.filter(a => a.role_id === data.role_id_developer).length <= 0 ? `
                                                <div class="spinner-border text-blue access-spinner me-5" role="status"></div>
                                                <span class="addAccess display-none">
                                                    <a class="btn btn-sm text-white fs-11 mx-2 add_btn assign_proj-module-dev-label" data-id="${proj.project_id}" data-moduleid="${module.proj}" data-project="${proj.project_name}" data-module="${module.module_name}">
                                                        <span class="nav-icon">
                                                            <i class="fa fa-users me-sm-1"></i>
                                                        </span>Add Developer(s)
                                                    </a>
                                                </span>
                                            ` : `
                                                <div class="spinner-border text-warning access-spinner me-5 text-center" role="status"></div>
                                                <span class="editAccess display-none">
                                                    <a class="btn btn-warning btn-sm text-white fs-11 mx-2 assign_proj-module-dev-label" data-id="${proj.project_id}" data-moduleid="${module.project_module_id}" data-project="${proj.project_name}" data-module="${module.module_name}">
                                                        <span class="nav-icon">
                                                            <i class="fa fa-users me-sm-1"></i>
                                                        </span>Change Developer(s)
                                                    </a>
                                                </span>
                                            `}
                                        </td>
                                        <td class="">
                                            <div class="spinner-border text-secondary access-spinner me-5 text-center" role="status"></div>
                                            <span class="viewAccess display-none">
                                                <a class="btn badge-button btn-sm fs-11 font-500 view-proj-module-tester-label" data-id="${proj.project_id}" data-moduleid="${module.project_module_id}" data-roleid="${data.role_id_tester}" data-project="${proj.project_name}" data-module="${module.module_name}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="View & Delete Testers">
                                                    <span class="badge add_btn text-white me-1">${module.assignments.filter(a => a.role_id === data.role_id_tester).length} </span>Tester(s)
                                                </a>
                                            </span>

                                            ${module.assignments.filter(a => a.role_id === data.role_id_tester).length <= 0 ? `
                                                <div class="spinner-border text-blue access-spinner me-5" role="status"></div>
                                                <span class="addAccess display-none">
                                                    <a class="btn btn-sm text-white fs-11 mx-2 tg-btn assign_proj-module-tester-label" data-id="${proj.project_id}" data-moduleid="${module.project_module_id}" data-project="${proj.project_name}" data-module="${module.module_name}">
                                                        <span class="nav-icon">
                                                            <i class="fa fa-user-plus me-sm-1"></i>
                                                        </span>Add Tester(s)
                                                    </a>
                                                </span>` : `
                                                <div class="spinner-border text-secondary access-spinner me-5 text-center" role="status"></div>
                                                <span class="editAccess display-none">
                                                    <a class="btn btn-secondary btn-sm text-white fs-11 mx-2 assign_proj-module-tester-label" data-id="${proj.project_id}" data-moduleid="${module.project_module_id}" data-project="${proj.project_name}" data-module="${module.module_name}">
                                                        <span class="nav-icon">
                                                            <i class="fa fa-user-plus me-sm-1"></i>
                                                        </span>Change Tester(s)
                                                    </a>
                                                </span>
                                            `}
                                        </td>
                                    </tr>
                                `;
                            });
                        }
                    });
                }
                $('#project-assign-data').html(rows);
                $('#loader-overlay').hide();
                var can_add = data.can_add;
                var can_edit = data.can_edit;
                var can_delete = data.can_delete;
                var can_view = data.can_view;
                PermissionButtons(can_add,can_edit,can_delete,can_view);
//                $('#pagination-links').html(data.pagination);
$('#module-pagination-links').html(data.pagination);
                if(assign_proj_search_data!=''){
                    $('.totalassignedProj').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalassignedProj + '</span>');
                }else{
                    $('.totalassignedProj').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalassignedProj + '</span>');
                }
                $('#loader-wrapper').hide();
            } else {
                $(".module_icon").removeClass('box-border');
                $(".user_icon").addClass('box-border');
                $(".moduleassigntbl").removeClass('display-block').addClass('display-none');
                $(".userresp_tbl").removeClass('display-none').addClass('display-block').find('tbody').html(data.users);
                let rows = '';
                $('#project-assign-user-data').html('');
                $('.totalUsers').html('');
                $('#project-assign-user-data').html(data);
                if (data.users.data.length === 0) {
                    rows = '<tr class="text-center fs-12"><td colspan="5" class="text-danger">No Data Available.</td></tr>';
                } else {
                    $.each(data.users.data, function(index, user) {                        
                        let contact_no = (user.contact_no === null || user.contact_no === undefined || user.contact_no === '') ? '-' : user.contact_no;

                        let isActiveIcon = user.user_status 
                                        ? '<span class="nav-icon fs-20"><i class="icon-md cil-toggle-on text-success"></i></span>' 
                                        : '<span class="nav-icon fs-20"><i class="icon-md cil-toggle-off text-secondary"></i></span>'; 

                        let userPhotoPath = `{{ asset('images/') }}/${user.user_photo}`;
                        let imgElement = document.createElement('img');
                        imgElement.className = 'avatar-img';
                        imgElement.src = userPhotoPath;
                        imgElement.alt = 'User Photo';       

                        let assignproj_btn = user.user_status ? '<a class="btn btn-sm text-white fs-11 mx-2 tg-btn" href="/projects/ProjectAssign/' + user.user_id + '/' + user.role_id + '"><span class="nav-icon"><i class="fa fa-tags me-sm-1"></i></span>Assign Project</a><a class="btn btn-sm text-blue fs-11 btn-info me-1" href="/projects/ViewProjectAssign/' + user.user_id + '/' + user.role_id +'"><span class="nav-icon"><i class="fa fa-eye me-sm-1"></i></span>Assignment Details</a>' : '';

                        let tr_cls = user.user_status ? '' : 'tr_danger_cls';

                        rows +='<tr class="align-middle '+tr_cls+'"><td class=" text-center"><div class="avatar avatar-md" id="imageContainer_'+user.user_id+'"></div></td><td class="fs-12 text-capitalize">' + user.name + '</td><div class="text-info">'+"( "+user.role.role_name+" )"+'</div></td><td class="fs-12">' + user.email + '</td><td class="fs-12"><span class="nav-icon me-lg-1"><i class="fa fa-phone text-muted"></i></span>: '+ contact_no +'</div></td><td class="text-center">'+isActiveIcon+'</td><td>'+assignproj_btn+'</td></tr>';                   
                    });
                }
                $('#project-assign-user-data').html(rows);
                
                var can_add = data.can_add;
                var can_edit = data.can_edit;
                var can_delete = data.can_delete;
                var can_view = data.can_view;
                PermissionButtons(can_add,can_edit,can_delete,can_view);
                // Append the img elements after the rows have been added to the DOM
                $.each(data.users.data, function(index, user) {
                    let imageContainerId = 'imageContainer_'+user.user_id;
                    let userPhotoPath = `{{ asset('images/') }}/${user.user_photo}`;
                    let imgElement = document.createElement('img');
                    imgElement.className = 'avatar-img';
                    imgElement.src = userPhotoPath;
                    imgElement.alt = 'User Photo';
                    $('#imageContainer_'+user.user_id).html(imgElement)
                });
                $('#loader-overlay').hide();
//                $('#pagination-links').html(data.pagination);
$('#user-pagination-links').html(data.pagination);
                if(assign_proj_search_data!=''){
                    $('.totalUsers').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalUsers + '</span>');
                }else{
                    $('.totalUsers').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalUsers + '</span>');
                }
            }
            $('#loader-wrapper').hide();
        },
        error: function(xhr) {
            console.log('Error:', xhr);
        }
    });
}

$('#assignProjectForm').on('submit', function(event) {
    event.preventDefault(); 
    let form = $(this);
    let actionUrl = form.attr('action');
    let method = form.attr('method');
    let formData = form.serialize();
    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');
    $.ajax({
        url: actionUrl,
        method: method,
        data: formData,
        success: function(response) {
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            window.location.href = '/projects/assignProject';
        },
        error: function(response) {
            let errors = response.responseJSON.errors;
            if(errors.project_id){
                $('#ProjectNameError').text(errors.project_id[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#ProjectNameError').html('');
            }
            if(errors.project_module_id){
                $('#ProjectModuleError').text('\t'+errors.project_module_id[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#ProjectModuleError').html('');
            }
        }
    });
});
$('#addTestCaseForm,#editTestCaseForm').on('submit', function(event) {
    event.preventDefault(); 
    let form = $(this);
    let actionUrl = form.attr('action');
    let method = form.attr('method');
//    let formData = form.serialize();
    let formData = new FormData(form[0]);

    // Append Dropzone files to FormData
    if (dropzone.getQueuedFiles().length > 0) {
        dropzone.getQueuedFiles().forEach(function (file) {
//          formData.append('file', file); // Match the controller's expected file input name - single file upload //
            formData.append('file[]', file); // Multiple file upload //
        });
    } 
    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');

    $.ajax({
        url: actionUrl,
        method: method,
        data: formData,
        contentType: false, // Required for FormData
        processData: false, // Required for FormData
        success: function(response) {
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            window.location.href = '/testcase/testcases';
            dropzone.removeAllFiles(); // Clear Dropzone after success
        },
        error: function(response) {
            //let errors = response.responseJSON.errors;
            console.log('Error Response:', response); // Debug the response
            let errors = response.responseJSON && response.responseJSON.errors ? response.responseJSON.errors : {};

            // Clear previous errors
            $('#ProjectNameError, #ProjectModuleError, #TestCaseTitleError, #TestCaseVersionError, #TcaseCategoryError, #TcasePriorityError, #TestCasePreCondError, #TestCaseExpResError, #ExpectedExecutionDateError').html('');

            /*if(errors.project_id){
                $('#ProjectNameError').text(errors.project_id[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#ProjectNameError').html('');
            }

            if(errors.module_id){
                $('#ProjectModuleError').text(errors.module_id[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#ProjectModuleError').html('');
            }

            if(errors.test_case_title){
                $('#TestCaseTitleError').text(errors.test_case_title[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#TestCaseTitleError').html('');
            }

            if(errors.testcase_version){
                $('#TestCaseVersionError').text(errors.testcase_version[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#TestCaseVersionError').html('');
            }

            if(errors.testcase_category){
                $('#TcaseCategoryError').text(errors.testcase_category[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#TcaseCategoryError').html('');
            }

            if(errors.testcase_priority){
                $('#TcasePriorityError').text(errors.testcase_priority[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#TcasePriorityError').html('');
            }

            if(errors.testcase_pre_condition){
                $('#TestCasePreCondError').text(errors.testcase_pre_condition[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#TestCasePreCondError').html('');
            }

            if(errors.testcase_expected_result){
                $('#TestCaseExpResError').text(errors.testcase_expected_result[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#TestCaseExpResError').html('');
            }

            if (errors.file) {
                alert(errors.file[0]); // Display file validation errors
            }*/
            if (errors.project_id) {
                $('#ProjectNameError').text(errors.project_id[0]);
            }
            if (errors.module_id) {
                $('#ProjectModuleError').text(errors.module_id[0]);
            }
            if (errors.test_case_title) {
                $('#TestCaseTitleError').text(errors.test_case_title[0]);
            }
            if (errors.testcase_version) {
                $('#TestCaseVersionError').text(errors.testcase_version[0]);
            }
            if (errors.testcase_category) {
                $('#TcaseCategoryError').text(errors.testcase_category[0]);
            }
            if (errors.testcase_priority) {
                $('#TcasePriorityError').text(errors.testcase_priority[0]);
            }
            if (errors.testcase_pre_condition) {
                $('#TestCasePreCondError').text(errors.testcase_pre_condition[0]);
            }
            if (errors.testcase_expected_result) {
                $('#TestCaseExpResError').text(errors.testcase_expected_result[0]);
            }
            if (errors.expected_execution_date){
                $('#ExpectedExecutionDateError').text(errors.expected_execution_date[0]);
            }
            if (errors.file) {
                alert(errors.file[0]);
            }
            $(".savebtn").removeAttr('disabled');
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
        }
    });
});
$(document).on('click', '.testcase_attach-view', function(event) { 
    event.preventDefault();     
    $('.attach_files').html('');
    $('#modalLoader').removeClass('display-none');
    var tCaseID = $(this).data('id'); 
    var url = '{{ route("testcase.viewTestcaseAttachment", ":test_case_id") }}'.replace(':test_case_id', tCaseID);    
    $('#viewAttachmentModal').modal('show'); 
    $.ajax({
        url: url,
        method: 'GET',
        success: function(data) { 
            $('#modalLoader').addClass('display-none');
            //console.log(data.attchments);
            var html = '';
            let indicatorsHtml = '';
            let itemsHtml = '';
            $.each(data.attchments, function(index, a_files) {
                let attachPhotoPath = `{{ asset('images/') }}/${a_files.testcase_attachment}`;     
                // Indicator button
                indicatorsHtml += `
                    <button type="button" 
                            data-coreui-target="#carouselExampleIndicators" 
                            data-coreui-slide-to="${index}" 
                            ${index === 0 ? 'class="active" aria-current="true"' : ''} 
                            aria-label="Slide ${index + 1}">
                    </button>
                `;
                
                // Carousel item
                itemsHtml += `
                    <div class="carousel-item ${index === 0 ? 'active' : ''}">
                        <img src="${attachPhotoPath}" class="d-block w-100 box-shadow blue-border radius-4" alt="Testcase Attachment">
                    </div>
                `;
            });
            
            // Build full carousel HTML
            let carouselHtml = `
                <div id="carouselExampleIndicators" class="carousel slide" data-coreui-ride="true">
                    <div class="carousel-indicators">
                        ${indicatorsHtml}
                    </div>
                    <div class="carousel-inner">
                        ${itemsHtml}
                    </div>
                    <button class="carousel-control-prev" type="button" data-coreui-target="#carouselExampleIndicators" data-coreui-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-coreui-target="#carouselExampleIndicators" data-coreui-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            `;
            
            // Set carousel HTML or display message if no attachments
            $('.attach_files').html(data.attchments.length > 0 ? carouselHtml : '<p>No attachments found.</p>');
            
            // Initialize carousel (if needed)
            $('#carouselExampleIndicators').carousel();
        },
        error: function(xhr, status, error) {
            $('#modalLoader').addClass('display-none');
            $('.attach_files').html('<p>Error loading attachments.</p>');
            console.error('Error fetching attachments:', error);
        }
    });   
});
function showCommentEditMode(tc_comment_id,editmode){ 
    if(editmode=='C'){
        //$("#comment_txtbox_"+tc_comment_id).hide();
        $("#comment_txtbox_"+tc_comment_id).addClass('display-none').removeClass('display-block');
        return false;
    }else if(editmode=='E'){
        //$("#comment_txtbox_"+tc_comment_id).show();
        $("#comment_txtbox_"+tc_comment_id).addClass('display-block').removeClass('display-none');
    }    
}
function saveComment(tc_comment_id){
    //$("#form_loader").show();
    $(".form_loader_"+tc_comment_id).show();
    var testcase_commet = $("#testcase_commet_"+tc_comment_id).val();
    $.ajax({
        url: "{{ route('testcase.saveComment') }}",
        method: 'POST',
        data: { 
            _token: '{{ csrf_token() }}',
            tc_comment_id: tc_comment_id,
            testcase_commet: testcase_commet, 
        },
        success: function(data) { 
            console.log(data.success+" in success");
            if (data.success==true) {
                $("#comment_txtbox_"+tc_comment_id).removeClass('display-block').addClass('display-none');
                $("#comment_response_"+tc_comment_id).html(data.message);
                var updated_comment=$("#testcase_commet_"+tc_comment_id).val();
                $("#old_comment_"+tc_comment_id).text(updated_comment);
                var update_date = data.update_date;
                var update_time = data.update_time;
                $("#updt_cmnt_dt_"+tc_comment_id).text(update_date+" "+update_time);
                //$("#form_loader").hide();
                $(".form_loader_"+tc_comment_id).hide();
            } else {
                //$("#form_loader").hide();
                $(".form_loader_"+tc_comment_id).hide();
                alert('Error: ' + data.message);
            }
        },
        error: function(xhr, status, error) {
            //$("#form_loader").hide();
            $(".form_loader_"+tc_comment_id).hide();
            console.error('AJAX Error:', status, error);
        }
    });
}
function CommentDelete(tc_comment_id){
    if (!confirm('Are you sure you want to delete this comment?')) {
        return;
    }
    $(".form_loader_"+tc_comment_id).show();
    $.ajax({
        url: "{{ route('testcase.deletecomment') }}",
        method: 'POST',
        data: { 
            _token: '{{ csrf_token() }}',
            tc_comment_id: tc_comment_id,
        },
        success: function(data) { 
            if (data.success==true) {
                $("#comment_response_"+tc_comment_id).html(data.message);
            }
            $(".form_loader_"+tc_comment_id).hide();
            window.location.reload();
        },
        error: function(xhr, status, error) {
            $(".form_loader_"+tc_comment_id).hide();
            console.error('AJAX Error:', status, error);
        }
    });
}
$("#deleteSelectedTestcases").on('click', function(event) {
    let selected = $('input[name="test_case_ids[]"]:checked').length;
    if (selected === 0) {
        alert('Please select at least one checkbox to delete the data.');
        event.preventDefault();
    } else {
        if (confirm('Are you sure you want to delete the selected testcase(s)?.It may delete all relavant data and attachments.')) {
            $('#deleteTestcases').submit();
        }else{
            event.preventDefault();
        }
    }
});
$("#testcase_search_data").on('keyup', function() { 
    let testcase_search_data = $('#testcase_search_data').val();
    if (testcase_search_data === '') {
        fetchTestcases(); // Fetch all categories if search box is empty
    } else {
        fetchTestcases(1); // Fetch filtered categories
    }
});
$(document).on('click', '.pagination.testcases a', function(e) {
    $('#loader-overlay').show();
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1];
    fetchTestcases(page);
});
function fetchTestcases(page = 1) {
    $(".filter_loader").show();
    let testcase_search_data = $('#testcase_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');
    $.ajax({
        url: "{{ route('testcase.testcases') }}",
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),testcase_search_data: testcase_search_data, page: page,clicked_menu: clicked_menu,clicked_submenu: clicked_submenu },
        success: function(data) {
            let rows = '';
            $('#testcase-data').html('');
            $('.totalTestcases').html('');
            var role = data.role;
            if (data.testcases.data.length === 0) {
                rows = '<tr class="text-center fs-12"><td colspan="9" class="text-danger">No Data Available.</td></tr>';
            } else { 
                const groupedTestcases = data.testcases.data.reduce((acc, testcase) => {
                    const projectName = testcase.project_name; // Fallback if project_name is null
                    if (!acc[projectName]) {
                        acc[projectName] = [];
                    }
                    acc[projectName].push(testcase);
                    return acc;
                }, {});
                for (const projectName in groupedTestcases) {
                    const projectTestcases = groupedTestcases[projectName];
                    rows += `
                        <tr class="align-middle">
                            <td colspan="9" class="fs-14 text-uppercase p-1 green_td">
                                <div class="mx-2 teal-green">
                                    <span>${projectName}</span>
                                </div>
                            </td>
                        </tr>
                    `;
                    projectTestcases.forEach(t_case => {
                        var set_cls = ''; 
                        var horn_icon = '';
                        var horn = '';
                        let today = new Date().toISOString().split('T')[0]; 
                        let expExecDate = t_case.expected_execution_date;
                        let date1 = new Date(today).getTime();
                        let date2 = new Date(expExecDate).getTime();
                        let trCls = '';
                        if (expExecDate && expExecDate !== '') {
                            if (date1 > date2) {
                                trCls = 'user_clr1_light';
                                horn_icon = '<i class="fa fa-bullhorn horn-red fs-12 ms-1" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Action Required By Tester :  Change expected execution date for this testcase."></i>';
                            }
                        }
                        if(role !== 'Developer' || $role == 'developer'){
                            set_cls = trCls;
                            horn = horn_icon;
                        }
                        
                        let createdAt = t_case.created_on ? formatDate(new Date(t_case.created_on)) : '-';
                        let updatedAt = t_case.updated_on ? formatDate(new Date(t_case.updated_on)) : '-';
                        let checkbox = '<input class="form-check-input no-radius select-item" type="checkbox" name="test_case_ids[]" value="' + t_case.encrypted_id + '"><label class="form-check-label" for="flexCheckDefault"></label>';

                        let priorityBadge = '';
                        switch (t_case.tcase_priority) {
                            case 'High':
                                priorityBadge = 'red-badge';
                                break;
                            case 'Medium':
                                priorityBadge = 'orange-badge';
                                break;
                            case 'Low':
                                priorityBadge = 'green-badge';
                                break;
                            default:
                                priorityBadge = '';
                        }
                        const className = (role !== 'Developer' || role === 'developer') ? set_cls : '';
                        rows += `<tr class="align-middle ${className}"><td class="text-center">${checkbox}</td><td class="fs-12"><a href="/testcase/viewTestcase/${t_case.test_case_id}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="View Testcase"><span class="dotted-underline">${t_case.testcase_number}</span></a>${horn}<br/><div class="text-secondary fs-12 float-start mt-1">Module :</div> <div class="float-start mod_name m-1 text-white radius-4 fs-10">${t_case.module_name}</div><div class="mt-2">${t_case.attachments_count > 0 ? `<a data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="(${t_case.attachments_count}) Attachments" class="cursor-pointer testcase_attach-view" data-id="${t_case.test_case_id}"><i class="fa fa-paperclip me-2 ms-1 fs-14 clip-cls" style="font-size: 16px;"></i></a>` : ''}
                        </div></td><td class="fs-13 text-dark">${t_case.test_case_title}<br/>
                        <span class="text-secondary fs-12">Version :</span><span class="text-info font-600">${t_case.testcase_version}</span></td><td class="fs-12">
                        ${t_case.tc_category}</td><td class="fs-13"><span class="badge radius-4 ${priorityBadge}">${t_case.tcase_priority}</span></td><td class="fs-12">
                        ${t_case.testcase_status}</td><td><div class="small text-body-secondary fs-13">${createdAt}</div><div class="fs-12 text-nowrap">Created By: ${t_case.creator ? t_case.creator.name : '-'}</div></td><td><div class="small text-body-secondary fs-13">${updatedAt}</div><div class="fs-12 text-nowrap">${t_case.updated_by && t_case.updater ? `Updated By: ${t_case.updater.name}` : ''}</div></td><td>
                        <div class="spinner-border text-skyblue access-spinner me-5 text-center" role="status"></div><span class="editAccess display-none"><a href="/testcase/editTestcase/${t_case.test_case_id}" class="btn btn-info btn-sm text-white fs-12"><span class="nav-icon"><i class="icon-md cil-pencil"></i></span></a></span></td></tr>`;
                    }); // projectTestcases.forEach //
                } // for //
            }
            $('#testcase-data').html(rows);
            $('#loader-overlay').hide();
            $(".filter_loader").hide();
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-coreui-toggle="tooltip"]'));
            tooltipTriggerList.forEach(function (tooltipTriggerEl) {
                new coreui.Tooltip(tooltipTriggerEl, {
                    html: true // Enable HTML rendering in the tooltip
                });
            }); 
            var can_add = data.can_add;
            var can_edit = data.can_edit;
            var can_delete = data.can_delete;
            var can_view = data.can_view;
            PermissionButtons(can_add,can_edit,can_delete,can_view);
            $('#pagination-links').html(data.pagination);
            if(testcase_search_data!=''){
                $('.totalTestcases').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalTestcases + '</span>');
            }else{
                $('.totalTestcases').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalTestcases + '</span>');
            }
        },
        error: function(xhr) {
            console.log('Error:', xhr);
            $('#loader-overlay').hide();
        }        
    });
}
function filterByPriority(tcase_pri_id,button){
    $(".filter_loader").show();
    let tcase_priority = button.textContent.trim();  
    let testcase_search_data = $('#testcase_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');
    if(tcase_priority=='High'){
        $(button).removeClass('light-red-badge').addClass('red-badge');
        $("#orange-id").removeClass('orange-badge').addClass('light-orange-badge');
        $("#green-id").removeClass('green-badge').addClass('light-green-badge');
        $("#all").removeClass('darkgrey').addClass('btn-secondary');
    }else if(tcase_priority=='Medium'){
        $(button).removeClass('light-orange-badge').addClass('orange-badge');
        $("#red-id").removeClass('red-badge').addClass('light-red-badge');
        $("#green-id").removeClass('green-badge').addClass('light-green-badge');
        $("#all").removeClass('darkgrey').addClass('btn-secondary');
    }else if(tcase_priority=='Low'){
        $(button).removeClass('light-green-badge').addClass('green-badge');
        $("#red-id").removeClass('red-badge').addClass('light-red-badge');
        $("#orange-id").removeClass('orange-badge').addClass('light-orange-badge');
        $("#all").removeClass('darkgrey').addClass('btn-secondary');
    }else if(tcase_priority=='All'){
        $("#all").removeClass('btn-secondary').addClass('darkgrey');
        $("#red-id").removeClass('red-badge').addClass('light-red-badge');
        $("#orange-id").removeClass('orange-badge').addClass('light-orange-badge');
        $("#green-id").removeClass('green-badge').addClass('light-green-badge');
    }
    $.ajax({
        url: "{{ route('testcase.testcases') }}",
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),testcase_search_data: testcase_search_data, page: 1,clicked_menu: clicked_menu,clicked_submenu: clicked_submenu,'priority':tcase_pri_id },
        success: function(data) {
            let rows = '';
            $('#testcase-data').html('');
            $('.totalTestcases').html('');
            var role = data.role;
            if (data.testcases.data.length === 0) {
                rows = '<tr class="text-center fs-12"><td colspan="9" class="text-danger">No Data Available.</td></tr>';
            } else { 
                const groupedTestcases = data.testcases.data.reduce((acc, testcase) => {
                    const projectName = testcase.project_name; // Fallback if project_name is null
                    if (!acc[projectName]) {
                        acc[projectName] = [];
                    }
                    acc[projectName].push(testcase);
                    return acc;
                }, {});
                for (const projectName in groupedTestcases) {
                    const projectTestcases = groupedTestcases[projectName];
                    rows += `
                        <tr class="align-middle">
                            <td colspan="9" class="fs-14 text-uppercase p-1 green_td">
                                <div class="mx-2 teal-green">
                                    <span>${projectName}</span>
                                </div>
                            </td>
                        </tr>
                    `;
                    projectTestcases.forEach(t_case => {
                        var set_cls = ''; 
                        var horn_icon = '';
                        var horn = '';
                        let today = new Date().toISOString().split('T')[0]; 
                        let expExecDate = t_case.expected_execution_date;
                        let date1 = new Date(today).getTime();
                        let date2 = new Date(expExecDate).getTime();
                        let trCls = '';
                        if (expExecDate && expExecDate !== '') {
                            if (date1 > date2) {
                                trCls = 'user_clr1_light';
                                horn_icon = '<i class="fa fa-bullhorn horn-red fs-12 ms-1" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Action Required By Tester :  Change expected execution date for this testcase."></i>';
                            }
                        }
                        if(role !== 'Developer' || $role == 'developer'){
                            set_cls = trCls;
                            horn = horn_icon;
                        }

                        let createdAt = t_case.created_on ? formatDate(new Date(t_case.created_on)) : '-';
                        let updatedAt = t_case.updated_on ? formatDate(new Date(t_case.updated_on)) : '-';
                        let checkbox = '<input class="form-check-input no-radius select-item" type="checkbox" name="test_case_ids[]" value="' + t_case.encrypted_id + '"><label class="form-check-label" for="flexCheckDefault"></label>';

                        let priorityBadge = '';
                        switch (t_case.tcase_priority) {
                            case 'High':
                                priorityBadge = 'red-badge';
                                break;
                            case 'Medium':
                                priorityBadge = 'orange-badge';
                                break;
                            case 'Low':
                                priorityBadge = 'green-badge';
                                break;
                            default:
                                priorityBadge = '';
                        }
                        const className = (role !== 'Developer' || role === 'developer') ? set_cls : '';
                        rows += `<tr class="align-middle ${className}"><td class="text-center">${checkbox}</td><td class="fs-12"><a href="/testcase/viewTestcase/${t_case.test_case_id}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="View Testcase"><span class="dotted-underline">${t_case.testcase_number}</span></a>${horn}<br/><div class="text-secondary fs-12 float-start mt-1">Module :</div> <div class="float-start mod_name m-1 text-white radius-4 fs-10">${t_case.module_name}</div><div class="mt-2">${t_case.attachments_count > 0 ? `<a data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="(${t_case.attachments_count}) Attachments" class="cursor-pointer testcase_attach-view" data-id="${t_case.test_case_id}"><i class="fa fa-paperclip me-2 ms-1 fs-14 clip-cls" style="font-size: 16px;"></i></a>` : ''}
                        </div></td><td class="fs-13 text-dark">${t_case.test_case_title}<br/>
                        <span class="text-secondary fs-12">Version :</span><span class="text-info font-600">${t_case.testcase_version}</span></td><td class="fs-12">
                        ${t_case.tc_category}</td><td class="fs-13"><span class="badge radius-4 ${priorityBadge}">${t_case.tcase_priority}</span></td><td class="fs-12">
                        ${t_case.testcase_status}</td><td><div class="small text-body-secondary fs-13">${createdAt}</div><div class="fs-12 text-nowrap">Created By: ${t_case.creator ? t_case.creator.name : '-'}</div></td><td><div class="small text-body-secondary fs-13">${updatedAt}</div><div class="fs-12 text-nowrap">${t_case.updated_by && t_case.updater ? `Updated By: ${t_case.updater.name}` : ''}</div></td><td>
                        <div class="spinner-border text-skyblue access-spinner me-5 text-center" role="status"></div><span class="editAccess display-none"><a href="/testcase/editTestcase/${t_case.test_case_id}" class="btn btn-info btn-sm text-white fs-12"><span class="nav-icon"><i class="icon-md cil-pencil"></i></span></a></span></td></tr>`;
                    }); // projectTestcases.forEach //
                } // for //
            }
            $('#testcase-data').html(rows);
            $('#loader-overlay').hide();
            $(".filter_loader").hide();
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-coreui-toggle="tooltip"]'));
            tooltipTriggerList.forEach(function (tooltipTriggerEl) {
                new coreui.Tooltip(tooltipTriggerEl, {
                    html: true // Enable HTML rendering in the tooltip
                });
            }); 
            var can_add = data.can_add;
            var can_edit = data.can_edit;
            var can_delete = data.can_delete;
            var can_view = data.can_view;
            PermissionButtons(can_add,can_edit,can_delete,can_view);
            $('#pagination-links').html(data.pagination);
            if(testcase_search_data!=''){
                $('.totalTestcases').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalTestcases + '</span>');
            }else{
                $('.totalTestcases').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalTestcases + '</span>');
            }
        },
        error: function(xhr) {
            console.log('Error:', xhr);
            $('#loader-overlay').hide();
        }        
    });
}

$(document).on('click', '.testcase-model', function(event) {
    $('.exp_date_data').html('');
    event.preventDefault();     
    $('#modalLoader').removeClass('display-none');
    var tCaseID = $(this).data('id');
    var tcaseDate = $(this).data('date');
    var url = '{{ route("testcase.changeDate", [":test_case_id", ":expected_execution_date"]) }}'
    .replace(':test_case_id', tCaseID).replace(':expected_execution_date', tcaseDate);  
    $('#viewExpiredTcaseModal').modal('show');  
    $.ajax({
        url: url,
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(data) {             
            var result = (typeof data === 'object') ? data : $.parseJSON(data);
            var getexpDate = result.getexpDate;
            $('#modalLoader').addClass('display-none');
            var html = '';
            html+=`<div class="row">
                <input type="hidden" name="testcaseid" id="testcaseid" value="${ getexpDate.test_case_id }" />
                <input type="hidden" name="hidden_old_date" id="hidden_old_date" value="${ getexpDate.expected_execution_date }" />
                <div class="mb-2 row">
                    <label class="col-sm-4 col-form-label fs-12" for="">Testcase Number</label>
                    <div class="col-sm-8">
                        <span class="mod_name text-white radius-4 fs-10 p-1 px-2">${ getexpDate.testcase_number }</span>
                    </div>
                </div>
                <div class="mb-2 row">
                    <label class="col-sm-4 col-form-label fs-12" for="">Testcase Title</label>
                    <div class="col-sm-8">
                        <span class="mod_name text-white radius-4 fs-10 p-1 px-2">${ getexpDate.test_case_title }</span>
                    </div>
                </div>

                <div class="mb-2 row">
                    <label class="col-sm-4 col-form-label fs-12" for="">Expired Expected Execution Date</label>
                    <div class="col-sm-8">
                        <span class="mod_name text-white radius-4 fs-10 p-1 px-2">${ formatDate_only(getexpDate.expected_execution_date) }</span>
                    </div>
                </div>

                <div class="mb-2 row">
                    <label class="col-sm-4 col-form-label fs-12" for="">Expected Execution Date<span class="text-danger fs-14">*</span></label>
                    <div class="col-sm-6">
                        <input type="date" class="form-control fs-14" id="changed_date" name="changed_date"/>
                        <span class="text-danger fs-12" id="ExpExeDateError">@error('changed_date'){{$message}}@enderror</span>
                    </div>
                </div>

                <div class="mb-2 row">
                    <label class="col-sm-4 col-form-label fs-12" for="">Reason<span class="text-danger fs-14">*</span></label>
                    <div class="col-sm-6">
                        <textarea class="form-control fs-14" id="reason" name="reason" rows="5"  autocomplete="off" spellcheck="false"></textarea>
                        <span class="text-danger fs-12" id="ReasonError">@error('reason'){{$message}}@enderror</span>
                    </div>
                </div>

            </div>`;
            $('.exp_date_data').html(html);
        },
        error: function(xhr, status, error) {
            $('#modalLoader').addClass('display-none');
            $('.exp_date_data').html('<p>Error loading attachments.</p>');
            console.error('Error fetching attachments:', error);
        }
    });
});
$("#changeTestCaseExeDateForm").on('submit', function(event) {
    event.preventDefault(); 
    let form = $(this);
    let actionUrl = form.attr('action');
    let method = form.attr('method');
    let formData = form.serialize();

    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');
    $.ajax({
        url: actionUrl,
        method: method,
        data: formData,
        success: function(response) {
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            window.location.href = '/home';
        },
        error: function(response) {
            let errors = response.responseJSON.errors;
            if(errors.changed_date){
                $('#ExpExeDateError').text(errors.changed_date[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#ExpExeDateError').html('');
            }
            if(errors.reason){
                $('#ReasonError').text(errors.reason[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#ReasonError').html('');
            }
        }
    });
});
function filterByTstatus(tcase_status_id,button){
     $(".filter_loader").show();
    let tcase_status = button.textContent.trim();  
    let execution_search_data = $('#execution_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');
    if(tcase_status=='New'){
        $(button).removeClass('light-new-badge').addClass('new-badge');
        $("#attempt-id").removeClass('attempt-badge').addClass('light-attempt-badge');
        $("#close-id").removeClass('close-badge').addClass('light-close-badge');
        $("#all_status").removeClass('allstatus').addClass('btn-secondary');
    }else if(tcase_status=='Attempted'){
        $(button).removeClass('light-attempt-badge').addClass('attempt-badge');
        $("#new-id").removeClass('new-badge').addClass('light-new-badge');
        $("#close-id").removeClass('close-badge').addClass('light-close-badge');
        $("#all_status").removeClass('allstatus').addClass('btn-secondary');
    }else if(tcase_status=='Closed'){
        $(button).removeClass('light-close-badge').addClass('close-badge');
        $("#new-id").removeClass('new-badge').addClass('light-new-badge');
        $("#attempt-id").removeClass('attempt-badge').addClass('light-attempt-badge');
        $("#all_status").removeClass('allstatus').addClass('btn-secondary');
    }else if(tcase_status=='All'){
        $("#all_status").removeClass('btn-secondary').addClass('allstatus');
        $("#new-id").removeClass('new-badge').addClass('light-new-badge');
        $("#attempt-id").removeClass('attempt-badge').addClass('light-attempt-badge');
        $("#close-id").removeClass('close-badge').addClass('light-close-badge');
    }
}

$('#addExecutionForm,#editExecutionForm').on('submit', function(event) {
    event.preventDefault(); 
    let form = $(this);
    let actionUrl = form.attr('action');
    let method = form.attr('method');
    let formData = new FormData(form[0]);

    if (dropzone.getQueuedFiles().length > 0) {
        dropzone.getQueuedFiles().forEach(function (file) {
            formData.append('file[]', file); 
        });
    } 
    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');

    $.ajax({
        url: actionUrl,
        method: method,
        data: formData,
        contentType: false, 
        processData: false, 
        success: function(response) {
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            window.location.href = '/execution/executions';
            dropzone.removeAllFiles(); 
        },
        error: function(response) {
            let errors = response.responseJSON && response.responseJSON.errors ? response.responseJSON.errors : {};

            $('#TestCasePostCondError, #TestCaseActualResError, #TestCaseStepError, #ExecutionStatusError').html('');

            if (errors.testcase_post_condition) {
                $('#TestCasePostCondError').text(errors.testcase_post_condition[0]);
            }
            if (errors.testcase_actual_result) {
                $('#TestCaseActualResError').text(errors.testcase_actual_result[0]);
            }
            if (errors.editordata) {
                $('#TestCaseStepError').text(errors.editordata[0]);
            }
            if (errors.execution_status) {
                $('#ExecutionStatusError').text(errors.execution_status[0]);
            }
            if (errors.file) {
                alert(errors.file[0]);
            }
            $(".savebtn").removeAttr('disabled');
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
        }
    });
});

$(document).on('click', '.execution_attach-view', function(event) { 
    event.preventDefault();     
    $('.execution_attach_files').html('');
    $('#modalLoader').removeClass('display-none');
    var executeID = $(this).data('id'); 
    var url = '{{ route("execution.viewExecutionAttachment", ":execution_id") }}'.replace(':execution_id', executeID);    
    $('#viewExecutionAttachmentModal').modal('show');
    $.ajax({
        url: url,
        method: 'GET',
        success: function(data) { 
            $('#modalLoader').addClass('display-none');
            var html = '';
            let indicatorsHtml = '';
            let itemsHtml = '';

            $.each(data.execution_attchments, function(index, exe_files) {
                let exeattachPhotoPath = `{{ asset('images/') }}/${exe_files.execution_attachment}`;     
                // Indicator button
                indicatorsHtml += `
                    <button type="button" 
                            data-coreui-target="#carouselExampleIndicators" 
                            data-coreui-slide-to="${index}" 
                            ${index === 0 ? 'class="active" aria-current="true"' : ''} 
                            aria-label="Slide ${index + 1}">
                    </button>
                `;
                
                // Carousel item
                itemsHtml += `
                    <div class="carousel-item ${index === 0 ? 'active' : ''}">
                        <img src="${exeattachPhotoPath}" class="d-block w-100 box-shadow blue-border radius-4" alt="Execution Attachment">
                    </div>
                `;
            });


            let carouselHtml = `
                <div id="carouselExampleIndicators" class="carousel slide" data-coreui-ride="true">
                    <div class="carousel-indicators">
                        ${indicatorsHtml}
                    </div>
                    <div class="carousel-inner">
                        ${itemsHtml}
                    </div>
                    <button class="carousel-control-prev" type="button" data-coreui-target="#carouselExampleIndicators" data-coreui-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-coreui-target="#carouselExampleIndicators" data-coreui-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            `;
            
            // Set carousel HTML or display message if no attachments
            $('.execution_attach_files').html(data.execution_attchments.length > 0 ? carouselHtml : '<p>No attachments found.</p>');
            
            // Initialize carousel (if needed)
            $('#carouselExampleIndicators').carousel();
        },
        error: function(xhr, status, error) {
            $('#modalLoader').addClass('display-none');
            $('.execution_attach_files').html('<p>Error loading attachments.</p>');
            console.error('Error fetching attachments:', error);
        }
    });
});
function showExecutionCommentEditMode(execution_comment_id,editmode){
    if(editmode=='C'){
        $("#comment_exec_txtbox_"+execution_comment_id).addClass('display-none').removeClass('display-block');
        return false;
    }else if(editmode=='E'){
        $("#comment_exec_txtbox_"+execution_comment_id).addClass('display-block').removeClass('display-none');
    } 
}
function saveExecComment(execution_comment_id){
    $(".form_loader_"+execution_comment_id).show();
    var execution_commet = $("#execution_commet_"+execution_comment_id).val();
    $.ajax({
        url: "{{ route('execution.saveExecutionComment') }}",
        method: 'POST',
        data: { 
            _token: '{{ csrf_token() }}',
            execution_comment_id: execution_comment_id,
            execution_commet: execution_commet, 
        },
        success: function(data) { 
            console.log(data.success+" in success");
            if (data.success==true) {
                $("#comment_exec_txtbox_"+execution_comment_id).removeClass('display-block').addClass('display-none');
                $("#comment_Exec_response_"+execution_comment_id).html(data.message);
                var updated_exec_comment=$("#execution_commet_"+execution_comment_id).val();
                $("#old_exec_comment_"+execution_comment_id).text(updated_exec_comment);
                var update_date = data.update_date;
                var update_time = data.update_time;
                $("#updt_exec_cmnt_dt_"+execution_comment_id).text(update_date+" "+update_time);
                $(".form_loader_"+execution_comment_id).hide();
            } else {
                $(".form_loader_"+execution_comment_id).hide();
                alert('Error: ' + data.message);
            }
        },
        error: function(xhr, status, error) {
            $(".form_loader_"+execution_comment_id).hide();
            console.error('AJAX Error:', status, error);
        }
    });
}
function CommentExecDelete(execution_comment_id){
    if (!confirm('Are you sure you want to delete this comment?')) {
        return;
    }
    $(".form_loader_"+execution_comment_id).show();
    $.ajax({
        url: "{{ route('execution.deleteexecutioncomment') }}",
        method: 'POST',
        data: { 
            _token: '{{ csrf_token() }}',
            execution_comment_id: execution_comment_id,
        },
        success: function(data) { 
            if (data.success==true) {
                $("#comment_Exec_response_"+execution_comment_id).html(data.message);
            }
            $(".form_loader_"+execution_comment_id).hide();
            window.location.reload();
        },
        error: function(xhr, status, error) {
            $(".form_loader_"+execution_comment_id).hide();
            console.error('AJAX Error:', status, error);
        }
    });
}
</script>

</body>
</html> 
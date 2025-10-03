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
<!--script src="{{ asset('js/graphic_chart.js') }}"></script-->
<script src="{{ asset('js/jquery.canvasjs.min.js') }}"></script>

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
    
//    fetchDefects("Fail",1);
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

    $(".list_icon").removeClass('box-border');
    $(".card_icon").addClass('box-border');

    $(".export_spinner").hide();
    $(".export_spinner_tc").hide();

    $(".report_spinner").hide();
    $(".report_spinner_exec").hide();
    $(".report_spinner_defect").hide();
    $(".client_report_spinner").hide();

    $(".defstatus-spinner").hide();
    $(".def_spin").hide();
    $(".def_spiner_status").hide();
    $(".loader-container-chart").hide();
    $(".summerized_report_spinner").hide();
    
    //$(".export_tc_spinner").hide();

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

    /*$("#right-sidebar").hide();
    function showRightToggler(){
        //$("#right-sidebar").removeClass('display-none').addClass('display-block');
        $("#right-sidebar").show();
    }*/
    $('#right-sidebar').addClass('hidden');

});
var role_in_session = `{{ $role }}`;
if(role_in_session === 'Administrator' || role_in_session === 'administrator' || role_in_session === 'ADMINISTRATOR' || role_in_session === 'Admin' || role_in_session === 'admin' || role_in_session === 'ADMIN'){
    setInterval(UsersOnline, 30000);
}   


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
                    let editLink = '<span class="editAccess display-none"><a href="/role/editRole/' + role.encrypted_id + '" class="btn btn-info btn-sm text-white fs-12"><span class="nav-icon"><i class="icon-md cil-pencil"></i></span></a></span>';                   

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
    //console.log(formData);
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
            $('.savebtn').removeAttr('disabled');
            window.location.href = response.redirect_to;
    //        window.location.href = '/user/users';  // OLD //
            //const previousURL = document.referrer;
            //alert(previousURL);
            //console.log("Previous URL:", previousURL);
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
                    let actionLinks = '<button class="btn btn-outline-info btn-sm text-white fs-12 dropdown-toggle dropdownbtn" type="button" data-coreui-toggle="dropdown" aria-expanded="false"></button><ul class="dropdown-menu dropdown-menu-end drp-dwn border-none"><div class="spinner-border text-skyblue access-spinner me-5 text-center" role="status"></div><span class="editAccess display-none"><li class="btn btn-info btn-sm fs-12 dropdown_li"><a class="dropdown-item fs-12 text-white drp" href="/user/editProfile/'+ user.encrypted_id +'"><span class="nav-icon me-lg-1"><i class="icon-md cil-pencil"></i></span>Edit User</a></li></span><li><hr class="dropdown-divider"></li><div class="spinner-border text-secondary access-spinner me-5 text-center" role="status"></div><span class="viewAccess display-none"><li class="btn btn-secondary btn-sm fs-12 dropdown_li"><a class="dropdown-item fs-12 text-white drp" href="/user/viewProfile/'+ user.encrypted_id +'"><span class="nav-icon me-lg-1"><i class="icon-md cil-magnifying-glass"></i></span>View User</a></li></span></ul>';          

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
//    let form = $(this);
    let form = $(this)[0]; // Get the form element
//    let actionUrl = form.attr('action');
//    let method = form.attr('method');
//    let formData = form.serialize();
    let formData = new FormData(form);
    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');
    $.ajax({
        //url: actionUrl,
        //method: method,
        url: form.action,
        method: form.method,
        data: formData,
        processData: false, // Prevent jQuery from automatically transforming the data into a query string
        contentType: false, // Set content type to false to let jQuery set it correctly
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

                    let clientLogoPhotoPath = `{{ asset('images/') }}/${client.company_logo}`;


                    // Encrypt the category_id using Blade templating
                    let editLink = '<button class="btn btn-outline-info btn-sm text-white fs-12 dropdown-toggle dropdownbtn" type="button" data-coreui-toggle="dropdown" aria-expanded="false"></button><ul class="dropdown-menu dropdown-menu-end drp-dwn border-none"><div class="spinner-border text-skyblue access-spinner me-5 text-center" role="status"></div><span class="editAccess display-none"><li class="btn btn-info btn-sm fs-12 dropdown_li"> <a class="dropdown-item fs-12 text-white drp" href="/client/editClient/'+ client.encrypted_id +'"><span class="nav-icon me-lg-1"><i class="icon-md cil-pencil"></i></span>Edit Client</a></li></span><li><hr class="dropdown-divider"></li><div class="spinner-border text-secondary access-spinner me-5 text-center" role="status"></div><span class="viewAccess display-none"><li class="btn btn-secondary btn-sm fs-12 dropdown_li"> <a class="dropdown-item fs-12 text-white drp" href="/client/viewClient/'+client.encrypted_id +'"><span class="nav-icon me-lg-1"><i class="icon-md cil-magnifying-glass"></i></span>View Client</a></li></span></ul>';                   

                    rows +='<tr class="align-middle"><td class="text-center">' + checkbox + '</td><td class=" fs-12">' + client.company_name + '</td><td class="text-center"><div class="avatar avatar-md"><img class="avatar-img" src="'+clientLogoPhotoPath+'" alt="Client Photo"></div></td><td class="text-nowrap fs-12">' + client.client_name + '</td><td class="text-nowrap fs-12">' + client.contact_no + '</td><td class="text-center">' + isActiveIcon + '</td><td><div class="small text-body-secondary fs-13">' + createdAt + '</div><div class="fs-12 text-nowrap"> Created By : ' + client.creator.name + '</div></td><td><div class="small text-body-secondary fs-13">' + updatedAt + '</div><div class="fs-12 text-nowrap"> Updated By : ' + updatedBy + '</div></td><td >' +editLink+ '</td></tr>';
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

                    let editLink = '<span class="editAccess display-none"><a href="#" class="btn btn-info btn-sm text-white fs-12 edit-menu-label" data-id="' + menuslabel.menu_label_id + '" edit-testcase-status-label data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Edit Menu Label"><span class="nav-icon"><i class="icon-md cil-pencil"></i></span></a></span>';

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
/*$('#menu_search_data').on('keyup', function() { 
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
});*/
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
            /*for (const element of document.querySelectorAll('[data-coreui-toggle="tooltip"]')) {
                // eslint-disable-next-line no-new
                new coreui.Tooltip(element);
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
function fetchMenu_last_today(page = 1) {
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

$('#menu_search_data').on('keyup', function() {
    let menu_search_data = $(this).val();
    fetchMenu(1, menu_search_data); // Always fetch from page 1 on search
});

$(document).on('click', '.pagination.menus a', function(e) {
    e.preventDefault();
    $('#loader-overlay').show();
    let page = $(this).attr('href').split('page=')[1];
    let menu_search_data = $('#menu_search_data').val();
    fetchMenu(page, menu_search_data);
});

function fetchMenu_hina2(page = 1, menu_search_data = '') {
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
            $('.totalMenus').html(`Total Record(s): <span class="badge badge-sm fs-10 tg-badge ms-auto">${data.totalMenus}</span>`);

            let groupedMenus = data.groupedMenus;
            let menus = data.menus.data; // Use paginated data
            let allMenulabels = data.allMenulabels;
            let processedLabels = new Set();

            if (menus.length === 0) {
                rows_lbl += `<tr class="text-center fs-12"><td colspan="8" class="text-danger">${menu_search_data ? 'No Matching Data Found' : 'No Data Available'}</td></tr>`;
            } else {
                menus.forEach(menu => {
                    const labelId = menu.menu_label_id;
                    const labelName = menu.menulabel ? menu.menulabel.menu_label : allMenulabels[labelId] || `Label ${labelId}`;
                    const menusForLabel = groupedMenus[labelId] || [];
                    const menuCount = menusForLabel.length;

                    if (!processedLabels.has(labelId)) {
                        processedLabels.add(labelId);
                        rows_lbl += `
                            <tr class="align-middle">
                                <td colspan="8" class="fs-14 text-uppercase p-1 green_td">
                                    <div class="mx-2 teal-green">
                                        <span class="align-middle">${labelName}</span>
                                        <span class="badge tg-badge text-white fs-10 text-capitalize mt-5p float-end ms-2">${menuCount}</span>
                                        <span class="float-end text-capitalize fs-12 text-dark my-1">Menu(s): </span>
                                        <div class="line_seperator h-100 mx-2 text-body float-end text-opacity-100"></div>
                                        ${menuCount === 0 ? `
                                            <div class="spinner-border text-blue access-spinner my-1 float-end" role="status"></div>
                                            <span class="addAccess display-none">
                                                <a href="/admin/menus/add/${labelId}" class="btn btn-warning ms-1 btn-sm text-white fs-10 float-end">
                                                    <span class="nav-icon me-1"><i class="fa fa-plus fs-14"></i></span>Add Menu(s)
                                                </a>
                                            </span>
                                        ` : `
                                            <div class="spinner-border text-skyblue access-spinner text-center my-1 float-end" role="status"></div>
                                            <span class="editAccess display-none">
                                                <a href="/admin/menus/edit/${labelId}" class="btn btn-secondary ms-1 btn-sm text-white fs-10 float-end">
                                                    <span class="nav-icon me-1"><i class="fa fa-pencil-square fs-14"></i></span>Edit Menu(s)
                                                </a>
                                            </span>
                                        `}
                                    </div>
                                </td>
                            </tr>`;
                        if (menuCount === 0) {
                            rows_lbl += `<tr class="text-center fs-12"><td colspan="8" class="text-danger">No Menus Found</td></tr>`;
                        }
                    }

                    rows_lbl += `
                        <tr class="align-middle">
                            <td class="text-center">
                                <input class="form-check-input no-radius select-item" type="checkbox" name="menu_ids[]" value="${menu.encrypted_id}">
                            </td>
                            <td class="fs-12">${menu.menu_title}</td>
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
                                <div class="fs-12 text-nowrap">Created By: ${menu.creator ? menu.creator.name : menu.created_by || '-'}</div>
                            </td>
                            <td>
                                <div class="small text-body-secondary fs-13">${menu.updated_on ? new Date(menu.updated_on).toLocaleString('en-GB') : '-'}</div>
                                <div class="fs-12 text-nowrap">${menu.updater ? `Updated By: ${menu.updater.name}` : (menu.updated_by ? `Updated By: ${menu.updated_by}` : '-')}</div>
                            </td>
                        </tr>`;
                });
            }

            $('#menu-data').html(rows_lbl);
            $('#pagination-links').html(data.pagination);
            $('#loader-overlay').hide();

            PermissionButtons(data.can_add, data.can_edit, data.can_delete, data.can_view);

            if (menu_search_data) {
                $('.totalMenus').html(`Search Result(s): <span class="badge badge-sm fs-10 tg-badge ms-auto">${data.totalMenus}</span>`);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error fetching menu data:', error);
            $('#loader-overlay').hide();
        }
    });
}
function fetchMenu_hina3(page = 1, menu_search_data = '') {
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
            $('.totalMenus').html(`Total Record(s): <span class="badge badge-sm fs-10 tg-badge ms-auto">${data.totalMenus}</span>`);

//            let paginatedMenus = data.paginatedMenus;
            let paginatedMenus = data.menus;
            let groupedMenus = data.groupedMenus;
//            let menus = data.menus.data; // Use paginated data
//            let allMenulabels = data.allMenulabels;
//            let processedLabels = new Set();
            const processedLabels = [];

            if (paginatedMenus.length === 0) {
                rows_lbl += `<tr class="text-center fs-12"><td colspan="8" class="text-danger">${menu_search_data ? 'No Matching Data Found' : 'No Data Available'}</td></tr>`;
            } else {
                paginatedMenus.forEach(item => {
                    /*const labelId = menu.menu_label_id;
                    const labelName = menu.menulabel ? menu.menulabel.menu_label : allMenulabels[labelId] || `Label ${labelId}`;
                    const menusForLabel = groupedMenus[labelId] || [];
                    const menuCount = menusForLabel.length;*/

                    const labelId = item.menu_label_id;
                    const labelName = item.menu_label;
                    const menu = item.menu;
                    const isHeader = item.is_header;
                    const menusForLabel = groupedMenus[labelId] || [];
                    const menuCount = menusForLabel.length;

                    /*if (!processedLabels.has(labelId)) {
                        processedLabels.add(labelId);
                        rows_lbl += `
                            <tr class="align-middle">
                                <td colspan="8" class="fs-14 text-uppercase p-1 green_td">
                                    <div class="mx-2 teal-green">
                                        <span class="align-middle">${labelName}</span>
                                        <span class="badge tg-badge text-white fs-10 text-capitalize mt-5p float-end ms-2">${menuCount}</span>
                                        <span class="float-end text-capitalize fs-12 text-dark my-1">Menu(s): </span>
                                        <div class="line_seperator h-100 mx-2 text-body float-end text-opacity-100"></div>
                                        ${menuCount === 0 ? `
                                            <div class="spinner-border text-blue access-spinner my-1 float-end" role="status"></div>
                                            <span class="addAccess display-none">
                                                <a href="/admin/menus/add/${labelId}" class="btn btn-warning ms-1 btn-sm text-white fs-10 float-end">
                                                    <span class="nav-icon me-1"><i class="fa fa-plus fs-14"></i></span>Add Menu(s)
                                                </a>
                                            </span>
                                        ` : `
                                            <div class="spinner-border text-skyblue access-spinner text-center my-1 float-end" role="status"></div>
                                            <span class="editAccess display-none">
                                                <a href="/admin/menus/edit/${labelId}" class="btn btn-secondary ms-1 btn-sm text-white fs-10 float-end">
                                                    <span class="nav-icon me-1"><i class="fa fa-pencil-square fs-14"></i></span>Edit Menu(s)
                                                </a>
                                            </span>
                                        `}
                                    </div>
                                </td>
                            </tr>`;
                        if (menuCount === 0) {
                            rows_lbl += `<tr class="text-center fs-12"><td colspan="8" class="text-danger">No Menus Found</td></tr>`;
                        }
                    }

                    rows_lbl += `
                        <tr class="align-middle">
                            <td class="text-center">
                                <input class="form-check-input no-radius select-item" type="checkbox" name="menu_ids[]" value="${menu.encrypted_id}">
                            </td>
                            <td class="fs-12">${menu.menu_title}</td>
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
                                <div class="fs-12 text-nowrap">Created By: ${menu.creator ? menu.creator.name : menu.created_by || '-'}</div>
                            </td>
                            <td>
                                <div class="small text-body-secondary fs-13">${menu.updated_on ? new Date(menu.updated_on).toLocaleString('en-GB') : '-'}</div>
                                <div class="fs-12 text-nowrap">${menu.updater ? `Updated By: ${menu.updater.name}` : (menu.updated_by ? `Updated By: ${menu.updated_by}` : '-')}</div>
                            </td>
                        </tr>`;*/

                        if (isHeader && !processedLabels.includes(labelId)) {
                            processedLabels.push(labelId);
                            rows_lbl += `<tr class="align-middle">
                                            <td colspan="8" class="fs-14 text-uppercase p-1 green_td">
                                                <div class="mx-2 teal-green">
                                                <span class="align-middle">${labelName}</span>
                                                <span class="badge tg-badge text-white fs-10 text-capitalize mt-5p float-end ms-2">${menuCount}</span>
                                                <span class="float-end text-capitalize fs-12 text-dark my-1">Menu(s): </span>
                                                <div class="line_seperator h-100 mx-2 text-body float-end text-opacity-100"></div>`;
                                            if(menuCount==0){
                                                rows_lbl += `<div class="spinner-border text-blue access-spinner my-1 float-end" role="status"></div><span class="addAccess display-none">
                                                            <a href="/admin/menus/add/${labelId}" class="btn btn-warning ms-1 btn-sm text-white fs-10 float-end">
                                                                <span class="nav-icon me-1"><i class="fa fa-plus"></i></span>Add Menu(s)
                                                            </a>
                                                        </span>`;
                                            }else{
                                                rows_lbl += `<div class="spinner-border text-skyblue access-spinner text-center my-1 float-end" role="status"></div>
                                                <span class="editAccess display-none">
                                                    <a href="/admin/menus/edit/${labelId}" class="btn btn-secondary ms-1 btn-sm text-white fs-10 float-end">
                                                        <span class="nav-icon me-1"><i class="fa fa-pencil-square fs-14"></i></span>Edit Menu(s)
                                                    </a>
                                                </span>`;
                                            }
                                            rows_lbl += `</div></td></tr>`;
                                            if(menuCount==0){
                                                rows_lbl += `<tr class="text-center fs-12"><td colspan="8" class="text-danger">No Menus Found</td></tr>`;
                                            }
                        }else if (!isHeader && menu) {
                            rows_lbl += `<tr class="align-middle">
                                            <td class="text-center">
                                                <input class="form-check-input no-radius select-item" type="checkbox" name="menu_ids[]" value="${menu.encrypted_id}">
                                            </td>
                                            <td class="fs-12">${menu.menu_title}</td>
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
                                                <div class="fs-12 text-nowrap">Created By: ${menu.creator ? menu.creator.name : menu.created_by || '-'}</div>
                                            </td>
                                            <td>
                                                <div class="small text-body-secondary fs-13">${menu.updated_on ? new Date(menu.updated_on).toLocaleString('en-GB') : '-'}</div>
                                                <div class="fs-12 text-nowrap">${menu.updater ? `Updated By: ${menu.updater.name}` : (menu.updated_by ? `Updated By: ${menu.updated_by}` : '-')}</div>
                                            </td>
                                        </tr>`;
                        }
                });
                if (paginatedMenus.length === 0) {
                    rows_lbl += `<tr class="text-center fs-12">
                                    <td colspan="8" class="text-danger">No Data Available</td>
                                </tr>`;
                }
            }

            $('#menu-data').html(rows_lbl);
            $('#pagination-links').html(data.pagination);
            $('#loader-overlay').hide();

            PermissionButtons(data.can_add, data.can_edit, data.can_delete, data.can_view);

            if (menu_search_data) {
                $('.totalMenus').html(`Search Result(s): <span class="badge badge-sm fs-10 tg-badge ms-auto">${data.totalMenus}</span>`);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error fetching menu data:', error);
            $('#loader-overlay').hide();
        }
    });
}
function fetchMenu_hina3_3(page = 1, menu_search_data = '') {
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
            $('.totalMenus').html(`Total Record(s): <span class="badge badge-sm fs-10 tg-badge ms-auto">${data.totalMenus}</span>`);
            let paginatedMenus = data.menus;
            let groupedMenus = data.groupedMenus;
            const processedLabels = [];

            if (paginatedMenus.length === 0) {
                rows_lbl += `<tr class="text-center fs-12"><td colspan="8" class="text-danger">${menu_search_data ? 'No Matching Data Found' : 'No Data Available'}</td></tr>`;
            } else {
                let currentLabel = null;
                paginatedMenus.forEach(item => {
                    let isHeader = item.is_header;
                    let labelId = item.menu_label_id;
                    let labelName = item.menu_label;
                    let menu = item.menu;
                    let menusForLabel = groupedMenus[labelId] || [];
                    let menuCount = menusForLabel.length;

                    if (isHeader && !processedLabels.includes(labelId)) {
                        processedLabels.push(labelId);
                        currentLabel = labelId;
                        rows_lbl += `<tr class="align-middle">
                                        <td colspan="8" class="fs-14 text-uppercase p-1 green_td">
                                            <div class="mx-2 teal-green">
                                                <span class="align-middle">${labelName}</span>
                                                <span class="badge tg-badge text-white fs-10 text-capitalize mt-5p float-end ms-2">${menuCount}</span>
                                                <span class="float-end text-capitalize fs-12 text-dark my-1">Menu(s): </span>
                                                <div class="line_seperator h-100 mx-2 text-body float-end text-opacity-100"></div>`;
                        if (menuCount === 0) {
                            rows_lbl += `<div class="spinner-border text-blue access-spinner my-1 float-end" role="status"></div><span class="addAccess display-none">
                                            <a href="/admin/menus/add/${labelId}" class="btn btn-warning ms-1 btn-sm text-white fs-10 float-end">
                                                <span class="nav-icon me-1"><i class="fa fa-plus"></i></span>Add Menu(s)
                                            </a>
                                        </span>`;
                        } else {
                            rows_lbl += `<div class="spinner-border text-skyblue access-spinner text-center my-1 float-end" role="status"></div>
                                        <span class="editAccess display-none">
                                            <a href="/admin/menus/edit/${labelId}" class="btn btn-secondary ms-1 btn-sm text-white fs-10 float-end">
                                                <span class="nav-icon me-1"><i class="fa fa-pencil-square fs-14"></i></span>Edit Menu(s)
                                            </a>
                                        </span>`;
                        }
                        rows_lbl += `</div></td></tr>`;
                        if (menuCount === 0) {
                            rows_lbl += `<tr class="text-center fs-12"><td colspan="8" class="text-danger">No Menus Found</td></tr>`;
                        }
                    } else if (!isHeader && menu && currentLabel === labelId) {
                        rows_lbl += `<tr class="align-middle">
                                        <td class="text-center">
                                            <input class="form-check-input no-radius select-item" type="checkbox" name="menu_ids[]" value="${menu.encrypted_id}">
                                        </td>
                                        <td class="fs-12">${menu.menu_title}</td>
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
                                            <div class="fs-12 text-nowrap">Created By: ${menu.created_by || '-'}</div>
                                        </td>
                                        <td>
                                            <div class="small text-body-secondary fs-13">${menu.updated_on ? new Date(menu.updated_on).toLocaleString('en-GB') : '-'}</div>
                                            <div class="fs-12 text-nowrap">${menu.updated_by ? `Updated By: ${menu.updated_by}` : '-'}</div>
                                        </td>
                                    </tr>`;
                    }
                });
            }

            $('#menu-data').html(rows_lbl);
            $('#pagination-links').html(data.pagination);
            $('#loader-overlay').hide();

            PermissionButtons(data.can_add, data.can_edit, data.can_delete, data.can_view);

            if (menu_search_data) {
                $('.totalMenus').html(`Search Result(s): <span class="badge badge-sm fs-10 tg-badge ms-auto">${data.totalMenus}</span>`);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error fetching menu data:', error);
            $('#loader-overlay').hide();
        }
    });
}
function fetchMenu(page = 1, menu_search_data = '') {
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
            $('.totalMenus').html(`Total Record(s): <span class="badge badge-sm fs-10 tg-badge ms-auto">${data.totalMenus}</span>`);
            let paginatedMenus = data.menus;
            let groupedMenus = data.groupedMenus;
            const processedLabels = [];

            if (paginatedMenus.length === 0) {
                rows_lbl += `<tr class="text-center fs-12"><td colspan="8" class="text-danger">${menu_search_data ? 'No Matching Data Found' : 'No Data Available'}</td></tr>`;
            } else {
                let currentLabel = null;
                paginatedMenus.forEach(item => {
                    let isHeader = item.is_header;
                    let labelId = item.menu_label_id;
                    let enc_menu_label_id = item.enc_menu_label_id;
                    console.log("enc_menu_label_id :: "+enc_menu_label_id);
                    let labelName = item.menu_label;
                    let menu = item.menu;
                    let menusForLabel = groupedMenus[labelId] || [];
                    let menuCount = menusForLabel.length;
                    let createdAt = '-';
                    let updatedAt = '-';

                    // Only process dates if it's not a header and menu exists
                    if (!item.is_header && item.menu) {
                        createdAt = item.menu.created_on ? formatDate(new Date(item.menu.created_on)) : '-';
                        updatedAt = item.menu.updated_on ? formatDate(new Date(item.menu.updated_on)) : '-';
                    }

                    if (isHeader && !processedLabels.includes(labelId)) {
                        processedLabels.push(labelId);
                        currentLabel = labelId;
                        rows_lbl += `<tr class="align-middle">
                                        <td colspan="8" class="fs-14 text-uppercase p-1 green_td">
                                            <div class="mx-2 teal-green">
                                                <span class="align-middle">${labelName}</span>
                                                <span class="badge tg-badge text-white fs-10 text-capitalize mt-5p float-end ms-2">${menuCount}</span>
                                                <span class="float-end text-capitalize fs-12 text-dark my-1">Menu(s): </span>
                                                <div class="line_seperator h-100 mx-2 text-body float-end text-opacity-100"></div>`;
                                                if (menuCount === 0) {
                                                    rows_lbl += `<div class="spinner-border text-blue access-spinner my-1 float-end" role="status"></div><span class="addAccess display-none">
                                                                    <a href="/menu/addMenu/${enc_menu_label_id}" class="btn btn-warning ms-1 btn-sm text-white fs-10 float-end">
                                                                        <span class="nav-icon me-1"><i class="fa fa-plus"></i></span>Add Menu(s)
                                                                    </a>
                                                                </span>`;
                                                } else {
                                                    rows_lbl += `<div class="spinner-border text-skyblue access-spinner text-center my-1 float-end" role="status"></div>
                                                                <span class="editAccess display-none">
                                                                    <a href="/menu/editMenu/${enc_menu_label_id}" class="btn btn-secondary ms-1 btn-sm text-white fs-10 float-end">
                                                                        <span class="nav-icon me-1"><i class="fa fa-pencil-square fs-14"></i></span>Edit Menu(s)
                                                                    </a>
                                                                </span>`;
                                                }
                                                rows_lbl += `</div></td></tr>`;
                                                if (menuCount === 0) {
                                                    rows_lbl += `<tr class="text-center fs-12"><td colspan="8" class="text-danger">No Menus Found</td></tr>`;
                                                }
                    } else if (!isHeader && menu && currentLabel === labelId) {
                        rows_lbl += `<tr class="align-middle">
                                        <td class="text-center">
                                            <input class="form-check-input no-radius select-item" type="checkbox" name="menu_ids[]" value="${menu.encrypted_id}">
                                        </td>
                                        <td class="fs-12">${menu.menu_title}</td>
                                        <td class="text-nowrap fs-16 text-center text-secondary"><i class="${menu.menu_icon}"></i></td>
                                        <td class="fs-12 text-center">${menu.menu_order}</td>
                                        <td class="text-center">
                                            ${menu.publish_menu === 1 ? `<span class="nav-icon fs-20"><i class="fa fa-check text-success"></i></span>` : `<span class="nav-icon fs-20"><i class="fa fa-times text-danger"></i></span>`}
                                        </td>
                                        <td class="text-center">
                                            ${menu.only_admin_menu === 1 ? `<span class="nav-icon fs-20"><i class="fa fa-check text-success"></i></span>` : `<span class="nav-icon fs-20"><i class="fa fa-times text-danger"></i></span>`}
                                        </td>
                                        <td>
                                            <div class="small text-body-secondary fs-13">${createdAt}</div>
                                            <div class="fs-12 text-nowrap">Created By: ${menu.created_by || '-'}</div>
                                        </td>
                                        <td>
                                            <div class="small text-body-secondary fs-13">${updatedAt}</div>
                                            <div class="fs-12 text-nowrap">${menu.updated_by ? `Updated By: ${menu.updated_by}` : '-'}</div>
                                        </td>
                                    </tr>`;
                    }
                });
            }

            $('#menu-data').html(rows_lbl);
            $('#pagination-links').html(data.pagination);
            $('#loader-overlay').hide();

            PermissionButtons(data.can_add, data.can_edit, data.can_delete, data.can_view);

            if (menu_search_data) {
                $('.totalMenus').html(`Search Result(s): <span class="badge badge-sm fs-10 tg-badge ms-auto">${data.totalMenus}</span>`);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error fetching menu data:', error);
            $('#loader-overlay').hide();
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

    $('#addr'+i1).html('<li class="row ui-state-default move-cursor m-0 mb-2 flex_nowrap radius-5" ><div class="col-1"><input class="form-check-input no-radius select-item" type="checkbox" name="delSubMenu"><label class="form-check-label"></label><span class="position fs-14 p-0">'+j1+'</span><input type="hidden" name="sub_menu_old_order[]" id="sub_menu_old_order_'+i1+'" value="'+j1+'"/><input type="hidden" name="sub_menu_order[]" id="sub_menu_order_'+i1+'" value="'+j1+'"/><input type="hidden" name="sub_menu_sequence['+i1+']" class="sub_menu_sequence" value="'+j1+'" /></div><div class="col-3"><input type="text" class="form-control fs-14" id="sub_menu_title_'+i1+'" name="sub_menu_title['+i1+']" placeholder="Submenu Title" /></div><div class="col-2"><select class="form-select select2" name="sub_menu_icon['+i1+']" id="sub_menu_icon_'+i1+'"><option value="" style="text-transform: capitalize!important;">Select Icon</option><option value="fa fa-glass">&#xf000; &nbsp;&nbsp;&nbsp; fa-glass</option><option value="fa fa-music">&#xf001; &nbsp;&nbsp;&nbsp; fa-music</option><option value="fa fa-search">&#xf002; &nbsp;&nbsp;&nbsp; fa-search</option><option value="fa fa-envelope">&#xf003; &nbsp;&nbsp;&nbsp; fa-envelope</option><option value="fa fa-heart">&#xf004; &nbsp;&nbsp;&nbsp; fa-heart</option><option value="fa fa-star">&#xf005; &nbsp;&nbsp;&nbsp; fa-star</option><option value="fa fa-user">&#xf007; &nbsp;&nbsp;&nbsp; fa-user</option><option value="fa fa-film">&#xf008; &nbsp;&nbsp;&nbsp; fa-film</option><option value="fa fa-th-large">&#xf009; &nbsp;&nbsp;&nbsp; fa-th-large</option><option value="fa fa-th">&#xf00a; &nbsp;&nbsp;&nbsp; fa-th</option><option value="fa fa-th-list">&#xf00b; &nbsp;&nbsp;&nbsp; fa-th-list</option><option value="fa fa-check">&#xf00c; &nbsp;&nbsp;&nbsp; fa-check</option><option value="fa fa-times">&#xf00d; &nbsp;&nbsp;&nbsp; fa-times</option><option value="fa fa-search-plus">&#xf00e; &nbsp;&nbsp;&nbsp; fa-search-plus</option><option value="fa fa-search-minus">&#xf010; &nbsp;&nbsp;&nbsp; fa-search-minus</option><option value="fa fa-power-off">&#xf011; &nbsp;&nbsp;&nbsp; fa-power-off</option><option value="fa fa-signal">&#xf012; &nbsp;&nbsp;&nbsp; fa-signal</option><option value="fa fa-cog">&#xf013; &nbsp;&nbsp;&nbsp; fa-cog</option><option value="fa fa-home">&#xf015; &nbsp;&nbsp;&nbsp; fa-home</option><option value="fa fa-file">&#xf016; &nbsp;&nbsp;&nbsp; fa-file</option><option value="fa fa-clock">&#xf017; &nbsp;&nbsp;&nbsp; fa-clock</option><option value="fa fa-road">&#xf018; &nbsp;&nbsp;&nbsp; fa-road</option><option value="fa fa-download">&#xf019; &nbsp;&nbsp;&nbsp; fa-download</option><option value="fa fa-arrow-circle-o-down">&#xf01a; &nbsp;&nbsp;&nbsp; fa-arrow-circle-o-down</option><option value="fa fa-arrow-circle-o-up">&#xf01b; &nbsp;&nbsp;&nbsp; fa-arrow-circle-o-up</option><option value="fa fa-inbox">&#xf01c; &nbsp;&nbsp;&nbsp; fa-inbox</option><option value="fa fa-play-circle">&#xf01d; &nbsp;&nbsp;&nbsp; fa-play-circle</option><option value="fa fa-repeat">&#xf01e; &nbsp;&nbsp;&nbsp; fa-repeat</option><option value="fa fa-refresh">&#xf021; &nbsp;&nbsp;&nbsp; fa-refresh</option><option value="fa fa-list-alt">&#xf022; &nbsp;&nbsp;&nbsp; fa-list-alt</option><option value="fa fa-lock">&#xf023; &nbsp;&nbsp;&nbsp; fa-lock</option><option value="fa fa-flag">&#xf024; &nbsp;&nbsp;&nbsp; fa-flag</option><option value="fa fa-headphones">&#xf025; &nbsp;&nbsp;&nbsp; fa-headphones</option><option value="fa fa-volume-off">&#xf026; &nbsp;&nbsp;&nbsp; fa-volume-off</option><option value="fa fa-volume-down">&#xf027; &nbsp;&nbsp;&nbsp; fa-volume-down</option><option value="fa fa-volume-up">&#xf028; &nbsp;&nbsp;&nbsp; fa-volume-up</option><option value="fa fa-qrcode">&#xf029; &nbsp;&nbsp;&nbsp; fa-qrcode</option><option value="fa fa-barcode">&#xf02a; &nbsp;&nbsp;&nbsp; fa-barcode</option><option value="fa fa-tag">&#xf02b; &nbsp;&nbsp;&nbsp; fa-tag</option><option value="fa fa-tags">&#xf02c; &nbsp;&nbsp;&nbsp; fa-tags</option><option value="fa fa-book">&#xf02d; &nbsp;&nbsp;&nbsp; fa-book</option><option value="fa fa-bookmark">&#xf02e; &nbsp;&nbsp;&nbsp; fa-bookmark</option><option value="fa fa-print">&#xf02f; &nbsp;&nbsp;&nbsp; fa-print</option><option value="fa fa-camera">&#xf030; &nbsp;&nbsp;&nbsp; fa-camera</option><option value="fa fa-font">&#xf031; &nbsp;&nbsp;&nbsp; fa-font</option><option value="fa fa-bold">&#xf032; &nbsp;&nbsp;&nbsp; fa-bold</option><option value="fa fa-italic">&#xf033; &nbsp;&nbsp;&nbsp; fa-italic</option><option value="fa fa-text-height">&#xf034; &nbsp;&nbsp;&nbsp; fa-text-height</option><option value="fa fa-text-width">&#xf035; &nbsp;&nbsp;&nbsp; fa-text-width</option><option value="fa fa-align-left">&#xf036; &nbsp;&nbsp;&nbsp; fa-align-left</option><option value="fa fa-align-center">&#xf037; &nbsp;&nbsp;&nbsp; fa-align-center</option><option value="fa fa-align-right">&#xf038; &nbsp;&nbsp;&nbsp; fa-align-right</option><option value="fa fa-align-justify">&#xf039; &nbsp;&nbsp;&nbsp; fa-align-justify</option><option value="fa fa-list">&#xf03a; &nbsp;&nbsp;&nbsp; fa-list</option><option value="fa fa-outdent">&#xf03b; &nbsp;&nbsp;&nbsp; fa-outdent</option><option value="fa fa-indent">&#xf03c; &nbsp;&nbsp;&nbsp; fa-indent</option><option value="fa fa-video-camera">&#xf03d; &nbsp;&nbsp;&nbsp; fa-video-camera</option><option value="fa fa-picture">&#xf03e; &nbsp;&nbsp;&nbsp; fa-picture</option><option value="fa fa-pencil">&#xf040; &nbsp;&nbsp;&nbsp; fa-pencil</option><option value="fa fa-map-marker">&#xf041; &nbsp;&nbsp;&nbsp; fa-map-marker</option><option value="fa fa-adjust">&#xf042; &nbsp;&nbsp;&nbsp; fa-adjust</option><option value="fa fa-tint">&#xf043; &nbsp;&nbsp;&nbsp; fa-tint</option><option value="fa fa-pencil-square">&#xf044; &nbsp;&nbsp;&nbsp; fa-pencil-square</option><option value="fa fa-share-square">&#xf045; &nbsp;&nbsp;&nbsp; fa-share-square</option><option value="fa fa-check-square">&#xf046; &nbsp;&nbsp;&nbsp; fa-check-square</option><option value="fa fa-arrows">&#xf047; &nbsp;&nbsp;&nbsp; fa-arrows</option><option value="fa fa-step-backward">&#xf048; &nbsp;&nbsp;&nbsp; fa-step-backward</option><option value="fa fa-fast-backward">&#xf049; &nbsp;&nbsp;&nbsp; fa-fast-backward</option><option value="fa fa-backward">&#xf04a; &nbsp;&nbsp;&nbsp; fa-backward</option><option value="fa fa-play">&#xf04b; &nbsp;&nbsp;&nbsp; fa-play</option><option value="fa fa-pause">&#xf04c; &nbsp;&nbsp;&nbsp; fa-pause</option><option value="fa fa-stop">&#xf04d; &nbsp;&nbsp;&nbsp; fa-stop</option><option value="fa fa-forward">&#xf04e; &nbsp;&nbsp;&nbsp; fa-forward</option><option value="fa fa-fast-forward">&#xf050; &nbsp;&nbsp;&nbsp; fa-fast-forward</option><option value="fa fa-step-forward">&#xf051; &nbsp;&nbsp;&nbsp; fa-step-forward</option><option value="fa fa-eject">&#xf052; &nbsp;&nbsp;&nbsp; fa-eject</option><option value="fa fa-chevron-left">&#xf053; &nbsp;&nbsp;&nbsp; fa-chevron-left</option><option value="fa fa-chevron-right">&#xf054; &nbsp;&nbsp;&nbsp; fa-chevron-right</option><option value="fa fa-plus-circle">&#xf055; &nbsp;&nbsp;&nbsp; fa-plus-circle</option><option value="fa fa-minus-circle">&#xf056; &nbsp;&nbsp;&nbsp; fa-minus-circle</option><option value="fa fa-times-circle">&#xf057; &nbsp;&nbsp;&nbsp; fa-times-circle</option><option value="fa fa-check-circle">&#xf058; &nbsp;&nbsp;&nbsp; fa-check-circle</option><option value="fa fa-question-circle">&#xf059; &nbsp;&nbsp;&nbsp; fa-question-circle</option><option value="fa fa-info-circle">&#xf05a; &nbsp;&nbsp;&nbsp; fa-info-circle</option><option value="fa fa-crosshairs">&#xf05b; &nbsp;&nbsp;&nbsp; fa-crosshairs</option><option value="fa fa-times-circle">&#xf05c; &nbsp;&nbsp;&nbsp; fa-times-circle</option><option value="fa fa-check-circle">&#xf05d; &nbsp;&nbsp;&nbsp; fa-check-circle</option><option value="fa fa-ban">&#xf05e; &nbsp;&nbsp;&nbsp; fa-ban</option><option value="fa fa-arrow-left">&#xf060; &nbsp;&nbsp;&nbsp; fa-arrow-left</option><option value="fa fa-arrow-right">&#xf061; &nbsp;&nbsp;&nbsp; fa-arrow-right</option><option value="fa fa-arrow-up">&#xf062; &nbsp;&nbsp;&nbsp; fa-arrow-up</option><option value="fa fa-arrow-down">&#xf063; &nbsp;&nbsp;&nbsp; fa-arrow-down</option><option value="fa fa-share">&#xf064; &nbsp;&nbsp;&nbsp; fa-share</option><option value="fa fa-expand">&#xf065; &nbsp;&nbsp;&nbsp; fa-expand</option><option value="fa fa-compress">&#xf066; &nbsp;&nbsp;&nbsp; fa-compress</option><option value="fa fa-plus">&#xf067; &nbsp;&nbsp;&nbsp; fa-plus</option><option value="fa fa-minus">&#xf068; &nbsp;&nbsp;&nbsp; fa-minus</option><option value="fa fa-asterisk">&#xf069; &nbsp;&nbsp;&nbsp; fa-asterisk</option><option value="fa fa-exclamation-circle">&#xf06a; &nbsp;&nbsp;&nbsp; fa-exclamation-circle</option><option value="fa fa-gift">&#xf06b; &nbsp;&nbsp;&nbsp; fa-gift</option><option value="fa fa-leaf">&#xf06c; &nbsp;&nbsp;&nbsp; fa-leaf</option><option value="fa fa-fire">&#xf06d; &nbsp;&nbsp;&nbsp; fa-fire</option><option value="fa fa-eye">&#xf06e; &nbsp;&nbsp;&nbsp; fa-eye</option><option value="fa fa-eye-slash">&#xf070; &nbsp;&nbsp;&nbsp; fa-eye-slash</option><option value="fa fa-exclamation-triangle">&#xf071; &nbsp;&nbsp;&nbsp; fa-exclamation-triangle</option><option value="fa fa-plane">&#xf072; &nbsp;&nbsp;&nbsp; fa-plane</option><option value="fa fa-calendar">&#xf073; &nbsp;&nbsp;&nbsp; fa-calendar</option><option value="fa fa-random">&#xf074; &nbsp;&nbsp;&nbsp; fa-random</option><option value="fa fa-comment">&#xf075; &nbsp;&nbsp;&nbsp; fa-comment</option><option value="fa fa-magnet">&#xf076; &nbsp;&nbsp;&nbsp; fa-magnet</option><option value="fa fa-chevron-up">&#xf077; &nbsp;&nbsp;&nbsp; fa-chevron-up</option><option value="fa fa-chevron-down">&#xf078; &nbsp;&nbsp;&nbsp; fa-chevron-down</option><option value="fa fa-retweet">&#xf079; &nbsp;&nbsp;&nbsp; fa-retweet</option><option value="fa fa-shopping-cart">&#xf07a; &nbsp;&nbsp;&nbsp; fa-shopping-cart</option><option value="fa fa-folder">&#xf07b; &nbsp;&nbsp;&nbsp; fa-folder</option><option value="fa fa-folder-open">&#xf07c; &nbsp;&nbsp;&nbsp; fa-folder-open</option><option value="fa fa-arrows-v">&#xf07d; &nbsp;&nbsp;&nbsp; fa-arrows-v</option><option value="fa fa-arrows-h">&#xf07e; &nbsp;&nbsp;&nbsp; fa-arrows-h</option><option value="fa fa-bar-chart">&#xf080; &nbsp;&nbsp;&nbsp; fa-bar-chart</option><option value="fa fa-twitter-square">&#xf081; &nbsp;&nbsp;&nbsp; fa-twitter-square</option><option value="fa fa-facebook-square">&#xf082; &nbsp;&nbsp;&nbsp; fa-facebook-square</option><option value="fa fa-camera-retro">&#xf083; &nbsp;&nbsp;&nbsp; fa-camera-retro</option><option value="fa fa-key">&#xf084; &nbsp;&nbsp;&nbsp; fa-key</option><option value="fa fa-cogs">&#xf085; &nbsp;&nbsp;&nbsp; fa-cogs</option><option value="fa fa-comments">&#xf086; &nbsp;&nbsp;&nbsp;fa-comments </option><option value="fa fa-thumbs-o-up">&#xf087; &nbsp;&nbsp;&nbsp; fa-thumbs-o-up</option><option value="fa fa-thumbs-o-down">&#xf088; &nbsp;&nbsp;&nbsp; fa-thumbs-o-down</option><option value="fa fa-star-half">&#xf089; &nbsp;&nbsp;&nbsp; fa-star-half</option><option value="fa fa-heart">&#xf08a; &nbsp;&nbsp;&nbsp; fa-heart</option><option value="fa fa-sign-out">&#xf08b; &nbsp;&nbsp;&nbsp; fa-sign-out</option><option value="fa fa-linkedin-square">&#xf08c; &nbsp;&nbsp;&nbsp; fa-linkedin-square</option><option value="fa fa-thumb-tack">&#xf08d; &nbsp;&nbsp;&nbsp; fa-thumb-tack</option><option value="fa fa-external-link">&#xf08e; &nbsp;&nbsp;&nbsp; fa-external-link</option><option value="fa fa-sign-in">&#xf090; &nbsp;&nbsp;&nbsp; fa-sign-in</option><option value="fa fa-trophy">&#xf091; &nbsp;&nbsp;&nbsp; fa-trophy</option><option value="fa fa-github-square">&#xf092; &nbsp;&nbsp;&nbsp; fa-github-square</option><option value="fa fa-upload">&#xf093; &nbsp;&nbsp;&nbsp; fa-upload</option><option value="fa fa-lemon">&#xf094; &nbsp;&nbsp;&nbsp; fa-lemon</option><option value="fa fa-phone">&#xf095; &nbsp;&nbsp;&nbsp; fa-phone</option><option value="fa fa-square">&#xf096; &nbsp;&nbsp;&nbsp; fa-square</option><option value="fa fa-bookmark">&#xf097; &nbsp;&nbsp;&nbsp; fa-bookmark</option><option value="fa fa-phone-square">&#xf098; &nbsp;&nbsp;&nbsp; fa-phone-square</option><option value="fa fa-twitter">&#xf099; &nbsp;&nbsp;&nbsp; fa-twitter</option><option value="fa fa-facebook">&#xf09a; &nbsp;&nbsp;&nbsp; fa-facebook</option><option value="fa fa-github">&#xf09b; &nbsp;&nbsp;&nbsp; fa-github</option><option value="fa fa-unlock">&#xf09c; &nbsp;&nbsp;&nbsp; fa-unlock</option><option value="fa fa-credit-card">&#xf09d; &nbsp;&nbsp;&nbsp; fa-credit-card</option><option value="fa fa-rss">&#xf09e; &nbsp;&nbsp;&nbsp; fa-rss</option><option value="fa fa-hdd">&#xf0a0; &nbsp;&nbsp;&nbsp; fa-hdd</option><option value="fa fa-bullhorn">&#xf0a1; &nbsp;&nbsp;&nbsp; fa-bullhorn</option><option value="fa fa-bell">&#xf0f3; &nbsp;&nbsp;&nbsp; fa-bell</option><option value="fa fa-certificate">&#xf0a3; &nbsp;&nbsp;&nbsp; fa-certificate</option><option value="fa fa-hand-o-right">&#xf0a4; &nbsp;&nbsp;&nbsp; fa-hand-o-right</option><option value="fa fa-hand-o-left">&#xf0a5; &nbsp;&nbsp;&nbsp; fa-hand-o-left</option><option value="fa fa-hand-o-up">&#xf0a6; &nbsp;&nbsp;&nbsp; fa-hand-o-up</option><option value="fa fa-hand-o-down">&#xf0a7; &nbsp;&nbsp;&nbsp; fa-hand-o-down</option><option value="fa fa-arrow-circle-left">&#xf0a8; &nbsp;&nbsp;&nbsp; fa-arrow-circle-left</option><option value="fa fa-arrow-circle-right">&#xf0a9; &nbsp;&nbsp;&nbsp; fa-arrow-circle-right</option><option value="fa fa-arrow-circle-up">&#xf0aa; &nbsp;&nbsp;&nbsp; fa-arrow-circle-up</option><option value="fa fa-arrow-circle-down">&#xf0ab; &nbsp;&nbsp;&nbsp; fa-arrow-circle-down</option><option value="fa fa-globe">&#xf0ac; &nbsp;&nbsp;&nbsp; fa-globe</option><option value="fa fa-wrench">&#xf0ad; &nbsp;&nbsp;&nbsp; fa-wrench</option><option value="fa fa-tasks">&#xf0ae; &nbsp;&nbsp;&nbsp; fa-tasks</option><option value="fa fa-filter">&#xf0b0; &nbsp;&nbsp;&nbsp; fa-filter</option><option value="fa fa-briefcase">&#xf0b1; &nbsp;&nbsp;&nbsp;fa-briefcase </option><option value="fa fa-arrows-alt">&#xf0b2; &nbsp;&nbsp;&nbsp; fa-arrows-alt</option><option value="fa fa-users">&#xf0c0; &nbsp;&nbsp;&nbsp; fa-users</option><option value="fa fa-link">&#xf0c1; &nbsp;&nbsp;&nbsp; fa-link</option><option value="fa fa-cloud">&#xf0c2; &nbsp;&nbsp;&nbsp; fa-cloud</option><option value="fa fa-flask">&#xf0c3; &nbsp;&nbsp;&nbsp; fa-flask</option><option value="fa fa-scissors">&#xf0c4; &nbsp;&nbsp;&nbsp; fa-scissors</option><option value="fa fa-files">&#xf0c5; &nbsp;&nbsp;&nbsp; fa-files</option><option value="fa fa-paperclip">&#xf0c6; &nbsp;&nbsp;&nbsp; fa-paperclip</option><option value="fa fa-floppy">&#xf0c7; &nbsp;&nbsp;&nbsp; fa-floppy</option><option value="fa fa-square">&#xf0c8; &nbsp;&nbsp;&nbsp; fa-square</option><option value="fa fa-bars">&#xf0c9; &nbsp;&nbsp;&nbsp; fa-bars</option><option value="fa fa-list-ul">&#xf0ca; &nbsp;&nbsp;&nbsp; fa-list-ul</option><option value="fa fa-list-ol">&#xf0cb; &nbsp;&nbsp;&nbsp; fa-list-ol</option><option value="fa fa-strikethrough">&#xf0cc; &nbsp;&nbsp;&nbsp; fa-strikethrough</option><option value="fa fa-underline">&#xf0cd; &nbsp;&nbsp;&nbsp; fa-underline</option><option value="fa fa-table">&#xf0ce; &nbsp;&nbsp;&nbsp; fa-table</option><option value="fa fa-magic">&#xf0d0; &nbsp;&nbsp;&nbsp; fa-magic</option><option value="fa fa-truck">&#xf0d1; &nbsp;&nbsp;&nbsp; fa-truck</option><option value="fa fa-pinterest">&#xf0d2; &nbsp;&nbsp;&nbsp;fa-pinterest </option><option value="fa fa-pinterest-square">&#xf0d3; &nbsp;&nbsp;&nbsp; fa-pinterest-square</option><option value="fa fa-google-plus-square">&#xf0d4; &nbsp;&nbsp;&nbsp; fa-google-plus-square</option><option value="fa fa-google-plus">&#xf0d5; &nbsp;&nbsp;&nbsp; fa-google-plus</option><option value="fa fa-money">&#xf0d6; &nbsp;&nbsp;&nbsp; fa-money</option><option value="fa fa-caret-down">&#xf0d7; &nbsp;&nbsp;&nbsp; fa-caret-down</option><option value="fa fa-caret-up">&#xf0d8; &nbsp;&nbsp;&nbsp; fa-caret-up</option><option value="fa fa-caret-left">&#xf0d9; &nbsp;&nbsp;&nbsp; fa-caret-left</option><option value="fa fa-caret-right">&#xf0da; &nbsp;&nbsp;&nbsp; fa-caret-right</option><option value="fa fa-columns">&#xf0db; &nbsp;&nbsp;&nbsp; fa-columns</option><option value="fa fa-sort">&#xf0dc; &nbsp;&nbsp;&nbsp; fa-sort</option><option value="fa fa-sort-desc">&#xf0dd; &nbsp;&nbsp;&nbsp; fa-sort-desc</option><option value="fa fa-sort-asc">&#xf0de; &nbsp;&nbsp;&nbsp; fa-sort-asc</option><option value="fa fa-envelope">&#xf0e0; &nbsp;&nbsp;&nbsp; fa-envelope</option><option value="fa fa-linkedin">&#xf0e1; &nbsp;&nbsp;&nbsp; fa-linkedin</option><option value="fa fa-undo">&#xf0e2; &nbsp;&nbsp;&nbsp; fa-undo</option><option value="fa fa-gavel">&#xf0e3; &nbsp;&nbsp;&nbsp; fa-gavel</option><option value="fa fa-tachometer">&#xf0e4; &nbsp;&nbsp;&nbsp; fa-tachometer</option><option value="fa fa-comment">&#xf0e5; &nbsp;&nbsp;&nbsp;fa-comment-o </option><option value="fa fa-comments">&#xf0e6; &nbsp;&nbsp;&nbsp; fa-comments</option><option value="fa fa-bolt">&#xf0e7; &nbsp;&nbsp;&nbsp; fa-bolt</option><option value="fa fa-sitemap">&#xf0e8; &nbsp;&nbsp;&nbsp; fa-sitemap</option><option value="fa fa-umbrella">&#xf0e9; &nbsp;&nbsp;&nbsp; fa-umbrella</option><option value="fa fa-clipboard">&#xf0ea; &nbsp;&nbsp;&nbsp; fa-clipboard</option><option value="fa fa-lightbulb">&#xf0eb; &nbsp;&nbsp;&nbsp; fa-lightbulb</option><option value="fa fa-exchange">&#xf0ec; &nbsp;&nbsp;&nbsp; fa-exchange</option><option value="fa fa-cloud-download">&#xf0ed; &nbsp;&nbsp;&nbsp; fa-cloud-download</option><option value="fa fa-cloud-upload">&#xf0ee; &nbsp;&nbsp;&nbsp; fa-cloud-upload</option><option value="fa fa-user-md">&#xf0f0; &nbsp;&nbsp;&nbsp; fa-user-md</option><option value="fa fa-stethoscope">&#xf0f1; &nbsp;&nbsp;&nbsp; fa-stethoscope</option><option value="fa fa-suitcase">&#xf0f2; &nbsp;&nbsp;&nbsp; fa-suitcase</option><option value="fa fa-bell">&#xf0a2; &nbsp;&nbsp;&nbsp; fa-bell</option><option value="fa fa-coffee">&#xf0f4; &nbsp;&nbsp;&nbsp; fa-coffee</option><option value="fa fa-cutlery">&#xf0f5; &nbsp;&nbsp;&nbsp; fa-cutlery</option><option value="fa fa-file-text">&#xf0f6; &nbsp;&nbsp;&nbsp; fa-file-text</option><option value="fa fa-building">&#xf0f7; &nbsp;&nbsp;&nbsp; fa-building</option><option value="fa fa-hospital">&#xf0f8; &nbsp;&nbsp;&nbsp; fa-hospital</option><option value="fa fa-ambulance">&#xf0f9; &nbsp;&nbsp;&nbsp; fa-ambulance</option><option value="fa fa-medkit">&#xf0fa; &nbsp;&nbsp;&nbsp; fa-medkit</option><option value="fa fa-fighter-jet">&#xf0fb; &nbsp;&nbsp;&nbsp; fa-fighter-jet</option><option value="fa fa-beer">&#xf0fc; &nbsp;&nbsp;&nbsp; fa-beer</option><option value="fa fa-h-square">&#xf0fd; &nbsp;&nbsp;&nbsp; fa-h-square</option><option value="fa fa-plus-square">&#xf0fe; &nbsp;&nbsp;&nbsp; fa-plus-square</option><option value="fa fa-angle-double-left">&#xf100; &nbsp;&nbsp;&nbsp; fa-angle-double-left</option><option value="fa fa-angle-double-right">&#xf101; &nbsp;&nbsp;&nbsp; fa-angle-double-right</option><option value="fa fa-angle-double-up">&#xf102; &nbsp;&nbsp;&nbsp; fa-angle-double-up</option><option value="fa fa-angle-double-down">&#xf103; &nbsp;&nbsp;&nbsp; fa-angle-double-down</option><option value="fa fa-angle-left">&#xf104; &nbsp;&nbsp;&nbsp; fa-angle-left</option><option value="fa fa-angle-right">&#xf105; &nbsp;&nbsp;&nbsp; fa-angle-right</option><option value="fa fa-angle-up">&#xf106; &nbsp;&nbsp;&nbsp; fa-angle-up</option><option value="fa fa-angle-down">&#xf107; &nbsp;&nbsp;&nbsp; fa-angle-down</option><option value="fa fa-desktop">&#xf108; &nbsp;&nbsp;&nbsp; fa-desktop</option><option value="fa fa-laptop">&#xf109; &nbsp;&nbsp;&nbsp; fa-laptop</option><option value="fa fa-tablet">&#xf10a; &nbsp;&nbsp;&nbsp; fa-tablet</option><option value="fa fa-mobile">&#xf10b; &nbsp;&nbsp;&nbsp; fa-mobile</option><option value="fa fa-circle">&#xf10c; &nbsp;&nbsp;&nbsp;fa-circle-o </option><option value="fa fa-quote-left">&#xf10d; &nbsp;&nbsp;&nbsp; fa-quote-left</option><option value="fa fa-quote-right">&#xf10e; &nbsp;&nbsp;&nbsp; fa-quote-right</option><option value="fa fa-spinner">&#xf110; &nbsp;&nbsp;&nbsp; fa-spinner</option><option value="fa fa-circle">&#xf111; &nbsp;&nbsp;&nbsp; fa-circle</option><option value="fa fa-reply">&#xf112; &nbsp;&nbsp;&nbsp; fa-reply</option><option value="fa fa-github-alt">&#xf113; &nbsp;&nbsp;&nbsp; fa-github-alt</option><option value="fa fa-folder">&#xf114; &nbsp;&nbsp;&nbsp; fa-folder</option><option value="fa fa-folder-open">&#xf115; &nbsp;&nbsp;&nbsp; fa-folder-open</option><option value="fa fa-smile">&#xf118; &nbsp;&nbsp;&nbsp; fa-smile</option><option value="fa fa-frown">&#xf119; &nbsp;&nbsp;&nbsp; fa-frown</option><option value="fa fa-meh">&#xf11a; &nbsp;&nbsp;&nbsp; fa-meh</option><option value="fa fa-gamepad">&#xf11b; &nbsp;&nbsp;&nbsp; fa-gamepad</option><option value="fa fa-keyboard">&#xf11c; &nbsp;&nbsp;&nbsp; fa-keyboard</option><option value="fa fa-flag">&#xf11d; &nbsp;&nbsp;&nbsp; fa-flag</option><option value="fa fa-flag-checkered">&#xf11e; &nbsp;&nbsp;&nbsp; fa-flag-checkered</option><option value="fa fa-terminal">&#xf120; &nbsp;&nbsp;&nbsp; fa-terminal</option><option value="fa fa-code">&#xf121; &nbsp;&nbsp;&nbsp; fa-code</option><option value="fa fa-reply-all">&#xf122; &nbsp;&nbsp;&nbsp; fa-reply-all</option><option value="fa fa-location-arrow">&#xf124; &nbsp;&nbsp;&nbsp; fa-location-arrow</option><option value="fa fa-crop">&#xf125; &nbsp;&nbsp;&nbsp; fa-crop</option><option value="fa fa-code-fork">&#xf126; &nbsp;&nbsp;&nbsp; fa-code-fork</option><option value="fa fa-chain-broken">&#xf127; &nbsp;&nbsp;&nbsp; fa-chain-broken</option><option value="fa fa-question">&#xf128; &nbsp;&nbsp;&nbsp; fa-question</option><option value="fa fa-info">&#xf129; &nbsp;&nbsp;&nbsp; fa-info</option><option value="fa fa-exclamation">&#xf12a; &nbsp;&nbsp;&nbsp; fa-exclamation</option><option value="fa fa-superscript">&#xf12b; &nbsp;&nbsp;&nbsp; fa-superscript</option><option value="fa fa-subscript">&#xf12c; &nbsp;&nbsp;&nbsp; fa-subscript</option><option value="fa fa-eraser">&#xf12d; &nbsp;&nbsp;&nbsp; fa-eraser</option><option value="fa fa-puzzle-piece">&#xf12e; &nbsp;&nbsp;&nbsp; fa-puzzle-piece</option><option value="fa fa-microphone">&#xf130; &nbsp;&nbsp;&nbsp; fa-microphone</option><option value="fa fa-microphone-slash">&#xf131; &nbsp;&nbsp;&nbsp; fa-microphone-slash</option><option value="fa fa-shield">&#xf132; &nbsp;&nbsp;&nbsp; fa-shield</option><option value="fa fa-calendar">&#xf133; &nbsp;&nbsp;&nbsp; fa-calendar</option><option value="fa fa-fire-extinguisher">&#xf134; &nbsp;&nbsp;&nbsp; fa-fire-extinguisher</option><option value="fa fa-rocket">&#xf135; &nbsp;&nbsp;&nbsp; fa-rocket</option><option value="fa fa-maxcdn">&#xf136; &nbsp;&nbsp;&nbsp; fa-maxcdn</option><option value="fa fa-chevron-circle-left">&#xf137; &nbsp;&nbsp;&nbsp; fa-chevron-circle-left</option><option value="fa fa-chevron-circle-right">&#xf138; &nbsp;&nbsp;&nbsp; fa-chevron-circle-right</option><option value="fa fa-chevron-circle-up">&#xf139; &nbsp;&nbsp;&nbsp; fa-chevron-circle-up</option><option value="fa fa-chevron-circle-down">&#xf13a; &nbsp;&nbsp;&nbsp; fa-chevron-circle-down</option><option value="fa fa-html5">&#xf13b; &nbsp;&nbsp;&nbsp; fa-html5</option><option value="fa fa-css3">&#xf13c; &nbsp;&nbsp;&nbsp; fa-css3</option><option value="fa fa-anchor">&#xf13d; &nbsp;&nbsp;&nbsp; fa-anchor</option><option value="fa fa-unlock-alt">&#xf13e; &nbsp;&nbsp;&nbsp; fa-unlock-alt</option><option value="fa fa-bullseye">&#xf140; &nbsp;&nbsp;&nbsp; fa-bullseye</option><option value="fa fa-ellipsis-h">&#xf141; &nbsp;&nbsp;&nbsp; fa-ellipsis-h</option><option value="fa fa-ellipsis-v">&#xf142; &nbsp;&nbsp;&nbsp; fa-ellipsis-v</option><option value="fa fa-rss-square">&#xf143; &nbsp;&nbsp;&nbsp; fa-rss-square</option><option value="fa fa-play-circle">&#xf144; &nbsp;&nbsp;&nbsp; fa-play-circle</option><option value="fa fa-ticket">&#xf145; &nbsp;&nbsp;&nbsp; fa-ticket</option><option value="fa fa-minus-square">&#xf146; &nbsp;&nbsp;&nbsp; fa-minus-square</option><option value="fa fa-level-up">&#xf148; &nbsp;&nbsp;&nbsp; fa-level-up</option><option value="fa fa-level-down">&#xf149; &nbsp;&nbsp;&nbsp; fa-level-down</option><option value="fa fa-check-square">&#xf14a; &nbsp;&nbsp;&nbsp; fa-check-square</option><option value="fa fa-pencil-square">&#xf14b; &nbsp;&nbsp;&nbsp; fa-pencil-square</option><option value="fa fa-external-link-square">&#xf14c; &nbsp;&nbsp;&nbsp; fa-external-link-square</option><option value="fa fa-share-square">&#xf14d; &nbsp;&nbsp;&nbsp; fa-share-square</option><option value="fa fa-compass">&#xf14e; &nbsp;&nbsp;&nbsp; fa-compass</option><option value="fa fa-caret-square-o-down">&#xf150; &nbsp;&nbsp;&nbsp; fa-caret-square-o-down</option><option value="fa fa-caret-square-o-up">&#xf151; &nbsp;&nbsp;&nbsp; fa-caret-square-o-up</option><option value="fa fa-caret-square-o-right">&#xf152; &nbsp;&nbsp;&nbsp; fa-caret-square-o-right</option><option value="fa fa-eur">&#xf153; &nbsp;&nbsp;&nbsp; fa-eur</option><option value="fa fa-gbp">&#xf154; &nbsp;&nbsp;&nbsp; fa-gbp</option><option value="fa fa-usd">&#xf155; &nbsp;&nbsp;&nbsp; fa-usd</option><option value="fa fa-inr">&#xf156; &nbsp;&nbsp;&nbsp; fa-inr</option><option value="fa fa-jpy">&#xf157; &nbsp;&nbsp;&nbsp; fa-jpy</option><option value="fa fa-rub">&#xf158; &nbsp;&nbsp;&nbsp; fa-rub</option><option value="fa fa-krw">&#xf159; &nbsp;&nbsp;&nbsp; fa-krw</option><option value="fa fa-btc">&#xf15a; &nbsp;&nbsp;&nbsp; fa-btc</option><option value="fa fa-file">&#xf15b; &nbsp;&nbsp;&nbsp; fa-file</option><option value="fa fa-file-text">&#xf15c; &nbsp;&nbsp;&nbsp; fa-file-text</option><option value="fa fa-sort-alpha-asc">&#xf15d; &nbsp;&nbsp;&nbsp; fa-sort-alpha-asc</option><option value="fa fa-sort-alpha-desc">&#xf15e; &nbsp;&nbsp;&nbsp; fa-sort-alpha-desc</option><option value="fa fa-sort-amount-asc">&#xf160; &nbsp;&nbsp;&nbsp; fa-sort-amount-asc</option><option value="fa fa-sort-amount-desc">&#xf161; &nbsp;&nbsp;&nbsp; fa-sort-amount-desc</option><option value="fa fa-sort-numeric-asc">&#xf162; &nbsp;&nbsp;&nbsp; fa-sort-numeric-asc</option><option value="fa fa-sort-numeric-desc">&#xf163; &nbsp;&nbsp;&nbsp; fa-sort-numeric-desc</option><option value="fa fa-thumbs-up">&#xf164; &nbsp;&nbsp;&nbsp; fa-thumbs-up</option><option value="fa fa-thumbs-down">&#xf165; &nbsp;&nbsp;&nbsp; fa-thumbs-down</option><option value="fa fa-youtube-square">&#xf166; &nbsp;&nbsp;&nbsp; fa-youtube-square</option><option value="fa fa-youtube">&#xf167; &nbsp;&nbsp;&nbsp; fa-youtube</option><option value="fa fa-xing">&#xf168; &nbsp;&nbsp;&nbsp; fa-xing</option><option value="fa fa-xing-square">&#xf169; &nbsp;&nbsp;&nbsp; fa-xing-square</option><option value="fa fa-youtube-play">&#xf16a; &nbsp;&nbsp;&nbsp; fa-youtube-play</option><option value="fa fa-dropbox">&#xf16b; &nbsp;&nbsp;&nbsp; fa-dropbox</option><option value="fa fa-stack-overflow">&#xf16c; &nbsp;&nbsp;&nbsp; fa-stack-overflow</option><option value="fa fa-instagram">&#xf16d; &nbsp;&nbsp;&nbsp; fa-instagram</option><option value="fa fa-flickr">&#xf16e; &nbsp;&nbsp;&nbsp; fa-flickr</option><option value="fa fa-adn">&#xf170; &nbsp;&nbsp;&nbsp; fa-adn</option><option value="fa fa-bitbucket">&#xf171; &nbsp;&nbsp;&nbsp; fa-bitbucket</option><option value="fa fa-bitbucket-square">&#xf172; &nbsp;&nbsp;&nbsp; fa-bitbucket-square</option><option value="fa fa-tumblr">&#xf173; &nbsp;&nbsp;&nbsp; fa-tumblr</option><option value="fa fa-tumblr-square">&#xf174; &nbsp;&nbsp;&nbsp; fa-tumblr-square</option><option value="fa fa-long-arrow-down">&#xf175; &nbsp;&nbsp;&nbsp; fa-long-arrow-down</option><option value="fa fa-long-arrow-up">&#xf176; &nbsp;&nbsp;&nbsp; fa-long-arrow-up</option><option value="fa fa-long-arrow-left">&#xf177; &nbsp;&nbsp;&nbsp; fa-long-arrow-left</option><option value="fa fa-long-arrow-right">&#xf178; &nbsp;&nbsp;&nbsp; fa-long-arrow-right</option><option value="fa fa-apple">&#xf179; &nbsp;&nbsp;&nbsp; fa-apple</option><option value="fa fa-windows">&#xf17a; &nbsp;&nbsp;&nbsp; fa-windows</option><option value="fa fa-android">&#xf17b; &nbsp;&nbsp;&nbsp; fa-android</option><option value="fa fa-linux">&#xf17c; &nbsp;&nbsp;&nbsp; fa-linux</option><option value="fa fa-dribbble">&#xf17d; &nbsp;&nbsp;&nbsp; fa-dribbble</option><option value="fa fa-skype">&#xf17e; &nbsp;&nbsp;&nbsp; fa-skype</option><option value="fa fa-foursquare">&#xf180; &nbsp;&nbsp;&nbsp; fa-foursquare</option><option value="fa fa-trello">&#xf181; &nbsp;&nbsp;&nbsp; fa-trello</option><option value="fa fa-female">&#xf182; &nbsp;&nbsp;&nbsp; fa-female</option><option value="fa fa-male">&#xf183; &nbsp;&nbsp;&nbsp; fa-male</option><option value="fa fa-gratipay">&#xf184; &nbsp;&nbsp;&nbsp; fa-gratipay</option><option value="fa fa-sun">&#xf185; &nbsp;&nbsp;&nbsp; fa-sun</option><option value="fa fa-moo">&#xf186; &nbsp;&nbsp;&nbsp; fa-moon</option><option value="fa fa-archive">&#xf187; &nbsp;&nbsp;&nbsp; fa-archive</option><option value="fa fa-bug">&#xf188; &nbsp;&nbsp;&nbsp; fa-bug</option><option value="fa fa-vk">&#xf189; &nbsp;&nbsp;&nbsp; fa-vk</option><option value="fa fa-weibo">&#xf18a; &nbsp;&nbsp;&nbsp; fa-weibo</option><option value="fa fa-renren">&#xf18b; &nbsp;&nbsp;&nbsp; fa-renren</option><option value="fa fa-pagelines">&#xf18c; &nbsp;&nbsp;&nbsp; fa-pagelines</option><option value="fa fa-stack-exchange">&#xf18d; &nbsp;&nbsp;&nbsp; fa-stack-exchange</option><option value="fa fa-arrow-circle-o-right">&#xf18e; &nbsp;&nbsp;&nbsp; fa-arrow-circle-o-right</option><option value="fa fa-arrow-circle-o-left">&#xf190; &nbsp;&nbsp;&nbsp; fa-arrow-circle-o-left</option><option value="fa fa-caret-square-o-left">&#xf191; &nbsp;&nbsp;&nbsp; fa-caret-square-o-left</option><option value="fa fa-dot-circle">&#xf192; &nbsp;&nbsp;&nbsp; fa-dot-circle</option><option value="fa fa-wheelchair">&#xf193; &nbsp;&nbsp;&nbsp; fa-wheelchair</option><option value="fa fa-vimeo-square">&#xf194; &nbsp;&nbsp;&nbsp; fa-vimeo-square</option><option value="fa fa-try">&#xf195; &nbsp;&nbsp;&nbsp; fa-try</option><option value="fa fa-space-shuttle">&#xf197; &nbsp;&nbsp;&nbsp; fa-space-shuttle</option><option value="fa fa-slack">&#xf198; &nbsp;&nbsp;&nbsp; fa-slack</option><option value="fa fa-envelope-square">&#xf199; &nbsp;&nbsp;&nbsp; fa-envelope-square</option><option value="fa fa-wordpress">&#xf19a; &nbsp;&nbsp;&nbsp; fa-wordpress</option><option value="fa fa-openid">&#xf19b; &nbsp;&nbsp;&nbsp; fa-openid</option><option value="fa fa-university">&#xf19c; &nbsp;&nbsp;&nbsp; fa-university</option><option value="fa fa-graduation-cap">&#xf19d; &nbsp;&nbsp;&nbsp; fa-graduation-cap</option><option value="fa fa-yahoo">&#xf19e; &nbsp;&nbsp;&nbsp; fa-yahoo</option><option value="fa fa-google">&#xf1a0; &nbsp;&nbsp;&nbsp; fa-google</option><option value="fa fa-reddit">&#xf1a1; &nbsp;&nbsp;&nbsp; fa-reddit</option><option value="fa fa-reddit-square">&#xf1a2; &nbsp;&nbsp;&nbsp; fa-reddit-square</option><option value="fa fa-stumbleupon-circle">&#xf1a3; &nbsp;&nbsp;&nbsp; fa-stumbleupon-circle</option><option value="fa fa-stumbleupon">&#xf1a4; &nbsp;&nbsp;&nbsp; fa-stumbleupon</option><option value="fa fa-delicious">&#xf1a5; &nbsp;&nbsp;&nbsp; fa-delicious</option><option value="fa fa-digg">&#xf1a6; &nbsp;&nbsp;&nbsp; fa-digg</option><option value="fa fa-pied-piper-pp">&#xf1a7; &nbsp;&nbsp;&nbsp; fa-pied-piper-pp</option><option value="fa fa-pied-piper-alt">&#xf1a8; &nbsp;&nbsp;&nbsp; fa-pied-piper-alt</option><option value="fa fa-drupal">&#xf1a9; &nbsp;&nbsp;&nbsp; fa-drupal</option><option value="fa fa-joomla">&#xf1aa; &nbsp;&nbsp;&nbsp; fa-joomla</option><option value="fa fa-language">&#xf1ab; &nbsp;&nbsp;&nbsp; fa-language</option><option value="fa fa-fax">&#xf1ac; &nbsp;&nbsp;&nbsp; fa-fax</option><option value="fa fa-building">&#xf1ad; &nbsp;&nbsp;&nbsp; fa-building</option><option value="fa fa-child">&#xf1ae; &nbsp;&nbsp;&nbsp; fa-child</option><option value="fa fa-paw">&#xf1b0; &nbsp;&nbsp;&nbsp; fa-paw</option><option value="fa fa-spoon">&#xf1b1; &nbsp;&nbsp;&nbsp; fa-spoon</option><option value="fa fa-cube">&#xf1b2; &nbsp;&nbsp;&nbsp; fa-cube</option><option value="fa fa-cubes">&#xf1b3; &nbsp;&nbsp;&nbsp; fa-cubes</option><option value="fa fa-behance">&#xf1b4; &nbsp;&nbsp;&nbsp; fa-behance</option><option value="fa fa-behance-square">&#xf1b5; &nbsp;&nbsp;&nbsp; fa-behance-square</option><option value="fa fa-steam">&#xf1b6; &nbsp;&nbsp;&nbsp; fa-steam</option><option value="fa fa-steam-square">&#xf1b7; &nbsp;&nbsp;&nbsp; fa-steam-square</option><option value="fa fa-recycle">&#xf1b8; &nbsp;&nbsp;&nbsp; fa-recycle</option><option value="fa fa-car">&#xf1b9; &nbsp;&nbsp;&nbsp; fa-car</option><option value="fa fa-taxi">&#xf1ba; &nbsp;&nbsp;&nbsp; fa-taxi</option><option value="fa fa-tree">&#xf1bb; &nbsp;&nbsp;&nbsp; fa-tree</option><option value="fa fa-spotify">&#xf1bc; &nbsp;&nbsp;&nbsp; fa-spotify</option><option value="fa fa-deviantart">&#xf1bd; &nbsp;&nbsp;&nbsp; fa-deviantart</option><option value="fa fa-soundcloud">&#xf1be; &nbsp;&nbsp;&nbsp; fa-soundcloud</option><option value="fa fa-database">&#xf1c0; &nbsp;&nbsp;&nbsp; fa-database</option><option value="fa fa-file-pdf">&#xf1c1; &nbsp;&nbsp;&nbsp; fa-file-pdf</option><option value="fa fa-file-word">&#xf1c2; &nbsp;&nbsp;&nbsp; fa-file-word</option><option value="fa fa-file-excel">&#xf1c3; &nbsp;&nbsp;&nbsp; fa-file-excel</option><option value="fa fa-file-powerpoint">&#xf1c4; &nbsp;&nbsp;&nbsp; fa-file-powerpoint</option><option value="fa fa-file-image">&#xf1c5; &nbsp;&nbsp;&nbsp; fa-file-image</option><option value="fa fa-file-archive">&#xf1c6; &nbsp;&nbsp;&nbsp; fa-file-archive</option><option value="fa fa-file-audio">&#xf1c7; &nbsp;&nbsp;&nbsp; fa-file-audio</option><option value="fa fa-file-video">&#xf1c8; &nbsp;&nbsp;&nbsp; fa-file-video</option><option value="fa fa-file-code">&#xf1c9; &nbsp;&nbsp;&nbsp; fa-file-code</option><option value="fa fa-vine">&#xf1ca; &nbsp;&nbsp;&nbsp; fa-vine</option><option value="fa fa-codepen">&#xf1cb; &nbsp;&nbsp;&nbsp; fa-codepen</option><option value="fa fa-jsfiddle">&#xf1cc; &nbsp;&nbsp;&nbsp; fa-jsfiddle</option><option value="fa fa-life-ring">&#xf1cd; &nbsp;&nbsp;&nbsp; fa-life-ring</option><option value="fa fa-circle-o-notch">&#xf1ce; &nbsp;&nbsp;&nbsp; fa-circle-o-notch</option><option value="fa fa-rebel">&#xf1d0; &nbsp;&nbsp;&nbsp; fa-rebel</option><option value="fa fa-empire">&#xf1d1; &nbsp;&nbsp;&nbsp; fa-empire</option><option value="fa fa-git-square">&#xf1d2; &nbsp;&nbsp;&nbsp; fa-git-square</option><option value="fa fa-git">&#xf1d3; &nbsp;&nbsp;&nbsp; fa-git</option><option value="fa fa-hacker-news">&#xf1d4; &nbsp;&nbsp;&nbsp; fa-hacker-news</option><option value="fa fa-tencent-weibo">&#xf1d5; &nbsp;&nbsp;&nbsp; fa-tencent-weibo</option><option value="fa fa-qq">&#xf1d6; &nbsp;&nbsp;&nbsp; fa-qq</option><option value="fa fa-weixin">&#xf1d7; &nbsp;&nbsp;&nbsp; fa-weixin</option><option value="fa fa-paper-plane">&#xf1d8; &nbsp;&nbsp;&nbsp; fa-paper-plane</option><option value="fa fa-history">&#xf1da; &nbsp;&nbsp;&nbsp; fa-history</option><option value="fa fa-circle-thin">&#xf1db; &nbsp;&nbsp;&nbsp; fa-circle-thin</option><option value="fa fa-header">&#xf1dc; &nbsp;&nbsp;&nbsp; fa-header</option><option value="fa fa-paragraph">&#xf1dd; &nbsp;&nbsp;&nbsp; fa-paragraph</option><option value="fa fa-sliders">&#xf1de; &nbsp;&nbsp;&nbsp; fa-sliders</option><option value="fa fa-share-alt">&#xf1e0; &nbsp;&nbsp;&nbsp; fa-share-alt</option><option value="fa fa-share-alt-square">&#xf1e1; &nbsp;&nbsp;&nbsp; fa-share-alt-square</option><option value="fa fa-bomb">&#xf1e2; &nbsp;&nbsp;&nbsp; fa-bomb</option><option value="fa fa-futbol">&#xf1e3; &nbsp;&nbsp;&nbsp; fa-futbol</option><option value="fa fa-tty">&#xf1e4; &nbsp;&nbsp;&nbsp; fa-tty</option><option value="fa fa-binoculars">&#xf1e5; &nbsp;&nbsp;&nbsp; fa-binoculars</option><option value="fa fa-plug">&#xf1e6; &nbsp;&nbsp;&nbsp; fa-plug</option><option value="fa fa-slideshare">&#xf1e7; &nbsp;&nbsp;&nbsp; fa-slideshare</option><option value="fa fa-twitch">&#xf1e8; &nbsp;&nbsp;&nbsp; fa-twitch</option><option value="fa fa-yelp">&#xf1e9; &nbsp;&nbsp;&nbsp; fa-yelp</option><option value="fa fa-newspaper">&#xf1ea; &nbsp;&nbsp;&nbsp; fa-newspaper</option><option value="fa fa-wifi">&#xf1eb; &nbsp;&nbsp;&nbsp; fa-wifi</option><option value="fa fa-calculator">&#xf1ec; &nbsp;&nbsp;&nbsp; fa-calculator</option><option value="fa fa-paypal">&#xf1ed; &nbsp;&nbsp;&nbsp; fa-paypal</option><option value="fa fa-google-wallet">&#xf1ee; &nbsp;&nbsp;&nbsp; fa-google-wallet</option><option value="fa fa-cc-visa">&#xf1f0; &nbsp;&nbsp;&nbsp; fa-cc-visa</option><option value="fa fa-cc-mastercard">&#xf1f1; &nbsp;&nbsp;&nbsp; fa-cc-mastercard</option><option value="fa fa-cc-discover">&#xf1f2; &nbsp;&nbsp;&nbsp; fa-cc-discover</option><option value="fa fa-cc-amex">&#xf1f3; &nbsp;&nbsp;&nbsp; fa-cc-amex</option><option value="fa fa-cc-paypal">&#xf1f4; &nbsp;&nbsp;&nbsp; fa-cc-paypal</option><option value="fa fa-cc-stripe">&#xf1f5; &nbsp;&nbsp;&nbsp; fa-cc-stripe</option><option value="fa fa-bell-slash">&#xf1f6; &nbsp;&nbsp;&nbsp; fa-bell-slash</option><option value="fa fa-trash">&#xf1f8; &nbsp;&nbsp;&nbsp; fa-trash</option><option value="fa fa-copyright">&#xf1f9; &nbsp;&nbsp;&nbsp; fa-copyright</option><option value="fa fa-at">&#xf1fa; &nbsp;&nbsp;&nbsp; fa-at</option><option value="fa fa-eyedropper">&#xf1fb; &nbsp;&nbsp;&nbsp; fa-eyedropper</option><option value="fa fa-paint-brush">&#xf1fc; &nbsp;&nbsp;&nbsp; fa-paint-brush</option><option value="fa fa-birthday-cake">&#xf1fd; &nbsp;&nbsp;&nbsp; fa-birthday-cake</option><option value="fa fa-area-chart">&#xf1fe; &nbsp;&nbsp;&nbsp; fa-area-chart</option><option value="fa fa-pie-chart">&#xf200; &nbsp;&nbsp;&nbsp; fa-pie-chart</option><option value="fa fa-line-chart">&#xf201; &nbsp;&nbsp;&nbsp; fa-line-chart</option><option value="fa fa-lastfm">&#xf202; &nbsp;&nbsp;&nbsp; fa-lastfm</option><option value="fa fa-lastfm-square">&#xf203; &nbsp;&nbsp;&nbsp; fa-lastfm-square</option><option value="fa fa-toggle-off">&#xf204; &nbsp;&nbsp;&nbsp; fa-toggle-off</option><option value="fa fa-toggle-on">&#xf205; &nbsp;&nbsp;&nbsp; fa-toggle-on</option><option value="fa fa-bicycle">&#xf206; &nbsp;&nbsp;&nbsp; fa-bicycle</option><option value="fa fa-bus">&#xf207; &nbsp;&nbsp;&nbsp; fa-bus</option><option value="fa fa-ioxhost">&#xf208; &nbsp;&nbsp;&nbsp; fa-ioxhost</option><option value="fa fa-angellist">&#xf209; &nbsp;&nbsp;&nbsp; fa-angellist</option><option value="fa fa-cc">&#xf20a; &nbsp;&nbsp;&nbsp; fa-cc</option><option value="fa fa-ils">&#xf20b; &nbsp;&nbsp;&nbsp; fa-ils</option><option value="fa fa-meanpath">&#xf20c; &nbsp;&nbsp;&nbsp; fa-meanpath</option><option value="fa fa-buysellads">&#xf20d; &nbsp;&nbsp;&nbsp; fa-buysellads</option><option value="fa fa-connectdevelop">&#xf20e; &nbsp;&nbsp;&nbsp; fa-connectdevelop</option><option value="fa fa-dashcube">&#xf210; &nbsp;&nbsp;&nbsp; fa-dashcube</option><option value="fa fa-forumbee">&#xf211; &nbsp;&nbsp;&nbsp; fa-forumbee</option><option value="fa fa-leanpub">&#xf212; &nbsp;&nbsp;&nbsp; fa-leanpub</option><option value="fa fa-sellsy">&#xf213; &nbsp;&nbsp;&nbsp; fa-sellsy</option><option value="fa fa-shirtsinbulk">&#xf214; &nbsp;&nbsp;&nbsp; fa-shirtsinbulk</option><option value="fa fa-simplybuilt">&#xf215; &nbsp;&nbsp;&nbsp; fa-simplybuilt</option><option value="fa fa-skyatlas">&#xf216; &nbsp;&nbsp;&nbsp; fa-skyatlas</option><option value="fa fa-cart-plus">&#xf217; &nbsp;&nbsp;&nbsp; fa-cart-plus</option><option value="fa fa-cart-arrow-down">&#xf218; &nbsp;&nbsp;&nbsp; fa-cart-arrow-down</option><option value="fa fa-diamond">&#xf219; &nbsp;&nbsp;&nbsp; fa-diamond</option><option value="fa fa-ship">&#xf21a; &nbsp;&nbsp;&nbsp; fa-ship</option><option value="fa fa-user-secret">&#xf21b; &nbsp;&nbsp;&nbsp; fa-user-secret</option><option value="fa fa-motorcycle">&#xf21c; &nbsp;&nbsp;&nbsp; fa-motorcycle</option><option value="fa fa-street-view">&#xf21d; &nbsp;&nbsp;&nbsp; fa-street-view</option><option value="fa fa-heartbeat">&#xf21e; &nbsp;&nbsp;&nbsp; fa-heartbeat</option><option value="fa fa-venus">&#xf221; &nbsp;&nbsp;&nbsp; fa-venus</option><option value="fa fa-mars">&#xf222; &nbsp;&nbsp;&nbsp; fa-mars</option><option value="fa fa-mercury">&#xf223; &nbsp;&nbsp;&nbsp; fa-mercury</option><option value="fa fa-transgender">&#xf224; &nbsp;&nbsp;&nbsp; fa-transgender</option><option value="fa fa-transgender-alt">&#xf225; &nbsp;&nbsp;&nbsp; fa-transgender-alt</option><option value="fa fa-venus-double">&#xf226; &nbsp;&nbsp;&nbsp; fa-venus-double</option><option value="fa fa-mars-double">&#xf227; &nbsp;&nbsp;&nbsp; fa-mars-double</option><option value="fa fa-venus-mars">&#xf228; &nbsp;&nbsp;&nbsp; fa-venus-mars</option><option value="fa fa-mars-stroke">&#xf229; &nbsp;&nbsp;&nbsp; fa-mars-stroke</option><option value="fa fa-mars-stroke-v">&#xf22a; &nbsp;&nbsp;&nbsp; fa-mars-stroke-v</option><option value="fa fa-mars-stroke-h">&#xf22b; &nbsp;&nbsp;&nbsp; fa-mars-stroke-h</option><option value="fa fa-neuter">&#xf22c; &nbsp;&nbsp;&nbsp; fa-neuter</option><option value="fa fa-genderless">&#xf22d; &nbsp;&nbsp;&nbsp; fa-genderless</option><option value="fa fa-facebook-official">&#xf230; &nbsp;&nbsp;&nbsp; fa-facebook-official</option><option value="fa fa-pinterest-p">&#xf231; &nbsp;&nbsp;&nbsp; fa-pinterest-p</option><option value="fa fa-whatsapp">&#xf232; &nbsp;&nbsp;&nbsp; fa-whatsapp</option><option value="fa fa-server">&#xf233; &nbsp;&nbsp;&nbsp; fa-server</option><option value="fa fa-user-plus">&#xf234; &nbsp;&nbsp;&nbsp; fa-user-plus</option><option value="fa fa-user-times">&#xf235; &nbsp;&nbsp;&nbsp; fa-user-times</option><option value="fa fa-bed">&#xf236; &nbsp;&nbsp;&nbsp; fa-bed</option><option value="fa fa-viacoin">&#xf237; &nbsp;&nbsp;&nbsp; fa-viacoin</option><option value="fa fa-train">&#xf238; &nbsp;&nbsp;&nbsp; fa-train</option><option value="fa fa-subway">&#xf239; &nbsp;&nbsp;&nbsp; fa-subway</option><option value="fa fa-medium">&#xf23a; &nbsp;&nbsp;&nbsp; fa-medium</option><option value="fa fa-y-combinator">&#xf23b; &nbsp;&nbsp;&nbsp; fa-y-combinator</option><option value="fa fa-optin-monster">&#xf23c; &nbsp;&nbsp;&nbsp; fa-optin-monster</option><option value="fa fa-opencart">&#xf23d; &nbsp;&nbsp;&nbsp; fa-opencart</option><option value="fa fa-expeditedssl">&#xf23e; &nbsp;&nbsp;&nbsp; fa-expeditedssl</option><option value="fa fa-battery-full">&#xf240; &nbsp;&nbsp;&nbsp; fa-battery-full</option><option value="fa fa-battery-three-quarters">&#xf241; &nbsp;&nbsp;&nbsp; fa-battery-three-quarters</option><option value="fa fa-battery-half">&#xf242; &nbsp;&nbsp;&nbsp; fa-battery-half</option><option value="fa fa-battery-quarter">&#xf243; &nbsp;&nbsp;&nbsp; fa-battery-quarter</option><option value="fa fa-battery-empty">&#xf244; &nbsp;&nbsp;&nbsp; fa-battery-empty</option><option value="fa fa-mouse-pointer">&#xf245; &nbsp;&nbsp;&nbsp; fa-mouse-pointer</option><option value="fa fa-i-cursor">&#xf246; &nbsp;&nbsp;&nbsp; fa-i-cursor</option><option value="fa fa-object-group">&#xf247; &nbsp;&nbsp;&nbsp; fa-object-group</option><option value="fa fa-object-ungroup">&#xf248; &nbsp;&nbsp;&nbsp; fa-object-ungroup</option><option value="fa fa-sticky-note">&#xf249; &nbsp;&nbsp;&nbsp; fa-sticky-note</option><option value="fa fa-cc-jcb">&#xf24b; &nbsp;&nbsp;&nbsp; fa-cc-jcb</option><option value="fa fa-cc-diners-club">&#xf24c; &nbsp;&nbsp;&nbsp; fa-cc-diners-club</option><option value="fa fa-clone">&#xf24d; &nbsp;&nbsp;&nbsp; fa-clone</option><option value="fa fa-balance-scale">&#xf24e; &nbsp;&nbsp;&nbsp; fa-balance-scale</option><option value="fa fa-hourglass">&#xf250; &nbsp;&nbsp;&nbsp; fa-hourglass</option><option value="fa fa-hourglass-start">&#xf251; &nbsp;&nbsp;&nbsp; fa-hourglass-start</option><option value="fa fa-hourglass-half">&#xf252; &nbsp;&nbsp;&nbsp; fa-hourglass-half</option><option value="fa fa-hourglass-end">&#xf253; &nbsp;&nbsp;&nbsp; fa-hourglass-end</option><option value="fa fa-hourglass">&#xf254; &nbsp;&nbsp;&nbsp; fa-hourglass</option><option value="fa fa-hand-rock">&#xf255; &nbsp;&nbsp;&nbsp; fa-hand-rock</option><option value="fa fa-hand-paper">&#xf256; &nbsp;&nbsp;&nbsp; fa-hand-paper</option><option value="fa fa-hand-scissors">&#xf257; &nbsp;&nbsp;&nbsp; fa-hand-scissors</option><option value="fa fa-hand-lizard">&#xf258; &nbsp;&nbsp;&nbsp; fa-hand-lizard</option><option value="fa fa-hand-spock">&#xf259; &nbsp;&nbsp;&nbsp; fa-hand-spock</option><option value="fa fa-hand-pointer">&#xf25a; &nbsp;&nbsp;&nbsp; fa-hand-pointer</option><option value="fa fa-hand-peace">&#xf25b; &nbsp;&nbsp;&nbsp; fa-hand-peace</option><option value="fa fa-trademark">&#xf25c; &nbsp;&nbsp;&nbsp; fa-trademark</option><option value="fa fa-registered">&#xf25d; &nbsp;&nbsp;&nbsp; fa-registered</option><option value="fa fa-creative-commons">&#xf25e; &nbsp;&nbsp;&nbsp; fa-creative-commons</option><option value="fa fa-gg">&#xf260; &nbsp;&nbsp;&nbsp; fa-gg</option><option value="fa fa-gg-circle">&#xf261; &nbsp;&nbsp;&nbsp; fa-gg-circle</option><option value="fa fa-tripadvisor">&#xf262; &nbsp;&nbsp;&nbsp; fa-tripadvisor</option><option value="fa fa-odnoklassniki">&#xf263; &nbsp;&nbsp;&nbsp; fa-odnoklassniki</option><option value="fa fa-odnoklassniki-square">&#xf264; &nbsp;&nbsp;&nbsp; fa-odnoklassniki-square</option><option value="fa fa-get-pocket">&#xf265; &nbsp;&nbsp;&nbsp; fa-get-pocket</option><option value="fa fa-wikipedia-w">&#xf266; &nbsp;&nbsp;&nbsp; fa-wikipedia-w</option><option value="fa fa-safari">&#xf267; &nbsp;&nbsp;&nbsp; fa-safari</option><option value="fa fa-chrome">&#xf268; &nbsp;&nbsp;&nbsp; fa-chrome</option><option value="fa fa-firefox">&#xf269; &nbsp;&nbsp;&nbsp; fa-firefox</option><option value="fa fa-opera">&#xf26a; &nbsp;&nbsp;&nbsp; fa-opera</option><option value="fa fa-internet-explorer">&#xf26b; &nbsp;&nbsp;&nbsp; fa-internet-explorer</option><option value="fa fa-television">&#xf26c; &nbsp;&nbsp;&nbsp; fa-television</option><option value="fa fa-contao">&#xf26d; &nbsp;&nbsp;&nbsp; fa-contao</option><option value="fa fa-500px">&#xf26e; &nbsp;&nbsp;&nbsp; fa-500px</option><option value="fa fa-amazon">&#xf270; &nbsp;&nbsp;&nbsp; fa-amazon</option><option value="fa fa-calendar-plus">&#xf271; &nbsp;&nbsp;&nbsp; fa-calendar-plus</option><option value="fa fa-calendar-minus">&#xf272; &nbsp;&nbsp;&nbsp; fa-calendar-minus</option><option value="fa fa-calendar-times">&#xf273; &nbsp;&nbsp;&nbsp; fa-calendar-times</option><option value="fa fa-calendar-check">&#xf274; &nbsp;&nbsp;&nbsp; fa-calendar-check</option><option value="fa fa-industry">&#xf275; &nbsp;&nbsp;&nbsp; fa-industry</option><option value="fa fa-map-pin">&#xf276; &nbsp;&nbsp;&nbsp; fa-map-pin</option><option value="fa fa-map-signs">&#xf277; &nbsp;&nbsp;&nbsp; fa-map-signs</option><option value="fa fa-map">&#xf279; &nbsp;&nbsp;&nbsp; fa-map</option><option value="fa fa-commenting">&#xf27a; &nbsp;&nbsp;&nbsp; fa-commenting</option><option value="fa fa-houzz">&#xf27c; &nbsp;&nbsp;&nbsp; fa-houzz</option><option value="fa fa-vimeo">&#xf27d; &nbsp;&nbsp;&nbsp; fa-vimeo</option><option value="fa fa-black-tie">&#xf27e; &nbsp;&nbsp;&nbsp; fa-black-tie</option><option value="fa fa-fonticons">&#xf280; &nbsp;&nbsp;&nbsp; fa-fonticons</option><option value="fa fa-reddit-alien">&#xf281; &nbsp;&nbsp;&nbsp; fa-reddit-alien</option><option value="fa fa-edge">&#xf282; &nbsp;&nbsp;&nbsp; fa-edge</option><option value="fa fa-credit-card-alt">&#xf283; &nbsp;&nbsp;&nbsp; fa-credit-card-alt</option><option value="fa fa-codiepie">&#xf284; &nbsp;&nbsp;&nbsp; fa-codiepie</option><option value="fa fa-modx">&#xf285; &nbsp;&nbsp;&nbsp; fa-modx</option><option value="fa fa-fort-awesome">&#xf286; &nbsp;&nbsp;&nbsp; fa-fort-awesome</option><option value="fa fa-usb">&#xf287; &nbsp;&nbsp;&nbsp; fa-usb</option><option value="fa fa-product-hunt">&#xf288; &nbsp;&nbsp;&nbsp; fa-product-hunt</option><option value="fa fa-mixcloud">&#xf289; &nbsp;&nbsp;&nbsp; fa-mixcloud</option><option value="fa fa-scribd">&#xf28a; &nbsp;&nbsp;&nbsp; fa-scribd</option><option value="fa fa-pause-circle">&#xf28b; &nbsp;&nbsp;&nbsp; fa-pause-circle</option><option value="fa fa-stop-circle">&#xf28d; &nbsp;&nbsp;&nbsp; fa-stop-circle</option><option value="fa fa-shopping-bag">&#xf290; &nbsp;&nbsp;&nbsp; fa-shopping-bag</option><option value="fa fa-shopping-basket">&#xf291; &nbsp;&nbsp;&nbsp; fa-shopping-basket</option><option value="fa fa-hashtag">&#xf292; &nbsp;&nbsp;&nbsp; fa-hashtag</option><option value="fa fa-bluetooth">&#xf293; &nbsp;&nbsp;&nbsp; fa-bluetooth</option><option value="fa fa-bluetooth-b">&#xf294; &nbsp;&nbsp;&nbsp; fa-bluetooth-b</option><option value="fa fa-percent">&#xf295; &nbsp;&nbsp;&nbsp; fa-percent</option><option value="fa fa-gitlab">&#xf296; &nbsp;&nbsp;&nbsp; fa-gitlab</option><option value="fa fa-wpbeginner">&#xf297; &nbsp;&nbsp;&nbsp; fa-wpbeginner</option><option value="fa fa-wpforms">&#xf298; &nbsp;&nbsp;&nbsp; fa-wpforms</option><option value="fa fa-envira">&#xf299; &nbsp;&nbsp;&nbsp; fa-envira</option><option value="fa fa-universal-access">&#xf29a; &nbsp;&nbsp;&nbsp; fa-universal-access</option><option value="fa fa-wheelchair-alt">&#xf29b; &nbsp;&nbsp;&nbsp; fa-wheelchair-alt</option><option value="fa fa-question-circle">&#xf29c; &nbsp;&nbsp;&nbsp; fa-question-circle</option><option value="fa fa-blind">&#xf29d; &nbsp;&nbsp;&nbsp; fa-blind</option><option value="fa fa-audio-description">&#xf29e; &nbsp;&nbsp;&nbsp; fa-audio-description</option><option value="fa fa-volume-control-phone">&#xf2a0; &nbsp;&nbsp;&nbsp; fa-volume-control-phone</option><option value="fa fa-braille">&#xf2a1; &nbsp;&nbsp;&nbsp; fa-braille</option><option value="fa fa-assistive-listening-systems">&#xf2a2; &nbsp;&nbsp;&nbsp; fa-assistive-listening-systems</option><option value="fa fa-american-sign-language-interpreting">&#xf2a3; &nbsp;&nbsp;&nbsp; fa-american-sign-language-interpreting</option><option value="fa fa-deaf">&#xf2a4; &nbsp;&nbsp;&nbsp; fa-deaf</option><option value="fa fa-glide">&#xf2a5; &nbsp;&nbsp;&nbsp; fa-glide</option><option value="fa fa-glide-g">&#xf2a6; &nbsp;&nbsp;&nbsp; fa-glide-g</option><option value="fa fa-sign-language">&#xf2a7; &nbsp;&nbsp;&nbsp; fa-sign-language</option><option value="fa fa-low-vision">&#xf2a8; &nbsp;&nbsp;&nbsp; fa-low-vision</option><option value="fa fa-viadeo">&#xf2a9; &nbsp;&nbsp;&nbsp; fa-viadeo</option><option value="fa fa-viadeo-square">&#xf2aa; &nbsp;&nbsp;&nbsp; fa-viadeo-square</option><option value="fa fa-snapchat">&#xf2ab; &nbsp;&nbsp;&nbsp; fa-snapchat</option><option value="fa fa-snapchat-ghost">&#xf2ac; &nbsp;&nbsp;&nbsp; fa-snapchat-ghost</option><option value="fa fa-snapchat-square">&#xf2ad; &nbsp;&nbsp;&nbsp; fa-snapchat-square</option><option value="fa fa-pied-piper">&#xf2ae; &nbsp;&nbsp;&nbsp; fa-pied-piper</option><option value="fa fa-first-order">&#xf2b0; &nbsp;&nbsp;&nbsp; fa-first-order</option><option value="fa fa-yoast">&#xf2b1; &nbsp;&nbsp;&nbsp; fa-yoast</option><option value="fa fa-themeisle">&#xf2b2; &nbsp;&nbsp;&nbsp; fa-themeisle</option><option value="fa fa-google-plus-official">&#xf2b3; &nbsp;&nbsp;&nbsp; fa-google-plus-official</option><option value="fa fa-font-awesome">&#xf2b4; &nbsp;&nbsp;&nbsp; fa-font-awesome</option><option value="fa fa-handshake">&#xf2b5; &nbsp;&nbsp;&nbsp; fa-handshake</option><option value="fa fa-envelope-open">&#xf2b6; &nbsp;&nbsp;&nbsp; fa-envelope-open</option><option value="fa fa-linode">&#xf2b8; &nbsp;&nbsp;&nbsp; fa-linode</option><option value="fa fa-address-book">&#xf2b9; &nbsp;&nbsp;&nbsp; fa-address-book</option><option value="fa fa-address-card">&#xf2bb; &nbsp;&nbsp;&nbsp; fa-address-card</option><option value="fa fa-user-circle">&#xf2bd; &nbsp;&nbsp;&nbsp; fa-user-circle</option><option value="fa fa-id-badge">&#xf2c1; &nbsp;&nbsp;&nbsp; fa-id-badge</option><option value="fa fa-id-card">&#xf2c2; &nbsp;&nbsp;&nbsp; fa-id-card</option><option value="fa fa-quora">&#xf2c4; &nbsp;&nbsp;&nbsp; fa-quora</option><option value="fa fa-free-code-camp">&#xf2c5; &nbsp;&nbsp;&nbsp; fa-free-code-camp</option><option value="fa fa-telegram">&#xf2c6; &nbsp;&nbsp;&nbsp; fa-telegram</option><option value="fa fa-thermometer-full">&#xf2c7; &nbsp;&nbsp;&nbsp; fa-thermometer-full</option><option value="fa fa-thermometer-three-quarters">&#xf2c8; &nbsp;&nbsp;&nbsp; fa-thermometer-three-quarters</option><option value="fa fa-thermometer-half">&#xf2c9; &nbsp;&nbsp;&nbsp; fa-thermometer-half</option><option value="fa fa-thermometer-quarter">&#xf2ca; &nbsp;&nbsp;&nbsp; fa-thermometer-quarter</option><option value="fa fa-thermometer-empty">&#xf2cb; &nbsp;&nbsp;&nbsp; fa-thermometer-empty</option><option value="fa fa-shower">&#xf2cc; &nbsp;&nbsp;&nbsp; fa-shower</option><option value="fa fa-bath">&#xf2cd; &nbsp;&nbsp;&nbsp; fa-bath</option><option value="fa fa-podcast">&#xf2ce; &nbsp;&nbsp;&nbsp; fa-podcast</option><option value="fa fa-window-maximize">&#xf2d0; &nbsp;&nbsp;&nbsp; fa-window-maximize</option><option value="fa fa-window-minimize">&#xf2d1; &nbsp;&nbsp;&nbsp; fa-window-minimize</option><option value="fa fa-window-restore">&#xf2d2; &nbsp;&nbsp;&nbsp; fa-window-restore</option><option value="fa fa-window-close">&#xf2d3; &nbsp;&nbsp;&nbsp; fa-window-close</option><option value="fa fa-bandcamp">&#xf2d5; &nbsp;&nbsp;&nbsp; fa-bandcamp</option><option value="fa fa-grav">&#xf2d6; &nbsp;&nbsp;&nbsp; fa-grav</option><option value="fa fa-etsy">&#xf2d7; &nbsp;&nbsp;&nbsp; fa-etsy</option><option value="fa fa-imdb">&#xf2d8; &nbsp;&nbsp;&nbsp; fa-imdb</option><option value="fa fa-ravelry">&#xf2d9; &nbsp;&nbsp;&nbsp; fa-ravelry</option><option value="fa fa-eercast">&#xf2da; &nbsp;&nbsp;&nbsp; fa-eercast</option><option value="fa fa-microchip">&#xf2db; &nbsp;&nbsp;&nbsp; fa-microchip</option><option value="fa fa-snowflake">&#xf2dc; &nbsp;&nbsp;&nbsp; fa-snowflake</option><option value="fa fa-superpowers">&#xf2dd; &nbsp;&nbsp;&nbsp; fa-superpowers</option><option value="fa fa-wpexplorer">&#xf2de; &nbsp;&nbsp;&nbsp; fa-wpexplorer</option><option value="fa fa-meetup">&#xf2e0; &nbsp;&nbsp;&nbsp; fa-meetup</option></select></div><div class="col-2 ms-3"><input type="text" class="form-control fs-14" id="sub_menu_route_'+i1+'" name="sub_menu_route['+i1+']" placeholder="Submenu Route" /></div><div class="col-2 ms-1 mt-1 px-2"><div class="form-check-label fs-12 float-start w-85">Publish Submenu</div><div class="mb-0 mh-0"><div class="form-check form-check-inline fs-12 rdo-align"><input class="form-check-input" id="inlineRadio_'+i1+'" type="radio" name="submenu_publish['+i1+']" value="1" checked><label class="form-check-label" for="inlineRadio_'+i1+'">Yes</label></div><div class="form-check form-check-inline fs-12 rdo-align"><input class="form-check-input" id="inlineRadio_'+i1+'" type="radio" name="submenu_publish['+i1+']" value="0"><label class="form-check-label" for="inlineRadio_'+i1+'">No</label></div></div></div><div class="col-2 ms-0 mt-1 px-2"><div class="form-check-label fs-12 float-start w-75">Only Admin <br/>Access</div><div class="mb-0"><div class="form-check form-check-inline fs-12 rdo-align"><input class="form-check-input" id="inlineRadio_'+i1+'" type="radio" name="admin_submenu['+i1+']" value="1"><label class="form-check-label" for="inlineRadio_'+i1+'">Yes</label></div><div class="form-check form-check-inline fs-12 rdo-align"><input class="form-check-input" id="inlineRadio_'+i1+'" type="radio" name="admin_submenu['+i1+']" value="0" checked><label class="form-check-label" for="inlineRadio_'+i1+'">No</label></div></div></div></li>');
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
                console.log("sortable_submenu li UPDATE ");
                $(this).find('.position').text(index + 1);
                $(this).find('input[name="sub_menu_order[]"]').val(index + 1);
                Array.from(document.getElementsByClassName("sub_menu_sequence")).forEach((v, i) => {
                    console.log(i, v);
                    v.value=i+1;
                    //v.value=i;
                    console.log("sortable_submenu li UPDATE "+v.value);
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
                //menu_ids: idsToDelete
                sub_menu_ids : idsToDelete
            },
            success: function(response) {
                // Remove the checked items from the DOM
                $("#sortable_submenu").find('input[name="delSubMenu"]:checked').each(function() {
                    $(this).closest("li").remove();
                });

                // Reindex the remaining items
                $('#sortable_submenu li').each(function(index) {  
                    console.log("sortable_submenu li 111");
                    $(this).find('.position').text(index + 1);
                    $(this).find('input[name="sub_menu_order[]"]').val(index + 1);

                    Array.from(document.getElementsByClassName("sub_menu_sequence")).forEach((v, i) => {
                        v.value = i + 1;
                        console.log("sortable_submenu li 111 "+v.value);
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
            console.log("sortable_submenu li 222");
            $(this).find('.position').text(index + 1);
            $(this).find('input[name="sub_menu_order[]"]').val(index + 1);

            Array.from(document.getElementsByClassName("sub_menu_sequence")).forEach((v, i) => {
                v.value = i + 1;
                console.log("sortable_submenu li 222 "+v.value);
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

    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');

    $.ajax({
        url: actionUrl,
        method: method,
        data: formData,
        success: function(response) {
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            window.location.href = '/submenu/submenus';  
        },
        error: function(response) { 
            console.log(response); 
            let errors = response.responseJSON.errors; 
            console.log("errors   ==>"+errors);
            if(errors!==undefined){
                if(errors.sub_menu_title){
                    $('#SubMenuTitleError').html('<i class="fa fa-exclamation-circle me-2"></i>'+errors.sub_menu_title[0]);
                    for (let i = 0; i <= $('.tab_logic li').length; i++) {
                        //if (errors['menu_title.' + (i - 1)]) {
                            $('#sub_menu_title_' + i).removeClass("border-success");
                            $('#sub_menu_title_' + i).addClass("border-danger");
                        //} 
                    }
                    $(".spinner_loader").removeClass('display-flex').addClass('display-none');
                    $(".savebtn").removeAttr('disabled');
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
                    $(".spinner_loader").removeClass('display-flex').addClass('display-none');
                    $(".savebtn").removeAttr('disabled');
                }else{
                    $('#SubMenuIconError').html('');
                    for (let i = 0; i <= $('.tab_logic li').length; i++) {                   
                        $('#sub_menu_icon_' + i).removeClass("border-danger");
                        $('#sub_menu_icon_' + i).addClass("border-success");                    
                    }
                }
            }            
        }
    });
});

// submenu search //
//let displayedMenuLabels = new Set(); // Moved outside to persist across calls
//let displayedMenus = new Set(); // Moved outside to persist across calls

/*$('#sub_menu_search_data').on('keyup', function() { 
    let sub_menu_search_data = $('#sub_menu_search_data').val();
    if (sub_menu_search_data === '') {
        // Reset Sets when search is cleared to start fresh
        displayedMenuLabels.clear();
        displayedMenus.clear();
        fetchSubMenu();
    } else {
        fetchSubMenu(1); // Fetch filtered categories
    }
});
*/
/*let displayedMenuLabels = new Set(); // Moved outside to persist across calls
let displayedMenus = new Set(); // Moved outside to persist across calls
$('#sub_menu_search_data').on('keyup', function() { 
    let sub_menu_search_data = $('#sub_menu_search_data').val();
    if (sub_menu_search_data === '') {
        displayedMenuLabels.clear();
        displayedMenus.clear();
        fetchSubMenu();
    } else {
//        displayedMenuLabels.clear();
//        displayedMenus.clear();
        fetchSubMenu(1);
    }
});
$(document).on('click', '.pagination.submenus a', function(e) {
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1];
//    displayedMenuLabels.clear(); // Reset Sets on page change
//    displayedMenus.clear();
    fetchSubMenu(page);
});*/

/**************$('#sub_menu_search_data').on('keyup', function() { 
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
            console.log('Submenus length:', data.submenus.data.length, 'Page:', data.submenus.current_page); // Debug
            let rows_lbl = '';
            $('#sub-menu-data').html('');
            $('.totalSubMenus').html('');

            if (data.submenus.data.length === 0) {
                rows_lbl = '<tr class="text-center fs-12"><td colspan="9" class="text-danger">No Data Available.</td></tr>';
            } else {
                let displayedMenuLabels = new Set(); // Track displayed menulabels
                let displayedMenus = new Set(); // Track displayed menus

                // Render all menulabels and their menus based on paginated submenus
                $.each(data.submenus.data, function(index, submenu) {
                    let menuLabel = submenu.menu.menulabel;
                    let menu = submenu.menu;

                    if (!displayedMenuLabels.has(menuLabel.menu_label_id)) {
                        rows_lbl += `
                            <tr class="align-middle">
                                <td colspan="9" class="fs-14 text-uppercase p-1 submenu_menu_clr">
                                    <div class="mx-2 teal-green">
                                        <span class="text-blue font-500">${menuLabel.menu_label} :</span>
                                    </div>
                                </td>
                            </tr>
                        `;
                        displayedMenuLabels.add(menuLabel.menu_label_id);
                    }

                    if (!displayedMenus.has(menu.menu_id)) {
                        rows_lbl += `
                            <tr class="align-middle">
                                <td colspan="9" class="fs-14 text-uppercase p-1 green_td">
                                    <div class="mx-2 teal-green">
                                        ${menu.menu_title}
                                        <span class="badge tg-badge text-white fs-10 text-capitalize mt-5p float-end ms-2">${menu.submenus ? menu.submenus.length : 0}</span>
                                        <span class="float-end text-capitalize fs-12 text-dark my-1">Submenu(s): </span>
                                        <div class="line_seperator h-100 mx-2 text-body float-end text-opacity-100"></div>
                                        ${menu.submenus && menu.submenus.length > 0 ? 
                                            `<a href="/submenu/editSubMenu/${menu.menu_id}" class="btn btn-secondary ms-1 btn-sm text-white fs-10 float-end" title="Edit SubMenu(s)">
                                                <span class="nav-icon"><i class="fa fa-pencil-square"></i></span>SubMenu(s)
                                            </a>` : 
                                            `<a href="/submenu/addSubMenu/${menu.menu_id}" class="btn btn-warning ms-1 btn-sm text-white fs-10 float-end" title="Add SubMenu(s)">
                                                <span class="nav-icon"><i class="icon-md cil-plus"></i></span>SubMenu(s)
                                            </a>`
                                        }
                                    </div>
                                </td>
                            </tr>
                        `;
                        displayedMenus.add(menu.menu_id);
                    }

                    let createdAt = submenu.created_on ? formatDate(new Date(submenu.created_on)) : '-';
                    let updatedAt = submenu.updated_on ? formatDate(new Date(submenu.updated_on)) : '-';
                    let updatedBy = submenu.updated_by ? (submenu.updater ? submenu.updater.name : '-') : '-';
                    let publishIcon = submenu.publish_submenu 
                        ? '<span class="nav-icon fs-20"><i class="fa fa-check text-success"></i></span>' 
                        : '<span class="nav-icon fs-20"><i class="fa fa-times text-danger"></i></span>';
                    let adminsubmenuIcon = submenu.only_admin_submenu 
                        ? '<span class="nav-icon fs-20"><i class="fa fa-check text-success"></i></span>' 
                        : '<span class="nav-icon fs-20"><i class="fa fa-times text-danger"></i></span>';

                    rows_lbl += `
                        <tr class="align-middle">
                            <td class="text-center">
                                <input class="form-check-input no-radius select-item" type="checkbox" name="sub_menu_ids[]" value="${submenu.encrypted_id}">
                                <label class="form-check-label" for="flexCheckDefault"></label>
                            </td>
                            <td class="fs-12 text-capitalize"><div>${submenu.sub_menu_title}</div></td>
                            <td class="text-nowrap fs-16 text-center text-secondary"><i class="${submenu.sub_menu_icon}"></i></td>
                            <td class="fs-12 text-center">${submenu.sub_menu_order}</td>
                            <td class="text-center">${publishIcon}</td>
                            <td class="text-center">${adminsubmenuIcon}</td>
                            <td>
                                <div class="small text-body-secondary fs-13">${createdAt}</div>
                                <div class="fs-12 text-nowrap">Created By: ${submenu.creator ? submenu.creator.name ?? '-' : '-'}</div>
                            </td>
                            <td>
                                <div class="small text-body-secondary fs-13">${updatedAt}</div>
                                <div class="fs-12 text-nowrap">Updated By: ${updatedBy}</div>
                            </td>
                            <td><!-- Add action buttons if needed --></td>
                        </tr>
                    `;
                });

                // Render all menulabels and menus without submenus, avoiding repetition
                $.each(data.menuLabels, function(index, menuLabel) {
                    if (!displayedMenuLabels.has(menuLabel.menu_label_id)) {
                        rows_lbl += `
                            <tr class="align-middle">
                                <td colspan="9" class="fs-14 text-uppercase p-1 submenu_menu_clr">
                                    <div class="mx-2 teal-green">
                                        <span class="text-blue font-500">${menuLabel.menu_label} :</span>
                                    </div>
                                </td>
                            </tr>
                        `;
                        displayedMenuLabels.add(menuLabel.menu_label_id);
                    }
                    $.each(menuLabel.menus, function(index, menu) {
                        if (!displayedMenus.has(menu.menu_id)) {
                            rows_lbl += `
                                <tr class="align-middle">
                                    <td colspan="9" class="fs-14 text-uppercase p-1 green_td">
                                        <div class="mx-2 teal-green">
                                            ${menu.menu_title}
                                            <span class="badge tg-badge text-white fs-10 text-capitalize mt-5p float-end ms-2">${menu.submenus ? menu.submenus.length : 0}</span>
                                            <span class="float-end text-capitalize fs-12 text-dark my-1">Submenu(s): </span>
                                            <div class="line_seperator h-100 mx-2 text-body float-end text-opacity-100"></div>
                                            <a href="/submenu/addSubMenu/${menu.menu_id}" class="btn btn-warning ms-1 btn-sm text-white fs-10 float-end" title="Add SubMenu(s)">
                                                <span class="nav-icon"><i class="icon-md cil-plus"></i></span>SubMenu(s)
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            `;
                            displayedMenus.add(menu.menu_id);
                        }
                    });
                });
            }

            $('#sub-menu-data').html(rows_lbl);
            $('#pagination-links').html(data.pagination);
            if (sub_menu_search_data !== '') {
                $('.totalSubMenus').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalSubMenus + '</span>');
            } else {
                $('.totalSubMenus').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalSubMenus + '</span>');
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error: ', status, error);
        }
    });
}*********** */

// Helper function to format date
/*function formatDate(date) {
    return date.toLocaleString('en-GB', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' }).replace(/,/, '');
}*/
$('#sub_menu_search_data').on('keyup', function() {
    let sub_menu_search_data = $(this).val();
    fetchSubMenu(1, sub_menu_search_data); // Always fetch from page 1 on search
});

$(document).on('click', '.pagination.submenus a', function(e) {
    e.preventDefault();
    $('#loader-overlay').show();
    let page = $(this).attr('href').split('page=')[1];
    let sub_menu_search_data = $('#sub_menu_search_data').val();
    fetchSubMenu(page, sub_menu_search_data);
});

function fetchSubMenu_ultimate_last_26_09_2025(page = 1, sub_menu_search_data = '') {
    $.ajax({
        url: "{{ route('submenu.submenus') }}",
        type: "GET",
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            sub_menu_search_data: sub_menu_search_data,
            page: page
        },
        success: function(data) {
            let rows_lbl = '';
            var addSubMenuRouteTemplate='__MENU_ID__';
            var editSubMenuRouteTemplate='__MENU_ID__';
            $('#sub-menu-data').html('');
            $('.totalSubMenus').html('Total Record(s): <span class="badge badge-sm fs-10 tg-badge ms-auto">${data.totalSubMenus}</span>');

            if (data.submenus.length === 0) {
                rows_lbl += '<tr class="text-center fs-12"><td colspan="9" class="text-danger">' + (sub_menu_search_data ? 'No Matching Data Found' : 'No Data Available') + '</td></tr>';
            } else {
                let processedLabels = [];
                let processedMenus = [];

                data.submenus.forEach(item => {
                    let isHeader = item.is_header;
                    let isMenuHeader = item.is_menu_header;
                    let menuLabelId = item.menu_label_id;
                    let menuLabel = item.menu_label;
                    let menu = item.menu;
                    let submenu = item.submenu;

                    if (isHeader && !processedLabels.includes(menuLabelId)) {
                        rows_lbl += '<tr class="align-middle"><td colspan="9" class="fs-14 text-uppercase p-1 submenu_menu_clr"><div class="mx-2 teal-green"><span class="text-blue font-500">${menuLabel} :</span></div></td></tr>';
                        processedLabels.push(menuLabelId);
                    } else if (isMenuHeader && !processedMenus.includes(menuLabelId + '-' + menu.menu_id)) {
                        rows_lbl += `<tr class="align-middle">
    <td colspan="9" class="fs-14 text-uppercase p-1 green_td">
        <div class="mx-2 teal-green">
            ${menu.menu_title}
            <span class="badge tg-badge text-white fs-10 text-capitalize mt-5p float-end ms-2">${menu.submenus_count}</span>
            <span class="float-end text-capitalize fs-12 text-dark my-1">Submenu(s): </span>
            <div class="line_seperator h-100 mx-2 text-body float-end text-opacity-100"></div>
            <a href="${menu.submenus_count === 0 ? addSubMenuRouteTemplate.replace('__MENU_ID__', menu.menu_id) : editSubMenuRouteTemplate.replace('__MENU_ID__', menu.menu_id)}" 
               class="btn btn-${menu.submenus_count === 0 ? 'warning' : 'secondary'} ms-1 btn-sm text-white fs-10 float-end" 
               title="${menu.submenus_count === 0 ? 'Add SubMenu(s)' : 'Edit SubMenu(s)'}">
                <span class="nav-icon">
                    <i class="${menu.submenus_count === 0 ? 'icon-md cil-plus mx-1' : 'fa fa-pencil-square mx-1'}"></i>
                </span>SubMenu(s)
            </a>
        </div>
    </td>
</tr>`;
                        /*if (menu.submenus_count === 0) {
                            rows_lbl += '<tr class="text-center fs-12"><td colspan="9" class="text-danger">No Submenus Found</td></tr>';
                        }*/
                        processedMenus.push(menuLabelId + '-' + menu.menu_id);
                    } else if (submenu) {
                        let createdAt = submenu.created_on ? formatDate(new Date(submenu.created_on)) : '-';
                        let updatedAt = submenu.updated_on ? formatDate(new Date(submenu.updated_on)) : '-';
                        let updatedBy = submenu.updated_by ? (submenu.updater.name ? submenu.updater.name : '-') : '-';
                        let publishIcon = submenu.publish_submenu ? '<span class="nav-icon fs-20"><i class="fa fa-check text-success"></i></span>' : '<span class="nav-icon fs-20"><i class="fa fa-times text-danger"></i></span>';
                        let adminsubmenuIcon = submenu.only_admin_submenu ? '<span class="nav-icon fs-20"><i class="fa fa-check text-success"></i></span>' : '<span class="nav-icon fs-20"><i class="fa fa-times text-danger"></i></span>';

                        rows_lbl += `<tr class="align-middle">
                                        <td class="text-center">
                                            <input class="form-check-input no-radius select-item" type="checkbox" name="sub_menu_ids[]" value="${submenu.encrypted_id}">
                                        </td>
                                        <td class="fs-12 text-capitalize"><div>${submenu.sub_menu_title}</div></td>
                                        <td class="text-nowrap fs-16 text-center text-secondary"><i class="${submenu.sub_menu_icon}"></i></td>
                                        <td class="fs-12 text-center">${submenu.sub_menu_order}</td>
                                        <td class="text-center">${publishIcon}</td>
                                        <td class="text-center">${adminsubmenuIcon}</td>
                                        <td>
                                        <div class="small text-body-secondary fs-13">${createdAt}</div>
                                        <div class="fs-12 text-nowrap">Created By: ${submenu.creator.name ? submenu.creator.name ?? '-' : '-'}</div>
                                    </td>
                                    <td>
                                        <div class="small text-body-secondary fs-13">${updatedAt}</div>
                                        <div class="fs-12 text-nowrap">Updated By: ${updatedBy}</div>
                                    </td>
                                    <td><!-- Add action buttons if needed --></td>
                                </tr>`;
                    }
                });
            }

            $('#sub-menu-data').html(rows_lbl);
            $('#pagination-links').html(data.pagination);
            $('#loader-overlay').hide();

            if (sub_menu_search_data) {
                $('.totalSubMenus').html('Search Result(s): <span class="badge badge-sm fs-10 tg-badge ms-auto">${data.totalSubMenus}</span>');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error fetching submenu data:', error);
            $('#loader-overlay').hide();
        }
    });
}
function fetchSubMenu(page = 1, sub_menu_search_data = '') {
    $.ajax({
        url: "{{ route('submenu.submenus') }}",
        type: "GET",
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            sub_menu_search_data: sub_menu_search_data,
            page: page
        },
        success: function(data) {
            let rows_lbl = '';
            var addSubMenuRouteTemplate='__MENU_ID__';
            var editSubMenuRouteTemplate='__MENU_ID__';
            $('#sub-menu-data').html('');
            $('.totalSubMenus').html('Total Record(s): <span class="badge badge-sm fs-10 tg-badge ms-auto">${data.totalSubMenus}</span>');

            if (data.submenus.length === 0) {
                rows_lbl += '<tr class="text-center fs-12"><td colspan="9" class="text-danger">' + (sub_menu_search_data ? 'No Matching Data Found' : 'No Data Available') + '</td></tr>';
            } else {
                let processedLabels = [];
                let processedMenus = [];
                
                data.submenus.forEach(item => {
                    let isHeader = item.is_header;
                    let isMenuHeader = item.is_menu_header;
                    let menuLabelId = item.menu_label_id;
                    let menuLabel = item.menu_label;
                    let menu = item.menu;                    
                    let submenu = item.submenu;
                    
                    if(menu!==null){
                        var encMenuId = menu.encrypted_menu_id;
                    }else{
                        var encMenuId = item.encrypted_menu_id;
                    }

                    if (isHeader && !processedLabels.includes(menuLabelId)) {
                        rows_lbl += `<tr class="align-middle"><td colspan="9" class="fs-14 text-uppercase p-1 submenu_menu_clr"><div class="mx-2 teal-green"><span class="text-blue font-500">${menuLabel} :</span></div></td></tr>`;
                        processedLabels.push(menuLabelId);
                    } else if (isMenuHeader && !processedMenus.includes(menuLabelId + '-' + menu.menu_id)) {
                        rows_lbl += `<tr class="align-middle">
                                        <td colspan="9" class="fs-14 text-uppercase p-1 green_td">
                                            <div class="mx-2 teal-green">
                                                ${menu.menu_title}
                                                <span class="badge tg-badge text-white fs-10 text-capitalize mt-5p float-end ms-2">${menu.submenus_count}</span>
                                                <span class="float-end text-capitalize fs-12 text-dark my-1">Submenu(s): </span>
                                                <div class="line_seperator h-100 mx-2 text-body float-end text-opacity-100"></div>`;
                                                /*${menu.submenus_count === 0 ?
                                                        addSubMenuRouteTemplate.replace('__MENU_ID__', menu.menu_id);
                                                        rows_lbl += `<a href="/submenu/addSubMenu/${encMenuId}" class="btn btn-warning ms-1 btn-sm text-white fs-10 float-end" title="Add SubMenu(s)"><span class="nav-icon"><i class="icon-md cil-plus mx-1"></i></span>SubMenu(s)</a>`;
                                                    :
                                                        editSubMenuRouteTemplate.replace('__MENU_ID__', menu.menu_id);
                                                        rows_lbl += `<a href="/submenu/editSubMenu/${encMenuId}" class="btn btn-secondary ms-1 btn-sm text-white fs-10 float-end" title="Edit SubMenu(s)"><span class="nav-icon"><i class="fa fa-pencil-square mx-1"></i></span>SubMenu(s)</a>`;
                                                }*/
                                                rows_lbl += menu.submenus_count === 0
                                                ? `<a href="/submenu/addSubMenu/${encMenuId}" class="btn btn-warning ms-1 btn-sm text-white fs-10 float-end" title="Add SubMenu(s)"><span class="nav-icon"><i class="icon-md cil-plus mx-1"></i></span>SubMenu(s)</a>`
                                                : `<a href="/submenu/editSubMenu/${encMenuId}" class="btn btn-secondary ms-1 btn-sm text-white fs-10 float-end" title="Edit SubMenu(s)"><span class="nav-icon"><i class="fa fa-pencil-square mx-1"></i></span>SubMenu(s)</a>`;
                                rows_lbl += `</div></td></tr>`;
                        processedMenus.push(menuLabelId + '-' + menu.menu_id);
                    } else if (submenu) {
                        let createdAt = submenu.created_on ? formatDate(new Date(submenu.created_on)) : '-';
                        let updatedAt = submenu.updated_on ? formatDate(new Date(submenu.updated_on)) : '-';
                        let updatedBy = submenu.updated_by ? (submenu.updater.name ? submenu.updater.name : '-') : '-';
                        let publishIcon = submenu.publish_submenu ? '<span class="nav-icon fs-20"><i class="fa fa-check text-success"></i></span>' : '<span class="nav-icon fs-20"><i class="fa fa-times text-danger"></i></span>';
                        let adminsubmenuIcon = submenu.only_admin_submenu ? '<span class="nav-icon fs-20"><i class="fa fa-check text-success"></i></span>' : '<span class="nav-icon fs-20"><i class="fa fa-times text-danger"></i></span>';

                        rows_lbl+=`<tr class="align-middle">
                                        <td class="text-center">
                                            <input class="form-check-input no-radius select-item" type="checkbox" name="sub_menu_ids[]" value="${submenu.encrypted_id}">
                                        </td>
                                        <td class="fs-12 text-capitalize"><div>${submenu.sub_menu_title}</div></td>
                                        <td class="text-nowrap fs-16 text-center text-secondary"><i class="${submenu.sub_menu_icon}"></i></td>
                                        <td class="fs-12 text-center">${submenu.sub_menu_order}</td>
                                        <td class="text-center">${publishIcon}</td>
                                        <td class="text-center">${adminsubmenuIcon}</td>
                                        <td>
                                        <div class="small text-body-secondary fs-13">${createdAt}</div>
                                        <div class="fs-12 text-nowrap">Created By: ${submenu.creator.name ? submenu.creator.name ?? '-' : '-'}</div>
                                    </td>
                                    <td>
                                        <div class="small text-body-secondary fs-13">${updatedAt}</div>
                                        <div class="fs-12 text-nowrap">Updated By: ${updatedBy}</div>
                                    </td>
                                    <td>
                                </tr>`;
                    }
                });
            }

            $('#sub-menu-data').html(rows_lbl);
            $('#pagination-links').html(data.pagination);
            $('#loader-overlay').hide();

            if (sub_menu_search_data) {
                $('.totalSubMenus').html('Search Result(s): <span class="badge badge-sm fs-10 tg-badge ms-auto">${data.totalSubMenus}</span>');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error fetching submenu data:', error);
            $('#loader-overlay').hide();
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
                    let editLink = '<button class="btn btn-outline-info btn-sm text-white fs-12 dropdown-toggle dropdownbtn" type="button" data-coreui-toggle="dropdown" aria-expanded="false"></button><ul class="dropdown-menu dropdown-menu-end drp-dwn border-none"><div class="spinner-border text-skyblue access-spinner me-5 text-center" role="status"></div><span class="editAccess display-none"><li class="btn btn-info btn-sm fs-12 dropdown_li"> <a class="dropdown-item fs-12 text-white drp" href="/project/editProject/'+ project.encrypted_id +'"><span class="nav-icon me-lg-1"><i class="icon-md cil-pencil"></i></span>Edit Project</a></li></span><li><hr class="dropdown-divider"></li><div class="spinner-border text-secondary access-spinner me-5 text-center" role="status"></div><span class="viewAccess display-none"><li class="btn btn-secondary btn-sm fs-12 dropdown_li"> <a class="dropdown-item fs-12 text-white drp" href="/project/viewProject/'+project.encrypted_id +'"><span class="nav-icon me-lg-1"><i class="icon-md cil-magnifying-glass"></i></span>View Project</a></li></span></ul>';                   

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
            //console.log("project_modules ::"+data.project_modules);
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
                    if (project_module.modules.length === 0) {
                        rows += '<td class="text-center text-danger" colspan="7"><div class="mx-3 fs-12 text-capitalize">No module<span class="text-lowercase">(s) </span>found.</div></td>';
                    }else{
                        rows += `<tr class="align-middle"><td class="fs-14 text-capitalize p-1 green_td" colspan="7"><div class="mx-3 teal-green"><span class="text-blue font-500">Project : </span>${project_module.project_name}</div></td></tr>`;
                        project_module.modules.forEach(module => {
                            console.log("module.creator ::"+module.creator);
                            let createdAt = module.created_on ? formatDate(new Date(module.created_on)) : '-';
                            let updatedAt = module.updated_on ? formatDate(new Date(module.updated_on)) : '-';

                            let checkbox = '<input class="form-check-input no-radius select-item" type="checkbox" name="project_module_ids[]" value="' + module.encrypted_id + '"><label class="form-check-label" for="flexCheckDprojectefault"></label>';

                            let module_desc = module.module_desc 
                                ? module.module_desc 
                                : '-';

                            //let updatedBy = module.updated_by ? module.updater.name : '-';
                            let createdBy = module.creator && module.creator.name ? module.creator.name : '-';


                            let updatedBy = module.updated_by && module.updater ? module.updater.name : '-';

                            let isActiveIcon = module.module_status 
                                    ? '<span class="nav-icon fs-20"><i class="icon-md cil-toggle-on text-success"></i></span>' 
                                    : '<span class="nav-icon fs-20"><i class="icon-md cil-toggle-off text-secondary"></i></span>';  
                            //alert("------"+project_module.encrypted_id);
                            //alert("******"+module.encrypted_id);
                            let editLink = '<a class="btn btn-info btn-sm text-white fs-12" href="/project_module/editProjectModule/'+ module.encrypted_id +'"><span class="nav-icon"><i class="icon-md cil-pencil"></i></span></a>'; 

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
                    
                    const roleCount = data.roleUserCounts[roleId] || { active_count: 0, inactive_count: 0 };
                    const totalUsers = parseInt(roleCount.active_count) + parseInt(roleCount.inactive_count);
                    const activeUsers = parseInt(roleCount.active_count);
                    const inactiveUsers = parseInt(roleCount.inactive_count);

                    if (rolePermissions[roleId] && rolePermissions[roleId].length > 0) {
                    //if(rolePermissions.role.role_id.length > 0){
                        add_edit_menubtn = `
                            <div class="spinner-border text-warning access-spinner me-5 text-center" role="status"></div>
                            <span class="editAccess display-none">
                                <a href="/permission/change_permission/${role.encrypted_id}" class="btn btn-warning ms-1 btn-sm text-white fs-12" title="Change Permission(s)">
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
                                <a href="/permission/role_permission/${role.encrypted_id}" class="btn btn-primary ms-1 btn-sm text-white fs-12" title="Grant Permission(s)">
                                    <span class="nav-icon">
                                        <i class="fa fa-shield"></i>
                                    </span>Grant Permission(s)
                                </a>
                            </span>
                        `;
                    }

                    //rows +='<tr class="align-middle"><td class=" fs-12"><div class="">' + role.role_name + '</div></td><td class="text-center">' + isActiveIcon + '</td><td>' +add_edit_menubtn+ '</td></tr>'; // OLD //

                    rows +='<tr class="align-middle"><td class=" fs-12"><div class="">' + role.role_name + '</div></td><td class="text-center">' + isActiveIcon + '</td><td class="fs-12"><span class="me-2"><span class="text-secondary">Total User(s) : </span><span class="badge badge-sm fs-10 blue-badge ms-auto">'+totalUsers+'</span></span><i class="fa fa-long-arrow-right me-2"></i><span class="me-3" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Active User(s)"><i class="fa fa-users text-success me-2"></i><span class="badge badge-sm fs-10 bg-success ms-auto">'+activeUsers+'</span></span><span class="me-2">|</span><span class="me-3" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Inactive User(s)"><i class="fa fa-users text-secondary me-2"></i><span class="badge badge-sm fs-10 bg-secondary ms-auto">'+inactiveUsers+'</span></span></td><td>' +add_edit_menubtn+ '</td></tr>';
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
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-coreui-toggle="tooltip"]'));
            tooltipTriggerList.forEach(function (tooltipTriggerEl) {
                new coreui.Tooltip(tooltipTriggerEl, {
                    html: true // Enable HTML rendering in the tooltip
                });
            }); 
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
                //$('#loader').hide();
                //toast.show();
                var currentRoute = "{{ Request::route()->getName() }}";
                if (currentRoute === 'testcase.testcases') {
                    fetchTestcases(); // Initial load for page 1
                }else if(currentRoute === 'execution.executions'){
                    fetchExecutions();
                }else if(currentRoute === 'defect.defects'){
                    fetchDefects();
                }else if(currentRoute === 'home'){
                    getFilterData();
                }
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
                        rows +='<tr class="align-middle"><td class="fs-14 text-capitalize p-1 green_td" colspan="4"><div class="mx-1 teal-green"><span class="text-blue font-500 ">Project : </span>'+proj.project_name+'</div></td></tr>';
                        if (proj.modules.length === 0) {
                            rows += `<td class="text-center text-danger" colspan="6">
                                    <div class="mx-1 fs-12 text-capitalize">No module<span class="text-lowercase">(s) </span>found.</div>
                                </td>`;
                        }else{
                            proj.modules.forEach(module => {
                                rows += `<tr>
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
                                                    <a class="btn btn-sm text-white fs-11 mx-2 add_btn assign_proj-module-dev-label" data-id="${proj.project_id}" data-moduleid="${module.project_module_id}" data-project="${proj.project_name}" data-module="${module.module_name}">
                                                        <span class="nav-icon">
                                                            <i class="fa fa-users me-sm-1"></i>
                                                        </span>Add Developer(s)
                                                    </a>
                                                </span>
                                            ` : `
                                                <div class="spinner-border text-warning access-spinner me-5 text-center" role="status"></div>
                                                <span class="editAccess display-none">
                                                    <a class="btn btn-warning btn-sm text-white fs-11 mx-2 change_proj-module-dev-label" data-id="${proj.project_id}" data-moduleid="${module.project_module_id}" data-project="${proj.project_name}" data-module="${module.module_name}">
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
                                                    <a class="btn btn-secondary btn-sm text-white fs-11 mx-2 change_proj-module-tester-label" data-id="${proj.project_id}" data-moduleid="${module.project_module_id}" data-project="${proj.project_name}" data-module="${module.module_name}">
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
                //$(".userresp_tbl").removeClass('display-none').addClass('display-block');
                $(".userresp_tbl").removeClass('display-none').addClass('display-block').find('tbody').html(data.users);
                let rows = '';
                $('#project-assign-user-data').html('');
                $('.totalUsers').html('');
                $('#project-assign-user-data').html(data);
                if (data.users.data.length === 0) {
                    rows = '<tr class="text-center fs-12"><td colspan="6" class="text-danger">No Data Available.</td></tr>';
                } else {
                    $.each(data.users.data, function(index, user) {                        
                        let contact_no = (user.contact_no === null || user.contact_no === undefined || user.contact_no === '') ? '-' : user.contact_no;
                        let roleName = user.role.role_name;
                        let isActiveIcon = user.user_status 
                                        ? '<span class="nav-icon fs-20"><i class="icon-md cil-toggle-on text-success"></i></span>' 
                                        : '<span class="nav-icon fs-20"><i class="icon-md cil-toggle-off text-secondary"></i></span>'; 

                        let userPhotoPath = `{{ asset('images/') }}/${user.user_photo}`;
                        let imgElement = document.createElement('img');
                        imgElement.className = 'avatar-img';
                        imgElement.src = userPhotoPath;
                        imgElement.alt = 'User Photo';       

                        let assignproj_btn = user.user_status ? '<a class="btn btn-sm text-white fs-11 mx-2 tg-btn" href="/projects/ProjectAssign/' + user.encrypted_user_id + '/' + user.encrypted_role_id + '"><span class="nav-icon"><i class="fa fa-tags me-sm-1"></i></span>Assign Project</a><a class="btn btn-sm text-blue fs-11 btn-info me-1" href="/projects/ViewProjectAssign/' + user.encrypted_user_id + '/' + user.encrypted_role_id +'"><span class="nav-icon"><i class="fa fa-eye me-sm-1"></i></span>Assignment Details</a>' : ''; 
                        let tr_cls = user.user_status ? '' : 'tr_danger_cls';
                        
                        /*rows +='<tr class="align-middle '+tr_cls+'"><td class=" text-center"><div class="avatar avatar-md" id="imageContainer_'+user.user_id+'"></div></td><td class="fs-13 test-capitalize"><div class="">' + user.name + '</div><div class="text-info">'+"( "+user.role.role_name+" )"+'</div></td><td class="fs-13"><div class="">' + user.email + '</div><div class="fs-13 text-secondary"><span class="nav-icon me-lg-1"><i class="fa fa-phone text-muted"></i></span> : '+ contact_no +'</div></td><td class="fs-13 text-center">'+isActiveIcon+'</td><td class="fs-13">'+assignproj_btn+'</td></tr>'; */
                        rows+=` <tr class="align-middle ${tr_cls}">
                                    <td class="text-center"><div class="avatar avatar-md" id="imageContainer_${user.user_id}"></div></td>
                                    <td class="fs-13 text-capitalize">${user.name}<span class="text-info"><br/>( ${roleName} )</span></td>
                                    <td class="fs-13">${user.email}</td>
                                    <td class="fs-13 text-secondary"><span class="nav-icon me-lg-1"><i class="fa fa-phone text-muted"></i> : </span>${contact_no}</td>
                                    <td class="fs-13 text-center">${isActiveIcon}</td>
                                    <td class="fs-13">${assignproj_btn}</td>
                                </tr>`;                            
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
//                $(".notify_dot").hide();
                
            } else { 
//                $(".notify_dot").show();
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
//                $(".notify_dot").hide();
            } else {
//                $(".notify_dot").show();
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
                $(".project_icon").removeClass('box-border');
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
                        rows +='<tr class="align-middle"><td class="fs-14 text-capitalize p-1 green_td" colspan="4"><div class="mx-1 teal-green"><span class="text-blue font-500 ">Project : </span>'+proj.project_name+'</div></td></tr>';
                        if (proj.modules.length === 0) {
                            rows += `
                                <td class="text-center text-danger" colspan="6">
                                    <div class="mx-1 fs-12 text-capitalize">No module<span class="text-lowercase">(s) </span>found.</div>
                                </td>
                            `;
                        }else{
                            proj.modules.forEach(module => {
                                rows += `
                                    <tr>
                                        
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
                                                    <a class="btn btn-sm text-white fs-11 mx-2 add_btn assign_proj-module-dev-label" data-id="${proj.project_id}" data-moduleid="${module.project_module_id}" data-project="${proj.project_name}" data-module="${module.module_name}">
                                                        <span class="nav-icon">
                                                            <i class="fa fa-users me-sm-1"></i>
                                                        </span>Add Developer(s)
                                                    </a>
                                                </span>
                                            ` : `
                                                <div class="spinner-border text-warning access-spinner me-5 text-center" role="status"></div>
                                                <span class="editAccess display-none">
                                                    <a class="btn btn-warning btn-sm text-white fs-11 mx-2 change_proj-module-dev-label" data-id="${proj.project_id}" data-moduleid="${module.project_module_id}" data-project="${proj.project_name}" data-module="${module.module_name}">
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
                                                    <a class="btn btn-secondary btn-sm text-white fs-11 mx-2 change_proj-module-tester-label" data-id="${proj.project_id}" data-moduleid="${module.project_module_id}" data-project="${proj.project_name}" data-module="${module.module_name}">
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
//$('#module-pagination-links').html(data.pagination);
                $('.projects_assigned').html(data.pagination);
                if(assign_proj_search_data!=''){
                    $('.totalassignedProj').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalassignedProj + '</span>');
                }else{
                    $('.totalassignedProj').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalassignedProj + '</span>');
                }
                $('#loader-wrapper').hide();
            } else if (assignment_mode == 'user'){
                $(".module_icon").removeClass('box-border');
                $(".user_icon").addClass('box-border');
                $(".project_icon").removeClass('box-border');
                $(".moduleassigntbl").removeClass('display-block').addClass('display-none');
                $(".userresp_tbl").removeClass('display-none').addClass('display-block').find('tbody').html(data.users);
                let rows = '';
                $('#project-assign-user-data').html('');
                $('.totalUsers').html('');
                //$('#project-assign-user-data').html(data);
                if (data.users.data.length === 0) {
                    rows = '<tr class="text-center fs-12"><td colspan="5" class="text-danger">No Data Available.</td></tr>';
                } else {
                    $.each(data.users.data, function(index, user) {                  
                        let contact_no = (user.contact_no === null || user.contact_no === undefined || user.contact_no === '') ? '-' : user.contact_no;
                        let roleName = user.role.role_name;
                        let isActiveIcon = user.user_status 
                                        ? '<span class="nav-icon fs-20"><i class="icon-md cil-toggle-on text-success"></i></span>' 
                                        : '<span class="nav-icon fs-20"><i class="icon-md cil-toggle-off text-secondary"></i></span>'; 

                        let userPhotoPath = `{{ asset('images/') }}/${user.user_photo}`;
                        let imgElement = document.createElement('img');
                        imgElement.className = 'avatar-img';
                        imgElement.src = userPhotoPath;
                        imgElement.alt = 'User Photo';       

                        let assignproj_btn = user.user_status ? '<a class="btn btn-sm text-white fs-11 mx-2 tg-btn" href="/projects/ProjectAssign/' + user.encrypted_user_id + '/' + user.encrypted_role_id + '"><span class="nav-icon"><i class="fa fa-tags me-sm-1"></i></span>Assign Project</a><a class="btn btn-sm text-blue fs-11 btn-info me-1" href="/projects/ViewProjectAssign/' + user.encrypted_user_id + '/' + user.encrypted_role_id +'"><span class="nav-icon"><i class="fa fa-eye me-sm-1"></i></span>Assignment Details</a>' : '';               

                        let tr_cls = user.user_status ? '' : 'tr_danger_cls';

                        rows+=` <tr class="align-middle ${tr_cls}">
                                    <td class="text-center"><div class="avatar avatar-md" id="imageContainer_${user.user_id}"></div></td>
                                    <td class="fs-13 text-capitalize">${user.name}<span class="text-info"><br/>( ${roleName} )</span></td>
                                    <td class="fs-13">${user.email}</td>
                                    <td class="fs-13 text-secondary"><span class="nav-icon me-lg-1"><i class="fa fa-phone text-muted"></i> : </span>${contact_no}</td>
                                    <td class="fs-13 text-center">${isActiveIcon}</td>
                                    <td class="fs-13">${assignproj_btn}</td>
                                </tr>`;                       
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
                $(".projects_user").html(data.pagination);
//$('#user-pagination-links').html(data.pagination);
                if(assign_proj_search_data!=''){
                    $('.totalUsers').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalUsers + '</span>');
                }else{
                    $('.totalUsers').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalUsers + '</span>');
                }
            }else{
                // summarized view //
                $(".module_icon").removeClass('box-border');
                $(".user_icon").removeClass('box-border');
                $(".project_icon").addClass('box-border');                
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
$("#assignProjDevelopersForm,#changeProjDevelopersForm").on('submit', function(event) {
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
            if(errors.project_developers){
                $('#ProjectDeveloperError,#ChangeProjectDeveloperError').text(errors.project_developers[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#ProjectDeveloperError,#ChangeProjectDeveloperError').html('');
            }
        }
    });
});
$("#assignProjTestersForm,#changeProjTestersForm").on('submit', function(event) {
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
            if(errors.project_testers){
                $('#ProjectTesterError,#ChangeProjectTestersError').text(errors.project_testers[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#ProjectTesterError,#ChangeProjectTestersError').html('');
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
                console.log(errors.file[0]);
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
                        let checkbox = '<input class="form-check-input no-radius select-item" type="checkbox" name="test_case_ids[]" value="' + t_case.encrypted_id + '"><label class="form-check-label" for="flexCheckDefault"></label><br/>';

                        /*let xls = '';
                        if(t_case.insert_mode == 'E'){
                            const img = document.createElement('img');
                            img.src = xlsIconPath; // Use Blade-provided path
                            img.height = 20;
                            img.width = 20;
                            img.className = '';
                            img.dataset.coreuiToggle = 'tooltip';
                            img.dataset.coreuiPlacement = 'top';
                            img.dataset.coreuiOriginalTitle = 'Excel import data';
                        }   */
                       
                        /*if (t_case.insert_mode === 'E') {
                            const img = document.createElement('img');
                            img.className = '';
                            img.src = '/images/icons/xls-file.png'; // Assuming asset() resolves to a path like this
                            img.height = 20;
                            img.width = 20;
                            img.setAttribute('data-coreui-toggle', 'tooltip');
                            img.setAttribute('data-coreui-placement', 'top');
                            img.setAttribute('data-coreui-original-title', 'Excel import data');
                            document.body.appendChild(img); // Adjust the parent element as needed
                        }*/
                        
                        let xls = '';
                        if (t_case.insert_mode === 'E') {
                            xls = '<img class="" src="/images/icons/xls-file.png" height="20" width="20" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Excel import data" />';
                        }
                        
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
                        rows += `<tr class="align-middle ${className}"><td class="text-center">${checkbox}${xls}</td><td class="fs-12"><a href="/testcase/viewTestcase/${t_case.encrypted_id}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="View Testcase"><span class="dotted-underline">${t_case.testcase_number}</span></a>${horn}<br/><div class="text-secondary fs-12 float-start mt-1">Module :</div> <div class="float-start mod_name m-1 text-white radius-4 fs-10">${t_case.module_name}</div><div class="mt-2">${t_case.attachments_count > 0 ? `<a data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="(${t_case.attachments_count}) Attachments" class="cursor-pointer testcase_attach-view" data-id="${t_case.test_case_id}"><i class="fa fa-paperclip me-2 ms-1 fs-14 clip-cls" style="font-size: 16px;"></i></a>` : ''}
                        </div></td><td class="fs-13 text-dark">${t_case.test_case_title}<br/>
                        <span class="text-secondary fs-12">Version :</span><span class="text-info font-600">${t_case.testcase_version}</span></td><td class="fs-12">
                        ${t_case.tc_category}</td><td class="fs-13"><span class="badge radius-4 ${priorityBadge}">${t_case.tcase_priority}</span></td><td class="fs-12">
                        ${t_case.testcase_status}</td><td><div class="small text-body-secondary fs-13">${createdAt}</div><div class="fs-12 text-nowrap">Created By: ${t_case.creator ? t_case.creator.name : '-'}</div></td><td><div class="small text-body-secondary fs-13">${updatedAt}</div><div class="fs-12 text-nowrap">${t_case.updated_by && t_case.updater ? `Updated By: ${t_case.updater.name}` : ''}</div></td><td>
                        <div class="spinner-border text-skyblue access-spinner me-5 text-center" role="status"></div><span class="editAccess display-none"><a href="/testcase/editTestcase/${t_case.encrypted_id}" class="btn btn-info btn-sm text-white fs-12"><span class="nav-icon"><i class="icon-md cil-pencil"></i></span></a></span></td></tr>`;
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
                        <div class="spinner-border text-skyblue access-spinner me-5 text-center" role="status"></div><span class="editAccess display-none"><a href="/testcase/editTestcase/${t_case.encrypted_id}" class="btn btn-info btn-sm text-white fs-12"><span class="nav-icon"><i class="icon-md cil-pencil"></i></span></a></span></td></tr>`;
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
$("#execution_search_data").on('keyup', function() { 
    let execution_search_data = $('#execution_search_data').val();
    if (execution_search_data === '') {
        fetchExecutions(); // Fetch all categories if search box is empty
    } else {
        fetchExecutions(1); // Fetch filtered categories
    }
});
$(document).on('click', '.pagination.executions a', function(e) {
    $('#loader-overlay').show();
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1];
    fetchExecutions(page);
});
function fetchExecutions(page = 1){
    $(".filter_loader").show();
    let execution_search_data = $('#execution_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');
    $.ajax({
        url: "{{ route('execution.executions') }}",
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),execution_search_data: execution_search_data, page: page,clicked_menu: clicked_menu,clicked_submenu: clicked_submenu },
        success: function(data) {
            let rows = '';
            $('#execution-data').html('');
            $('.totalExecutions').html('');
            var role = data.role; // Fallback to empty string if role is null/undefined

            // Check if no data is available
            if (data.executions.data.length === 0) {
                rows = '<tr class="text-center fs-12"><td colspan="10" class="text-danger">No Data Available.</td></tr>';
            } else {
                // Group executions by project_name
                const groupedExecutions = data.executions.data.reduce((acc, execution) => {
                    const projectName = execution.project_name || 'Unknown'; // Fallback if project_name is null
                    if (!acc[projectName]) {
                        acc[projectName] = [];
                    }
                    acc[projectName].push(execution);
                    return acc;
                }, {});

                // Iterate over grouped executions
                for (const projectName in groupedExecutions) {
                    const projectExecutions = groupedExecutions[projectName];
                    rows += `
                        <tr class="align-middle">
                            <td colspan="10" class="fs-14 text-uppercase p-1 green_td">
                                <div class="mx-2 teal-green">
                                    <span>${projectName}</span>
                                </div>
                            </td>
                        </tr>
                    `;

                    projectExecutions.forEach(exec => {
                        // Date comparison
                        let today = new Date();
                        let expExecDate = exec.expected_execution_date;
                        let trCls = '';

                        if (expExecDate) {
                            const parsedExecDate = new Date(expExecDate);
                            if (!isNaN(parsedExecDate.getTime()) && today > parsedExecDate) {
                                trCls = 'user_clr1_light';
                            }
                        }

                        // Class logic for tr
                        const classNames = [
                            role !== 'Developer' && role !== 'developer' ? trCls : '',
                            typeof exec.exe_tc_status === 'string' && typeof exec.execution_status === 'string' &&
                            exec.exe_tc_status.toLowerCase() === 'closed' && exec.execution_status.toLowerCase() === 'pass' ? 'beige_bg' : ''
                        ].filter(Boolean).join(' ');

                        // Priority badge
                        let priorityBadgeClass = 'green-badge';
                        if (exec.tcase_priority === 'High') priorityBadgeClass = 'red-badge';
                        else if (exec.tcase_priority === 'Medium') priorityBadgeClass = 'orange-badge';

                        // Checkbox for execution_attachment_count
                        const checkbox = exec.execution_attachment_count !== 0
                            ? `<input class="form-check-input no-radius select-item" type="checkbox" name="execution_ids[]" value="${exec.encrypted_id || ''}"><label class="form-check-label" for="flexCheckDefault"></label>`
                            : '';

                        // Test case link
                        const testCaseLink = exec.execution_id
                            ? `<a href="viewExecution/${exec.encrypted_execution_id}/${exec.encrypted_testcase_id}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="View Execution"><span class="dotted-underline">${exec.testcase_number || ''}</span></a>`
                            : `<span class="dotted-underline">${exec.testcase_number || ''}</span>`;

                        // Attachment link
                        const attachmentLink = exec.execution_attachment_count !== 0
                            ? `<a data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="(${exec.execution_attachment_count}) Execution Attachments" class="cursor-pointer execution_attach-view" data-id="${exec.execution_id || ''}"><i class="fa fa-paperclip me-2 ms-1 fs-14 clip-cls" style="font-size: 16px;"></i></a>`
                            : '';

                        // Date formatting function
                        const formatDate = (dateStr) => {
                            if (!dateStr) return '-';
                            const date = new Date(dateStr);
                            if (isNaN(date.getTime())) return '-';
                            return date.toLocaleString('en-GB', {
                                day: '2-digit',
                                month: '2-digit',
                                year: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit',
                                second: '2-digit',
                                hour12: false
                            }).replace(',', '').replace(/\//g, '-');
                        };

                        // Execution status class
                        const executionStatusClass = exec.execution_status === 'Pass' ? 'pass-green' : 'text-danger';

                        // Test case status
                        const testCaseStatus = exec.execution_count === 0 ? exec.testcase_status || '' : exec.exe_tc_status || '';

                        // Action buttons
                        let actionButton = '';
                        if (exec.execution_count === 0) {
                            actionButton = `
                                <div class="spinner-border text-blue access-spinner my-1 float-end" role="status"></div>
                                <span class="addAccess display-none">
                                    <a href="addExecution/${exec.test_case_id}" class="btn btn-sm add_btn fs-10 text-white custom-tooltip" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Add Execution"><i class="fa fa-plus me-1"></i>Execution</a>
                                </span>
                            `;
                        } else if (role !== 'Administrator' && role !== 'administrator' && role !== 'Admin' && role !== 'admin') {
                            if (typeof exec.exe_tc_status === 'string' && typeof exec.execution_status === 'string' &&
                                exec.exe_tc_status.toLowerCase() !== 'closed' && exec.execution_status.toLowerCase() !== 'pass') {
                                actionButton = `
                                    <div class="spinner-border text-skyblue access-spinner text-center my-1 float-end" role="status"></div>
                                    <span class="editAccess display-none">
                                        <a href="editExecution/${exec.encrypted_execution_id}/${exec.encrypted_testcase_id}" class="btn btn-sm bg-teal-green fs-10 text-white" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Edit Execution"><i class="fa fa-pencil-square fs-14 me-1"></i>Execution</a>
                                    </span>
                                `;
                            }
                        } else {
                            actionButton = `
                                <div class="spinner-border text-skyblue access-spinner text-center my-1 float-end" role="status"></div>
                                <span class="editAccess display-none">
                                    <a href="editExecution/${exec.encrypted_execution_id}/${exec.encrypted_testcase_id}" class="btn btn-sm bg-teal-green fs-10 text-white" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Edit Execution"><i class="fa fa-pencil-square fs-14 me-1"></i>Execution</a>
                                </span>
                            `;
                        }

                        rows += `
                            <tr class="align-middle ${classNames}">
                                <td class="text-center">${checkbox}</td>
                                <td class="fs-12">
                                    ${testCaseLink}
                                    <span class="text-dark font-600">(${exec.testcase_version || ''})</span>
                                    <br/>
                                    <div class="text-secondary fs-12 float-start mt-1">Module :</div>
                                    <div class="float-start mod_name m-1 text-white radius-4 fs-10">${exec.module_name || ''}</div>
                                    <div class="mt-2">${attachmentLink}</div>
                                </td>
                                <td class="fs-12">
                                    <span class="text-secondary fs-12 mt-1">Category :</span> ${exec.tc_category || ''}
                                    <br/>
                                    <span class="text-secondary fs-12 mt-1">Priority :</span>
                                    <div class="fs-10 badge radius-4 ${priorityBadgeClass}">${exec.tcase_priority || ''}</div>
                                </td>
                                <td class="fs-12 text-center text-uppercase">${testCaseStatus}</td>
                                <td class="fs-12 ${executionStatusClass} text-center font-600 text-uppercase">${exec.execution_status || ''}</td>
                                <td>
                                    <div class="small text-body-secondary fs-13">${formatDate(exec.created_on)}</div>
                                    <div class="fs-12 text-nowrap">Created By : ${exec.exe_createdby || ''}</div>
                                </td>
                                <td>
                                    <div class="small text-body-secondary fs-13">${formatDate(exec.updated_on)}</div>
                                    <div class="fs-12 text-nowrap">${exec.exe_updatedby ? `Updated By : ${exec.exe_updatedby}` : ''}</div>
                                </td>
                                <td class="text-center">${actionButton}</td>
                            </tr>
                        `;
                    });
                }
            }
            $('#execution-data').html(rows);
            $('#loader-overlay').hide();
            $('.filter_loader').hide();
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
            PermissionButtons(can_add, can_edit, can_delete, can_view);
            $('#pagination-links').html(data.pagination);
            if (execution_search_data !== '') {
                $('.totalExecutions').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalExecutions + '</span>');
            } else {
                $('.totalExecutions').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalExecutions + '</span>');
            }
        },
        error: function(xhr) {
            console.log('Error:', xhr);
            $('#loader-overlay').hide();
        }   
    });
}
function filterByTstatus(tcase_status_id,button){
     $(".filter_loader").show();
    let testcase_status = button.textContent.trim(); // alert(testcase_status+"---"+tcase_status_id);
    let execution_search_data = $('#execution_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');
    if(testcase_status=='New'){
        $(button).removeClass('light-new-badge').addClass('new-badge');
        $("#attempt-id").removeClass('attempt-badge').addClass('light-attempt-badge');
        $("#close-id").removeClass('close-badge').addClass('light-close-badge');
        $("#all_status").removeClass('allstatus').addClass('btn-secondary');
    }else if(testcase_status=='Attempted'){
        $(button).removeClass('light-attempt-badge').addClass('attempt-badge');
        $("#new-id").removeClass('new-badge').addClass('light-new-badge');
        $("#close-id").removeClass('close-badge').addClass('light-close-badge');
        $("#all_status").removeClass('allstatus').addClass('btn-secondary');
    }else if(testcase_status=='Closed'){
        $(button).removeClass('light-close-badge').addClass('close-badge');
        $("#new-id").removeClass('new-badge').addClass('light-new-badge');
        $("#attempt-id").removeClass('attempt-badge').addClass('light-attempt-badge');
        $("#all_status").removeClass('allstatus').addClass('btn-secondary');
    }else if(testcase_status=='All'){
        $("#all_status").removeClass('btn-secondary').addClass('allstatus');
        $("#new-id").removeClass('new-badge').addClass('light-new-badge');
        $("#attempt-id").removeClass('attempt-badge').addClass('light-attempt-badge');
        $("#close-id").removeClass('close-badge').addClass('light-close-badge');
    }
    $.ajax({
        url: "{{ route('execution.executions') }}",
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),execution_search_data: execution_search_data, page: 1,clicked_menu: clicked_menu,clicked_submenu: clicked_submenu,'tcase_status_id':tcase_status_id },
        success: function(data) {
            let rows = '';
            $('#execution-data').html('');
            $('.totalExecutions').html('');
            var role = data.role;

            // Check if no data is available
            if (data.executions.data.length === 0) {
                rows = '<tr class="text-center fs-12"><td colspan="10" class="text-danger">No Data Available.</td></tr>';
                $('#loader-overlay').hide();
                $('.filter_loader').hide();
            } else {
                // Group executions by project_name
                const groupedExecutions = data.executions.data.reduce((acc, execution) => {
                    const projectName = execution.project_name || 'Unknown'; // Fallback if project_name is null
                    if (!acc[projectName]) {
                        acc[projectName] = [];
                    }
                    acc[projectName].push(execution);
                    return acc;
                }, {});

                // Iterate over grouped executions
                for (const projectName in groupedExecutions) {
                    const projectExecutions = groupedExecutions[projectName];
                    rows += `
                        <tr class="align-middle">
                            <td colspan="10" class="fs-14 text-uppercase p-1 green_td">
                                <div class="mx-2 teal-green">
                                    <span>${projectName}</span>
                                </div>
                            </td>
                        </tr>
                    `;

                    projectExecutions.forEach(exec => {
                        // Date comparison
                        let today = new Date();
                        let expExecDate = exec.expected_execution_date;
                        let trCls = '';

                        if (expExecDate) {
                            const parsedExecDate = new Date(expExecDate);
                            if (!isNaN(parsedExecDate.getTime()) && today > parsedExecDate) {
                                trCls = 'user_clr1_light';
                            }
                        }

                        // Class logic for tr
                        const classNames = [
                            role !== 'Developer' && role !== 'developer' ? trCls : '',
                            typeof exec.exe_tc_status === 'string' && typeof exec.execution_status === 'string' &&
                            exec.exe_tc_status.toLowerCase() === 'closed' && exec.execution_status.toLowerCase() === 'pass' ? 'beige_bg' : ''
                        ].filter(Boolean).join(' ');

                        // Priority badge
                        let priorityBadgeClass = 'green-badge';
                        if (exec.tcase_priority === 'High') priorityBadgeClass = 'red-badge';
                        else if (exec.tcase_priority === 'Medium') priorityBadgeClass = 'orange-badge';

                        // Checkbox for execution_attachment_count
                        const checkbox = exec.execution_attachment_count !== 0
                            ? `<input class="form-check-input no-radius select-item" type="checkbox" name="execution_ids[]" value="${exec.encrypted_execution_id || ''}"><label class="form-check-label" for="flexCheckDefault"></label>`
                            : '';

                        // Test case link
                        const testCaseLink = exec.execution_id
                            ? `<a href="viewExecution/${exec.encrypted_execution_id}/${exec.encrypted_testcase_id}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="View Execution"><span class="dotted-underline">${exec.testcase_number || ''}</span></a>`
                            : `<span class="dotted-underline">${exec.testcase_number || ''}</span>`;

                        // Attachment link
                        const attachmentLink = exec.execution_attachment_count !== 0
                            ? `<a data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="(${exec.execution_attachment_count}) Execution Attachments" class="cursor-pointer execution_attach-view" data-id="${exec.execution_id || ''}"><i class="fa fa-paperclip me-2 ms-1 fs-14 clip-cls" style="font-size: 16px;"></i></a>`
                            : '';

                        // Date formatting function
                        const formatDate = (dateStr) => {
                            if (!dateStr) return '-';
                            const date = new Date(dateStr);
                            if (isNaN(date.getTime())) return '-';
                            return date.toLocaleString('en-GB', {
                                day: '2-digit',
                                month: '2-digit',
                                year: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit',
                                second: '2-digit',
                                hour12: false
                            }).replace(',', '').replace(/\//g, '-');
                        };

                        // Execution status class
                        const executionStatusClass = exec.execution_status === 'Pass' ? 'pass-green' : 'text-danger';

                        // Test case status
                        const testCaseStatus = exec.execution_count === 0 ? exec.testcase_status || '' : exec.exe_tc_status || '';

                        // Action buttons
                        let actionButton = '';
                        if (exec.execution_count === 0) {
                            actionButton = `
                                <div class="spinner-border text-blue access-spinner my-1 float-end" role="status"></div>
                                <span class="addAccess display-none">
                                    <a href="addExecution/${exec.encrypted_testcase_id}" class="btn btn-sm add_btn fs-10 text-white custom-tooltip" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Add Execution"><i class="fa fa-plus me-1"></i>Execution</a>
                                </span>
                            `;
                        } else if (role !== 'Administrator' && role !== 'administrator' && role !== 'Admin' && role !== 'admin') {
                            if (typeof exec.exe_tc_status === 'string' && typeof exec.execution_status === 'string' &&
                                exec.exe_tc_status.toLowerCase() !== 'closed' && exec.execution_status.toLowerCase() !== 'pass') {
                                actionButton = `
                                    <div class="spinner-border text-skyblue access-spinner text-center my-1 float-end" role="status"></div>
                                    <span class="editAccess display-none">
                                        <a href="editExecution/${exec.encrypted_execution_id}/${exec.encrypted_testcase_id}" class="btn btn-sm bg-teal-green fs-10 text-white" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Edit Execution"><i class="fa fa-pencil-square fs-14 me-1"></i>Execution</a>
                                    </span>
                                `;
                            }
                        } else {
                            actionButton = `
                                <div class="spinner-border text-skyblue access-spinner text-center my-1 float-end" role="status"></div>
                                <span class="editAccess display-none">
                                    <a href="editExecution/${exec.encrypted_execution_id}/${exec.encrypted_testcase_id}" class="btn btn-sm bg-teal-green fs-10 text-white" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Edit Execution"><i class="fa fa-pencil-square fs-14 me-1"></i>Execution</a>
                                </span>
                            `;
                        }

                        rows += `
                            <tr class="align-middle ${classNames}">
                                <td class="text-center">${checkbox}</td>
                                <td class="fs-12">
                                    ${testCaseLink}
                                    <span class="text-dark font-600">(${exec.testcase_version || ''})</span>
                                    <br/>
                                    <div class="text-secondary fs-12 float-start mt-1">Module :</div>
                                    <div class="float-start mod_name m-1 text-white radius-4 fs-10">${exec.module_name || ''}</div>
                                    <div class="mt-2">${attachmentLink}</div>
                                </td>
                                <td class="fs-12">
                                    <span class="text-secondary fs-12 mt-1">Category :</span> ${exec.tc_category || ''}
                                    <br/>
                                    <span class="text-secondary fs-12 mt-1">Priority :</span>
                                    <div class="fs-10 badge radius-4 ${priorityBadgeClass}">${exec.tcase_priority || ''}</div>
                                </td>
                                <td class="fs-12 text-center text-uppercase">${testCaseStatus}</td>
                                <td class="fs-12 ${executionStatusClass} text-center font-600 text-uppercase">${exec.execution_status || ''}</td>
                                <td>
                                    <div class="small text-body-secondary fs-13">${formatDate(exec.created_on)}</div>
                                    <div class="fs-12 text-nowrap">Created By : ${exec.exe_createdby || ''}</div>
                                </td>
                                <td>
                                    <div class="small text-body-secondary fs-13">${formatDate(exec.updated_on)}</div>
                                    <div class="fs-12 text-nowrap">${exec.exe_updatedby ? `Updated By : ${exec.exe_updatedby}` : ''}</div>
                                </td>
                                <td class="text-center">${actionButton}</td>
                            </tr>
                        `;
                    });
                }
            }
            $('#execution-data').html(rows);
            $('#loader-overlay').hide();
            $('.filter_loader').hide();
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
            PermissionButtons(can_add, can_edit, can_delete, can_view);
            $('#pagination-links').html(data.pagination);
            if (execution_search_data !== '') {
                $('.totalExecutions').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalExecutions + '</span>');
            } else {
                $('.totalExecutions').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalExecutions + '</span>');
            }
        },
        error: function(xhr) {
            console.log('Error:', xhr);
            $('#loader-overlay').hide();
        }   
    });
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

$("#deleteSelectedExecutions").on('click', function(event) {
    let selected = $('input[name="execution_ids[]"]:checked').length;
    if (selected === 0) {
        alert('Please select at least one checkbox to delete the data.');
        event.preventDefault();
    } else {
        if (confirm('Are you sure you want to delete the selected execution(s)?.It may delete all relavant data and attachments.')) {
            $('#deleteExecutions').submit();
        }else{
            event.preventDefault();
        }
    }
});
// defect search //
$('#defect_search_data').on('keyup', function() { 
    let defect_search_data = $('#defect_search_data').val();
    if (defect_search_data === '') {
        fetchDefects(); // Fetch all categories if search box is empty
    } else {
        fetchDefects(1); // Fetch filtered categories
    }
});
$(document).on('click', '.pagination.defects a', function(e) {
    $('#loader-overlay').show();
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1];
    fetchDefects(page);
});
function fetchDefects(tab,page = 1){ 
    //console.log(tab);
    //$(".filter_loader").show();
    $('#loader-overlay').show();
    let defect_search_data = $('#defect_search_data').val();
    let clicked_menu = sessionStorage.getItem('menuId');
    let clicked_submenu = sessionStorage.getItem('subMenuId');
    var activeTabText = $('.nav-tabs .nav-link.active span').text();
    
    if(activeTabText=='Fail'){
        hidden_execution_status=$("#hidden_execution_status").val();
        $('#defect-pass-data').html('');
    }else{
        hidden_execution_status=$("#hidden_execution_status_pass").val();
        $('#defect-fail-data').html('');
    }
    $.ajax({
        url: "{{ route('defect.defects') }}",
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),defect_search_data: defect_search_data, page: page,clicked_menu: clicked_menu,clicked_submenu: clicked_submenu ,'hidden_execution_status':hidden_execution_status},
        success: function(data) {
            let rows = '';
            $('#defect-fail-data').html('');
            $('#defect-pass-data').html('');
            //$(".totalDefectsPass").html('');
            //$(".totalDefectsFail").html('');
            //console.log("data.defects.data  :: "+data.defects.data);
            if (data.defects.data.length === 0) {
                rows = '<tr class="text-center fs-12"><td colspan="11" class="text-danger">No Data Available.</td></tr>';
            } else { 
                const groupedDrafts = data.defects.data.reduce((acc, defect) => {
                    //console.log("defect "+defect);
                    const projectName = defect.project_name || 'Unknown'; // Fallback if project_name is null
                    if (!acc[projectName]) {
                        acc[projectName] = [];
                    }
                    acc[projectName].push(defect);
                    return acc;
                }, {});

                for (const projectName in groupedDrafts) {
                    const projectDrafts = groupedDrafts[projectName];
                    rows += `
                        <tr class="align-middle">
                            <td colspan="11" class="fs-14 text-uppercase p-1 green_td">
                                <div class="mx-2 teal-green">
                                    <span>${projectName}</span>
                                </div>
                            </td>
                        </tr>
                    `;

                    projectDrafts.forEach(exec => {
                        //console.log("**************** "+exec.defects_count);                        
                        if(hidden_execution_status=='Fail'){
                            const checkbox = `<input class="form-check-input no-radius select-item" type="checkbox" name="defect_ids[]" value="${exec.encrypted_defect_id || ''}"><label class="form-check-label" for="flexCheckDefault"></label>`;
                            var testCaseLink ='';
                            console.log(exec.encrypted_defect_id);
                            if (exec.encrypted_defect_id !== undefined && exec.encrypted_defect_id !== null) {
                                testCaseLink = `<a href="/defect/viewDefect/${exec.encrypted_defect_id}/${exec.encrypted_execution_id}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="View Defect"><span class="dotted-underline">${exec.testcase_number || ''}</span></a>`;
                            }else{ 
                                testCaseLink = `<span class="dotted-underline">${exec.testcase_number || ''}</span>`;
                            }
                            //console.log("@@@ "+testCaseLink);
                            let actionButton = ''; 

                            if (exec.defects_count === 0) {
                                actionButton = `
                                    <div class="spinner-border text-blue access-spinner my-1 float-end" role="status"></div>
                                    <span class="addAccess display-none">
                                        <a href="/defect/addDefects/${exec.encrypted_execution_id}" class="btn btn-sm add_btn fs-11 text-white custom-tooltip" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Add Execution"><i class="fa fa-plus me-1"></i>Defect</a>
                                    </span>
                                `;
                            }else{
                                if(exec.defect_status != null && (exec.defect_status != 'Closed' && exec.defect_status != 'closed' && exec.defect_status != 'CLOSED')){                                
                                    actionButton = `<div class="spinner-border text-skyblue access-spinner text-center my-1 float-end" role="status"></div><span class="editAccess display-none"><a href="/defect/editDefect/${exec.encrypted_defect_id}/${exec.encrypted_execution_id}" class="btn btn-sm bg-teal-green fs-10 text-white" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Edit Defect" ><i class="fa fa-pencil-square fs-14 me-1"></i>Defect</a></span>`;
                                }else{
                                    actionButton = '';
                                }

                            }
                            rows += `
                                <tr class="align-middle">
                                    <td class="text-center">${checkbox}</td>
                                    <td class="fs-12">${testCaseLink}<br/><div class="text-secondary fs-12 float-start mt-1">Module :</div> <div class="float-start mod_name m-1 text-white radius-4 fs-10">${ exec.module_name }</div></td>
                                    <!--td ><div class="float-start mod_name m-1 text-white radius-4 fs-10">${ exec.module_name }</div></td-->
                                    <td class="fs-12 text-center"><span class="text-success">${exec.defect_Code != null ? exec.defect_Code : '<div class="text-center">-</div>'}</span><br/>${exec.defect_title != null ? exec.defect_title : '<div class="text-center">-</div>'}</td>
                                    <td class="fs-12 text-center">${exec.defect_severity != null ? exec.defect_severity : '<div class="text-center">-</div>'}</td>
                                    <td class="fs-12 text-center">${exec.defect_priority != null ? exec.defect_priority : '<div class="text-center">-</div>'}</td>
                                    <td class="fs-12 text-center">${exec.defect_status != null ? exec.defect_status : '<div class="text-center">-</div>'}</td>
                                    <td class="fs-12 text-center">${exec.defect_type != null ? exec.defect_type : '<div class="text-center">-</div>'}</td>
                                    <td>
                                        <div class="small text-body-secondary fs-13">
                                        ${exec.defect_created != null ? exec.defect_created : '<div class="text-center"></div>-'}
                                        <div class="fs-12 text-nowrap">${exec.def_createdby != null ?`Created By: ${exec.def_createdby}` : '<div class="">-</div>'}
                                    </td>
                                    <td>
                                        <div class="small text-body-secondary fs-13">
                                        ${exec.defect_updated != null ? exec.defect_updated : '<div class="text-center"></div>-'}
                                        <div class="fs-12 text-nowrap">${exec.def_updatedby != null ?`Updated By: ${exec.def_updatedby}` : '<div class="">-</div>'}
                                    </td>
                                    <td class="text-center">${actionButton}</td>
                                </tr>`;
                        }else{
                            const testCaseLink = exec.execution_id
                            ? `<a href="/execution/viewExecution/${exec.encrypted_execution_id}/${exec.encrypted_testcase_id}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="View Defect"><span class="dotted-underline">${exec.testcase_number || ''}</span></a>`
                            : `<span class="dotted-underline">${exec.testcase_number || ''}</span>`;

                            rows += `
                                <tr class="align-middle">
                                    <td class="fs-12">${testCaseLink}</td>
                                    <td><div class="float-start mod_name m-1 text-white radius-4 fs-10">${exec.module_name }</div></td>
                                    <td><div class="text-center fs-12 text-uppercase">${exec.testcase_status }</div></td>
                                    <td><div class="text-center fs-12 text-uppercase">${exec.exe_tc_status }</div></td>
                                    <td>
                                        <div class="small text-body-secondary fs-13">${formatDate(new Date(exec.exec_created))}</div>
                                        <div class="fs-12 text-nowrap">Created By : ${exec.exe_createdby || ''}</div>
                                    </td>
                                    <td>
                                        <div class="small text-body-secondary fs-13">${exec.exec_updated ? formatDate(new Date(exec.exec_updated)) : '-' }</div>
                                        <div class="fs-12 text-nowrap">Updated By : ${exec.exe_updatedby ? exec.exe_updatedby : '-'}</div>
                                    </td>
                                </tr>`;
                        }                            
                    });
                } // for //
            }
            if(hidden_execution_status=='Fail'){
                $("#nav-execfail").show();
                $("#nav-execpass").hide();
                $('#defect-fail-data').html(rows);
            }else{
                $("#nav-execfail").hide();
                $("#nav-execpass").show();
                $('#defect-pass-data').html(rows);
            }
            $('#loader-overlay').hide();
//            $('.filter_loader').hide();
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
            PermissionButtons(can_add, can_edit, can_delete, can_view);
            $('#pagination-links').html(data.pagination);
            if (defect_search_data !== '') { 
                if(hidden_execution_status=='Fail'){ 
                    $('.totalDefectsFail').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalDefects + '</span>');
                }else{ 
                    $('.totalDefectsPass').html('Search Result(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalDefects + '</span>');
                }                
            } else { 
                if(hidden_execution_status=='Fail'){ 
                    $('.totalDefectsFail').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalDefects + '</span>');
                }else{ 
                    $('.totalDefectsPass').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.totalDefects + '</span>');
                }
            }
        },
        error: function(xhr) {
            console.log('Error:', xhr);
            $('#loader-overlay').hide();
        }  
    });
}
$("#addDefectForm,#editDefectForm").on('submit', function(event) {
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
            window.location.href = '/defect/defects';
        },
        error: function(response) {
            let errors = response.responseJSON.errors;
            if(errors.defect_title){
                $('#DefectTitleError').text(errors.defect_title[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#DefectTitleError').html('');
            }
            if(errors.defect_desc){
                $('#DefectDescError').text(errors.defect_desc[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#DefectDescError').html('');
            }
            if(errors.defect_severity){
                $('#DefectSeverityError').text(errors.defect_severity[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#DefectSeverityError').html('');
            }
            if(errors.defect_priority){
                $('#DefectPriorityError').text(errors.defect_priority[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#DefectPriorityError').html('');
            }
            if(errors.defect_status){
                $('#DefectStatusError').text(errors.defect_status[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#DefectStatusError').html('');
            }
            if(errors.defect_type){
                $('#DefectTypeError').text(errors.defect_type[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#DefectTypeError').html('');
            }
        }
    });
});
$("#deleteSelectedDrafts").on('click', function(event) {
    let selected = $('input[name="defect_ids[]"]:checked').length;
    if (selected === 0) {
        alert('Please select at least one checkbox to delete the data.');
        event.preventDefault();
    } else {
        if (confirm('Are you sure you want to delete the selected defect(s)?.')) {
            $('#deleteDefects').submit();
        }else{
            event.preventDefault();
        }
    }
});
$(document).on('click', '.view-module-dev-label', function(event) {
    $(".developers_list").hide();
    event.preventDefault();
    var defect_id = $(this).data('id'); 
    var execution_id = $(this).data('execution');    
    $('#viewAssignedDevelopersModal').modal('show');
    $('#modal_loader_dev').show();
    $.ajax({
        url: "{{ route('defect.assignDeveloperDefect') }}",
        method: 'POST',
        data: { _token: '{{ csrf_token() }}', 'defect_id' : defect_id, 'execution_id' : execution_id },
        success: function(response) {
            var list='';
            $('#modal_loader_dev').hide();
            var results = response.data;
            console.log(results);
            $(".view_ass_dev_projname").html(results[0].project_name);
            $(".view_ass_dev_modulename").html(results[0].module_name);
            $(".developers_list").show();
            list+=`<div class="col-sm-4"><input type="hidden" name="def_id" id="def_id" value="${results[0].defect_id}" />`;
            list+=`<div class=""><span class="fs-12 text-blue">Select Developer(s) : <span class="text-danger fs-14">*</span></span>`;
            $.each(results, function(index, result) {
                var developer_user_id = result.developer_user_id;
                list+=`<br/><input class="form-check-input no-radius select-item" type="checkbox" name="dev_ids[]" value="${developer_user_id}" ><label class="form-check-label" for="flexCheckDefault"></label><span class="ms-2 fs-13">${result.developer_name}</span>`;                
            });
            list+=`</div></div>`;
            $(".developers_list").html(list);
        }    
    });
});
$('#assignDefDevsForm').on('submit', function(event) {
    let selected = $('input[name="dev_ids[]"]:checked').length;
    if (selected === 0) {
        alert('Please select at least one checkbox to delete the data.');
        event.preventDefault();
    }else{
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
                //window.location.href = '/defect/defect_assignment';   
                window.location.href = '/notifications';         
            },
            error: function(response) {
                let errors = response.responseJSON.errors;
                if(errors.resolve_by_dt){
                    $('#ResolveByDtError').text(errors.resolve_by_dt[0]);
                    $(".savebtn").removeAttr('disabled');
                    $(".spinner_loader").removeClass('display-flex').addClass('display-none');
                }else{
                    $('#ResolveByDtError').html('');
                }
            }
        });
    }
    

    
});

$('#markDefectForm').on('submit', function(event) { 
    var hidden_reviewed = $("#hidden_reviewed").val();
    if(hidden_reviewed==0){
        if ($('input[name="is_bug_issue"]:checked').length === 0) {
            $("#radioMsgError").removeClass('display-none').addClass('display-block');
            $('#radioMsgError').html('Select the radio button for yes/no'); // Show error message
            event.preventDefault();  // Prevent form submission
            //return false;
        } else {
            $("#radioMsgError").removeClass('display-block').addClass('display-none');
            $('#radioMsgError').html(''); // Hide error message
            //return true; // Allow form submission
            this.submit();
        }
    }else{
        this.submit();
    }    
});
function getRandomColor() {
    return '#' + Math.floor(Math.random() * 16777215).toString(16).padStart(6, '0');
}
function savemodeHidden(viewmode){
    $("#hidden_viewmode").val(viewmode);
}
function getFilterData(){
    var viewmode = $("#hidden_viewmode").val();
    const element = document.querySelector('.card_icon.box-border');
    const title = element ? element.querySelector('a').getAttribute('data-coreui-original-title') : null;
    if(title===null){        
        viewmode=viewmode;
    }else{    
        var split_title = title.split(' ');
        console.log(split_title);
        var splited_title = split_title[0].toLowerCase();
        viewmode=splited_title;
    }
    fetchDefectsByCategory(viewmode);
}
function fetchDefectsByCategory(category,page=1){   
    $('#loader-overlay').show();
    if(category=='list'){
        var hidden_category=$("#hidden_category_list").val();
        $(".card_icon").removeClass('box-border');
        $(".list_icon").addClass('box-border');
    }else{
        var hidden_category=$("#hidden_execution_status").val();
        $(".list_icon").removeClass('box-border');
        $(".card_icon").addClass('box-border');
    }
    var resolve_from_date = $("#resolve_from_date").val();
    var resolve_to_date = $("#resolve_to_date").val();
    //alert(resolve_from_date+"---------"+resolve_to_date);
    $.ajax({
        url: "{{ route('home') }}",
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),'hidden_category':hidden_category,'resolve_from_date':resolve_from_date,'resolve_to_date':resolve_to_date},
        success: function(data) {
            $('#dev_defects_card').html('');
            $('#dev_defects_list').html('');   
            const close_id = data.close_id;
            const defect_status = data.defect_status || [];
            const dev_def_status = data.dev_def_status || [];
            const def_sta_without_closing = data.def_sta_without_closing || [];
            const defects = data.defects ? Object.values(data.defects).flat() : [];         
            var html='';
            var defectStatus = data.defect_status;
            var devDefStatus = data.dev_def_status;
            console.log("defect_status ::"+defectStatus);
            if(hidden_category === 'card'){ 
                $("#dev_defects_card").removeClass('display-none').addClass('display-block');
                $("#dev_defects_list").removeClass('display-block').addClass('display-none');
                html+=`<div class="row mt-3" id="dev_defects_card">`;
                //defectStatus.forEach(def_status => {  
                devDefStatus.forEach(def_status => { 
                    const defectsForStatus = data.defects[def_status.defect_status_id] || [];
                    html+= `<div class="col-3 col-sm-3">
                                <div class="card card-grey-bg">
                                    <div class="card-header dark-header text-white fs-14"> 
                                        ${def_status.defect_status}
                                        <span class="badge bg-teal-green rounded-pill radius-4 float-end">
                                        ${defectsForStatus.length}
                                        </span>
                                    </div>`; 
                            
                            if (defectsForStatus.length > 0) { 
                                var i=1;
                                defectsForStatus.forEach(defect => {
                                    const severityBadge = defect.def_sev === 'High' ? 'red-badge' : defect.def_sev === 'Medium' ? 'orange-badge' : 'green-badge';
                                    //alert(status.defect_status);
                                    var strikethrough = '';
                                    var rd_badge = '';
                                    const today = new Date();                    
                                    const dateToday = today.getDate().toString().padStart(2, '0') + '-' + 
                                    (today.getMonth() + 1).toString().padStart(2, '0') + '-' + 
                                    today.getFullYear();
                                    const resolveDate = formatDate_only(defect.resolve_by_dt);
                                    const d1 = parseDate(resolveDate);
                                    const d2 = parseDate(dateToday);
                                    if(d1 < d2){ 
                                        rd_badge = 'light-danger';
                                    }
                                    if(close_id == def_status.defect_status_id) {
                                        strikethrough = 'linethrough';
                                        rd_badge = '';
                                    }

                                    html+= `<div class="col-xl-12 ${(i === 1) ? 'pt-2':'pt-1'} px-2">
                                                <div class="card ${i === defect.length ? 'mb-1' : 'mb-1'} ${rd_badge}">
                                                    <div class="card-body text-secondary box-shadow radius-4 ${strikethrough}">
                                                        <h5 class="card-title fs-13 font-500 defect_desc_txt text-justify">${defect.defect_desc }</h5>
                                                        <span class="badge ${severityBadge} radius-4 fs-11 font-500 me-2 ${strikethrough}">${defect.def_sev}</span>                         
                                                        ${
                                                            defect.resolve_by_dt && defect.resolve_by_dt !== 'NaN-NaN-NaN'
                                                                ? `<span class="fs-12 float-end teal-green font-600 ${strikethrough}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Resolve By Date">
                                                                    <i class="fa fa-calendar me-2"></i> : ${formatDate_only(defect.resolve_by_dt)}
                                                                    </span>`
                                                                : ''
                                                        }
                                                        <div class="row">
                                                            <div class="col-5 col-sm-5">
                                                                <div class="text-blue fs-12 mt-2">
                                                                    <span>
                                                                        ${
                                                                            defect.def_type.toLowerCase() === 'bug'
                                                                                ? `<i class="fa fa-bug me-2 text-danger" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="${defect.def_type}"></i>`
                                                                                : `<i class="fa fa-bookmark me-2 text-success" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="${defect.def_type}"></i>`
                                                                        }
                                                                    </span>
                                                                    <span class="color-grey">${defect.defect_Code}</span>
                                                                </div>
                                                            </div>

                                                            <div class="col-7 col-sm-7">`;
                                                            if (close_id === def_status.defect_status_id) {
                                                                // Render <span> for closed status
                                                                html+= ``;
                                                            } else { 
                                                                html+=`<select class="form-select-sm fs-10 ps-0" id="def_st" onchange="updateDefectStatus(this.value,${defect.defect_id})">
                                                                    <option selected="">Change Status</option>
                                                                    ${def_sta_without_closing.filter(status => status.defect_status_id !== def_status.defect_status_id).map(status => `
                                                                        <option value="${status.defect_status_id}">
                                                                            ${status.defect_status}
                                                                        </option>
                                                                    `)
                                                                .join('')}
                                                                </select>`;
                                                            }                  
                                                                html+=`<!--span class="circle ms-1 float-end" style="background-color: ${getRandomColor()}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Assignee : ${defect.assigner_name}">${defect.assigner_name.charAt(0).toUpperCase()}</span-->

                                                                <div class="avatar avatar-md float-end" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Assignee : ${defect.assigner_name}">
                                                                    <img class="avatar-img ms-3 black-border round-img" src="/images/${defect.user_photo}" />
                                                                </div>
                                                                
                                                            </div>
                                                        </div> 
                                                    </div>
                                                </div>
                                            </div>`;
                                i++;
                                });
                        }else{
                            html +=`<div class="text-secondary fs-12 px-3 py-2 white-bg radius-5 box-shadow">No data found.</div>`;
                            $('#loader-overlay').hide();
                        }                            
                    html += `</div></div>`;
                });        
                html+=`</div>`;        
                $("#dev_defects_card").html(html);
                $('#loader-overlay').hide();
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-coreui-toggle="tooltip"]'));
                    tooltipTriggerList.forEach(function (tooltipTriggerEl) {
                        new coreui.Tooltip(tooltipTriggerEl, {
                            html: true // Enable HTML rendering in the tooltip
                        });
                    });
            }else{
                // list - category //
                $("#dev_defects_list").removeClass('display-none').addClass('display-block');
                $("#dev_defects_card").removeClass('display-block').addClass('display-none');
                
                if (defects.length === 0) {
                    html = '<div class="row"><div class="col-12 fs-12 text-danger">No defects found.</div></div>';
                    $('#loader-overlay').hide();
                }else{ 
                    html+=`<div class="col-md-12"><div class="card box-shadow mb-2">`;
                    var i=1;
                    var cls = '';
                    var resolve_by_dt = '';
                    var resolve_dt = '';
                    defects.forEach((defect, index) => {
                    const severityBadge = defect.def_sev === 'High' ? 'red-badge' :
                                        defect.def_sev === 'Medium' ? 'orange-badge' : 'green-badge';
                    const iconClass = defect.def_type.toLowerCase() === 'bug' ? 'fa-bug text-danger me-2' : 'fa-bookmark text-success me-2';
                    const randomColor = getRandomColor();
                    const initial = defect.assigner_name.charAt(0).toUpperCase();
                    if(i === defects.length){
                        cls = ''; 
                    }else{
                        cls = 'dashed-border-bottom';
                    }
                    var strikethrough = '';
                    var rd_badge = '';
                    const today = new Date();                    
                    const dateToday = today.getDate().toString().padStart(2, '0') + '-' + 
                     (today.getMonth() + 1).toString().padStart(2, '0') + '-' + 
                     today.getFullYear();
                    const resolveDate = formatDate_only(defect.resolve_by_dt);
                    const d1 = parseDate(resolveDate);
                    const d2 = parseDate(dateToday);
                    if(d1 < d2){ 
                        rd_badge = 'light-danger';
                    }
                    //alert(close_id+"================"+defect.defect_status);
                    if(close_id == defect.defect_status) {
                        strikethrough = 'linethrough';
                        rd_badge = '';
                    }
                    if(defect.resolve_by_dt!== '' && defect.resolve_by_dt!=='NaN-NaN-NaN'){ 
                        resolve_by_dt = formatDate_only(defect.resolve_by_dt);
                        resolve_dt = `<span class="fs-12 float-end teal-green font-600 ${strikethrough}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Resolve By Date"><i class="fa fa-calendar me-1"></i>${resolve_by_dt} </span>`;
                    }else{
                        resolve_by_dt = '';
                        resolve_dt = '';
                    }                   

                    html+= `
                    <div class="${cls} p-1 ${rd_badge} top-radius">
                    <div class="row mt-1">
                        <!--div class="col-1 col-sm-1 text-center fs-12">
                        <i class="fa ${iconClass}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="${defect.def_type}"></i>
                        </div-->
                        <div class="col-1 col-sm-1 text-left fs-12 ms-3 me-3">
                        <i class="fa ${iconClass}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="${defect.def_type}"></i>
                        <span class="badge ${severityBadge} radius-4 fs-10 font-500 me-2 ${strikethrough}">${defect.def_sev}</span>
                                               
                        </div>
                        <div class="col-1 col-sm-1 text-left fs-12 text-info ${strikethrough}">${defect.defect_Code}</div>
                        <div class="col-6 col-sm-6 fs-12 text-justify ${strikethrough}">${defect.defect_desc}</div>
                        <div class="col-1 col-sm-1 fs-12">`;
                        if (close_id === defect.defect_status) {
                            var status_def = defect.def_sta;
                            html+=`<span class="text-danger fs-12 text-uppercase font-600">${status_def}</span>`;
                        }else{
                            html+=`<select class="form-select form-select-sm fs-10 ps-2" id="def_st" onchange="updateDefectStatus(this.value,${defect.defect_id})">
                                    <option selected>Change Status</option>
                                    ${def_sta_without_closing.map(status => `
                                    <option value="${status.defect_status_id}" ${status.defect_status_id === defect.defect_status ? 'selected' : ''}>
                                        ${status.defect_status}
                                    </option>
                                    `).join('')}
                                </select>`;
                        }
                        
                        html+=`</div>
                        <div class="col-1 col-sm-1 fs-12">${resolve_dt}</div>

                        <div class="col-1 col-sm-1 fs-12" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="${defect.assigner_name}">
                        <span class="text-secondary fs-10">Assignee :</span>
                        <!--span class="circle ms-1" style="background-color: ${randomColor}">${initial}</span-->
                        <span class="circle ms-1 float-end">
                            <img class="avatar-img ms-3 black-border round-img" src="/images/${defect.user_photo}" />
                        </span>
                        <!--span class="text-end">${defect.assigner_name}</span-->
                        </div>
                    </div>
                    </div>
                    `;
                    i++;
                    });
                    html+=`</div></div>`;
                    $("#dev_defects_list").html(html);
                    $('#loader-overlay').hide();
                    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-coreui-toggle="tooltip"]'));
                        tooltipTriggerList.forEach(function (tooltipTriggerEl) {
                            new coreui.Tooltip(tooltipTriggerEl, {
                                html: true // Enable HTML rendering in the tooltip
                            });
                        });
                }
//                $("#dev_defects_card").hide();
//                $("#dev_defects_list").show();
            }
        },
        error: function(xhr) {
            console.log('Error:', xhr);
            $('#loader-overlay').hide();
        } 
    });
}
function getProjMgrDefectData(){
    $('#loader-overlay').show();
    var resolve_from_date = $("#resolve_from_date").val();
    var resolve_to_date = $("#resolve_to_date").val();
    $.ajax({
        url: "{{ route('board') }}",
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),'resolve_from_date':resolve_from_date,'resolve_to_date':resolve_to_date},
        success: function(data) {
            $("#pm_defects_data").html('');
            const close_id = data.close_id;
            var defects = data.defectsNotOpen;
            console.log(defects);
            const today = new Date();
            var html='';
            if(defects && defects.length == 0){
                html+=`<div class="card mt-2 mx-2 box-shadow"><div class="card-body text-danger text-center fs-12">No Defect(s) Found.</div></div>`;
                $('#loader-overlay').hide();
            }else{
                defects.forEach(defect => {
                    var strikethrough = '';
                    var rd_badge = '';
                    const dateToday = today.getDate().toString().padStart(2, '0') + '-' + 
                    (today.getMonth() + 1).toString().padStart(2, '0') + '-' + 
                    today.getFullYear();
                    const resolveDate = formatDate_only(defect.resolve_by_dt);
                    const d1 = parseDate(resolveDate);
                    const d2 = parseDate(dateToday);
                    if(d1 < d2){ 
                        rd_badge = 'light-danger';
                    }
                    if(close_id == defect.defect_status) {
                        strikethrough = 'linethrough';
                        rd_badge = '';
                    }
                    
                    const severity_badge = {
                        'High': 'red-badge',
                        'Medium': 'orange-badge',
                        'Low': 'green-badge'
                    }[defect.def_sev];

                    // Priority badge
                    const badge_priority = defect.def_pri === 'Critical' ? 'green-outline-badge' : 'blue-outline-badge';

                    // Status badge
                    const badge_status = {
                        'Open': 'bg-primary',
                        'In Progress': 'bg-secondary',
                        'Resolved': 'bg-info',
                        'Closed': 'green-badge'
                    }[defect.def_sta];

                    html+= `<div class="col-sm-3 col-3 mb-2">
                                <div class="card ${rd_badge} ${strikethrough}" >
                                    <div class="card-body box-shadow ${rd_badge} radius-5">
                                        <h6 class="card-title">
                                            ${
                                                defect.def_type.toLowerCase() === 'bug'
                                                ? `<i class="fa fa-bug me-2 text-danger fs-13" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="${defect.def_type}"></i>`
                                                : `<i class="fa fa-bookmark me-2 text-success fs-13" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="${defect.def_type}"></i>`
                                            }
                                            <span class="col-1 col-sm-1 text-left fs-12 text-info">${defect.defect_Code}</span>
                                            ${
                                                defect.resolve_by_dt && defect.resolve_by_dt !== ''
                                                ? `<span class="fs-12 float-end teal-green font-600 ${strikethrough}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Resolve By Date"><i class="fa fa-calendar me-1"></i>${resolveDate}</span>`
                                                : ''
                                            }
                                        </h6>
                                        <p class="card-text fs-13 text-justify">${defect.defect_desc}</p>
                                    </div>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item ${rd_badge}">
                                            <span class="fs-12 text-secondary">Severity : </span>
                                            <span class="badge ${severity_badge} radius-4 fs-10 font-500 ${strikethrough}">${defect.def_sev}</span>
                                        </li>
                                        <li class="list-group-item ${rd_badge}">
                                            <span class="fs-12 text-secondary">Priority : </span>
                                            <span class="badge ${badge_priority} radius-4 fs-10 font-500 ${strikethrough}">${defect.def_pri}</span>
                                        </li>
                                        <li class="list-group-item ${rd_badge}">
                                            <span class="fs-12 text-secondary">Status : </span>
                                            <span class="badge ${badge_status} radius-4 fs-10 font-500 ${ strikethrough}">${defect.def_sta}</span>
                                        </li>

                                        <li class="list-group-item ${rd_badge}">
                                            <span class="fs-12 text-secondary">Assignee : </span>
                                            <span class="circle ms-1 float-end">
                                                <img class="avatar-img black-border round-img" src="/images/${defect.user_photo}" />
                                            </span>
                                            <span class="text-end fs-12">${defect.assigner_name}</span>
                                        </li>
                                    </ul>

                                    <div class="card-body">
                                        <div class="fs-12">
                                            <span class="fs-12 text-secondary">Developer : </span>
                                            <span class="">${defect.developer_name}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>`;
                    $('#loader-overlay').hide();
                });
            }
            
            $("#pm_defects_data").html(html);
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-coreui-toggle="tooltip"]'));
            tooltipTriggerList.forEach(function (tooltipTriggerEl) {
                new coreui.Tooltip(tooltipTriggerEl, {
                    html: true // Enable HTML rendering in the tooltip
                });
            });
        }
    });
}
function parseDate(dateStr) {
  const [day, month, year] = dateStr.split("-").map(Number);
  return new Date(year, month - 1, day); // Month is 0-based in JavaScript
}
function download_pm_defects(){
    $(".export_spinner").show();
    var resolve_from_date = $("#resolve_from_date").val();
    var resolve_to_date = $("#resolve_to_date").val();
    console.log('Resolve From:', resolve_from_date, 'Resolve To:', resolve_to_date);
    $.ajax({
        url: "{{ route('export.defect_pm.excel') }}",
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),'resolve_from_date':resolve_from_date,'resolve_to_date':resolve_to_date},
        xhrFields: {
            responseType: 'blob' // Important for handling binary response
        },
        success: function(data, status, xhr) {
            // Create a temporary link to trigger download
            const url = window.URL.createObjectURL(data);
            const link = document.createElement('a');
            link.href = url;
            link.download = 'bug_issues.xlsx'; // Match filename from route
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            window.URL.revokeObjectURL(url);
            $(".export_spinner").hide();
        },
        error: function(xhr, status, error) {
            console.error('Export failed:', error, 'Status:', xhr.status, 'Response:', xhr.responseText);
            alert('Failed to export Excel file. Please try again.');
            $(".export_spinner").hide();
        }
    });
}
function updateDefectStatus(currentStatus,defect_id){
    //alert(currentStatus);
    $(".defstatus-spinner").show();
    //var selectedStatus = $('#def_st option:selected').text();
    //alert(selectedStatus);
    $.ajax({
        url: "{{ route('defect.ChangeDefectStatus') }}",
        type: "POST",
        //data: { _token: $('meta[name="csrf-token"]').attr('content'),'currentStatus':currentStatus,'defect_id':defect_id, 'selectedStatus':selectedStatus},
        data: { _token: $('meta[name="csrf-token"]').attr('content'),'currentStatus':currentStatus,'defect_id':defect_id },
        success: function(data) {
            var hidden_viewmode = $("#hidden_viewmode").val();
            if(role_in_session === 'Project Manager' || role_in_session === 'project manager' || role_in_session === 'PROJECT MANAGER'){
                var currentRoute = "{{ Request::route()->getName() }}";                
            }/*else if(role_in_session === 'Developer' || role_in_session === 'developer' || role_in_session === 'DEVELOPER'){
                var currentRoute = "{{ Request::route()->getName() }}";                
            }*/else{
                fetchDefectsByCategory(hidden_viewmode,1);
            }
            $(".defstatus-spinner").hide();
            //window.location.href = '/home';     
        }
    });
}

/*function updateDefectStatus_pm(currentStatus,defect_id,inc_var){
    $(".defstatus-spinner_"+inc_var).show();
    $.ajax({
        url: "{{ route('defect.ChangeDefectStatus') }}",
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),'currentStatus':currentStatus,'defect_id':defect_id },
        success: function(data) {
            var hidden_viewmode = $("#hidden_viewmode").val();            
            //fetchDefectsByCategory(hidden_viewmode,1);      
            resolvedBugs();      
            $(".defstatus-spinner_"+inc_var).hide();     
        }
    });
}*/

function updateDefectStatus_pm(currentStatus,defect_id,inc_var,defect_Code,defect_title,defect_severity,defect_priority,def_resolved_by,event){
    $(".defstatus-spinner_"+inc_var).show();
    var selectedStatusText = $('#def_st option:selected').text().trim();
    if(selectedStatusText === 'Not Resolved' || selectedStatusText === 'not resolved' || selectedStatusText === 'NOT RESOLVED'){
        $("#defect_resolve_by_date").val('');
        $("#defect_not_resolved_reason").val('');
        $(".defstatus-spinner_"+inc_var).hide();
        $('#viewModalNotResolvedDefect').modal('show');
        $(".view_def_code").html('<span class="mod_name text-white radius-4 fs-10 p-1 px-2">'+defect_Code+'</span>');
        $(".view_def_title").html('<span class="mod_name text-white radius-4 fs-10 p-1 px-2">'+defect_title+'</span>');
        $(".view_def_severity").html('<span class="mod_name text-white radius-4 fs-10 p-1 px-2">'+defect_severity+'</span>');
        $(".view_def_priority").html('<span class="mod_name text-white radius-4 fs-10 p-1 px-2">'+defect_priority+'</span>');
        $(".view_def_res_by").html('<span class="mod_name text-white radius-4 fs-10 p-1 px-2">'+def_resolved_by+'</span>');
        $("#hidd_defect_id").val(defect_id);
        $("#hidd_current_status").val(currentStatus);
        //event.preventDefault(); 
    }else{
        $.ajax({
            url: "{{ route('defect.ChangeDefectStatus') }}",
            type: "POST",
            data: { _token: $('meta[name="csrf-token"]').attr('content'),'currentStatus':currentStatus,'defect_id':defect_id },
            success: function(data) {
                var hidden_viewmode = $("#hidden_viewmode").val();            
                //fetchDefectsByCategory(hidden_viewmode,1);      
                resolvedBugs();      
                $(".defstatus-spinner_"+inc_var).hide();     
            }
        });
    }    
}
$("#NotresolvedDefectForm").on('submit', function(event) {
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
            $('#viewModalNotResolvedDefect').modal('hide');
            resolvedBugs(); 
            //window.location.href = '/notifications';
        },
        error: function(response) {
            let errors = response.responseJSON.errors;
            if(errors.defect_resolve_by_date){
                $('#DefResolveByDtError').text(errors.defect_resolve_by_date[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#DefResolveByDtError').html('');
            }  
            if(errors.defect_not_resolved_reason){
                $('#DefReasonError').text(errors.defect_not_resolved_reason[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#DefReasonError').html('');
                $(".savebtn").removeAttr('disabled');
            }     
        }
    });
});
$(document).on('click', '.testcase_import_view', function(event) {
    event.preventDefault(); 
    $('#viewTCImportModal').modal('show');
});
$('#TcImportForm').on('submit', function(event) {
    event.preventDefault(); 
    let form = $(this)[0]; // Get the form element
    let formData = new FormData(form);
    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    //$('.savebtn').attr('disabled', 'disabled');

    $.ajax({
        url: form.action,
        method: form.method,
        data: formData,
        processData: false, // Prevent jQuery from automatically transforming the data into a query string
        contentType: false, // Set content type to false to let jQuery set it correctly
        success: function(response) {
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            let html = '';
            if (response.errors && response.errors.importTC) {
                html += '<div class="alert alert-danger">' + response.errors.importTC.join('<br>') + '</div>';
            }
            if (response.message) {
                html += '<div class="alert alert-success">' + response.message + '</div>';
            }
            $('#TCImportError').html(html);
            if (response.redirect && (!response.errors || response.status === 'partial')) {
                setTimeout(() => {
                    window.location.href = response.redirect;
                }, 2000); // Delay redirect to show messages
            }
            //window.location.href = '/testcase/testcases';
        },
        /*error: function(response) {
            let errors = response.responseJSON.errors;
            if(errors.importTC){
                $('#TCImportError').text(errors.importTC[0]);
                //$(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#TCImportError').html('');
            }
        }*/
       error: function(response) {
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            let errors = response.responseJSON?.errors?.importTC || ['An unexpected error occurred'];
            $('#TCImportError').html('<div class="alert alert-danger mt-2">' + errors.join('<br>') + '</div>');
        }
    });
});
function downloadTestcases(){
    $(".export_spinner_tc").show();
    $.ajax({
        url: "{{ route('export.tesecase_excel.excel') }}",
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content') },
        xhrFields: {
            responseType: 'blob' // Important for handling binary response
        },
        success: function(data, status, xhr) {
            // Create a temporary link to trigger download
            const url = window.URL.createObjectURL(data);
            const link = document.createElement('a');
            link.href = url;
            link.download = 'testcases.xlsx'; // Match filename from route
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            window.URL.revokeObjectURL(url);
            $(".export_spinner_tc").hide();
        },
        error: function(xhr, status, error) {
            console.error('Export failed:', error, 'Status:', xhr.status, 'Response:', xhr.responseText);
            alert('Failed to export Excel file. Please try again.');
            $(".export_spinner_tc").hide();
        }
    });
}
// Toggle sidebar on button click
$('#right-sidebar-toggler').on('click', function() {
    $('#right-sidebar').toggleClass('hidden').fadeIn(300);
});

// Optional: Close sidebar when clicking outside (enhances UX)
$(document).on('click', function(event) {
    if (!$(event.target).closest('#right-sidebar, #right-sidebar-toggler').length) {
        $('#right-sidebar').addClass('hidden').fadeOut(300);
    }
});

function UsersOnline(){  
    $.ajax({
        url: "{{ route('dashboard') }}",
        type: "GET",
        data: { _token: $('meta[name="csrf-token"]').attr('content') },
        success: function(data) {
            var online_users = data.online_users;
            var html = '';
            $("#online_users").html('');
            online_users.forEach(o_users => {
                let userPhoto = `{{ asset('images/') }}/${o_users.user_photo}`;
                html+=`            
                    <div class="row mb-3 mt-3 mx-2">
                        <div class="col-3 col-sm-3">
                            <div class="avatar avatar-md">
                                <img class="avatar-img" src="${userPhoto}" alt="User Photo">
                                <span class="avatar-status bg-success"></span>
                            </div>
                        </div>
                        <div class="col-9 col-sm-9">
                            <span class="text-white fs-12">${o_users.name }</span><br/>
                            <span class="text-secondary fs-12 font-600">(${ o_users.role.role_name })</span>
                        </div>
                    </div>`;
            });
            $("#online_users").html(html);
        }
    });
}
function generateReport_testcases(){
    $(".report_spinner").removeClass('display-none').addClass('display-flex');
    var keyword = $("#keyword").val();
    var testcase_number = $("#testcase_number").val();
    var testcase_category = $("#testcase_category").val();
    var testcase_priority = $("#testcase_priority").val();
    var testcase_status = $("#testcase_status").val();
    var created_date_from = $("#created_date_from").val();
    var created_date_to = $("#created_date_to").val();

    $('.gen_rep').attr('disabled', 'disabled');

    $.ajax({
        url: "{{ route('report.testcase_report') }}",
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),'keyword':keyword,'testcase_number':testcase_number,'testcase_category':testcase_category,'testcase_priority':testcase_priority,'testcase_status':testcase_status,created_date_from: created_date_from,created_date_to: created_date_to },
        success: function(data) {
            var html = '';
            var result = data.reportData;
            if (result && result.length > 0) {
                data.reportData.forEach((item, index) => {
                    // Main row
                    let tcaseStatustxtClr = '';
                    switch (item.testcase_status) {
                        case 'New':
                            tcaseStatustxtClr = 'text-primary';
                            break;
                        case 'Attempted':
                            tcaseStatustxtClr = 'text-warning';
                            break;
                        case 'Closed':
                            tcaseStatustxtClr = 'text-danger';
                            break;
                    }

                    html+= `<tr id="tc_row_rep_${index}">
                        <td class="text-center fs-12 tgl_btn">
                            <span class="toggle-btn" data-toggle="extra-${index}">+</span>
                        </td>
                        <td class="text-center fs-12">${item.project_name || ''}</td>
                        <td class="text-center fs-12">${item.module_name || ''}</td>
                        <td class="text-center fs-12">${item.testcase_number || ''}</td>
                        <td class="text-center fs-12">${item.test_case_title || ''}</td>
                        <td class="text-center fs-12">${item.testcase_version || ''}</td>
                        <td class="text-center fs-12">${item.tc_category || ''}</td>
                        <td class="text-center fs-12">${item.tcase_priority || ''}</td>
                        <td class="text-center fs-12 text-uppercase font-600 ${tcaseStatustxtClr}">${item.testcase_status || ''}</td>
                    </tr>`;

                    html+=`<tr class="extra-info" id="extra-${index}" style="display: none;">
                                <td colspan="9" class="text-center fs-12">
                                    <strong>Expected Execution Date:</strong>${item.expected_execution_date ? new Date(item.expected_execution_date).toLocaleDateString('en-GB') : ''}<br>
                                    <strong>Pre-Condition:</strong> ${item.testcase_pre_condition || ''}<br>
                                    <strong>Steps & Data:</strong> ${item.testcase_steps_and_data || ''}<br>
                                    <strong>Post-Condition:</strong> ${item.testcase_post_condition || ''}<br>
                                    <strong>Expected Result:</strong> ${item.testcase_expected_result || ''}<br>
                                    <strong>Actual Result:</strong> ${item.testcase_actual_result || ''}
                                </td>
                            </tr>`;
                });
                // Add toggle functionality
                $(".export_rep").removeClass('display-none').addClass('display-block');
            }else{
                html+='<tr class="text-center fs-12"><td colspan="9" class="text-danger">No Data Found</td></tr>';
                $(".export_rep").removeClass('display-block').addClass('display-none');
            }
            $('#tcase_report_data').html(html);
            
            /* document.querySelectorAll('.toggle-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const toggleId = this.getAttribute('data-toggle');
                    const extraRow = document.getElementById(toggleId);
                    const isExpanded = extraRow.style.display === 'table-row';

                    var tc_tr_toggleId = $(this).data('toggle');
                    var tc_tr_extraRow = $('#' + tc_tr_toggleId);
                    const tc_tr_row = $("#tc_row_rep_"+tc_tr_toggleId);                    
                    var tc_split_id = tc_tr_toggleId.split("-");
                    var tc_split_id_one = tc_split_id[1];

                    if (isExpanded) {
                        extraRow.style.display = 'none';
                        this.textContent = '+';
                        $("#"+tc_tr_toggleId).removeClass('expanded_rep_tr_border');
			            $("#tc_row_rep_"+tc_split_id_one).removeClass('rep_tr_border');
                    } else {
                        extraRow.style.display = 'table-row';
                        this.textContent = '−';
                        $("#"+tc_tr_toggleId).addClass('expanded_rep_tr_border');
			            $("#tc_row_rep_"+tc_split_id_one).addClass('rep_tr_border');
                    }
                });
            }); */
            initTableSorting();
            document.querySelectorAll('.toggle-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const $this = $(this);
                    const toggleId = this.getAttribute('data-toggle');
                    const extraRow = document.getElementById(toggleId);
                    const isExpanded = extraRow.style.display === 'table-row';

                    var tc_tr_toggleId = $(this).data('toggle');
                    var tc_tr_extraRow = $('#' + tc_tr_toggleId);
                    const tc_tr_row = $("#tc_row_rep_"+tc_tr_toggleId);                    
                    var tc_split_id = tc_tr_toggleId.split("-");
                    var tc_split_id_one = tc_split_id[1];

                    if (isExpanded) {
                        extraRow.style.display = 'none';
                        this.textContent = '+';
                        $("#"+tc_tr_toggleId).removeClass('expanded_rep_tr_border');
			            $("#tc_row_rep_"+tc_split_id_one).removeClass('rep_tr_border');
                    } else {
                        extraRow.style.display = 'table-row';
                        this.textContent = '−';
                        $("#"+tc_tr_toggleId).addClass('expanded_rep_tr_border');
			            $("#tc_row_rep_"+tc_split_id_one).addClass('rep_tr_border');
                    }
                });
                //initTableSorting();
            });
            $(".gen_rep").removeAttr('disabled');
            $('#pagination-links').html(data.pagination);
            $(".report_spinner").removeClass('display-flex').addClass('display-none');
            if (result !== '') {
                $('.reportCount').html('Search Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.reportCount + '</span>');
            } else {
                $('.reportCount').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.reportCount + '</span>');
            }
        }
    });
}
function initTableSorting() {
    const $table = $('table.border');
//    const $headers = $table.find('thead th[data-sort]').not(':first'); // Exclude the toggle column
    const $headers = $table.find('thead th[data-sort]');
    let currentSortCol = -1;
    let currentSortDir = 'asc';

    $headers.each(function() {
        const $th = $(this);
        const $sortIcons = $th.find('.sort-icons');

        $th.on('click', function() {
            const colIndex = $headers.index($th);
            let dir = currentSortCol === colIndex && currentSortDir === 'asc' ? 'desc' : 'asc';

            // Update arrow visibility
            $headers.each(function() {
                $(this).find('.sort-asc, .sort-desc').removeClass('active');
            });
            $th.find(dir === 'asc' ? '.sort-asc' : '.sort-desc').addClass('active');

            currentSortCol = colIndex;
            currentSortDir = dir;

            // Sort the table
            sortTable(colIndex, dir, $table);
            console.log(`Sorting column ${colIndex + 1} (${$th.data('sort')}) in ${dir} order`);
        });
    });

    // Set initial sort if needed (optional)
    if (currentSortCol === -1) {
        $headers.eq(0).trigger('click'); // Default sort by Project
    }
}

function sortTable(colIndex, dir, $table) {
    const $tbody = $('#tcase_report_data');
    const rows = $tbody.find('tr').get(); // Include both main and extra rows

    rows.sort(function(a, b) {
        const $a = $(a);
        const $b = $(b);
        const isExtraA = $a.hasClass('extra-info');
        const isExtraB = $b.hasClass('extra-info');
        let valA, valB;
        // If both are extra rows or main rows, sort based on the main row's data
        if (isExtraA && isExtraB) {
            const mainAId = $a.attr('id').split('-')[1];
            const mainBId = $b.attr('id').split('-')[1];
            const $mainA = $('#tc_row_rep_' + mainAId);
            const $mainB = $('#tc_row_rep_' + mainBId);
            valA = $mainA.find('td').eq(colIndex + 1).text().trim();
            valB = $mainB.find('td').eq(colIndex + 1).text().trim();
            //return valA.localeCompare(valB, undefined, { numeric: true, sensitivity: 'base' }) * (dir === 'asc' ? 1 : -1);
        } else if (!isExtraA && !isExtraB) {
            valA = $a.find('td').eq(colIndex + 1).text().trim();
            valB = $b.find('td').eq(colIndex + 1).text().trim();
            //return valA.localeCompare(valB, undefined, { numeric: true, sensitivity: 'base' }) * (dir === 'asc' ? 1 : -1);
        } else {
            // Keep extra rows with their main rows
            const mainAId = isExtraA ? $a.attr('id').split('-')[1] : $a.attr('id').split('_')[3];
            const mainBId = isExtraB ? $b.attr('id').split('-')[1] : $b.attr('id').split('_')[3];
            return (parseInt(mainAId) - parseInt(mainBId)) * (dir === 'asc' ? 1 : -1);
        }
        console.log(`Comparing: ${valA} vs ${valB} for column ${colIndex + 1}`);
        return valA.localeCompare(valB, undefined, { numeric: true, sensitivity: 'base' }) * (dir === 'asc' ? 1 : -1);
    });

    // Reappend sorted rows
    $tbody.empty();
    $.each(rows, function(index, row) {
        $tbody.append(row);
    });
}
/*$('.toggle-btn').on('click', function() { 
    var toggleId = $(this).data('toggle');
    var extraRow = $('#' + toggleId);
    var isExpanded = extraRow.is(':visible');

    if (isExpanded) {
        extraRow.hide();
        $(this).text('+');
    } else {
        extraRow.show();
        $(this).text('−');
    }
});*/
$('.toggle-btn').on('click', function() { 
    initTableSorting();
    var toggleId = $(this).data('toggle');
    var extraRow = $('#' + toggleId);
    var isExpanded = extraRow.is(':visible');
    var tc_tr_row = $("#tc_row_rep_"+toggleId);
    var tc_split_id = toggleId.split("-");
    var tc_split_id_one = tc_split_id[1];
    if (isExpanded) {
        extraRow.hide();
        $(this).text('+');
        $("#"+toggleId).removeClass('expanded_rep_tr_border');
		$("#tc_row_rep_"+tc_split_id_one).removeClass('rep_tr_border');
    } else {
        extraRow.show();
        $(this).text('−');
        $("#"+toggleId).addClass('expanded_rep_tr_border');
		$("#tc_row_rep_"+tc_split_id_one).addClass('rep_tr_border');
    }
});
function exportReport_testcases(){
    $(".report_spinner").removeClass('display-none').addClass('display-flex');
    
    var keyword = $("#keyword").val();
    var testcase_number = $("#testcase_number").val();
    var testcase_category = $("#testcase_category").val();
    var testcase_priority = $("#testcase_priority").val();
    var testcase_status = $("#testcase_status").val();
    var created_date_from = $("#created_date_from").val();
    var created_date_to = $("#created_date_to").val();
    console.log('Export Parameters:', {
        keyword: keyword,
        testcase_number: testcase_number,
        testcase_category: testcase_category,
        testcase_priority: testcase_priority,
        testcase_status: testcase_status,
        created_date_from: created_date_from,
        created_date_to: created_date_to
    });
    $.ajax({
        url: "{{ route('export.export_tc.excel') }}",
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),'keyword':keyword,'testcase_number':testcase_number,'testcase_category':testcase_category,'testcase_priority':testcase_priority,'testcase_status':testcase_status,created_date_from: created_date_from,created_date_to: created_date_to },
        xhrFields: {
            responseType: 'blob' // Important for handling binary response
        },
        success: function(data, status, xhr) {
            // Generate timestamp in d-m-Y_H-i-s format
            const now = new Date();
            const pad = (n) => n.toString().padStart(2, '0');
            const timestamp = 
                pad(now.getDate()) + '-' + 
                pad(now.getMonth() + 1) + '-' + 
                now.getFullYear() + '_' + 
                pad(now.getHours()) + '-' + 
                pad(now.getMinutes()) + '-' + 
                pad(now.getSeconds());

            // Create a temporary link to trigger download
            const url = window.URL.createObjectURL(data);
            const link = document.createElement('a');
            link.href = url;
            link.download = `testcase_export_${timestamp}.xlsx`; // Match filename from route
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            window.URL.revokeObjectURL(url);
            //$(".report_spinner").hide();
            $(".report_spinner").removeClass('display-flex').addClass('display-none');
        },
        error: function(xhr, status, error) {
            console.error('Export failed:', error, 'Status:', xhr.status, 'Response:', xhr.responseText);
            alert('Failed to export Excel file. Please try again.');
            //$(".report_spinner").hide();
            $(".report_spinner").removeClass('display-flex').addClass('display-none');
        }
    });
}

$('.toggle-btn-execution').on('click', function() {
    initTableSorting_execution();
    var groupId = $(this).data('toggle');
    var headerRow = $('#extra-header-' + groupId.split('-')[1]);
    var dataRow = $('#extra-data-' + groupId.split('-')[1]);   
    var exe_tr_row = $("#exe_row_rep_"+groupId);
    var exe_split_id = groupId.split("-");
    var exe_split_id_one = exe_split_id[1];
    if (headerRow.is(':visible') && dataRow.is(':visible')) {
        headerRow.hide();
        dataRow.hide();
        $(this).text('+');
        $("#"+groupId).removeClass('expanded_rep_tr_border');
		$("#exe_row_rep_"+exe_split_id_one).removeClass('rep_tr_border');
        $("#"+groupId).removeClass('expanded_rep_tr_border');
		$("#extra-header-"+exe_split_id_one).removeClass('rep_tr_border');
        $("#"+groupId).removeClass('expanded_rep_tr_border');
		$("#extra-data-"+exe_split_id_one).removeClass('rep_tr_border');
    } else {
        headerRow.show();
        dataRow.show();
        $(this).text('-');
        $("#"+groupId).addClass('expanded_rep_tr_border');
		$("#exe_row_rep_"+exe_split_id_one).addClass('rep_tr_border');
        $("#"+groupId).addClass('rep_tr_border');
		$("#extra-header-"+exe_split_id_one).addClass('expanded_rep_tr_border');
        $("#"+groupId).addClass('rep_tr_border');
		$("#extra-data-"+exe_split_id_one).addClass('expanded_rep_tr_border');
    }
});

function generateReport_executions(){
    $(".report_spinner_exec").removeClass('display-none').addClass('display-flex');
    var execution_status = $("#execution_status").val();
    var exe_created_date_from = $("#exe_created_date_from").val();
    var exe_created_date_to = $("#exe_created_date_to").val();

    $('.gen_rep_exec').attr('disabled', 'disabled');

    $.ajax({
        url: "{{ route('report.execution_report') }}",
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),'execution_status':execution_status,exe_created_date_from: exe_created_date_from,exe_created_date_to: exe_created_date_to },
        success: function(data) {
            var html = '';
            var result = data.exe_reportData;
            if (result && result.length > 0) {
                result.forEach((data,index) => {
                    let created_on = data.created_on ? formatDate(new Date(data.created_on)) : '-';
                    html+=`<tr id="exe_row_rep_${index}">
                        <td class="text-center fs-12 tgl_btn1">
                            <span class="toggle-btn-execution" data-toggle="extra-${index}">+</span>
                        </td>
                        <td class="text-center fs-11">${data.project_name || ''}</td>
                        <td class="text-center fs-11">${data.module_name || ''}</td>

                        <td class="text-center fs-11">${data.testcase_number || ''}</td>
                        <td class="text-center fs-11">${data.test_case_title || ''}</td>
                        <td class="text-center fs-11">${data.testcase_status || ''}</td>
                        <td class="text-center fs-11 text-uppercase text-white ${data.execution_status.toLowerCase() === 'pass' ? 'bg-success' : 'bg-danger'}">${data.execution_status || ''}</td>
                        <td class="text-center fs-11">${data.execution_done_by || ''}</td>
                        <td class="text-center fs-11">${created_on}</td>
                    </tr>
                    <tr class="extra-info" id="extra-header-${index}" style="display: none;">                                          
                        <th class="rep_exp_header text-uppercase text-white text-center fs-10">Version</th>
                        <th class="rep_exp_header text-uppercase text-white text-center fs-10">Category</th>
                        <th class="rep_exp_header text-uppercase text-white text-center fs-10">Priority</th>
                        <th class="rep_exp_header text-uppercase text-white text-center fs-10">Expected Exe. Dt</th>
                        <th class="rep_exp_header text-uppercase text-white text-center fs-10">Pre-Condition</th>
                        <th class="rep_exp_header text-uppercase text-white text-center fs-10">Post-Condition</th>
                        <th class="rep_exp_header text-uppercase text-white text-center fs-10">Exe. Steps & Data</th>
                        <th class="rep_exp_header text-uppercase text-white text-center fs-10">Expected Result</th>
                        <th class="rep_exp_header text-uppercase text-white text-center fs-10">Actual Result</th>                    
                    </tr>
                    <tr class="extra-info" id="extra-data-${index}" style="display: none;">
                        <td class="text-center fs-11">${data.testcase_version || ''}</td>
                        <td class="text-center fs-11">${data.tc_category }</td>
                        <td class="text-center fs-11">${data.tcase_priority }</td>
                        <td class="text-center fs-11">${data.expected_execution_date ? new Date(data.expected_execution_date).toLocaleDateString('en-GB') : ''}</td>
                        <td class="text-center fs-11">${data.testcase_pre_condition }</td>
                        <td class="text-center fs-11">${data.testcase_post_condition }</td>
                        <td class="text-center fs-11">${data.testcase_steps_and_data || ''}</td>
                        <td class="text-center fs-11">${data.testcase_expected_result }</td>
                        <td class="text-center fs-11">${data.testcase_actual_result }</td>
                    </tr>`;
                });
                $(".export_rep_exec").removeClass('display-none').addClass('display-block');
            }else{
                html+='<tr class="text-center fs-12"><td colspan="9" class="text-danger">No Data Found</td></tr>';
                $(".export_rep_exec").removeClass('display-block').addClass('display-none');
            }
            $('#execution_report_data').html(html);
            

            // Toggle functionality for both header and data rows
            /*document.querySelectorAll('.toggle-btn-execution').forEach(btn => {
                btn.addEventListener('click', function() {
                    const index = this.getAttribute('data-toggle').split('-')[1];
                    const headerRow = document.getElementById(`extra-header-${index}`);
                    const dataRow = document.getElementById(`extra-data-${index}`);
                    const isExpanded = headerRow.style.display === 'table-row';

                    headerRow.style.display = isExpanded ? 'none' : 'table-row';
                    dataRow.style.display = isExpanded ? 'none' : 'table-row';
                    this.textContent = isExpanded ? '+' : '−';

                    var exe_tr_toggleId = $(this).data('toggle');
                    var exe_tr_extraRow = $('#' + exe_tr_toggleId);
                    const tr_row = $("#exe_row_rep_"+exe_tr_toggleId);                    
                    //var exe_split_id = exe_tr_toggleId.split("-");                    
                    //var exe_split_id_one = exe_split_id[1];


                    var exe_split_id =  exe_tr_toggleId.split('-').pop();
                    console.log("exe_split_id :: "+exe_split_id);
                    var exe_split_id_one = exe_split_id;

                    console.log("exe_split_id :: "+exe_split_id);


                    if (isExpanded) {
                        headerRow.style.display = 'none';
                        this.textContent = '+';
                        $("#"+exe_tr_toggleId).removeClass('expanded_rep_tr_border');
                        $("#exe_row_rep_"+exe_split_id_one).removeClass('rep_tr_border');
                        $("#extra-data-"+exe_split_id).removeClass('expanded_rep_tr_border');
                        $("#extra-header-"+exe_split_id).removeClass('expanded_rep_tr_border');                 
                    } else {
                        headerRow.style.display = 'table-row';
                        this.textContent = '−';
                        $("#"+exe_tr_toggleId).addClass('expanded_rep_tr_border');
                        $("#exe_row_rep_"+exe_split_id_one).addClass('rep_tr_border');
                        $("#extra-data-"+exe_split_id).addClass('expanded_rep_tr_border');
                        $("#extra-header-"+exe_split_id).addClass('expanded_rep_tr_border');
                    }
                });
            });*/
            initTableSorting_execution();
            document.querySelectorAll('.toggle-btn-execution').forEach(btn => {
                btn.addEventListener('click', function() {
                    //const index = this.getAttribute('data-toggle');
                    const index = this.getAttribute('data-toggle').split('-')[1];
                    const headerRow = document.getElementById(`extra-header-${index}`);
                    const dataRow = document.getElementById(`extra-data-${index}`);
                    const isExpanded = headerRow.style.display === 'table-row';

                    headerRow.style.display = isExpanded ? 'none' : 'table-row';
                    dataRow.style.display = isExpanded ? 'none' : 'table-row';
                    this.textContent = isExpanded ? '+' : '−';

                    if (isExpanded) {
                        headerRow.style.display = 'none';
                        this.textContent = '+';
                        $(`#extra-header-${index}`).removeClass('expanded_rep_tr_border');
                        $(`#extra-data-${index}`).removeClass('expanded_rep_tr_border');
                        $(`#exe_row_rep_${index}`).removeClass('rep_tr_border');
                    } else {
                        headerRow.style.display = 'table-row';
                        this.textContent = '−';
                        $(`#extra-header-${index}`).addClass('expanded_rep_tr_border');
                        $(`#extra-data-${index}`).addClass('expanded_rep_tr_border');
                        $(`#exe_row_rep_${index}`).addClass('rep_tr_border');
                    }
                });
            });
            $(".gen_rep_exec").removeAttr('disabled');
            $('#pagination-links').html(data.pagination);
            $(".report_spinner_exec").removeClass('display-flex').addClass('display-none');
            if (result !== '') {
                $('.exe_reportCount').html('Search Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.exe_reportCount + '</span>');
            } else {
                $('.exe_reportCount').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.exe_reportCount + '</span>');
            }
        }
    });
}
function initTableSorting_execution() {
    const $table = $('table.border');
    //const $headers = $table.find('thead th[data-sort]').not(':first'); // Exclude the toggle column
    const $headers = $table.find('thead th[data-sort]');
    let currentSortCol = -1;
    let currentSortDir = 'asc';

    $headers.each(function(index) {
        const $th = $(this);
        const $sortIcons = $th.find('.sort-icons');

        $th.on('click', function() {
            const colIndex = $headers.index(this);
            let dir = currentSortCol === colIndex && currentSortDir === 'asc' ? 'desc' : 'asc';

            // Update arrow visibility
            $headers.each(function() {
                $(this).find('.sort-asc, .sort-desc').removeClass('active');
            });
            $th.find(dir === 'asc' ? '.sort-asc' : '.sort-desc').addClass('active');

            currentSortCol = colIndex;
            currentSortDir = dir;

            // Sort the table
            sortTable_execution(colIndex, dir, $table);
        });
    });

    // Set initial sort if needed (optional)
    if (currentSortCol === -1) {
        $headers.eq(0).trigger('click'); // Default sort by Project
    }
}
function sortTable_execution(colIndex, dir, $table) {
    const $tbody = $('#execution_report_data');
    const rows = $tbody.find('tr').get(); // Include main, header, and data rows
    const rowGroups = [];

    // Group rows by main row index
    let currentGroup = [];
    rows.forEach(row => {
        const $row = $(row);
        if ($row.attr('id') && $row.attr('id').startsWith('exe_row_rep_')) {
            if (currentGroup.length > 0) rowGroups.push(currentGroup);
            currentGroup = [$row];
        } else if ($row.hasClass('extra-info')) {
            currentGroup.push($row);
        }
    });
    if (currentGroup.length > 0) rowGroups.push(currentGroup);

    // Sort the groups based on the main row's column
    rowGroups.sort(function(a, b) {
        const $mainA = a[0];
        const $mainB = b[0];
        const valA = $mainA.find('td').eq(colIndex + 1).text().trim(); // +1 for toggle column
        const valB = $mainB.find('td').eq(colIndex + 1).text().trim();
        return valA.localeCompare(valB, undefined, { numeric: true, sensitivity: 'base' }) * (dir === 'asc' ? 1 : -1);
    });

    // Flatten and reappend sorted rows
    $tbody.empty();
    rowGroups.forEach(group => {
        group.forEach(row => $tbody.append(row));
    });
}
function exportReport_executions(){
    $(".report_spinner_exec").removeClass('display-none').addClass('display-flex');
    var execution_status = $("#execution_status").val();
    var exe_created_date_from = $("#exe_created_date_from").val();
    var exe_created_date_to = $("#exe_created_date_to").val();

    console.log('Export Parameters:', {
        execution_status: execution_status,
        exe_created_date_from: exe_created_date_from,
        exe_created_date_to: exe_created_date_to
    });

    $('.gen_rep_exec').attr('disabled', 'disabled');
    $.ajax({
        url: "{{ route('export.export_exe.excel') }}",
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),'execution_status':execution_status,exe_created_date_from: exe_created_date_from,exe_created_date_to: exe_created_date_to },
        xhrFields: {
            responseType: 'blob' // Important for handling binary response
        },
        success: function(data, status, xhr) {
            // Generate timestamp in d-m-Y_H-i-s format
            const now = new Date();
            const pad = (n) => n.toString().padStart(2, '0');
            const timestamp = 
                pad(now.getDate()) + '-' + 
                pad(now.getMonth() + 1) + '-' + 
                now.getFullYear() + '_' + 
                pad(now.getHours()) + '-' + 
                pad(now.getMinutes()) + '-' + 
                pad(now.getSeconds());

            const url = window.URL.createObjectURL(data);
            const link = document.createElement('a');
            link.href = url;
            link.download = `execution_export_${timestamp}.xlsx`; // Match filename from route
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            window.URL.revokeObjectURL(url);
            $(".gen_rep_exec").removeAttr('disabled');
            $(".report_spinner_exec").removeClass('display-flex').addClass('display-none');
        },
        error: function(xhr, status, error) {
            console.error('Export failed:', error, 'Status:', xhr.status, 'Response:', xhr.responseText);
            alert('Failed to export Excel file. Please try again.');
            $(".gen_rep_exec").removeAttr('disabled');
            $(".report_spinner_exec").removeClass('display-flex').addClass('display-none');
        }
    });
}

/*$('.toggle-btn-defects').on('click', function() { 
    var toggleId = $(this).data('toggle');
    var extraRow = $('#' + toggleId);
    var isExpanded = extraRow.is(':visible');

    if (isExpanded) {
        extraRow.hide();
        $(this).text('+');
    } else {
        extraRow.show();
        $(this).text('−');
    }
});*/

$('.toggle-btn-defects').on('click', function() { 
    initTableSorting_defect();
    var toggleId = $(this).data('toggle');
    var extraRow = $('#' + toggleId);
    var isExpanded = extraRow.is(':visible');

    var def_tr_row = $("#row_rep_"+toggleId);
    var def_split_id = toggleId.split("-");
    var def_split_id_one = def_split_id[1];

    if (isExpanded) {
        extraRow.hide();
        $(this).text('+');
        $("#"+toggleId).removeClass('expanded_rep_tr_border');
		$("#row_rep_"+def_split_id_one).removeClass('rep_tr_border');
    } else {
        extraRow.show();
        $(this).text('−');
        $("#"+toggleId).addClass('expanded_rep_tr_border');
		$("#row_rep_"+def_split_id_one).addClass('rep_tr_border');
    }
});

function generateReport_defects(){
    $(".report_spinner_defect").removeClass('display-none').addClass('display-flex');
    var keyword = $("#keyword").val();
    var testcase_number = $("#testcase_number").val();
    var defect_priority = $("#defect_priority").val();
    var defect_severity = $("#defect_severity").val();
    var defect_status = $("#defect_status").val();
    var defect_type = $("#defect_type").val();
    var defect_created_date_from = $("#defect_created_date_from").val();
    var defect_created_date_to = $("#defect_created_date_to").val();

    $('.gen_rep_def').attr('disabled', 'disabled');

    $.ajax({
        url: "{{ route('report.defect_report') }}",
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),'keyword':keyword,'testcase_number':testcase_number,'defect_priority':defect_priority,'defect_severity':defect_severity,'defect_status':defect_status,'defect_type':defect_type,defect_created_date_from: defect_created_date_from,defect_created_date_to: defect_created_date_to },
        success: function(data) {
            var html = '';
            var result = data.Defect_reportData;
            if (result && result.length > 0) {
                data.Defect_reportData.forEach((item, def_index) => {
                    let defectStatustxtClr = '';
                    switch (item.defect_status) {
                        case 'Open':
                            defectStatustxtClr = 'text-primary';
                            break;
                        case 'In Progress':
                            defectStatustxtClr = 'text-warning';
                            break;
                        case 'Resolved':
                            defectStatustxtClr = 'text-success';
                            break;
                        case 'Closed':
                            defectStatustxtClr = 'text-danger';
                            break;
                        case 'Not resolved':
                        defectStatustxtClr = 'text-secondary';
                        break;
                    }
                    html+=`<tr id="row_rep_${def_index}">
                                <td class="text-center fs-12 tgl_btn2">
                                    <span class="toggle-btn-defects" data-toggle="extra-${def_index}">+</span>
                                </td>
                                <td class="text-center fs-12">${item.project_name || ''}</td>
                                <td class="text-center fs-12">${item.module_name || ''}</td>
                                <td class="text-center fs-12">${item.testcase_number || ''}</td>
                                <td class="text-center fs-12">${item.test_case_title || ''}</td>
                                <td class="text-center fs-12">${item.defect_Code || ''}</td>
                                <td class="text-center fs-12">${item.defect_title || ''}</td>
                                <td class="text-center fs-12">${item.defect_severity || ''}</td>
                                <td class="text-center fs-12">${item.defect_priority || ''}</td>
                                <td class="text-center fs-12 text-uppercase font-600 ${defectStatustxtClr}">${item.defect_status || ''}</td>
                                <td class="text-center fs-12">${item.defect_type || ''}</td>
                            </tr>`;
                    html+=`<tr class="extra-info" id="extra-${def_index}" style="display: none;">
                                <td colspan="11" class="text-center fs-12">
                                    <strong>Testcase Description:</strong>${item.test_case_desc || ''}<br>
                                    <strong>Testcase Category:</strong>${item.tc_category || ''}<br>
                                    <strong>Testcase Priority:</strong>${item.tcase_priority || ''}<br>
                                    <strong>Testcase Status:</strong>${item.testcase_status || ''}<br>
                                    <strong>Testcase Version:</strong>${item.testcase_version || ''}<br>
                                    <strong>Expected Execution Date:</strong> ${item.expected_execution_date ? new Date(item.expected_execution_date).toLocaleDateString('en-GB') : ''}<br>
                                    <strong>Pre-Condition:</strong>${item.testcase_pre_condition || ''}<br>
                                    <strong>Steps & Data:</strong>${item.testcase_steps_and_data || ''}<br>
                                    <strong>Post-Condition:</strong>${item.testcase_post_condition || ''}<br>
                                    <strong>Expected Result:</strong>${item.testcase_expected_result || ''}<br>
                                    <strong>Actual Result:</strong>${item.testcase_actual_result || ''}<br>
                                    <strong>Execution Status:</strong>${item.execution_status || ''}<br>
                                    <strong>Defect Description:</strong>${item.defect_desc || ''}<br><strong>Defect Reviewed or not ?:</strong> ${item.reviewed===1 ? 'Yes' : 'No' }<br>
                                    <strong>Defect Resolve By Date:</strong>${item.resolve_by_dt ? new Date(item.resolve_by_dt).toLocaleDateString('en-GB') : ''}<br>
                                </td>
                    </tr>`;    
                });
                // Add toggle functionality
                $(".export_rep_def").removeClass('display-none').addClass('display-block');
            }else{
                html+='<tr class="text-center fs-12"><td colspan="11" class="text-danger">No Data Found</td></tr>';
                $(".export_rep_def").removeClass('display-block').addClass('display-none');
            }
            $('#defect_report_data').html(html);
            
            /*document.querySelectorAll('.toggle-btn-defects').forEach(btn => {
                btn.addEventListener('click', function() {
                    const toggleId = this.getAttribute('data-toggle');
                    const extraRow = document.getElementById(toggleId);
                    const isExpanded = extraRow.style.display === 'table-row';
                    

                    var tr_toggleId = $(this).data('toggle');
                    var tr_extraRow = $('#' + tr_toggleId);
                    const tr_row = $("#row_rep_"+tr_toggleId);                    
                    var split_id = tr_toggleId.split("-");
                    var split_id_one = split_id[1];
                    console.log(tr_toggleId+"----------"+tr_extraRow+"==========="+split_id_one);
                    if (isExpanded) {
                        extraRow.style.display = 'none';
                        this.textContent = '+';
                        $("#"+tr_toggleId).removeClass('expanded_rep_tr_border');
                        $("#row_rep_"+split_id_one).removeClass('rep_tr_border');
                    } else {
                        extraRow.style.display = 'table-row';
                        this.textContent = '−';
                        $("#"+tr_toggleId).addClass('expanded_rep_tr_border');
                        $("#row_rep_"+split_id_one).addClass('rep_tr_border');
                    }
                });
            });*/
            initTableSorting_defect();
            document.querySelectorAll('.toggle-btn-defects').forEach(btn => {
                btn.addEventListener('click', function() {
                    const $this = $(this);
                    const toggleId = this.getAttribute('data-toggle');
                    const extraRow = document.getElementById(toggleId);
                    const isExpanded = extraRow.style.display === 'table-row';                    

                    var tr_toggleId = $(this).data('toggle');
                    var tr_extraRow = $('#' + tr_toggleId);
                    const tr_row = $("#row_rep_"+tr_toggleId);                    
                    var split_id = tr_toggleId.split("-");
                    var split_id_one = split_id[1];
                    console.log(tr_toggleId+"----------"+tr_extraRow+"==========="+split_id_one);
                    if (isExpanded) {
                        extraRow.style.display = 'none';
                        this.textContent = '+';
                        $("#"+tr_toggleId).removeClass('expanded_rep_tr_border');
                        $("#row_rep_"+split_id_one).removeClass('rep_tr_border');
                    } else {
                        extraRow.style.display = 'table-row';
                        this.textContent = '−';
                        $("#"+tr_toggleId).addClass('expanded_rep_tr_border');
                        $("#row_rep_"+split_id_one).addClass('rep_tr_border');
                    }
                });
            });
            $(".gen_rep_def").removeAttr('disabled');
            $('#pagination-links').html(data.pagination);
            $(".report_spinner_defect").removeClass('display-flex').addClass('display-none');
            if (result !== '') {
                $('.def_reportCount').html('Search Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.def_reportCount + '</span>');
            } else {
                $('.def_reportCount').html('Total Record(s) : <span class="badge badge-sm fs-10 tg-badge ms-auto">' + data.def_reportCount + '</span>');
            }
        }
    });
}
function initTableSorting_defect() {
    const $table = $('table.border');
    const $headers = $table.find('thead th[data-sort]'); // Select sortable headers
    let currentSortCol = -1;
    let currentSortDir = 'asc';

    $headers.each(function (index) {
        const $th = $(this);
        const $sortIcons = $th.find('.sort-icons');

        $th.on('click', function () {
            //const colIndex = $headers.index(this); // Index among sortable headers
            const colIndex = $headers.index($th);
            let dir = currentSortCol === colIndex && currentSortDir === 'asc' ? 'desc' : 'asc';
            $headers.each(function() {
                $(this).find('.sort-asc, .sort-desc').removeClass('active');
            });
            // Update arrow visibility
            //$headers.find('.sort-asc, .sort-desc').removeClass('active');
            $th.find(dir === 'asc' ? '.sort-asc' : '.sort-desc').addClass('active');

            currentSortCol = colIndex;
            currentSortDir = dir;

            // Sort the table
            sortTable_defect(colIndex, dir, $table);
            console.log(`Sorting column for defects ${colIndex + 1} (${$th.data('sort')}) in ${dir} order`);
        });
    });

    // Set initial sort (optional)
    if (currentSortCol === -1) {
        $headers.eq(0).trigger('click'); // Default sort by Project
    }
}
function sortTable_defect(colIndex, dir, $table) {
    const $tbody = $('#defect_report_data');
    const rows = $tbody.find('tr').get(); // Include both main and extra rows
    //console.log("colIndex :: "+colIndex);
    //console.log("dir :: "+dir);
    //console.log("rows ::"+rows);
    //console.log("table :: "+$table);

    const dirFactor = (dir === 'asc') ? 1 : -1;   // NEW //
    rows.sort(function(a, b) {
        const $a = $(a);
        const $b = $(b);
        const isExtraA = $a.hasClass('extra-info');
        const isExtraB = $b.hasClass('extra-info');

        // Get main row for value extraction (for extras, look up the corresponding main)
        let $mainA = isExtraA ? $('#row_rep_' + $a.attr('id').split('-')[1]) : $a;
        let $mainB = isExtraB ? $('#row_rep_' + $b.attr('id').split('-')[1]) : $b;

        // Get sort values from main rows
        const valA = $mainA.find('td').eq(colIndex + 1).text().trim();
        const valB = $mainB.find('td').eq(colIndex + 1).text().trim();

        console.log(`Comparing: ${valA} vs ${valB} for defect column ${colIndex + 1}`);

        // Primary sort: by column value
        const cmp = valA.localeCompare(valB, undefined, { numeric: true, sensitivity: 'base' });
        if (cmp !== 0) {
            return cmp * dirFactor;
        }

        // Secondary sort: by main ID (numeric)
        const mainIdA = isExtraA ? $a.attr('id').split('-')[1] : $a.attr('id').split('_')[2];
        const mainIdB = isExtraB ? $b.attr('id').split('-')[1] : $b.attr('id').split('_')[2];
        const idA = parseInt(mainIdA);
        const idB = parseInt(mainIdB);
        if (idA !== idB) {
            return (idA - idB) * dirFactor;
        }

        // Tertiary sort: by type (main = 0, extra = 1)
        const typeA = isExtraA ? 1 : 0;
        const typeB = isExtraB ? 1 : 0;
        return (typeA - typeB) * dirFactor;
    });


    // Reappend sorted rows
    $tbody.empty();
    $.each(rows, function(index, row) {
        $tbody.append(row);
    }); 
}
function sortTable_defect_xx(colIndex, dir, $table) {
    const $tbody = $('#defect_report_data');
    // Get all main rows (rows without 'extra-info' class)
    const mainRows = $tbody.find('tr:not(.extra-info)').get();

    mainRows.sort(function (a, b) {
        const $a = $(a);
        const $b = $(b);
        // Map colIndex to the correct <td> index (skip the toggle button column)
        const tdIndex = colIndex + 1; // Add 1 to account for the toggle button column
        const valA = $a.find('td').eq(tdIndex).text().trim();
        const valB = $b.find('td').eq(tdIndex).text().trim();

        console.log(`Comparing: ${valA} vs ${valB} for column ${tdIndex} (${$table.find('thead th').eq(tdIndex).data('sort')})`);

        // Compare values, handling numeric and string comparison
        return valA.localeCompare(valB, undefined, { numeric: true, sensitivity: 'base' }) * (dir === 'asc' ? 1 : -1);
    });

    // Rebuild the tbody with sorted main rows and their corresponding extra-info rows
    $tbody.empty();
    $.each(mainRows, function (index, mainRow) {
        const $mainRow = $(mainRow);
        const mainRowId = $mainRow.attr('id').split('_')[3]; // Extract index from row_rep_X
        const $extraRow = $(`#extra-${mainRowId}`); // Find corresponding extra-info row
        $tbody.append($mainRow); // Append main row
        if ($extraRow.length) {
            $tbody.append($extraRow); // Append extra row if it exists
        }
    });
}
function exportReport_defects(){
    $(".report_spinner_defect").removeClass('display-none').addClass('display-flex');
    var keyword = $("#keyword").val();
    var testcase_number = $("#testcase_number").val();
    var defect_priority = $("#defect_priority").val();
    var defect_severity = $("#defect_severity").val();
    var defect_status = $("#defect_status").val();
    var defect_type = $("#defect_type").val();
    var defect_created_date_from = $("#defect_created_date_from").val();
    var defect_created_date_to = $("#defect_created_date_to").val();

    console.log('Export Parameters:', {
        keyword: keyword,
        testcase_number: testcase_number,
        defect_priority: defect_priority,
        defect_severity: defect_severity,
        defect_status: defect_status,
        defect_type: defect_type,
        defect_created_date_from: defect_created_date_from,
        defect_created_date_to: defect_created_date_to
    });

    $.ajax({
        url: "{{ route('export.export_def.excel') }}",
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),'keyword':keyword,'testcase_number':testcase_number,'defect_priority':defect_priority,'defect_severity':defect_severity,'defect_status':defect_status,'defect_type':defect_type,defect_created_date_from: defect_created_date_from,defect_created_date_to: defect_created_date_to },
        xhrFields: {
            responseType: 'blob' // Important for handling binary response
        },
        success: function(data, status, xhr) {
            // Generate timestamp in d-m-Y_H-i-s format
            const now = new Date();
            const pad = (n) => n.toString().padStart(2, '0');
            const timestamp = 
                pad(now.getDate()) + '-' + 
                pad(now.getMonth() + 1) + '-' + 
                now.getFullYear() + '_' + 
                pad(now.getHours()) + '-' + 
                pad(now.getMinutes()) + '-' + 
                pad(now.getSeconds());

            // Create a temporary link to trigger download
            const url = window.URL.createObjectURL(data);
            const link = document.createElement('a');
            link.href = url;
            link.download = `defect_export_${timestamp}.xlsx`; // Match filename from route
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            window.URL.revokeObjectURL(url);
            $(".report_spinner_defect").removeClass('display-flex').addClass('display-none');
        },
        error: function(xhr, status, error) {
            console.error('Export failed:', error, 'Status:', xhr.status, 'Response:', xhr.responseText);
            alert('Failed to export Excel file. Please try again.');
            $(".report_spinner_defect").removeClass('display-flex').addClass('display-none');
        }
    });
}
function ResProgDate(){
    $(".def_spin").show();
    var closed_inprogress_from_date = $("#closed_inprogress_from_date").val();
    var closed_inprogress_to_date = $("#closed_inprogress_to_date").val();
    var startDate = new Date(closed_inprogress_from_date);
    var endDate = new Date(closed_inprogress_to_date);
    if (startDate >= endDate) {
        alert("From date should be smaller then To date");
        $(".def_spin").hide();
        return false;
    }else{
        $.ajax({
            url: "{{ route('home') }}",
            type: "POST",
            data: { _token: $('meta[name="csrf-token"]').attr('content'),'closed_inprogress_from_date':closed_inprogress_from_date,'closed_inprogress_to_date':closed_inprogress_to_date},
            success: function(data) {
                $("#res_inprocess_data").html('');
                var html='';
                $(".getResolvedInprocessBugsIssue").html('');
                var getResolvedInprocessBugsIssue = data.getResolvedInprocessBugsIssue;
                //console.log(getResolvedInprocessBugsIssue);
                if (getResolvedInprocessBugsIssue && getResolvedInprocessBugsIssue.length > 0) {
                    var i=1;
                    getResolvedInprocessBugsIssue.forEach(res_defs => {
                        const severityBadge = {
                            'High': 'red-badge',
                            'Medium': 'orange-badge',
                            'Low': 'green-badge'
                        }[res_defs.defect_severity] || '';

                        // Determine status badge class
                        const statusBadge = {
                            'In Progress': 'text-warning',
                            'Closed': 'text-danger'
                        }[res_defs.defect_status] || '';

                        var defectCode = res_defs.defect_Code;
                        var defect_id = res_defs.defect_id;
                        var execution_id = res_defs.execution_id;
                        var encrypted_defect_id = res_defs.encrypted_defect_id;
                        var encrypted_execution_id = res_defs.encrypted_execution_id;
                        // Determine priority badge class
                        const badgePriority = res_defs.defect_priority === 'Critical' ? 'tg-bg-badge' : 'bg-gradiant';

                        html+=`<li class="list-group-item justify-content-between align-items-center dash-card-radius text-secondary">
                            <div class="row">
                                <div class="col-2 col-sm-2">
                                    ${
                                        res_defs.defect_type.toLowerCase() === 'bug'
                                        ? `<i class="fa fa-bug me-2 text-danger fs-13" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="${res_defs.defect_type}"></i>`
                                        : `<i class="fa fa-bookmark me-2 text-success fs-13" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="${res_defs.defect_type}"></i>`
                                    }
                                    <!--span class="text-info">${ res_defs.defect_Code }</span-->

                                    <a href="/defect/viewDefect/${encrypted_defect_id}/${encrypted_execution_id}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="View Defect" target="_blank">
                                        <span class="dotted-underline text-info">${defectCode}</span>
                                    </a>
                                </div>

                                <div class="col-4 col-sm-4">
                                    <span class="text-dark"><span class="me-1">${res_defs.defect_title}</span><span class="badge ${severityBadge} radius-4 fs-10 font-500">${ res_defs.defect_severity }</span></span>
                                </div>

                                <div class="col-1 col-sm-1">
                                    <span class="badge ${badgePriority} radius-4 fs-10 font-500">${res_defs.defect_priority}</span>
                                </div>

                                <div class="col-2 col-sm-2 text-center">
                                    <span class="${statusBadge} text-uppercase fs-11 font-600">${res_defs.defect_status}</span>
                                </div>

                                <div class="col-3 col-sm-3 text-start">
                                    <span class=""><span class="text-dark font-600">Assigned to : </span>${ res_defs.working_developer}</span></span>
                                </div>
                            </div>
                        </li>`;
                        i++;
                    });
                }else{
                    html+=`<li class="list-group-item justify-content-between align-items-center dash-card-radius text-danger text-center">No Bug/Issue(s) Found.</li>`;
                }            
                $("#res_inprocess_data").html(html);
                $(".getResolvedInprocessBugsIssue").html(getResolvedInprocessBugsIssue.length);
                $(".def_spin").hide();
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-coreui-toggle="tooltip"]'));
                tooltipTriggerList.forEach(function (tooltipTriggerEl) {
                    new coreui.Tooltip(tooltipTriggerEl, {
                        html: true // Enable HTML rendering in the tooltip
                    });
                });
            }
        });
    }    
}
function resolvedBugs(){    
    //$(".def_spiner_status").show();
    $(".def_spiner_status").removeClass('display-none').addClass('display-flex');
    $.ajax({
        url: "{{ route('notifications') }}",
        type: "GET",
        data: { _token: $('meta[name="csrf-token"]').attr('content') },
        success: function(data) {
            var html='';
            var getResolvedDefects = data.getResolvedDefects;
            const def_sta_without_closing = data.def_sta_without_closing || [];
            $("#res_defs_data").html('');
            $(".getResolvedDefects_cnt").html('');
            if(getResolvedDefects.length > 0){
                var i=1;
                getResolvedDefects.forEach(res_defs => {
                    const severityBadge = {
                        'High': 'red-badge',
                        'Medium': 'orange-badge',
                        'Low': 'green-badge'
                    }[res_defs.defect_severity] || '';

                    const badgePriority = res_defs.defect_priority === 'Critical' ? 'green-outline-badge' : 'blue-outline-badge';

                    html+=`<li class="list-group-item justify-content-between align-items-center dash-card-radius text-secondary">
                        <div class="row">
                            <div class="col-1 col-sm-1">
                                ${
                                    res_defs.defect_type.toLowerCase() === 'bug'
                                    ? `<i class="fa fa-bug me-2 text-danger fs-13" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="${res_defs.defect_type}"></i>`
                                    : `<i class="fa fa-bookmark me-2 text-success fs-13" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="${res_defs.defect_type}"></i>`
                                }
                                <!--span class="text-info">${ res_defs.defect_Code }</span-->
                                <a href="/defect/viewDefect/${res_defs.res_encrypted_id}/${res_defs.res_encrypted_execution_id}" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="View Defect" target="_blank"><span class="dotted-underline text-info">${res_defs.defect_Code}</span></a>
                            </div>

                            <div class="col-5 col-sm-5">
                                <span class="text-dark"><span class="me-1">${res_defs.defect_title}</span><span class="badge ${severityBadge} radius-4 fs-11 font-500">${ res_defs.defect_severity}</span></span>
                            </div>

                            <div class="col-1 col-sm-1">
                                <span class="badge ${badgePriority} radius-4 fs-11 font-500">${ res_defs.defect_priority}</span>
                            </div>

                            <div class="col-2 col-sm-2 text-center">
                                <div class="spinner-border spinner-border-sm defstatus-spinner_${i} def_spin" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div> 

                                <select class="form-select-sm fs-10 ps-0" id="def_st" onchange="updateDefectStatus_pm(this.value,${res_defs.defect_id},${i},'${ res_defs.defect_Code }','${res_defs.defect_title}','${ res_defs.defect_severity}','${ res_defs.defect_priority}','${ res_defs.def_resolved_by }')">
                                    <option selected="">Change Status</option>
                                    ${def_sta_without_closing.map(def_st => `
                                    <option value="${def_st.defect_status_id}">
                                        ${def_st.defect_status}
                                    </option>
                                    `).join('')}
                                </select>
                            </div>

                            <div class="col-2 col-sm-2 text-start">
                                <span class=""><span class="text-dark font-600">Resolved By : </span>${ res_defs.def_resolved_by }</span>
                            </div>

                        </div>
                    </li>`;
                    i++;
                });
            }else{
                html+=`<li class="list-group-item justify-content-between align-items-center dash-card-radius text-danger text-center">No Bug/Issue(s) Found.</li>`;
            }
            $("#res_defs_data").html(html);
            $(".def_spin").hide();
            $(".getResolvedDefects_cnt").html(getResolvedDefects.length);
            $(".def_spiner_status").removeClass('display-flex').addClass('display-none');
        }        
    });    
    //$(".def_spiner_status").hide();
}

function generateReport_clients(){
    $(".client_report_spinner").removeClass('display-none').addClass('display-flex');
    var client_id = $("#client_id").val();

    $('.gen_rep_cli').attr('disabled', 'disabled');
    $.ajax({
        url: "{{ route('report.client_report') }}",
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),'client_id':client_id },
        success: function(data) {
            var html = '';
            var result = data.reportData[0];
            var proj_res = data.projectDetails;
            var projectCount = data.projectCount;           

            if(projectCount > 0){
                let compLogo = `{{ asset('images/') }}/${result.company_logo}`;  
                if(result.client_status==1){
                    var cli_st = 'Active';
                }else{
                    var cli_st = 'Inactive';
                } 

                html+=` <div class="black-border p-2">                        
                        <div class="row mb-3">
                            <div class="col-3 col-sm-3">
                                <img class="avatar-img h-w-100" src="${compLogo}" />
                            </div>
                            <div class="col-9 col-sm-9 m-auto">
                                <h2><center class="text-uppercase">${result.company_name}</center></h2>
                            </div>
                        </div><!-- row mb-3 -->               

                        <div class="row">
                            <div class="col-12 col-sm-12">
                                <div class="table-responsive">
                                    <table class="table border" border="1">
                                        <tr>
                                            <td class="col-6 col-sm-6">
                                                <span class="fs-13 font-600 text-uppercase">Client Name : </span>
                                                <span class="fs-12 font-500 text-uppercase">${result.client_name}</span>
                                            </td>
                                            <td class="col-6 col-sm-6">
                                                <span class="fs-13 font-600 text-uppercase">Contact No : </span>
                                                <span class="fs-12 font-500 text-capitalize">${result.contact_no}</span>
                                            </td>
                                        </tr>
                                        <tr>                                            
                                            <td class="col-6 col-sm-6">
                                                <span class="fs-13 font-600 text-uppercase">Email : </span>
                                                <span class="fs-12 font-500">${result.email}</span>
                                            </td>
                                            <td class="col-6 col-sm-6">
                                                <span class="fs-13 font-600 text-uppercase">Client Status : </span>
                                                <span class="fs-12 font-500 text-uppercase">${cli_st}</span>
                                            </td>
                                        </tr>
                                    </table>
                                </div><!-- table-responsive -->
                            </div><!-- col-12 col-sm-12 -->
                        </div><!-- row -->

                        <div class="row">
                            <div class="col-12 col-sm-12 mb-1">
                                <div class="blue-border-bottom blue-border-top p-1 lavendar_bg">
                                    <div class="text-uppercase text-center fs-14">Project Details</div>
                                </div>
                                <div class="mt-1">
                                    <span class="text-uppercase fs-12">Total Projects : 
                                        <span class="badge badge-sm tg-badge ms-auto fs-10">
                                            ${projectCount}
                                        </span>
                                    </span>
                                </div>
                            </div><!-- col-12 col-sm-12 mb-1 -->
                        </div><!-- row -->`;

                        $.each(proj_res, function(index, project_det) {
                            if(project_det.project_status === 1){
						        var proStatus = '<span class="badge badge-sm bg-success ms-auto fs-8 ls-1">Active</span>';
					        }else{
						        var proStatus = '<span class="badge badge-sm bg-danger ms-auto fs-8 ls-1">Inactive</span>';
					        }        
                            let projectModules = data.moduleDetails[project_det.project_id] || [];
                            let thisModuleCount = data.moduleCounts[project_det.project_id] || 0;
                            let thisTestcaseCount = data.testcaseCounts[project_det.project_id] || 0;
                            let thisExecutionCount = data.executionCounts[project_det.project_id] || 0;
                            let thisDefectCount = data.defectCounts[project_det.project_id] || 0;   
                            html+=`<div class="row">
                                        <div class="col-12 col-sm-12">
                                            <div class="table-responsive mt-2">
                                                <table class="table border" border="1">
                                                    <tr class="fs-13">
                                                        <td colspan="9" class="fs-14 text-uppercase p-1 green_td">
                                                            <div class="mx-2 teal-green row">
                                                                <span class="col-6 col-sm-6 px-0">
                                                                    ${project_det.project_name}
                                                                    <span class="mx-2">${proStatus}</span>
                                                                </span>
                                                                <span class="col-6 col-sm-6 text-end px-0">
                                                                    <span class="fs-12">MODULE(s) : </span>
                                                                    <span class="badge badge-sm tg-badge ms-auto fs-10">${thisModuleCount}</span>
                                                                </span>
                                                            </div>
                                                        </td>
                                                    </tr><!-- tr -->

                                                    <tr>
                                                        <th class="fs-12 text-uppercase text-center table_header">Modules</th>
                                                        <th class="fs-12 text-uppercase text-center table_header">Developers</th>
                                                        <th class="fs-12 text-uppercase text-center table_header">Testers</th>
                                                    </tr>`;
                                                    $.each(projectModules, function(index_dev, module_det) {
                                                        let developers = data.devassignDetails[module_det.project_module_id] || [];
                                                        let developerNames = developers.length > 0 ? developers.join(', ') : '-';
                                                        let testers = data.testerassignDetails[module_det.project_module_id] || [];
                                                        let testerNames = testers.length > 0 ? testers.join(', ') : '-';
                                                        html += `<tr>
                                                                    <td class="fs-13">${module_det.module_name}</td>
                                                                    <td class="fs-13">${developerNames}</td>
                                                                    <td class="fs-13">${testerNames}</td>
                                                                </tr>`;
                                                    });
                                        html+=`</table><!-- table -->
                                            </div><!-- table-responsive mt-2 -->
                                        </div><!-- col-12 col-sm-12 -->
                                    </div><!-- row -->
                                    
                                    <div class="row">
                                        <div class="col-10 col-sm-10 mb-1">
                                            <div class="p-1 lavendar_bg">
                                                <div class="text-uppercase fs-14 mx-1 text-primary">Total Testcase(s)</div>
                                            </div>
                                        </div>
                                        <div class="col-2 col-sm-2 mb-1">
                                            <div class="p-1 total_div">
                                                <div class="text-uppercase fs-14 text-center text-white">${thisTestcaseCount}</div>
                                            </div>
                                        </div>
                                    </div><!-- row -->
                                    
                                    <div class="row">
                                        <div class="col-10 col-sm-10 mb-1">
                                            <div class="p-1 lavendar_bg">
                                                <div class="text-uppercase fs-14 mx-1 text-primary">Total Execution(s)</div>
                                            </div>
                                        </div>
                                        <div class="col-2 col-sm-2 mb-1">
                                            <div class="p-1 total_div">
                                                <div class="text-uppercase fs-14 text-center text-white">${thisExecutionCount}</div>
                                            </div>
                                        </div>
                                    </div><!-- row -->
                                    
                                    <div class="row">
                                        <div class="col-10 col-sm-10 mb-1">
                                            <div class="p-1 lavendar_bg">
                                                <div class="text-uppercase fs-14 mx-1 text-primary">Total Defect(s)</div>
                                            </div>
                                        </div>
                                        <div class="col-2 col-sm-2 mb-1">
                                            <div class="p-1 total_div">
                                                <div class="text-uppercase fs-14 text-center text-white">${thisDefectCount}</div>
                                            </div>
                                        </div>
                                    </div><!-- row -->
                                    <hr/>`;
                        });

                html+=`</div><!-- black-border p-2 -->`;               
                
                $(".pdf-button").removeClass('display-none').addClass('display-block');
            }else{
                html+=`<div class="text-danger text-center fs-12">No Data Found.</div>`;
                $(".pdf-button").removeClass('display-block').addClass('display-none');
            }
            $(".gen_rep_cli").removeAttr('disabled');
            $(".client_rep_data_div").html(html);      
            $(".client_report_spinner").removeClass('display-flex').addClass('display-none');      
        }
    });
}
function generateClientReportPDF(){
    $(".client_report_spinner").removeClass('display-none').addClass('display-flex');
    var client_id = $("#client_id").val();
    $.ajax({
        url: "{{ route('export.client_rep.pdf') }}",
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),'client_id':client_id },
        xhrFields: {
            responseType: 'blob' // Important for handling binary PDF response
        },
        success: function(response, status, xhr) {
            // Get the filename from the response headers (optional)
            const disposition = xhr.getResponseHeader('Content-Disposition');
            let filename = 'client_report_' + new Date().toISOString().replace(/[:.]/g, '-') + '.pdf';
            if (disposition && disposition.indexOf('attachment') !== -1) {
                const matches = /filename="([^"]*)"/.exec(disposition);
                if (matches != null && matches[1]) {
                    filename = matches[1];
                }
            }
            // Create a Blob URL and trigger download
            const blob = new Blob([response], { type: 'application/pdf' });
            const link = document.createElement('a');
            link.href = window.URL.createObjectURL(blob);
            link.download = filename;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            $(".client_report_spinner").removeClass('display-flex').addClass('display-none'); 
        },
        error: function(xhr) {
            alert('Error generating PDF: ' + (xhr.responseJSON?.message || 'Unknown error'));
            $(".client_report_spinner").removeClass('display-flex').addClass('display-none'); 
        }
    });
}
function generateReport_summerized(){
    $(".summerized_report_spinner").removeClass('display-none').addClass('display-flex');
    var client_id = $("#company_name").val();
    $('.gen_rep_summerized').attr('disabled', 'disabled');
    $.ajax({
        url: "{{ route('report.summerized_report') }}",
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),'client_id':client_id },
        success: function(data) {
            var html = '';
            var result = data.reportData[0];
            var projectDetails_res = data.projectDetails;
            var projectCount = data.projectCount;             
            
            const getTestcaseData = data.getTestcaseData[""];
            const tc_comments = data.tc_comments;
            const tc_ExpDates = data.tc_ExpDates;
            const tc_attachments = data.tc_attachments;
            const tc_executions = data.tc_executions;
            const execution_comments = data.execution_comments;
            const execution_attachments = data.execution_attachments;
            const getDefectData = data.getDefectData;

            let compLogo = `{{ asset('images/') }}/${result.company_logo}`;  
            if(result.client_status==1){
                var cli_st = 'Active';
            }else{
                var cli_st = 'Inactive';
            }

            html+= `<div class="black-border p-2">`;
                html+=` <div class="row mb-3">
                            <div class="col-3 col-sm-3">
                                <img class="avatar-img h-w-100" src="${compLogo}" />
                            </div><!-- col-3 col-sm-3 -->
                            <div class="col-9 col-sm-9 m-auto">
                                <h2>
                                    <center class="text-uppercase">${result.company_name}</center>
                                </h2>
                            </div><!-- col-9 col-sm-9 m-auto -->
                        </div><!-- row mb-3 -->
                        
                        <div class="row mb-3">
                            <div class="col-6 col-sm-6 text-left">
                                <h3>${result.client_name}</h3>
                                <div class="text-secondary fs-13">
                                    <i class="fa fa-envelope me-1 fs-12"></i>
                                    ${result.email}
                                </div>
                                <div class="text-secondary fs-13">
                                    <i class="fa fa-phone me-1 fs-12"></i>
                                    ${result.contact_no}
                                </div>
                            </div><!-- col-6 col-sm-6 text-left -->
                            <div class="col-6 col-sm-6 text-end"></div><!-- col-6 col-sm-6 text-end -->
                        </div><!-- row mb-3 -->

                        <hr/>
                        
                        <div class="col-12 col-sm-12 mb-1">
                            <div class="blue-border-bottom blue-border-top p-1 lavendar_bg">
                                <div class="text-uppercase text-center fs-14">Project Details</div>
                            </div><!-- blue-border-bottom blue-border-top p-1 lavendar_bg -->
                            <div class="mt-1">
                                <span class="text-uppercase fs-14">
                                    Total Projects : 
                                    <span class="badge badge-sm bg-secondary ms-auto fs-10">
                                        ${projectCount}
                                    </span>
                                </span>
                            </div><!-- mt-1 -->
                        </div><!-- col-12 col-sm-12 mb-1 -->`;
                        var i=1;
                        $.each(projectDetails_res, function(proj_index, project_det) {
                            let projectModules = data.moduleDetails[project_det.project_id] || [];
                            let thisModuleCount = data.moduleCounts[project_det.project_id] || 0;
                            let thisTestcaseCount = data.testcaseCounts[project_det.project_id] || 0;
                            let thisExecutionCount = data.executionCounts[project_det.project_id] || 0;
                            let thisDefectCount = data.defectCounts[project_det.project_id] || 0;
                            let createdAt = project_det.created_on ? formatDate(new Date(project_det.created_on)) : '-';
                            let pro_desc = project_det.project_desc ? project_det.project_desc : '';
                            let project_end_date = project_det.project_end_date ? formatDate_only(project_det.project_end_date) : '-';
                            let project_start_date = project_det.project_start_date ? formatDate_only(project_det.project_start_date) : '-';

                            if(project_det.project_status === 1){
						        var proStatus = '<span class="badge badge-sm bg-success ms-auto fs-8 ls-1">Active</span>';
					        }else{
						        var proStatus = '<span class="badge badge-sm bg-danger ms-auto fs-8 ls-1">Inactive</span>';
					        }
                            html+= `<div class="mx-1 mb-2 black-thin-border aliceblue-bg">`;
                                html+=  `<div class="row">
                                            <div class="col-12 col-sm-12">

                                                <div class="blue-border-bottom blue-border-top px-2 py-1 details_bg">
                                                    <div class="text-uppercase text-white fs-14">
                                                        <span class="me-1">${i}.</span>
                                                        <span class="">${project_det.project_name}</span>
                                                        <span class="mx-2">${proStatus}</span>               
                                                    </div><!-- text-uppercase text-white fs-14 -->           
                                                </div><!-- blue-border-bottom blue-border-top px-2 py-1 details_bg -->         

                                                <div class="fs-13 text-secondary mt-1 fst-italic px-2">
                                                    ${pro_desc}
                                                </div>

                                                <div class="proj_start_dt fs-14 me-1 mt-2 px-2">
                                                    <i class="fa fa-calendar me-1 fs-12 text-dark"></i>
                                                    Project Start Date : 
                                                    ${project_start_date}
                                                </div>

                                                <div class="proj_end_dt fs-14 me-1 mt-1 px-2">
                                                    <i class="fa fa-calendar me-1 fs-12 text-dark"></i> 
                                                    Project End Date : 
                                                    ${project_end_date}
                                                </div>

                                                <div class="fs-14 me-1 mt-1 px-2">
                                                    <i class="fa fa-user me-1 fs-12 text-dark"></i> 
                                                    Project Created By : 
                                                    ${project_det.project_created_by}
                                                </div>
                                                
                                                <div class="fs-14 me-1 mt-1 mb-1 px-2">
                                                    <i class="fa fa-clock me-1 fs-12 text-dark"></i>
                                                    Project Creation Date & Time : 
                                                    ${createdAt}
                                                </div>

                                                <div class="dashed-border-bottom mt-2 mb-2 mx-2"></div>
                                            </div><!-- col-12 col-sm-12 -->
                                        </div><!-- row -->
                                        
                                        <div class="row px-2">                                            
                                            <span class="col-6 col-sm-6 text-start">
                                                <span class="fs-12 font-600">MODULE(s) : </span>
                                                <span class="badge badge-sm tg-badge ms-auto">${thisModuleCount}</span>
                                            </span><! -- col-6 col-sm-6 text-start -->

                                            <span class="col-6 col-sm-6 text-end">
                                                <i class="fa fa-tags fs-12 text-secondary mx-1"></i>
                                                <span class="fs-10 badge badge-sm bg-dark text-white">
                                                    ${thisTestcaseCount}
                                                </span>
                                                <span class="fs-12 text-secondary mx-1">Testcase(s) </span>
                                                <span class="mx-2 text-secondary">|</span>

                                                <i class="fa fa-bookmark fs-12 text-secondary mx-1"></i>
                                                <span class="fs-10 badge badge-sm bg-dark text-white">
                                                    ${thisExecutionCount}
                                                </span>
                                                <span class="fs-12 text-secondary mx-1">Execution(s)</span>
                                                <span class="mx-2 text-secondary">|</span>

                                                <i class="fa fa-random fs-12 text-secondary mx-1"></i>
                                                <span class="fs-10 badge badge-sm bg-dark text-white">
                                                    ${thisDefectCount}
                                                </span>
                                                <span class="fs-12 text-secondary mx-1">Defect(s) </span>
                                            </span><!-- col-6 col-sm-6 text-end -->
                                        </div><!-- row px-2-->
                                        
                                        <div class="row px-2">
                                            <div class="col-12 col-sm-12">
                                                <div class="table-responsive mt-2">
                                                    <table class="table border" border="1">
                                                        <tr class="fs-13">
                                                            <th class="fs-12 text-uppercase text-center table_header">Modules</th>
                                                            <th class="fs-12 text-uppercase text-center table_header">Status</th>
                                                            <th class="fs-12 text-uppercase text-center table_header">Created By</th>
                                                            <th class="fs-12 text-uppercase text-center table_header">Created On</th>
                                                            <th class="fs-12 text-uppercase text-center table_header">Developers</th>
                                                            <th class="fs-12 text-uppercase text-center table_header">Testers</th>
                                                        </tr>`;
                                                        $.each(projectModules, function(index_dev, module_det) {
                                                            if(module_det.module_status === 1){
                                                                var moduleStatus = '<span class="badge badge-sm bg-success ms-auto fs-8 ls-1">Active</span>';
                                                            }else{
                                                                var moduleStatus = '<span class="badge badge-sm bg-danger ms-auto fs-8 ls-1">Inactive</span>';
                                                            } 
                                                            let ModulecreatedAt = module_det.created_on ? formatDate(new Date(module_det.created_on)) : '-';

                                                            let developers = data.devassignDetails[module_det.project_module_id] || [];
                                                            let developerNames = developers.length > 0 ? developers.join(', ') : '-';

                                                            let testers = data.testerassignDetails[module_det.project_module_id] || [];
                                                            let testerNames = testers.length > 0 ? testers.join(', ') : '-';

                                                            html += 
                                                            `<tr class="bg-white">
                                                                <td class="fs-13">${module_det.module_name}</td>
                                                                <td class="fs-13 text-center">${moduleStatus}</td>
                                                                <td class="fs-13 text-center">${module_det.module_created_by}</td>
                                                                <td class="fs-13 text-center">${ModulecreatedAt}</td>
                                                                <td class="fs-13">${developerNames}</td>
                                                                <td class="fs-13">${testerNames}</td>
                                                            </tr>`;                                              
                                                        });                                         
                                            html+=` </table><!-- table border -->
                                                </div><!-- table-responsive mt-2 -->
                                            </div><!-- col-12 col-sm-12 -->
                                        </div><!-- row px-2-->`;

                                        var j=1;  
                                        html+=`
                                        <div class="row px-2">
                                            <div class="col-12 col-sm-12">
                                                <div class="ribbon text-uppercase fs-14 font-600 ls-1">testcase(s)</div>
                                            </div><!-- col-12 col-sm-12 -->
                                        </div><!-- row px-2 -->`;        
                                        
                                        $.each(getTestcaseData, function(index_testcase, tc_det) {
                                            var test_case_id = tc_det.test_case_id;
                                            var tc_proj_id = tc_det.project_id;
                                            let priorityBadge = '';
                                            switch (tc_det.tcase_priority) {
                                                case 'High':
                                                    priorityBadge = 'red-badge';
                                                    break;
                                                case 'Medium':
                                                    priorityBadge = 'orange-badge';
                                                    break;
                                                case 'Low':
                                                    priorityBadge = 'green-badge';
                                                    break;
                                            }

                                            if(tc_det.test_case_desc!=='' && tc_det.test_case_desc!==null){
                                                var desc_tc=`<div class="">
                                                                <span class="mx-2 text-capitalize ">
                                                                    description : 
                                                                </span>
                                                                <div class="mx-2 text-capitalize text-justify fst-italic text-secondary">
                                                                    ${tc_det.test_case_desc}
                                                                </div>
                                                            </div>`;
                                            }else{
                                                var desc_tc=`<span class="mx-2 text-capitalize ">description : </span>
                                                             <span class="mx-2 text-capitalize ">-</span>`;
                                            } 

                                            let xls = '';
                                            if (tc_det.insert_mode === 'E') {
                                                xls = ` <span>
                                                            <img class="" src="/images/icons/xls-file.png" height="20" width="20"  />
                                                        </span>`;
                                            }
                                            let tc_createdAt = tc_det.created_on ? formatDate(new Date(tc_det.created_on)) : '-';
                                            if(project_det.project_id === tc_proj_id){
                                                html+=  `<div class="row bg-dark mx-2 mb-2">
                                                            <div class="col-6 col-sm-6 px-2 py-1">
                                                                <span class="fs-13 text-white">
                                                                    ${j}. ${tc_det.testcase_number}
                                                                </span>
                                                                <span class="fs-12 ms-2 text-white">
                                                                    [ Version : ${tc_det.testcase_version} ]
                                                                </span>
                                                            </div><!-- col-6 col-sm-6 px-2 py-1  -->

                                                            <div class="col-6 col-sm-6 px-2">
                                                                <div class="text-end pt-1">
                                                                    <span class="col-2 col-sm-2">
                                                                        ${xls};
                                                                    </span>

                                                                    <span class="col-2 col-sm-2">
                                                                        <span class="badge radius-4 fs-10 font-500 text-dark white-bg">
                                                                            Category : 
                                                                            <span class="badge info-bg text-white radius-4 fs-10 font-500">
                                                                                ${tc_det.tc_category}
                                                                            </span>
                                                                        </span>
                                                                    </span>

                                                                    <span class="col-2 col-sm-2">
                                                                        <span class="badge radius-4 fs-10 font-500 text-dark white-bg">
                                                                            Priority : 
                                                                            <span class="badge ${priorityBadge} text-white radius-4 fs-10 font-500 ">
                                                                                ${tc_det.tcase_priority}
                                                                            </span>
                                                                        </span>
                                                                    </span>

                                                                    <span class="col-2 col-sm-2">
                                                                        <span class="badge radius-4 fs-10 font-500 text-dark white-bg">
                                                                            Status : 
                                                                            <span class="badge bg-secondary text-white radius-4 fs-10 font-500">
                                                                                ${tc_det.testcase_status}
                                                                            </span>
                                                                        </span>
                                                                    </span>

                                                                </div>
                                                            </div><!-- col-6 col-sm-6 px-2 -->
                                                        </div><!-- row bg-dark mx-2 mb-2 -->
                                                        
                                                        <div class="row">
                                                            <div class="col-12 col-sm-12 px-4">
                                                                <div class="fs-13">
                                                                    <span class="mx-2 text-capitalize">title : </span>
                                                                    ${tc_det.test_case_title}
                                                                </div>

                                                                <div class="fs-13 text-justify mb-1">
                                                                    ${desc_tc}
                                                                </div>                                           

                                                                <div class="fs-13 text-justify">
                                                                    <span class="mx-2 text-capitalize ">pre-condition : </span>
                                                                    <span class="">${tc_det.testcase_pre_condition}</span>
                                                                </div>

                                                                <div class="fs-13 text-justify">
                                                                    <span class="mx-2 text-capitalize ">expected result : </span>
                                                                    <span class="">${tc_det.testcase_expected_result}</span>
                                                                </div>

                                                                <div class="fs-13 text-justify">
                                                                    <span class="mx-2 text-capitalize "><i class="fa fa-user me-1 fs-12 text-secondary"></i>Testcase  Created By : </span>
                                                                    ${tc_det.tc_created_by}
                                                                </div>

                                                                <div class="fs-13 text-justify">
                                                                    <span class="mx-2 text-capitalize "><i class="fa fa-clock me-1 fs-12 text-secondary"></i>Testcase  Creation Date & Time : </span>
                                                                    ${tc_createdAt}
                                                                </div>

                                                            </div><!-- col-12 col-sm-12 px-4 -->
                                                        </div><!-- row -->`;

                                                        let matchingComments = tc_comments.filter(cmnt => cmnt.test_case_id === test_case_id);

                                                        let matchingExpDates = tc_ExpDates.filter(dts => dts.test_case_id === test_case_id);

                                                        let matchingAttachments = tc_attachments.filter(atch => atch.test_case_id === test_case_id);

                                                        let matchingExecutions = tc_executions.filter(execut => execut.test_case_id === test_case_id);

                                                        let matchingExecComments = execution_comments.filter(exec_cmnts => exec_cmnts.test_case_id === test_case_id);

                                                        let matchingExecAttachment = execution_attachments.filter(exeatt => exeatt.test_case_id === test_case_id);

                                                        html+=` <div class="row mt-2 mb-2 mx-1">
                                                                    <div class="col-12 col-sm-12 mx-1">
                                                                        <div class="text-uppercase fs-14 font-600 ls-1 text-info">                          
                                                                            <img class="me-2" src="/images/icons/comments-1.png" height="25" width="25" />
                                                                            testcase comment(s) - 
                                                                            <span class="text-secondary fs-12">
                                                                                (${matchingComments.length}) Comment<small>(s)</small>
                                                                            </span>
                                                                        </div><!-- text-uppercase fs-14 font-600 ls-1 text-info -->
                                                                    </div><!-- col-12 col-sm-12 mx-1 -->
                                                                </div><!-- row mt-2 mb-2 mx-1 -->`;

                                                        if (matchingComments.length > 0) {
                                                            html += `                                       
                                                                <div class="row mx-2">
                                                                    <div class="col-12 col-sm-12 mb-2">
                                                                        <ol class="list-group list-group-numbered fs-12">`;
                                                                        var k = 1;
                                                                        $.each(matchingComments, function(index_tc_cmnt, tc_cmnt) {
                                                                            let tc_comment_createdAt = tc_cmnt.created_on ? formatTime(new Date(tc_cmnt.created_on)) : '-';

                                                                            var tc_comment_date = tc_cmnt.created_on ? formatDate_only(new Date(tc_cmnt.created_on)) : '-';
                                                                            var tc_comment_time = tc_cmnt.created_on ? formatTime(new Date(tc_cmnt.created_on)) : '-';
                                                                            var comm_dt_tm = tc_comment_date+" "+tc_comment_time;

                                                                            html += `
                                                                                <li class="custom-list-item fs-13 mb-1 box-shadow bg-white black-border">
                                                                                    <span class="me-1">${k}.</span>
                                                                                    <sup><i class="fa fa-quote-left"></i></sup>
                                                                                    <span class="text-secondary fs-12 text-uppercase">
                                                                                        ${tc_cmnt.testcase_comment}
                                                                                    </span>
                                                                                    <sup>
                                                                                        <i class="fa fa-quote-right"></i>
                                                                                    </sup>    
                                                                                    
                                                                                    <div class="text-end">
                                                                                        <span class="text-secondary fs-12 fst-italic">- commented by ${tc_cmnt.commenter.name} on ${comm_dt_tm}</span>
                                                                                    </div>
                                                                                </li>`;
                                                                            k++;
                                                                        });
                                                                html += `</ol></div></div>`;
                                                        }else{
                                                            html+=` <div class="row mx-2">
                                                                        <div class="col-12 col-sm-12 mb-2">
                                                                            <ol class="list-group list-group-numbered fs-12">
                                                                                <li class="custom-list-item fs-13 mb-1 box-shadow bg-white black-border">
                                                                                    <div class="text-danger text-start fs-12 text-capitalize">no comment<small>(s)</small></div>
                                                                                </li>
                                                                            </ol>
                                                                        </div><!-- col-12 col-sm-12 mb-2 -->
                                                                    </div><!-- row mx-2 -->`;
                                                        }
                                                    html+=  `<div class="row mt-2 mb-2 mx-1">
                                                                <div class="col-12 col-sm-12 mx-1">
                                                                    <div class="text-uppercase fs-14 font-600 ls-1 text-info">                          
                                                                        <img class="me-2" src="/images/icons/calendar-1.png" height="25" width="25" />
                                                                        Expected Execution Date(s) : `;
                                                                        if(matchingExpDates.length === 0){
                                                                            html+=`<span class="text-end fs-13 text-dark">
                                                                                ${ tc_det.expected_execution_date ? formatDate_only(tc_det.expected_execution_date) : 'NO DATE' }
                                                                                </span>`;
                                                                        }
                                                                        html+=`<span class="text-secondary fs-12"></span>
                                                                    </div>
                                                                </div>
                                                            </div>`;    
                                                    if(matchingExpDates.length > 0){
                                                        html+=` <div class="row mx-2">
                                                                    <div class="col-12 col-sm-12 px-3">
                                                                        <div class="table-responsive mt-2">
                                                                            <table class="table border" border="1">
                                                                                <tr class="fs-13">
                                                                                    <th class="fs-12 text-uppercase text-center table_header">sr no</th>
                                                                                    <th class="fs-12 text-uppercase text-center table_header">Old Date</th>
                                                                                    <th class="fs-12 text-uppercase text-center table_header">Changed Date</th>
                                                                                    <th class="fs-12 text-uppercase text-center table_header">Reason</th>
                                                                                    <th class="fs-12 text-uppercase text-center table_header">Date & Time</th>
                                                                                    <th class="fs-12 text-uppercase text-center table_header">Comment By</th>
                                                                                </tr>`;
                                                        var z=1;
                                                        $.each(matchingExpDates, function(index_tc_ex_dt, tc_exp_dt) {
                                                            let cmntUpdtAt = tc_exp_dt.created_on ? formatDate(new Date(tc_exp_dt.created_on)) : '-';
                                                            html += 
                                                                `<tr class="bg-white">
                                                                    <td class="fs-13 text-center">${z}.</td>
                                                                    <td class="fs-13 text-center">${ formatDate_only(tc_exp_dt.old_date) }</td>
                                                                    <td class="fs-13 text-center">${ formatDate_only(tc_exp_dt.changed_date) }</td>
                                                                    <td class="fs-13">${tc_exp_dt.reason }</td>
                                                                    <td class="fs-13 text-center">${cmntUpdtAt}</td>
                                                                    <td class="fs-13">${tc_exp_dt.datechanger.name}</td>
                                                                </tr>`;  
                                                            z++;
                                                        });
                                                        html+=`</table></div></div></div>`;
                                                    }
                                                html+=  `<div class="row mt-2 mb-2 mx-1">
                                                            <div class="col-12 col-sm-12 mx-1">
                                                                <div class="text-uppercase fs-14 font-600 ls-1 text-info">                          
                                                                    <img class="me-2" src="/images/icons/attachment-1.png" height="25" width="25" />
                                                                    testcase attachemnt(s) - 
                                                                    <span class="text-secondary fs-12">
                                                                        (${matchingAttachments.length}) Attachment<small>(s)</small>
                                                                    </span>
                                                                </div>
                                                            </div><!-- col-12 col-sm-12 mx-1 -->
                                                        </div><!-- row mt-2 mb-2 mx-1 -->`;    
                                                html+=` 
                                                        <div class="row mx-3 mb-2 g-2">`;
                                                            if (matchingAttachments.length > 0) {
                                                                $.each(matchingAttachments, function(index_tc_attach, tc_attach) {
                                                                    //console.log(tc_attach+ "---- tc_attach");
                                                                    let attachedPhotoPath = `{{ asset('images/') }}/${tc_attach.testcase_attachment}`;
                                                                    let attach_dt_tm = tc_attach.attached_on ? formatDate(new Date(tc_attach.attached_on)) : '-';                                                  
                                                                    html+=`
                                                                        <div class="col-2 col-sm-2">
                                                                            <div class="card">
                                                                                <img src="${attachedPhotoPath}"  class="card-img-top" height="100" width="100" />

                                                                                <div class="fs-10 text-secondary mx-1 mt-1">
                                                                                    <i class="fa fa-user me-1 fs-12 text-secondary"></i> : 
                                                                                    ${tc_attach.creator.name}
                                                                                </div>
                                                                                <div class="fs-10 text-secondary mx-1 mt-1">
                                                                                    <i class="fa fa-clock me-1 fs-12 text-secondary"></i> : 
                                                                                    ${attach_dt_tm}
                                                                                </div>
                                                                            </div><!-- card -->
                                                                        </div><!-- col-2 col-sm-2 -->`;                        
                                                                });
                                                            }else {
                                                                html+=`
                                                                    <!--div class="col-12 col-sm-12">
                                                                        <div class="text-danger text-start fs-12 text-capitalize">No attachment(s)</div>
                                                                    </div-->`;
                                                            }
                                                html+=`</div><!-- row mx-3 mb-2 g-2 -->`;
                                                html+=`<!-- E X E C U T I O N S -->`;
                                                html+=` 
                                                        <div class="row px-2 mt-2">
                                                            <div class="col-12 col-sm-12">
                                                                <div class="ribbon ribbon_executions text-uppercase fs-14 font-600 ls-1">execution(s)</div>
                                                            </div><!-- col-12 col-sm-12 -->
                                                        </div><!-- row px-2 mt-2 -->`;
                                                const tc_post_cond = tc_det.testcase_post_condition ? tc_det.testcase_post_condition : '-';
                                                const tc_actual_res = tc_det.testcase_actual_result ? tc_det.testcase_actual_result : '-';
                                                const tc_steps_data = tc_det.testcase_steps_and_data ? tc_det.testcase_steps_and_data : '-';

                                                html+= `<div class="row mx-2">
                                                            <div class="col-12 col-sm-12">
                                                                <div class="fs-14 me-1 mt-2 px-2">
                                                                    <i class="fa fa-arrow-right me-1 fs-12 text-dark"></i>
                                                                    Post Condition : ${tc_post_cond}
                                                                </div>
                                                                <div class="fs-14 me-1 mt-2 px-2">
                                                                    <i class="fa fa-arrow-right me-1 fs-12 text-dark"></i>
                                                                    Actual Result : ${tc_actual_res}
                                                                </div>
                                                                <div class="fs-14 me-1 mt-2 px-2">
                                                                    <i class="fa fa-arrow-right me-1 fs-12 text-dark"></i>
                                                                    Steps & Data : ${tc_steps_data}
                                                                </div>
                                                            </div><!-- col-12 col-sm-12 -->
                                                        </div><!-- row mx-2 -->`;
                                                
                                                if(matchingExecutions.length > 0){
                                                    html+=` <div class="row mx-2">
                                                                <div class="col-12 col-sm-12 px-3">
                                                                    <div class="table-responsive mt-2">
                                                                        <table class="table border" border="1">
                                                                            <tr class="fs-13">
                                                                                <th class="fs-12 text-uppercase text-center table_header">Execution By</th>
                                                                                <th class="fs-12 text-uppercase text-center table_header">Updated Testcase Status</th>
                                                                                <th class="fs-12 text-uppercase text-center table_header">Execution Status</th>
                                                                                <th class="fs-12 text-uppercase text-center table_header">Date & Time</th>
                                                                            </tr>`;

                                                    $.each(matchingExecutions, function(index_exe, tc_execute) {
                                                        let execution_id = tc_execute.execution_id; 
                                                        let execDoneDate = tc_execute.created_on ? formatDate(new Date(tc_execute.created_on)) : '-';
                                                        let ex_status = tc_execute.execution_status === 'Pass' ? 'pass-green' : 'text-danger';
                                                        let execStatustxtClr = '';
                                                        switch (tc_execute.testcase_status) {
                                                            case 'New':
                                                                execStatustxtClr = 'text-primary';
                                                                break;
                                                            case 'Attempted':
                                                                execStatustxtClr = 'text-warning';
                                                                break;
                                                            case 'Closed':
                                                                execStatustxtClr = 'text-success';
                                                                break;
                                                        }
                                                        html += 
                                                            `<tr class="bg-white">
                                                                <td class="fs-13 text-center">${tc_execute.executed_by}</td>
                                                                <td class="fs-13 text-center ${execStatustxtClr}  text-uppercase font-600">${tc_execute.testcase_status}</td>
                                                                <td class="fs-13 text-center ${ex_status} text-uppercase font-600">${tc_execute.execution_status}</td>
                                                                <td class="fs-13 text-center">${execDoneDate}</td>
                                                            </tr>`;                                    
                                                    });
                                                    html+=`</table></div></div></div>`;
                                                }else{
                                                    html+=`<div class="row mx-2">
                                                                <div class="col-12 col-sm-12 mb-2 mt-1">
                                                                    <div class="text-danger text-start fs-14 text-uppercase mx-2">Execution Pending</div>
                                                                </div><!-- col-12 col-sm-12 mb-2 mt-1 -->
                                                            </div><!-- row mx-2 -->`;
                                                }
                                                html+=`<!-- execution comment icon here -->`;
                                                html+=` <div class="row mt-2 mb-2 mx-1">
                                                            <div class="col-12 col-sm-12 mx-1">
                                                                <div class="text-uppercase fs-14 font-600 ls-1 text-info">                          
                                                                    <img class="me-2" src="/images/icons/comments-2.png" height="25" width="25" />execution comment(s) - <span class="text-secondary fs-12">(${matchingExecComments.length}) Comment<small>(s)</small></span>
                                                                </div>
                                                            </div><!-- col-12 col-sm-12 mx-1 -->
                                                        </div><!-- row mt-2 mb-2 mx-1 -->`; 

                                                if (matchingExecComments.length > 0) {
                                                    html += `<div class="row mx-2">
                                                                <div class="col-12 col-sm-12 mb-2">
                                                                    <ol class="list-group list-group-numbered fs-12">`;
                                                                        var m = 1;
                                                                        $.each(matchingExecComments, function(index_exec_cmnt, exec_cmnt) {
                                                                            let exec_comment_createdAt = exec_cmnt.created_on ? formatTime(new Date(exec_cmnt.created_on)) : '-';
                                                                            var exec_comment_date = exec_cmnt.created_on ? formatDate_only(new Date(exec_cmnt.created_on)) : '-';
                                                                            var exec_comment_time = exec_cmnt.created_on ? formatTime(new Date(exec_cmnt.created_on)) : '-';
                                                                            var exec_comm_dt_tm = exec_comment_date+" "+exec_comment_time;

                                                                            html += `
                                                                                    <li class="custom-list-item fs-13 mb-1 box-shadow bg-white black-border">
                                                                                        <span class="me-1">${m}.</span>
                                                                                        <sup><i class="fa fa-quote-left"></i></sup>
                                                                                        <span class="text-secondary fs-12 text-uppercase">
                                                                                            ${exec_cmnt.execution_comment}
                                                                                        </span>
                                                                                        <sup><i class="fa fa-quote-right"></i></sup>

                                                                                        <div class="text-end">
                                                                                            <span class="text-secondary fs-12 fst-italic">- commented by ${exec_cmnt.commenter.name} on ${exec_comm_dt_tm}</span>
                                                                                        </div>
                                                                                    </li>`;
                                                                            m++;
                                                                        });
                                                                    html +=`</ol>
                                                                </div>
                                                            </div>`;
                                                }else{
                                                    html+=` <div class="row mx-2">
                                                                <div class="col-12 col-sm-12 mb-2">
                                                                    <ol class="list-group list-group-numbered fs-12">
                                                                        <li class="custom-list-item fs-13 mb-1 box-shadow bg-white black-border">
                                                                            <div class="text-danger text-start fs-12 text-capitalize">no comment<small>(s)</small></div>
                                                                        </li>
                                                                    </ol>
                                                                </div><!-- col-12 col-sm-12 mb-2 -->
                                                            </div><!-- row mx-2 -->`;
                                                }
                                                html+=` <div class="row mt-2 mb-2 mx-1">
                                                            <div class="col-12 col-sm-12 mx-1">
                                                                <div class="text-uppercase fs-14 font-600 ls-1 text-info">                          
                                                                    <img class="me-2" src="/images/icons/attachment-3.png" height="25" width="25" />execution attachemnt(s) - <span class="text-secondary fs-12">(${matchingExecAttachment.length}) Attachment<small>(s)</small></span>
                                                                </div>
                                                            </div><!-- col-12 col-sm-12 mx-1 -->
                                                        </div><!-- row mt-2 mb-2 mx-1 -->`; 

                                                html+=`<div class="row mx-3 mb-2 g-2">`;
                                                if (matchingExecAttachment.length > 0) {
                                                    $.each(matchingExecAttachment, function(index_execute_attach, exct_attach) {
                                                        let execattachedPhotoPath = `{{ asset('images/') }}/${exct_attach.execution_attachment}`;
                                                        let exec_attach_dt_tm = exct_attach.attached_on ? formatDate(new Date(exct_attach.attached_on)) : '-';                                                  
                                                            html+=`
                                                            <div class="col-2 col-sm-2">
                                                                <div class="card">
                                                                    <img src="${execattachedPhotoPath}"  class="card-img-top" height="100" width="100" />
                                                                    <div class="fs-10 text-secondary mx-1 mt-1">
                                                                        <i class="fa fa-user me-1 fs-12 text-secondary"></i> : 
                                                                        ${exct_attach.creator.name}
                                                                    </div>
                                                                    <div class="fs-10 text-secondary mx-1 mt-1">
                                                                        <i class="fa fa-clock me-1 fs-12 text-secondary"></i> : 
                                                                        ${exec_attach_dt_tm}
                                                                    </div>
                                                                </div><!-- card -->
                                                            </div><!-- col-2 col-sm-2 -->`;           
                                                    });
                                                }else{
                                                    html+=`
                                                        <!--div class="col-12 col-sm-12">
                                                            <div class="text-danger text-start fs-12 text-capitalize">No attachment(s)</div>
                                                        </div-->`;
                                                }
                                                html+=`</div><!-- row mx-3 mb-2 g-2 -->`;
                                                html+=`<!-- EXECUTION ENDS -->`;

                                                html+=`<!-- DEFECTS -->`;
                                                html+=` <div class="row px-2 mt-2">
                                                            <div class="col-12 col-sm-12">
                                                                <div class="ribbon ribbon_defects text-uppercase fs-14 font-600 ls-1">defect(s)</div>
                                                            </div>
                                                        </div>`;

                                                // Defects Section (Moved after Execution Attachments)
                                                let matchingDefectData = getDefectData.filter(defectdata => matchingExecutions.some(exec => exec.execution_id === defectdata.execution_id));

                                                if (matchingDefectData.length > 0) {
                                                    html +=`<div class="row mx-2">`;

                                                    $.each(matchingDefectData, function(index_defect, defect) {
                                                        let defectCreatedAt = defect.created_on ? formatDate(new Date(defect.created_on)) : '-';
                                                        let reviewed_dt_Tm = defect.reviewed_dttm ? formatDate(new Date(defect.reviewed_dttm)) : '-';
                                                        let def_assigned_dttm = defect.defect_assigned_dttm ? formatDate(new Date(defect.defect_assigned_dttm)) : '-';

                                                        let def_resolve_by_dt = defect.resolve_by_dt ? formatDate_only(new Date(defect.resolve_by_dt)) : '-';
                                                        let def_in_progress_dt = defect.defect_inprogress_dt ? formatDate_only(new Date(defect.defect_inprogress_dt)) : '-';
                                                        let def_resolved_dt = defect.defect_resolved_dt ? formatDate_only(new Date(defect.defect_resolved_dt)) : '-';
                                                        let def_closing_dt = defect.defect_closing_date ? formatDate_only(new Date(defect.defect_closing_date)) : '-';
                                                        let def_created_on = defect.created_on ? formatDate(new Date(defect.created_on)) : '-';
                                                        let def_assigned_by = defect.defect_assigned_by ? defect.defect_assigned_by : '-';
                                                        let def_assigned_to = defect.assigned_to_names ? defect.assigned_to_names :'-';
                                                        let det_reviewed_by = defect.defect_reviewed_by ? defect.defect_reviewed_by : '-';

                                                        let def_closed_by = defect.defect_closed_by ? defect.defect_closed_by : '-';
                                                        let def_created_by = defect.defect_created_by ? defect.defect_created_by : '-';

                                                        let severityBadge = '';
                                                        switch (defect.defect_severity.toLowerCase()) {
                                                            case 'high':
                                                                severityBadge = 'red-badge';
                                                                break;
                                                            case 'medium':
                                                                severityBadge = 'orange-badge';
                                                                break;
                                                            case 'low':
                                                                severityBadge = 'green-badge';
                                                                break;
                                                        }
                                                        html += `<div class="col-6 col-sm-6 px-3 mb-2">
                                                                    <div class="proj_start_dt fs-14 me-1 mt-2 px-2"> 
                                                                        <i class="fa fa-angle-double-right me-1 fs-12 text-dark"></i>
                                                                        <span class="font-600">Defect Code : </span>
                                                                        ${defect.defect_Code}
                                                                    </div>
                                                                
                                                                    <div class="proj_start_dt fs-14 me-1 mt-2 px-2">
                                                                        <i class="fa fa-angle-double-right me-1 fs-12 text-dark"></i>   
                                                                        <span class="font-600">Defect Title : </span>
                                                                        ${defect.defect_title}
                                                                    </div>

                                                                    <div class="proj_start_dt fs-14 me-1 mt-2 px-2">
                                                                        <i class="fa fa-angle-double-right me-1 fs-12 text-dark"></i>   
                                                                        <span class="font-600">Description : </span>
                                                                        ${defect.defect_desc}
                                                                    </div>

                                                                    <div class="proj_start_dt fs-14 me-1 mt-2 px-2">
                                                                        <i class="fa fa-angle-double-right me-1 fs-12 text-dark"></i>   
                                                                        <span class="font-600"> Severity : </span>
                                                                        ${defect.defect_severity}
                                                                    </div>

                                                                    <div class="proj_start_dt fs-14 me-1 mt-2 px-2">
                                                                        <i class="fa fa-angle-double-right me-1 fs-12 text-dark"></i>   
                                                                        <span class="font-600"> Priority : </span>
                                                                        ${defect.defect_priority}
                                                                    </div>

                                                                    <div class="proj_start_dt fs-14 me-1 mt-2 px-2">
                                                                        <i class="fa fa-angle-double-right me-1 fs-12 text-dark"></i>   
                                                                        <span class="font-600"> Status : </span>
                                                                        ${defect.defect_status}
                                                                    </div>

                                                                    <div class="proj_start_dt fs-14 me-1 mt-2 px-2">
                                                                        <i class="fa fa-angle-double-right me-1 fs-12 text-dark"></i>   
                                                                        <span class="font-600"> Type : </span>
                                                                        ${
                                                                            defect.defect_type.toLowerCase() === 'bug'
                                                                                ? `<i class="fa fa-bug me-2 text-danger" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="${defect.defect_type}"></i>`
                                                                                : `<i class="fa fa-bookmark me-2 text-success" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="${defect.defect_type}"></i>`
                                                                        }- ${defect.defect_type}
                                                                    </div>

                                                                    <div class="proj_start_dt fs-14 me-1 mt-2 px-2">
                                                                        <i class="fa fa-angle-double-right me-1 fs-12 text-dark"></i>   
                                                                        <span class="font-600"> Defect Reviewed ?  : </span>
                                                                        ${defect.reviewed===1 ? 'Yes' : 'No' }
                                                                    </div>

                                                                    <div class="proj_start_dt fs-14 me-1 mt-2 px-2">
                                                                        <i class="fa fa-angle-double-right me-1 fs-12 text-dark"></i>   
                                                                        <span class="font-600"> Defect Reviewed By : </span>
                                                                        ${det_reviewed_by}
                                                                    </div>

                                                                    <div class="proj_start_dt fs-14 me-1 mt-2 px-2">
                                                                        <i class="fa fa-angle-double-right me-1 fs-12 text-dark"></i>   
                                                                        <span class="font-600"> Review Date & Time : </span>
                                                                        ${reviewed_dt_Tm}
                                                                    </div>                                 
                                                                
                                                                </div>

                                                                <div class="col-6 col-sm-6 px-3 mb-2">                                   
                                                                    <div class="proj_start_dt fs-14 me-1 mt-2 px-2">
                                                                        <i class="fa fa-angle-double-right me-1 fs-12 text-dark"></i>   
                                                                        <span class="font-600"> Assigned by : </span>
                                                                        ${def_assigned_by}
                                                                    </div>

                                                                    <div class="proj_start_dt fs-14 me-1 mt-2 px-2">
                                                                        <i class="fa fa-angle-double-right me-1 fs-12 text-dark"></i>   
                                                                        <span class="font-600"> Assigned To : </span>
                                                                        ${def_assigned_to}
                                                                    </div>

                                                                    <div class="proj_start_dt fs-14 me-1 mt-2 px-2">
                                                                        <i class="fa fa-angle-double-right me-1 fs-12 text-dark"></i>   
                                                                        <span class="font-600"> Defect Assigned Date & Time : </span>
                                                                        ${def_assigned_dttm}
                                                                    </div>

                                                                    <div class="proj_start_dt fs-14 me-1 mt-2 px-2">
                                                                        <i class="fa fa-angle-double-right me-1 fs-12 text-dark"></i>   
                                                                        <span class="font-600"> Defect Resolved By Date : </span>
                                                                        ${def_resolve_by_dt}
                                                                    </div>

                                                                    <div class="proj_start_dt fs-14 me-1 mt-2 px-2">
                                                                        <i class="fa fa-angle-double-right me-1 fs-12 text-dark"></i>   
                                                                        <span class="font-600">Defect In Progress Date : </span>
                                                                        ${def_in_progress_dt}
                                                                    </div>

                                                                    <div class="proj_start_dt fs-14 me-1 mt-2 px-2">
                                                                        <i class="fa fa-angle-double-right me-1 fs-12 text-dark"></i>   
                                                                        <span class="font-600">Defect Resolved Date : </span>
                                                                        ${def_resolved_dt}
                                                                    </div>

                                                                    <div class="proj_start_dt fs-14 me-1 mt-2 px-2">
                                                                        <i class="fa fa-angle-double-right me-1 fs-12 text-dark"></i>   
                                                                        <span class="font-600">Defect Closing Date : </span>
                                                                        ${def_closing_dt}
                                                                    </div>

                                                                    <div class="proj_start_dt fs-14 me-1 mt-2 px-2">
                                                                        <i class="fa fa-angle-double-right me-1 fs-12 text-dark"></i>   
                                                                        <span class="font-600">Defect Closed By : </span>
                                                                        ${def_closed_by}
                                                                    </div>

                                                                    <div class="proj_start_dt fs-14 me-1 mt-2 px-2">
                                                                        <i class="fa fa-angle-double-right me-1 fs-12 text-dark"></i>   
                                                                        <span class="font-600">Defect Creation Date & Time : </span>
                                                                        ${def_created_on}
                                                                    </div>

                                                                    <div class="proj_start_dt fs-14 me-1 mt-2 px-2">
                                                                        <i class="fa fa-angle-double-right me-1 fs-12 text-dark"></i>   
                                                                        <span class="font-600">Defect Created By : </span>
                                                                        ${def_created_by}
                                                                    </div>
                                                                </div>`;
                                                    });
                                                    html += `</div>`;                   
                                                } else {
                                                    html += `
                                                        <div class="row mx-2">
                                                            <div class="col-12 col-sm-12 mb-2 mt-1">
                                                                <div class="text-danger text-start fs-14 text-uppercase mx-2">defect pending</div>
                                                            </div>
                                                        </div>`;
                                                }
                                                j++;
                                            } // end project_det.project_id === tc_proj_id //                 
                                        }); // getTestcaseData - loop //

                            html+=`</div><!-- mx-1 mb-2 black-thin-border aliceblue-bg -->`;
                            html+=  `<hr/>`;                  
                            i++;
                        }); // projectDetails_res - loop //
            html+=` </div><!-- black-border p-2 -->`;
            $(".gen_rep_summerized").removeAttr('disabled');
            $(".summerized_rep_data_div").html(html); 
            $(".summerized-pdf-button").removeClass('display-none').addClass('display-block');
            document.addEventListener('DOMContentLoaded', function () {
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-coreui-toggle="tooltip"]'));
                tooltipTriggerList.forEach(function (tooltipTriggerEl) {
                    new coreui.Tooltip(tooltipTriggerEl, {
                        html: true // Enable HTML rendering in the tooltip
                    });
                });                
            });     
            $(".summerized_report_spinner").removeClass('display-flex').addClass('display-none'); 
        } // success ends //
    }); // AJAX ends //    
}
function generateSummerizedReportPDF(){
    $(".summerized_report_spinner").removeClass('display-none').addClass('display-flex');
    var company_name = $("#company_name").val();
    $(".gen_rep_summerized").attr('disabled', 'disabled');
    $.ajax({
        url: "{{ route('export.summerized_rep.pdf') }}",
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),'company_name':company_name },
        xhrFields: {
            responseType: 'blob' // Important for handling binary PDF response
        },
        success: function(response, status, xhr) {
            // Get the filename from the response headers (optional)
            const disposition = xhr.getResponseHeader('Content-Disposition');
            let filename = 'summerized_report_' + new Date().toISOString().replace(/[:.]/g, '-') + '.pdf';
            if (disposition && disposition.indexOf('attachment') !== -1) {
                const matches = /filename="([^"]*)"/.exec(disposition);
                if (matches != null && matches[1]) {
                    filename = matches[1];
                }
            }
            // Create a Blob URL and trigger download
            const blob = new Blob([response], { type: 'application/pdf' });
            const link = document.createElement('a');
            link.href = window.URL.createObjectURL(blob);
            link.download = filename;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            $(".summerized_report_spinner").removeClass('display-flex').addClass('display-none'); 
        },
        error: function(xhr) {
            alert('Error generating PDF: ' + (xhr.responseJSON?.message || 'Unknown error'));
            $(".summerized_report_spinner").removeClass('display-flex').addClass('display-none'); 
        }
    });
}
// --------------------------------------- C H A R T - S C R I P T --------------------------------------- //
// CANVAS CHART //
let myProjectChart = null;
function getChartProjectId(chart_proj_id){
    if (!chart_proj_id) {
        $("#myProjectChart").empty(); // Clear chart if no project selected
        return;
    }
    $(".loader-container-chart").show();
    $("#collapseOne .loader-container-chart-pm-rep").show();
    $.ajax({
        url: "{{ route('chart.project') }}",
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),'chart_proj_id': chart_proj_id },
        success: function(data) {
            var result = data.chart_counts;
            var testcase_count = result.testcase_count;
            var execution_count = result.execution_count;
            var defect_count = result.defect_count;
            var options = {
                title: {
                    text: "Project - Testcases, Executions & Defects Counts",
                    fontSize: 16,
                },
                data: [{
                    type: "pie",
                    startAngle: 45,
                    showInLegend: "true",
                    legendText: "{label}",
                    indexLabel: "{label} ({y})",
                    yValueFormatString:"#,##0.#"%"",
                    dataPoints: [
                        { label: "Testcases", y: testcase_count },
                        { label: "Executions", y: execution_count },
                        { label: "Defects", y: defect_count }
                    ]
                }]
            };
            $("#myProjectChart").CanvasJSChart(options);            
            $(".loader-container-chart").hide();
            $("#collapseOne .loader-container-chart-pm-rep").hide();
            $(".canvasjs-chart-credit").hide();
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', status, error);
            $(".loader-container-chart").hide();
            $("#collapseOne .loader-container-chart-pm-rep").hide();
        }
    });
}

function getChartProjectModuleId(chart_project_nm){
    $(".loader-container-chart").show();
    $("#collapseProjModule .loader-container-chart-pm-projmod-rep").show();
    $.ajax({
        url: "{{ route('chart.project_module') }}",
        type: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr('content'),'chart_project_nm': chart_project_nm },
        success: function(data) {
            /*var result = data.module_counts;
            const dataPoints = {
                testcases: result.map(item => ({ label: item.module_name, y: item.module_testcase_count })),
                executions: result.map(item => ({ label: item.module_name, y: item.module_execution_count })),
                defects: result.map(item => ({ label: item.module_name, y: item.module_defect_count }))
            };
            // CanvasJS chart configuration
            var chart = new CanvasJS.Chart("myProjectModuleChart", {
                animationEnabled: true,
                title: {
                    text: "Modulewise Testcase, Execution & Defect Counts of Project"
                },
                axisX: {
                    title: "Modules",
                    labelAngle: -45 // Rotate labels if module names are long
                },
                axisY: {
                    title: "Count",
                    minimum: 0,
                    includeZero: true
                },
                legend: {
                    cursor: "pointer",
                    itemclick: function (e) {
                        if (typeof (e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
                            e.dataSeries.visible = false;
                        } else {
                            e.dataSeries.visible = true;
                        }
                        chart.render();
                    }
                },
                data: [
                    {
                        type: "stackedBar",
                        name: "Testcases",
                        showInLegend: true,
                        color: "#36A2EB",
                        dataPoints: dataPoints.testcases
                    },
                    {
                        type: "stackedBar",
                        name: "Executions",
                        showInLegend: true,
                        color: "#FF9F40",
                        dataPoints: dataPoints.executions
                    },
                    {
                        type: "stackedBar",
                        name: "Defects",
                        showInLegend: true,
                        color: "#FF6384",
                        dataPoints: dataPoints.defects
                    }
                ]
            });

            chart.render();
            $(".loader-container-chart").hide();
            $(".canvasjs-chart-credit").hide();
            */

            var result = data.module_counts;
            const dataPoints = {
                testcases: result.map(item => ({ label: item.module_name, y: item.module_testcase_count })),
                executions: result.map(item => ({ label: item.module_name, y: item.module_execution_count })),
                defects: result.map(item => ({ label: item.module_name, y: item.module_defect_count }))
            };
            var chart = new CanvasJS.Chart("myProjectModuleChart", {
                animationEnabled: true,
                title: { text: "Modulewise Testcase, Execution & Defect Counts",fontSize: 16 },
                axisX: { title: "Modules", labelAngle: 180 },
                axisY: { title: "Count", minimum: 0, includeZero: true },
                legend: { cursor: "pointer",
                    itemclick: function (e) {
                        if (typeof (e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
                            e.dataSeries.visible = false;
                        } else {
                            e.dataSeries.visible = true;
                        }
                        chart.render();
                    }
                 },
                /*data: [
                    { type: "line", name: "Testcases", showInLegend: true, color: "#36A2EB", dataPoints: dataPoints.testcases },
                    { type: "line", name: "Executions", showInLegend: true, color: "#FF9F40", dataPoints: dataPoints.executions },
                    { type: "line", name: "Defects", showInLegend: true, color: "#FF6384", dataPoints: dataPoints.defects }
                ]*/
                data: [
                    {
                        type: "line",
                        name: "Testcases",
                        showInLegend: true,
                        color: "#36a3eb7a",
                        lineDashType: "solid",
                        markerType: "circle",
                        //markerSize: 10,
                        markerSize: 12,
                        lineThickness: 4,
                        dataPoints: dataPoints.testcases
                    },
                    {
                        type: "line",
                        name: "Executions",
                        showInLegend: true,
                        color: "#FF9F40",
                        lineDashType: "dash",
                        markerType: "square",
                        //markerSize: 10,
                        markerSize: 6,
                        lineThickness: 2,
                        dataPoints: dataPoints.executions
                    },
                    {
                        type: "line",
                        name: "Defects",
                        showInLegend: true,
                        color: "#059c7b",
                        lineDashType: "dot",
                        markerType: "triangle",
                        //markerSize: 10,
                        markerSize: 10,
                        lineThickness: 2,
                        dataPoints: dataPoints.defects
                    }
                ]
            });
            chart.render();
            $(".loader-container-chart").hide();
            $(".canvasjs-chart-credit").hide();
            $("#collapseProjModule .loader-container-chart-pm-projmod-rep").hide();
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', status, error);
            $(".loader-container-chart").hide();
            $("#collapseProjModule .loader-container-chart-pm-projmod-rep").hide();
        }
    });
}
function defect_showNotificationDetails_oldview(){
    $(".defect-loader-container").show();
    $.ajax({
        url: '{{ route("defect.NotResolvedDefects") }}',        
        type: 'POST',
        data: { _token: $('meta[name="csrf-token"]').attr('content')},
        success: function(response) {
            var getNotResolvedDefects = response.getNotResolvedDefects;
            var cnt_getNotResolvedDefects = response.cnt_getNotResolvedDefects;
            var getInprocandResolvedStatus = response.getInprocandResolvedStatus;
            var role = response.role;
            $(".tot_nr_defs").html('');
            var html = '';
            let loadpic = `{{ asset('assets/img/div-gif.gif') }}`;

            let def_codepic = `{{ asset('images/icons/defect/dc-1.png') }}`;
            let def_titlepic = `{{ asset('images/icons/defect/tl-1.png') }}`;
            let oldresbydtpic = `{{ asset('images/icons/defect/ed-1.png') }}`;
            let oldrespic = `{{ asset('images/icons/defect/ed-2.png') }}`;
            let reassignpic = `{{ asset('images/icons/defect/as-1.png') }}`;
            let remarkpic = `{{ asset('images/icons/defect/rm-1.png') }}`;

            if (cnt_getNotResolvedDefects === 0) {
                html+=` <div class="defect-loader-container" style="display: none;">
                            <div class="${
                                ['Administrator', 'administrator', 'Admin', 'admin'].includes(role)
                                ? 'loaderDiv_defects_no_data'
                                : 'loaderDiv_defects_user_data'
                            }">
                            <img src="${loadpic}">
                            </div>
                        </div>
                    <div class="card-body p-0">
                        <ul class="list-group fs-12">
                            <li class="list-group-item justify-content-between align-items-center text-secondary text-center border-none">No Notifications.</li>
                        </ul>
                    </div>`;
            }else{
                html+=`<div class="defect-loader-container" style="display: none;">
                            <div class="${
                                ['Administrator', 'administrator', 'Admin', 'admin'].includes(role)
                                ? 'loaderDefectDiv'
                                : 'loaderDiv_user_def'
                            }">
                            <img src="${loadpic}">
                            </div>
                        </div>
                        
                        <div class="card-body p-0">
                            <ul class="list-group fs-12 list-style-none">`; 
                                getNotResolvedDefects.forEach((nr_defect, index) => {
                                    var reaolve_by_date = nr_defect.resolve_by_dt ? formatDate_only(new Date(nr_defect.resolve_by_dt)) : 'NO DATE';
                                    var old_res_bt_dt = nr_defect.old_resolve_by_dt ? formatDate_only(new Date(nr_defect.old_resolve_by_dt)) : 'NO DATE';
                                    var old_resolved_dt = nr_defect.old_defect_resolved_dt ? formatDate_only(new Date(nr_defect.old_defect_resolved_dt)) : 'NO DATE';
                                    var remark_def = nr_defect.log_reason ? nr_defect.log_reason : 'NO REMARK';
                                    var ass_by = nr_defect.mark_as_unresolved_by ? nr_defect.mark_as_unresolved_by : '-';
                                    if(nr_defect.repeation_time > 0){
                                        if(nr_defect.repeation_time !== undefined ){
                                            var rep_time = `<span class="mx-2 fs-12 icon-wrapper" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Defect Repetition"><i class="icon icon-xs cil-loop"></i> <span class="badge count_badge badge-sm bg-danger text-white">${nr_defect.repeation_time}</span>
                                                    </span>`;
                                        }else{
                                            var rep_time = '';
                                        }                                        
                                    }else{
                                        var rep_time = '';
                                    }
                                    html+=`<li class="list-group-item border-right-radius border-right-radius justify-content-between align-items-center dash-card-radius text-secondary dashed-border-bottom pb-0">
                                                <div class="mb-1">
                                                    <span class="text-secondary"><img src="${def_codepic}" height="17" width="17" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Defect Code"> : <span class="badge radius-4 fs-10 font-500 tg-badge text-white">${nr_defect.defect_Code}</span>${rep_time}</span>
                                                </div>
                                                <div class="badge skyblue-badge rounded-pill float-end font-500 fs-10">${reaolve_by_date}</div>
                                                <span class="float-end">Resolve By Date:  </span>
                                                <div class="mb-1">                                            
                                                    <span class="text-secondary"><img src="${def_titlepic}" height="17" width="17" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Defect Title"> : <span class="fs-11 font-500"><span class="fs-11 font-500">${nr_defect.defect_title}</span></span>
                                                </div>
                                                <div class="mb-1">    
                                                    <span class="text-secondary"><img src="${oldresbydtpic}" height="17" width="17" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Old Resolve By Date"> : <span class="fs-11 font-500 me-2">${old_res_bt_dt}</span></span>

                                                    <span class="text-secondary"><img src="${oldrespic}" height="17" width="17" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Old Resolved Date"> : <span class="fs-11 font-500 me-2">${old_resolved_dt}</span></span>

                                                    <span class="text-secondary"><img src="${reassignpic}" height="18" width="18" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Reassigned By"> : <span class="fs-11 font-500">${ass_by}</span></span>
                                                </div>

                                                <div class="">                                            
                                                    <span class="text-secondary"><img src="${remarkpic}" height="20" width="20" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Remark"> : <span class="fs-11 font-500">${remark_def}</span></span>
                                                </div>

                                                <div class="mb-1">
                                                    <span class="text-secondary text-uppercase fs-10"> Update Status : </span>
                                                    <select class="form-select-sm fs-10 ps-2" id="def_st" onchange="updateDefectStatus(this.value,${nr_defect.defect_id})">
                                                        <option value="">-- SELECT --</option>`;
                                                        getInprocandResolvedStatus.forEach((def_st, index_df) => {  
                                                            html+=`<option value="${def_st.defect_status_id}">${ def_st.defect_status}</option>`;                    
                                                        });
                                            html+= `</select>
                                                </div>
                                           </li>`;
                                });
                     html+=`</ul>
                        </div>`;
            }
            $(".nr-def-data").html(html);
            $(".tot_nr_defs").html(cnt_getNotResolvedDefects);
            document.addEventListener('DOMContentLoaded', function () {
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-coreui-toggle="tooltip"]'));
                tooltipTriggerList.forEach(function (tooltipTriggerEl) {
                    new coreui.Tooltip(tooltipTriggerEl, {
                        html: true // Enable HTML rendering in the tooltip
                    });
                });                
            });    
            $(".defect-loader-container").hide();
        },error: function(xhr, status, error) {
            console.log("AJAX error: " + error);
            $(".defect-loader-container").hide();
        }
    });
}

function defect_showNotificationDetails(){
    $(".defect-loader-container").show();
    $.ajax({
        url: '{{ route("defect.NotResolvedDefects") }}',        
        type: 'POST',
        data: { _token: $('meta[name="csrf-token"]').attr('content')},
        success: function(response) {
            var getNotResolvedDefects = response.getNotResolvedDefects;
            var cnt_getNotResolvedDefects = response.cnt_getNotResolvedDefects;
            var getInprocandResolvedStatus = response.getInprocandResolvedStatus;
            var role = response.role;
            $(".tot_nr_defs").html('');
            var html = '';
            let loadpic = `{{ asset('assets/img/div-gif.gif') }}`;
            let def_codepic = `{{ asset('images/icons/defect/dc-1.png') }}`;
            let def_titlepic = `{{ asset('images/icons/defect/tl-1.png') }}`;
            let oldresbydtpic = `{{ asset('images/icons/defect/ed-1.png') }}`;
            let oldrespic = `{{ asset('images/icons/defect/ed-2.png') }}`;
            let reassignpic = `{{ asset('images/icons/defect/as-1.png') }}`;
            let remarkpic = `{{ asset('images/icons/defect/rm-1.png') }}`;
            if (cnt_getNotResolvedDefects === 0) {
                html+=` <div class="defect-loader-container" style="display: none;">
                            <div class="${
                                ['Administrator', 'administrator', 'Admin', 'admin'].includes(role)
                                ? 'loaderDiv_defects_no_data'
                                : 'loaderDiv_defects_user_data'
                            }">
                            <img src="${loadpic}">
                            </div>
                        </div>
                    <div class="card-body p-0">
                        <ul class="list-group fs-12">
                            <li class="list-group-item justify-content-between align-items-center text-secondary text-center border-none">No Notifications.</li>
                        </ul>
                    </div>`;
            }else{
                // Group getNotResolvedDefects by defect_Code
                const groupedDefects = getNotResolvedDefects.reduce((acc, defect) => {
                    if (!acc[defect.defect_Code]) {
                        acc[defect.defect_Code] = [];
                    }
                    acc[defect.defect_Code].push(defect);
                    return acc;
                }, {});

                html+=`<div class="defect-loader-container" style="display: none;">
                            <div class="${
                                ['Administrator', 'administrator', 'Admin', 'admin'].includes(role)
                                ? 'loaderDefectDiv'
                                : 'loaderDiv_user_def'
                            }">
                            <img src="${loadpic}">
                            </div>
                        </div>
                        
                        <div class="card-body p-0">
                            <ul class="list-group fs-12 list-style-none">`; 
                                /*getNotResolvedDefects.forEach((nr_defect, index) => {
                                    var reaolve_by_date = nr_defect.resolve_by_dt ? formatDate_only(new Date(nr_defect.resolve_by_dt)) : 'NO DATE';
                                    var old_res_bt_dt = nr_defect.old_resolve_by_dt ? formatDate_only(new Date(nr_defect.old_resolve_by_dt)) : 'NO DATE';
                                    var old_resolved_dt = nr_defect.old_defect_resolved_dt ? formatDate_only(new Date(nr_defect.old_defect_resolved_dt)) : 'NO DATE';
                                    var remark_def = nr_defect.log_reason ? nr_defect.log_reason : 'NO REMARK';
                                    var ass_by = nr_defect.mark_as_unresolved_by ? nr_defect.mark_as_unresolved_by : '-';
                                    if(nr_defect.repeation_time > 0){
                                        if(nr_defect.repeation_time !== undefined ){
                                            var rep_time = `<span class="mx-2 fs-12 icon-wrapper" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Defect Repetition"><i class="icon icon-xs cil-loop"></i> <span class="badge count_badge badge-sm bg-danger text-white">${nr_defect.repeation_time}</span>
                                                    </span>`;
                                        }else{
                                            var rep_time = '';
                                        }                                        
                                    }else{
                                        var rep_time = '';
                                    }
                                    html+=`<li class="list-group-item border-right-radius border-right-radius justify-content-between align-items-center dash-card-radius text-secondary dashed-border-bottom pb-0">
                                                <div class="mb-1">
                                                    <span class="text-secondary"><img src="${def_codepic}" height="17" width="17" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Defect Code"> : <span class="badge radius-4 fs-10 font-500 tg-badge text-white">${nr_defect.defect_Code}</span>${rep_time}</span>
                                                </div>
                                                <div class="badge skyblue-badge rounded-pill float-end font-500 fs-10">${reaolve_by_date}</div>
                                                <span class="float-end">Resolve By Date:  </span>
                                                <div class="mb-1">                                            
                                                    <span class="text-secondary"><img src="${def_titlepic}" height="17" width="17" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Defect Title"> : <span class="fs-11 font-500"><span class="fs-11 font-500">${nr_defect.defect_title}</span></span>
                                                </div>
                                                <div class="mb-1">    
                                                    <span class="text-secondary"><img src="${oldresbydtpic}" height="17" width="17" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Old Resolve By Date"> : <span class="fs-11 font-500 me-2">${old_res_bt_dt}</span></span>

                                                    <span class="text-secondary"><img src="${oldrespic}" height="17" width="17" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Old Resolved Date"> : <span class="fs-11 font-500 me-2">${old_resolved_dt}</span></span>

                                                    <span class="text-secondary"><img src="${reassignpic}" height="18" width="18" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Reassigned By"> : <span class="fs-11 font-500">${ass_by}</span></span>
                                                </div>

                                                <div class="">                                            
                                                    <span class="text-secondary"><img src="${remarkpic}" height="20" width="20" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Remark"> : <span class="fs-11 font-500">${remark_def}</span></span>
                                                </div>

                                                <div class="mb-1">
                                                    <span class="text-secondary text-uppercase fs-10"> Update Status : </span>
                                                    <select class="form-select-sm fs-10 ps-2" id="def_st" onchange="updateDefectStatus(this.value,${nr_defect.defect_id})">
                                                        <option value="">-- SELECT --</option>`;
                                                        getInprocandResolvedStatus.forEach((def_st, index_df) => {  
                                                            html+=`<option value="${def_st.defect_status_id}">${ def_st.defect_status}</option>`;                    
                                                        });
                                            html+= `</select>
                                                </div>
                                           </li>`;
                                });*/

                                Object.keys(groupedDefects).forEach((defectCode, index) => {
                                    const defectDetails = groupedDefects[defectCode];
                                    let i = 1;

                                    defectDetails.forEach((defect, defIndex) => {
                                        var reaolve_by_date = defect.resolve_by_dt ? formatDate_only(new Date(defect.resolve_by_dt)) : 'NO DATE';
                                        var old_res_bt_dt = defect.old_resolve_by_dt ? formatDate_only(new Date(defect.old_resolve_by_dt)) : 'NO DATE';
                                        var old_resolved_dt = defect.old_defect_resolved_dt ? formatDate_only(new Date(defect.old_defect_resolved_dt)) : 'NO DATE';
                                        var remark_def = defect.log_reason ? defect.log_reason : 'NO REMARK';
                                        var ass_by = defect.mark_as_unresolved_by ? defect.mark_as_unresolved_by : '-';
                                        if (defIndex === 0) {
                                            html += `<div class="px-2 py-2 light-blue-bg font-500">
                                                        <span class="mx-2 fs-13 text-blue">
                                                            <img src="${def_codepic}" class="me-1" height="17" width="17" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Defect Code">
                                                            ${defect.defect_Code}
                                                        </span>`;
                                            if (defect.repeation_time > 0) {
                                                html += `<span class="mx-2 mt-1 fs-12 icon-wrapper position-relative float-end" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Defect Repetition">
                                                            <i class="icon icon-xs cil-loop text-secondary"></i>
                                                            <span class="badge count_badge badge-sm bg-danger text-white">${defect.repeation_time}</span>
                                                        </span>`;
                                            }
                                            html += `</div>
                                                    <div class="px-3 py-1 user_clr10_light">
                                                        <span class="text-secondary">
                                                            <img src="${def_titlepic}" height="17" width="17" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Defect Title"> :
                                                            <span class="fs-11 font-500">
                                                                <span class="fs-12 font-500">${defect.defect_title}</span>
                                                            </span>
                                                        </span>
                                                    </div>`;
                                        }

                                        html += `<li class="list-group-item border-right-radius justify-content-between align-items-center dash-card-radius text-secondary dashed-border-bottom pb-0">
                                                    <span class="text-secondary me-1">${i}.</span>
                                                    <div class="badge skyblue-badge rounded-pill float-end font-500 fs-10">
                                                        ${reaolve_by_date}
                                                    </div>
                                                    <span class="float-end">Resolve By Date: &nbsp;</span>
                                                    <span class="mb-1">
                                                        <span class="text-secondary">
                                                            <img src="${oldresbydtpic}" height="17" width="17" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Old Resolve By Date"> :
                                                            <span class="fs-11 font-500 me-2">${old_res_bt_dt}</span>
                                                        </span>
                                                        <span class="text-secondary">
                                                            <img src="${oldrespic}" height="17" width="17" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Old Resolved Date"> :
                                                            <span class="fs-11 font-500 me-2">${old_resolved_dt}</span>
                                                        </span>
                                                        <span class="text-secondary">
                                                            <img src="${reassignpic}" height="18" width="18" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Reassigned By"> :
                                                            <span class="fs-11 font-500">${ass_by}</span>
                                                        </span>
                                                    </span>
                                                    <div class="">
                                                        <span class="text-secondary mx-3">
                                                            <img src="${remarkpic}" height="20" width="20" data-coreui-toggle="tooltip" data-coreui-placement="top" data-coreui-original-title="Remark"> :
                                                            <span class="fs-11 font-500">${remark_def}</span>
                                                        </span>
                                                    </div>`;
                                                    //alert(i+"==="+ defect.repeation_time);
                                                    if (i === Number(defect.repeation_time)) {
                                                        //console.log(`Rendering select for ${defect.defect_Code}, i=${i}, repeation_time=${defect.repeation_time}`);
                                                    html+=` <div class="mb-1 mx-3">
                                                            <span class="text-secondary text-uppercase fs-10"> Update Status : </span>
                                                            <select class="form-select-sm fs-10 px-1" onchange="updateDefectStatus(this.value, ${defect.defect_id})">
                                                                <option value="">-- SELECT --</option>
                                                                ${getInprocandResolvedStatus.map(status => 
                                                                    `<option value="${status.defect_status_id}">${status.defect_status}</option>`
                                                                ).join('')}
                                                            </select>
                                                        </div>`;
                                                    }
                                            html+=` </li>`;
                                        i++;
                                    });
                                });

                html += `</ul></div>`;
            }
            $(".nr-def-data").html(html);
            $(".tot_nr_defs").html(cnt_getNotResolvedDefects);
            document.addEventListener('DOMContentLoaded', function () {
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-coreui-toggle="tooltip"]'));
                tooltipTriggerList.forEach(function (tooltipTriggerEl) {
                    new coreui.Tooltip(tooltipTriggerEl, {
                        html: true // Enable HTML rendering in the tooltip
                    });
                });                
            });    
            $(".defect-loader-container").hide();
        },error: function(xhr, status, error) {
            console.log("AJAX error: " + error);
            $(".defect-loader-container").hide();
        }
    });
}
$("#changePasswordForm").on('submit', function(event) {
    event.preventDefault(); 
    let form = $(this);
    let actionUrl = form.attr('action');
    let method = form.attr('method');
    let formData = form.serialize();
    var hidd_user_id = $("#hidd_user_id").val();

    // Clear previous error messages
    $('#OldPasswordError').text('');
    $('#NewPasswordError').text('');
    $('#ConfirmPasswordError').text('');

    $(".spinner_loader").removeClass('display-none').addClass('display-flex');
    $('.savebtn').attr('disabled', 'disabled');
    $.ajax({
        url: actionUrl,
        method: method,
        data: formData,
        success: function(response) {
            $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            window.location.href = '/user/viewProfile/'+hidd_user_id;
        },
        error: function(response) {
            let errors = response.responseJSON.errors;
            if(errors.old_password){
                //$('#OldPasswordError').text(errors.old_password[0]);
                $('#OldPasswordError').text(errors.old_password);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#OldPasswordError').html('');
            }
            if(errors.new_password){
                $('#NewPasswordError').text(errors.new_password[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#NewPasswordError').html('');
            }
            if(errors.confirm_password){
                $('#ConfirmPasswordError').text(errors.confirm_password[0]);
                $(".savebtn").removeAttr('disabled');
                $(".spinner_loader").removeClass('display-flex').addClass('display-none');
            }else{
                $('#ConfirmPasswordError').html('');
            }
        }
    });
});
function checkOldPassword(entered_old_pwd){
    alert(entered_old_pwd);
}
</script>

</body>
</html> 
/* Preload */
$(window).load(function () { // makes sure the whole site is loaded
	$('#status').fadeOut(); // will first fade out the loading animation
	$('#preloader').delay(350).fadeOut('slow'); // will fade out the white DIV that covers the website.
	$('body').delay(350).css({
		'overflow': 'visible'
	});
	$(window).scroll();
})

/* Collapse filters */
if ($(this).width() < 991) {
	$('.collapse#collapseFilters').removeClass('show');
} else {
	$('.collapse#collapseFilters').addClass('show');
}

/* Overaly mask form */
$('.expose').on("click", function (e) {
	"use strict";
	$(this).css('z-index', '4');
	$('#overlay').fadeIn(300);
});
$('#overlay').click(function (e) {
	"use strict";
	$('#overlay').fadeOut(300, function () {
		$('.expose').css('z-index', '3');
	});
});

/* Tooltip */
$('.tooltip-1').tooltip({
	html: true
});

/* Accordion */
	function toggleChevron(e) {
		$(e.target)
			.prev('.card-header')
			.find("i.indicator")
			.toggleClass('icon-minus icon-plus');
	}
	$('.accordion_styled').on('hidden.bs.collapse shown.bs.collapse', toggleChevron);
		function toggleIcon(e) {
      $(e.target)
      .prev('.card-header')
      .find(".indicator")
      .toggleClass('icon-minus icon-plus');
    }

/* Button show/hide map */
$(".btn_map").on("click", function () {
	var el = $(this);
	el.text() == el.data("text-swap") ? el.text(el.data("text-original")) : el.text(el.data("text-swap"));
});

/* Animation on scroll */
new WOW().init();

/* Video modal dialog + Parallax + Scroll to top + Incrementer */
$(function () {
	'use strict';
	$('.parallax-window').parallax({zIndex:1}); /* Parallax modal*/

	$('.video').magnificPopup({
		type: 'iframe',
		closeMarkup: '<button title="%title%" type="button" class="mfp-close" style="font-size:21px">&#215;</button>'
	}); /* video modal*/

	/*  Image popups */
	$('.magnific-gallery').each(function () {
		$(this).magnificPopup({
			delegate: 'a',
			type: 'image',
            preloader: true,
			gallery: {
				enabled: true
			},
			removalDelay: 500, //delay removal by X to allow out-animation
			callbacks: {
				beforeOpen: function () {
					// just a hack that adds mfp-anim class to markup
					this.st.image.markup = this.st.image.markup.replace('mfp-figure', 'mfp-figure mfp-with-anim');
					this.st.mainClass = this.st.el.attr('data-effect');
				}
			},
			closeOnContentClick: true,
			midClick: true // allow opening popup on middle mouse click. Always set it to true if you don't provide alternative source.
		});
	});

	/* Cart header drop down */
	$('.dropdown-menu').on("click", function (e) {
		e.stopPropagation();
	});
	$('ul#top_tools li .dropdown').hover(function () {
		$(this).find('.dropdown-menu').stop(true, true).delay(50).fadeIn(300);
	}, function () {
		$(this).find('.dropdown-menu').stop(true, true).delay(50).fadeOut(300);
	});

	/* Scroll to top*/
	var pxShow = 800; // height on which the button will show
	var scrollSpeed = 500; // how slow / fast you want the button to scroll to top.

	$(window).scroll(function(){
	 if($(window).scrollTop() >= pxShow){
		$("#toTop").addClass('visible');
	 } else {
		$("#toTop").removeClass('visible');
	 }
	});

	$('#toTop').on('click', function(){
	 $('html, body').animate({scrollTop:0}, scrollSpeed);
	 return false;
	});

	// $(document).ready(function() {
	$(".numbers-row").append('<div class="inc button_inc">+</div><div class="dec button_inc">-</div>');
	$(".numbers-row input").on("input", function () {
	  var $input = $(this);
	  var id = $input.attr('id');
	  var newVal = parseFloat($input.val());
	  $(".autoValue#" + id).text(newVal);
	});
	function formatNumberForDisplay(number) {
    const numberFormatOptions = {
        // minimumFractionDigits: 2,
      useGrouping: true,
      maximumFractionDigits: 2, // Optional, limits decimal places
    };
    return number.toLocaleString('en-US', numberFormatOptions);
	}

	$(".button_inc").on("click", function () {
	    let $button = $(this);
	    let $row = $button.closest(".numbers-row");
	    let $input = $row.find("input");
	    let id = $input.attr('id');
	    let oldValue = parseFloat($input.val());
	    let free_night = parseFloat($(".freeNightValue").text().replace(/,/g, ''));
	    let breakfast = parseFloat($(".breakfast").text().replace(/,/g, ''));
	    let breakfast_sh = parseFloat($(".breakfast_sh").text().replace(/,/g, ''));
	    let upgrade_charge = parseFloat($(".upgrade_charge").text().replace(/,/g, ''));
	    let double_bed = parseFloat($(".double_bed").text().replace(/,/g, ''));
	    let single_bed_sh = parseFloat($(".single_bed_sh").text().replace(/,/g, ''));
	    let single_bed_canggu = parseFloat($(".single_bed_canggu").text().replace(/,/g, ''));
	    let single_bed = parseFloat($(".single_bed").text().replace(/,/g, ''));
	    let upgrade_to_family_suite = parseFloat($(".upgrade_to_family_suite").text().replace(/,/g, ''));

			let values = {
				remainFree:0,
				breakfastValue:0,
				breakfastValue_sh:0,
				upgrade_chargeValue:0,
				double_bedValue:0,
				upgrade_to_family_suiteValue:0,
				single_bedValue:0,
				single_bedValue_sh:0,
				free_night_result:0,
			}

	    if ($button.text() == "+") {
        if (oldValue < $input.attr('max')) {
					var newVal = oldValue + 1;
					values.remainFree = free_night - 1;
          values.breakfastValue = breakfast + 151250;
          values.breakfastValue_sh = breakfast_sh + 200000;
          values.double_bedValue = double_bed + 400000;
          values.single_bedValue = single_bed + 250000;
          values.single_bedValue_sh = single_bed_sh + 500000;
          values.upgrade_to_family_suiteValue = upgrade_to_family_suite + 750000;
					if ($input.attr('name')==="free_night") {
						if ($( "input[name='free_night']" ).val() + 1 > 0) {
							values.upgrade_chargeValue = upgrade_charge + 500000
						}
					}
        }else{
					return
				}
	    } else {
        if (oldValue > 0) {
          var newVal = oldValue - 1;
          values.remainFree = free_night + 1;
          values.breakfastValue = breakfast - 151250;
					values.breakfastValue_sh = breakfast_sh - 200000;
          values.double_bedValue = double_bed - 400000;
          values.single_bedValue = single_bed - 250000;
					values.single_bedValue_sh = single_bed_sh - 500000;
					values.upgrade_to_family_suiteValue = upgrade_to_family_suite - 750000;
					if ($input.attr('name')==="free_night") {
						if ($( "input[name='free_night']" ).val() + 1 > 0) {
							values.upgrade_chargeValue = upgrade_charge - 500000
						}
					}

        } else {
          values.breakfastValue = breakfast;
          values.breakfastValue_sh = breakfast_sh;
          values.double_bedValue = double_bed;
          values.single_bedValue = single_bed;
					values.single_bedValue_sh = single_bed_sh;
          values.remainFree = free_night;
					values.upgrade_to_family_suiteValue = upgrade_to_family_suite
					values.upgrade_chargeValue = upgrade_charge
          newVal = 0;
        }
	    }

			//update input
			$input.val(newVal);

	    // Format the numbers for display
	    values.remainFree = formatNumberForDisplay(values.remainFree);
	    values.breakfastValue = formatNumberForDisplay(values.breakfastValue);
	    values.breakfastValue_sh = formatNumberForDisplay(values.breakfastValue_sh);
	    values.upgrade_chargeValue = formatNumberForDisplay(values.upgrade_chargeValue);
	    values.double_bedValue = formatNumberForDisplay(values.double_bedValue);
	    values.single_bedValue = formatNumberForDisplay(values.single_bedValue);
	    values.single_bedValue_sh = formatNumberForDisplay(values.single_bedValue_sh);
	    values.upgrade_to_family_suiteValue = formatNumberForDisplay(values.upgrade_to_family_suiteValue);

			// console.log(upgrade_charge,values.upgrade_chargeValue,$(".upgrade_charge#" + id));

	    // Update the associated autoValue element
	    $(".freeNightValue#" + id).text(values.remainFree);
	    $(".upgrade_to_family_suite#" + id).text(values.upgrade_to_family_suiteValue);
	    $(".breakfast#" + id).text(values.breakfastValue);
	    $(".breakfast_sh#" + id).text(values.breakfastValue_sh);
	    $(".upgrade_charge#upgrade_charge").text(values.upgrade_chargeValue);
	    $(".double_bed#" + id).text(values.double_bedValue);
	    $(".single_bed#" + id).text(values.single_bedValue);
	    $(".single_bed_sh#" + id).text(values.single_bedValue_sh);
	    $(".autoValue#" + id).text(newVal);
	});

});

/* Cat nav onclick active */
$('ul#cat_nav li a').on('click', function () {
	$('ul#cat_nav li a.active').removeClass('active');
	$(this).addClass('active');
});

/* Map filter onclick active */
$('#map_filter ul li a').on('click', function () {
	$('#map_filter ul li a.active').removeClass('active');
	$(this).addClass('active');
});

/* Input range slider */
$(function () {
	'use strict';
	$("#range").ionRangeSlider({
		hide_min_max: true,
		keyboard: true,
		min: 0,
		max: 150,
		from: 30,
		to: 100,
		type: 'double',
		step: 1,
		prefix: "$",
		grid: true
	});

});

/* Footer reveal */
if ($(window).width() >= 768) {
	$('footer.revealed').footerReveal({
	shadow: false,
	opacity:0.6,
	zIndex: 0
});
}

/* Search */
$(".search-overlay-menu-btn").on("click", function (a) {
$('body').addClass('has-fullscreen-modal')
$(".search-overlay-menu").addClass("open"), $('.search-overlay-menu > form > input[type="search"]').focus()}),
$(".search-overlay-close").on("click", function (a) {
$(".search-overlay-menu").removeClass("open")
$('body').removeClass('has-fullscreen-modal')
}),
$(".search-overlay-menu, .search-overlay-menu .search-overlay-close").on("click keyup", function (a) {
	(a.target == this || "search-overlay-close" == a.target.className || 27 == a.keyCode) && $(this).removeClass("open")
});

/* Date and time picker v2 */
$('.booking_date').dateDropper();
$('.booking_time').timeDropper({
	setCurrentTime: false,
	meridians: true,
	primaryColor: "#e74e84",
	borderColor: "#e74e84",
	minutesInterval: '15'
});

/* Modal Sign In */
$('#access_link').magnificPopup({
	type: 'inline',
	fixedContentPos: true,
	fixedBgPos: true,
	overflowY: 'auto',
	closeBtnInside: true,
	preloader: false,
	midClick: true,
	removalDelay: 300,
	mainClass: 'my-mfp-zoom-in'
});

/* Show Password */
$('#password').hidePassword('focus', {
	toggle: {
		className: 'my-toggle'
	}
});

/* Forgot Password */
$("#forgot").click(function () {
	$("#forgot_pw").fadeToggle("fast");
});

/* Check box modal */
$('#remember-me').iCheck({
	checkboxClass: 'icheckbox_square-grey',
	radioClass: 'iradio_square-grey'
});

/* Opacity mask */
	$('.opacity-mask').each(function(){
		$(this).css('background-color', $(this).attr('data-opacity-mask'));
	});

/* Carousel home */
$("#carousel-home .owl-carousel").on("initialized.owl.carousel", function() {
    setTimeout(function() {
        $("#carousel-home .owl-carousel .owl-item.active .owl-slide-animated").addClass("is-transitioned");
        $("section").show();
    }, 200);
});

const $owlCarousel = $("#carousel-home .owl-carousel").owlCarousel({
    items: 1,
    loop: true,
    nav: false,
    dots: true,
    responsive: {
        0: {
            dots: false
        },
        767: {
            dots: false
        },
        768: {
            dots: true
        }
    }
});

$owlCarousel.on("changed.owl.carousel", function(e) {
    $(".owl-slide-animated").removeClass("is-transitioned");
    const $currentOwlItem = $(".owl-item").eq(e.item.index);
    $currentOwlItem.find(".owl-slide-animated").addClass("is-transitioned");
});

$owlCarousel.on("resize.owl.carousel", function() {
    setTimeout(function() {}, 50);
});

// Carousel
	$('.list_carousel').owlCarousel({
		center: false,
		items: 2,
		loop: false,
		margin: 0,
		dots:false,
		nav: true,
        navText: ["<i class='arrow_carrot-left'></i>","<i class='arrow_carrot-right'></i>"],
		responsive: {
			0: {
				nav: false,
				dots:true,
				items: 1
			},
			768: {
				nav: false,
				dots:true,
				items: 2
			},
			1024: {
				items: 3
			}
		}
	});

// Carousel
	$('.carousel_item').owlCarousel({
		center: false,
		items: 1,
		lazyLoad:true,
		loop: false,
		margin: 0,
		dots:false,
		nav: true,
        navText: ["<i class='arrow_carrot-left'></i>","<i class='arrow_carrot-right'></i>"]
	});

// Panel Dropdown
    function close_panel_dropdown() {
		$('.panel-dropdown').removeClass("active");
    }
    $('.panel-dropdown a').on('click', function(e) {
		if ( $(this).parent().is(".active") ) {
            close_panel_dropdown();
        } else {
            close_panel_dropdown();
            $(this).parent().addClass('active');
        }
        e.preventDefault();
    });

 // Closes dropdown on click outside the conatainer
	var mouse_is_inside = false;

	$('.panel-dropdown').hover(function(){
	    mouse_is_inside=true;
	}, function(){
	    mouse_is_inside=false;
	});

	$("body").mouseup(function(){
	    if(! mouse_is_inside) close_panel_dropdown();
	});

/* JOY */
$('.property_link').magnificPopup({
	type: 'inline',
	fixedContentPos: true,
	fixedBgPos: true,
	overflowY: 'auto',
	closeBtnInside: true,
	preloader: false,
	midClick: true,
	removalDelay: 300,
	mainClass: 'my-mfp-zoom-in'
});

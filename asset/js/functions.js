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

	/* Hamburger icon */
	// var toggles = document.querySelectorAll(".cmn-toggle-switch");
	// for (var i = toggles.length - 1; i >= 0; i--) {
	// 	var toggle = toggles[i];
	// 	toggleHandler(toggle);
	// };
	// function toggleHandler(toggle) {
	// 	toggle.addEventListener("click", function (e) {
	// 		e.preventDefault();
	// 		(this.classList.contains("active") === true) ? this.classList.remove("active"): this.classList.add("active");
	// 	});
	// };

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

	  // Update the associated autoValue element
	  $(".autoValue#" + id).text(newVal);
	});
	// $(".button_inc").on("click", function () {
	// 	let $button = $(this);
	//   let $row = $button.closest(".numbers-row");
	//   let $input = $row.find("input");
	//   let id = $input.attr('id');
	//   let oldValue = parseFloat($input.val());
	// 	let free_night = parseFloat($(".freeNightValue").text());
	// 	let breakfast = parseFloat($(".breakfast").text());
	// 	let double_bed = parseFloat($(".double_bed").text());
	// 	let single_bed = parseFloat($(".single_bed").text());
	//
	//   if ($button.text() == "+") {
	//     var newVal = oldValue + 1;
	// 		var remainFree = free_night - 1;
	// 		var breakfastValue = breakfast + 175000;
	// 		var double_bedValue = double_bed + 400000;
	// 		var single_bedValue = single_bed + 250000;
	//   } else {
	//     // Don't allow decrementing below zero
	// 		if (oldValue > 0) { // Changed from `oldValue > 1` to prevent going below zero
	//       var newVal = oldValue - 1;
	// 			remainFree = free_night + 1;
	// 			breakfastValue = breakfast - 175000;
	// 			double_bedValue = double_bed - 400000;
	// 			single_bedValue = single_bed - 250000;
	//     } else {
	// 			breakfastValue = breakfast;
	// 			double_bedValue = double_bed;
	// 			single_bedValue = single_bed;
	// 			remainFree = free_night;
	//       newVal = 0;
	//     }
	//   }
	//
	//   // Update the associated input field
	//   $input.val(newVal);
	//
	//   // Update the associated autoValue element
	// 	$(".freeNightValue#"+id).text(remainFree)
	// 	$(".breakfast#"+id).text(breakfastValue)
	// 	$(".double_bed#"+id).text(double_bedValue)
	// 	$(".single_bed#"+id).text(single_bedValue)
	//   $(".autoValue#" + id).text(newVal);
	// });
	// $(".button_inc").on("click", function () {
	//     let $button = $(this);
	//     let $row = $button.closest(".numbers-row");
	//     let $input = $row.find("input");
	//     let id = $input.attr('id');
	//     let oldValue = parseFloat($input.val());
	//     let free_night = parseFloat($(".freeNightValue").text());
	//     let breakfast = parseFloat($(".breakfast").text());
	//     let double_bed = parseFloat($(".double_bed").text());
	//     let single_bed = parseFloat($(".single_bed").text());
	//
	//     let remainFree, breakfastValue, double_bedValue, single_bedValue;
	//
	//     if ($button.text() == "+") {
	//         if (oldValue < 1) {
	//             var newVal = oldValue + 1;
	//             remainFree = free_night - 1;
	//             breakfastValue = breakfast + 175000;
	//             double_bedValue = double_bed + 400000;
	//             single_bedValue = single_bed + 250000;
	//         } else {
	//             // Do nothing if the value is already 1
	//             return;
	//         }
	//     } else {
	//         if (oldValue > 0) {
	//             var newVal = oldValue - 1;
	//             remainFree = free_night + 1;
	//             breakfastValue = breakfast - 175000;
	//             double_bedValue = double_bed - 400000;
	//             single_bedValue = single_bed - 250000;
	//         } else {
	//             breakfastValue = breakfast;
	//             double_bedValue = double_bed;
	//             single_bedValue = single_bed;
	//             remainFree = free_night;
	//             newVal = 0;
	//         }
	//     }
	//
	//     // Update the associated input field
	//     $input.val(newVal);
	//
	//     // Update the associated autoValue element
	//     $(".freeNightValue#" + id).text(remainFree)
	//     $(".breakfast#" + id).text(breakfastValue)
	//     $(".double_bed#" + id).text(double_bedValue)
	//     $(".single_bed#" + id).text(single_bedValue)
	//     $(".autoValue#" + id).text(newVal);
	// });
	// Function to format numbers for display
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
	    let breakfast_canggu = parseFloat($(".breakfast_canggu").text().replace(/,/g, ''));
	    let double_bed = parseFloat($(".double_bed").text().replace(/,/g, ''));
	    let single_bed = parseFloat($(".single_bed").text().replace(/,/g, ''));
	    let free_night_value = parseFloat($(".free_night_value").text().replace(/,/g, ''));

	    let remainFree, breakfastValue, breakfast_cangguValue,double_bedValue, single_bedValue,free_night_result;

	    if ($button.text() == "+") {
        if (oldValue < $input.attr('max')) {
          var newVal = oldValue + 1;
          remainFree = free_night - 1;
          breakfastValue = breakfast + 175000;
          breakfast_cangguValue = breakfast_canggu + 175000;
          double_bedValue = double_bed + 400000;
          single_bedValue = single_bed + 250000;
            // free_night_result = free_night_value - free_night_value;
        }else{
					return
				}
	    } else {
        if (oldValue > 0) {
          var newVal = oldValue - 1;
          remainFree = free_night + 1;
          breakfastValue = breakfast - 175000;
					breakfast_cangguValue = breakfast_canggu + 175000;
          double_bedValue = double_bed - 400000;
          single_bedValue = single_bed - 250000;
        } else {
          breakfastValue = breakfast;
					breakfast_cangguValue = breakfast_canggu;
          double_bedValue = double_bed;
          single_bedValue = single_bed;
          remainFree = free_night;
          newVal = 0;
        }
	    }

	    // Update the input field without formatting
	    $input.val(newVal);

	    // Format the numbers for display
	    remainFree = formatNumberForDisplay(remainFree);
	    breakfastValue = formatNumberForDisplay(breakfastValue);
	    breakfast_cangguValue = formatNumberForDisplay(breakfast_cangguValue);
	    double_bedValue = formatNumberForDisplay(double_bedValue);
	    single_bedValue = formatNumberForDisplay(single_bedValue);

	    // Update the associated autoValue element
	    $(".freeNightValue#" + id).text(remainFree);
	    $(".breakfast#" + id).text(breakfastValue);
	    $(".breakfast_canggu#" + id).text(breakfastValue);
	    $(".double_bed#" + id).text(double_bedValue);
	    $(".single_bed#" + id).text(single_bedValue);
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

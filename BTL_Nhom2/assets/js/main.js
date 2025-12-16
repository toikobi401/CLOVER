$(document).ready(function() {
    // Kiểm tra nếu jQuery được tải
    if (typeof jQuery === 'undefined') {
        console.error('jQuery không được tải! Vui lòng kiểm tra include jQuery.');
        return;
    }

    // Khởi tạo slideshow
    $('.slideshow-container').slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 3000,
        dots: true,
        arrows: false,
        fade: true,
        lazyLoad: 'ondemand'
    });

    // Xử lý countdown cho hot deal
    function startCountdown($element) {
        // Lấy ngày hết hạn từ data-expiry
        const expiryDateStr = $element.data('expiry');
        if (!expiryDateStr) {
            console.warn('Không tìm thấy data-expiry trong .hot-deal-countdown.');
            $element.find('.countdown-days, .countdown-hours, .countdown-minutes, .countdown-seconds').text('00');
            return;
        }

        const expiryDate = new Date(expiryDateStr).getTime();
        if (isNaN(expiryDate)) {
            console.error('Định dạng data-expiry không hợp lệ:', expiryDateStr);
            $element.find('.countdown-days, .countdown-hours, .countdown-minutes, .countdown-seconds').text('00');
            return;
        }

        // Cập nhật countdown mỗi giây
        const countdownInterval = setInterval(function() {
            const now = new Date().getTime();
            const distance = expiryDate - now;

            if (distance < 0) {
                clearInterval(countdownInterval);
                $element.find('.countdown-days, .countdown-hours, .countdown-minutes, .countdown-seconds').text('00');
                console.log('Khuyến mãi đã hết hạn.');
                return;
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            $element.find('.countdown-days').text(days.toString().padStart(2, '0'));
            $element.find('.countdown-hours').text(hours.toString().padStart(2, '0'));
            $element.find('.countdown-minutes').text(minutes.toString().padStart(2, '0'));
            $element.find('.countdown-seconds').text(seconds.toString().padStart(2, '0'));
        }, 1000);
    }

    // Khởi động countdown nếu có
    const $hotDealCountdown = $('.hot-deal-countdown');
    if ($hotDealCountdown.length) {
        startCountdown($hotDealCountdown);
    }

    // Hàm khởi tạo Slick Slider cho tab
    function initializeSlick($tab) {
        const $slickElement = $tab.find('.products-slick');
        if ($slickElement.length === 0) {
            console.warn('Không tìm thấy .products-slick trong tab:', $tab.attr('id'));
            return;
        }

        $slickElement.slick({
            slidesToShow: 5,
            slidesToScroll: 1,
            infinite: false,
            arrows: true,
            dots: false,
            draggable: true,
            swipe: true,
            swipeToSlide: true,
            touchThreshold: 10,
            prevArrow: '<button type="button" class="slick-prev"><i class="fas fa-chevron-left"></i></button>',
            nextArrow: '<button type="button" class="slick-next"><i class="fas fa-chevron-right"></i></button>',
            lazyLoad: 'ondemand',
            responsive: [
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 4
                    }
                },
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 3
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 576,
                    settings: {
                        slidesToShow: 1
                    }
                }
            ]
        });

        // Thêm hỗ trợ lăn chuột (mousewheel) để cuộn ngang
        $slickElement.on('mousewheel', function(event) {
            event.preventDefault();
            if ($slickElement.hasClass('slick-initialized')) {
                const currentSlide = $slickElement.slick('slickCurrentSlide');
                const totalSlides = $slickElement.slick('getSlick').slideCount;
                const slidesToShow = $slickElement.slick('getOption', 'slidesToShow');

                if (event.deltaY > 0 && currentSlide > 0) {
                    $slickElement.slick('slickPrev');
                } else if (event.deltaY < 0 && currentSlide < totalSlides - slidesToShow) {
                    $slickElement.slick('slickNext');
                }
            }
        });

        // Làm mới slider khi khởi tạo
        $slickElement.on('init reInit', function(event, slick) {
            setTimeout(function() {
                $slickElement.slick('refresh');
                $slickElement.slick('setPosition');
            }, 100);
        });
    }

    // Khởi tạo Slick Slider cho tab active ban đầu
    $('.tab-pane.active').each(function() {
        initializeSlick($(this));
    });

    // Khởi tạo Slick Slider cho Trái cây nổi bật và Rau củ nổi bật
    $('.products-widget-slick').each(function() {
        $(this).slick({
            slidesToShow: 4,
            slidesToScroll: 1,
            infinite: false,
            arrows: true,
            dots: false,
            prevArrow: '<button type="button" class="slick-prev"><i class="fas fa-chevron-left"></i></button>',
            nextArrow: '<button type="button" class="slick-next"><i class="fas fa-chevron-right"></i></button>',
            lazyLoad: 'ondemand',
            responsive: [
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 3
                    }
                },
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 576,
                    settings: {
                        slidesToShow: 1
                    }
                }
            ]
        });
    });

    // Xử lý chuyển tab
    $('.section-tab-nav a').on('click', function(e) {
        e.preventDefault();
        const target = $(this).attr('href');
        const $targetTab = $(target);
        const $parentSection = $(this).closest('.section');

        // Ẩn tất cả tab và bỏ lớp active
        $parentSection.find('.tab-pane').removeClass('active');
        $parentSection.find('.section-tab-nav li').removeClass('active');

        // Hiển thị tab được chọn
        $targetTab.addClass('active');
        $(this).parent().addClass('active');

        // Hủy Slick Slider cũ (nếu có) và khởi tạo lại
        const $slideElement = $targetTab.find('.products-slick');
        if ($slideElement.hasClass('slick-initialized')) {
            $slideElement.slick('unslick');
        }

        initializeSlick($targetTab);

        // Làm mới slider sau khi chuyển tab
        setTimeout(function() {
            if ($slideElement.hasClass('slick-initialized')) {
                $slideElement.slick('refresh');
                $slideElement.slick('setPosition');
            }
        }, 100);
    });
});
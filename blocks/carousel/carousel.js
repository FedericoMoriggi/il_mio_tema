
$('.carousel').on('init', function(event, slick){
    $('.slick-prev').remove();
});

$('.carousel').slick({
    infinite: true,
    slidesToShow: 1,
    slidesToScroll: 1
});


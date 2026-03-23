
var $scrollable = $('.scrollable-menu');
var scrollAmount = 50;

function moveRight() {
    if ($scrollable[0].scrollWidth - $scrollable.scrollLeft() > $scrollable.outerWidth()) {
        $scrollable.scrollLeft($scrollable.scrollLeft() + scrollAmount);
    }

    if(Math.round($scrollable.outerWidth()) == $scrollable[0].scrollWidth - $scrollable.scrollLeft()){
        $('.rightNav').html('<span id="goLeft"><i class="fa fa-angle-left"> back</i></span>');
    }
}

function moveLeft() {
    if ($scrollable.scrollLeft() > 0) {
        $scrollable.scrollLeft($scrollable.scrollLeft() - scrollAmount);
    }else{
        $('.rightNav').html('<span id="goRight">more <i class="fa fa-angle-right"></i></span>');
    }
}

$("body").keydown(function (e) {
    if ((e.keyCode || e.which) == 37) {
        moveLeft();
    }
    if ((e.keyCode || e.which) == 39) {
        moveRight();
    }
});

$scrollable.bind('mousewheel', function (e) {
    if (e.originalEvent.wheelDelta / 120 > 0) {
        moveLeft();
    } else {
        moveRight();
    }
});

// push button navigation
$('body').on('click','#goLeft',function(e) {
    moveLeft();
})
$('body').on('click','#goRight',function(e) {
    moveRight();
})
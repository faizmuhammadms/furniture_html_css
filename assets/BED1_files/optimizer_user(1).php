$(function(){
     $("#product-list .list ul li .text-box .color-chip .color").each(function () {
         $(this).find('span').each(function (index, item) {
            $(this).attr('data-id','count'+index);
        });
    });
    $("#product-list .list ul li .img-box a").each(function () {
         $(this).find('img').each(function (index, item) {
            $(this).attr('id','count'+index);
        });
    });

    $("#product-list .list ul li .text-box .color-chip .color span").click(function(){ 
        $(this).parents("#product-list .list ul li").find(".img-box img").removeClass('active');
        $(this).parents("#product-list .list ul li").find("#"+$(this).data('id')).addClass('active');
    });
    $("#product-list .filter-bottom .l-b .input-box label").addClass('en');




    
    $("#product-list .list ul li.Perfumes a").each(function () {
        var AF = $(this).attr('href');
        var hreFP = AF.replace( /detail/gi, 'detail_2');
        $(this).prop('href', hreFP)
    });
    $("#product-list .list ul li.Atmospheres a").each(function () {
        var AF = $(this).attr('href');
        var hreFP = AF.replace( /detail/gi, 'detail_2');
        $(this).prop('href', hreFP)
    });
    $("#product-list .filter-top").click(function(){ 
        $("#product-list .filter-bottom").slideToggle(300);
    });
    $("#product-list .list .isotope-pager a:first-child").addClass("active");
    $(window).resize(function () {
        
        
        $("#product-list .list .isotope-pager a").click(function(){ 
            $("#product-list .list .isotope-pager a").removeClass("active");
            $(this).addClass("active");
            $('html, body').animate({scrollTop: 600 }, 0);
        });
    }).resize();
    

    var mee = $("#product-list .filter-top .r-b p").text();
    var meee = mee.replace(/\s/gi, "");
    var selector3 = "#header .header-box .l-b a:contains("+meee+")";
    $(selector3).addClass("active");
});


$('#header #h_menu ul.big_menu li span').click(function () {
    
    var Noindex =  $(this).parent('li').index();
    
    $('#header #h_menu').addClass('on');
    $('#header #h_menu ul.big_menu li span').removeClass('on');
    $(this).addClass('on'); 
    $('#header #h_menu .middle_menu ul').removeClass('on');
    $('#header #h_menu .middle_menu ul').eq(Noindex).addClass('on');
    
});
$('#header #h_menu .middle_menu .back').click(function () { 
    $('#header #h_menu .middle_menu ul').removeClass('on');  
    $('#header #h_menu ul.big_menu li span').removeClass('on'); 
    $('#header #h_menu').removeClass('on');
});

$(document).ready(function() {  
    $('fieldset p').each( function(){
        var titText = $(this).children('label').text();
            
        $(this).children('input').attr('placeholder', titText);
    }); 

    $('.ec-base-product .description .spec li').each(function () { 
        if($(this).text()==''){
             $(this).hide();
        }; 
        if($(this).children('.title').children('span').text()=='상품요약정보'){
             $(this).hide();
            
            var Desc = $(this).children('span').text();
             $(this).parent('.spec').parent('.description').children('.name').append('<p>'+Desc+'</p>');
        }; 
    }); 
});

window.addEventListener('load', function() {
    scrollEF(); 
});
$(window).resize(function() { 
    scrollEF();
}); 
$(window).scroll(function() {
    scrollEF();
});
 

	 function scrollEF() { 
        $('.fadeIn').each(function(){
            var outerHeight = $(this).outerHeight();
            var bottom_of_object = $(this).offset().top + outerHeight/5;
            var bottom_of_window = $(window).scrollTop() + $(window).height();
         
            if( bottom_of_window > bottom_of_object ){
                $(this).addClass('fadeOn'); 
            }else{
                $(this).removeClass('fadeOn'); 
            }
        });  
        $('.fadeDown').each(function(){
            var outerHeight = $(this).outerHeight();
            var bottom_of_object = $(this).offset().top + outerHeight/5;
            var bottom_of_window = $(window).scrollTop() + $(window).height();
         
            if( bottom_of_window > bottom_of_object ){
                $(this).addClass('fadeOn'); 
            }else{
                $(this).removeClass('fadeOn'); 
            }
        });  
	 }

 
window.addEventListener('load', function() {
    common();  
});
$(window).resize(function() {
    common();    
});

function common() {  
    var fHeight = $('#footer').height(); 
    $('#contents').css({'min-height':'calc(100vh - '+(fHeight)+'px)'});   
}

/**
 * 움직이는 배너 Jquery Plug-in
 * @author  cafe24
 */

(function($){

    $.fn.floatBanner = function(options) {
        options = $.extend({}, $.fn.floatBanner.defaults , options);

        return this.each(function() {
            var aPosition = $(this).position();
            var jbOffset = $(this).offset();
            var node = this;

            $(window).on('scroll', function() {
                var _top = $(document).scrollTop();
                _top = (aPosition.top < _top) ? _top : aPosition.top;

                setTimeout(function () {
                    var newinit = $(document).scrollTop();

                    if ( newinit > jbOffset.top ) {
                        _top -= jbOffset.top;
                        var container_height = $("#wrap").height();
                        var quick_height = $(node).height();
                        var cul = container_height - quick_height;
                        if(_top > cul){
                            _top = cul;
                        }
                    } else {
                        _top = 0;
                    }

                    $(node).stop().animate({top: _top}, options.animate);
                }, options.delay);
            });
        });
    };

    $.fn.floatBanner.defaults = {
        'animate'  : 500,
        'delay'    : 500
    };

})(jQuery);

/**
 * 문서 구동후 시작
 */
$(function(){
    $('#banner:visible, #quick:visible').floatBanner();

    //placeholder
    $(".ePlaceholder input, .ePlaceholder textarea").each(function(i){
        var placeholderName = $(this).parents().attr('title');
        $(this).attr("placeholder", placeholderName);
    });
    /* placeholder ie8, ie9 */
    $.fn.extend({
        placeholder : function() {
            //IE 8 버전에는 hasPlaceholderSupport() 값이 false를 리턴
           if (hasPlaceholderSupport() === true) {
                return this;
            }
            //hasPlaceholderSupport() 값이 false 일 경우 아래 코드를 실행
            return this.each(function(){
                var findThis = $(this);
                var sPlaceholder = findThis.attr('placeholder');
                if ( ! sPlaceholder) {
                   return;
                }
                findThis.wrap('<label class="ePlaceholder" />');
                var sDisplayPlaceHolder = $(this).val() ? ' style="display:none;"' : '';
                findThis.before('<span' + sDisplayPlaceHolder + '>' + sPlaceholder + '</span>');
                this.onpropertychange = function(e){
                    e = event || e;
                    if (e.propertyName == 'value') {
                        $(this).trigger('focusout');
                    }
                };
                //공통 class
                var agent = navigator.userAgent.toLowerCase();
                if (agent.indexOf("msie") != -1) {
                    $(".ePlaceholder").css({"position":"relative"});
                    $(".ePlaceholder span").css({"position":"absolute", "padding":"0 4px", "color":"#878787"});
                    $(".ePlaceholder label").css({"padding":"0"});
                }
            });
        }
    });

    $(':input[placeholder]').placeholder(); //placeholder() 함수를 호출

    //클릭하면 placeholder 숨김
    $('body').on('click', '.ePlaceholder span', function(){
        $(this).hide();
    });

    //input창 포커스 인 일때 placeholder 숨김
    $('body').on('focusin', '.ePlaceholder :input', function(){
        $(this).prev('span').hide();
    });

    //input창 포커스 아웃 일때 value 가 true 이면 숨김, false 이면 보여짐
    $('body').on('focusout', '.ePlaceholder :input', function(){
        if (this.value) {
            $(this).prev('span').hide();
        } else {
            $(this).prev('span').show();
        }
    });

    //input에 placeholder가 지원이 되면 true를 안되면 false를 리턴값으로 던져줌
    function hasPlaceholderSupport() {
        if ('placeholder' in document.createElement('input')) {
            return true;
        } else {
            return false;
        }
    }
});

/**
 *  썸네일 이미지 엑박일경우 기본값 설정
 */
$(window).on('load', function() {
    $("img.thumb,img.ThumbImage,img.BigImage").each(function($i,$item){
        var $img = new Image();
        $img.onerror = function () {
            $item.src="//img.echosting.cafe24.com/thumb/img_product_big.gif";
        }
        $img.src = this.src;
    });
});

/**
 *  tooltip
 */
$('.eTooltip').each(function(i){
    $(this).find('.btnClose').attr('tabIndex','-1');
});
//tooltip input focus
$('.eTooltip').find('input').on('focus', function() {
    var targetName = returnTagetName(this);
    targetName.siblings('.ec-base-tooltip').show();
});
$('.eTooltip').find('input').on('focusout', function() {
    var targetName = returnTagetName(this);
    targetName.siblings('.ec-base-tooltip').hide();
});
function returnTagetName(_this){
    var ePlacename = $(_this).parent().attr("class");
    var targetName;
    if(ePlacename == "ePlaceholder"){ //ePlaceholder 대응
        targetName = $(_this).parents();
    }else{
        targetName = $(_this);
    }
    return targetName;
}

/**
 *  eTab
 */
$("body").on("click", ".eTab a", function(e){
    // 클릭한 li 에 selected 클래스 추가, 기존 li에 있는 selected 클래스는 삭제.
    var _li = $(this).parent("li").addClass("selected").siblings().removeClass("selected"),
    _target = $(this).attr("href"),
    _siblings = $(_target).attr("class"),
    _arr = _siblings.split(" "),
    _classSiblings = "."+_arr[0];

    //클릭한 탭에 해당하는 요소는 활성화, 기존 요소는 비활성화 함.
    $(_target).show().siblings(_classSiblings).hide();


    //preventDefault 는 a 태그 처럼 클릭 이벤트 외에 별도의 브라우저 행동을 막기 위해 사용됨.
    e.preventDefault();
});



//window popup script
function winPop(url) {
    window.open(url, "popup", "width=300,height=300,left=10,top=10,resizable=no,scrollbars=no");
}
/**
 * document.location.href split
 * return array Param
 */
function getQueryString(sKey)
{
    var sQueryString = document.location.search.substring(1);
    var aParam       = {};

    if (sQueryString) {
        var aFields = sQueryString.split("&");
        var aField  = [];
        for (var i=0; i<aFields.length; i++) {
            aField = aFields[i].split('=');
            aParam[aField[0]] = aField[1];
        }
    }

    aParam.page = aParam.page ? aParam.page : 1;
    return sKey ? aParam[sKey] : aParam;
};

$(function(){
    // tab
    $.eTab = function(ul){
        $(ul).find('a').on('click', function(){
            var _li = $(this).parent('li').addClass('selected').siblings().removeClass('selected'),
                _target = $(this).attr('href'),
                _siblings = '.' + $(_target).attr('class');
            $(_target).show().siblings(_siblings).hide();
            return false
        });
    }
    if ( window.call_eTab ) {
        call_eTab();
    };
});



(function($){
$.fn.extend({
    center: function() {
        this.each(function() {
            var
                $this = $(this),
                $w = $(window);
            $this.css({
                position: "absolute",
                top: ~~(($w.height() - $this.outerHeight()) / 2) + $w.scrollTop() + "px",
                left: ~~(($w.width() - $this.outerWidth()) / 2) + $w.scrollLeft() + "px"
            });
        });
        return this;
    }
});
$(function() {
    var $container = function(){/*
<div id="modalContainer">
    <iframe id="modalContent" scroll="0" scrolling="no" frameBorder="0"></iframe>
</div>');
*/}.toString().slice(14,-3);
    $('body')
    .append($('<div id="modalBackpanel"></div>'))
    .append($($container));
    function closeModal () {
        $('#modalContainer').hide();
        $('#modalBackpanel').hide();
    }
    $('#modalBackpanel').click(closeModal);
    zoom = function ($piProductNo, $piCategoryNo, $piDisplayGroup) {
        var $url = '/product/image_zoom.html?product_no=' + $piProductNo + '&cate_no=' + $piCategoryNo + '&display_group=' + $piDisplayGroup;
        $('#modalContent').attr('src', $url);
        $('#modalContent').bind("load",function(){
            $(".header .close",this.contentWindow.document.body).bind("click", closeModal);
        });
        $('#modalBackpanel').css({width:$("body").width(),height:$("body").height(),opacity:.4}).show();
        $('#modalContainer').center().show();
    }
});
})(jQuery);
$(function(){
   // hover 이벤트 처리
   $(".hover").hover(
       function() { 
           const id = $(this).data('id');
           
           // 검색창이 열려있다면 닫기
           if($("#search-box").hasClass('open')) {
               $("#search-box").removeClass('open');
               $("#header-pc").removeClass('search-active');
           }
           
           // 이전 메뉴 상태 초기화
           $(".header-box.hover").removeClass('open');
           $(".hover").removeClass('open');
           
           // 현재 메뉴 활성화
           $('#header-pc').addClass('open');
           $(this).addClass('open');
           $("#" + id).addClass('open');
           $('.header-bg').show();
       }
   );

   // header-box hover 이벤트
   $(".header-box.hover").hover(
       function() {
           $(this).addClass('open');
           $('#header-pc').addClass('open');
           $('.header-bg').show();
       },
       function(event) {
           if (!$(event.relatedTarget).closest('.hover').length && !$(event.relatedTarget).closest('.header-box.hover').length) {
               // 검색창이 열려있지 않을 때만 배경을 숨김
               if(!$("#search-box").hasClass('open')) {
                   $(".header-box.hover").removeClass('open');
                   $(".hover").removeClass('open');
                   $('#header-pc').removeClass('open');
                   $('.header-bg').hide();
               }
           }
       }
   );

   // 헤더 영역 전체에 대한 mouseleave 이벤트
   $("#header-pc").mouseleave(function(event) {
       // 마우스가 헤더 영역을 완전히 벗어났을 때 모든 것을 닫음
       if (!$(event.relatedTarget).closest('#header-pc').length) {
           // 검색창이 열려있지 않을 때만 배경을 숨김
           if(!$("#search-box").hasClass('open')) {
               $(".header-box.hover").removeClass('open');
               $(".hover").removeClass('open');
               $('#header-pc').removeClass('open');
               $('.header-bg').hide();
           }
       }
   });
    
      
    $("#header-pc ul li").hover(
    function() {
        const id = $(this).data("id");

        if (!id) {
            $(".header-box.hover").removeClass("open");
            $(".hover").removeClass("open");
            $("#header-pc").removeClass("open");
            $(".header-bg").hide();
        }
    },
    function() {
    }
);


   // 글로벌 메뉴
   $(".global").click(function(){ 
       $(".global-box").toggleClass('open');  
   });
   
   $(".global-box .delete").click(function(){ 
       $(".global-box").removeClass('open');  
   });

   // 검색 기능
   $("#header-pc .right li.search a").click(function(e){ 
       e.preventDefault();
       // 열려있는 메뉴 닫기
       $(".header-box.hover").removeClass('open');
       $(".hover").removeClass('open');
       
       $("#search-box").addClass('open');  
       $("#header-pc").addClass('search-active');
       $('.header-bg').show();
   });
   
   $("#search-box .delete").click(function(){ 
       $("#search-box").removeClass('open');  
       $("#header-pc").removeClass('search-active');
       $('.header-bg').hide();
   });

   // 배경 클릭
   $(".header-bg").click(function() {
       if($("#search-box").hasClass('open')) {
           $("#search-box").removeClass('open');  
           $("#header-pc").removeClass('search-active');
       }
       $(".header-box.hover").removeClass('open');
       $(".hover").removeClass('open');
       $('#header-pc').removeClass('open');
       $('.header-bg').hide();
       $(".global-box").removeClass('open');
   });

   // 초기 설정
   $('#search-box .xans-layout-searchheader #keyword').attr('placeholder', 'SEARCH');
   $("#header-pc").removeClass('pn');
   $("#header-pc .header-box .l-b h2:contains(PRODUCTS)").parent().addClass('pr');  
   $("#header-pc .header-box .l-b h2:contains(WITH)").parent().addClass('wt');
   
   // URL 체크 및 메뉴 활성화
var Link = window.location.pathname;
    var Link2 = window.location.search;
    
    $('#header-pc ul.left li').removeClass('active');
    
    // PRODUCTS 관련 페이지
    if(Link.includes('/product/') || Link2.includes('cate_no=134') || Link2.includes('cate_no=131') || 
       Link2.includes('cate_no=136') || Link2.includes('cate_no=165') || Link2.includes('cate_no=132') || 
       Link2.includes('cate_no=133') || Link2.includes('cate_no=135') || Link2.includes('cate_no=137') || 
       Link2.includes('cate_no=138')) {
        $('#header-pc ul.left li[data-id="product"]').addClass('active');
    }
    
    // PROJECT 페이지
    if(Link.includes('/project/') || Link2.includes('cate_no=119')) {
        $('#header-pc ul.left li a[href*="project"]').parent().addClass('active');
    }
    
    // ABOUT 관련 페이지
    if(Link.includes('/brand/philosophy') || Link.includes('/archive/') || Link.includes('/about/campaign') || 
       Link2.includes('cate_no=116') || Link2.includes('cate_no=117') || Link2.includes('cate_no=118')) {
        $('#header-pc ul.left li[data-id="about"]').addClass('active');
    }
    
    // BESPOKE 관련 페이지
    if(Link.includes('/bespoke/')) {
        $('#header-pc ul.left li[data-id="bespoke"]').addClass('active');
    }
    
    // STORE 페이지
    if(Link.includes('/brand/store')) {
        $('#header-pc ul.left li a[href*="store"]').parent().addClass('active');
    }
    
    // CONTACT 페이지
    if(Link.includes('/board/urgency/')) {
        $('#header-pc ul.left li a[href*="urgency"]').parent().addClass('active');
    }
   
   // 스크롤 이벤트 처리
   $(window).scroll(function() {
       if ($(this).scrollTop() > 0) {
           $('#header-pc').addClass('scroll');
       } else {
           $('#header-pc').removeClass('scroll');
       }
   });

   // RTL 텍스트 처리를 위한 함수
   setTimeout(function() {
       $('a, h2, span, h3, p, strong').each(function() {
           if (isRTL($(this).text()))
               $(this).addClass('en');
       });

       function isRTL(str) {
           return /^[a-zA-Z0-9 ,]*$/.test(str);
       }
   }, 5);

   setTimeout(function() {
       $('a, h2, span, h3, p, strong').each(function() {
           if (isRTL($(this).text()))
               $(this).addClass('enn');
       });

       function isRTL(str) {
           return /^(\(?\+?[0-9 ,]*\)?)?[0-9_\- \(\)]*$/.test(str);
       }
   }, 5.5);
});
$(function(){
    // 전역 변수로 상태 관리
    let isMenuOpen = false;
    
    // 글로벌 메뉴 토글
    $(".mobile-header .global").click(function(){ 
        $(".global-box").toggleClass('open');  
    });
    
    // 글로벌 메뉴 닫기
    $(".global-box .delete2").click(function(){ 
        $(".global-box").removeClass('open');  
    });
    
    // 햄버거 메뉴 토글
    $("#header .right .bar").click(function(){ 
        isMenuOpen = !isMenuOpen;
        $("#header-box").toggleClass('open');
        $(this).toggleClass('close');
        
        // 메뉴 열림/닫힘에 따른 body 스크롤 제어
        $("body").css('overflow', isMenuOpen ? 'hidden' : 'auto');
        
        // 메뉴 닫을 때 서브메뉴도 모두 닫기
        if (!isMenuOpen) {
            $('.header-part-2').removeClass('open');
            $('body').removeClass('s-top');
        } else {
            $('body').addClass('s-top');
        }
    });
    
    // 메인 메뉴 아이템 클릭 (Products, About, Bespoke)
    $("#header-box .header-top h2[data-id]").click(function(){ 
        const targetId = $(this).data('id');
        if (targetId) {
            $(".header-part-2").removeClass('open'); // 다른 서브메뉴 닫기
            $(`#${targetId}.header-part-2`).addClass('open');
        }
    });
    
    // 서브메뉴 뒤로가기
    $(".header-part-2 .back").click(function(){ 
        $(this).closest('.header-part-2').removeClass('open');
    });
    
    // 검색창 열기
    $(".mobile-header .search").click(function(){ 
        $("#search-box").addClass('open');  
    });
    
    // 검색창 닫기
    $("#search-box .delete").click(function(){ 
        $("#search-box").removeClass('open');  
    });
    
    // 검색창 placeholder 설정
    $('#search-box .xans-layout-searchheader #keyword').attr('placeholder', 'SEARCH');
    
    // 스크롤 이벤트
    $(window).scroll(function() {
        if ($(this).scrollTop() >= 1) {
            $('body').addClass('scroll');
        } else {
            $('body').removeClass('scroll');
        }
    });
    
    // 모바일 뷰포트 높이 설정
    function setViewportHeight() {
        let vh = window.innerHeight * 0.01;
        document.documentElement.style.setProperty('--vh', `${vh}px`);
    }
    
    // 초기 실행 및 리사이즈 이벤트에 바인딩
    setViewportHeight();
    window.addEventListener('resize', setViewportHeight);
});

$(function(){
    $(".conform").click(function(){
        return confirm("Are You Sure?");
    });

    $('.login-page h1 span').click(function(){
        $(this).addClass('selected').siblings().removeClass('selected');
        $('.login-page form').hide();
        $('.' + $(this).data('class')).fadeIn(100);
    });

    $('.live-name').keyup(function(){
        
        $('.live-veiw h3').text($(this).val());
    });
    $('.live-desc').keyup(function(){
        
        $('.live-veiw p').text($(this).val());
    });
    $('.live-price').keyup(function(){
        
        $('.live-veiw span').text('$' + $(this).val());
    });
    
    

});
// Untuk CKEditor image, tapi hanya bisa disatu p tidak bisa lebih dari satu p
$("img").parent('p').addClass("text-center");
$("img").parent('p').css('display', 'inline-block');

$('iframe').css('min-width', '0px');
$('.instagram-media').css('min-width', '0px');

// Untuk CKEditor video
if ($(window).width() < 1024) {  
    $('div iframe').parent().parent().css('max-width', '100%');
    $('body').css('max-width', '100%');
    $('div .instagram-media').parent().parent().css('max-width', '100%');
    $('div .imgur-embed-iframe-pub').parent().parent().css('max-width', '100%');
    $('.imgur-embed-iframe-pub').css('max-width', '100%');
    $('div .tumblr-embed').parent().parent().css('max-width', '100%');

    // Untuk CKEditor table 
    $('table').css('width', '100%');
}

if ($(window).width() >= 1024) {  
    $('div iframe').parent().parent().css('max-width', '60%');
    $('body').css('max-width', '100%');
    $('div .instagram-media').parent().parent().css('max-width', '100%');
    $('div .imgur-embed-iframe-pub').parent().parent().css('max-width', '100%');
    $('div .tumblr-embed').parent().parent().css('max-width', '100%');

    // Untuk CKEditor table 
    $('table').css('width', '80%');
}     

if ($(window).width() >= 2000) {  
    $('div iframe').parent().parent().css('max-width', '30%');
    $('body').css('max-width', '100%');
    $('div .instagram-media').parent().parent().css('max-width', '100%');
    $('div .imgur-embed-iframe-pub').parent().parent().css('max-width', '100%');
    $('div .tumblr-embed').parent().parent().css('max-width', '100%');

    // Untuk CKEditor table 
    $('table').css('width', '60%');
}  

$(window).resize(function(){
    if ($(window).width() < 1024) {  
        $('div iframe').parent().parent().css('max-width', '100%');
        $('body').css('max-width', '100%');
        $('div .instagram-media').parent().parent().css('max-width', '100%');
        $('div .imgur-embed-iframe-pub').parent().parent().css('max-width', '100%');
        $('div .tumblr-embed').parent().parent().css('max-width', '100%');

        // Untuk CKEditor table 
        $('table').css('width', '100%');
    } 

    if ($(window).width() >= 1024) {  
        $('div iframe').parent().parent().css('max-width', '60%');
        $('body').css('max-width', '100%');
        $('div .instagram-media').parent().parent().css('max-width', '100%');
        $('div .imgur-embed-iframe-pub').parent().parent().css('max-width', '100%');
        $('div .tumblr-embed').parent().parent().css('max-width', '100%');

        // Untuk CKEditor table 
        $('table').css('width', '80%');
    }     

    if ($(window).width() >= 2000) {  
        $('div iframe').parent().parent().css('max-width', '30%');
        $('body').css('max-width', '100%');
        $('div .instagram-media').parent().parent().css('max-width', '100%');
        $('div .imgur-embed-iframe-pub').parent().parent().css('max-width', '100%');
        $('div .tumblr-embed').parent().parent().css('max-width', '100%');
        
        // Untuk CKEditor table 
        $('table').css('width', '60%');
    }  
});
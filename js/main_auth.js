// Ждём загрузки всей страницы
$(document).ready(function () {
    // Подсветка активной ссылки в меню
    $('.nav-link').click(function () {
        $('.nav-link').removeClass('active');
        $(this).addClass('active');
    });

    // Эффект тени при наведении на карточку
    $('.hover-card').hover(
        function () {
            $(this).addClass('shadow-lg');
        },
        function () {
            $(this).removeClass('shadow-lg');
        }
    );

    // Лайк / избранное через AJAX
    $('.like-btn').click(function() {
        var btn = $(this);
        var cardId = btn.data('id');
        var isLiked = btn.hasClass('liked');
        
        $.ajax({
            url: 'toggle_favorite.php',
            type: 'POST',
            data: {
                card_id: cardId,
                action: isLiked ? 'remove' : 'add'
            },
            success: function(response) {
                if (response === 'added') {
                    btn.addClass('liked');
                    btn.find('i').removeClass('fa-regular').addClass('fa-solid');
                } else if (response === 'removed') {
                    btn.removeClass('liked');
                    btn.find('i').removeClass('fa-solid').addClass('fa-regular');
                }
            },
            error: function() {
                alert('Ошибка при добавлении в избранное');
            }
        });
    });

    // Автоматическое скрытие уведомлений через 5 секунд
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);

    // Плавная прокрутка по якорным ссылкам
    $('a[href^="#"]').click(function(e) {
        e.preventDefault();
        var target = $(this.hash);
        if (target.length) {
            $('html, body').animate({
                scrollTop: target.offset().top - 70
            }, 800);
        }
    });

    // Появление карточек при скролле
    function fadeInCards() {
        $('.hover-card, .match-card, .player-card').each(function() {
            var position = $(this).offset().top;
            var scroll = $(window).scrollTop();
            var windowHeight = $(window).height();
            if (position < scroll + windowHeight - 100) {
                $(this).addClass('fade-in');
            }
        });
    }
    
    fadeInCards();
    $(window).scroll(fadeInCards);

    // Добавляем кнопку "Наверх", если её нет
    if ($('#scrollTop').length === 0) {
        $('body').append('<button id="scrollTop" class="btn btn-success rounded-circle" style="position: fixed; bottom: 20px; right: 20px; display: none; width: 50px; height: 50px; z-index: 999;"><i class="fas fa-arrow-up"></i></button>');
    }
    
    // Показываем кнопку "Наверх" при прокрутке вниз
    $(window).scroll(function() {
        if ($(window).scrollTop() > 300) {
            $('#scrollTop').fadeIn();
        } else {
            $('#scrollTop').fadeOut();
        }
    });
    
    // Скроллим наверх по клику
    $('#scrollTop').click(function() {
        $('html, body').animate({scrollTop: 0}, 500);
    });

    // Подтверждение удаления из избранного
    $('.remove-favorite-form').submit(function(e) {
        if (!confirm('Вы уверены, что хотите удалить это мероприятие из избранного?')) {
            e.preventDefault();
        }
    });

    // Автоформатирование номера карты (через пробелы)
    $('#ticketCard').on('input', function() {
        var value = $(this).val().replace(/\s/g, '');
        if (value.length > 16) value = value.slice(0, 16);
        var formatted = '';
        for (var i = 0; i < value.length; i++) {
            if (i > 0 && i % 4 === 0) formatted += ' ';
            formatted += value[i];
        }
        $(this).val(formatted);
    });
});
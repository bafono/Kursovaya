// Ждём загрузки страницы
$(document).ready(function () {
    // Активная ссылка в меню при клике
    $('.nav-link').click(function () {
        $('.nav-link').removeClass('active');
        $(this).addClass('active');
    });

    // Тень при наведении на карточку
    $('.hover-card').hover(
        function () {
            $(this).addClass('shadow-lg');
        },
        function () {
            $(this).removeClass('shadow-lg');
        }
    );

    // Переключение лайка (только иконка, без сервера)
    $('.like-btn').click(function() {
        const icon = $(this).find('i');
        if (icon.hasClass('fa-regular')) {
            icon.removeClass('fa-regular').addClass('fa-solid');
            $(this).addClass('liked');
        } else {
            icon.removeClass('fa-solid').addClass('fa-regular');
            $(this).removeClass('liked');
        }
    });

    // Автоскрытие уведомлений через 5 секунд
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);

    // Плавная прокрутка по якорям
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

    // Создаём кнопку "Наверх"
    if ($('#scrollTop').length === 0) {
        $('body').append('<button id="scrollTop" class="btn btn-success rounded-circle" style="position: fixed; bottom: 20px; right: 20px; display: none; width: 50px; height: 50px; z-index: 999;"><i class="fas fa-arrow-up"></i></button>');
    }
    
    // Показываем/скрываем кнопку "Наверх"
    $(window).scroll(function() {
        if ($(window).scrollTop() > 300) {
            $('#scrollTop').fadeIn();
        } else {
            $('#scrollTop').fadeOut();
        }
    });
    
    // Прокрутка вверх по клику
    $('#scrollTop').click(function() {
        $('html, body').animate({scrollTop: 0}, 500);
    });

    // Подтверждение удаления из избранного
    $('.remove-favorite-form').submit(function(e) {
        if (!confirm('Вы уверены, что хотите удалить это мероприятие из избранного?')) {
            e.preventDefault();
        }
    });

    // Проверка номера карты при покупке
    $('#confirmPurchaseBtn').click(function() {
        var card = $('#ticketCard').val().replace(/\s/g, '');
        if (card.length !== 16 || !/^\d+$/.test(card)) {
            alert('Введите корректный номер карты (16 цифр)');
            return false;
        }
        return true;
    });

    // Автоформатирование номера карты (группы по 4 цифры)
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

    // Блокировка кнопки отправки формы на 3 секунды
    $('form').submit(function() {
        var btn = $(this).find('button[type="submit"]');
        if (btn.length) {
            btn.html('<i class="fas fa-spinner fa-spin"></i> Загрузка...').attr('disabled', true);
            setTimeout(function() {
                btn.html(btn.data('original-text')).attr('disabled', false);
            }, 3000);
        }
    });

    // Сохраняем оригинальный текст кнопок отправки
    $('button[type="submit"]').each(function() {
        $(this).data('original-text', $(this).html());
    });
});
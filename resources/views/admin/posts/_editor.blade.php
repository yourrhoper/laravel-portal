@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs4.min.css">
<style>
    /* подписи к картинкам внутри редактора выглядят так же, как на сайте */
    .note-editable figure { margin: 1rem auto; text-align: center; }
    .note-editable figcaption { font-size: .875rem; font-style: italic; color: #777; }
</style>
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs4.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/lang/summernote-ru-RU.min.js"></script>
<script>
$(function () {
    // своя кнопка «Подпись» во всплывающей панели картинки:
    // оборачивает <img> в <figure> и добавляет/меняет/удаляет <figcaption>
    const CaptionButton = function (context) {
        const ui = $.summernote.ui;
        const $editable = context.layoutInfo.editable;

        return ui.button({
            contents: '<i class="note-icon-pencil"></i> Подпись',
            tooltip: 'Подпись к изображению',
            click: function () {
                const $img = $($editable.data('target')); // выбранная (кликнутая) картинка
                if (!$img.length) return;

                let $fig = $img.closest('figure');
                const current = $fig.find('figcaption').text();
                let text = prompt('Подпись к изображению (пусто — убрать подпись):', current);
                if (text === null) return; // нажали «Отмена»
                text = text.trim();

                if (!$fig.length) {
                    if (!text) return;
                    $img.wrap('<figure></figure>');
                    $fig = $img.parent();
                }
                $fig.find('figcaption').remove();

                if (text) {
                    $('<figcaption></figcaption>').text(text).appendTo($fig);
                } else {
                    $fig.replaceWith($img); // подписи нет — снимаем обёртку
                }

                context.triggerEvent('change', $editable.html()); // чтобы текст попал в поле формы
            }
        }).render();
    };

    // визуальный редактор для поля «Текст»
    $('#content').summernote({
        lang: 'ru-RU',
        height: 400,
        buttons: { caption: CaptionButton },
        popover: {
            image: [
                ['resize', ['resizeFull', 'resizeHalf', 'resizeQuarter', 'resizeNone']],
                ['float', ['floatLeft', 'floatRight', 'floatNone']],
                ['caption', ['caption']],
                ['remove', ['removeMedia']]
            ]
        },
        callbacks: {
            onImageUpload: function (files) {
                for (let i = 0; i < files.length; i++) {
                    uploadImage(files[i]);
                }
            }
        }
    });

    // загрузка картинки на сервер и вставка её адреса в текст
    function uploadImage(file) {
        const data = new FormData();
        data.append('image', file);
        data.append('_token', '{{ csrf_token() }}');

        $.ajax({
            url: '{{ route('posts.upload-image') }}',
            method: 'POST',
            data: data,
            processData: false,
            contentType: false,
            success: function (res) {
                $('#content').summernote('insertImage', res.url, function ($img) {
                    $img.css('max-width', '100%');
                });
            },
            error: function (xhr) {
                alert(xhr.responseJSON?.message ?? 'Не удалось загрузить изображение');
            }
        });
    }

    // показать имя выбранного файла в поле custom-file
    $('.custom-file-input').on('change', function () {
        $(this).next('.custom-file-label').text(this.files[0] ? this.files[0].name : 'Выберите файл');
    });
});
</script>
@endpush
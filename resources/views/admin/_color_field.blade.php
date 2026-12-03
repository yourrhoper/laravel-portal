{{-- Поле выбора цвета. $value — текущий цвет (строка #RRGGBB) --}}
<div class="form-group">
    <label for="color">Цвет</label>
    <div class="d-flex align-items-center">
        <input type="color" name="color" id="color"
               class="form-control @error('color') is-invalid @enderror mr-3"
               style="width: 80px; height: 38px; padding: 2px;"
               value="{{ old('color', $value) }}">
        <span class="badge" id="color-preview"
              style="background-color: {{ old('color', $value) }}; color: #fff; font-size: 100%;">Пример</span>
    </div>
    @error('color')
        <span class="text-danger small d-block mt-1">{{ $message }}</span>
    @enderror
</div>

@push('scripts')
<script>
    // предпросмотр: плашка сразу показывает выбранный цвет
    $('#color').on('input', function () {
        $('#color-preview').css('background-color', this.value);
    });
</script>
@endpush

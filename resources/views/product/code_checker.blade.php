@extends('layouts.app')
@section('content')

<style>
    .code-checker-container {
        max-width: 500px;
        margin: 0 auto;
        text-align: center;
        font-size: 16px;
    }

    .code-checker-container input,
    .code-checker-container button {
        font-size: 16px;
    }

    .code-checker-container #result {
        margin-top: 20px;
        font-size: 16px;
    }

    .code-checker-container .box-header h3 {
        font-size: 24px;
    }
</style>

<section class="content">
    <div class="box box-primary code-checker-container">
        <div class="box-header">
            <h3>Verificador de Precio</h3>
        </div>
        <div class="box-body">
            <input type="text" id="code_input" placeholder="Escanea o escribe el código" class="form-control">
            <button id="check_button" class="btn btn-primary" style="margin-top:10px;">Verificar</button>
            <hr>
            <div id="result"></div>
        </div>
    </div>
</section>

@endsection

@section('javascript')
<script>
     // ✅ Auto focus + auto select cuando se carga la página
    $(document).ready(function() {
        $('#code_input').focus().select();
    });
    $('#check_button').click(function() {
        let code = $('#code_input').val();
        if (code.trim() === '') return alert('Ingresa un código');

        $.post('{{ route("code_checker.search") }}', {
            code: code,
            _token: '{{ csrf_token() }}'
        }, function(data) {
            if (data.success) {
                $('#result').html(
                    `<p><strong>Nombre:</strong> ${data.product.name}</p>
                    <p><strong>SKU:</strong> ${data.product.sku}</p>
                    
                    <p><strong>Precio:</strong> RD$ ${Number(data.product.price).toLocaleString('es-DO', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</p>`
                );
            } else {
                $('#result').html(`<p style="color:red;">${data.message}</p>`);
            }

            // ✅ Nuevo: limpiar input y resultado después de 5 segundos
            setTimeout(function() {
                $('#code_input').val('');
                $('#result').html('');
            }, 5000);
        });
    });

    $('#code_input').keypress(function(e){
        if(e.which === 13){
            $('#check_button').click();
        }
    });
</script>
@endsection

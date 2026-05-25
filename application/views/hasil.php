<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">
</head>
<button type="button" class="btn btn-danger m-4" id="testconfirm">Testtt</button>

<body>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js" integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js" integrity="sha512-3gJwYpMe3QewGELv8k/BX9vcqhryRdzRMxVfq6ngyWXwo03GFEzjsUm8Q7RZcHPHksttq7/GFoxjCVUjkjvPdw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.js"></script>
    <script>
        $('#testconfirm').on('click', function() {
            $.confirm({
                title: '<strong style="font-size: 16px;">Yakin untuk hapus data?</strong>',
                content: '<p style="font-size: 12px;">Data yang telah dihapus tidak dapat dikembalikan!</p>',
                type: 'red',
                columnClass: 'col-md-5 col-md-offset-3',
                typeAnimated: true,
                autoClose: 'batal|12000',
                buttons: {
                    Hapus: {
                        text: '<span style="font-size: 12px;">Hapus</span>',
                        btnClass: 'btn-danger',
                        action: function() {
                            alert('ok')
                        }
                    },
                    batal: {
                        text: '<span style="font-size: 12px;">Batal</span>',
                        function() {}
                    }
                }
            });
        })
    </script>
</body>

</html>
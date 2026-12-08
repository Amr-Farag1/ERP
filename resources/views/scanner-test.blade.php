<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Scanner Test</title>
    <style>
        body {
            font-family: Arial;
            padding: 40px;
            text-align: center;
        }

        input {
            width: 350px;
            padding: 15px;
            font-size: 22px;
            text-align: center;
        }

        #result {
            margin-top: 20px;
            font-size: 20px;
        }
    </style>
</head>
<body>

    <h2>اختبار Barcode Scanner</h2>

    <p>اعمل اتصال بالـ Scanner ووجّهه ناحية باركود</p>

    <input
        type="text"
        id="barcode"
        placeholder="امسح الباركود هنا"
        autofocus
    >

    <div id="result"></div>

    <script>
        const input = document.getElementById('barcode');
        const result = document.getElementById('result');

        input.addEventListener('keydown', function(event) {
            if (event.key === 'Enter') {
                event.preventDefault();

                const barcode = input.value.trim();

                if (barcode) {
                    result.innerHTML = `
                        <p>تم استقبال الباركود:</p>
                        <strong>${barcode}</strong>
                    `;

                    console.log('Scanned:', barcode);
                    input.value = '';
                }
            }
        });
    </script>

</body>
</html>

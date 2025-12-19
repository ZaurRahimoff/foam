<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <div id="log-box"></div>
    <script>

Swal.fire({
                        title: 'Ödəniş Pəncərəsi',
                        html: `<iframe
                          src="https://epoint.az/api/1/token/widget/9715101"
                          width="100%" height="400px"
                          style="border:none;"
                          allow="payment *; fullscreen; autoplay"
                          sandbox="allow-forms allow-scripts allow-same-origin allow-popups"
                          ></iframe>`,
                        width: 600,
                        showCloseButton: false,
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        backdrop: true
                    });

            function appendToLog(message) {
      const logBox = document.getElementById('log-box');
      const timestamp = new Date().toLocaleTimeString();
      logBox.innerHTML += `[${timestamp}] ${message}<br>`;
      logBox.scrollTop = logBox.scrollHeight; // avtomatik aşağı sürüşdür
    }

    // Mesajları dinləyən event
    window.addEventListener('message', function(event) {
      appendToLog('Mesaj gəldi: ' + JSON.stringify(event.data));

      if (event.data.status === 'success') {
        appendToLog('✅ Ödəniş uğurla tamamlandı!');
        // Məsələn: yönləndirmə və ya məlumat bazası üçün AJAX çağırışı
      } else if (event.data.status === 'failed') {
        appendToLog('❌ Ödəniş uğursuz oldu.');
      } else {
        appendToLog('ℹ️ Digər status: ' + event.data.status);
      }
    });
            </script>
</body>
</html>